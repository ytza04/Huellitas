<?php
require 'admin_auth.php';
require '../includes/db.php';

// Solo acepta POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: solicitudes.php");
    exit;
}

$id_solicitud = intval($_POST['id_solicitud']);
$id_animal    = intval($_POST['id_animal']);
$fecha_recogida = $_POST['fecha_recogida'];

// =============================
// 1. ACTUALIZAR SOLICITUD → aprobada + fecha de retiro
// =============================
$stmt = $conn->prepare("
    UPDATE solicitudes_adopcion 
    SET estado = 'aprobada', fecha_recogida = ?
    WHERE id_solicitud = ?
");
$stmt->bind_param("si", $fecha_recogida, $id_solicitud);
$stmt->execute();

// =============================
// 2. RECHAZAR TODAS LAS DEMÁS
//    solicitudes pendientes del mismo animal
//    (ya no están disponibles)
// =============================
$stmt2 = $conn->prepare("
    UPDATE solicitudes_adopcion 
    SET estado = 'rechazada'
    WHERE id_animal = ? AND id_solicitud != ? AND estado = 'pendiente'
");
$stmt2->bind_param("ii", $id_animal, $id_solicitud);
$stmt2->execute();

// =============================
// 3. CAMBIAR ANIMAL → adoptado
// =============================
$stmt3 = $conn->prepare("
    UPDATE animales SET estado = 'adoptado' WHERE id_animal = ?
");
$stmt3->bind_param("i", $id_animal);
$stmt3->execute();

header("Location: solicitudes.php");
exit;
?>