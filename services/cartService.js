// Các hàm xử lý Giỏ hàng (Cart)
const notCartHtml = () => {
  return `
    <li class="eccart-pro-items d-flex flex-column align-items-center justify-content-center py-5 text-center mt-5">
        <div class="empty-cart-icon mb-4" style="background: #f8fafc; width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 1px dashed #e2e8f0;">
            <i class="fi-rr-shopping-bag text-muted" style="font-size: 40px; opacity: 0.4;"></i>
        </div>
        <p class="emp-cart-msg m-0 text-muted fs-5 fw-bold mb-2">Giỏ hàng của bạn đang trống!</p>
        <p class="text-muted small mb-4">Hãy tiếp tục mua sắm để lấp đầy giỏ hàng nhé.</p>
        <a href="product" class="btn btn-primary px-4 rounded-pill" style="font-size: 14px; font-weight: 600;">Tiếp tục mua sắm</a>
    </li>
  `;
};

const getCheckedIds = () => {
  const ids = sessionStorage.getItem('ecommerce_checked_ids');
  return ids ? ids.split(',').filter(id => id.trim() !== "") : [];
};

const setCheckedIds = (ids) => {
  sessionStorage.setItem('ecommerce_checked_ids', ids.filter(id => id.trim() !== "").join(','));
};

const addCheckedId = (id) => {
  if (!id) return;
  const idStr = String(id);
  const now = Date.now();

  let pendingData = {};
  try {
    pendingData = JSON.parse(sessionStorage.getItem('ecommerce_pending_ids') || '{}');
  } catch (e) { pendingData = {}; }
  pendingData[idStr] = now; // Add/Update, don't overwrite others
  sessionStorage.setItem('ecommerce_pending_ids', JSON.stringify(pendingData));

  const ids = getCheckedIds();
  if (!ids.includes(idStr)) {
    ids.push(idStr);
    setCheckedIds(ids);
  }
};

const itemCartHtml = (item) => {
  const checkedIds = getCheckedIds();
  const itemId = String(item.cart_item_id || item.id);
  const productId = item.product_id;

  // Proactive check: use both saved selection AND pending status
  let pendingData = {};
  try {
    pendingData = JSON.parse(sessionStorage.getItem('ecommerce_pending_ids') || '{}');
  } catch (e) { pendingData = {}; }
  const isRecentlyAdded = pendingData[itemId] && (Date.now() - pendingData[itemId] < 10000);

  const isChecked = (checkedIds.includes(itemId) || isRecentlyAdded) ? 'checked' : '';

  // Wishlist check
  const isFav = window.isWishlisted ? window.isWishlisted(productId) : false;
  const favClass = isFav ? 'active' : '';
  const favIcon = isFav ? 'ecicon eci-heart' : 'fi-rr-heart';

  return `
    <li class="ec-cart-item d-flex align-items-center py-4 px-2 border-bottom position-relative">
        <div class="ec-cart-checkbox mr-2">
            <input type="checkbox" class="cart-item-check mini-cart-check custom-checkbox" 
                data-id="${item.cart_item_id || item.id}" data-price="${item.price}" data-qty="${item.quantity}" 
                ${isChecked} onchange="syncCartSelection(this)">
        </div>
        <div class="ec-cart-img-wrapper mr-3">
            <a href="product/${item.slug}-${item.product_id}" class="sidekka_pro_img rounded border shadow-sm">
                <img src="${item.thumb}" alt="${item.title}" class="img-fluid rounded">
            </a>
        </div>
        <div class="ec-cart-info flex-grow-1 pr-4">
            <a href="product/${item.slug}-${item.product_id}" class="ec-cart-item-title d-block mb-1 text-dark font-weight-bold">${item.title}</a>
            <span class="ec-cart-item-variant d-block mb-2 text-muted x-small">Phân loại: ${item.attribute_values}</span>
            <div class="ec-cart-item-price-qty d-flex align-items-center justify-content-between">
                <span class="ec-cart-item-price primary-color font-weight-bold" style="font-size: 14px;">${formatCurrency(item.price)}</span>
                <div class="ec-cart-qty-controls d-flex align-items-center border rounded-sm overflow-hidden">
                    <button onclick="updateQuantityCart(${item.cart_item_id || item.id}, 'minus')" class="qty-btn-mini border-0 bg-light p-0" title="Giảm">-</button>
                    <input class="qty-input-mini border-0 text-center bg-white" type="text" value="${item.quantity || 1}" readonly style="width: 35px; height: 24px; line-height: 24px; font-size: 13px;">
                    <button onclick="updateQuantityCart(${item.cart_item_id || item.id}, 'plus')" class="qty-btn-mini border-0 bg-light p-0" title="Tăng">+</button>
                </div>
            </div>
        </div>
        <div class="ec-cart-actions d-flex flex-column align-items-center position-absolute" style="right: 5px; top: 50%; transform: translateY(-50%); gap: 10px;">
            <button type="button" onclick="window.addWishListByProd(${productId}, this)" class="ec-cart-item-wishlist border-0 bg-transparent p-0 ${favClass}" title="Yêu thích">
                <i class="${favIcon} text-muted hover-red" style="font-size: 14px;"></i>
            </button>
            <button type="button" onclick="deleteCart(${item.cart_item_id || item.id})" class="ec-cart-item-remove border-0 bg-transparent p-0" title="Xóa">
                <i class="fi-rr-trash text-muted hover-red" style="font-size: 14px;"></i>
            </button>
        </div>
    </li>
  `;
};

