<?php
$file = 'app/views/pages/client/product/detailProduct.php';
$content = file_get_contents($file);

$search1 = '<a class="nav-link" data-bs-toggle="tab" href="#ec-spt-nav-info">Xem thêm thông tin</a>';
$replace1 = $search1 . "\n                                     </li>\n                                     <?php if (!empty(\$dataProd['video'])): ?>\n                                     <li class=\"nav-item\">\n                                         <a class=\"nav-link\" data-bs-toggle=\"tab\" href=\"#ec-spt-nav-video\">Video</a>\n                                     </li>\n                                     <?php endif; ?>";

// Since I might have issues with exact match due to whitespace, I'll use regex
$content = preg_replace('/<a class="nav-link" data-bs-toggle="tab" href="#ec-spt-nav-info">Xem thêm thông tin<\/a>/u', $replace1, $content);

$search2 = '<div id="ec-spt-nav-info" class="tab-pane fade">';
$replace2 = $search2 . "\n                                    <div class=\"ec-single-pro-tab-moreinfo\">\n                                        <?= \$dataProd['short_description'] ?>\n                                    </div>\n                                </div>\n                                <?php if (!empty(\$dataProd['video'])): ?>\n                                <div id=\"ec-spt-nav-video\" class=\"tab-pane fade\">\n                                    <div class=\"ec-single-pro-tab-video text-center\">\n                                        <video controls style=\"max-width: 100%; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1);\">\n                                            <source src=\"<?= \$dataProd['video'] ?>\" type=\"video/mp4\">\n                                            Your browser does not support the video tag.\n                                        </video>\n                                    </div>\n                                </div>\n                                <?php endif; ?>";

// I need to be careful with replace2 because it might replace too much if the structure is generic.
// But ec-spt-nav-info is unique enough.

$content = preg_replace('/<div id="ec-spt-nav-info" class="tab-pane fade">\s*<div class="ec-single-pro-tab-moreinfo">\s*<\?= \$dataProd\[\'short_description\'\] \?>\s*<\/div>\s*<\/div>/u', $replace2, $content);

file_put_contents($file, $content);
echo "Done";
