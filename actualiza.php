<?php
$conexion = new mysqli("localhost", "root", "", "gorras_db");

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$email = $_POST['email'];

$sql = "UPDATE usuarios SET nombre='$nombre', email='$email' WHERE id=$id";
$conexion->query($sql);

header("Location:perfil.php");
?>