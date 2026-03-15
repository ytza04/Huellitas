<?php
require 'admin_auth.php';
require '../includes/db.php';

$id_solicitud = isset($_GET['id'])        ? intval($_GET['id'])        : 0;
$id_animal    = isset($_GET['id_animal']) ? intval($_GET['id_animal']) : 0;

if (!$id_solicitud) {
    header("Location: solicitudes.php");
    exit;
}

// =============================
// 1. OBTENER ESTADO DE LA SOLICITUD
//    para saber si hay que revertir el animal
// =============================
$stmt = $conn->prepare("SELECT estado FROM solicitudes_adopcion WHERE id_solicitud = ?");
$stmt->bind_param("i", $id_solicitud);
$stmt->execute();
$sol = $stmt->get_result()->fetch_assoc();

// =============================
// 2. ELIMINAR LA SOLICITUD
// =============================
$stmt2 = $conn->prepare("DELETE FROM solicitudes_adopcion WHERE id_solicitud = ?");
$stmt2->bind_param("i", $id_solicitud);
$stmt2->execute();

// =============================
// 3. SI ERA APROBADA → el animal
//    vuelve a 'disponible'
// =============================
if ($sol && $sol['estado'] === 'aprobada' && $id_animal) {
    $stmt3 = $conn->prepare("UPDATE animales SET estado = 'disponible' WHERE id_animal = ?");
    $stmt3->bind_param("i", $id_animal);
    $stmt3->execute();
}

header("Location: solicitudes.php");
exit;
?>