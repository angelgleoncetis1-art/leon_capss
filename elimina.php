<?php
$conexion = new mysqli("localhost", "root", "", "gorras_db");

$id = $_POST['id'];
$sql = "DELETE FROM usuarios WHERE id=$id";
$conexion->query($sql);

session_start();
session_destroy();

header("Location:index.php");
?>