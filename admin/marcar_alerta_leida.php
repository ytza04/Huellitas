<?php
require 'admin_auth.php';
require '../includes/db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id) {
    $stmt = $conn->prepare("UPDATE alertas_admin SET leida = 1 WHERE id_alerta = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: panel.php");
exit;
?>