<?php
class Checkout extends Controller
{
    use SweetAlert;
    private $req = null;
    private $res = null;
    private $paymentModel;
    private $userModel;
    private $productModel;
    private $cartModel;
    private $couponModel;
    private $orderModel;
    private $addressModel;
    private $walletModel;
    private $user_id = null;

    public function __construct()
    {
        $this->req = new Request;
        $this->res = new Response;
        $this->paymentModel = $this->model('PaymentModel');
        $this->userModel = $this->model('UserModel');
        $this->cartModel = $this->model('CartModel');
        $this->couponModel = $this->model('CouponModel');
        $this->orderModel = $this->model('OrderModel');
        $this->productModel = $this->model('ProductModel');
        $this->addressModel = $this->model('AddressModel');
        $this->walletModel = $this->model('WalletModel');
        $this->user_id = ViewShare::$dataShare['userData']['user_id'] ?? '';
    }

    function Default()
    {
        if (!$this->req->isPost()) {
            $toatMessage = Session::get('toastMessage');
            $toastType = Session::get('toastType');
            $this->ToastSession($toatMessage, $toastType);
        }
        $ids = $this->req->getFields()['ids'] ?? null;
        if (!empty($ids)) {
            $idsArr = explode(',', $ids);
            $dataCart = $this->cartModel->getCartByIds($this->user_id, $idsArr);
        } else {
            return $this->res->setToastSession('warning', 'Vui lòng chọn sản phẩm trong giỏ hàng để thanh toán.', 'cart');
        }

        //Kiem tra da co san pham trong gio hang chua
        if (empty($dataCart)) {
            return $this->res->setToastSession('warning', 'Vui lòng chọn sản phẩm để thanh toán.', 'home');
        }


        $dataAddress = $this->addressModel->getAllByUser($this->user_id);
        $dataPaymentMethod = $this->paymentModel->getAllPaymentMethod();
        $dataCouponRaw = $this->couponModel->getAllCoupon();
        $dataCoupon = [];
        if (!empty($dataCouponRaw)) {
            foreach ($dataCouponRaw as $cp) {
                $usedCount = $this->couponModel->countCouponUsage($this->user_id, $cp['id']);
                $hasGlobalQuantity = $cp['quantity'] > 0;
                $isUnderPersonalLimit = ($cp['limit_per_user'] == 0) || ($usedCount < $cp['limit_per_user']);

                if ($hasGlobalQuantity && $isUnderPersonalLimit) {
                    $dataCoupon[] = $cp;
                }
            }
        }



        // handle khi co datacart
        if (!empty($dataCart)) {
            // Stage 1: Group by cart_item_id to collect all attributes for each unique selection
            $itemsBySelection = [];
            foreach ($dataCart as $item) {
                $cid = $item['cart_item_id'];
                if (!isset($itemsBySelection[$cid])) {
                    $itemsBySelection[$cid] = $item;
                    $itemsBySelection[$cid]['attribute_values'] = $item['attribute_value'] ? [$item['attribute_value']] : [];
                } else {
                    if ($item['attribute_value']) {
                        $itemsBySelection[$cid]['attribute_values'][] = $item['attribute_value'];
                    }
                }
            }

            // Stage 2: Consolidate identical variants across selections and SUM quantities
            $dataCartNew = [];
            foreach ($itemsBySelection as $item) {
                // Use variant ID or a product fallback for simple products
                $key = $item['product_variant_id'] ?: ('simple_' . $item['product_id']);

                if (!isset($dataCartNew[$key])) {
                    $item['attribute_values'] = array_unique($item['attribute_values']);
                    $dataCartNew[$key] = $item;
                } else {
                    // Cập nhật số lượng nếu đã có
                    $dataCartNew[$key]['quantity'] += $item['quantity'];
                }
            }

            // Final formatting of attributes
            foreach ($dataCartNew as $key => $item) {
                $dataCartNew[$key]['attribute_values'] = implode(' - ', $item['attribute_values']);
            }

            $dataCartNew = array_values($dataCartNew);
        }

        $subtotal = 0;
        foreach ($dataCartNew as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $shipping_fee = 30000;
        $this->view('layoutClient', [
            'title' => 'Thanh toán',
            'currentPath' => '',
            'pages' => 'checkout/checkout',
            'dataPaymentMethod' => $dataPaymentMethod,
            'dataAddress' => $dataAddress,
            'dataCart' => $dataCartNew,
            'dataCoupon' => $dataCoupon,
            'shipping_fee' => $shipping_fee,
            'subtotal' => $subtotal,
        ]);
    }

    function checkoutFinal()
    {
        $dataPost = $this->req->getFields();
        $ids = $dataPost['cart_item_ids'] ?? null;
        if (!empty($ids)) {
            $idsArr = explode(',', $ids);
            $dataCart = $this->cartModel->getCartByIds($this->user_id, $idsArr);
        } else {
            return $this->res->setToastSession('error', 'Không tìm thấy danh sách sản phẩm thanh toán. Vui lòng thử lại.', 'cart');
        }
        $totalPrice = null;

        // handle khi co datacart
        if (!empty($dataCart)) {
            // Stage 1: Group by cart_item_id
            $itemsBySelection = [];
            foreach ($dataCart as $item) {
                $cid = $item['cart_item_id'];
                if (!isset($itemsBySelection[$cid])) {
                    $itemsBySelection[$cid] = $item;
                    $itemsBySelection[$cid]['attribute_values'] = $item['attribute_value'] ? [$item['attribute_value']] : [];
                } else {
                    if ($item['attribute_value']) {
                        $itemsBySelection[$cid]['attribute_values'][] = $item['attribute_value'];
                    }
                }
            }

            // Stage 2: Consolidate variants and SUM quantities
            $dataCartNew = [];
            foreach ($itemsBySelection as $item) {
                $key = $item['product_variant_id'] ?: ('simple_' . $item['product_id']);

                if (!isset($dataCartNew[$key])) {
                    $item['attribute_values'] = array_unique($item['attribute_values']);
                    $dataCartNew[$key] = $item;
                } else {
                    $dataCartNew[$key]['quantity'] += $item['quantity'];
                }
            }

            foreach ($dataCartNew as $key => $item) {
                $dataCartNew[$key]['attribute_values'] = implode(' - ', $item['attribute_values']);
            }

            $dataCartNew = array_values($dataCartNew);
        }
        $subtotal = 0;
        foreach ($dataCartNew as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        $shipping_fee = 30000; // Base shipping fee
        $totalPrice = $subtotal + $shipping_fee;

        // Đặt quy tắc
        $this->req->rules([
            'fullname' => 'required',
            'phone' => 'required|phone',
            'address' => 'required',
        ]);

        // Đặt tin nhắn
        $this->req->message([
            'fullname.required' => 'Vui lòng không để trống họ và tên.',
            'phone.required' => 'Vui lòng không để trống số điện thoại.',
            'phone.phone' => 'Vui lòng nhập đúng số điện thoại.',
            'address.required' => 'Vui lòng không để trống địa chỉ.',
        ]);

        //Bat dau kiem tra da nhap dia chi hay chua
        $this->req->validate();
        $dataError = $this->req->errors();
        // Neu co loi validate se hien loi
        if (!empty($dataError)) {
            return $this->res->setToastSession('error', reset($dataError), 'checkout');
        }

        //Kiem tra da chon hinh thuc thanh toan hay chua
        if (!isset($dataPost['payment_method'])) {
            return $this->res->setToastSession('error', 'Vui lòng chọn hình thức thanh toán.', 'checkout');
        }

        $order_code = Format::generateRandomString(5) . time();

        $dataInsertOrder = [
            'order_code' => $order_code,
            'user_id' => $this->user_id,
            'fullname' => $dataPost['fullname'] ?? '',
            'phone' => $dataPost['phone'] ?? '',
            'address' => $dataPost['address'] ?? '',
            'note' => $dataPost['note'] ?? '',
            'coupon_id' => 0,
            'shipping_coupon_id' => 0,
            'total_money' => $totalPrice, // Initial total with shipping
            'order_status_id' => 1,
        ];

        $discountAmount = 0;

        // Process Main Discount Coupon
        if (!empty($dataPost['coupon_code']) && $dataPost['coupon_code'] != 0) {
            $dataCoupon = $this->couponModel->getOneCouponCode($dataPost['coupon_code']);
            if (empty($dataCoupon) || strtotime($dataCoupon['expired']) < time() || $dataCoupon['quantity'] == 0 || $dataCoupon['status'] == 0 || $dataCoupon['type'] == 1) {
                return $this->res->setToastSession('error', 'Mã giảm giá đơn hàng không hợp lệ hoặc mã này dành cho vận chuyển.', 'checkout');
            }

            // Kiểm tra giới hạn sử dụng
            if ($this->user_id && $dataCoupon['limit_per_user'] > 0) {
                $usageCount = $this->couponModel->countCouponUsage($this->user_id, $dataCoupon['id']);
                if ($usageCount >= $dataCoupon['limit_per_user']) {
                    return $this->res->setToastSession('error', 'Bạn đã hết lượt sử dụng mã giảm giá này.', 'checkout');
                }
            }

            // Kiểm tra hạn chế danh mục
            $eligibleAmount = $subtotal;
            if ($dataCoupon['is_all_product'] == 0) {
                $allowedCates = $this->couponModel->getCouponCategories($dataCoupon['id']);
                $allowedCateIds = array_column($allowedCates, 'category_id');
                $eligibleAmount = 0;
                foreach ($dataCart as $item) {
                    $prod = $this->productModel->getOneProd($item['product_id']);
                    if (in_array($prod['cate_id'], $allowedCateIds)) {
                        $eligibleAmount += ($item['price'] * $item['quantity']);
                    }
                }
                if ($eligibleAmount <= 0) {
                    return $this->res->setToastSession('error', 'Mã giảm giá không áp dụng cho các sản phẩm trong giỏ hàng.', 'checkout');
                }
            }

            if ($dataCoupon['min_amount'] > $eligibleAmount) {
                return $this->res->setToastSession('error', 'Chưa đạt giá trị tối thiểu để áp dụng mã giảm giá này.', 'checkout');
            }

            preg_match('/(\d+)(%)/', $dataCoupon['value'], $couponValueArr);
            if (!empty($couponValueArr) && end($couponValueArr) == '%') {
                $discountAmount = $eligibleAmount * ($couponValueArr[1] / 100);
            } else {
                $discountAmount = min((float) $dataCoupon['value'], $eligibleAmount);
            }
            $dataInsertOrder['coupon_id'] = $dataCoupon['id'];
        }

        // Process Shipping Voucher
        if (!empty($dataPost['shipping_coupon_code']) && $dataPost['shipping_coupon_code'] != 0) {
            $dataShipCoupon = $this->couponModel->getOneCouponCode($dataPost['shipping_coupon_code']);
            if (empty($dataShipCoupon) || $dataShipCoupon['min_amount'] > $subtotal || strtotime($dataShipCoupon['expired']) < time() || $dataShipCoupon['quantity'] == 0 || $dataShipCoupon['status'] == 0 || $dataShipCoupon['type'] != 1) {
                return $this->res->setToastSession('error', 'Mã vận chuyển không hợp lệ hoặc đã hết hạn.', 'checkout');
            }

            // Kiểm tra giới hạn sử dụng
            if ($this->user_id && $dataShipCoupon['limit_per_user'] > 0) {
                $usageCount = $this->couponModel->countCouponUsage($this->user_id, $dataShipCoupon['id']);
                if ($usageCount >= $dataShipCoupon['limit_per_user']) {
                    return $this->res->setToastSession('error', 'Bạn đã hết lượt sử dụng mã freeship này.', 'checkout');
                }
            }

            // Kiểm tra giới hạn danh mục để được Freeship
            if ($dataShipCoupon['is_all_product'] == 0) {
                $allowedShipCates = $this->couponModel->getCouponCategories($dataShipCoupon['id']);
                $allowedShipCateIds = array_column($allowedShipCates, 'category_id');
                $hasEligibleItem = false;
                foreach ($dataCart as $item) {
                    $prod = $this->productModel->getOneProd($item['product_id']);
                    if (in_array($prod['cate_id'], $allowedShipCateIds)) {
                        $hasEligibleItem = true;
                        break;
                    }
                }
                if (!$hasEligibleItem) {
                    return $this->res->setToastSession('error', 'Mã freeship không áp dụng cho các sản phẩm trong giỏ hàng.', 'checkout');
                }
            }

            $shipping_fee = 0; // Áp mã Freeship -> phí vận chuyển còn 0đ
            $dataInsertOrder['shipping_coupon_id'] = $dataShipCoupon['id'];
        }

        // Calculate Final Total Price
        $totalPrice = $subtotal - $discountAmount + $shipping_fee;
        if ($totalPrice < 0) {
            $totalPrice = 0;
        }

        $dataInsertOrder['total_money'] = $totalPrice;


        //Bat dau kiem tra hinh thuc thanh toan
        $paymentMethodArr = explode('-', $dataPost['payment_method']);
        $payment_method_id = reset($paymentMethodArr);

        //Thanh toan khi nhan hang
        if (trim(end($paymentMethodArr)) == 'cash_on_delivery') {
            return $this->handlePaymentMethod($dataInsertOrder, $dataCartNew, $payment_method_id);
        }

        // Thanh toan khi dung vnpay
        if (trim(end($paymentMethodArr)) == 'vnpay') {

            $dataOrderTemp = [
                'payment_method_id' => $payment_method_id,
                'dataInsertOrder' => $dataInsertOrder,
                'dataCartNew' => $dataCartNew,
            ];

            $bankUrl = Services::generateVnPayUrl([
                'amount' => $dataInsertOrder['total_money'],
                'order_code' => $dataInsertOrder['order_code'],
            ]);


            if (!empty($bankUrl)) {
                //Set tam vao data vao cookie
                Cookie::set('dataOrderTemp', json_encode($dataOrderTemp));
                header('location: ' . $bankUrl);
                return;
            }

            return $this->res->setToastSession('error', 'Phương thức thanh toán lỗi vui lòng thử lại.', 'home');
        }


        // Thanh toan khi dung momo
        if (trim(end($paymentMethodArr)) == 'momo') {

            $dataOrderTemp = [
                'payment_method_id' => $payment_method_id,
                'dataInsertOrder' => $dataInsertOrder,
                'dataCartNew' => $dataCartNew,
            ];

            $bankUrl = Services::generateMomoUrl([
                'amount' => $dataInsertOrder['total_money'],
                'order_code' => $dataInsertOrder['order_code'],
            ]);


            if (!empty($bankUrl)) {
                //Set tam vao data vao cookie
                Cookie::set('dataOrderTemp', json_encode($dataOrderTemp));
                header('location: ' . $bankUrl);
                return;
            }
            return $this->res->setToastSession('error', 'Phương thức thanh toán lỗi vui lòng thử lại.', 'home');
        }

        // Thanh toan bang vi dien tu noi bo
        if (trim(end($paymentMethodArr)) == 'wallet') {
            $currentBalance = $this->walletModel->getBalance($this->user_id);
            if ($currentBalance < $dataInsertOrder['total_money']) {
                return $this->res->setToastSession('error', 'Số dư Ví tiền của bạn không đủ để thanh toán.', 'checkout');
            }

            // Deduct balance
            $deduct = $this->walletModel->updateBalance($this->user_id, $dataInsertOrder['total_money'], 'out', 'Thanh toán cho đơn hàng ' . $dataInsertOrder['order_code']);
            if (!$deduct) {
                return $this->res->setToastSession('error', 'Lỗi trừ tiền trong ví. Vui lòng thử lại.', 'checkout');
            }

            // Ghi nhan payment_transaction_id fake de danh dau da thanh toan
            $dataGet = [
                'wallet_payment' => true
            ];

            return $this->handlePaymentMethod($dataInsertOrder, $dataCartNew, $payment_method_id, $dataGet);
        }

        // Thanh toan khi dung onepay
        if (trim(end($paymentMethodArr)) == 'onepay') {

            $dataOrderTemp = [
                'payment_method_id' => $payment_method_id,
                'dataInsertOrder' => $dataInsertOrder,
                'dataCartNew' => $dataCartNew,
            ];

            $bankUrl = Services::generateOnePayUrl([
                'amount' => $dataInsertOrder['total_money'],
                'order_code' => $dataInsertOrder['order_code'],
            ]);


            if (!empty($bankUrl)) {
                //Set tam vao data vao cookie
                Cookie::set('dataOrderTemp', json_encode($dataOrderTemp));
                header('location: ' . $bankUrl);
                return;
            }
            return $this->res->setToastSession('error', 'Phương thức thanh toán lỗi vui lòng thử lại.', 'home');
        }
    }
    private function handlePaymentMethod($dataInsertOrder, $dataCartNew, $payment_method_id, $dataGet = [])
    {

        // Them vao hoa don va hoa don chi tiet
        $createOrder = $this->orderModel->addNewOrder($dataInsertOrder);
        $cart_id = $dataCartNew[0]['cart_id'];
        $payment_transaction_id = 0;



        if (!$createOrder) {
            return $this->res->setToastSession('error', 'Đặt hàng thất bại vui lòng thử lại.', 'checkout');
        }

        $order_id = $this->db->lastInsertId();

        foreach ($dataCartNew as $orderItem) {

            $createOrderItem = $this->orderModel->addNewOrderItem([
                'order_id' => $order_id,
                'product_variant_id' => $orderItem['product_variant_id'],
                'price' => $orderItem['price'],
                'quantity' => $orderItem['quantity'],
                'total_money' => $orderItem['price'] * $orderItem['quantity'],
            ]);

            // Hold Inventory: Trừ số lượng tồn kho tạm thời ngay lúc đặt thành công
            $dataProductVariant = $this->productModel->getOneProdVariant($orderItem['product_variant_id']);
            if ($dataProductVariant) {
                $this->productModel->updateProductVariant($orderItem['product_variant_id'], [
                    'quantity' => max(0, $dataProductVariant['variant_quantity'] - $orderItem['quantity'])
                ]);
            }

            //Them vao order item
            if (!$createOrderItem) {
                return $this->res->setToastSession('error', 'Đặt hàng thất bại vui lòng thử lại.', 'checkout');
            }
        }



        // xu ly payment_transactions
        if (!empty($dataGet)) {

            //VNPAY
            if (isset($dataGet['vnp_OrderInfo']) && $dataGet['vnp_OrderInfo'] == 'vnpay_payment') {

                $createPaymentTransactions = $this->paymentModel->addNewPaymentTransactions([
                    'bankCode' => $dataGet['vnp_BankCode'],
                    'bankTranNo' => $dataGet['vnp_BankTranNo'],
                    'cardType' => $dataGet['vnp_CardType'],
                    'payDate' => $dataGet['vnp_PayDate'],
                    'transactionNo' => $dataGet['vnp_TransactionNo'],
                    'secureHash' => $dataGet['vnp_SecureHash'],
                ]);
                if (!$createPaymentTransactions) {
                    return $this->res->setToastSession('error', 'Đặt hàng thất bại vui lòng thử lại.', 'checkout');
                }

                $payment_transaction_id = $this->db->lastInsertId();
            }

            // WALLET
            if (isset($dataGet['wallet_payment'])) {
                $createPaymentTransactions = $this->paymentModel->addNewPaymentTransactions([
                    'bankCode' => 'WALLET',
                    'bankTranNo' => 'WL' . time(),
                    'cardType' => 'Ví Nội Bộ',
                    'payDate' => date('Y-m-d H:i:s'),
                    'transactionNo' => 'WL' . time(),
                    'secureHash' => 'N/A',
                ]);
                if (!$createPaymentTransactions) {
                    return $this->res->setToastSession('error', 'Lỗi lưu giao dịch thanh toán ví.', 'checkout');
                }

                $payment_transaction_id = $this->db->lastInsertId();
            }

            // MOMO V2
            if ($dataGet['orderInfo'] == 'momo_payment') {

                $createPaymentTransactions = $this->paymentModel->addNewPaymentTransactions([
                    'bankCode' => 'MOMO',
                    'bankTranNo' => $dataGet['transId'],
                    'cardType' => $dataGet['payType'],
                    'payDate' => date('Y-m-d H:i:s', ($dataGet['responseTime'] / 1000)), // MoMo V2 uses milliseconds
                    'transactionNo' => $dataGet['transId'],
                    'secureHash' => $dataGet['signature'],
                ]);
                if (!$createPaymentTransactions) {
                    return $this->res->setToastSession('error', 'Đặt hàng thất bại vui lòng thử lại.', 'checkout');
                }

                $payment_transaction_id = $this->db->lastInsertId();
            }

            // ZALOPAY
        }

        //Them vao payment

        $createPayment = $this->paymentModel->addNewPayment([
            'order_id' => $order_id,
            'payment_method_id' => $payment_method_id,
            'payment_transaction_id' => $payment_transaction_id,
        ]);

        if (!$createPayment) {
            return $this->res->setToastSession('error', 'Đặt hàng thất bại vui lòng thử lại.', 'checkout');
        }


        // Dat hang thanh cong se xoa cac san pham da dat trong gio hang
        foreach ($dataCartNew as $orderItem) {
            $this->cartModel->deleteCartItem($orderItem['cart_item_id']);
        }

        // Kiem tra xem gio hang con san pham khong, neu khong con thi xoa luon gio hang (cart)
        $remainingCart = $this->cartModel->getAllCart($this->user_id);
        if (empty($remainingCart)) {
            $this->cartModel->deleteAllCart($cart_id);
        }

        // xóa cookie
        Cookie::unsetCookie('dataOrderTemp');

        return $this->res->setToastSession('success', 'Bạn đã đặt hàng thành công.', 'my-order');
    }



    //Xử lý khi có thanh toán online
    function paymentFinal()
    {
        $dataOrderTemp = json_decode(Cookie::get('dataOrderTemp'), 1);
        if (empty($dataOrderTemp)) {
            return $this->res->redirect('home');
        }
        $dataGet = $this->req->getFields();
        unset($dataGet['url']);

        $dataInsertOrder = $dataOrderTemp['dataInsertOrder'];
        $dataCartNew = $dataOrderTemp['dataCartNew'];
        $payment_method_id = $dataOrderTemp['payment_method_id'];


        //Kiem tra do la hinh thuc thanh toan nao

        // Thanh toan vnpay
        if (isset($dataGet['vnp_OrderInfo']) && $dataGet['vnp_OrderInfo'] == 'vnpay_payment' && isset($dataGet['vnp_ResponseCode']) && $dataGet['vnp_ResponseCode'] == '00') {
            global $config;
            $vnp_SecureHash = $dataGet['vnp_SecureHash'] ?? '';

            $inputData = [];
            foreach ($dataGet as $key => $value) {
                if (substr($key, 0, 4) == "vnp_" && $key != 'vnp_SecureHash') {
                    $inputData[$key] = $value;
                }
            }
            ksort($inputData);

            $hashDataArr = [];
            foreach ($inputData as $key => $value) {
                $hashDataArr[] = urlencode($key) . "=" . urlencode($value);
            }
            $hashData = implode("&", $hashDataArr);

            $vnp_HashSecret = trim($config['bank']['vnpay']['vnp_HashSecret'] ?? '');
            $secureHash = hash_hmac('sha512', $hashData, $vnp_HashSecret);

            if ($secureHash === $vnp_SecureHash) {
                return $this->handlePaymentMethod($dataInsertOrder, $dataCartNew, $payment_method_id, $dataGet);
            } else {
                Cookie::unsetCookie('dataOrderTemp');
                return $this->res->setToastSession('error', 'CẢNH BÁO: Chữ ký thanh toán không hợp lệ. Đã chặn giao dịch!', 'checkout');
            }
        }

        // Thanh toan momo V2
        if (isset($dataGet['orderInfo']) && $dataGet['orderInfo'] == 'momo_payment' && isset($dataGet['resultCode']) && $dataGet['resultCode'] == '0') {
            global $config;
            $partnerCode = $dataGet['partnerCode'] ?? '';
            $orderId = $dataGet['orderId'] ?? '';
            $requestId = $dataGet['requestId'] ?? '';
            $amount = $dataGet['amount'] ?? '';
            $orderInfo = $dataGet['orderInfo'] ?? '';
            $orderType = $dataGet['orderType'] ?? '';
            $transId = $dataGet['transId'] ?? '';
            $resultCode = $dataGet['resultCode'] ?? '';
            $message = $dataGet['message'] ?? '';
            $payType = $dataGet['payType'] ?? '';
            $responseTime = $dataGet['responseTime'] ?? '';
            $extraData = $dataGet['extraData'] ?? '';
            $momoSignature = $dataGet['signature'] ?? '';

            $accessKey = trim($config['bank']['momo']['access_key'] ?? '');
            $secretKey = trim($config['bank']['momo']['secret_key'] ?? '');

            $rawHash = "accessKey=" . $accessKey .
                "&amount=" . $amount .
                "&extraData=" . $extraData .
                "&message=" . $message .
                "&orderId=" . $orderId .
                "&orderInfo=" . $orderInfo .
                "&orderType=" . $orderType .
                "&partnerCode=" . $partnerCode .
                "&payType=" . $payType .
                "&requestId=" . $requestId .
                "&responseTime=" . $responseTime .
                "&resultCode=" . $resultCode .
                "&transId=" . $transId;

            $expectedSignature = hash_hmac("sha256", $rawHash, $secretKey);

            if ($expectedSignature === $momoSignature) {
                return $this->handlePaymentMethod($dataInsertOrder, $dataCartNew, $payment_method_id, $dataGet);
            } else {
                Cookie::unsetCookie('dataOrderTemp');
                return $this->res->setToastSession('error', 'CẢNH BÁO: Chữ ký thanh toán MoMo không hợp lệ. Đã chặn giao dịch!', 'checkout');
            }
        }

        // Thanh toan onepay
        if (isset($dataGet['vpc_OrderInfo']) && $dataGet['vpc_OrderInfo'] == 'onepay_payment' && isset($dataGet['vpc_TxnResponseCode']) && $dataGet['vpc_TxnResponseCode'] == '0') {
            return $this->handlePaymentMethod($dataInsertOrder, $dataCartNew, $payment_method_id, $dataGet);
        }

        // Neu thanh toan that bai 
        Cookie::unsetCookie('dataOrderTemp');
        return $this->res->setToastSession('error', 'Đặt hàng thất bại vui lòng thử lại.', 'checkout');
    }

    // Xu ly trang thai don hang
    function updateOrderStatus()
    {
        if (!$this->req->isPost()) {
            return $this->res->redirect('my-account');
        }

        $dataPost = $this->req->getFields();

        if (empty($dataPost['order_id']) || empty($dataPost['order_status_id'])) {
            return $this->res->setToastSession('error', 'Có lỗi xảy ra vui lòng thử lại', 'my-account');
        }

        $updateStatus = $this->orderModel->updateOrder($dataPost['order_id'], [
            'order_status_id' => $dataPost['order_status_id']
        ]);

        if (!$updateStatus) {
            return $this->res->setToastSession('error', 'Có lỗi xảy ra vui lòng thử lại', 'my-account');
        }

        if ($dataPost['order_status_id'] == 4) {
            $dataOrderItem = $this->orderModel->getOderItem($dataPost['order_id']);

            foreach ($dataOrderItem as $orderItem) {
                $product_variant_id = $orderItem['product_variant_id'];
                $order_quantity = $orderItem['quantity'];

                $dataProductVariant = $this->productModel->getOneProdVariant($product_variant_id);
                // Cập nhật luot ban

                $this->productModel->updateProduct($dataProductVariant['prod_id'], [
                    'sold' => $dataProductVariant['sold'] + $order_quantity
                ]);
            }
        }

        // Auto-refund for prepaid orders when cancelled (VNPAY, MOMO, Wallet)
        if ($dataPost['order_status_id'] == 5) {
            // Restore inventory (Restock)
            $dataOrderItem = $this->orderModel->getOderItem($dataPost['order_id']);
            foreach ($dataOrderItem as $orderItem) {
                $product_variant_id = $orderItem['product_variant_id'];
                $order_quantity = $orderItem['quantity'];
                $dataProductVariant = $this->productModel->getOneProdVariant($product_variant_id);
                if ($dataProductVariant) {
                    $this->productModel->updateProductVariant($product_variant_id, [
                        'quantity' => $dataProductVariant['variant_quantity'] + $order_quantity
                    ]);
                }
            }

            $payment = $this->paymentModel->getPaymentByOrderId($dataPost['order_id']);
            if ($payment && $payment['payment_transaction_id'] > 0) {
                // Nhận đơn đặt hàng với truy vấn thô để đảm bảo các trường user_id và Total_money
                $order = $this->db->query("SELECT id, user_id, total_money, order_code FROM orders WHERE id = " . intval($dataPost['order_id']) . " LIMIT 1")->fetch(PDO::FETCH_ASSOC);
                if ($order && !empty($order['user_id'])) {
                    $refundSuccess = $this->walletModel->updateBalance(
                        $order['user_id'],
                        $order['total_money'],
                        'in',
                        'Hoàn tiền đơn hàng huỷ: ' . $order['order_code']
                    );
                    if ($refundSuccess) {
                        return $this->res->setToastSession('success', 'Hủy đơn thành công. Tiền đã được hoàn về Ví tiền của bạn.', 'my-order');
                    }
                }
            }
        }

        return $this->res->setToastSession('success', 'Bạn đã Cập nhật đơn hàng thành công.', 'my-order');
    }
}

