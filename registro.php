<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Registro</title>
    <style>
        body { font-family: Arial; background:#f5f5f5; display:flex; justify-content:center; align-items:center; height:100vh; }
        .container { background:white; padding:30px; width:350px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.2); }
        input { width:100%; padding:10px; margin:10px 0; }
        button { width:100%; padding:10px; background:#0078ff; color:white; border:none; border-radius:5px; }
    </style>
</head>
<body>
<div class="container">
<h2>Registro</h2>
<form action="registra.php" method="POST">
<input type="text" name="nombre" placeholder="Nombre" required>
<input type="email" name="email" placeholder="Correo" required>
<input type="password" name="password" placeholder="Contraseña" required>
<button type="submit">Registrarse</button>
</form>
</div>
</body>
</html>