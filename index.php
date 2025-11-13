<?php
<script src="assets/js/scripts.js"></script>

session_start();
require_once "models/User.php";

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $user = new User();
    $login = $user->login($username, $password);

    if($login){
        $_SESSION['user'] = $login;
        header("Location: views/dashboard.php");
        exit;
    } else {
        $error = "Usuario o contraseña incorrecta";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Tienda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card p-4 shadow">
                <h3 class="card-title text-center mb-3">Iniciar sesión</h3>
                <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
                <form method="POST" action="">
                    <input type="text" name="username" placeholder="Usuario" class="form-control mb-2" required>
                    <input type="password" name="password" placeholder="Contraseña" class="form-control mb-2" required>
                    <button class="btn btn-primary w-100">Ingresar</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
