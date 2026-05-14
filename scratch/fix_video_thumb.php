<?php
$file = 'app/views/pages/client/product/detailProduct.php';
$content = file_get_contents($file);

$search = '<?php if (!empty($dataProd[\'video\'])): ?>
                                                <div class="single-slide">
                                                    <div class="video-thumbnail-placeholder" style="position: relative; aspect-ratio: 1/1; background: #f0f0f0; border-radius: 8px; display: flex; align-items: center; justify-content: center; cursor: pointer;">
                                                        <i class="icofont-play-alt-2" style="font-size: 2rem; color: #4f46e5;"></i>
                                                        <span style="position: absolute; bottom: 4px; font-size: 9px; font-weight: bold; color: #4f46e5;">VIDEO</span>
                                                    </div>
                                                </div>
                                            <?php endif; ?>';

$replace = '<?php if (!empty($dataProd[\'video\'])): 
                                                $videoUrl = $dataProd[\'video\'];
                                                $thumbUrl = "";
                                                if (strpos($videoUrl, \'res.cloudinary.com\') !== false) {
                                                    $thumbUrl = str_replace([\'.mp4\', \'.webm\', \'.ogg\', \'.mov\'], \'.jpg\', $videoUrl);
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
                                            <?php endif; ?>';

$content = str_replace($search, $replace, $content);

file_put_contents($file, $content);
echo "Success";
