<?php
<script src="../assets/js/scripts.js"></script>

session_start();
if(!isset($_SESSION['user'])){
    header("Location: ../index.php");
    exit;
}
require_once "../models/Product.php";
$product = new Product();

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $product->create($name, $description, $price);
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h1>Agregar Producto</h1>
    <form method="POST" action="">
        <input type="text" name="name" placeholder="Nombre" class="form-control mb-2" required>
        <textarea name="description" placeholder="Descripción" class="form-control mb-2"></textarea>
        <input type="number" step="0.01" name="price" placeholder="Precio" class="form-control mb-2" required>
        <button class="btn btn-primary">Agregar</button>
    </form>
</div>
</body>
</html>
