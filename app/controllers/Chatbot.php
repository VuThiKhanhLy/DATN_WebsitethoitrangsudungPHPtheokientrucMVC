<?php

class Chatbot extends Controller
{
    private $req;
    private $apiKeys;
    private $model;
    private $systemPrompt;
    private $embedModel = 'text-embedding-004';

    public function __construct()
    {
        global $config;
        $this->req = new Request();
        $this->apiKeys = $config['openai']['apiKeys'] ?? [];
        $this->model = $config['openai']['model'] ?? 'gpt-4o-mini';
        $this->systemPrompt = $config['openai']['systemPrompt'] ?? 'Bạn là trợ lý AI cho cửa hàng.';
    }

    /**
     * Xây dựng system prompt chi tiết, nhúng ngữ cảnh thực tế của cửa hàng từ DB.
     */
    private function buildSystemPrompt(): string
    {
        $productModel = $this->model('ProductModel');
        $categoryModel = $this->model('CategoryModel');
        $couponModel = $this->model('CouponModel');

        // --- Danh mục hiện tại ---
        $categories = $categoryModel->getAllCategory() ?? [];
        $cateList = '';
        if (!empty($categories)) {
            foreach ($categories as $c) {
                $cateList .= "  - {$c['name']}\n";
            }
        }

        // --- Top 5 sản phẩm bán chạy nhất ---
        $topProducts = $productModel->getProdMostSold();
        $prodList = '';
        if (!empty($topProducts)) {
            $count = 0;
            foreach ($topProducts as $p) {
                if ($count >= 5)
                    break;
                $price = number_format((float) ($p['sale_price'] > 0 ? $p['sale_price'] : $p['price']), 0, ',', '.');
                $link = "product/" . $p['slug'] . "-" . $p['id'];
                $prodList .= "  - Tên: {$p['title']} | Giá: {$price}đ | Hình ảnh: {$p['thumb']} | Link: {$link}\n";
                $count++;
            }
        }

        // --- Top 5 sản phẩm mới nhất ---
        $newProducts = $productModel->getProdNewDate();
        $newList = '';
        if (!empty($newProducts)) {
            $count = 0;
            foreach ($newProducts as $p) {
                if ($count >= 5)
                    break;
                $price = number_format((float) ($p['sale_price'] > 0 ? $p['sale_price'] : $p['price']), 0, ',', '.');
                $link = "product/" . $p['slug'] . "-" . $p['id'];
                $newList .= "  - Tên: {$p['title']} | Giá: {$price}đ | Hình ảnh: {$p['thumb']} | Link: {$link}\n";
                $count++;
            }
        }

        // --- Các mã giảm giá đang hoạt động với định dạng thông minh ---
        $coupons = $couponModel->getAllCoupon();
        $couponList = '';
        if (!empty($coupons)) {
            foreach ($coupons as $c) {
                if (($c['status'] ?? 0) == 1) {
                    $val = $c['value'] ?? '0';
                    $isPercent = (strpos($val, '%') !== false);

                    // Định dạng giá trị hiển thị
                    $displayVal = $isPercent ? $val : number_format((float) $val, 0, ',', '.') . "đ";
                    $minTxt = $c['min_amount'] > 0 ? " | Đơn từ: " . number_format($c['min_amount'], 0, ',', '.') . "đ" : " | Mọi đơn hàng";

                    $couponList .= "  - Mã: **{$c['code']}** | Giảm: {$displayVal}{$minTxt} | HSD: {$c['expired']}\n";
                }
            }
        }

        $dynamicContext = "";

        if ($cateList)
            $dynamicContext .= "\n## DANH MỤC\n{$cateList}";
        if ($prodList)
            $dynamicContext .= "\n## BÁN CHẠY (Khi gợi ý sản phẩm, LUÔN kèm theo markdown ảnh `![Ảnh mẫu](Hình ảnh)` và Link truy cập `[Xem chi tiết](Link)`):\n{$prodList}";
        if ($newList)
            $dynamicContext .= "\n## SẢN PHẨM MỚI (Khi khách hỏi về hàng mới, hãy LUÔN kèm theo markdown ảnh `![Ảnh mẫu](Hình ảnh)` và Link truy cập `[Xem chi tiết](Link)`):\n{$newList}";
        if ($couponList)
            $dynamicContext .= "\n## ƯU ĐÃI (LIỆT KÊ ĐẦY ĐỦ, KHÔNG ĐƯỢC BỎ SÓT MÃ NÀO):\n{$couponList}";

        return $this->systemPrompt . $dynamicContext;
    }

