<?php
require 'includes/auth.php';
require 'includes/db.php';

$id = $_SESSION["id"];
$mensaje = [];

$stmt = $conn->prepare("SELECT nombre, correo FROM usuarios WHERE id_usuario=?");
$stmt->bind_param("i", $id); $stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre     = trim($_POST["nombre"]);
    $pass_actual = $_POST["pass_actual"];
    $pass_nueva  = $_POST["pass_nueva"];
    $pass_nueva2 = $_POST["pass_nueva2"];

    $stmt_check = $conn->prepare("SELECT contraseña FROM usuarios WHERE id_usuario=?");
    $stmt_check->bind_param("i", $id); $stmt_check->execute();
    $datos = $stmt_check->get_result()->fetch_assoc();

    if (!password_verify($pass_actual, $datos["contraseña"])) {
        $mensaje = ["tipo"=>"error","texto"=>"La contraseña actual es incorrecta"];
    } elseif ($nombre === "") {
        $mensaje = ["tipo"=>"error","texto"=>"El nombre no puede estar vacío"];
    } elseif ($pass_nueva !== "" && $pass_nueva !== $pass_nueva2) {
        $mensaje = ["tipo"=>"error","texto"=>"Las contraseñas nuevas no coinciden"];
    } else {
        if ($pass_nueva !== "") {
            $hash = password_hash($pass_nueva, PASSWORD_DEFAULT);
            $stmt_up = $conn->prepare("UPDATE usuarios SET nombre=?, contraseña=? WHERE id_usuario=?");
            $stmt_up->bind_param("ssi", $nombre, $hash, $id);
        } else {
            $stmt_up = $conn->prepare("UPDATE usuarios SET nombre=? WHERE id_usuario=?");
            $stmt_up->bind_param("si", $nombre, $id);
        }
        if ($stmt_up->execute()) {
            $_SESSION["nombre"] = $nombre;
            $mensaje = ["tipo"=>"ok","texto"=>"Perfil actualizado correctamente"];
            $user["nombre"] = $nombre;
        } else {
            $mensaje = ["tipo"=>"error","texto"=>"Error al actualizar"];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editar perfil · Huellitas</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
  <div style="padding-top:20px; margin-bottom:24px;">
    <a href="perfil.php" class="btn btn-ghost btn-sm">← Volver al perfil</a>
  </div>

  <div class="card" style="max-width:480px; margin:0 auto;">

    <h2 style="margin-bottom:6px;">Editar perfil</h2>
    <p style="margin-bottom:28px; color:var(--text-muted); font-size:0.9rem;">Actualiza tu nombre o contraseña</p>

    <?php if($mensaje): ?>
      <div class="msg msg-<?= $mensaje['tipo'] ?>"><?= htmlspecialchars($mensaje['texto']) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-group">
        <label>Nombre</label>
        <input type="text" name="nombre" value="<?= htmlspecialchars($user["nombre"]) ?>" required>
      </div>
      <div class="form-group">
        <label>Correo <span style="font-weight:400; text-transform:none; color:var(--text-muted);">(no editable)</span></label>
        <input type="email" value="<?= htmlspecialchars($user["correo"]) ?>" disabled>
      </div>

      <hr>
      <p style="font-size:0.82rem; color:var(--text-muted); margin-bottom:16px;">
        Deja los campos de contraseña en blanco si no deseas cambiarla.
      </p>

      <div class="form-group">
        <label>Contraseña actual</label>
        <input type="password" name="pass_actual" placeholder="Requerida para guardar cambios" required>
      </div>
      <div class="form-group">
        <label>Nueva contraseña</label>
        <input type="password" name="pass_nueva" placeholder="Dejar en blanco para no cambiar">
      </div>
      <div class="form-group">
        <label>Confirmar nueva contraseña</label>
        <input type="password" name="pass_nueva2">
      </div>

      <button class="btn" type="submit" style="width:100%; justify-content:center; padding:13px;">
        Guardar cambios
      </button>
    </form>
  </div>
</div>
</body>
</html>