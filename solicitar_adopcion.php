<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['id']) || $_SESSION['rol'] !== 'usuario') { header("Location: login.php"); exit; }

require 'includes/db.php';
if (!isset($_GET['id'])) { header("Location: feed.php"); exit; }

$id_animal = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM animales WHERE id_animal = ?");
$stmt->bind_param("i", $id_animal); $stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows === 0) { echo "Animal no encontrado"; exit; }
$animal = $res->fetch_assoc();

$mensaje = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $edad      = $_POST["edad"];
    $ocupacion = $_POST["ocupacion"];
    $ciudad    = $_POST["ciudad"];
    $telefono  = $_POST["telefono"];

    $stmt = $conn->prepare("INSERT INTO solicitudes_adopcion (id_usuario, id_animal, edad_usuario, ocupacion, ciudad, telefono) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iiisss", $_SESSION["id"], $id_animal, $edad, $ocupacion, $ciudad, $telefono);

    if ($stmt->execute()) $mensaje = ["tipo" => "ok", "texto" => "Solicitud enviada. El refugio la revisará pronto"];
    else $mensaje = ["tipo" => "error", "texto" => "Error al enviar la solicitud"];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Solicitar adopción · Huellitas</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
  <div style="padding-top:20px; margin-bottom:24px;">
    <a href="javascript:history.back()" class="btn btn-ghost btn-sm">← Volver</a>
  </div>

  <div class="card" style="max-width:600px; margin:0 auto;">

    <!-- Animal info compacta -->
    <div style="display:flex; gap:16px; align-items:center; margin-bottom:24px; padding-bottom:20px; border-bottom:1px solid var(--sand);">
      <img src="<?= htmlspecialchars($animal['foto']) ?>"
           style="width:80px; height:80px; object-fit:cover; border-radius:var(--radius-md); flex-shrink:0;">
      <div>
        <h3 style="margin-bottom:2px;"><?= htmlspecialchars($animal['nombre']) ?></h3>
        <p style="font-size:0.85rem; color:var(--text-muted);">
          <?= htmlspecialchars($animal['tipo']) ?> · <?= htmlspecialchars($animal['edad']) ?> años
        </p>
      </div>
    </div>

    <h2 style="margin-bottom:6px;">Solicitud de adopción</h2>
    <p style="margin-bottom:24px; color:var(--text-muted); font-size:0.9rem;">
      Cuéntanos un poco sobre ti para que podamos revisar tu solicitud.
    </p>

    <?php if($mensaje): ?>
      <div class="msg msg-<?= $mensaje['tipo'] ?>"><?= htmlspecialchars($mensaje['texto']) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
        <div class="form-group">
          <label>Tu edad</label>
          <input type="number" name="edad" min="18" max="100" required>
        </div>
        <div class="form-group">
          <label>Teléfono</label>
          <input type="text" name="telefono" required>
        </div>
      </div>
      <div class="form-group">
        <label>¿A qué te dedicas?</label>
        <input type="text" name="ocupacion" required>
      </div>
      <div class="form-group">
        <label>Ciudad</label>
        <input type="text" name="ciudad" required>
      </div>
      <button class="btn" type="submit" style="width:100%; justify-content:center; padding:13px;">
        Enviar solicitud
      </button>
    </form>

  </div>
</div>
</body>
</html>