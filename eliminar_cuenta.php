<?php
require 'includes/auth.php';
require 'includes/db.php';

$id = $_SESSION["id"];

// =============================
// 1. VERIFICAR SI TIENE ADOPCIONES
//    APROBADAS CON FECHA PENDIENTE
//    → guardar alerta para el admin
// =============================
$sql_alerta = "
SELECT s.id_solicitud, s.fecha_recogida, a.nombre AS nombre_animal,
       u.nombre AS nombre_usuario, u.correo
FROM solicitudes_adopcion s
JOIN animales a ON a.id_animal = s.id_animal
JOIN usuarios u ON u.id_usuario = s.id_usuario
WHERE s.id_usuario = ? AND s.estado = 'aprobada'
";
$stmt_al = $conn->prepare($sql_alerta);
$stmt_al->bind_param("i", $id);
$stmt_al->execute();
$alertas = $stmt_al->get_result();

while ($al = $alertas->fetch_assoc()) {
    // Insertar alerta en tabla alertas_admin
    $msg = "El usuario '{$al['nombre_usuario']}' ({$al['correo']}) eliminó su cuenta. 
            Tenía retiro programado del animal '{$al['nombre_animal']}' para el {$al['fecha_recogida']}.";

    $stmt_ins = $conn->prepare("INSERT INTO alertas_admin (mensaje, fecha) VALUES (?, NOW())");
    $stmt_ins->bind_param("s", $msg);
    $stmt_ins->execute();

    // Devolver el animal a disponible
    $stmt_rev = $conn->prepare("
        UPDATE animales SET estado = 'disponible' 
        WHERE id_animal = (SELECT id_animal FROM solicitudes_adopcion WHERE id_solicitud = ?)
    ");
    $stmt_rev->bind_param("i", $al['id_solicitud']);
    $stmt_rev->execute();
}

// =============================
// 2. ELIMINAR SOLICITUDES
// =============================
$conn->prepare("DELETE FROM solicitudes_adopcion WHERE id_usuario = ?")->bind_param("i", $id) ;
$stmt_sol = $conn->prepare("DELETE FROM solicitudes_adopcion WHERE id_usuario = ?");
$stmt_sol->bind_param("i", $id);
$stmt_sol->execute();

// =============================
// 3. ELIMINAR FAVORITOS
// =============================
$stmt_fav = $conn->prepare("DELETE FROM favoritos WHERE id_usuario = ?");
$stmt_fav->bind_param("i", $id);
$stmt_fav->execute();

// =============================
// 4. ELIMINAR USUARIO
// =============================
$stmt_usr = $conn->prepare("DELETE FROM usuarios WHERE id_usuario = ?");
$stmt_usr->bind_param("i", $id);
$stmt_usr->execute();

// =============================
// 5. CERRAR SESIÓN Y REDIRIGIR
// =============================
session_destroy();
header("Location: index.php?msg=cuenta_eliminada");
exit;
?>