    /**
     * RAG: Lấy Embedding cho một truy vấn (Sử dụng luân phiên khóa API để đảm bảo an toàn)
     */
    private function getEmbedding($text)
    {
        return $this->getEmbeddingWithRotation($text);
    }

    public function sendMessage()
    {
        header('Content-Type: application/json');

        if (!$this->req->isPost()) {
            echo json_encode(['status' => 'error', 'message' => 'Yêu cầu không hợp lệ.']);
            return;
        }

        $message = trim($_POST['message'] ?? '');
        if (empty($message)) {
            echo json_encode(['status' => 'error', 'message' => 'Tin nhắn không được để trống.']);
            return;
        }

        // --- BẮT ĐẦU: RATE LIMITING (CHỐNG SPAM API) ---
        $rateLimit = Session::get('chat_rate_limit');
        if (!$rateLimit) {
            Session::set('chat_rate_limit', ['count' => 1, 'time' => time()]);
        } else {
            if (time() - $rateLimit['time'] < 60) {
                if ($rateLimit['count'] >= 15) {
                    echo json_encode([
                        'status' => 'error', 
                        'message' => 'Bạn đã gửi tin nhắn quá nhanh. Vui lòng đợi 1 phút để tiếp tục.'
                    ]);
                    return;
                }
                $rateLimit['count']++;
                Session::set('chat_rate_limit', $rateLimit);
            } else {
                Session::set('chat_rate_limit', ['count' => 1, 'time' => time()]);
            }
        }
        // --- KẾT THÚC: RATE LIMITING ---

        // Khởi tạo lịch sử chat trong session nếu chưa tồn tại
        if (!Session::get('chat_history')) {
            $history = $this->loadHistoryFromDb();
            if (empty($history)) {
                $history = [
                    ['role' => 'system', 'content' => 'temp'], // dữ liệu tạm thời
                    ['role' => 'assistant', 'content' => 'Xin chào! Mình là Bloom, trợ lý ảo của BLOOM CHIC. Mình có thể giúp gì cho bạn hôm nay? 😊']
                ];
            }
            Session::set('chat_history', $history);
        }

        $history = Session::get('chat_history');

        // Smart RAG: Chỉ kích hoạt nếu tin nhắn đủ dài hoặc chứa từ khóa
        $ragContext = "";
        if ($this->shouldTriggerRAG($message)) {
            try {
                $kbModel = $this->model('KnowledgeBaseModel');
                $queryEmbed = $this->getEmbedding($message);
                if ($queryEmbed) {
                    $relevant = $kbModel->searchContext($queryEmbed, $message, 3);
                    if (!empty($relevant)) {
                        $ragContext = "\n## DỮ LIỆU TRUY XUẤT THỰC TẾ (RAG)\nSử dụng các mẩu tin dưới đây để trả lời câu hỏi của khách một cách chính xác nhất. Nếu là sản phẩm, hãy LUÔN bao gồm ảnh, giá và link Xem chi tiết theo định dạng Markdown:\n";
                        foreach ($relevant as $item) {
                            $meta = $item['metadata'];
                            if (isset($meta['type']) && $meta['type'] == 'product') {
                                $ragContext .= "### SẢN PHẨM: " . $meta['title'] . "\n";
                                $ragContext .= "![img](" . $meta['image_url'] . ")\n";
                                $ragContext .= "**Giá:** " . $meta['price'] . "\n";
                                $ragContext .= "[Xem chi tiết](" . $meta['product_url'] . ")\n";
                                $ragContext .= "Mô tả: " . $item['content'] . "\n\n";
                            } else {
                                $ragContext .= "- " . $item['content'] . "\n";
                            }
                        }
                    }
                }
            } catch (Exception $e) {
            }
        }

        // Tiêm ngữ cảnh DB trực tiếp (Dynamic Live DB Context Injection)
        $dbContext = "";
        try {
            $productModel = $this->model('ProductModel');
            $dbMatches = $productModel->searchProductByText($message);
            if (!empty($dbMatches)) {
                $dbContext .= "\n## KẾT QUẢ TÌM KIẾM TRỰC TIẾP TỪ DATABASE GẦN ĐÂY NHẤT:\nDựa vào các sản phẩm được tìm thấy dưới đây để trả lời khách hàng (Hãy LUÔN phản hồi kèm theo tên, giá và link Xem chi tiết):\n";
                foreach ($dbMatches as $p) {
                    $price = number_format((float) ($p['sale_price'] > 0 ? $p['sale_price'] : $p['price']), 0, ',', '.');
                    $link = "product/" . $p['slug'] . "-" . $p['id'];
                    $dbContext .= "Sản phẩm: **{$p['title']}** - Giá: {$price}đ - Link: [Xem chi tiết]({$link})\n";
                }
            }
        } catch (Exception $e) {
        }

        // LUÔN LUÔN làm mới system prompt với dữ liệu cửa hàng thực tế và ngữ cảnh RAG
        try {
            $latestPrompt = $this->buildSystemPrompt() . $ragContext . $dbContext;
            $history[0]['content'] = $latestPrompt;
            file_put_contents('scratch/last_prompt.txt', $latestPrompt); // Gỡ lỗi
        } catch (Exception $e) {
            file_put_contents('scratch/last_prompt.txt', "Error: " . $e->getMessage()); // Gỡ lỗi
        }

        // Lưu tin nhắn của Người dùng vào Database
        $this->saveToDb('user', $message);

        // Thêm tin nhắn của người dùng vào mảng lịch sử
        $history[] = ['role' => 'user', 'content' => $message];

        // Gọi OpenAI API với cơ chế luân phiên khóa (Rotation)
        $aiMessage = $this->callOpenAIWithRotation($history);

        if (!$aiMessage) {
            $aiMessage = $this->getOfflineFallbackResponse($message);
        }

        // Xóa các dấu in đậm markdown để hiển thị sạch hơn
        $aiMessage = preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $aiMessage);

