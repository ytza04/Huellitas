<?php
require 'admin_auth.php';
require '../includes/db.php';

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = $_POST["nombre"];
    $tipo = $_POST["tipo"];
    $edad = $_POST["edad"];
    $descripcion = $_POST["descripcion"];
    $foto = "img/" . $_POST["foto"]; // guardamos ruta
    $estado = "disponible";

    if ($nombre == "" || $tipo == "" || $edad == "") {
        $mensaje = "⚠️ Completa los campos obligatorios";
    } else {

        $stmt = $conn->prepare(
            "INSERT INTO animales (nombre,tipo,edad,descripcion,foto,estado)
             VALUES (?,?,?,?,?,?)"
        );

        $stmt->bind_param("ssisss",
            $nombre,
            $tipo,
            $edad,
            $descripcion,
            $foto,
            $estado
        );

        if ($stmt->execute()) {
            header("Location: panel.php");
            exit;
        } else {
            $mensaje = "❌ Error al guardar";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Agregar animal 🐾</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">

<div class="card" style="max-width:600px; margin:40px auto;">

<h2>➕ Agregar nuevo animal</h2>

<?php if($mensaje) echo "<p>$mensaje</p>"; ?>

<form method="POST">

<input type="text" name="nombre" placeholder="Nombre"><br><br>

<input type="text" name="tipo" placeholder="Tipo (Perro, Gato...)"><br><br>

<input type="number" name="edad" placeholder="Edad"><br><br>

<textarea name="descripcion" placeholder="Descripción"></textarea><br><br>

<input type="text" name="foto" placeholder="Nombre imagen (ej: perro2.jpg)">
<p style="font-size:12px;">La imagen debe estar dentro de la carpeta img/</p>

<br>

<button class="btn">Guardar</button>

</form>

<br>
<a href="panel.php">⬅ Volver al panel</a>

</div>

</div>

</body>
</html>
