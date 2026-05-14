// Thay đổi trạng thái hiển thị/khóa (isBlock)
const toggleStatusProd = (id) => {
  $.ajax({
    url: 'admin/toggle-product',
    method: 'POST',
    data: {
      id: id,
    },
    dataType: 'json',
    success: function (data) {
      if (data.code == 200) {
        return showToast('success', data.message);
      }

      if (data.code == 400) {
        return showToast('error', data.message);
      }
    },
    error: function (xhr, status, error) {
      console.error(error);
    },
  });
};

// change isBlock
const toggleStatusProdRating = (id) => {
  $.ajax({
    url: 'admin/hide-product-rating',
    method: 'POST',
    data: {
      id: id,
    },
    dataType: 'json',
    success: function (data) {
      if (data.code == 200) {
        return showToast('success', data.message);
      }

      if (data.code == 400) {
        return showToast('error', data.message);
      }
    },
    error: function (xhr, status, error) {
      console.error(error);
      return showToast('error', 'Vui lòng đăng nhập tài khoản quản trị.');
    },
  });
};
// Các hàm xử lý Biến thể sản phẩm (Variant)

const priceHtml = (item) => {
  if (item.sale_price > 0) {
    return `
          <span class="new-price">${formatCurrency(item.sale_price)}</span>  
          <span class="fs-4 fw-bold ms-3 me-1 text-decoration-line-through text-muted">${formatCurrency(item.price)}</span>
          <span class="text-danger fs-4">${item.discount}%</span>
          `;
  } else {
    return `<span class="new-price">${formatCurrency(item.price)}</span> `;
  }
};

const getVariant = (id) => {
  const productPrice = $('#product-price');
  const addToCartButton = $('#add-Product-To-Cart');
  $.ajax({
    url: `product/getProductVariant/${id}`,
    method: 'GET',
    dataType: 'json',
    success: function (data) {
      const dataProd = data.data;

      const buyNowButton = $('#buy-now');

      if (dataProd.quantity == 0) {
        addToCartButton.addClass('disabled');
        addToCartButton.html('<i class="fi-rr-shopping-basket"></i> Sản phẩm hết hàng');
        buyNowButton.attr('style', 'display: none !important');
      } else {
        addToCartButton.removeClass('disabled');
        addToCartButton.html('<i class="fi-rr-shopping-basket"></i> Thêm Vào Giỏ Hàng');
        buyNowButton.attr('style', 'display: flex !important');
      }

      if (data.code == 200) {
        $('#product-stock').text(dataProd.quantity);
        $('#product_variant_id').val(id);
        productPrice.empty();
        productPrice.append(priceHtml(dataProd));
      }

      if (data.code == 400) {
        window.location.href = '/ecommerce/';
      }
    },
    error: function (xhr, status, error) {
      console.error(error);
    },
  });
};

const productFilterHtml = (item) => {
  const isGuest = $('.ec-header-wishlist').hasClass('wishlist-guest-handler');
  const wishlistClass = isGuest ? 'wishlist-guest-handler' : '';
  const wishlistOnClick = isGuest ? '' : `addWishListByProd(${item.id})`;

  const cartClass = isGuest ? 'cart-guest-handler' : '';
  const cartHref = isGuest ? 'javascript:void(0)' : `product/${item.slug}-${item.id}`;

  return `
        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-6 mb-6 pro-gl-content">
            <div class="ec-product-inner">
                <div class="ec-pro-image-outer">
                    <div class="ec-pro-image">
                        <a href="product/${item.slug}-${item.id}" class="image">
                            <img class="main-image" src="${item.thumb
    }" title="${item.title}" alt="${item.title}" />
                        </a>
                        <span class="flags">
                            ${item.discount !== 0
      ? '<span class="sale">Sale</span>'
      : ''
    }
                        </span>
                        <a href="${item.linkProduct}" class="quickview">
                            <i class="fi-rr-eye"></i>
                        </a>
                        <div class="ec-pro-actions">
                            <a href="coming-soon" class="ec-btn-group compare" title="Compare"><i class="fi fi-rr-arrows-repeat"></i></a>
                            <a href="${cartHref}" title="Add To Cart" class="add-to-cart ${cartClass}"><i class="fi-rr-shopping-basket"></i></a>
                            ${(() => {
      const wishlistProductIds = window.ecommerce_wishlist_product_ids || [];
      const isActive = wishlistProductIds.includes(Number(item.id));
      return `
                                    <a href="javascript:void(0)" 
                                       onclick="${wishlistOnClick}" 
                                       class="ec-btn-group wishlist ${wishlistClass} ${isActive ? 'active' : ''}" 
                                       title="Wishlist">
                                        <i class="${isActive ? 'ecicon eci-heart' : 'fi-rr-heart'}"></i>
                                    </a>
                                `;
    })()}
                        </div>
                    </div>
                </div>
                <div class="ec-pro-content">
                    <h5 class="ec-pro-title">
                        <a href="product/${item.slug}-${item.id}">${item.title
    }</a>
                    </h5>
                    <div class="ec-pro-rating">
                        ${renderStars(item.totalRatings)}
                    </div>
                    <div class="ec-pro-list-desc">${item.short_description
    }</div>
                    <span class="ec-price">
                        ${item.has_sale > 0 && item.sale_price > 0
      ? '<span class="old-price">' + formatCurrency(item.price) + '</span>' +
      '<span class="new-price">' + formatCurrency(item.sale_price) + '</span>'
      : '<span class="new-price">' + formatCurrency(item.price) + '</span>'
    }
                    </span>
                </div>
            </div>
        </div>`;
};

