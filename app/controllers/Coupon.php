<?php

class Coupon extends Controller
{

    private $couponModel;
    private $res = null;

    function __construct()
    {
        $this->couponModel = $this->model('CouponModel');
        $this->res = new Response;
    }
    function Default()
    {

        $dataCoupon = $this->couponModel->getAllCoupon();

        $this->view('layoutClient', [
            'title' => 'Ưu đãi dành riêng cho bạn',
            'currentPath' => 'coupon',
            'pages' => 'coupon/coupon',
            'dataCoupon' => $dataCoupon,

        ]);
    }

    function applyCouponApi($code, $totalPrice)
    {
        $user_id = ViewShare::$dataShare['userData']['user_id'] ?? null;
        $dataCoupon = $this->couponModel->getOneCouponCode($code);

        // 1. Basic validation
        if (empty($dataCoupon) || $dataCoupon['min_amount'] > $totalPrice || strtotime($dataCoupon['expired']) < time() || $dataCoupon['quantity'] == 0 || $dataCoupon['status'] == 0) {
            echo $this->res->dataApi('400', 'Mã giảm giá đã hết hạn hoặc không phù hợp.', []);
            return;
        }

        // 2. Kiểm tra giới hạn sử dụng của mỗi người dùng
        if ($user_id && $dataCoupon['limit_per_user'] > 0) {
            $usageCount = $this->couponModel->countCouponUsage($user_id, $dataCoupon['id']);
            if ($usageCount >= $dataCoupon['limit_per_user']) {
                echo $this->res->dataApi('400', 'Bạn đã hết lượt sử dụng mã giảm giá này.', []);
                return;
            }
        }

        // 3. Kiểm tra hạn chế danh mục
        $discountItemsTotalPrice = $totalPrice;
        if ($dataCoupon['is_all_product'] == 0) {
            $cartModel = $this->model('CartModel');
            $productModel = $this->model('ProductModel');
            $dataCart = $cartModel->getAllCart($user_id);
            
            $allowedCates = $this->couponModel->getCouponCategories($dataCoupon['id']);
            $allowedCateIds = array_column($allowedCates, 'category_id');

            $eligibleAmount = 0;
            foreach ($dataCart as $item) {
                $prod = $productModel->getOneProd($item['product_id']);
                if (in_array($prod['cate_id'], $allowedCateIds)) {
                    $eligibleAmount += $item['totalPrice'];
                }
            }

            if ($eligibleAmount <= 0) {
                echo $this->res->dataApi('400', 'Mã giảm giá không áp dụng cho các sản phẩm trong giỏ hàng.', []);
                return;
            }
            // For percentage discounts, we apply it to eligible amount. 
            // For fixed discounts, we apply it but cap it at eligible amount.
            $discountItemsTotalPrice = $eligibleAmount;
        }

        // 4. Calculate discount amount
        $discountAmount = 0;
        $couponValue = (float)$dataCoupon['value'];
        
        if ($dataCoupon['type'] == 1) {
            // Free Shipping voucher (Type 1)
            $discountAmount = 30000; 
        } else {
            // Normal Discount voucher (Type 0)
            preg_match('/(\d+)(%)/', $dataCoupon['value'], $couponValueArr);
            if (!empty($couponValueArr) && end($couponValueArr) == '%') {
                $discountAmount = $discountItemsTotalPrice * ($couponValueArr[1] / 100);
            } else {
                $discountAmount = min($couponValue, $discountItemsTotalPrice);
            }
        }

        $finalTotalPrice = $totalPrice - $discountAmount;
        if ($finalTotalPrice < 0) $finalTotalPrice = 0;

        echo $this->res->dataApi('200', 'Áp dụng mã giảm giá thành công.', [
            'discountAmount' => $discountAmount,
            'couponType' => $dataCoupon['type'],
            'couponId' => $dataCoupon['id']
        ]);
        return;
    }
}
