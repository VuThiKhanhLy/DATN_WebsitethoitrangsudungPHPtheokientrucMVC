<?php
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "http://localhost/ecommerce/admin/product/hideComment");
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, "id=1");
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "X-Requested-With: XMLHttpRequest",
    "Accept: application/json"
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$server_output = curl_exec($ch);
curl_close($ch);
echo "RAW RESPONSE:\n";
echo ">>>" . $server_output . "<<<";
?>
