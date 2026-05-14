<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">

    <title><?= $title ?? '' ?> - <?= $config['app']['site_name'] ?? 'Bloom Chic' ?></title>
    <meta name="keywords"
        content="apparel, catalog, clean, ecommerce, ecommerce HTML, electronics, fashion, html eCommerce, html store, minimal, multipurpose, multipurpose ecommerce, online store, responsive ecommerce template, shops" />
    <meta name="description" content="Best ecommerce html template for single and multi vendor store.">
    <meta name="author" content="Khánh Ly">
    <base href="<?= _WEB_ROOT ?>/">

    <!-- site Favicon -->
    <link rel="icon" href="public/client/images/logo/logo.png?v=<?= time() ?>" sizes="32x32" />
    <link rel="apple-touch-icon" href="public/client/images/logo/logo.png?v=<?= time() ?>" />
    <meta name="msapplication-TileImage" content="public/client/images/logo/logo.png?v=<?= time() ?>" />

    <!-- css Icon Font -->
    <link rel="stylesheet" href="public/client/css/vendor/ecicons.min.css" />
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css"
        integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Mulish:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;0,1000;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900;1,1000&display=swap"
        rel="stylesheet">


    <!-- css All Plugins Files -->
    <link rel="stylesheet" href="public/client/css/plugins/animate.css" />
    <link rel="stylesheet" href="public/client/css/plugins/swiper-bundle.min.css" />
    <link rel="stylesheet" href="public/client/css/plugins/jquery-ui.min.css" />
    <link rel="stylesheet" href="public/client/css/plugins/countdownTimer.css" />
    <link rel="stylesheet" href="public/client/css/plugins/slick.min.css" />
    <link rel="stylesheet" href="public/client/css/plugins/bootstrap.css" />

    <!-- Main Style -->
    <!-- <link rel="stylesheet" type="text/css" href="public/client/css/base-custom.css"> -->

    <link rel="stylesheet" href="public/client/css/demo1.css" />
    <link rel="stylesheet" href="public/client/css/style.css?v=<?= time() ?>" />
    <link rel="stylesheet" href="public/client/css/coupon.css?v=<?= time() ?>" />
    <link rel="stylesheet" href="public/client/css/chatbot.css?v=<?= time() ?>" />
    <link rel="stylesheet" href="public/client/css/custom.css?v=<?= time() ?>" />
    <link rel="stylesheet" href="public/client/css/responsive.css" />

    <!-- Background css -->
    <link rel="stylesheet" id="bg-switcher-css" href="public/client/css/backgrounds/bg-4.css">

    <!-- Swal -->
    <script src="public/includes/js/sweetalert2.all.min.js"></script>

</head>

