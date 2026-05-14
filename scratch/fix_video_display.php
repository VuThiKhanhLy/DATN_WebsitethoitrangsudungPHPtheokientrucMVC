<?php
$file = 'app/views/pages/client/product/detailProduct.php';
$content = file_get_contents($file);

// 1. Add video to single-product-cover (Main slider)
// Put it before the images
$cover_search = '<div class="single-product-cover">';
$cover_replace = $cover_search . "\n                                            <?php if (!empty(\$dataProd['video'])): ?>\n                                                <div class=\"single-slide\">\n                                                    <video controls class=\"img-responsive\" style=\"width: 100%; aspect-ratio: 1/1; object-fit: cover; border-radius: 15px;\">\n                                                        <source src=\"<?= \$dataProd['video'] ?>\" type=\"video/mp4\">\n                                                    </video>\n                                                </div>\n                                            <?php endif; ?>";
$content = str_replace($cover_search, $cover_replace, $content);

// 2. Add video to single-nav-thumb (Thumbnail slider)
// Put it before the images
$nav_search = '<div class="single-nav-thumb">';
$nav_replace = $nav_search . "\n                                            <?php if (!empty(\$dataProd['video'])): ?>\n                                                <div class=\"single-slide\">\n                                                    <div class=\"video-thumbnail-placeholder\" style=\"position: relative; aspect-ratio: 1/1; background: #f0f0f0; border-radius: 8px; display: flex; align-items: center; justify-content: center; cursor: pointer;\">\n                                                        <i class=\"icofont-play-alt-2\" style=\"font-size: 2rem; color: #4f46e5;\"></i>\n                                                        <span style=\"position: absolute; bottom: 4px; font-size: 9px; font-weight: bold; color: #4f46e5;\">VIDEO</span>\n                                                    </div>\n                                                </div>\n                                            <?php endif; ?>";
$content = str_replace($nav_search, $nav_replace, $content);

// 3. Remove the Video Tab Link from the Nav
// We need to be careful with the whitespace here. 
// I'll use a more generic regex to find the video tab li
$content = preg_replace('/<li class="nav-item">\s*<a class="nav-link" data-bs-toggle="tab" href="#ec-spt-nav-video">Video<\/a>\s*<\/li>/u', '', $content);
// Also remove the stray </li> if I left one
$content = preg_replace('/<\/li>\s*<\/li>/u', '</li>', $content);

// 4. Remove the Video Tab Content
$content = preg_replace('/<\?php if \(!empty\(\$dataProd\[\'video\'\]\)\): \?>\s*<div id="ec-spt-nav-video" class="tab-pane fade">.*?<\/div>\s*<\/div>\s*<\?php endif; \?>/su', '', $content);

file_put_contents($file, $content);
echo "Success";
