<?php
/**
 * Lớp Services cung cấp các dịch vụ tích hợp bên thứ ba như Gửi Email (PHPMailer), 
 * Tải ảnh lên Đám mây (Cloudinary), và các cổng Thanh toán trực tuyến (VNPay, MoMo, OnePay).
 */

require_once __DIR__ . '/format.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

use Cloudinary\Uploader;
use Cloudinary\Configuration\Configuration;
use Cloudinary\Api\Upload\UploadApi;

class Services
{
    /**
     * Gửi Email xác nhận hoặc thông báo
     * Sử dụng PHPMailer và giao thức SMTP
     */
    static function sendCode($email, $subject, $body)
    {
        global $config;
        $configPhpMailer = $config['phpMailer'];

        $mail = new PHPMailer(true);

        try {
            // Cấu hình SMTP
            $mail->isSMTP();
            $mail->CharSet = 'UTF-8';
            $mail->Host       = $configPhpMailer['smtpHost'];
            $mail->SMTPAuth   = true;
            $mail->Username   = $configPhpMailer['smtpUsername'];
            $mail->Password   = $configPhpMailer['smtpPassword'];
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = $configPhpMailer['smtpPort'];

            // Thông tin người gửi và người nhận
            $mail->setFrom('no-reply@accounts.mylaravel.com', 'Bloom Chic');
            $mail->addAddress($email);

            // Nhúng logo vào email (CID) để hiển thị chuyên nghiệp
            $logoPath = _DIR_ROOT . '/../public/client/images/logo/logo.png';
            if (file_exists($logoPath)) {
                $mail->addEmbeddedImage($logoPath, 'logo_cid');
                // Thay thế URL logo bằng CID trong nội dung email
                $body = str_replace(_WEB_ROOT . '/public/client/images/logo/logo.png', 'cid:logo_cid', $body);
            }

            // Thiết lập tiêu đề và nội dung HTML
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $body;

            // Thực hiện gửi email
            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log("PHPMailer Error: " . $mail->ErrorInfo);
            return false;
        }
    }

