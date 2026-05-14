<?php
$file = 'app/views/pages/client/product/detailProduct.php';
$content = file_get_contents($file);

// Remove the leftover video check in nav
$content = preg_replace('/<\?php if \(!empty\(\$dataProd\[\'video\'\]\)\): \?>\s*<\?php endif; \?>\s*<\/li>/u', '', $content);

file_put_contents($file, $content);
echo "Success";