const cartHtmlMain = (item) => {
  const checkedIds = getCheckedIds();
  const itemId = String(item.cart_item_id || item.id);
  const productId = item.product_id;

  let pendingData = {};
  try {
    pendingData = JSON.parse(sessionStorage.getItem('ecommerce_pending_ids') || '{}');
  } catch (e) { pendingData = {}; }
  const isRecentlyAdded = pendingData[itemId] && (Date.now() - pendingData[itemId] < 10000);

  const isChecked = (checkedIds.includes(itemId) || isRecentlyAdded) ? 'checked' : '';

  // Wishlist check
  const isFav = window.isWishlisted ? window.isWishlisted(productId) : false;
  const favClass = isFav ? 'active' : '';
  const favIcon = isFav ? 'ecicon eci-heart' : 'fi-rr-heart';

  return `
  <tr>
      <td class="text-center" style="padding-left: 1.5rem;">
          <div class="custom-checkbox-hm">
              <input type="checkbox" class="cart-item-check checkbox-hm" 
                  data-id="${itemId}" data-price="${item.price}" data-qty="${item.quantity}" 
                  ${isChecked} onchange="syncCartSelection(this)">
          </div>
      </td>
      <td>
          <div class="d-flex align-items-center">
              <a href="product/${item.slug}-${item.product_id}" class="me-3 flex-shrink-0">
                  <img src="${item.thumb}" alt="${item.title}" class="product-img-hm" />
              </a>
              <div class="position-relative w-100">
                  <a href="product/${item.slug}-${item.product_id}" class="product-name-hm fw-bold mb-1">${item.title}</a>
                  <div class="product-variant-hm">Phân loại: ${item.attribute_values}</div>
                  <button type="button" onclick="window.addWishListByProd(${productId}, this)" class="btn-wishlist-hm border-0 bg-transparent p-0 ${favClass}" title="Yêu thích" style="margin-top: 5px; outline: none;">
                      <i class="${favIcon} text-muted hover-red" style="font-size: 13px;"></i> <span style="font-size: 11px; margin-left: 3px; color: #666;">Yêu thích</span>
                  </button>
              </div>
          </div>
      </td>
      <td class="text-center align-middle">
          <span class="price-hm">${formatCurrency(item.price)}</span>
      </td>
      <td class="text-center align-middle">
          <div class="qty-input-group-hm mx-auto">
              <button onclick="updateQuantityCart('${itemId}', 'minus')" class="qty-btn-hm"><i class="fi-rr-minus-small"></i></button>
              <input class="qty-input-hm" type="text" value="${item.quantity}" readonly />
              <button onclick="updateQuantityCart('${itemId}', 'plus')" class="qty-btn-hm"><i class="fi-rr-plus-small"></i></button>
          </div>
      </td>
      <td class="text-end align-middle">
          <span class="subtotal-hm">${formatCurrency(item.price * item.quantity)}</span>
      </td>
      <td class="text-center align-middle" style="padding-right: 1.5rem;">
          <button type="button" onclick="deleteCart('${itemId}')" class="btn-delete-hm" title="Xóa sản phẩm">
              <i class="fi-rr-trash"></i>
          </button>
      </td>
  </tr>
  `;
};

