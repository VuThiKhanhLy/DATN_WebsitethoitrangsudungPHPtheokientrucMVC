let currentWishlist = [];

const getWishListData = async () => {
  try {
    const response = await fetch('wishlist/getAllWishListApi');

    if (response.ok) {
      const data = await response.json();
      if (data.code == 200) {
        currentWishlist = data.data;
        updateHtmlWishlist(data.data);
        // Trigger cart update to sync heart icons
        if (window.getCartData) {
          window.getCartData();
        }
      }
    } else {
      throw new Error('Request failed');
    }
  } catch (error) {
    console.log(error);
  }
};
getWishListData();

const isWishlisted = (productId) => {
  return currentWishlist.some(item => item.product_id == productId);
};

const addWishList = async (prod_variant_id = null, btn = null) => {
  try {
    if (!prod_variant_id) {
      const variantVal = $('#product_variant_id').val();
      if (!variantVal) {
        return showToast('error', 'Vui lòng chọn loại sản phẩm.');
      }
      prod_variant_id = variantVal;

      if ($('.ec-header-wishlist').hasClass('wishlist-guest-handler')) {
        showAlert('Thông báo', 'warning', 3000, 'Vui lòng đăng nhập để thêm sản phẩm vào danh sách yêu thích.', 'Đăng nhập ngay', 'login', false);
        return;
      }
    }

    $.ajax({
      url: `wishlist/addNewWishListApi/${prod_variant_id}`,
      method: 'GET',
      dataType: 'json',
      success: function (data) {
        if (data.code == 300) {
          showAlert('Thông báo', 'warning', 3000, 'Vui lòng đăng nhập để thêm sản phẩm vào danh sách yêu thích.', 'Đăng nhập ngay', 'login', false);
          return;
        }
        if (data.code == 200) {
          showToast('success', data.message);
          if (btn) handleWishlistToggleUI(btn, data.data.action);
          getWishListData();
        }
        if (data.code == 400) showToast('error', data.message);
      },
      error: function (xhr, status, error) {
        console.error(error);
        showToast('error', 'Có lỗi xảy ra khi thêm vào yêu thích.');
      },
    });
  } catch (error) {
    console.log(error);
  }
};

const addWishListByProd = async (prod_id, btn = null) => {
  try {
    $.ajax({
      url: `wishlist/addNewWishListByProdApi/${prod_id}`,
      method: 'GET',
      dataType: 'json',
      success: function (data) {
        if (data.code == 300) {
          showAlert('Thông báo', 'warning', 3000, 'Vui lòng đăng nhập để thêm sản phẩm vào danh sách yêu thích.', 'Đăng nhập ngay', 'login', false);
          return;
        }
        if (data.code == 200) {
          showToast('success', data.message);
          if (btn) handleWishlistToggleUI(btn, data.data.action);
          getWishListData();
        }
        if (data.code == 400) showToast('error', data.message);
      },
      error: function (xhr, status, error) {
        console.error(error);
        showToast('error', 'Có lỗi xảy ra khi thêm vào yêu thích.');
      },
    });
  } catch (error) {
    console.log(error);
  }
};

const handleWishlistToggleUI = (btn, action) => {
  const $btn = $(btn);
  const $icon = $btn.find('i');

  if (action === 'added') {
    $btn.addClass('active');
    $icon.removeClass('fi-rr-heart').addClass('ecicon eci-heart');
    animateFloatingHeart($btn);
  } else if (action === 'removed') {
    $btn.removeClass('active');
    $icon.removeClass('fi-sr-heart ecicon eci-heart').addClass('fi-rr-heart');
  }
};

const animateFloatingHeart = ($btn) => {
  const offset = $btn.offset();
  const width = $btn.outerWidth();
  const height = $btn.outerHeight();
  const $floatingHeart = $('<i class="ecicon eci-heart heart-animation-temp"></i>');
  $('body').append($floatingHeart);
  $floatingHeart.css({
    left: offset.left + width / 2,
    top: offset.top + height / 2,
  });
  setTimeout(() => $floatingHeart.remove(), 800);
};

