<?php 

require_once 'app/ProductController.php';

$productController = new ProductController();

$productId = (int) $_GET['id'];

$getProduct = $productController->showProduct($productId);

if (!$getProduct) {
    echo "Product not found with ID: " . $productId;
    exit;
} else {
    $productController->deleteProduct($getProduct['id']);
}