const toggleSelectAll = (el) => {
  $('.cart-item-check').prop('checked', $(el).prop('checked'));
  updateTotalSelected(true);
};

const syncCartSelection = (el) => {
  const id = $(el).data('id');
  const checked = $(el).prop('checked');

  // Đồng bộ tất cả các checkbox có cùng ID sản phẩm (Dùng cho cả Giỏ hàng chính và Giỏ hàng mini)
  $(`.cart-item-check[data-id="${id}"]`).prop('checked', checked);

  updateTotalSelected(true);
};

// Cập nhật tổng số tiền và số lượng sản phẩm đã chọn
const updateTotalSelected = (isUserAction = false) => {
  let totalAmount = 0;
  const processedIds = new Set();
  const domCheckedIds = [];
  const domUncheckedIds = [];

  const checkboxes = $('.cart-item-check');
  if (checkboxes.length === 0) return;

  // Scan current DOM state
  checkboxes.each(function () {
    const id = String($(this).data('id'));
    if ($(this).is(':checked')) {
      domCheckedIds.push(id);
    } else {
      domUncheckedIds.push(id);
    }
  });

  // Calculate totals (only for checked items in DOM, but unique by ID)
  checkboxes.filter(':checked').each(function () {
    const id = String($(this).data('id'));
    if (!processedIds.has(id)) {
      // Sanitize price: remove any non-numeric characters before parsing
      const rawPrice = String($(this).data('price')).replace(/[^0-9]/g, '');
      const price = parseInt(rawPrice) || 0;
      const qty = parseInt($(this).data('qty')) || 0;
      totalAmount += price * qty;
      processedIds.add(id);
    }
  });

  // Persist selection: Merge DOM state with sessionStorage
  let savedIds = getCheckedIds();

  if (isUserAction) {
    // User explicitly changed something: Add checked, remove unchecked
    domCheckedIds.forEach(id => {
      if (!savedIds.includes(id)) savedIds.push(id);
    });
    savedIds = savedIds.filter(id => !domUncheckedIds.includes(id));
  } else {
    // Auto update: ensure DOM reflects saved state
    checkboxes.each(function () {
      const domId = String($(this).data('id'));
      if (savedIds.includes(domId)) {
        this.checked = true;
        $(this).prop('checked', true).attr('checked', 'checked');
      }
    });

    // Recalculate totals based on DOM (which we just updated)
    totalAmount = 0;
    processedIds.clear();
    checkboxes.filter(':checked').each(function () {
      const id = String($(this).data('id'));
      if (!processedIds.has(id)) {
        const rawPrice = String($(this).data('price')).replace(/[^0-9]/g, '');
        const price = parseInt(rawPrice) || 0;
        const qty = parseInt($(this).data('qty')) || 0;
        totalAmount += price * qty;
        processedIds.add(id);
      }
    });
  }

  setCheckedIds(savedIds);

  // Main Cart Page
  $('#order-subtotal').html(formatCurrency(totalAmount));
  $('#order-total-amount').html(formatCurrency(totalAmount));

  // Mini Cart
  $('#subtotal-amount').html(formatCurrency(totalAmount));

  // Cập nhật trạng thái của checkbox "Chọn tất cả" (Chỉ áp dụng cho giỏ hàng chính)
  const totalMainCheckboxes = $('#cart_main .cart-item-check').length;
  const checkedMainCheckboxes = $('#cart_main .cart-item-check:checked').length;
  $('#select-all-cart').prop('checked', totalMainCheckboxes === checkedMainCheckboxes && totalMainCheckboxes > 0);
};

