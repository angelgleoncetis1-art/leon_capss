<?php
session_start();
$conexion = new mysqli("localhost", "root", "", "gorras_db");

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM usuarios WHERE email='$email'";
$res = $conexion->query($sql);

if ($res->num_rows > 0) {
    $usuario = $res->fetch_assoc();

    if (password_verify($password, $usuario['password'])) {
        $_SESSION['id'] = $usuario['id'];
        header("Location:perfil.php");
        exit();
    }
}

echo "Credenciales incorrectas";
?>