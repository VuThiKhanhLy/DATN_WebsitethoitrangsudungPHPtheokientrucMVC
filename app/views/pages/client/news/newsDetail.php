<!-- News Detail Page -->
<section class="nd-page">
  <div class="container">

    <!-- Back button -->
    <a href="news" class="nd-back-btn">
      <i class="ecicon eci-arrow-left"></i> Quay lại tin tức
    </a>

    <div class="row">

      <!-- ======================== MAIN CONTENT ======================== -->
      <div class="col-lg-8 col-md-12 mb-4">
        <article class="nd-article-card">

          <!-- Meta info -->
          <div class="nd-meta">
            <span class="nd-meta-date">
              <i class="ecicon eci-calendar"></i>
              <?= $dataNew['create_at'] ?>
            </span>
            <span class="nd-meta-divider"></span>
            <span class="nd-meta-views">
              <i class="ecicon eci-eye"></i>
              <?= number_format($dataNew['view']) ?> lượt xem
            </span>
          </div>

          <!-- Article title -->
          <h1 class="nd-title"><?= $dataNew['title'] ?></h1>

          <hr class="nd-divider">

          <!-- Article body -->
          <div class="nd-body">
            <?= $dataNew['content'] ?>
          </div>

          <!-- Share row -->
          <div class="nd-share">
            <span class="nd-share-label">Chia sẻ:</span>
            <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($_SERVER['REQUEST_URI'] ?? '') ?>"
               target="_blank" rel="noopener"
               title="Chia sẻ lên Facebook"
               style="display:inline-flex;align-items:center;justify-content:center;width:36px;height:36px;border-radius:8px;background:#1877F2;color:#fff;font-size:16px;text-decoration:none;">
              <i class="ecicon eci-facebook"></i>
            </a>
          </div>

        </article>
      </div><!-- /main content -->

      <!-- ======================== SIDEBAR ======================== -->
      <div class="col-lg-4 col-md-12">
        <aside class="nd-sidebar">

          <!-- Search -->
          <div class="nd-sidebar-card">
            <span class="nd-sidebar-card-title">Tìm kiếm</span>
            <form class="nd-search-form" action="news" method="GET">
              <input type="text" name="q" placeholder="Nhập từ khóa tìm kiếm…">
              <button type="submit"><i class="ecicon eci-search"></i></button>
            </form>
          </div>

          <!-- Recent news -->
          <div class="nd-sidebar-card">
            <span class="nd-sidebar-card-title">Tin nổi bật</span>
            <ul class="nd-recent-list">
              <?php foreach ($dataNews as $item): ?>
              <?php if ($item['id'] == $dataNew['id']) continue; ?>
              <li class="nd-recent-item">
                <a href="news/<?= $item['slug'] . '-' . $item['id'] ?>">
                  <?= htmlspecialchars($item['title']) ?>
                </a>
                <span class="nd-recent-date"><?= $item['create_at'] ?></span>
              </li>
              <?php endforeach; ?>
            </ul>
          </div>

        </aside>
      </div><!-- /sidebar -->

    </div><!-- /row -->
  </div><!-- /container -->
</section>
