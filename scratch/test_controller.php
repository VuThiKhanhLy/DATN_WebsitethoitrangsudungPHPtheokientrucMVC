<?php
// Initialize system
require_once 'app/Bridge.php';

// Force create an instance of Product controller
$productController = new Product();

// Mock request
$_SERVER['HTTP_X_REQUESTED_WITH'] = 'XMLHttpRequest';
$_POST['id'] = 1;

// Manually mock the user_id via reflection if needed, or we just let it fail.
// Wait, checkRoleAdmin requires Session.
Session::set('userLogin', 'MOCK_JWT_FOR_ADMIN'); // this will fail JWT decode, throwing error or returning empty.

ob_start();
try {
    $productController->hideComment();
} catch (Exception $e) {
    echo "EXCEPTION CAUGHT: " . $e->getMessage();
} catch (Error $e) {
    echo "ERROR CAUGHT: " . $e->getMessage();
}
$output = ob_get_clean();

echo "OUTPUT:\n";
echo ">>>" . $output . "<<<\n";

?>
