<?php
session_start();
if (!isset($_SESSION['id'])) { header("Location: login.php"); exit; }

$rol = $_SESSION['rol'] ?? 'usuario';
require 'includes/db.php';
$id = $_GET['id'] ?? 0;

$stmt = $conn->prepare("SELECT * FROM animales WHERE id_animal = ?");
$stmt->bind_param("i", $id); $stmt->execute();
$animal = $stmt->get_result()->fetch_assoc();

$stmt2 = $conn->prepare("SELECT estado FROM solicitudes_adopcion WHERE id_animal=? AND estado='pendiente' LIMIT 1");
$stmt2->bind_param("i", $id); $stmt2->execute();
$solicitud = $stmt2->get_result()->fetch_assoc();

$estado_mostrar = $animal['estado'];
if (isset($solicitud['estado']) && $solicitud['estado'] === 'pendiente') $estado_mostrar = "en espera";

$este_usuario_solicito = false;
$usuario_puede_solicitar = false;

if ($rol === "usuario" && $animal['estado'] === 'disponible') {
    $stmt_s = $conn->prepare("SELECT * FROM solicitudes_adopcion WHERE id_animal=? AND id_usuario=? AND estado='pendiente'");
    $stmt_s->bind_param("ii", $id, $_SESSION['id']); $stmt_s->execute();
    if ($stmt_s->get_result()->num_rows > 0) $este_usuario_solicito = true;
    else $usuario_puede_solicitar = true;
}

// Verificar favorito
$es_favorito = false;
if ($rol === 'usuario') {
    $stmt_fv = $conn->prepare("SELECT id_favorito FROM favoritos WHERE id_usuario=? AND id_animal=?");
    $stmt_fv->bind_param("ii", $_SESSION['id'], $id); $stmt_fv->execute();
    $es_favorito = $stmt_fv->get_result()->num_rows > 0;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($animal['nombre']) ?> · Huellitas</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

  <div style="padding-top:20px; margin-bottom:24px;">
    <a href="javascript:history.back()" class="btn btn-ghost btn-sm">← Volver</a>
  </div>

  <div class="animal-detail card" style="max-width:680px; margin:0 auto;">

    <!-- Imagen -->
    <div style="position:relative;">
      <img src="<?= htmlspecialchars($animal['foto']) ?>"
           style="width:100%; height:340px; object-fit:cover; border-radius:var(--radius-md); margin-bottom:0;">

      <!-- Favorito flotante -->
      <?php if($rol === 'usuario'): ?>
      <a href="toggle_favorito.php?id_animal=<?= $animal['id_animal'] ?>&origen=animal"
         style="position:absolute; top:14px; right:14px; background:white; border-radius:50%; width:40px; height:40px; display:flex; align-items:center; justify-content:center; box-shadow:var(--shadow-md); text-decoration:none; transition:transform 0.2s;"
         onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
        <?= $es_favorito ? '❤️' : '🤍' ?>
      </a>
      <?php endif; ?>

      <!-- Badge estado flotante -->
      <div style="position:absolute; bottom:14px; left:14px;">
        <?php if($estado_mostrar === "disponible"): ?>
          <span class="badge badge-disponible">Disponible</span>
        <?php elseif($estado_mostrar === "en espera"): ?>
          <span class="badge badge-espera">En espera</span>
        <?php else: ?>
          <span class="badge badge-adoptado">Adoptado</span>
        <?php endif; ?>
      </div>
    </div>

    <div style="padding:24px 4px 4px;">

      <h1 style="margin-bottom:4px;"><?= htmlspecialchars($animal['nombre']) ?></h1>

      <div style="display:flex; gap:16px; margin:12px 0 18px; flex-wrap:wrap;">
        <span style="font-size:0.88rem; color:var(--text-muted);">
          <strong style="color:var(--text-secondary);">Tipo</strong> &nbsp;<?= htmlspecialchars($animal['tipo']) ?>
        </span>
        <span style="font-size:0.88rem; color:var(--text-muted);">
          <strong style="color:var(--text-secondary);">Edad</strong> &nbsp;<?= htmlspecialchars($animal['edad']) ?> año
        </span>
      </div>

      <p style="line-height:1.7; margin-bottom:24px;"><?= htmlspecialchars($animal['descripcion']) ?></p>

      <!-- Acciones usuario -->
      <?php if ($rol === "usuario"): ?>
        <?php if ($este_usuario_solicito): ?>
          <div class="msg msg-info" style="margin-bottom:16px;">Ya enviaste una solicitud para este animal</div>
          <a href="cancelar_solicitud.php?id_animal=<?= $animal['id_animal'] ?>"
             onclick="return confirm('¿Cancelar tu solicitud?')">
            <button class="btn btn-ghost btn-sm">Cancelar solicitud</button>
          </a>
        <?php elseif ($usuario_puede_solicitar): ?>
          <a href="solicitar_adopcion.php?id=<?= $animal['id_animal'] ?>">
            <button class="btn" style="padding:12px 32px;">Solicitar adopción</button>
          </a>
        <?php elseif ($animal['estado'] === 'adoptado'): ?>
          <div class="msg msg-info">Este animal ya ha encontrado su hogar</div>
        <?php else: ?>
          <div class="msg msg-info">Este animal ya tiene una solicitud en curso</div>
        <?php endif; ?>
      <?php endif; ?>

    </div>
  </div>

</div>
</body>
</html>