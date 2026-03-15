<?php
require 'includes/db.php';
$mensaje = [];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"]; $correo = $_POST["correo"];
    $pass = $_POST["pass"];     $pass2  = $_POST["pass2"];
    if (!$nombre || !$correo || !$pass) {
        $mensaje = ["tipo"=>"error","texto"=>"Todos los campos son obligatorios"];
    } elseif ($pass != $pass2) {
        $mensaje = ["tipo"=>"error","texto"=>"Las contraseñas no coinciden"];
    } else {
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO usuarios (nombre,correo,contraseña,rol) VALUES(?,?,?,'usuario')");
        $stmt->bind_param("sss", $nombre, $correo, $hash);
        if ($stmt->execute()) { header("Location: login.php"); exit; }
        else { $mensaje = ["tipo"=>"error","texto"=>"El correo ya está registrado"]; }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Crear cuenta · Huellitas</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="auth-wrapper">
  <div class="auth-panel-left">
    <div class="auth-panel-left-inner">
      <div class="auth-big-title">Únete a<br>la <em>familia</em></div>
      <p>Miles de animales esperan un hogar. Regístrate y encuentra a tu nuevo mejor amigo hoy.</p>
      <div class="auth-dots"><span></span><span></span><span></span></div>
    </div>
  </div>

  <div class="auth-panel-right">
    <div class="auth-form-inner">
      <div class="brand">Huellitas <span>en Casa</span></div>
      <p class="subtitle">Crea tu cuenta gratuita</p>

      <?php if($mensaje): ?>
        <div class="msg msg-<?= $mensaje['tipo'] ?>"><?= htmlspecialchars($mensaje['texto']) ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="form-group">
          <label>Nombre completo</label>
          <input type="text" name="nombre" placeholder="Tu nombre" required>
        </div>
        <div class="form-group">
          <label>Correo electrónico</label>
          <input type="email" name="correo" placeholder="tu@correo.com" required>
        </div>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
          <div class="form-group">
            <label>Contraseña</label>
            <input type="password" name="pass" placeholder="••••••••" required>
          </div>
          <div class="form-group">
            <label>Confirmar</label>
            <input type="password" name="pass2" placeholder="••••••••" required>
          </div>
        </div>
        <button class="btn btn-lg" type="submit" style="width:100%;">Crear cuenta</button>
      </form>

      <p style="text-align:center; margin-top:22px; font-size:0.85rem; color:var(--text-muted);">
        ¿Ya tienes cuenta?
        <a href="login.php" style="color:var(--accent); font-weight:600;">Inicia sesión</a>
      </p>
    </div>
  </div>
</div>
</body>
</html>