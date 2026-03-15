<?php
// =============================
// 1. CONTROL DE SESIÓN
// =============================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Solo usuarios logueados pueden cancelar
if (!isset($_SESSION['id']) || $_SESSION['rol'] !== 'usuario') {
    header("Location: login.php");
    exit;
}

require 'includes/db.php';

// =============================
// 2. OBTENER ID DE LA SOLICITUD
// =============================
$id_animal = isset($_GET['id_animal']) ? intval($_GET['id_animal']) : 0;

if (!$id_animal) {
    header("Location: feed.php");
    exit;
}

// =============================
// 3. VERIFICAR QUE LA SOLICITUD
//    PERTENECE A ESTE USUARIO
//    (seguridad: que nadie borre
//    la solicitud de otro)
// =============================
$sql = "DELETE FROM solicitudes_adopcion 
        WHERE id_animal = ? 
        AND id_usuario = ? 
        AND estado = 'pendiente'";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $id_animal, $_SESSION['id']);
$stmt->execute();

// Volver al detalle del animal
header("Location: animal.php?id=" . $id_animal);
exit;
?>