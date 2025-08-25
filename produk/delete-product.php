<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../Product.php';

// Periksa apakah ID produk disediakan
if (!isset($_GET['id'])) {
    header('Location: ../index.php');
    exit;
}

$product = new Product();
$product->deleteProduct($_GET['id']);

// Redirect ke halaman utama setelah penghapusan
header('Location: ../index.php');
exit;
?>
