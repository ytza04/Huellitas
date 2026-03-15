<?php
require 'admin_auth.php';
require '../includes/db.php';

if (!isset($_GET["id"])) {
    die("Animal no especificado");
}

$id = $_GET["id"];

// Primero eliminar adopciones relacionadas
$stmt = $conn->prepare("DELETE FROM adopciones WHERE id_animal=?");
$stmt->bind_param("i", $id);
$stmt->execute();

// Luego eliminar animal
$stmt = $conn->prepare("DELETE FROM animales WHERE id_animal=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: panel.php");
exit;
?>
