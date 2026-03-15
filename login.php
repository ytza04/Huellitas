<?php
session_start();
require 'includes/db.php';
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = $_POST["correo"];
    $pass   = $_POST["pass"];
    $stmt   = $conn->prepare("SELECT * FROM usuarios WHERE correo = ?");
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows == 1) {
        $user = $res->fetch_assoc();
        if (password_verify($pass, $user["contraseña"])) {
            $_SESSION["id"]     = $user["id_usuario"];
            $_SESSION["nombre"] = $user["nombre"];
            $_SESSION["rol"]    = $user["rol"];
            header("Location: " . ($user["rol"] == "admin" ? "admin/panel.php" : "feed.php"));
            exit;
        } else { $mensaje = "Contraseña incorrecta"; }
    } else { $mensaje = "Usuario no encontrado"; }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Iniciar sesión · Huellitas</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="auth-wrapper">

  <!-- Panel izquierdo decorativo -->
  <div class="auth-panel-left">
    <div class="auth-panel-left-inner">
      <div class="auth-big-title">Bienvenido<br>de <em>nuevo</em></div>
      <p>Tu compañero peludo te está esperando. Inicia sesión para continuar tu proceso de adopción.</p>
      <div class="auth-dots">
        <span></span><span></span><span></span>
      </div>
    </div>
  </div>

  <!-- Panel derecho con formulario -->
  <div class="auth-panel-right">
    <div class="auth-form-inner">
      <div class="brand">Huellitas <span>en Casa</span></div>
      <p class="subtitle">Ingresa tus credenciales para continuar</p>

      <?php if($mensaje): ?>
        <div class="msg msg-error"><?= htmlspecialchars($mensaje) ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="form-group">
          <label>Correo electrónico</label>
          <input type="email" name="correo" placeholder="tu@correo.com" required>
        </div>
        <div class="form-group">
          <label>Contraseña</label>
          <input type="password" name="pass" placeholder="••••••••" required>
        </div>
        <button class="btn btn-lg" type="submit" style="width:100%;">Iniciar sesión</button>
      </form>

      <p style="text-align:center; margin-top:22px; font-size:0.85rem; color:var(--text-muted);">
        ¿No tienes cuenta?
        <a href="registro.php" style="color:var(--accent); font-weight:600;">Regístrate aquí</a>
      </p>
    </div>
  </div>

</div>
</body>
</html>