<?php
require 'admin_auth.php';
require '../includes/db.php';

$id_solicitud = isset($_GET['id']) ? intval($_GET['id']) : 0;
$id_animal    = isset($_GET['id_animal']) ? intval($_GET['id_animal']) : 0;

if (!$id_solicitud) {
    header("Location: solicitudes.php");
    exit;
}

// =============================
// 1. MARCAR SOLICITUD → rechazada
// =============================
$stmt = $conn->prepare("
    UPDATE solicitudes_adopcion SET estado = 'rechazada' WHERE id_solicitud = ?
");
$stmt->bind_param("i", $id_solicitud);
$stmt->execute();

// =============================
// 2. VERIFICAR SI EL ANIMAL SIGUE
//    TENIENDO SOLICITUDES PENDIENTES
//    Si no → vuelve a 'disponible'
// =============================
if ($id_animal) {
    $stmt2 = $conn->prepare("
        SELECT COUNT(*) as total FROM solicitudes_adopcion 
        WHERE id_animal = ? AND estado = 'pendiente'
    ");
    $stmt2->bind_param("i", $id_animal);
    $stmt2->execute();
    $res = $stmt2->get_result()->fetch_assoc();

    if ($res['total'] == 0) {
        $stmt3 = $conn->prepare("
            UPDATE animales SET estado = 'disponible' WHERE id_animal = ?
        ");
        $stmt3->bind_param("i", $id_animal);
        $stmt3->execute();
    }
}

header("Location: solicitudes.php");
exit;
?>