<?php
session_start();
include("includes/db.php"); // Conexión a la BD

// Obtener todos los servicios
$queryServicios = "SELECT * FROM servicios";
$resultServicios = $conn->query($queryServicios);

// Servicio inicial (si llegó con ?id=)
$servicioInicial = null;

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "SELECT * FROM servicios WHERE id = $id";
    $res = $conn->query($query);
    if ($res && $res->num_rows > 0) {
        $servicioInicial = $res->fetch_assoc();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reservar Servicio</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include("includes/header.php"); ?>

<main class="container">
    <h2 class="titulo-seccion">Reservar Servicio</h2>

    <form action="procesar_reserva.php" method="post" class="form-container">

        <!-- SELECT DE SERVICIOS -->
        <label for="servicioSelect">Selecciona un servicio:</label>
        <select name="servicio_id" id="servicioSelect" required>
            <option value="">-- Selecciona un servicio --</option>

            <?php 
            mysqli_data_seek($resultServicios, 0); 
            while ($servicio = $resultServicios->fetch_assoc()): 
            ?>
                <option 
                    value="<?= $servicio['id'] ?>" 
                    data-img="<?= $servicio['imagen'] ?>"
                    <?php 
                        if ($servicioInicial && $servicioInicial['id'] == $servicio['id']) {
                            echo "selected";
                        }
                    ?>
                >
                    <?= htmlspecialchars($servicio['nombre']) ?> - 
                    $<?= number_format($servicio['precio'], 0, ',', '.') ?>
                </option>
            <?php endwhile; ?>
        </select>

        <!-- IMAGEN DEL SERVICIO -->
        <div style="margin-top: 15px;">
            <img 
                id="imagenServicio"
                src="<?= $servicioInicial ? $servicioInicial['imagen'] : '' ?>"
                style="width: 220px; border-radius: 12px; display: <?= $servicioInicial ? 'block' : 'none' ?>;"
            >
        </div>

        <!-- FECHA -->
        <label for="fecha">Fecha:</label>
        <input type="date" name="fecha" id="fecha" required>

        <!-- HORA -->
        <label for="hora">Hora:</label>
        <input type="time" name="hora" id="hora" required>

        <!-- BOTONES -->
        <button type="submit" class="btn-reservar">Confirmar Reserva</button>
        <a href="servicios.php" class="btn-volver">Volver</a>
    </form>

</main>

<?php include("includes/footer.php"); ?>

<!-- SCRIPT PARA CAMBIAR LA IMAGEN AL ELEGIR SERVICIO -->
<script>
document.getElementById("servicioSelect").addEventListener("change", function() {
    const selected = this.options[this.selectedIndex];
    const imgPath = selected.getAttribute("data-img");
    const imgTag = document.getElementById("imagenServicio");

    if (imgPath && imgPath.trim() !== "") {
        imgTag.src = imgPath;
        imgTag.style.display = "block";
    } else {
        imgTag.style.display = "none";
    }
});
</script>

</body>
</html>


