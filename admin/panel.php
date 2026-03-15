<?php
session_start();
if (!isset($_SESSION['id']) || $_SESSION['rol'] !== 'admin') { header("Location: ../login.php"); exit; }
require 'admin_auth.php';
require '../includes/db.php';

// Alertas
$alertas_res = $conn->query("SELECT * FROM alertas_admin WHERE leida=0 ORDER BY fecha DESC");
$num_alertas = $alertas_res->num_rows;

// Stats
$total_animales   = $conn->query("SELECT COUNT(*) as n FROM animales")->fetch_assoc()['n'];
$disponibles      = $conn->query("SELECT COUNT(*) as n FROM animales WHERE estado='disponible'")->fetch_assoc()['n'];
$adoptados        = $conn->query("SELECT COUNT(*) as n FROM animales WHERE estado='adoptado'")->fetch_assoc()['n'];
$solicitudes_pend = $conn->query("SELECT COUNT(*) as n FROM solicitudes_adopcion WHERE estado='pendiente'")->fetch_assoc()['n'];

// Animales con fecha retiro
$sql = "SELECT a.*, s.fecha_recogida, u.nombre AS nombre_adoptante
        FROM animales a
        LEFT JOIN solicitudes_adopcion s ON s.id_animal=a.id_animal AND s.estado='aprobada'
        LEFT JOIN usuarios u ON u.id_usuario=s.id_usuario
        ORDER BY a.id_animal DESC";
$res = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel Admin · Huellitas</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="admin-layout">

  <!-- Sidebar -->
  <aside class="sidebar">
    <div class="sidebar-brand">
      <div class="logo-text">Huellitas <span>en Casa</span></div>
      <div class="role-badge">Administrador</div>
    </div>
    <nav class="sidebar-nav">
      <a href="panel.php" class="active">
        <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
        Panel
      </a>
      <a href="solicitudes.php">
        <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
        Solicitudes
        <?php if($solicitudes_pend > 0): ?>
          <span class="badge-num" style="margin-left:auto;"><?= $solicitudes_pend ?></span>
        <?php endif; ?>
      </a>
      <a href="agregar_animal.php">
        <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Agregar animal
      </a>
      <a href="../logout.php" style="margin-top:auto; color:var(--coral);">
        <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
        Cerrar sesión
      </a>
    </nav>
  </aside>

  <!-- Contenido principal -->
  <main class="admin-main">

    <!-- Topbar -->
    <div class="admin-topbar">
      <div>
        <h1>Panel de control</h1>
        <p>Hola, <?= htmlspecialchars($_SESSION["nombre"]) ?>. Aquí tienes el resumen del refugio.</p>
      </div>
      <?php if($num_alertas > 0): ?>
      <a href="#alertas">
        <button class="btn" style="background:var(--yellow); color:#000; box-shadow:0 6px 20px rgba(251,191,36,0.3);">
          Alertas <span class="badge-num"><?= $num_alertas ?></span>
        </button>
      </a>
      <?php endif; ?>
    </div>

    <!-- Stats -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-value stat-accent"><?= $total_animales ?></div>
        <div class="stat-label">Total animales</div>
      </div>
      <div class="stat-card">
        <div class="stat-value stat-green"><?= $disponibles ?></div>
        <div class="stat-label">Disponibles</div>
      </div>
      <div class="stat-card">
        <div class="stat-value stat-coral"><?= $adoptados ?></div>
        <div class="stat-label">Adoptados</div>
      </div>
      <div class="stat-card">
        <div class="stat-value stat-yellow"><?= $solicitudes_pend ?></div>
        <div class="stat-label">Solicitudes pendientes</div>
      </div>
    </div>

    <!-- Alertas -->
    <?php if($num_alertas > 0): ?>
    <div id="alertas" style="margin-bottom:32px;">
      <h2 style="margin-bottom:16px; font-size:1.2rem;">Alertas</h2>
      <?php $alertas_res->data_seek(0); while($al=$alertas_res->fetch_assoc()): ?>
      <div class="alerta-card">
        <p><?= htmlspecialchars($al['mensaje']) ?></p>
        <small style="display:block; margin-top:4px;"><?= htmlspecialchars($al['fecha']) ?></small>
        <a href="marcar_alerta_leida.php?id=<?= $al['id_alerta'] ?>" style="margin-top:10px; display:inline-block;">
          <button class="btn btn-sm btn-ghost">Marcar como leída</button>
        </a>
      </div>
      <?php endwhile; ?>
    </div>
    <?php endif; ?>

    <!-- Grid animales -->
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; flex-wrap:wrap; gap:10px;">
      <h2 style="font-size:1.2rem;">Animales registrados</h2>
      <a href="agregar_animal.php"><button class="btn btn-sm">+ Agregar animal</button></a>
    </div>

    <div class="animal-grid">
    <?php while($a=$res->fetch_assoc()): ?>
    <div class="card animal-card">

      <div style="position:relative;">
        <img class="animal-card-img" src="../<?= htmlspecialchars($a['foto']) ?>" alt="<?= htmlspecialchars($a['nombre']) ?>">
        <div style="position:absolute; top:10px; left:10px;">
          <?php if($a["estado"]==="disponible"): ?>
            <span class="badge badge-disponible">Disponible</span>
          <?php elseif($a["estado"]==="adoptado"): ?>
            <span class="badge badge-adoptado">Adoptado</span>
          <?php else: ?>
            <span class="badge badge-espera">En espera</span>
          <?php endif; ?>
        </div>
      </div>

      <div class="animal-card-body">
        <h3><?= htmlspecialchars($a["nombre"]) ?></h3>
        <p><?= htmlspecialchars($a["tipo"]) ?> · <?= htmlspecialchars($a["edad"]) ?> años</p>
        <?php if($a["estado"]==="adoptado" && $a["fecha_recogida"]): ?>
          <div class="retiro-box" style="margin-top:8px; font-size:0.8rem;">
            Retiro: <?= htmlspecialchars($a["fecha_recogida"]) ?> · <?= htmlspecialchars($a["nombre_adoptante"]) ?>
          </div>
        <?php endif; ?>
      </div>

      <div class="animal-card-footer" style="gap:6px;">
        <a href="../animal.php?id=<?= $a['id_animal'] ?>">
          <button class="btn btn-ghost btn-sm">Ver</button>
        </a>
        <a href="editar_animal.php?id=<?= $a['id_animal'] ?>">
          <button class="btn btn-outline btn-sm">Editar</button>
        </a>
        <a href="eliminar_animal.php?id=<?= $a['id_animal'] ?>"
           onclick="return confirm('¿Eliminar este animal?')" style="margin-left:auto;">
          <button class="btn btn-sm" style="background:var(--coral-soft); color:var(--coral); box-shadow:none; padding:6px 10px;">✕</button>
        </a>
      </div>

    </div>
    <?php endwhile; ?>
    </div>

  </main>
</div>
</body>
</html>