// Hàm chuyển đến trang Thanh toán (Checkout)
const goToCheckout = () => {
  const selectedIds = new Set();
  $('.cart-item-check:checked').each(function () {
    selectedIds.add($(this).data('id'));
  });

  if (selectedIds.size === 0) {
    return showToast('warning', 'Vui lòng chọn ít nhất một sản phẩm để thanh toán.');
  }

  window.location.href = `checkout?ids=${Array.from(selectedIds).join(',')}`;
};

// Các hàm gọi API (fetch)
// Lấy toàn bộ dữ liệu giỏ hàng từ máy chủ
const getCartData = async () => {
  try {
    const response = await fetch('cart/getAllCartApi');

    if (response.ok) {
      const data = await response.json();
      if (data.code == 200) {
        updateHtmlCart(data.data);
      }
    } else {
      throw new Error('Request failed');
    }
  } catch (error) {
    console.log(error);
  }
};
getCartData();

// Thêm sản phẩm vào giỏ hàng
const addCart = async () => {
  try {
    let data = [];
    // Kiểm tra xem người dùng đã chọn biến thể sản phẩm chưa
    if (!$('#product_variant_id').val()) {
      return showToast('error', 'Vui lòng chọn loại sản phẩm.');
    }

    // Kiểm tra đăng nhập (Guest check) trên front-end
    if ($('.ec-header-wishlist').hasClass('wishlist-guest-handler')) {
      showAlert(
        'Thông báo',
        'warning',
        3000,
        'Vui lòng đăng nhập để thêm vào giỏ hàng.',
        'Đăng nhập ngay',
        'login',
        false
      );
      return;
    }

    const formData = new FormData($('#formProduct').get(0));
    const response = await fetch(`cart/addCartApi`, {
      method: 'POST',
      body: formData,
    });
    if (response.ok) {
      data = await response.json();
    }
    //Neu chua co tai khoan phai login
    if (data.code == 300) {
      showAlert(
        'Thông báo',
        'warning',
        3000,
        'Vui lòng đăng nhập để thêm vào giỏ hàng.',
        'Đăng nhập ngay',
        'login',
        false
      );
      return;
    }
    if (data.code == 200) {
      showToast('success', data.message);
      if (data.data) {
        const itemId = data.data.cart_item_id || data.data.id;
        if (itemId) {
          addCheckedId(itemId);
          // Mark as seen so diff logic can also assist
          sessionStorage.setItem('cart_seen_' + itemId, 'true');
        }
      }

      // Delay re-render slightly for DB consistency on slower servers
      setTimeout(() => {
        getCartData();
        // Multiple sync attempts to ensure selection sticks across re-renders
        setTimeout(() => updateTotalSelected(false), 500);
        setTimeout(() => updateTotalSelected(false), 2000);
        openSideCart();
      }, 200);
    }
    if (data.code == 400) {
      showToast('error', data.message);
    }
  } catch (error) {
    console.log(error);
  }
};


// Thực hiện mua ngay (Thêm vào giỏ và chuyển đến trang thanh toán)
const buyNow = async () => {
  try {
    let data = [];
    // Kiểm tra xem người dùng đã chọn biến thể sản phẩm chưa
    if (!$('#product_variant_id').val()) {
      return showToast('error', 'Vui lòng chọn loại sản phẩm.');
    }

    // Kiểm tra đăng nhập (Guest check) trên front-end
    if ($('.ec-header-wishlist').hasClass('wishlist-guest-handler')) {
      showAlert(
        'Thông báo',
        'warning',
        3000,
        'Vui lòng đăng nhập để thực hiện mua ngay.',
        'Đăng nhập ngay',
        'login',
        false
      );
      return;
    }

    const formData = new FormData($('#formProduct').get(0));
    const response = await fetch(`cart/addCartApi`, {
      method: 'POST',
      body: formData,
    });
    if (response.ok) {
      data = await response.json();
    }
    //Neu chua co tai khoan phai login
    if (data.code == 300) {
      showAlert(
        'Thông báo',
        'warning',
        3000,
        'Vui lòng đăng nhập để thực hiện mua ngay.',
        'Đăng nhập ngay',
        'login',
        false
      );
      return;
    }
    if (data.code == 200) {
      const itemId = data.data ? data.data.cart_item_id : null;
      if (itemId) {
        window.location.href = `checkout?ids=${itemId}`;
      } else {
        window.location.href = 'checkout';
      }
    }
    if (data.code == 400) {
      showToast('error', data.message);
    }
  } catch (error) {
    console.log(error);
  }
};

