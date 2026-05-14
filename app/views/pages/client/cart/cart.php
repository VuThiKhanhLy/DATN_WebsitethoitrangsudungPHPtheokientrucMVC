<!-- Harmonious & Balanced Cart Page -->
<section class="ec-page-content section-space-p cart-harmonious">
    <div class="container container-cart">
        <div class="cart-header-main mb-4">
            <h3 class="cart-title-main">Giỏ hàng của bạn <span id="main-cart-title-count" class="cart-count-badge-main">(0 sản phẩm)</span></h3>
        </div>

        <div class="row g-4">
            <!-- Left Side: Table -->
            <div class="ec-cart-leftside col-lg-8 col-md-12">
                <div class="cart-table-wrapper-harmonious bg-white rounded-2 shadow-sm">
                    <table class="table cart-table-harmonious mb-0 align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th class="text-center" style="width: 50px; padding-left: 1.5rem;">
                                    <div class="custom-control custom-checkbox custom-checkbox-hm">
                                        <input type="checkbox" id="select-all-cart" class="custom-control-input checkbox-hm" onchange="toggleSelectAll(this)">
                                        <label class="custom-control-label" for="select-all-cart"></label>
                                    </div>
                                </th>
                                <th style="width: 45%;">Sản phẩm</th>
                                <th class="text-center" style="width: 15%;">Đơn giá</th>
                                <th class="text-center" style="width: 15%;">Số lượng</th>
                                <th class="text-end" style="width: 15%;">Thành tiền</th>
                                <th class="text-center text-nowrap" style="width: 10%; padding-right: 1.5rem;">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody id="cart_main">
                            <!-- Populated by cartService.js (Standard clean table rows) -->
                        </tbody>
                    </table>
                </div>

                <div class="cart-actions-hm mt-4 d-flex justify-content-center align-items-center">
                    <a href="product" class="btn btn-outline-secondary btn-continue-hm px-5 py-2 text-decoration-none">
                        <i class="fi-rr-arrow-left me-2"></i> Tiếp tục mua hàng
                    </a>
                </div>
            </div>

        <!-- Right Side: Summary -->
        <div class="ec-cart-rightside col-lg-4 col-md-12">
            <div class="summary-card-hm bg-white rounded-2 shadow-sm sticky-top" style="top: 100px;">
                <div class="summary-header-hm border-bottom pb-3 mb-3">
                    <h4 class="summary-title-hm m-0 fw-bold fs-5 text-dark">Tóm tắt đơn hàng</h4>
                </div>
                
                <div class="summary-body-hm">
                    <div class="d-flex justify-content-between mb-4 text-secondary">
                        <span>Tạm tính</span>
                        <span id="order-subtotal" class="fw-semibold text-dark">0đ</span>
                    </div>

                        <div class="summary-total-hm border-top pt-3 pb-4 d-flex justify-content-between align-items-end">
                            <div>
                                <span class="d-block fw-bold text-dark mb-1">Tổng cộng</span>
                                <small class="text-muted" style="font-size: 0.75rem;">(Đã bao gồm VAT nếu có)</small>
                            </div>
                            <span id="order-total-amount" class="total-amount-hm text-danger fw-bold fs-4">0đ</span>
                        </div>
                        
                    <button type="button" onclick="goToCheckout()" class="btn btn-checkout-hm w-100 py-3 rounded text-white fw-bold d-flex justify-content-center align-items-center">
                        MUA HÀNG
                    </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CSS cho giao diện hài hoà -->
    <style>
        .cart-harmonious {
            background-color: #f5f5fa; /* Màu nền nhẹ, thư giãn mắt */
            padding-top: 30px;
            padding-bottom: 60px;
            font-family: 'Helvetica Neue', Arial, sans-serif; /* Font chuẩn rõ ràng */
            min-height: 70vh;
        }

        .container-cart {
            max-width: 1200px; /* Giới hạn chiều rộng để text không quá dài */
        }

        /* HEADER */
        .cart-title-main {
            font-size: 20px;
            font-weight: 500;
            color: #333;
            text-transform: uppercase;
        }

        .cart-count-badge-main {
            font-size: 14px;
            font-weight: normal;
            color: #777;
            text-transform: none;
            margin-left: 5px;
        }

        /* CARD BỌC BẢNG (wrapper) */
        .cart-table-wrapper-harmonious, .summary-card-hm {
            border: 1px solid #ebebf0;
        }

        /* BẢNG SẢN PHẨM */
        .cart-table-harmonious th {
            font-size: 14px;
            font-weight: 500;
            color: #555;
            padding-top: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #ebebf0;
            border-top: none;
        }

        .cart-table-harmonious td {
            padding: 20px 0;
            border-bottom: 1px solid #f1f1f1;
        }
        
        /* Hàng cuối không viền */
        .cart-table-harmonious tbody tr:last-child td {
            border-bottom: none;
        }

        /* CHECKBOX */
        .custom-checkbox-hm {
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        
        .checkbox-hm {
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: #0d6efd; /* Màu primary mặc định cân bằng */
        }

        /* THÔNG TIN SẢN PHẨM BÊN TRONG BẢNG (định dạng bởi id cart_main) */
        .product-img-hm {
            width: 80px;
            height: 80px;
            object-fit: contain;
            border: 1px solid #eee;
            border-radius: 4px;
            background: #fff;
        }

        .product-name-hm {
            font-size: 14px;
            color: #242424;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-decoration: none;
            transition: color 0.2s;
        }
        .product-name-hm:hover {
            color: #0d6efd;
        }

        .product-variant-hm {
            font-size: 12px;
            color: #888;
            margin-top: 4px;
        }

        .price-hm {
            font-size: 14px;
            color: #242424;
            font-weight: 500;
        }

        .subtotal-hm {
            font-size: 15px;
            color: #ff424e; /* Màu đỏ Tiki/Shopee chuẩn */
            font-weight: 600;
        }

        /* NÚT SỐ LƯỢNG */
        .qty-input-group-hm {
            display: inline-flex;
            border: 1px solid #c8c8c8;
            border-radius: 4px;
            height: 30px;
        }
        
        .qty-btn-hm {
            width: 30px;
            height: 100%;
            background: #fff;
            border: none;
            color: #666;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.2s;
        }
        .qty-btn-hm:hover { background: #f5f5f5; }
        
        .qty-input-hm {
            width: 40px;
            height: 100%;
            border: none;
            border-left: 1px solid #c8c8c8;
            border-right: 1px solid #c8c8c8;
            text-align: center;
            line-height: 28px;
            padding: 0;
            font-size: 13px;
            font-weight: 500;
            color: #333;
            outline: none;
        }

        /* XÓA */
        .btn-delete-hm {
            background: transparent;
            border: none;
            color: #999;
            font-size: 18px;
            cursor: pointer;
            transition: color 0.2s;
        }
        .btn-delete-hm:hover { color: #ff424e; }

        /* Nút tiếp tục mua hàng */
        .btn-continue-hm {
            font-size: 14px;
            border-color: #ddd;
            color: #555;
            background: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }
        .btn-continue-hm:hover {
            background: #0d6efd; /* Màu xanh */
            border-color: #0d6efd;
            color: #fff !important;
        }

        /* SUMMARY BÊN PHẢI */
        .summary-card-hm {
            padding: 20px;
        }

        .form-control-hm {
            font-size: 14px;
            border-color: #ddd;
        }
        .form-control-hm:focus {
            box-shadow: none;
            border-color: #0d6efd;
        }

        .btn-apply-hm {
            font-size: 13px;
            font-weight: 500;
            border-color: #ddd;
        }
        .btn-apply-hm:hover {
            background: #f8f9fa !important;
        }

        .btn-checkout-hm {
            background-color: #ff424e; /* Đỏ cam chuẩn TMĐT */
            border: none;
            font-size: 16px;
            transition: background-color 0.2s;
            margin-top: 10px;
        }
        .btn-checkout-hm:hover {
            background-color: #e03b46;
        }

        /* RESPONSIVE CƠ BẢN */
        @media (max-width: 991.98px) {
            .cart-table-harmonious th:nth-child(3),
            .cart-table-harmonious td:nth-child(3) {
                display: none; /* Ẩn bớt cột đơn giá trên mobile text to */
            }
            .ec-cart-leftside { margin-bottom: 20px; }
            .cart-table-wrapper-harmonious { overflow-x: auto; }
            .cart-table-harmonious { min-width: 600px; }
        }
    </style>
</section>
