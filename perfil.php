<?php
require 'includes/auth.php';
require 'includes/db.php';

$id = $_SESSION["id"];

// Datos del usuario
$stmt = $conn->prepare("SELECT nombre, correo FROM usuarios WHERE id_usuario=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Solicitudes APROBADAS
$sql_ap = "
SELECT a.id_animal, a.nombre, a.tipo, a.foto, s.fecha_recogida, s.id_solicitud
FROM solicitudes_adopcion s
JOIN animales a ON a.id_animal = s.id_animal
WHERE s.id_usuario = ? AND s.estado = 'aprobada'
ORDER BY s.fecha_recogida ASC
";
$stmt_ap = $conn->prepare($sql_ap);
$stmt_ap->bind_param("i", $id);
$stmt_ap->execute();
$aprobadas = $stmt_ap->get_result();

// Solicitudes PENDIENTES
$sql_pend = "
SELECT a.id_animal, a.nombre, a.tipo, a.foto, s.fecha_solicitud, s.id_solicitud
FROM solicitudes_adopcion s
JOIN animales a ON a.id_animal = s.id_animal
WHERE s.id_usuario = ? AND s.estado = 'pendiente'
ORDER BY s.fecha_solicitud DESC
";
$stmt_pend = $conn->prepare($sql_pend);
$stmt_pend->bind_param("i", $id);
$stmt_pend->execute();
$pendientes = $stmt_pend->get_result();

// Historial (rechazadas)
$sql_hist = "
SELECT a.id_animal, a.nombre, a.tipo, a.foto, s.fecha_solicitud, s.id_solicitud
FROM solicitudes_adopcion s
JOIN animales a ON a.id_animal = s.id_animal
WHERE s.id_usuario = ? AND s.estado = 'rechazada'
ORDER BY s.fecha_solicitud DESC
";
$stmt_hist = $conn->prepare($sql_hist);
$stmt_hist->bind_param("i", $id);
$stmt_hist->execute();
$rechazadas = $stmt_hist->get_result();

// Favoritos
$sql_fav = "
SELECT a.id_animal, a.nombre, a.tipo, a.foto, a.estado
FROM favoritos f
JOIN animales a ON a.id_animal = f.id_animal
WHERE f.id_usuario = ?
ORDER BY f.id_favorito DESC
";
$stmt_fav = $conn->prepare($sql_fav);
$stmt_fav->bind_param("i", $id);
$stmt_fav->execute();
$favoritos = $stmt_fav->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Mi perfil 🐾</title>
<link rel="stylesheet" href="css/style.css">
<style>
.tabs { display:flex; gap:10px; flex-wrap:wrap; margin-bottom:20px; }
.tab-btn { padding:8px 18px; border:none; border-radius:20px; cursor:pointer; background:#eee; font-size:0.95em; }
.tab-btn.active { background:#ffb347; color:#fff; font-weight:bold; }
.tab-content { display:none; }
.tab-content.active { display:block; }
.animal-grid { display:grid; grid-template-columns: repeat(auto-fill,minmax(190px,1fr)); gap:16px; }
.badge-aprobada { background:#e6ffe6; border-radius:8px; padding:6px; text-align:center; font-size:0.9em; }
.badge-pendiente { background:#fffbe6; border-radius:8px; padding:6px; text-align:center; font-size:0.9em; }
.badge-rechazada { background:#fff0f0; border-radius:8px; padding:6px; text-align:center; font-size:0.9em; }
</style>
</head>
<body>

<div class="container">
<div class="card" style="max-width:900px; margin:40px auto;">

<!-- CABECERA PERFIL -->
<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
    <div>
        <h2>👤 <?= htmlspecialchars($user["nombre"]) ?></h2>
        <p style="color:#888; margin:0;"><?= htmlspecialchars($user["correo"]) ?></p>
    </div>
    <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a href="editar_perfil.php"><button class="btn">✏️ Editar perfil</button></a>
        <a href="feed.php"><button class="btn">🐾 Ver animales</button></a>
    </div>
</div>

<hr>

<!-- TABS -->
<div class="tabs">
    <button class="tab-btn active" onclick="showTab('aprobadas', this)">✅ Aprobadas</button>
    <button class="tab-btn" onclick="showTab('pendientes', this)">🕐 Pendientes</button>
    <button class="tab-btn" onclick="showTab('favoritos', this)">❤️ Favoritos</button>
    <button class="tab-btn" onclick="showTab('historial', this)">📋 Historial</button>
    <button class="tab-btn" onclick="showTab('cuenta', this)" style="margin-left:auto; background:#fff0f0;">⚙️ Mi cuenta</button>
</div>

<!-- TAB: APROBADAS -->
<div id="tab-aprobadas" class="tab-content active">
    <h3>✅ Solicitudes aprobadas</h3>
    <?php if ($aprobadas->num_rows === 0): ?>
        <p>No tienes solicitudes aprobadas aún 🐾</p>
    <?php else: ?>
    <div class="animal-grid">
    <?php while($a = $aprobadas->fetch_assoc()): ?>
        <div class="card" style="border:2px solid #b6f0b6;">
            <img src="<?= htmlspecialchars($a['foto']) ?>"
                 style="width:100%; height:130px; object-fit:cover; border-radius:10px;">
            <h4><?= htmlspecialchars($a["nombre"]) ?></h4>
            <p><?= htmlspecialchars($a["tipo"]) ?></p>
            <div class="badge-aprobada">
                📅 <strong>Fecha de retiro:</strong><br>
                <?= htmlspecialchars($a["fecha_recogida"]) ?>
            </div>
            <br>
            <a href="animal.php?id=<?= $a['id_animal'] ?>">
                <button class="btn">Ver</button>
            </a>
        </div>
    <?php endwhile; ?>
    </div>
    <?php endif; ?>
</div>

<!-- TAB: PENDIENTES -->
<div id="tab-pendientes" class="tab-content">
    <h3>🕐 Solicitudes pendientes</h3>
    <?php if ($pendientes->num_rows === 0): ?>
        <p>No tienes solicitudes pendientes 🐾</p>
    <?php else: ?>
    <div class="animal-grid">
    <?php while($p = $pendientes->fetch_assoc()): ?>
        <div class="card" style="border:2px solid #fff2cc;">
            <img src="<?= htmlspecialchars($p['foto']) ?>"
                 style="width:100%; height:130px; object-fit:cover; border-radius:10px;">
            <h4><?= htmlspecialchars($p["nombre"]) ?></h4>
            <p><?= htmlspecialchars($p["tipo"]) ?></p>
            <div class="badge-pendiente">
                🟡 En revisión<br>
                <small>Enviada: <?= htmlspecialchars($p["fecha_solicitud"]) ?></small>
            </div>
            <br>
            <a href="animal.php?id=<?= $p['id_animal'] ?>">
                <button class="btn">Ver</button>
            </a>
            <a href="cancelar_solicitud.php?id_animal=<?= $p['id_animal'] ?>"
               onclick="return confirm('¿Cancelar esta solicitud?')">
                <button class="btn" style="background:#ffb3b3; margin-top:6px;">❌ Cancelar</button>
            </a>
        </div>
    <?php endwhile; ?>
    </div>
    <?php endif; ?>
</div>

<!-- TAB: FAVORITOS -->
<div id="tab-favoritos" class="tab-content">
    <h3>❤️ Mis favoritos</h3>
    <?php if ($favoritos->num_rows === 0): ?>
        <p>No tienes animales guardados en favoritos aún 🐾<br>
        <small>Desde el feed puedes guardar los que más te gusten.</small></p>
    <?php else: ?>
    <div class="animal-grid">
    <?php while($f = $favoritos->fetch_assoc()): ?>
        <div class="card">
            <img src="<?= htmlspecialchars($f['foto']) ?>"
                 style="width:100%; height:130px; object-fit:cover; border-radius:10px;">
            <h4><?= htmlspecialchars($f["nombre"]) ?></h4>
            <p><?= htmlspecialchars($f["tipo"]) ?></p>
            <?php if($f["estado"] === "disponible"): ?>
                <span class="badge">💚 Disponible</span>
            <?php else: ?>
                <span class="badge" style="background:#ffd6d6;">❤️ Adoptado</span>
            <?php endif; ?>
            <br><br>
            <a href="animal.php?id=<?= $f['id_animal'] ?>">
                <button class="btn">Ver</button>
            </a>
            <a href="toggle_favorito.php?id_animal=<?= $f['id_animal'] ?>&origen=perfil"
               onclick="return confirm('¿Quitar de favoritos?')">
                <button class="btn" style="background:#ffb3b3; margin-top:6px;">🗑️ Quitar</button>
            </a>
        </div>
    <?php endwhile; ?>
    </div>
    <?php endif; ?>
</div>

<!-- TAB: HISTORIAL -->
<div id="tab-historial" class="tab-content">
    <h3>📋 Historial de solicitudes</h3>
    <?php if ($rechazadas->num_rows === 0): ?>
        <p>No tienes solicitudes rechazadas 🐾</p>
    <?php else: ?>
    <div class="animal-grid">
    <?php while($r = $rechazadas->fetch_assoc()): ?>
        <div class="card" style="border:2px solid #ffd6d6;">
            <img src="<?= htmlspecialchars($r['foto']) ?>"
                 style="width:100%; height:130px; object-fit:cover; border-radius:10px;">
            <h4><?= htmlspecialchars($r["nombre"]) ?></h4>
            <p><?= htmlspecialchars($r["tipo"]) ?></p>
            <div class="badge-rechazada">
                🔴 Rechazada<br>
                <small><?= htmlspecialchars($r["fecha_solicitud"]) ?></small>
            </div>
            <br>
            <a href="animal.php?id=<?= $r['id_animal'] ?>">
                <button class="btn">Ver animal</button>
            </a>
        </div>
    <?php endwhile; ?>
    </div>
    <?php endif; ?>
</div>

<!-- TAB: MI CUENTA -->
<div id="tab-cuenta" class="tab-content">
    <h3>⚙️ Mi cuenta</h3>

    <div class="card" style="max-width:400px; background:#fff8f8; border:2px solid #ffd6d6;">
        <h4 style="color:#c0392b;">⚠️ Zona de peligro</h4>
        <p>Si eliminas tu cuenta:</p>
        <ul style="margin-left:20px; line-height:1.8;">
            <li>Todas tus solicitudes serán canceladas</li>
            <li>Si tienes una adopción aprobada con fecha de retiro, el admin será notificado</li>
            <li>Esta acción <strong>no se puede deshacer</strong></li>
        </ul>
        <br>
        <a href="eliminar_cuenta.php"
           onclick="return confirm('¿Estás seguro que deseas eliminar tu cuenta? Esta acción no se puede deshacer.')">
            <button class="btn" style="background:#e74c3c; color:white;">🗑️ Eliminar mi cuenta</button>
        </a>
    </div>
</div>

</div>
</div>

<script>
function showTab(name, btn) {
    document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById('tab-' + name).classList.add('active');
    btn.classList.add('active');
}
</script>

</body>
</html>