$(document).on('click', '.cart-guest-handler', function (e) {
  e.preventDefault();

  let alertText = 'Vui lòng đăng nhập để xem giỏ hàng.';
  if ($(this).hasClass('add-to-cart') || $(this).attr('id') === 'add-Product-To-Cart') {
    alertText = 'Vui lòng đăng nhập để thêm sản phẩm vào giỏ hàng.';
  }

  showAlert(
    'Thông báo',
    'warning',
    3000,
    alertText,
    'Đăng nhập ngay',
    'login',
    false
  );
});

// Cập nhật số lượng sản phẩm trong giỏ
const updateQuantityCart = async (id, action) => {
  try {
    const response = await fetch(`cart/updateQuantityApi/${id}/${action}`, {
      method: 'GET',
    });
    if (response.ok) {
      const data = await response.json();

      if (data.code == 200) {
        getCartData();
      }

      if (data.code == 400) {
        showToast('error', data.message);
      }
    }
  } catch (error) {
    console.log(error);
  }
};

// Xóa sản phẩm khỏi giỏ hàng
const deleteCart = async (id) => {
  try {
    const response = await fetch(`cart/deleteCartApi/${id}`, {
      method: 'DELETE',
    });

    if (response.ok) {
      const data = await response.json();
      if (data.code == 200) {
        getCartData();
      }

      if (data.code == 400) {
        return showToast('error', data.message);
      }
    } else {
      console.log('Error deleting cart:', response.status);
    }
  } catch (error) {
    console.error('An error occurred:', error);
  }
};

