<?php

require 'layout/header.php';
require_once 'app/ProductController.php';

$productController = new ProductController();
$products = $productController->getProducts();

?>

<div class="container mt-5">
    <h1>CRUD PHP OOP</h1>

    <div class="card">
        <div class="card-header">
            <h5>Table Products</h5>
        </div>

        <div class="card-body">

            <a href="create-product.php" class="btn btn-primary">+ Create</a>

            <table id="products" class="table table-bordered table-striped" style="width:100%">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; ?>
                    <?php foreach ($products as $product) : ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $product['name']; ?></td>
                            <td>Rp. <?= number_format($product['price'], 0, ',', '.'); ?></td>
                            <td>
                                <a href="edit-product.php?id=<?= $product['id']; ?>" class="btn btn-warning">Edit</a>

                                <button class="btn btn-danger" onclick="deleteProduct(<?= $product['id']; ?>)">Delete</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function deleteProduct(id) {
        if (confirm('Are you sure you want to delete this product?')) {
            window.location.href = 'delete-product.php?id=' + id;
        }
    }
</script>
<?php require 'layout/footer.php'; ?>
