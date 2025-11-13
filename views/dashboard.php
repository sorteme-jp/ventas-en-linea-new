<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: ../index.php");
    exit;
}
require_once "../models/Product.php";
$product = new Product();
$products = $product->getAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Tienda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h1>Bienvenido, <?= $_SESSION['user']['username'] ?></h1>
    <a href="add_product.php" class="btn btn-success mt-2 mb-2">Agregar Producto</a>
    <h2 class="mt-4">Productos</h2>
    <table class="table table-bordered mt-2">
        <thead>
            <tr><th>ID</th><th>Nombre</th><th>Descripción</th><th>Precio</th></tr>
        </thead>
        <tbody>
        <?php foreach($products as $p): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td><?= $p['name'] ?></td>
                <td><?= $p['description'] ?></td>
                <td>$<?= $p['price'] ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>

