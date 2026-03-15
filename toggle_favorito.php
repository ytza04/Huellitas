<?php
require 'includes/auth.php';
require 'includes/db.php';

$id_usuario = $_SESSION["id"];
$id_animal  = isset($_GET["id_animal"]) ? intval($_GET["id_animal"]) : 0;
$origen     = $_GET["origen"] ?? "feed"; // para saber a dónde volver

if (!$id_animal) {
    header("Location: feed.php");
    exit;
}

// Ver si ya es favorito
$stmt = $conn->prepare("SELECT id_favorito FROM favoritos WHERE id_usuario=? AND id_animal=?");
$stmt->bind_param("ii", $id_usuario, $id_animal);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows > 0) {
    // Ya es favorito → quitar
    $stmt2 = $conn->prepare("DELETE FROM favoritos WHERE id_usuario=? AND id_animal=?");
    $stmt2->bind_param("ii", $id_usuario, $id_animal);
    $stmt2->execute();
} else {
    // No es favorito → agregar
    $stmt2 = $conn->prepare("INSERT INTO favoritos (id_usuario, id_animal) VALUES (?,?)");
    $stmt2->bind_param("ii", $id_usuario, $id_animal);
    $stmt2->execute();
}

// Redirigir a donde estaba
if ($origen === "perfil") {
    header("Location: perfil.php");
} elseif ($origen === "animal") {
    header("Location: animal.php?id=" . $id_animal);
} else {
    header("Location: feed.php");
}
exit;
?>