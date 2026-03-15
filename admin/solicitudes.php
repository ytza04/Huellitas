<?php
require 'admin_auth.php';
require '../includes/db.php';

$sql = "
SELECT 
    s.*,
    u.nombre AS nombre_usuario,
    u.correo,
    a.nombre AS nombre_animal,
    a.foto
FROM solicitudes_adopcion s
JOIN usuarios u ON s.id_usuario = u.id_usuario
JOIN animales a ON s.id_animal = a.id_animal
ORDER BY s.fecha_solicitud DESC
";

$res = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Solicitudes de adopción 🐾</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">

<h1>📩 Solicitudes de adopción</h1>
<br>

<a href="panel.php">
    <button class="btn">← Volver al panel</button>
</a>

<br><br>

<div style="display:grid; gap:20px;">

<?php while($s = $res->fetch_assoc()): ?>

<div class="card">

<!-- ANIMAL + SOLICITANTE -->
<div style="display:flex; gap:15px; align-items:center;">

    <img src="../<?= htmlspecialchars($s['foto']) ?>" 
         style="width:120px; height:120px; object-fit:cover; border-radius:12px;">

    <div>
        <h3>🐶 <?= htmlspecialchars($s['nombre_animal']) ?></h3>
        <p><strong>Solicitante:</strong> <?= htmlspecialchars($s['nombre_usuario']) ?></p>
        <p><strong>Correo:</strong> <?= htmlspecialchars($s['correo']) ?></p>
    </div>

</div>

<hr>

<!-- DATOS DEL SOLICITANTE -->
<p><strong>Edad:</strong> <?= htmlspecialchars($s['edad_usuario']) ?></p>
<p><strong>Ocupación:</strong> <?= htmlspecialchars($s['ocupacion']) ?></p>
<p><strong>Ciudad:</strong> <?= htmlspecialchars($s['ciudad']) ?></p>
<p><strong>Teléfono:</strong> <?= htmlspecialchars($s['telefono']) ?></p>
<p><strong>Fecha solicitud:</strong> <?= htmlspecialchars($s['fecha_solicitud']) ?></p>

<!-- ESTADO -->
<p><strong>Estado:</strong> 
<?php if($s['estado'] === "pendiente"): ?>
    🟡 Pendiente
<?php elseif($s['estado'] === "aprobada"): ?>
    🟢 Aprobada
<?php else: ?>
    🔴 Rechazada
<?php endif; ?>
</p>

<!-- ACCIONES SEGÚN ESTADO -->
<?php if($s['estado'] === "pendiente"): ?>

    <!-- Botón Aprobar abre el formulario de fecha inline -->
    <button class="btn" 
            onclick="document.getElementById('form-aprobar-<?= $s['id_solicitud'] ?>').style.display='block'; this.style.display='none';">
        ✅ Aprobar
    </button>

    <!-- Formulario de fecha (oculto hasta presionar Aprobar) -->
    <div id="form-aprobar-<?= $s['id_solicitud'] ?>" style="display:none; margin-top:12px;">
        <form method="POST" action="aprobar_solicitud.php">
            <input type="hidden" name="id_solicitud" value="<?= $s['id_solicitud'] ?>">
            <input type="hidden" name="id_animal" value="<?= $s['id_animal'] ?>">

            <label><strong>📅 Fecha de retiro:</strong></label><br>
            <input type="date" name="fecha_recogida" required 
                   min="<?= date('Y-m-d') ?>"
                   style="padding:6px; border-radius:8px; border:1px solid #ccc; margin-top:4px;">
            <br><br>

            <button class="btn" type="submit">✅ Confirmar aprobación</button>
            <button type="button" class="btn" style="background:#eee; color:#333;"
                    onclick="document.getElementById('form-aprobar-<?= $s['id_solicitud'] ?>').style.display='none';
                             this.closest('div').previousElementSibling.style.display='inline-block';">
                Cancelar
            </button>
        </form>
    </div>

    <!-- Botón Rechazar -->
    <a href="rechazar_solicitud.php?id=<?= $s['id_solicitud'] ?>&id_animal=<?= $s['id_animal'] ?>"
       onclick="return confirm('¿Seguro que deseas rechazar esta solicitud?')">
        <button class="btn" style="background:#ffb3b3;">❌ Rechazar</button>
    </a>

<?php elseif($s['estado'] === "aprobada"): ?>

    <p>📅 <strong>Fecha de retiro:</strong> <?= htmlspecialchars($s['fecha_recogida']) ?></p>

    <br>

    <!-- Botón eliminar cuando el usuario no se presentó -->
    <a href="eliminar_solicitud.php?id=<?= $s['id_solicitud'] ?>&id_animal=<?= $s['id_animal'] ?>"
       onclick="return confirm('¿El usuario no se presentó? Esto eliminará la solicitud y el animal volverá a estar disponible.')">
        <button class="btn" style="background:#ffb3b3; color:#1a0000; font-weight:700;">Usuario no se presentó</button>
    </a>

<?php else: ?>

    <p style="color:#999;">Esta solicitud fue rechazada.</p>

    <!-- Borrar solicitud rechazada del historial -->
    <a href="eliminar_solicitud.php?id=<?= $s['id_solicitud'] ?>&id_animal=<?= $s['id_animal'] ?>"
       onclick="return confirm('¿Eliminar esta solicitud del historial?')">
        <button class="btn" style="background:#eee; color:#999; font-size:0.85em;">🗑️ Eliminar del historial</button>
    </a>

<?php endif; ?>

</div>

<?php endwhile; ?>

</div>
</div>

</body>
</html>