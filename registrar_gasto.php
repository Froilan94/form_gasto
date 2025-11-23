<?php
include("config/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fecha = $_POST["fecha"];
    $categoria_id = $_POST["categoria_id"];
    $descripcion = $_POST["descripcion"];
    $monto = $_POST["monto"];

    $stmt = $conexion->prepare(
        "INSERT INTO gastos (fecha, categoria_id, descripcion, monto) VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param("sisd", $fecha, $categoria_id, $descripcion, $monto);

    if ($stmt->execute()) {
        echo "Gasto registrado correctamente";
    } else {
        echo "Error: " . $stmt->error;
    }
}

//if ($conexion->query($sql) === TRUE) {
  //echo "✅ Datos guardados correctamente.";
//} else {
  //echo "❌ Error: " . $conexion->error;
//}

$conexion->close();
?>
