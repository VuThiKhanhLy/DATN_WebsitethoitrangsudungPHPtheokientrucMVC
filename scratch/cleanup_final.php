<?php
$file = 'app/views/pages/client/product/detailProduct.php';
$lines = file($file);

// Remove redundant lines 343 to 353 (0-indexed: 342 to 352)
// Wait, I should be careful with line numbers if I edited it.
// I'll use content matching.

$content = file_get_contents($file);
$bad_block = '                                                                <div class="col-md-6">
                                                                    <label class="form-label" style="font-weight: 600; font-size: 14px; color: #444;">
                                                                        <i class="fi-rr-play-alt mr-2"></i> Video clip
                                                                    </label>
                                                                    <input type="file" name="review_videos[]" class="form-control" multiple accept="video/*" style="border-radius: 8px; font-size: 13px;">
                                                                </div>
                                                            </div>
                                                            <small class="text-muted mt-2 d-block" style="font-style: italic;">
                                                                * Chia sẻ hình ảnh/video thực tế để giúp cộng đồng mua sắm tốt hơn!
                                                            </small>
                                                        </div>';

$content = str_replace($bad_block, '', $content);
file_put_contents($file, $content);
echo "Success";