const addToCartFromWishlist = (prodVariantId, wishlistItemId) => {
  $.ajax({
    url: 'cart/addCartApi',
    method: 'POST',
    data: { product_variant_id: prodVariantId, quantity: 1 },
    dataType: 'json',
    success: (res) => {
      if (res.code === 200) {
        showToast('success', 'Đã thêm vào giỏ hàng thành công!');
        if (res.data && res.data.cart_item_id && window.addCheckedId) {
          window.addCheckedId(res.data.cart_item_id);
        }
        deleteWishlist(wishlistItemId, true);
        if (window.getCartData) window.getCartData();
        if (window.openSideCart) window.openSideCart();
      } else if (res.code === 300) {
        showAlert('Thông báo', 'warning', 3000, 'Vui lòng đăng nhập để thêm vào giỏ hàng.', 'Đăng nhập ngay', 'login', false);
      } else {
        showToast('error', res.message || 'Có lỗi xảy ra.');
      }
    },
    error: (err) => {
      console.error(err);
      showToast('error', 'Không thể thêm vào giỏ hàng.');
    },
  });
};

const updateHtmlWishlist = (data) => {
  if (data.length > 0) {
    $('.wishlist-count-lable').html(data.length);
  } else {
    const emptyHtml = `
      <div class="col-12 text-center py-5">
          <div class="empty-wishlist-container p-5 bg-light rounded-4 border-dashed border-2" style="border-style: dashed !important;">
              <i class="fi-rr-heart text-muted mb-3" style="font-size: 60px; opacity: 0.3;"></i>
              <h4 class="text-dark">Danh sách trống</h4>
              <p class="text-muted">Bạn chưa có sản phẩm nào trong danh sách yêu thích.</p>
              <a href="home" class="btn btn-primary rounded-pill px-5 mt-3">Tiếp tục mua sắm</a>
          </div>
      </div>`;
    if ($('#wishlist-grid').length) $('#wishlist-grid').html(emptyHtml);
    else if ($('#wishlist-products').length) $('#wishlist-products').html(`<tr><td colspan="5" class="text-center py-5">${emptyHtml}</td></tr>`);
    $('.wishlist-count-lable').html(0);
  }
};

const deleteWishlist = (id, silent = false) => {
  const performDelete = () => {
    $.ajax({
      url: `wishlist/deleteWishListApi/${id}`,
      method: 'GET',
      dataType: 'json',
      success: (res) => {
        if (res.code === 200) {
          if (!silent) showToast('success', 'Đã xóa sản phẩm khỏi danh sách yêu thích.');
          $(`#wishlist-item-${id}`).fadeOut(300, function () {
            $(this).remove();
            getWishListData();
          });
        } else showToast('error', res.message || 'Có lỗi xảy ra.');
      },
      error: (err) => {
        console.error(err);
        showToast('error', 'Không thể xóa sản phẩm.');
      },
    });
  };

  if (silent) performDelete();
  else {
    Swal.fire({
      title: 'Xóa khỏi danh sách?',
      text: 'Bạn có chắc chắn muốn xóa sản phẩm này khỏi danh sách yêu thích không?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#ea4335',
      cancelButtonColor: '#6c757d',
      confirmButtonText: 'Xóa',
      cancelButtonText: 'Hủy',
    }).then((result) => {
      if (result.isConfirmed) performDelete();
    });
  }
};

window.getWishListData = getWishListData;
window.addWishList = addWishList;
window.deleteWishlist = deleteWishlist;
window.addToCartFromWishlist = addToCartFromWishlist;
window.addWishListByProd = addWishListByProd;
window.isWishlisted = isWishlisted;

$(document).on('click', '.wishlist-guest-handler', function (e) {
  e.preventDefault();
  let alertText = 'Vui lòng đăng nhập để xem danh sách ưa thích.';
  if ($(this).hasClass('ec-btn-group')) alertText = 'Vui lòng đăng nhập để thêm sản phẩm vào danh sách yêu thích.';
  showAlert('Thông báo', 'warning', 3000, alertText, 'Đăng nhập ngay', 'login', false);
});

