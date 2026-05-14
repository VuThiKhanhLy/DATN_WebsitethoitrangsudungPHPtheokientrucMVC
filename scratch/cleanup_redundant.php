<?php
$file = 'app/views/pages/client/product/detailProduct.php';
$content = file_get_contents($file);

// Find the redundant block and remove it
$pattern = '/<\/script>\s*<div class="col-md-6">.*?<button class="btn btn-primary" onclick="addRatingProd\(\)" type="button" value="Submit">Gửi nhận xét<\/button>/s';
// Wait, I need to see where the button is.
?>
