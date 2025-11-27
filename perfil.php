<?php
session_start();
$conexion = new mysqli("localhost", "root", "", "gorras_db");

$id = $_SESSION['id'];
$usuario = $conexion->query("SELECT * FROM usuarios WHERE id=$id")->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<body>
<h2>Perfil</h2>

<form action="actualiza.php" method="POST">
<input type="hidden" name="id" value="<?php echo $usuario['id']; ?>">
<input type="text" name="nombre" value="<?php echo $usuario['nombre']; ?>">
<input type="email" name="email" value="<?php echo $usuario['email']; ?>">
<button type="submit">Actualizar</button>
</form>

<br>

<form action="elimina.php" method="POST">
<input type="hidden" name="id" value="<?php echo $usuario['id']; ?>">
<button type="submit">Eliminar cuenta</button>
</form>

</body>
</html>