// Cập nhật giao diện HTML của giỏ hàng sau khi lấy dữ liệu mới
const updateHtmlCart = (data) => {
  let cartList = $('#cartList');
  let cartMain = $('#cart_main');

  cartList.empty();
  cartMain.empty();

  if (data.length > 0) {
    let totalAmount = 0;
    let totalQty = 0;

    data.forEach(item => {
      const qty = parseInt(item.quantity || 0);
      const price = parseInt(item.price || 0);
      totalQty += qty;
      totalAmount += (price * qty);
    });

    // Filter checked IDs to remove those no longer in the cart, 
    // but protect recently added ones from race conditions
    const currentChecked = getCheckedIds();
    const validIds = data.map(item => String(item.cart_item_id || item.id));

    let pendingData = {};
    try {
      pendingData = JSON.parse(sessionStorage.getItem('ecommerce_pending_ids') || '{}');
    } catch (e) { pendingData = {}; }
    const now = Date.now();

    const filteredChecked = currentChecked.filter(id => {
      const isRecentlyAdded = pendingData[id] && (now - pendingData[id] < 5000);
      return validIds.includes(id) || isRecentlyAdded;
    });
    setCheckedIds(filteredChecked);

    data.forEach(function (item) {
      //cart modal
      cartList.append(itemCartHtml(item));
      //cart main
      cartMain.append(cartHtmlMain(item));
    });

    // Subtotal calculation should ideally come from updateTotalSelected, 
    // but we can initialize with the backend sum if provided correctly

    // Explicitly set checked state
    if (filteredChecked.length > 0) {
      filteredChecked.forEach(id => {
        const idStr = String(id);
        $(`input.cart-item-check[data-id="${idStr}"]`).each(function () {
          this.checked = true;
          $(this).prop('checked', true).attr('checked', 'checked').css('opacity', '1');
        });
      });
    }

    // Restore column layout if we're adding items back from an empty state
    $('.ec-cart-leftside').removeClass('col-12').addClass('col-lg-8');
    $('.ec-cart-rightside').show();

    $('#subtotal-amount').html(formatCurrency(totalAmount));
    $('.cart-count-lable').html(totalQty);
    $('#cart-count-sidebar').html(`(${totalQty} sản phẩm)`);
    $('#main-cart-title-count').html(`(${totalQty} sản phẩm)`);

    // Update totals based on selection (immediate + delayed for safety)
    updateTotalSelected(false);
    setTimeout(() => updateTotalSelected(false), 500);
  } else {
    cartList.append(notCartHtml());
    $('#subtotal-amount').html(formatCurrency(0));
    $('.cart-count-lable').html(0);
    $('#cart-count-sidebar').html(`(0 sản phẩm)`);
    $('#main-cart-title-count').html(`(0 sản phẩm)`);

    // Main Cart Page
    if (cartMain.length > 0) {
      $('.ec-cart-leftside').removeClass('col-lg-8').addClass('col-12');
      $('.ec-cart-leftside').html(`
        <div class="empty-cart-harmonious d-flex flex-column align-items-center justify-content-center py-5 bg-white rounded-2 border" style="border-color:#ebebf0; min-height: 50vh;">
            <div class="empty-cart-icon mb-4">
                <i class="fi-rr-shopping-cart" style="font-size: 80px; color: #d0d0d0;"></i>
            </div>
            <h4 class="fw-bold mb-3 text-dark">Giỏ hàng trống</h4>
            <p class="text-muted mb-4" style="font-size: 15px;">Bạn chưa chọn sản phẩm nào để mua sắm.</p>
            <a href="product" class="btn btn-outline-primary px-5 py-3 d-inline-flex align-items-center justify-content-center" style="border-radius: 6px; font-weight: 600; font-size: 16px;">
                <i class="fi-rr-shopping-bag me-2"></i> Mua sắm ngay
            </a>
        </div>
      `);
      $('.ec-cart-rightside').hide();
    }

    // Update totals to 0
    $('#order-subtotal').html(formatCurrency(0));
    $('#order-total-amount').html(formatCurrency(0));
  }
};

// Áp dụng mã giảm giá cho giỏ hàng
const updateProductCoupon = async (totalPrice) => {
  const couponCodeEle = $('#coupon_code');
  const order_coupon_amount = $('.order-coupon-amount');
  const order_total_amount = $('.order-total-amount');
  const couponCodeVal = couponCodeEle.val();
  if (!couponCodeVal) {
    return showToast('error', 'Vui lòng không để trống mã giảm giá.');
  }

  try {
    const response = await fetch(
      `coupon/applyCouponApi/${couponCodeVal}/${totalPrice}`,
      {
        method: 'GET',
      },
    );

    if (response.ok) {
      const data = await response.json();
      if (data.code == 200) {
        const order_shipping_amount = $('.order-shipping-amount');
        const base_shipping = parseInt(order_shipping_amount.data('shipping')) || 30000;

        if (data.data.couponType == 1) {
          // Shipping voucher: Update shipping display to 0
          order_shipping_amount.text(formatCurrency(0));
          order_coupon_amount.text('-' + formatCurrency(base_shipping));
        } else {
          // Normal voucher: Restore shipping display (in case it was changed before)
          order_shipping_amount.text(formatCurrency(base_shipping));
          order_coupon_amount.text('-' + formatCurrency(data.data.discountAmount));
        }

        order_total_amount.text(formatCurrency(data.data.totalPrice));
        return showToast('success', data.message);
      }

      if (data.code == 400) {
        return showToast('error', data.message);
      }
    } else {
      console.log('Error deleting cart:', response.status);
    }
  } catch (error) {
    console.error('An error occurred:', error);
  }
};

const openSideCart = () => {
  $('.ec-side-cart-overlay').fadeIn();
  $('#ec-side-cart').addClass('ec-open');
};

window.getCartData = getCartData;
window.addCart = addCart;
window.formatCurrency = formatCurrency;
window.openSideCart = openSideCart;
window.addCheckedId = addCheckedId;
