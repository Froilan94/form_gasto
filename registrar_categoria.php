<?php
include("config/db.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = $_POST["nombre"];

    $stmt = $conexion->prepare("INSERT INTO categorias (nombre) VALUES (?)");
    $stmt->bind_param("s", $nombre);

    if ($stmt->execute()) {
        echo "Categoría registrada correctamente";
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
