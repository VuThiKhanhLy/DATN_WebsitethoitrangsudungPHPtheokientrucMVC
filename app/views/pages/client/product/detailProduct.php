   <!-- Sart Single product -->
   <?php
    // echo '<pre>';
    // print_r($dataProd);
    // echo '</pre>';
    ?>
   <section class="ec-page-content section-space-p">
       <div class="container">
           <div class="row">
               <div class="ec-pro-rightside ec-common-rightside col-lg-12 col-md-12">

                   <!-- Single product content Start -->
                   <div class="single-pro-block">
                       <div class="single-pro-inner">
                           <div class="row">
                               <div class="single-pro-img single-pro-img-no-sidebar">
                                   <div class="single-product-scroll">
                                       <div class="single-product-cover">
                                            <?php if (!empty($dataProd['video'])): ?>
                                                <div class="single-slide">
                                                    <video controls class="img-responsive" style="width: 100%; aspect-ratio: 1/1; object-fit: cover; border-radius: 15px;">
                                                        <source src="<?= $dataProd['video'] ?>" type="video/mp4">
                                                    </video>
                                                </div>
                                            <?php endif; ?>
                                           <?php foreach ($dataImageProd as $thumbItem) {
                                            ?>
                                               <div class="single-slide zoom-image-hover">
                                                   <img class="img-responsive" src="<?= $thumbItem['image'] ?>" alt="<?= $dataProd['title'] ?>">
                                                   <?php if ($dataProd['quantity'] <= 0): ?>
                                                       <span class="flags" style="position: absolute; top: 20px; left: 0; z-index: 3;">
                                                           <span class="sold-out">SOLD OUT</span>
                                                       </span>
                                                   <?php endif; ?>
                                               </div>
                                           <?php } ?>

                                       </div>
                                       <div class="single-nav-thumb">
                                            <?php if (!empty($dataProd['video'])): 
                                                $videoUrl = $dataProd['video'];
                                                $thumbUrl = "";
                                                if (strpos($videoUrl, 'res.cloudinary.com') !== false) {
                                                    $thumbUrl = str_replace(['.mp4', '.webm', '.ogg', '.mov'], '.jpg', $videoUrl);
                                                }
                                            ?>
                                                <div class="single-slide">
                                                    <div class="video-thumbnail-placeholder" style="position: relative; aspect-ratio: 1/1; background: #000; border-radius: 8px; overflow: hidden; display: flex; align-items: center; justify-content: center; cursor: pointer;">
                                                        <?php if ($thumbUrl): ?>
                                                            <img src="<?= $thumbUrl ?>" style="width: 100%; height: 100%; object-fit: cover; opacity: 0.6;">
                                                        <?php endif; ?>
                                                        <div style="position: absolute; z-index: 2; display: flex; flex-direction: column; align-items: center;">
                                                            <i class="icofont-play-alt-2" style="font-size: 2.5rem; color: #fff; text-shadow: 0 2px 10px rgba(0,0,0,0.5);"></i>
                                                            <span style="font-size: 10px; font-weight: bold; color: #fff; letter-spacing: 1px; margin-top: -5px;">VIDEO</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                           <?php foreach ($dataImageProd as $imageItem) {
                                            ?>
                                               <div class="single-slide">
                                                   <img class="img-responsive" src="<?= $imageItem['image'] ?>" alt="<?= $dataProd['title'] ?>">
                                               </div>
                                           <?php } ?>

                                       </div>
                                   </div>
                               </div>
                               <div class="single-pro-desc single-pro-desc-no-sidebar">
                                   <div class="single-pro-content">
                                       <h5 class="ec-single-title"><?= $dataProd['title'] ?></h5>
                                       <div class="ec-single-rating-wrap">
                                           <div class="ec-single-rating">
                                               <?= Format::renderStars($dataProd['totalRatings']) ?>
                                           </div>
                                           <span class="ec-read-review">
                                               <a href="javascript:void(0)" onclick="$('.nav-tabs a[href=\'#ec-spt-nav-review\']').tab('show'); $('html, body').animate({scrollTop: $('.ec-single-pro-tab').offset().top - 70}, 100);">
                                                   (<?= $dataProd['totalUserRatings'] ?> Đánh giá)
                                               </a>
                                           </span>
                                       </div>
                                       <div class="ec-single-desc mb-4 "><?= $dataProd['short_description'] ?></div>



                                       <div class="ec-single-price-stoke">
                                           <div class="ec-single-price">
                                               <span class="ec-single-ps-title">Đơn giá</span>
                                               <div id="product-price">
                                                   <?php if ($dataProd['isVariant'] == 1) : ?>
                                                        <div class="d-flex flex-row align-items-baseline gap-2">
                                                            <span class="new-price">
                                                                <?php
                                                                $minSale = $productPrice[0]['min_sale_price'];
                                                                $maxSale = $productPrice[0]['max_sale_price'];
                                                                $minOrig = $productPrice[0]['min_price'];
                                                                $maxOrig = $productPrice[0]['max_price'];
                                                                $hasSaleDisplay = $productPrice[0]['has_sale'];

                                                                if ($minSale == $maxSale) {
                                                                    echo Format::formatCurrency($minSale);
                                                                } else {
                                                                    echo Format::formatCurrency($minSale) . ' - ' . Format::formatCurrency($maxSale);
                                                                }
                                                                ?>
                                                            </span>
                                                            <?php if ($hasSaleDisplay) : ?>
                                                                <span class="text-muted text-decoration-line-through small" style="font-size: 1.1rem; margin-left: 10px;">
                                                                    <?php 
                                                                    if ($minOrig == $maxOrig) {
                                                                        echo Format::formatCurrency($minOrig);
                                                                    } else {
                                                                        echo Format::formatCurrency($minOrig) . ' - ' . Format::formatCurrency($maxOrig);
                                                                    }
                                                                    ?>
                                                                </span>
                                                            <?php endif; ?>
                                                        </div>
                                                   <?php else : ?>
                                                       <?php if (isset($dataProd['sale_price']) && $dataProd['sale_price'] > 0) : ?>
                                                           <span class="new-price"><?= Format::formatCurrency($dataProd['sale_price']) ?></span>
                                                           <span class="fs-4 fw-bold ms-3 me-1 text-decoration-line-through text-muted"><?= Format::formatCurrency($dataProd['price']) ?></span>
                                                           <span class="text-danger fs-4"><?= ($dataProd['discount'] . '%') ?> </span>
                                                       <?php else : ?>
                                                           <span class="new-price"><?= Format::formatCurrency($dataProd['price']) ?></span>
                                                       <?php endif; ?>
                                                   <?php endif; ?>
                                               </div>
                                           </div>
                                           <div class="ec-single-stoke">
                                               <span class="ec-single-ps-title">Số lượng</span>
                                               <span id="product-stock" class="ec-single-sku "><?= $dataProd['quantity'] ?></span>
                                           </div>
                                       </div>
                                       <form id="formProduct" action="cart/addCartApi" method="post">
                                           <?php if ($dataProd['isVariant'] == 1) : ?>
                                            <div class="ec-pro-variation">
                                                <div class="ec-pro-variation-inner ec-pro-variation-size">
                                                    <span>Phân loại</span>
                                                    <div class="ec-pro-variation-content">
                                                        <input id="product_variant_id" type="hidden" name="product_variant_id">
                                                        <ul>
                                                            <?php
                                                             foreach ($dataVariant as $dataVariantItem) {
                                                             ?>
                                                                <li id="<?= $dataVariantItem['id'] ?>" onclick="getVariant(<?= $dataVariantItem['id'] ?>)"><span><?= $dataVariantItem['attribute_values'] ?></span></li>
                                                            <?php } ?>

                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php else : ?>
                                            <input id="product_variant_id" type="hidden" name="product_variant_id" value="<?= !empty($dataVariant) ? $dataVariant[0]['id'] : '' ?>">
                                            <?php endif; ?>
                                           <div class="ec-single-qty">
                                               <div class="qty-plus-minus">
                                                   <input class="qty-input" type="text" name="quantity" value="1" />
                                               </div>
                                                   <div class="ec-single-cart d-flex align-items-center">
                                                       <?php
                                                        $quantity = $dataProd['quantity'];
                                                        $isProductAvailable = ($quantity > 0);
                                                         $buttonText = $isProductAvailable ? 'Thêm Vào Giỏ Hàng' : 'Sản phẩm hết hàng';
                                                        ?>

                                                        <button id="buy-now" type="button" onclick="buyNow()" class="btn-buy-now" style="<?= !$isProductAvailable ? 'display: none !important;' : '' ?>">Mua Ngay</button>
                                                       <button id="add-Product-To-Cart" type="button" onclick="addCart()" class="btn-add-to-cart <?= !$isProductAvailable ? 'disabled' : '' ?>">
                                                           <i class="fi-rr-shopping-basket"></i> <?= $buttonText; ?>
                                                       </button>
                                                   </div>
                                                    <div class="ec-single-wishlist">
                                                        <?php $isInWishlist = in_array($dataProd['id'], $wishlistProductIds); ?>
                                                         <button class="ec-btn-group wishlist <?= $isInWishlist ? 'active' : '' ?> <?= (!isset($userData) || empty($userData)) ? 'wishlist-guest-handler' : '' ?>" onclick="addWishListByProd(<?= $dataProd['id'] ?>, this)" type="button" title="Wishlist">
                                                             <i class="<?= $isInWishlist ? 'ecicon eci-heart' : 'fi-rr-heart' ?>"></i>
                                                         </button>
                                                    </div>

                                           </div>
                                       </form>
                                       <div class="ec-single-social">
                                           <ul class="mb-0">
                                               <li class="list-inline-item facebook"><a href="#"><i class="ecicon eci-facebook"></i></a></li>
                                               <li class="list-inline-item twitter"><a href="#"><i class="ecicon eci-twitter"></i></a></li>
                                               <li class="list-inline-item instagram"><a href="#"><i class="ecicon eci-instagram"></i></a></li>
                                               <li class="list-inline-item youtube-play"><a href="#"><i class="ecicon eci-youtube-play"></i></a></li>
                                               <li class="list-inline-item behance"><a href="#"><i class="ecicon eci-behance"></i></a></li>
                                               <li class="list-inline-item whatsapp"><a href="#"><i class="ecicon eci-whatsapp"></i></a></li>
                                               <li class="list-inline-item plus"><a href="#"><i class="ecicon eci-plus"></i></a></li>
                                           </ul>
                                       </div>

                                   </div>
                               </div>
                           </div>
                       </div>
                   </div>
                   <!--Single product content End -->
                   <!-- Single product tab start -->
                   <div class="ec-single-pro-tab">
                       <div class="ec-single-pro-tab-wrapper">
                           <div class="ec-single-pro-tab-nav">
                               <ul class="nav nav-tabs">
                                    <?php $isReviewTabActive = (isset($_GET['tab']) && $_GET['tab'] == 'reviews'); ?>
                                    <li class="nav-item">
                                        <a class="nav-link <?= !$isReviewTabActive ? 'active' : '' ?>" data-bs-toggle="tab" href="#ec-spt-nav-details">Mô tả</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-bs-toggle="tab" href="#ec-spt-nav-info">Xem thêm thông tin</a>
                                     </li>
                                     
                                    <li class="nav-item">
                                        <a class="nav-link <?= $isReviewTabActive ? 'active' : '' ?>" data-bs-toggle="tab" href="#ec-spt-nav-review">Đánh giá</a>
                                    </li>
                               </ul>
                           </div>
                           <div class="tab-content ec-single-pro-tab-content">
                               <div id="ec-spt-nav-details" class="tab-pane fade <?= !$isReviewTabActive ? 'show active' : '' ?>">
                                   <div class="ec-single-pro-tab-desc">
                                       <?= $dataProd['description'] ?>
                                   </div>
                               </div>
                               <div id="ec-spt-nav-info" class="tab-pane fade">
                                    <div class="ec-single-pro-tab-moreinfo">
                                        <?= $dataProd['short_description'] ?>
                                    </div>
                                </div>
                                

                               <div id="ec-spt-nav-review" class="tab-pane fade <?= $isReviewTabActive ? 'show active' : '' ?>">
                                   <div class="row">
                                       <div id="comment-list" class="ec-t-review-wrapper">
                                           <!-- <div class="ec-t-review-item">
                                               <div class="ec-t-review-avtar">
                                                   <img src="public/client/images/review-image/1.jpg" alt="" />
                                               </div>
                                               <div class="ec-t-review-content">
                                                   <div class="ec-t-review-top">
                                                       <div class="ec-t-review-name">Jeny Doe</div>
                                                       <div class="ec-t-review-rating">
                                                           <i class="ecicon eci-star fill"></i>
                                                           <i class="ecicon eci-star fill"></i>
                                                           <i class="ecicon eci-star fill"></i>
                                                           <i class="ecicon eci-star fill"></i>
                                                           <i class="ecicon eci-star-o"></i>
                                                       </div>
                                                   </div>
                                                   <div class="ec-t-review-bottom">
                                                       <p>Lorem Ipsum is simply dummy text of the printing and
                                                           typesetting industry. Lorem Ipsum has been the industry's
                                                           standard dummy text ever since the 1500s, when an unknown
                                                           printer took a galley of type and scrambled it to make a
                                                           type specimen.
                                                       </p>
                                                   </div>
                                               </div>
                                           </div> -->


                                       </div>
                                       <?php if ($isPurchased && empty($userRating)) : ?>
                                        <div class="ec-ratting-content">
                                            <h3>Thêm cảm nghĩ của bạn</h3>
                                            <div class="ec-ratting-form">
                                                <form method="POST" id="formRatings">
                                                    <div class="rating-wrapper d-flex align-items-center  mb-4">
                                                        Số sao <span class="text-danger ">*</span>
                                                        <div class="reating-inner ms-3  ">
                                                            <input type="hidden" name="star" id="currentRating">
                                                            <input type="hidden" name="prod_id" value="<?= $dataProd['id'] ?>">
                                                            <span data-rating="1" class="star"><i class="fas fa-star"></i></span>
                                                            <span data-rating="2" class="star"><i class="fas fa-star"></i></span>
                                                            <span data-rating="3" class="star"><i class="fas fa-star"></i></span>
                                                            <span data-rating="4" class="star"><i class="fas fa-star"></i></span>
                                                            <span data-rating="5" class="star"><i class="fas fa-star"></i></span>
                                                        </div>
                                                    </div>

                                                    <div class="ec-ratting-input form-submit">
                                                        <textarea name="comment" placeholder="Cảm nghĩ của bạn"></textarea>
                                                        <div class="ec-ratting-media-upload mt-3 mb-3">
                                                            <div class="row">
                                                                <div class="col-md-6 mb-3 mb-md-0">
                                                                    <label class="label-premium" style="display: block; font-size: 0.8rem; font-weight: 700; color: #64748b; margin-bottom: 0.5rem; text-transform: uppercase; letter-spacing: 0.05em;">
                                                                        <i class="fi-rr-picture mr-2"></i> Ảnh (Tối đa 3)
                                                                    </label>
                                                                    <input type="file" name="review_images[]" id="review_images" multiple hidden accept="image/*" onchange="previewMedia(this, 'image')">
                                                                    <div class="media-grid-premium p-2" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(70px, 1fr)); gap: 0.5rem; background: #f8fafc; border-radius: 12px; border: 1px solid #e2e8f0; min-height: 90px;">
                                                                        <div id="image-preview-container" style="display: contents;"></div>
                                                                        <div class="add-media-item-premium" id="add-image-btn" onclick="document.getElementById('review_images').click()" style="width: 70px; height: 70px; border: 2px dashed #cbd5e1; border-radius: 12px; display: flex; flex-direction: column; align-items: center; justify-content: center; cursor: pointer; transition: all 0.3s; background: #fff; color: #64748b;">
                                                                            <i class="fi-rr-plus" style="font-size: 1.2rem; margin-bottom: 2px;"></i>
                                                                            <span style="font-size: 0.55rem; font-weight: 700; text-transform: uppercase;">Ảnh</span>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div class="col-md-6">
                                                                    <label class="label-premium" style="display: block; font-size: 0.8rem; font-weight: 700; color: #64748b; margin-bottom: 0.5rem; text-transform: uppercase; letter-spacing: 0.05em;">
                                                                        <i class="fi-rr-play-alt mr-2"></i> Video (Dưới 3s)
                                                                    </label>
                                                                    <input type="file" name="review_videos[]" id="review_videos" hidden accept="video/*" onchange="previewMedia(this, 'video')">
                                                                    <div class="media-grid-premium p-2" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(110px, 1fr)); gap: 0.5rem; background: #f8fafc; border-radius: 12px; border: 1px solid #e2e8f0; min-height: 90px;">
                                                                        <div id="video-preview-container" style="display: contents;"></div>
                                                                        <div class="add-media-item-premium" id="add-video-btn" onclick="document.getElementById('review_videos').click()" style="width: 110px; height: 70px; border: 2px dashed #cbd5e1; border-radius: 12px; display: flex; flex-direction: column; align-items: center; justify-content: center; cursor: pointer; transition: all 0.3s; background: #fff; color: #64748b;">
                                                                            <i class="fi-rr-play" style="font-size: 1.2rem; margin-bottom: 2px;"></i>
                                                                            <span style="font-size: 0.55rem; font-weight: 700; text-transform: uppercase;">Video</span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            
                                                            <small class="text-muted mt-2 d-block" style="font-style: italic;">
                                                                * Tối đa 3 ảnh và video dưới 3 giây!
                                                            </small>
                                                        </div>

                                                        <style>
                                                            .add-media-item-premium:hover {
                                                                border-color: #5D3FD3 !important;
                                                                color: #5D3FD3 !important;
                                                                background: rgba(93, 63, 211, 0.02) !important;
                                                                transform: translateY(-2px);
                                                            }
                                                            .media-preview-item {
                                                                position: relative;
                                                                border-radius: 10px;
                                                                border: 1px solid #e2e8f0;
                                                                background: #fff;
                                                                padding: 2px;
                                                                box-shadow: 0 1px 2px rgba(0,0,0,0.05);
                                                            }
                                                            .btn-remove-media {
                                                                position: absolute;
                                                                top: -8px;
                                                                right: -8px;
                                                                width: 20px;
                                                                height: 20px;
                                                                background: #fff;
                                                                color: #ff4d4d;
                                                                border-radius: 50%;
                                                                display: flex;
                                                                align-items: center;
                                                                justify-content: center;
                                                                font-size: 14px;
                                                                font-weight: bold;
                                                                cursor: pointer;
                                                                z-index: 10;
                                                                border: 1px solid #ff4d4d;
                                                                box-shadow: 0 2px 4px rgba(255, 77, 77, 0.2);
                                                                transition: all 0.2s;
                                                                line-height: 1;
                                                                padding: 0;
                                                            }
                                                            .btn-remove-media:hover {
                                                                background: #ff4d4d;
                                                                color: #fff;
                                                                transform: scale(1.1);
                                                            }
                                                        </style>

                                                        <script>
                                                            const imageDT = new DataTransfer();
                                                            const videoDT = new DataTransfer();

                                                            async function previewMedia(input, type) {
                                                                const dt = (type === 'image' ? imageDT : videoDT);
                                                                
                                                                if (type === 'video') {
                                                                    // Only 1 video allowed, clear previous if any
                                                                    dt.items.clear();
                                                                }

                                                                if (input.files) {
                                                                    for (const file of Array.from(input.files)) {
                                                                        if (type === 'image') {
                                                                            if (dt.files.length < 3) {
                                                                                dt.items.add(file);
                                                                            } else {
                                                                                alert('Bạn chỉ được chọn tối đa 3 hình ảnh!');
                                                                                break;
                                                                            }
                                                                        } else if (type === 'video') {
                                                                            // Check video duration
                                                                            const video = document.createElement('video');
                                                                            video.preload = 'metadata';
                                                                            const duration = await new Promise((resolve) => {
                                                                                video.onloadedmetadata = () => {
                                                                                    window.URL.revokeObjectURL(video.src);
                                                                                    resolve(video.duration);
                                                                                };
                                                                                video.src = URL.createObjectURL(file);
                                                                            });

                                                                            if (duration > 3) {
                                                                                alert('Video quá dài! Vui lòng chọn video dưới 3 giây.');
                                                                            } else {
                                                                                dt.items.add(file);
                                                                            }
                                                                        }
                                                                    }
                                                                    // Update input files
                                                                    input.files = dt.files;
                                                                    renderAllPreviews(type);
                                                                }
                                                            }

                                                            function removeMedia(index, type) {
                                                                const dt = (type === 'image' ? imageDT : videoDT);
                                                                dt.items.remove(index);
                                                                
                                                                const inputId = type === 'image' ? 'review_images' : 'review_videos';
                                                                document.getElementById(inputId).files = dt.files;
                                                                
                                                                renderAllPreviews(type);
                                                            }

                                                            function renderAllPreviews(type) {
                                                                const dt = (type === 'image' ? imageDT : videoDT);
                                                                const container = document.getElementById(type + '-preview-container');
                                                                const addButton = document.getElementById('add-' + type + '-btn');
                                                                
                                                                container.innerHTML = '';
                                                                
                                                                Array.from(dt.files).forEach((file, index) => {
                                                                    const div = document.createElement('div');
                                                                    div.className = 'media-preview-item';
                                                                    
                                                                    const removeBtn = `<button type="button" class="btn-remove-media" onclick="removeMedia(${index}, '${type}')">&times;</button>`;

                                                                    if (type === 'image') {
                                                                        div.style = 'width: 70px; height: 70px; margin-top: 5px; margin-right: 5px;';
                                                                        const reader = new FileReader();
                                                                        reader.onload = function(e) {
                                                                            div.innerHTML = `${removeBtn}<img src="${e.target.result}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">`;
                                                                        }
                                                                        reader.readAsDataURL(file);
                                                                    } else {
                                                                        div.style = 'width: 110px; height: 70px; background: #000; margin-top: 5px; margin-right: 5px;';
                                                                        div.innerHTML = `${removeBtn}<video src="${URL.createObjectURL(file)}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;"></video>`;
                                                                    }
                                                                    container.appendChild(div);
                                                                });

                                                                if (addButton) {
                                                                    addButton.style.display = dt.files.length >= (type === 'image' ? 3 : 1) ? 'none' : 'flex';
                                                                }
                                                            }
                                                        </script>


                                                        <button class="btn btn-primary" onclick="addRatingProd()" type="button" value="Submit">Gửi nhận xét</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                               </div>
                           </div>
                       </div>
                   </div>
                   <!-- product details description area end -->
               </div>

           </div>
       </div>
   </section>
   <!-- End Single product -->


    <!-- AI Recommendation Section Start -->
    <section class="section ec-repro-section section-space-p">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <div class="section-title">
                        <h2 class="ec-bg-title">AI Suggestions</h2>
                        <h2 class="ec-title">Gợi ý dành riêng cho bạn <i class="fi-rr-magic-wand" style="color: #7c3aed; font-size: 1.8rem; margin-left: 10px; vertical-align: middle;"></i></h2>
                        <p class="sub-title">Dựa trên sở thích và hành vi của bạn</p>
                    </div>
                </div>
            </div>
            <div class="ec-rel-slider">
                <?php 
                foreach ($dataProdAI as $prodAI) { 
                    $linkProductAI = 'product/' . $prodAI['slug'] . '-' . $prodAI['id'];
                ?>
                    <div class="ec-product-content">
                        <div class="ec-product-inner">
                            <div class="ec-pro-image-outer">
                                <div class="ec-pro-image">
                                    <a href="<?= $linkProductAI ?>" class="image">
                                        <img class="main-image" src="<?= $prodAI['thumb'] ?>" alt="<?= htmlspecialchars($prodAI['title']) ?>" />
                                    </a>
                                    <span class="flags">
                                        <?php if ($prodAI['quantity'] <= 0): ?>
                                            <span class="sold-out">SOLD OUT</span>
                                        <?php elseif (isset($prodAI['has_sale']) && $prodAI['has_sale'] > 0): ?>
                                            <span class="sale">Sale</span>
                                        <?php endif; ?>
                                    </span>
                                    <a href="<?= $linkProductAI ?>" class="quickview" title="Xem chi tiết"><i class="fi-rr-eye"></i></a>
                                    <div class="ec-pro-actions">
                                        <a href="<?= (isset($userData) && !empty($userData)) ? $linkProductAI : 'javascript:void(0)' ?>" 
                                           title="Thêm vào giỏ hàng" 
                                           class="add-to-cart <?= (!isset($userData) || empty($userData)) ? 'cart-guest-handler' : '' ?>">
                                            <i class="fi-rr-shopping-basket"></i>
                                        </a>
                                        <?php $isInWishlistAI = in_array($prodAI['id'], $wishlistProductIds); ?>
                                        <a href="javascript:void(0)" 
                                           onclick="<?= (isset($userData) && !empty($userData)) ? "addWishListByProd({$prodAI['id']}, this)" : '' ?>" 
                                           class="ec-btn-group wishlist <?= $isInWishlistAI ? 'active' : '' ?> <?= (!isset($userData) || empty($userData)) ? 'wishlist-guest-handler' : '' ?>" 
                                           title="Yêu thích">
                                            <i class="<?= $isInWishlistAI ? 'ecicon eci-heart' : 'fi-rr-heart' ?>"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="ec-pro-content">
                                <h5 class="ec-pro-title"><a href="<?= $linkProductAI ?>"><?= $prodAI['title'] ?></a></h5>
                                <div class="ec-pro-rating"><?= Format::renderStars($prodAI['totalRatings']) ?></div>
                                <span class="ec-price">
                                    <?php if (isset($prodAI['has_sale']) && $prodAI['has_sale'] > 0 && isset($prodAI['sale_price']) && $prodAI['sale_price'] > 0): ?>
                                        <span class="old-price"><?= Format::formatCurrency($prodAI['price']) ?></span>
                                        <span class="new-price"><?= Format::formatCurrency($prodAI['sale_price']) ?></span>
                                    <?php else: ?>
                                        <span class="new-price"><?= Format::formatCurrency($prodAI['price']) ?></span>
                                    <?php endif; ?>
                                </span>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </section>
    <!-- AI Recommendation Section End -->

   <!-- Related Product Start -->
   <section class="section ec-releted-product section-space-p">
       <div class="container">
           <div class="row">
               <div class="col-md-12 text-center">
                   <div class="section-title">
                       <h2 class="ec-bg-title">Sản phẩm liên quan</h2>
                       <h2 class="ec-title">Sản phẩm liên quan</h2>
                       <p class="sub-title">Duyệt qua Bộ sưu tập các sản phẩm hàng đầu</p>
                   </div>
               </div>
           </div>
           <div class="ec-rel-slider">
               <!-- Related Product Content -->
               <?php
                foreach ($dataProdCategory as $itemDataProd) {
                    $linkProduct = 'product/' . $itemDataProd['slug'] . '-' . $itemDataProd['id'];
                ?>
                   <div class="ec-product-content">
                       <div class="ec-product-inner">
                           <div class="ec-pro-image-outer">
                               <div class="ec-pro-image">
                                   <a href="<?= $linkProduct ?>" class="image">
                                       <img class="main-image" src="<?= $itemDataProd['thumb'] ?>" title="<?= $itemDataProd['title'] ?>" alt="<?= $itemDataProd['title'] ?>" />

                                   </a>
                                   <span class="flags">
                                        <?php if ($itemDataProd['quantity'] <= 0): ?>
                                            <span class="sold-out">SOLD OUT</span>
                                        <?php elseif (isset($itemDataProd['has_sale']) && $itemDataProd['has_sale'] > 0): ?>
                                            <span class="sale">Sale</span>
                                        <?php endif; ?>
                                    </span>
                                   <a href="<?= $linkProduct ?>" class="quickview">
                                       <i class="fi-rr-eye"></i>
                                   </a>
                                   <div class="ec-pro-actions">
                                        <a href="coming-soon" class="ec-btn-group compare" title="Compare"><i class="fi fi-rr-arrows-repeat"></i></a>
                                        <a href="<?= (isset($userData) && !empty($userData)) ? $linkProduct : 'javascript:void(0)' ?>" title="Add To Cart" class="add-to-cart <?= (!isset($userData) || empty($userData)) ? 'cart-guest-handler' : '' ?>"><i class="fi-rr-shopping-basket"></i></a>
                                        <?php $isInWishlistRelated = in_array($itemDataProd['id'], $wishlistProductIds); ?>
                                        <a href="javascript:void(0)" onclick="<?= (isset($userData) && !empty($userData)) ? "addWishListByProd({$itemDataProd['id']}, this)" : '' ?>" class="ec-btn-group wishlist <?= $isInWishlistRelated ? 'active' : '' ?> <?= (!isset($userData) || empty($userData)) ? 'wishlist-guest-handler' : '' ?>" title="Yêu thích">
                                            <i class="<?= $isInWishlistRelated ? 'ecicon eci-heart' : 'fi-rr-heart' ?>"></i>
                                        </a>
                                   </div>
                               </div>
                           </div>
                           <div class="ec-pro-content">
                               <h5 class="ec-pro-title">
                                   <a href="<?= $linkProduct ?>"><?= $itemDataProd['title'] ?>
                                   </a>
                               </h5>
                               <div class="ec-pro-rating">
                                   <?= Format::renderStars($itemDataProd['totalRatings']) ?>

                               </div>
                               <span class="ec-price">
                                   <?php
                                   if (isset($itemDataProd['has_sale']) && $itemDataProd['has_sale'] > 0 && isset($itemDataProd['sale_price']) && $itemDataProd['sale_price'] > 0) :
                                   ?>
                                       <span class="old-price"><?= Format::formatCurrency($itemDataProd['price']) ?></span>
                                       <span class="new-price"><?= Format::formatCurrency($itemDataProd['sale_price']) ?></span>
                                   <?php else: ?>
                                       <span class="new-price"><?= Format::formatCurrency($itemDataProd['price']) ?></span>
                                   <?php endif; ?>
                               </span>

                           </div>
                       </div>
                   </div>
               <?php } ?>
           </div>
       </div>
   </section>
    <!-- Related Product end -->

    <!-- Recently Viewed Start -->
    <section id="recently-viewed-section" class="section ec-recently-viewed section-space-p d-none">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <div class="section-title">
                        <h2 class="ec-bg-title">Đã xem</h2>
                        <h2 class="ec-title">Sản phẩm vừa xem</h2>
                        <p class="sub-title">Danh sách các sản phẩm bạn đã quan tâm gần đây</p>
                    </div>
                </div>
            </div>
            <div id="recently-viewed-container" class="ec-rel-slider">
                <!-- Recently Viewed Content populated by JS -->
            </div>
        </div>
    </section>
    <!-- Recently Viewed end -->

    <style>
        .ec-rel-slider, .ec-fb-slider {
            display: flex !important;
            overflow: hidden;
            flex-wrap: nowrap;
            margin-left: -15px;
            margin-right: -15px;
        }
        .ec-rel-slider .ec-product-content, .ec-fb-slider .ec-product-content {
            flex: 0 0 25%;
            padding: 0 15px;
            max-width: 25%;
        }
        @media (max-width: 991px) {
            .ec-rel-slider .ec-product-content, .ec-fb-slider .ec-product-content {
                flex: 0 0 33.33%;
                max-width: 33.33%;
            }
        }
        @media (max-width: 767px) {
            .ec-rel-slider .ec-product-content, .ec-fb-slider .ec-product-content {
                flex: 0 0 50%;
                max-width: 50%;
            }
        }
        @media (max-width: 480px) {
            .ec-rel-slider .ec-product-content, .ec-fb-slider .ec-product-content {
                flex: 0 0 100%;
                max-width: 100%;
            }
        }
        /* Slick slider overrides */
        .ec-rel-slider.slick-initialized, .ec-fb-slider.slick-initialized {
            display: block !important;
            position: relative !important;
        }
        .ec-rel-slider.slick-initialized .ec-product-content, .ec-fb-slider.slick-initialized .ec-product-content {
            max-width: none;
        }

        /* Minimalist Slider Arrows */
        .ec-rel-slider-wrapper {
            position: relative;
            margin: 0 -25px;
        }
        .ec-rel-slider .slick-arrow {
            position: absolute !important;
            top: 50% !important;
            transform: translateY(-50%) !important;
            z-index: 1000 !important;
            width: 44px;
            height: 44px;
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(8px);
            border: 1px solid rgba(0, 0, 0, 0.08) !important;
            border-radius: 50%;
            display: flex !important;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            color: #333 !important;
            font-size: 1.1rem;
            padding: 0 !important;
            margin: 0 !important;
            outline: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            line-height: 1 !important;
        }
        .ec-rel-slider .slick-arrow i {
            display: flex !important;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
            margin: 0 !important;
            padding: 0 !important;
            line-height: 1 !important;
            transition: transform 0.3s ease;
        }
        .ec-rel-slider .slick-arrow:hover {
            background: #5D3FD3 !important; /* Premium Brand Color */
            color: #fff !important;
            box-shadow: 0 8px 25px rgba(93, 63, 211, 0.25);
            border-color: transparent !important;
            transform: translateY(-50%) scale(1.05) !important;
        }
        .ec-rel-slider .slick-arrow:before,
        .ec-rel-slider .slick-arrow:after {
            content: none !important;
        }
        .ec-rel-slider .slick-prev {
            left: 5px !important;
            right: auto !important;
        }
        .ec-rel-slider .slick-next {
            right: 5px !important;
            left: auto !important;
        }
        .ec-rel-slider .slick-prev:hover i { transform: translateX(-2px); }
        .ec-rel-slider .slick-next:hover i { transform: translateX(2px); }
        .ec-rel-slider .slick-list {
            overflow: visible !important;
        }

        @media (max-width: 1300px) {
            .ec-rel-slider-wrapper { margin: 0; }
            .ec-rel-slider .slick-prev { left: 0px !important; }
            .ec-rel-slider .slick-next { right: 0px !important; }
            .ec-rel-slider .slick-arrow {
                background: rgba(255, 255, 255, 0.8);
                width: 30px;
                height: 30px;
                font-size: 1.2rem;
            }
        }
    </style>

    <script>
        window.addEventListener('load', function() {
            if (typeof jQuery !== 'undefined' && typeof jQuery.fn.slick !== 'undefined') {
                if (!$('.ec-rel-slider').parent().hasClass('ec-rel-slider-wrapper')) {
                    $('.ec-rel-slider').wrap('<div class="ec-rel-slider-wrapper"></div>');
                }
                if (!$('.ec-fb-slider').parent().hasClass('ec-rel-slider-wrapper')) {
                    $('.ec-fb-slider').wrap('<div class="ec-rel-slider-wrapper"></div>');
                }
                $('.ec-rel-slider').slick({
                    rows: 1,
                    dots: false,
                    arrows: true,
                    prevArrow: '<button type="button" class="slick-prev custom-arrow"><i class="fi-rr-angle-left"></i></button>',
                    nextArrow: '<button type="button" class="slick-next custom-arrow"><i class="fi-rr-angle-right"></i></button>',
                    infinite: true,
                    speed: 500,
                    slidesToShow: 4,
                    slidesToScroll: 1,
                    autoplay: true,
                    autoplaySpeed: 3000,
                    responsive: [
                        {
                            breakpoint: 1024,
                            settings: {
                                slidesToShow: 3,
                                slidesToScroll: 1,
                            }
                        },
                        {
                            breakpoint: 768,
                            settings: {
                                slidesToShow: 2,
                                slidesToScroll: 1,
                            }
                        },
                        {
                            breakpoint: 480,
                            settings: {
                                slidesToShow: 1,
                                slidesToScroll: 1,
                            }
                        }
                    ]
                });

                $('.ec-fb-slider').slick({
                    rows: 1,
                    dots: false,
                    arrows: true,
                    prevArrow: '<button type="button" class="slick-prev custom-arrow"><i class="fi-rr-angle-left"></i></button>',
                    nextArrow: '<button type="button" class="slick-next custom-arrow"><i class="fi-rr-angle-right"></i></button>',
                    infinite: true,
                    speed: 500,
                    slidesToShow: 4,
                    slidesToScroll: 1,
                    autoplay: true,
                    autoplaySpeed: 3000,
                    responsive: [
                        {
                            breakpoint: 1024,
                            settings: {
                                slidesToShow: 3,
                                slidesToScroll: 1,
                            }
                        },
                        {
                            breakpoint: 768,
                            settings: {
                                slidesToShow: 2,
                                slidesToScroll: 1,
                            }
                        },
                        {
                            breakpoint: 480,
                            settings: {
                                slidesToShow: 1,
                                slidesToScroll: 1,
                            }
                        }
                    ]
                });
            }
        });

        // Auto-scroll to the review tab content if we landed here from a review link
        window.addEventListener('load', function() {
            <?php if ($isReviewTabActive): ?>
                setTimeout(function() {
                    if (typeof jQuery !== 'undefined') {
                        // Smooth scroll down to the active tab
                        $('html, body').animate({
                            scrollTop: $('.ec-single-pro-tab').offset().top - 70
                        }, 500);
                    }
                }, 200); 
            <?php endif; ?>
        });

        /**
         * SMART RECOMMENDATION: Recently Viewed Logic
         */
        (function() {
            const currentProdId = "<?= $dataProd['id'] ?>";
            const currentProd = {
                id: currentProdId,
                title: <?= json_encode($dataProd['title']) ?>,
                slug: "<?= $dataProd['slug'] ?>",
                thumb: "<?= $dataProd['thumb'] ?>",
                price: "<?= Format::formatCurrency($dataProd['price']) ?>",
                link: "product/<?= $dataProd['slug'] . '-' . $dataProd['id'] ?>"
            };

            let recentlyViewed = JSON.parse(localStorage.getItem('recentlyViewed') || '[]');
            
            // Remove current if exists, then prepend it
            recentlyViewed = recentlyViewed.filter(p => p.id !== currentProdId);
            recentlyViewed.unshift(currentProd);
            
            // Keep only top 10
            recentlyViewed = recentlyViewed.slice(0, 10);
            localStorage.setItem('recentlyViewed', JSON.stringify(recentlyViewed));

            // Display other recently viewed products
            const displayList = recentlyViewed.filter(p => p.id !== currentProdId);
            if (displayList.length > 0) {
                const container = document.getElementById('recently-viewed-container');
                const section = document.getElementById('recently-viewed-section');
                
                displayList.forEach(p => {
                    const html = `
                        <div class="ec-product-content">
                            <div class="ec-product-inner">
                                <div class="ec-pro-image-outer">
                                    <div class="ec-pro-image">
                                        <a href="${p.link}" class="image">
                                            <img class="main-image" src="${p.thumb}" alt="${p.title}" />
                                        </a>
                                    </div>
                                </div>
                                <div class="ec-pro-content text-center">
                                    <h5 class="ec-pro-title"><a href="${p.link}">${p.title}</a></h5>
                                    <span class="ec-price"><span class="new-price">${p.price}</span></span>
                                </div>
                            </div>
                        </div>`;
                    container.innerHTML += html;
                });
                
                section.classList.remove('d-none');
            }
        })();
    </script>
