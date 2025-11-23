<?php
include("config/db.php");
$categorias = $conexion->query("SELECT * FROM categorias ORDER BY nombre ASC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Gastos Diarios</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <h2>Registro de Gastos Diarios</h2>

    <form action="registrar_gasto.php" method="POST">

        <label for="fecha">Fecha:</label>
        <input type="date" id="fecha" name="fecha" required>

        <label for="categoria">Categoría:</label>
        <select id="categoria" name="categoria_id" required>
            <option value="">Seleccione...</option>

            <?php while($fila = $categorias->fetch_assoc()): ?>
                <option value="<?= $fila['id'] ?>"><?= $fila['nombre'] ?></option>
            <?php endwhile; ?>

        </select>

        <label for="descripcion">Descripción:</label>
        <input type="text" id="descripcion" name="descripcion">

        <label for="monto">Monto (Q):</label>
        <input type="number" step="0.01" id="monto" name="monto" required>

        <button type="submit">Registrar Gasto</button>
    </form>

</div>

<div class="container">
    <h2>Registro de Gastos Diarios</h2>
    <!-- Botón para ir a registrar nueva categoría -->
        <a href="nueva_categoria.html" class="btn">Agregar Nueva Categoría</a>
</div>

<script src="js/script.js"></script>
</body>
</html>
