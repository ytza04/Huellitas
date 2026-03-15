<?php
require 'admin_auth.php';
require '../includes/db.php';

if (!isset($_GET["id"])) {
    die("Animal no especificado");
}

$id = $_GET["id"];

// Obtener datos actuales
$stmt = $conn->prepare("SELECT * FROM animales WHERE id_animal=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$animal = $stmt->get_result()->fetch_assoc();

if (!$animal) {
    die("Animal no encontrado");
}

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = $_POST["nombre"];
    $tipo = $_POST["tipo"];
    $edad = $_POST["edad"];
    $descripcion = $_POST["descripcion"];
    $foto = "img/" . $_POST["foto"];
    $estado = $_POST["estado"];

    $stmt = $conn->prepare(
        "UPDATE animales
         SET nombre=?, tipo=?, edad=?, descripcion=?, foto=?, estado=?
         WHERE id_animal=?"
    );

    $stmt->bind_param(
        "ssisssi",
        $nombre,
        $tipo,
        $edad,
        $descripcion,
        $foto,
        $estado,
        $id
    );

    if ($stmt->execute()) {
        header("Location: panel.php");
        exit;
    } else {
        $mensaje = "❌ Error al actualizar";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Editar animal 🐾</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">
<div class="card" style="max-width:600px; margin:40px auto;">

<h2>✏️ Editar animal</h2>

<?php if($mensaje) echo "<p>$mensaje</p>"; ?>

<form method="POST">

<input type="text" name="nombre"
value="<?= $animal['nombre'] ?>" required><br><br>

<input type="text" name="tipo"
value="<?= $animal['tipo'] ?>" required><br><br>

<input type="number" name="edad"
value="<?= $animal['edad'] ?>" required><br><br>

<textarea name="descripcion"><?= $animal['descripcion'] ?></textarea><br><br>

<input type="text" name="foto"
value="<?= str_replace('img/','',$animal['foto']) ?>">
<p style="font-size:12px;">Solo escribe el nombre (ej: perro2.jpg)</p>

<br>

<select name="estado">
<option value="disponible"
<?= $animal['estado']=="disponible" ? "selected" : "" ?>>
Disponible
</option>

<option value="adoptado"
<?= $animal['estado']=="adoptado" ? "selected" : "" ?>>
Adoptado
</option>
</select>

<br><br>

<button class="btn">Actualizar</button>

</form>

<br>
<a href="panel.php">⬅ Volver</a>

</div>
</div>

</body>
</html>
