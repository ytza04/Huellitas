<?php
// iniciar sesión SOLO si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["id"]) || $_SESSION["rol"] != "admin") {
    header("Location: ../login.php");
    exit;
}
?>