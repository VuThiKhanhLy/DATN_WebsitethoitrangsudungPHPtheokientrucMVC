<?php
$file = 'app/views/pages/client/product/detailProduct.php';
$content = file_get_contents($file);

$search = '<div class="ec-ratting-media-upload mt-3 mb-3">';
$replace = '<div class="ec-ratting-media-upload mt-3 mb-3">
                                                            <div class="row">
                                                                <div class="col-md-6 mb-3 mb-md-0">
                                                                    <label class="form-label" style="font-weight: 600; font-size: 14px; color: #444;">
                                                                        <i class="fi-rr-picture mr-2"></i> Hình ảnh (Nhiều ảnh)
                                                                    </label>
                                                                    <input type="file" name="review_images[]" id="review_images" class="form-control" multiple accept="image/*" style="border-radius: 8px; font-size: 13px;">
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <label class="form-label" style="font-weight: 600; font-size: 14px; color: #444;">
                                                                        <i class="fi-rr-play-alt mr-2"></i> Video clip
                                                                    </label>
                                                                    <input type="file" name="review_videos[]" id="review_videos" class="form-control" multiple accept="video/*" style="border-radius: 8px; font-size: 13px;">
                                                                </div>
                                                            </div>
                                                            
                                                            <div id="media-preview" class="d-flex flex-wrap gap-2 mt-3"></div>

                                                            <small class="text-muted mt-2 d-block" style="font-style: italic;">
                                                                * Chia sẻ hình ảnh/video thực tế để giúp cộng đồng mua sắm tốt hơn!
                                                            </small>
                                                        </div>

                                                        <script>
                                                            function handleMediaPreview() {
                                                                const imageInput = document.getElementById("review_images");
                                                                const videoInput = document.getElementById("review_videos");
                                                                const previewContainer = document.getElementById("media-preview");

                                                                function renderPreviews() {
                                                                    previewContainer.innerHTML = "";
                                                                    
                                                                    if (imageInput.files) {
                                                                        Array.from(imageInput.files).forEach(file => {
                                                                            const reader = new FileReader();
                                                                            reader.onload = function(e) {
                                                                                const div = document.createElement("div");
                                                                                div.style = "width: 80px; height: 80px; border-radius: 8px; overflow: hidden; border: 2px solid #5D3FD3; position: relative;";
                                                                                div.innerHTML = `<img src="${e.target.result}" style="width: 100%; height: 100%; object-fit: cover;">`;
                                                                                previewContainer.appendChild(div);
                                                                            }
                                                                            reader.readAsDataURL(file);
                                                                        });
                                                                    }

                                                                    if (videoInput.files) {
                                                                        Array.from(videoInput.files).forEach(file => {
                                                                            const url = URL.createObjectURL(file);
                                                                            const div = document.createElement("div");
                                                                            div.style = "width: 120px; height: 80px; border-radius: 8px; overflow: hidden; border: 2px solid #ff4d4d; position: relative; background: #000;";
                                                                            div.innerHTML = `<video src="${url}" style="width: 100%; height: 100%; object-fit: cover;"></video>`;
                                                                            previewContainer.appendChild(div);
                                                                        });
                                                                    }
                                                                }

                                                                if (imageInput) imageInput.addEventListener("change", renderPreviews);
                                                                if (videoInput) videoInput.addEventListener("change", renderPreviews);
                                                            }

                                                            if (document.readyState === "complete" || document.readyState === "interactive") {
                                                                handleMediaPreview();
                                                            } else {
                                                                document.addEventListener("DOMContentLoaded", handleMediaPreview);
                                                            }
                                                        </script>';

// Find the whole block to replace
$pattern = '/<div class="ec-ratting-media-upload mt-3 mb-3">.*?<\/div>/s';
$content = preg_replace($pattern, $replace, $content, 1);

file_put_contents($file, $content);
echo "Success";