<body>
    <div id="ec-overlay"><span class="loader_ec"></span></div>
    <?php
    global $config;

    require_once 'app/views/includes/header.php';
    $dataStoreCustom = ViewShare::$dataShare['dataStoreCustom'];
    //hide breadcumb
    if ($pages != 'product/detailProduct' && $pages != 'home') {
        require_once 'app/views/includes/breadcumb.php';
    }
    ?>

    <div class="main">
        <?php require_once 'app/views/pages/client/' . $pages . '.php' ?>
    </div>

    <?php require_once 'app/views/includes/footer.php' ?>
    <!-- <div class="closeMask"></div> -->

    <script src="public/client/js/vendor/jquery-3.5.1.min.js"></script>
    <script src="public/client/js/vendor/popper.min.js"></script>
    <script src="public/client/js/vendor/bootstrap.min.js"></script>
    <script src="public/client/js/vendor/jquery-migrate-3.3.0.min.js"></script>
    <script src="public/client/js/vendor/modernizr-3.11.2.min.js"></script>


    <!--Plugins JS-->
    <script src="public/client/js/plugins/swiper-bundle.min.js"></script>
    <script src="public/client/js/plugins/countdownTimer.min.js"></script>
    <script src="public/client/js/plugins/scrollup.js"></script>
    <script src="public/client/js/plugins/jquery.zoom.min.js"></script>
    <script src="public/client/js/plugins/slick.min.js"></script>
    <script src="public/client/js/plugins/infiniteslidev2.js"></script>
    <script src="public/client/js/vendor/jquery.magnific-popup.min.js"></script>
    <script src="public/client/js/plugins/jquery.sticky-sidebar.js"></script>

    <!-- Main Js -->
    <script src="public/client/js/vendor/index.js"></script>
    <script src="public/client/js/main.js?v=<?= time() ?>"></script>

    <!-- Services -->
    <script src="services/base.js?v=<?= time() + 5 ?>"></script>
    <script src="services/productService.js?v=<?= time() + 5 ?>"></script>
    <script src="services/cartService.js?v=<?= time() + 5 ?>"></script>
    <script src="services/ratingService.js?v=<?= time() + 5 ?>"></script>
    <script src="services/userService.js?v=<?= time() + 5 ?>"></script>
    <script src="services/wishlistService.js?v=<?= time() + 5 ?>"></script>
    <script src="services/couponService.js?v=<?= time() ?>"></script>

    <script>
        window.isLoggedIn = <?= (isset($userData) && !empty($userData)) ? 'true' : 'false' ?>;
    </script>

    <script>
        $('.rating-wrapper .star').hover(
            function () {
                $(this).addClass('hovered');
                $(this).prevAll().addClass('hovered');
            },
            function () {
                $('.rating-wrapper .star').removeClass('hovered');
            },
        );

        $('.rating-wrapper .star').click(function () {
            var rating = $(this).data('rating');
            $('#currentRating').val(rating);
            $('.rating-wrapper .star').removeClass('selected');
            $(this).addClass('selected');
            $(this).prevAll().addClass('selected');
        });

        const couponEle = $('.code-coupon');

        couponEle.on('click', function () {
            const $this = $(this);
            const couponCode = $this.text().trim();

            navigator.clipboard
                .writeText(couponCode)
                .then(function () {
                    $this.text('Copied!');
                })
                .catch(function (err) {
                    console.error('KhÃ´ng thá»ƒ sao chÃ©p mÃ£: ', err);
                });
        });
    </script>

    <script>
        /* ========================================================
           SMART SEARCH AUTOCOMPLETE
        ======================================================== */
        (function () {
            const configs = [
                {
                    inputId: 'header-search-input',
                    dropdownId: 'search-suggest-dropdown',
                    formId: 'header-search-form'
                },
                {
                    inputId: 'header-search-input-res',
                    dropdownId: 'search-suggest-dropdown-res',
                    formId: 'header-search-form-res'
                }
            ];

            /* --- Global state & helpers --- */
            function formatCurrency(price) {
                return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(price);
            }

            function highlightText(text, keyword) {
                if (!keyword) return escapeHtml(text);
                const escaped = keyword.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
                return escapeHtml(text).replace(new RegExp('(' + escaped + ')', 'gi'), '<mark>$1</mark>');
            }

            function escapeHtml(str) {
                return str.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
            }

            /* --- Initialize each search bar --- */
            configs.forEach(config => {
                const input = document.getElementById(config.inputId);
                const dropdown = document.getElementById(config.dropdownId);
                const form = document.getElementById(config.formId);

                if (!input || !dropdown) return;

                let debounceTimer = null;
                let activeIndex = -1;
                let currentItems = [];

                function showLoading() {
                    dropdown.style.display = 'block';
                    dropdown.innerHTML = '<div class="search-suggest-loading"><div class="search-suggest-spinner"></div>Äang tÃ¬m kiáº¿m...</div>';
                }

                function hideDropdown() {
                    dropdown.style.display = 'none';
                    dropdown.innerHTML = '';
                    activeIndex = -1;
                    currentItems = [];
                }

                function renderResults(products, keyword) {
                    dropdown.innerHTML = '';
                    activeIndex = -1;
                    currentItems = [];

                    if (!products || products.length === 0) {
                        dropdown.innerHTML = '<div class="search-suggest-empty">KhÃ´ng tÃ¬m tháº¥y sáº£n pháº©m phÃ¹ há»£p.</div>';
                        dropdown.style.display = 'block';
                        return;
                    }

                    const header = document.createElement('div');
                    header.className = 'search-suggest-header';
                    header.textContent = 'Gá»£i Ã½ sáº£n pháº©m';
                    dropdown.appendChild(header);

                    products.forEach(prod => {
                        const link = document.createElement('a');
                        link.className = 'search-suggest-item';
                        link.href = 'product/' + prod.slug + '-' + prod.id;

                        let displayPrice = parseFloat(prod.price);
                        if (prod.discount > 0) displayPrice *= (1 - prod.discount / 100);

                        link.innerHTML = `
                        <img class="suggest-thumb" src="${escapeHtml(prod.thumb)}" alt="${escapeHtml(prod.title)}" loading="lazy">
                        <div class="suggest-info">
                            <div class="suggest-title">${highlightText(prod.title, keyword)}</div>
                            <div class="suggest-price">${formatCurrency(displayPrice)}</div>
                        </div>`;
                        dropdown.appendChild(link);
                        currentItems.push(link);
                    });

                    const viewAll = document.createElement('a');
                    viewAll.className = 'search-suggest-viewall';
                    viewAll.href = 'product-category?search=' + encodeURIComponent(keyword);
                    viewAll.innerHTML = `<i class="fi-rr-search"></i> Xem táº¥t cáº£ káº¿t quáº£ cho "<strong>${escapeHtml(keyword)}</strong>"`;
                    dropdown.appendChild(viewAll);
                    dropdown.style.display = 'block';
                }

                function fetchSuggestions(keyword) {
                    showLoading();
                    fetch('product/searchSuggest?q=' + encodeURIComponent(keyword))
                        .then(res => res.json())
                        .then(data => {
                            if (data && data.data) renderResults(data.data, keyword);
                            else hideDropdown();
                        })
                        .catch(() => hideDropdown());
                }

                function updateActiveItem(newIndex) {
                    currentItems.forEach(el => el.classList.remove('active'));
                    activeIndex = newIndex;
                    if (activeIndex >= 0 && activeIndex < currentItems.length) {
                        currentItems[activeIndex].classList.add('active');
                        currentItems[activeIndex].scrollIntoView({ block: 'nearest' });
                    }
                }

                input.addEventListener('input', function () {
                    const keyword = this.value.trim();
                    clearTimeout(debounceTimer);
                    if (keyword.length < 1) { hideDropdown(); return; }
                    debounceTimer = setTimeout(() => fetchSuggestions(keyword), 280);
                });

                input.addEventListener('keydown', function (e) {
                    if (dropdown.style.display === 'none') return;
                    if (e.key === 'ArrowDown') {
                        e.preventDefault();
                        updateActiveItem(Math.min(activeIndex + 1, currentItems.length - 1));
                    } else if (e.key === 'ArrowUp') {
                        e.preventDefault();
                        updateActiveItem(Math.max(activeIndex - 1, -1));
                        if (activeIndex === -1) input.focus();
                    } else if (e.key === 'Enter') {
                        if (activeIndex >= 0 && currentItems[activeIndex]) {
                            e.preventDefault();
                            window.location.href = currentItems[activeIndex].href;
                        }
                    } else if (e.key === 'Escape') {
                        hideDropdown();
                        input.blur();
                    }
                });

                input.addEventListener('focus', function () {
                    const keyword = this.value.trim();
                    if (keyword.length >= 1) fetchSuggestions(keyword);
                });

                document.addEventListener('click', function (e) {
                    if (form && !form.contains(e.target)) hideDropdown();
                });

                if (form) {
                    form.addEventListener('submit', () => hideDropdown());
                }
            });
        })();

    </script>

    <!-- Premium AI Chatbot UI -->
    <div class="chatbot-container">
        <!-- Chat Bubble -->
        <div id="chatbot-toggle" class="chatbot-toggle">
            <i class="fas fa-comment-dots"></i>
        </div>

        <!-- Chat Window -->
        <div id="chatbot-window" class="chatbot-window">
            <!-- Header -->
            <div class="chatbot-header">
                <div class="header-info">
                    <div class="header-avatar">
                        <i class="fas fa-robot"></i>
                        <span class="status-dot"></span>
                    </div>
                    <div class="header-text">
                        <h4>Trợ Lý Ảo AI</h4>
                        <p>Sẵn sàng hỗ trợ tức thì</p>
                    </div>
                </div>
                <div id="chatbot-close" class="chatbot-close">
                    <i class="fas fa-chevron-down"></i>
                </div>
            </div>

            <!-- Messages Area -->
            <div id="chatbot-messages" class="chatbot-messages">
                <div class="chatbot-message ai">
                    <div class="msg-content">
                        Xin chào! 👋 Tôi là trợ lý ảo AI. Bạn cần hỗ trợ vấn đề gì hôm nay?
                    </div>
                </div>

                <!-- Smart Suggestions -->
                <div class="chatbot-suggestions">
                    <div class="suggestion-row">
                        <button class="quick-btn" data-action="track_order">📦 Tra cứu đơn hàng</button>
                        <button class="quick-btn" data-action="promotions">🎁 Khuyến mãi hót</button>
                    </div>
                    <div class="suggestion-row center-row">
                        <button class="quick-btn" data-action="new_products">✨ Sản phẩm mới</button>
                    </div>
                </div>

                <!-- Messages will be appended here -->
                <div id="typing-indicator" class="typing-indicator">
                    <span></span><span></span><span></span>
                </div>
            </div>

            <!-- Input Area -->
            <div class="chatbot-input-wrapper">
                <form id="chatbot-form" class="chatbot-input-area">
                    <input type="text" id="chatbot-input" class="chatbot-input" placeholder="Viết tin nhắn ở đây..."
                        autocomplete="off">
                    <button type="submit" class="chatbot-send">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script src="services/chatbotService.js?v=<?= time() ?>"></script>

    <?php
    $toastMessage = Session::get('toastMessage');
    $toastType = Session::get('toastType');
    if (!empty($toastMessage)) {
        $this->ToastSession($toastMessage, $toastType);
    }
    ?>
    <div class="ec-side-cart-overlay"></div>
    <div class="closeMask"></div>
</body>

</html>