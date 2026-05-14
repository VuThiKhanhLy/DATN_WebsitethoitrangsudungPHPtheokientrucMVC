<!-- ekka Cart Start -->
<div id="ec-side-cart" class="ec-side-cart">
    <div class="ec-cart-inner">
        <div class="ec-cart-title">
            <span class="cart_title"><i class="fi-rr-shopping-bag mr-2"></i>Giỏ hàng của tôi <span id="cart-count-sidebar" class="ml-1 text-muted" style="font-size: 13px; font-weight: normal;">(0 sản phẩm)</span></span>
            <button class="ec-close" title="Close">×</button>
        </div>
        <div class="ec-cart-top" style="flex: 1; overflow-y: auto;">
            <ul id="cartList" class="eccart-pro-items">
                <li class="eccart-pro-items py-5 text-center">
                    <p class="emp-cart-msg text-muted">Đang tải giỏ hàng...</p>
                </li>
            </ul>
        </div>
        <div class="ec-cart-bottom" style="border-top: 1px solid #eeeeee; padding-top: 15px;">
            <div class="cart-sub-total">
                <table class="table cart-table mb-0">
                    <tbody>
                        <tr>
                            <td class="text-left font-weight-bold">Tạm tính:</td>
                            <td id="subtotal-amount" class="text-right primary-color font-weight-bold">0₫</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="cart_btn d-flex justify-content-between mt-3">
                <a href="cart" class="btn btn-outline-primary w-100 mr-2">Xem giỏ hàng</a>
                <button type="button" onclick="goToCheckout()" class="btn btn-primary w-100">Thanh toán</button>
            </div>
        </div>
    </div>
</div>
<!-- ekka Cart End -->