    /**
     * Tải hình ảnh lên Cloudinary
     */
    static function uploadImageToCloudinary($uploadedFile, $folder = null)
    {
        global $config;
        $configCloudinary = $config['cloudinary'];
        
        // Cấu hình tài khoản Cloudinary
        Configuration::instance([
            'cloud' => [
                'cloud_name' => $configCloudinary['cloud_name'],
                'api_key' => $configCloudinary['api_key'],
                'api_secret' => $configCloudinary['api_secret']
            ],
            'url' => [
                'secure' => true
            ]
        ]);

        try {
            $upload = new UploadApi();
            $uploadOptions = [
                'public_id' => '',
                'use_filename' => true,
                'overwrite' => true,
                'folder' => $folder ?? $configCloudinary['forders'],
                'transformation' => [
                    ['format' => 'webp'], // Tự động chuyển sang định dạng webp để tối ưu dung lượng
                ],
            ];
            $result = $upload->upload($uploadedFile, $uploadOptions);

            return $result['secure_url'];
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Tải Video lên Cloudinary
     */
    static function uploadVideoToCloudinary($uploadedFile, $folder = null)
    {
        global $config;
        $configCloudinary = $config['cloudinary'];
        
        Configuration::instance([
            'cloud' => [
                'cloud_name' => $configCloudinary['cloud_name'],
                'api_key' => $configCloudinary['api_key'],
                'api_secret' => $configCloudinary['api_secret']
            ],
            'url' => [
                'secure' => true
            ]
        ]);

        try {
            $upload = new UploadApi();
            $uploadOptions = [
                'resource_type' => 'video',
                'folder' => $folder ?? $configCloudinary['forders'],
            ];
            $result = $upload->upload($uploadedFile, $uploadOptions);

            return $result['secure_url'];
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Tạo liên kết thanh toán qua cổng VNPay
     */
    static function generateVnPayUrl($orderData)
    {
        date_default_timezone_set('Asia/Ho_Chi_Minh'); 
        global $config;
        $configVnpay = $config['bank']['vnpay'];

        if (empty($configVnpay)) {
            return false;
        }

        $vnp_Url = "https://sandbox.vnpayment.vn/paymentv2/vpcpay.html";
        $vnp_Returnurl = _WEB_ROOT . "/payment-final";
        $vnp_TmnCode = trim($configVnpay['vnp_TmnCode']);
        $vnp_HashSecret = trim($configVnpay['vnp_HashSecret']);

        $vnp_TxnRef = $orderData['order_code'] . "_" . time(); 
        $vnp_OrderInfo = 'vnpay_payment';
        $vnp_OrderType = 'billpayment';
        $vnp_Amount = $orderData['amount'] * 100; // VNPay tính theo đơn vị Xu (x100)
        $vnp_Locale = 'vn';
        
        // Lấy địa chỉ IP của người dùng
        $vnp_IpAddr = $_SERVER['REMOTE_ADDR'];
        if (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $vnp_IpAddr = $_SERVER['HTTP_X_FORWARDED_FOR'];
        }
        if ($vnp_IpAddr == '::1' || $vnp_IpAddr == '') $vnp_IpAddr = '127.0.0.1';

        $inputData = array(
            "vnp_Version" => "2.1.0",
            "vnp_TmnCode" => $vnp_TmnCode,
            "vnp_Amount" => $vnp_Amount,
            "vnp_Command" => "pay",
            "vnp_CreateDate" => date('YmdHis'),
            "vnp_CurrCode" => "VND",
            "vnp_IpAddr" => $vnp_IpAddr,
            "vnp_Locale" => $vnp_Locale,
            "vnp_OrderInfo" => $vnp_OrderInfo,
            "vnp_OrderType" => $vnp_OrderType,
            "vnp_ReturnUrl" => $vnp_Returnurl,
            "vnp_TxnRef" => $vnp_TxnRef,
        );

        if (isset($orderData['bank_code']) && $orderData['bank_code'] != "") {
            $inputData['vnp_BankCode'] = $orderData['bank_code'];
        }

        // Sắp xếp dữ liệu theo thứ tự bảng chữ cái để tạo mã Hash
        ksort($inputData);
        $hashDataArr = [];
        $queryArr = [];

        foreach ($inputData as $key => $value) {
            if ($value === '' || $value === null) continue;
            $hashDataArr[] = urlencode($key) . "=" . urlencode($value);
            $queryArr[]    = urlencode($key) . "=" . urlencode($value);
        }

        $hashdata = implode("&", $hashDataArr);
        $query    = implode("&", $queryArr);

        $vnp_Url = $vnp_Url . "?" . $query; 

        // Tạo mã chữ ký bảo mật HMAC-SHA512
        if (!empty($vnp_HashSecret)) {
            $vnpSecureHash = hash_hmac('sha512', $hashdata, $vnp_HashSecret);
            $vnp_Url .= '&vnp_SecureHash=' . $vnpSecureHash;
        }

        return $vnp_Url;
    }

    /**
     * Thực hiện yêu cầu POST bằng cURL
     */
    private static function execPostRequest($url, $data)
    {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt(
            $ch,
            CURLOPT_HTTPHEADER,
            array(
                'Content-Type: application/json',
                'Content-Length: ' . strlen($data)
            )
        );
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
        $result = curl_exec($ch);
        curl_close($ch);
        return $result;
    }

    /**
     * Tạo liên kết thanh toán qua cổng MoMo (Cổng kiểm thử Sandbox)
     */
    static function generateMomoUrl($orderData)
    {
        global $config;
        $configMomo = $config['bank']['momo'];

        if (empty($configMomo)) {
            return false;
        }

        // MoMo API V2 Endpoint
        $endpoint = "https://test-payment.momo.vn/v2/gateway/api/create";
        
        $partnerCode = trim($configMomo['partner_code']);
        $accessKey = trim($configMomo['access_key']);
        $secretKey = trim($configMomo['secret_key']);

        $requestId = time() . "";
        $orderId = (string)$orderData['order_code']; 
        
        $orderInfo = "momo_payment";
        $amount = (string)$orderData['amount'];
        $redirectUrl = _WEB_ROOT . "/payment-final";
        $ipnUrl = _WEB_ROOT . "/payment-final"; 
        $extraData = "";
        $requestType = "payWithATM"; 

        // Tạo chữ ký (Signature) theo chuẩn V2 của MoMo
        $rawHash = "accessKey=" . $accessKey . 
                   "&amount=" . $amount . 
                   "&extraData=" . $extraData . 
                   "&ipnUrl=" . $ipnUrl . 
                   "&orderId=" . $orderId . 
                   "&orderInfo=" . $orderInfo . 
                   "&partnerCode=" . $partnerCode . 
                   "&redirectUrl=" . $redirectUrl . 
                   "&requestId=" . $requestId . 
                   "&requestType=" . $requestType;

        $signature = hash_hmac("sha256", $rawHash, $secretKey);

        $data = [
            'partnerCode' => $partnerCode,
            'partnerName' => 'Bloom Chic',
            'storeId' => 'BloomChicStore',
            'requestId' => $requestId,
            'amount' => (int)$amount,
            'orderId' => $orderId,
            'orderInfo' => $orderInfo,
            'redirectUrl' => $redirectUrl,
            'ipnUrl' => $ipnUrl,
            'lang' => 'vi',
            'extraData' => $extraData,
            'requestType' => $requestType,
            'signature' => $signature
        ];

        // Gửi yêu cầu đến MoMo để lấy URL thanh toán
        $result = self::execPostRequest($endpoint, json_encode($data));
        $jsonResult = json_decode($result, true);

        // Ghi nhật ký để kiểm tra nếu có lỗi
        error_log("MoMo Request: " . json_encode($data));
        error_log("MoMo Response: " . $result);

        if (isset($jsonResult['resultCode']) && $jsonResult['resultCode'] != 0) {
            error_log("MoMo Error: " . ($jsonResult['message'] ?? 'Unknown error'));
            return null;
        }

        return $jsonResult['payUrl'] ?? null;
    }

    /**
     * Tạo liên kết thanh toán qua cổng OnePay
     */
    static function generateOnePayUrl($orderData)
    {
        global $config;
        $configOnePay = $config['bank']['onepay'];

        if (empty($configOnePay)) {
            return false;
        }

        // Cấu hình OnePay Test (VPC)
        $vpc_Url = "https://mtf.onepay.vn/paygate/vpcpay.do";
        $vpc_Merchant = $configOnePay['merchant_id'];
        $vpc_AccessCode = $configOnePay['access_code'];
        $vpc_HashSecret = $configOnePay['secure_secret'];

        $vpc_ReturnURL = _WEB_ROOT . "/payment-final";
        $vpc_MerchTxnRef = $orderData['order_code'] . "_" . time(); 
        $vpc_OrderInfo = "onepay_payment";
        $vpc_Amount = $orderData['amount'] * 100; // Đơn vị là Xu
        $vpc_TicketNo = $_SERVER['REMOTE_ADDR'];

        $inputData = array(
            "vpc_Version" => "2",
            "vpc_Command" => "pay",
            "vpc_Merchant" => $vpc_Merchant,
            "vpc_AccessCode" => $vpc_AccessCode,
            "vpc_MerchTxnRef" => $vpc_MerchTxnRef,
            "vpc_OrderInfo" => $vpc_OrderInfo,
            "vpc_Amount" => $vpc_Amount,
            "vpc_ReturnURL" => $vpc_ReturnURL,
            "vpc_Locale" => "vn",
            "vpc_TicketNo" => $vpc_TicketNo,
            "vpc_Customer_Email" => "customer@gmail.com", 
            "vpc_Customer_Phone" => "0912345678", 
            "vpc_Customer_Id" => "123", 
        );

        ksort($inputData);

        $hashData = "";
        $vpcUrl = $vpc_Url . "?";
        $appendAmp = 0;

        foreach ($inputData as $key => $value) {
            if (strlen($value) > 0) {
                if ($appendAmp == 1) {
                    $vpcUrl .= '&';
                }
                $vpcUrl .= urlencode($key) . "=" . urlencode($value);
                $appendAmp = 1;
                if ((strlen($value) > 0) && ((substr($key, 0, 4) == "vpc_") || (substr($key, 0, 5) == "user_"))) {
                    $hashData .= $key . "=" . $value . "&";
                }
            }
        }

        // Tạo chữ ký bảo mật cho OnePay
        $hashData = rtrim($hashData, "&");
        if (strlen($vpc_HashSecret) > 0) {
            $vpcSecureHash = strtoupper(hash_hmac('sha256', $hashData, pack('H*', $vpc_HashSecret)));
            $vpcUrl .= "&vpc_SecureHash=" . $vpcSecureHash;
        }

        return $vpcUrl;
    }

    /**
     * Tạo nội dung HTML của hóa đơn để xuất sang tệp PDF
     */
    static private function getHTMLPurchaseDataToPDF($dataInfo, $products)
    {
        ob_start();
?>
        <html>

        <head>
            <title>Biên nhận mua hàng - <?= $dataInfo['order_code'] ?></title>
        </head>

        <body>
            <div style="text-align:right;">
                <b>Người gửi:</b> <?= $dataInfo['sender'] ?>
            </div>
            <div style="text-align: left; border-top: 1px solid #000; padding-top: 10px;">
                <table style="width: 100%;">
                    <tr>
                        <td style="font-size: 26px; color: #1a1a1a; text-transform: uppercase; font-weight: bold; width: 35%;">HOÁ ĐƠN</td>
                        <td style="text-align: right; width: 65%;">
                            <?php 
                                $statusName = strtoupper($dataInfo['order_status_name'] ?? 'CHƯA XÁC ĐỊNH');
                                $statusColor = '#7f8c8d'; 
                                if ($dataInfo['order_status_id'] == 4) $statusColor = '#27ae60'; 
                                if ($dataInfo['order_status_id'] == 5) $statusColor = '#e74c3c'; 
                                if ($dataInfo['order_status_id'] == 1) $statusColor = '#f39c12'; 
                                if ($dataInfo['order_status_id'] == 2) $statusColor = '#3498db'; 
                            ?>
                            <div style="font-size: 12px; font-weight: bold; color: <?= $statusColor ?>; border: 2px solid <?= $statusColor ?>; padding: 6px 15px; display: inline-block; white-space: nowrap;">
                                &nbsp; TRẠNG THÁI: <?= $statusName ?> &nbsp;
                            </div>
                        </td>
                    </tr>
                </table>
            </div>
            <table style="line-height: 1.5;">
                <tr>
                    <td><b>Hoá đơn:</b> #<?= $dataInfo['order_code'] ?>
                    </td>
                    <td style="text-align:right;"><b>Người nhận:</b></td>
                </tr>
                <tr>
                    <td><b>Ngày đặt hàng:</b> <?= date('d F Y', strtotime($dataInfo['order_date'])) ?></td>
                    <td style="text-align:right;"><?= $dataInfo['address'] ?></td>
                </tr>
            </table>
            <div></div>
            <div style="border-bottom:1px solid #000;">
                <table style="line-height: 2;">
                    <tr style="font-weight: bold;border:1px solid #cccccc;background-color:#f2f2f2;">
                        <td style="border:1px solid #cccccc;width:200px;">Mặt hàng</td>
                        <td style="text-align:right;border:1px solid #cccccc;width:85px">Đơn giá</td>
                        <td style="text-align:right;border:1px solid #cccccc;width:75px;">Số lượng</td>
                        <td style="text-align:right;border:1px solid #cccccc;">Tổng</td>
                    </tr>
                    <?php
                    $subtotal = 0;
                    foreach ($products as $product) {
                        extract($product);
                        $subtotal += $sub_total;
                    ?>
                        <tr>
                            <td style="border:1px solid #cccccc;"><?= $title ?></td>
                            <td style="text-align:right; border:1px solid #cccccc;"><?= Format::formatCurrency($price) ?></td>
                            <td style="text-align:right; border:1px solid #cccccc;"><?= $quantity ?></td>
                            <td style="text-align:right; border:1px solid #cccccc;"><?= Format::formatCurrency($sub_total) ?></td>
                        </tr>
                    <?php
                    }
                    ?>

                    <?php 
                    $ship_fee = ($shipping_coupon_id > 0) ? 0 : 30000;
                    $discount_amount = ($subtotal + $ship_fee) - $total_money;
                    if ($discount_amount < 0) $discount_amount = 0;
                    ?>

                    <tr style="font-weight: bold;">
                        <td colspan="3" style="text-align:right;">Tạm tính: </td>
                        <td style="text-align:right;"><?= Format::formatCurrency($subtotal); ?></td>
                    </tr>

                    <tr style="font-weight: bold;">
                        <td colspan="3" style="text-align:right;">Phí vận chuyển: </td>
                        <td style="text-align:right;"><?= Format::formatCurrency($ship_fee); ?></td>
                    </tr>

                    <tr style="font-weight: bold;">
                        <td colspan="3" style="text-align:right;">Giảm giá: </td>
                        <td style="text-align:right;">- <?= Format::formatCurrency($discount_amount); ?></td>
                    </tr>

                    <tr style="font-weight: bold;">
                        <td colspan="3" style="text-align:right;">Thành tiền: </td>
                        <td style="text-align:right;"><?= Format::formatCurrency($total_money); ?></td>
                    </tr>
                </table>
            </div>
            <p><i>Cảm ơn quý khách đã mua sắm tại cửa hàng của chúng tôi!</i></p>
        </body>

        </html>
<?php
        return ob_get_clean();
    }

    /**
     * Tạo tệp PDF hóa đơn bằng thư viện TCPDF
     */
    static function generatePDF($dataInfo, $products, $action = '')
    {
        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
        $pdf->SetAutoPageBreak(true, PDF_MARGIN_BOTTOM);
        $pdf->SetHeaderData(
            '',
            PDF_HEADER_LOGO_WIDTH,
            '',
            '',
            array(0, 0, 0),
            array(255, 255, 255)
        );
        $pdf->SetTitle('Hoá đơn - ' . $dataInfo['order_code']);
        $pdf->SetMargins(20, 10, 20, true);
        $pdf->SetFont('dejavusans', '', 11);

        $pdf->AddPage();

        // Chèn nội dung HTML vào PDF
        $pdf->writeHTML(self::getHTMLPurchaseDataToPDF($dataInfo, $products), true, false, true, false, '');

        $filename = "hoa-don-" . $dataInfo['order_code'];
        ob_end_clean();
        
        // Nếu là hành động 'print', trả về nội dung nhị phân để Client xử lý
        if ($action == 'print') {
            $pdfContent = $pdf->Output($filename . '.pdf', 'S');
            return $pdfContent;
        }
        
        // Mặc định là tải về máy người dùng
        $pdf->Output($filename . '.pdf', 'D');
    }
}
