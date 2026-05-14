<?php
$file = 'app/views/pages/client/product/detailProduct.php';
$content = file_get_contents($file);

// 1. Remove the Video Tab link
$content = preg_replace('/<\?php if \(!empty\(\$dataProd\[\'video\'\]\)\): \?>\s*<li class="nav-item">\s*<a class="nav-link" data-bs-toggle="tab" href="#ec-spt-nav-video">Video<\/a>\s*<\/li>\s*<\?php endif; \?>/u', '', $content);

// 2. Remove the Video Tab content
$content = preg_replace('/<\?php if \(!empty\(\$dataProd\[\'video\'\]\)\): \?>\s*<div id="ec-spt-nav-video" class="tab-pane fade">\s*<div class="ec-single-pro-tab-video text-center">\s*<video controls style="max-width: 100%; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">\s*<source src="<\?= \$dataProd\[\'video\'\] \?>" type="video\/mp4">\s*Your browser does not support the video tag.\s*<\/video>\s*<\/div>\s*<\/div>\s*<\?php endif; \?>/u', '', $content);

// 3. Add video to single-product-cover
$cover_search = '<div class="single-product-cover">';
$cover_replace = $cover_search . "\n                                            <?php if (!empty(\$dataProd['video'])): ?>\n                                                <div class=\"single-slide\">\n                                                    <video controls class=\"img-responsive\" style=\"width: 100%; aspect-ratio: 1/1; object-fit: cover; border-radius: 15px;\">\n                                                        <source src=\"<?= \$dataProd['video'] ?>\" type=\"video/mp4\">\n                                                    </video>\n                                                </div>\n                                            <?php endif; ?>";
$content = str_replace($cover_search, $cover_replace, $content);

// 4. Add video to single-nav-thumb
$nav_search = '<div class="single-nav-thumb">';
$nav_replace = $nav_search . "\n                                            <?php if (!empty(\$dataProd['video'])): ?>\n                                                <div class=\"single-slide\">\n                                                    <div style=\"position: relative; aspect-ratio: 1/1; background: #f8f9fa; border-radius: 8px; display: flex; align-items: center; justify-content: center;\">\n                                                        <i class=\"icofont-play-alt-2\" style=\"font-size: 2rem; color: var(--primary-color);\"></i>\n                                                        <span style=\"position: absolute; bottom: 2px; font-size: 10px; font-weight: bold; color: var(--primary-color);\">VIDEO</span>\n                                                    </div>\n                                                </div>\n                                            <?php endif; ?>";
$content = str_replace($nav_search, $nav_replace, $content);

file_put_contents($file, $content);
echo "Done";
