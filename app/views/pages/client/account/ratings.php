<style>
/* Premium Account CSS Base */
.acc-wrapper { padding: 60px 0; background-color: #f8fafc; font-family: 'Inter', sans-serif; }
.acc-sidebar { background: #ffffff; border-radius: 16px; padding: 24px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03); margin-bottom: 30px; }
.acc-nav-list { list-style: none; padding: 0; margin: 0; }
.acc-nav-item { margin-bottom: 8px; }
.acc-nav-link { display: flex; align-items: center; gap: 12px; padding: 12px 16px; color: #475569; font-weight: 500; border-radius: 10px; text-decoration: none; transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1); }
.acc-nav-link i { font-size: 18px; color: #94a3b8; transition: color 0.2s; width: 24px; text-align: center; }
.acc-nav-link:hover, .acc-nav-link.active { background-color: #eff6ff; color: #2563eb; }
.acc-nav-link:hover i, .acc-nav-link.active i { color: #2563eb; }
.acc-card { background: #ffffff; border-radius: 16px; padding: 30px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03); margin-bottom: 30px; }

/* Ratings Specific CSS */
.rating-header { border-bottom: 1px solid #e2e8f0; padding-bottom: 24px; margin-bottom: 24px; }
.rating-header h4 { margin: 0; font-size: 20px; font-weight: 700; color: #0f172a; }

.rating-item {
    display: flex;
    gap: 20px;
    padding: 20px;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    margin-bottom: 20px;
    transition: all 0.2s;
}

.rating-item:hover {
    border-color: #cbd5e1;
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
}

.rating-prod-img {
    width: 100px;
    height: 100px;
    border-radius: 8px;
    object-fit: cover;
}

.rating-content {
    flex: 1;
}

.rating-prod-title {
    font-size: 16px;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 8px;
    text-decoration: none;
    display: block;
}

.rating-prod-title:hover {
    color: #2563eb;
}

.rating-stars {
    display: flex;
    gap: 4px;
    color: #f59e0b;
    margin-bottom: 8px;
}

.rating-comment {
    font-size: 14px;
    color: #475569;
    line-height: 1.5;
    background: #f8fafc;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 8px;
}

.rating-date {
    font-size: 12px;
    color: #94a3b8;
}

.rating-empty {
    text-align: center;
    padding: 60px 20px;
    color: #94a3b8;
}

.rating-empty i {
    font-size: 48px;
    margin-bottom: 16px;
    display: block;
}

@media (max-width: 576px) {
    .rating-item {
        flex-direction: column;
    }
    .rating-prod-img {
        width: 100%;
        height: 200px;
    }
}
</style>

<section class="acc-wrapper">
    <div class="container">
        <div class="row">
            
            <!-- Sidebar Area -->
            <div class="col-lg-3 col-md-12">
                <div class="acc-sidebar">
                    <ul class="acc-nav-list">
                        <li class="acc-nav-item">
                            <a href="my-account" class="acc-nav-link">
                                <i class="fi-rr-user"></i> Hồ sơ của bạn
                            </a>
                        </li>
                        <li class="acc-nav-item">
                            <a href="my-wallet" class="acc-nav-link">
                                <i class="fi-rr-wallet"></i> Ví tiền của bạn
                            </a>
                        </li>
                        <li class="acc-nav-item">
                            <a href="account/addresses" class="acc-nav-link">
                                <i class="fi-rr-marker"></i> Sổ địa chỉ
                            </a>
                        </li>
                        <li class="acc-nav-item">
                            <a href="my-order" class="acc-nav-link">
                                <i class="fi-rr-shopping-bag"></i> Lịch sử mua hàng
                            </a>
                        </li>
                        <li class="acc-nav-item">
                            <a href="my-ratings" class="acc-nav-link active">
                                <i class="fi-rr-star"></i> Đánh giá & Phản hồi
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Main Content Area -->
            <div class="col-lg-9 col-md-12">
                <div class="acc-card">
                    
                    <div class="rating-header">
                        <h4>Đánh giá của bạn</h4>
                    </div>

                    <?php if (empty($dataRatings)): ?>
                        <div class="rating-empty">
                            <i class="fi-rr-comment-alt"></i>
                            <p>Bạn chưa thực hiện đánh giá sản phẩm nào.</p>
                            <a href="home" class="btn btn-primary btn-sm mt-3">Mua sắm ngay</a>
                        </div>
                    <?php else: ?>
                        <div class="rating-list">
                            <?php foreach ($dataRatings as $rating): ?>
                                <div class="rating-item">
                                    <a href="product/<?= $rating['slug'] . '-' . $rating['prod_id'] ?>">
                                        <img class="rating-prod-img" src="<?= $rating['thumb'] ?>" alt="<?= $rating['title'] ?>">
                                    </a>
                                    <div class="rating-content">
                                        <a href="product/<?= $rating['slug'] . '-' . $rating['prod_id'] ?>" class="rating-prod-title">
                                            <?= $rating['title'] ?>
                                        </a>
                                        <div class="rating-stars">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <i class="<?= $i <= $rating['star'] ? 'fas' : 'far' ?> fa-star"></i>
                                            <?php endfor; ?>
                                        </div>
                                        <div class="rating-comment">
                                            <?= htmlspecialchars($rating['comment']) ?>
                                        </div>
                                        <div class="rating-date">
                                            <i class="fi-rr-calendar"></i> Gửi ngày: <?= date('d/m/Y', strtotime($rating['create_at'])) ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>
</section>

