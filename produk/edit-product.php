<?php
require_once '../Product.php';


// Periksa apakah ID produk disediakan
if (!isset($_GET['id'])) {
    header('Location: ../index.php');
    exit;
}

$product = new Product();
$productData = $product->getProductById($_GET['id']);

// Periksa apakah data produk ditemukan
if (!$productData) {
    echo "Product not found.";
    exit;
}

// Perbarui produk jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    $product->updateProduct($id, $name, $price, $description);

    header('Location: ../index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="container">
    <h1>Edit Product</h1>
    <form method="POST">
        <input type="hidden" name="id" value="<?= $productData['id'] ?>">

        <label for="name">Name</label>
        <input type="text" name="name" id="name" value="<?= htmlspecialchars($productData['name']) ?>" required>

        <label for="price">Price</label>
        <input type="number" name="price" id="price" step="0.01" value="<?= htmlspecialchars($productData['price']) ?>" required>

        <label for="description">Description</label>
        <textarea name="description" id="description" required><?= htmlspecialchars($productData['description']) ?></textarea>

        <button type="submit" class="btn btn-primary">Update Product</button>
    </form>
</div>
</body>
</html>
