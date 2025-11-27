<?php
$conexion = new mysqli("localhost", "root", "", "gorras_db");

$nombre = $_POST['nombre'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$sql = "INSERT INTO usuarios (nombre, email, password)
        VALUES ('$nombre', '$email', '$password')";

$conexion->query($sql);

header("Location:index.php");
?>