        // Thêm phản hồi của AI vào lịch sử
        $history[] = ['role' => 'assistant', 'content' => $aiMessage];

        // Giữ lịch sử ngắn gọn: cặp system-prompt + 20 tin nhắn gần nhất
        if (count($history) > 22) {
            $systemPair = array_slice($history, 0, 2);
            $recent = array_slice($history, -20);
            $history = array_merge($systemPair, $recent);
        }

        Session::set('chat_history', $history);

        // Lưu phản hồi của AI vào Database
        $this->saveToDb('model', $aiMessage);

        echo json_encode(['status' => 'success', 'message' => $aiMessage]);
    }

    /**
     * Kiểm tra RAG thông minh (Smart RAG Check)
     */
    private function shouldTriggerRAG($message)
    {
        $message = mb_strtolower($message, 'UTF-8');

        $trivial = ['chào', 'hi', 'hello', 'ơi', 'vậy', 'đó', 'thế', 'ok', 'tạm biệt', 'bye'];
        foreach ($trivial as $word) {
            if ($message == $word)
                return false;
        }

        return true;
    }

    /**
     * Hàm hỗ trợ gọi OpenAI với cơ chế luân phiên khóa (Key Rotation)
     */
    private function callOpenAIWithRotation($history)
    {
        $i = 1;
        foreach ($this->apiKeys as $key) {
            $apiUrl = "https://api.openai.com/v1/chat/completions";
            $payload = [
                'model' => $this->model,
                'messages' => $history,
                'temperature' => 0.7,
                'max_tokens' => 1000
            ];

            $ch = curl_init($apiUrl);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $key
            ]);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 15);
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            // Ghi log mỗi lần thử để gỡ lỗi
            file_put_contents("scratch/key_{$i}_response.json", json_encode([$httpCode => json_decode($response, true)]));
            $i++;

            if ($httpCode === 200) {
                $result = json_decode($response, true);
                if (isset($result['choices'][0]['message']['content'])) {
                    return $result['choices'][0]['message']['content'];
                }
            }
        }
        return null;
    }

    /**
     * Hàm hỗ trợ lấy Embedding với cơ chế luân phiên khóa
     */
    private function getEmbeddingWithRotation($text)
    {
        foreach ($this->apiKeys as $key) {
            $apiUrl = "https://api.openai.com/v1/embeddings";
            $payload = [
                'model' => 'text-embedding-3-small',
                'input' => $text
            ];

            $ch = curl_init($apiUrl);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $key
            ]);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 5); // Thêm timeout để chuyển đổi dự phòng nhanh hơn
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode === 200) {
                $data = json_decode($response, true);
                return $data['data'][0]['embedding'] ?? null;
            }
        }
        return null;
    }

    /**
     * Hàm hỗ trợ tải lịch sử từ DB
     */
    private function loadHistoryFromDb()
    {
        $userId = ViewShare::$dataShare['userData']['user_id'] ?? null;
        $sessionId = session_id();
        $historyModel = $this->model('ChatHistoryModel');
        $dbHistory = $historyModel->getHistory($userId, $sessionId, 20);

        if (empty($dbHistory))
            return [];

        $history = [['role' => 'system', 'content' => 'temp']]; // dữ liệu tạm thời for system prompt pair
        foreach ($dbHistory as $msg) {
            $history[] = [
                'role' => $msg['role'] == 'user' ? 'user' : 'assistant',
                'content' => $msg['message']
            ];
        }
        return $history;
    }

    /**
     * Hàm hỗ trợ lưu tin nhắn vào DB
     */
    private function saveToDb($role, $message)
    {
        try {
            $userId = ViewShare::$dataShare['userData']['user_id'] ?? null;
            $sessionId = session_id();
            $historyModel = $this->model('ChatHistoryModel');
            $historyModel->saveMessage($userId, $sessionId, $role, $message);
        } catch (Exception $e) {
            file_put_contents('scratch/db_error.txt', $e->getMessage());
        }
    }

    /**
     * Xóa phiên chat (cho phép bắt đầu mới)
     */
    public function clearHistory()
    {
        header('Content-Type: application/json');
        $userId = ViewShare::$dataShare['userData']['user_id'] ?? null;
        $sessionId = session_id();
        $this->model('ChatHistoryModel')->clearHistory($userId, $sessionId);
        Session::unsetSession('chat_history');
        echo json_encode(['status' => 'success']);
    }

    /**
     * Lấy lịch sử phiên chat để duy trì qua các lần tải lại trang
     */
    public function getHistory()
    {
        header('Content-Type: application/json');
        $history = Session::get('chat_history');
        if (!$history) {
            $history = $this->loadHistoryFromDb();
            if (empty($history)) {
                $history = [
                    ['role' => 'system', 'content' => 'temp'],
                    ['role' => 'assistant', 'content' => 'Xin chào! Mình là Bloom, trợ lý ảo của BLOOM CHIC. Mình có thể giúp gì cho bạn hôm nay? 😊']
                ];
            }
            Session::set('chat_history', $history);
        }
        
        $displayHistory = [];
        foreach ($history as $msg) {
            if ($msg['role'] !== 'system') {
                $displayHistory[] = [
                    'role' => $msg['role'],
                    'message' => $msg['content']
                ];
            }
        }
        
        echo json_encode(['status' => 'success', 'data' => $displayHistory]);
    }

    /**
     * Cơ chế dự phòng ngoại tuyến: Luôn trả về câu trả lời ngay cả khi ngắt kết nối Internet/API
     */
    private function getOfflineFallbackResponse($msg)
    {
        $msg = mb_strtolower($msg, 'UTF-8');

        // Kiểm tra từ chính xác
        $words = explode(' ', preg_replace('/[^\p{L}0-9\s]/u', '', $msg));
        if (in_array('chào', $words) || in_array('chao', $words) || in_array('hi', $words) || in_array('hello', $words)) {
            return "Chào bạn! Hiện tại kết nối đến não bộ AI của mình đang trong quá trình bảo trì, nhưng mình vẫn có thể giúp bạn tra cứu thông tin cơ bản. Bạn cần tìm gì ạ?";
        }

        // Khuyến mãi động
        if (strpos($msg, 'khuyến mãi') !== false || strpos($msg, 'khuyen mai') !== false || strpos($msg, 'giảm giá') !== false || strpos($msg, 'giam gia') !== false || strpos($msg, 'coupon') !== false || strpos($msg, 'freeship') !== false) {
            try {
                $isFreeshipReq = strpos($msg, 'freeship') !== false || strpos($msg, 'vận chuyển') !== false || strpos($msg, 'van chuyen') !== false;
                $isDiscountReq = strpos($msg, 'giảm giá') !== false || strpos($msg, 'giam gia') !== false;

                $couponModel = $this->model('CouponModel');
                $coupons = $couponModel->getAllCoupon();

                $discountList = "";
                $freeshipList = "";

                if (!empty($coupons)) {
                    foreach ($coupons as $c) {
                        if (($c['status'] ?? 0) == 1) {
                            $val = $c['value'] ?? '0';
                            $displayVal = (strpos($val, '%') !== false) ? $val : number_format((float) $val, 0, ',', '.') . "đ";
                            $str = "🎁 Mã **{$c['code']}**:\nGiảm {$displayVal}\n\n";

                            // Type 1 là Freeship, Type 0 là Giảm giá
                            if (isset($c['type']) && $c['type'] == 1) {
                                $freeshipList .= $str;
                            } else {
                                $discountList .= $str;
                            }
                        }
                    }
                }

                if ($isFreeshipReq && !$isDiscountReq) {
                    $reply = "Hiện tại cửa hàng có các mã miễn phí vận chuyển (Freeship) sau:\n\n" . ($freeshipList ?: "Hiện chưa có mã Freeship nào hoạt động bạn nhé.");
                } else if ($isDiscountReq && !$isFreeshipReq) {
                    $reply = "Hiện tại cửa hàng có các mã giảm giá (Discount) sau:\n\n" . ($discountList ?: "Hiện chưa có mã Giảm giá nào hoạt động bạn nhé.");
                } else {
                    $reply = "Hiện tại cửa hàng đang có các Ưu đãi sau dành cho bạn:\n\n";
                    if ($discountList)
                        $reply .= "**🛒 MÃ GIẢM GIÁ:**\n" . $discountList;
                    if ($freeshipList)
                        $reply .= "**🚚 MÃ FREESHIP:**\n" . $freeshipList;
                    if (!$discountList && !$freeshipList)
                        $reply = "Hiện tại website chưa có Ưu đãi nào đang hoạt động bạn nhé.";
                }

                return $reply;
            } catch (Exception $e) {
            }
        }

        // Tìm kiếm Sản phẩm động
        $hasProdKeyword = false;
        $prodKw = ['sản phẩm', 'san pham', 'liệt kê', 'liet ke', 'áo', 'quần', 'mua', 'quần áo'];
        foreach ($prodKw as $kw) {
            if (strpos($msg, $kw) !== false) {
                $hasProdKeyword = true;
                break;
            }
        }
        if (!$hasProdKeyword && (in_array('ao', $words) || in_array('quan', $words) || in_array('vay', $words))) {
            $hasProdKeyword = true;
        }

        try {
            $productModel = $this->model('ProductModel');
            $products = $productModel->searchProductByText($msg);

            if (!empty($products)) {
                $reply = "Dạ đây là các sản phẩm phù hợp với tìm kiếm của bạn:\n\n";
                $count = 0;
                foreach ($products as $p) {
                    if ($count >= 4)
                        break;
                    $price = number_format((float) ($p['sale_price'] > 0 ? $p['sale_price'] : $p['price']), 0, ',', '.');
                    $link = "product/" . $p['slug'] . "-" . $p['id'];
                    // Render hình ảnh sử dụng markdown
                    $reply .= "![{$p['title']}]({$p['thumb']})\n";
                    $reply .= "✨ **{$p['title']}**\n";
                    $reply .= "💰 Giá: {$price}đ\n";
                    $reply .= "[Xem chi tiết]({$link})\n\n";
                    $count++;
                }
                return $reply;
            } else if ($hasProdKeyword) {
                // Không tìm thấy gì nhưng người dùng yêu cầu xem sản phẩm
                $products = $productModel->getProdMostSold();
                $reply = "Xin chào! Mình không tìm thấy món đồ đó trong kho, nhưng mình gợi ý cho bạn một số sản phẩm nổi bật đang bán rất chạy nhé:\n\n";
                if (!empty($products)) {
                    $count = 0;
                    foreach ($products as $p) {
                        if ($count >= 4)
                            break;
                        $price = number_format((float) ($p['sale_price'] > 0 ? $p['sale_price'] : $p['price']), 0, ',', '.');
                        $link = "product/" . $p['slug'] . "-" . $p['id'];
                        // Render hình ảnh sử dụng markdown
                        $reply .= "![{$p['title']}]({$p['thumb']})\n";
                        $reply .= "✨ **{$p['title']}**\n";
                        $reply .= "💰 Giá: {$price}đ\n";
                        $reply .= "[Xem chi tiết]({$link})\n\n";
                        $count++;
                    }
                }
                return $reply;
            }
        } catch (Exception $e) {
        }

        if (strpos($msg, 'đơn hàng') !== false || strpos($msg, 'don hang') !== false) {
            return "Để kiểm tra đơn hàng, bạn truy cập vào phần **Tài khoản > Đơn hàng** trên menu để có thông tin chính xác nhất.";
        }
        if (strpos($msg, 'ở đâu') !== false || strpos($msg, 'o dau') !== false || strpos($msg, 'địa chỉ') !== false || strpos($msg, 'dia chi') !== false) {
            return "Bạn có thể xem địa chỉ chi tiết của hệ thống tại trang **Liên hệ** (Contact) ở dưới chân trang chủ nhé.";
        }

        return "Xin lỗi bạn, mạng kết nối AI đang bị gián đoạn. Bạn vui lòng sử dụng các từ khóa đơn giản (ví dụ: 'sản phẩm', 'khuyến mãi', 'đơn hàng') để mình có thể trích xuất dữ liệu trực tiếp trong hệ thống cho bạn nhé! 😊";
    }
}
