<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['id'])) { header("Location: login.php"); exit; }
$rol = $_SESSION['rol'] ?? 'usuario';
require 'includes/db.php';

$filtro   = $_GET['tipo'] ?? 'todos';
$tipos_res = $conn->query("SELECT DISTINCT tipo FROM animales ORDER BY tipo");

if ($filtro !== 'todos') {
    $stmt_feed = $conn->prepare("
        SELECT a.*, (SELECT estado FROM solicitudes_adopcion s WHERE s.id_animal=a.id_animal AND s.estado='pendiente' LIMIT 1) AS estado_solicitud
        FROM animales a WHERE a.tipo=?");
    $stmt_feed->bind_param("s", $filtro); $stmt_feed->execute();
    $res = $stmt_feed->get_result();
} else {
    $res = $conn->query("
        SELECT a.*, (SELECT estado FROM solicitudes_adopcion s WHERE s.id_animal=a.id_animal AND s.estado='pendiente' LIMIT 1) AS estado_solicitud
        FROM animales a");
}

$favoritos_ids = [];
if ($rol === 'usuario') {
    $sf = $conn->prepare("SELECT id_animal FROM favoritos WHERE id_usuario=?");
    $sf->bind_param("i", $_SESSION['id']); $sf->execute();
    $fr = $sf->get_result();
    while ($fv = $fr->fetch_assoc()) $favoritos_ids[] = $fv['id_animal'];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Adopciones · Huellitas</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">

  <!-- Topbar -->
  <div class="topbar">
    <div class="topbar-brand">Huellitas <span>en Casa</span></div>
    <div class="topbar-actions-right">
      <a href="perfil.php"><button class="btn btn-ghost btn-sm">Mi perfil</button></a>
      <a href="logout.php"><button class="btn btn-outline btn-sm">Salir</button></a>
    </div>
  </div>

  <!-- Header -->
  <div style="margin-bottom:28px;">
    <h1>Animales en adopción</h1>
    <p style="margin-top:6px;">Encuentra a tu nuevo compañero y dale un hogar.</p>
  </div>

  <!-- Filtros -->
  <div class="filtros">
    <a href="feed.php?tipo=todos" class="filtro-btn <?= $filtro==='todos'?'active':'' ?>">Todos</a>
    <?php $tipos_res->data_seek(0); while($t=$tipos_res->fetch_assoc()): ?>
      <a href="feed.php?tipo=<?= urlencode($t['tipo']) ?>"
         class="filtro-btn <?= $filtro===$t['tipo']?'active':'' ?>">
        <?= htmlspecialchars($t['tipo']) ?>
      </a>
    <?php endwhile; ?>
  </div>

  <!-- Grid -->
  <div class="animal-grid">
  <?php while($a = $res->fetch_assoc()):
    $estado_mostrar = $a['estado'];
    if ($a['estado_solicitud'] === 'pendiente') $estado_mostrar = "en espera";

    $usuario_puede_solicitar = false;
    $este_usuario_solicito   = false;
    $es_favorito = in_array($a['id_animal'], $favoritos_ids);

    if ($rol === "usuario" && $a['estado'] === 'disponible') {
        $ss = $conn->prepare("SELECT * FROM solicitudes_adopcion WHERE id_animal=? AND id_usuario=? AND estado='pendiente'");
        $ss->bind_param("ii", $a['id_animal'], $_SESSION['id']); $ss->execute();
        if ($ss->get_result()->num_rows > 0) $este_usuario_solicito = true;
        else $usuario_puede_solicitar = true;
    }
  ?>

  <div class="card animal-card">

    <!-- Imagen con overlays -->
    <div style="position:relative;">
      <img class="animal-card-img" src="<?= htmlspecialchars($a['foto']) ?>" alt="<?= htmlspecialchars($a['nombre']) ?>">

      <!-- Badge estado -->
      <div style="position:absolute; top:12px; left:12px;">
        <?php if($estado_mostrar==="disponible"): ?>
          <span class="badge badge-disponible">Disponible</span>
        <?php elseif($estado_mostrar==="en espera"): ?>
          <span class="badge badge-espera">En espera</span>
        <?php else: ?>
          <span class="badge badge-adoptado">Adoptado</span>
        <?php endif; ?>
      </div>

      <!-- Favorito -->
      <?php if($rol==='usuario'): ?>
      <div style="position:absolute; top:10px; right:10px;">
        <a href="toggle_favorito.php?id_animal=<?= $a['id_animal'] ?>&origen=feed"
           style="background:rgba(15,17,23,0.7); border-radius:50%; width:34px; height:34px; display:flex; align-items:center; justify-content:center; backdrop-filter:blur(4px);">
          <button class="fav-btn" style="font-size:1rem;"><?= $es_favorito?'❤️':'🤍' ?></button>
        </a>
      </div>
      <?php endif; ?>
    </div>

    <!-- Info -->
    <div class="animal-card-body">
      <h3><?= htmlspecialchars($a['nombre']) ?></h3>
      <p><?= htmlspecialchars($a['tipo']) ?> · <?= htmlspecialchars($a['edad']) ?> años</p>
      <p style="margin-top:6px; font-size:0.82rem; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">
        <?= htmlspecialchars($a['descripcion']) ?>
      </p>
    </div>

    <!-- Acciones -->
    <div class="animal-card-footer">
      <a href="animal.php?id=<?= $a['id_animal'] ?>">
        <button class="btn btn-ghost btn-sm">Ver detalle</button>
      </a>

      <?php if($este_usuario_solicito): ?>
        <a href="cancelar_solicitud.php?id_animal=<?= $a['id_animal'] ?>"
           onclick="return confirm('¿Cancelar solicitud?')" style="margin-left:auto;">
          <button class="btn btn-sm" style="background:var(--coral-soft); color:var(--coral); box-shadow:none;">Cancelar</button>
        </a>
      <?php elseif($usuario_puede_solicitar): ?>
        <a href="solicitar_adopcion.php?id=<?= $a['id_animal'] ?>" style="margin-left:auto;">
          <button class="btn btn-sm">Adoptar</button>
        </a>
      <?php endif; ?>
    </div>

  </div>
  <?php endwhile; ?>
  </div>

</div>
</body>
</html>