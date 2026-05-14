<?php
$conn = mysqli_connect('localhost', 'root', '', 'ecommerce');
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$emails = ['admin@gmail.com', 'seller@gmail.com', 'lotmai02@gmail.com'];
foreach ($emails as $email) {
    $sql = "SELECT id, fullname, email, role_id FROM user WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    echo "--- User: $email ---\n";
    if ($row) {
        print_r($row);
    } else {
        echo "Not found\n";
    }
}
?>
