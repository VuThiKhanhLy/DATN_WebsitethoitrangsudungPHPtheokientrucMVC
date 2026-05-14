    <!-- Ec Blog page -->
    <section class="ec-page-content section-space-p">
        <div class="container">
            <div class="row">
                <div class="ec-blogs-rightside col-lg-12 col-md-12">

                    <!-- ========== NEWS SEARCH SECTION ========== -->
                    <div class="ns-search-section">
                        <div class="ns-search-label">
                            <span class="ns-search-icon">📰</span>
                            <span>Tìm kiếm tin tức</span>
                        </div>
                        <form class="ns-search-bar" action="news" method="GET">
                            <input type="text" name="q"
                                   value="<?= htmlspecialchars($searchKeyword ?? '') ?>"
                                   placeholder="Nhập từ khoá hoặc chủ đề bạn quan tâm…"
                                   autocomplete="off">
                            <button type="submit">
                                <i class="ecicon eci-search"></i> Tìm kiếm
                            </button>
                        </form>
                        <?php if (!empty($isSearching)): ?>
                        <div class="ns-result-info">
                            <?php if (count($dataNews) > 0): ?>
                                <i class="ecicon eci-check-circle" style="color:#3474d4;"></i>
                                Tìm thấy <strong><?= count($dataNews) ?></strong> bài viết cho
                                "<strong><?= htmlspecialchars($searchKeyword) ?></strong>"
                            <?php else: ?>
                                <i class="ecicon eci-times-circle" style="color:#e74c3c;"></i>
                                Không tìm thấy bài viết nào cho "<strong><?= htmlspecialchars($searchKeyword) ?></strong>"
                            <?php endif; ?>
                            &nbsp;·&nbsp; <a href="news" class="ns-clear-link">Xem tất cả tin tức</a>
                        </div>
                        <?php endif; ?>
                    </div>
                    <!-- ========== /NEWS SEARCH SECTION ========== -->


                    <!-- Blog content Start -->
                    <div class="ec-blogs-content">
                        <div class="ec-blogs-inner">
                            <div class="row">
                                <?php
                                foreach ($dataNews as $dataNewItem) {
                                    $urlLink = 'news/' . $dataNewItem['slug'] . '-' . $dataNewItem['id'];
                                ?>
                                    <div class="col-lg-4 col-md-6 col-sm-12 mb-5 ec-blog-block">
                                        <div class="ec-blog-inner h-100 d-flex flex-column bg-white shadow-sm" style="border: 1px solid #ebebeb; border-radius: 6px; overflow: hidden; transition: all 0.3s ease;">
                                            
                                            <a href="<?= $urlLink ?>" class="blog-image-wrapper position-relative text-center" style="overflow: hidden; display: block; border-bottom: 3px solid #3474d4; border-radius: 0; box-shadow: none; margin-bottom: 0;">
                                                <img class="blog-image w-100" src="<?= $dataNewItem['thumb'] ?>" alt="<?= $dataNewItem['title'] ?>" style="height: 220px; object-fit: cover; transition: transform 0.5s ease;" />
                                            </a>
                                            
                                            <div class="ec-blog-content p-4 d-flex flex-column flex-grow-1">
                                                <div class="ec-blog-meta mb-3 text-uppercase fw-bold d-flex align-items-center" style="font-size: 0.75rem; letter-spacing: 1px; color: #888;">
                                                    <span class="text-primary"><i class="fi-rr-calendar"></i> <?= (isset($dataNewItem['create_at']) ? Format::formatDate($dataNewItem['create_at']) : 'Mới') ?></span>
                                                    <span class="mx-2 opacity-30">|</span>
                                                    <span><i class="fi-rr-user"></i> <?= $dataNewItem['fullname'] ?></span>
                                                </div>
                                                
                                                <h4 class="ec-blog-title mb-3" style="line-height: 1.4;">
                                                    <a href="<?= $urlLink ?>" class="text-dark fw-bold text-decoration-none hover-primary" style="transition: color 0.3s ease; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; font-size: 1.25rem;">
                                                        <?= $dataNewItem['title'] ?>
                                                    </a>
                                                </h4>
                                                
                                                <p class="ec-blog-desc text-secondary mb-4 flex-grow-1" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; font-size: 0.95rem; line-height: 1.6;">
                                                    <?php 
                                                        $desc = 'Đang cập nhật nội dung bài viết...';
                                                        if (!empty($dataNewItem['short_description'])) {
                                                            $desc = $dataNewItem['short_description'];
                                                        } elseif (!empty($dataNewItem['description'])) {
                                                            $desc = strip_tags($dataNewItem['description']);
                                                        } elseif (!empty($dataNewItem['content'])) {
                                                            $desc = mb_substr(strip_tags(html_entity_decode($dataNewItem['content'])), 0, 250) . '...';
                                                        }
                                                        echo trim($desc);
                                                    ?>
                                                </p>

                                                <div class="mt-auto align-self-start">
                                                    <a href="<?= $urlLink ?>" class="btn btn-primary px-3 py-1" style="font-size: 0.85rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; border-radius: 4px;">
                                                        Đọc thêm <i class="fi-rr-arrow-small-right ms-1"></i>
                                                    </a>
                                                </div>
                                            </div>
                                            
                                        </div>
                                    </div>
                                <?php } ?>

                            </div>
                        </div>
                        <!-- Ec Pagination Start -->
                        <!-- <div class="ec-pro-pagination">
                            <span>Showing 1-12 of 21 item(s)</span>
                            <ul class="ec-pro-pagination-inner">
                                <li><a class="active" href="#">1</a></li>
                                <li><a href="#">2</a></li>
                                <li><a href="#">3</a></li>
                                <li><a href="#">4</a></li>
                                <li><a href="#">5</a></li>
                                <li><a class="next" href="#">Next <i class="ecicon eci-angle-right"></i></a></li>
                            </ul>
                        </div> -->
                        <!-- Ec Pagination End -->
                    </div>
                    <!--Blog content End -->
                </div>
            </div>
        </div>
    </section>