const buttonLernMore = () => {
  return ` <div class="col-lg-12 text-center mt--20 ">
                <span onclick="learnMoreProductFilter()" class="btn-custom btn-bg-lighter">Xem thêm</span>
            </div>`;
};

const updateHtmlProductFilter = (data) => {
  const $productFilter = $('#main-product-filter');
  $productFilter.empty();
  if (data.length > 0) {
    data.forEach(function (item) {
      const prodItemHTML = productFilterHtml(item);
      $productFilter.append(prodItemHTML);
    });
    // $productFilter.append(buttonLernMore);
  } else {
    $productFilter.append(notCartHtml());
  }
};

// Kiểm tra và cập nhật hiển thị nút Xóa lọc
const updateClearFilterBtn = () => {
  const hasFilter =
    $('select[name="category"]').val() ||
    $('select[name="brand"]').val() ||
    $('select[name="price"]').val() ||
    $('select[name="sort"]').val();

  if (hasFilter) {
    $('#clear-filter-wrapper').show();
  } else {
    $('#clear-filter-wrapper').hide();
  }
};

// Xu ly lọc sản phẩm
const handleFilterChange = () => {
  updateClearFilterBtn(); // Hiện/ẩn nút ngay lập tức, không cần chờ fetch
  filterProduct();
};

$('.product-filter-select').change(handleFilterChange);

const filterProduct = async () => {
  // Get form data
  const formData = new FormData($('#form-prod-category').get(0));

  // Kiem tra co param search hay khong
  const queryParams = new URLSearchParams(window.location.search);
  const search = queryParams.get('search');
  // neu co search se them search vao params
  if (search) {
    formData.append('search', search);
  }

  // Set page parameter to 1 when applying a new filter or clearing
  formData.set('page', 1);

  //Lay param cua form va dua len url
  const queryString = new URLSearchParams(formData).toString();
  const newURL = `product-category?${queryString}`;
  history.pushState({}, '', newURL);

  $('#main-product-filter').css('opacity', '0.5');

  try {
    const fetchPromise = await fetch(newURL, {
      method: 'GET',
    });
    if (fetchPromise.ok) {
      const html = await fetchPromise.text();
      const parser = new DOMParser();
      const doc = parser.parseFromString(html, 'text/html');

      const newProducts = doc.querySelector('#main-product-filter').innerHTML;
      document.querySelector('#main-product-filter').innerHTML = newProducts;
      $('#main-product-filter').css('opacity', '1');

      // Khôi phục chế độ xem danh sách (nếu đang bật) cho các sản phẩm mới
      if ($('.shop-pro-inner').hasClass('list-view')) {
        $('.pro-gl-content').addClass('width-100');
      }
      if ($('.shop-pro-inner').hasClass('list-view-50')) {
        $('.pro-gl-content').addClass('width-50');
      }

      const newLoadMore = doc.querySelector('#load-more-container');
      const currentLoadMore = document.querySelector('#load-more-container');

      if (currentLoadMore) {
        currentLoadMore.remove();
      }

      if (newLoadMore) {
        document.querySelector('#main-product-filter').insertAdjacentHTML('afterend', newLoadMore.outerHTML);
      }
    }
  } catch (error) {
    console.log(error);
    $('#main-product-filter').css('opacity', '1');
  }
};

// Xử lý In hóa đơn
const printInvoice = (id) => {
  // Gửi yêu cầu AJAX để lấy base64PDFContent
  $.ajax({
    url: 'admin/order/printInvoiceApi/' + id,
    type: 'GET',
    success: function (base64PDFContent) {
      printPDF(base64PDFContent);
    },
    error: function (xhr, status, error) {
      console.error('Error:', error);
    },
  });
};

// Xử lý sự kiện khi click nút Xóa lọc (không reload trang)
$('#btn-clear-filter').on('click', function () {
  // 1. Đưa tất cả các ô select về giá trị mặc định ban đầu (Option đầu tiên)
  $('.product-filter-select').prop('selectedIndex', 0);

  // 2. Ẩn nút Xóa lọc
  $('#clear-filter-wrapper').hide();

  // 3. Giữ lại từ khóa search (nếu có) và xóa các param lọc trên URL
  const queryParams = new URLSearchParams(window.location.search);
  const searchParam = queryParams.get('search');
  const searchString = searchParam ? `?search=${searchParam}` : '';

  const newURL = `http://localhost/ecommerce/product-category${searchString}`;
  history.pushState({}, '', newURL);

  // 4. Gọi lại hàm fetch dữ liệu bằng AJAX
  filterProduct();

});