<?php
include("includes/db.php");
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 'admin') {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: admin_reservas.php");
    exit();
}

$id = $_GET['id'];

// Obtener datos de la reserva
$sql = "SELECT * FROM reservas WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$reserva = $stmt->get_result()->fetch_assoc();

if (!$reserva) {
    echo "Reserva no encontrada.";
    exit();
}

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];
    $estado = $_POST['estado'];

    $update = "UPDATE reservas SET fecha=?, hora=?, estado=? WHERE id=?";
    $stmt = $conn->prepare($update);
    $stmt->bind_param("sssi", $fecha, $hora, $estado, $id);
    $stmt->execute();

    header("Location: admin_reservas.php?mensaje=editado");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Reserva</title>
</head>
<body>
    <h2>Editar Reserva</h2>
    <form method="POST">
        <label>Fecha:</label>
        <input type="date" name="fecha" value="<?= $reserva['fecha'] ?>" required><br>

        <label>Hora:</label>
        <input type="time" name="hora" value="<?= $reserva['hora'] ?>" required><br>

        <label>Estado:</label>
        <select name="estado">
            <option value="pendiente" <?= $reserva['estado']=='pendiente'?'selected':'' ?>>Pendiente</option>
            <option value="confirmada" <?= $reserva['estado']=='confirmada'?'selected':'' ?>>Confirmada</option>
            <option value="cancelada" <?= $reserva['estado']=='cancelada'?'selected':'' ?>>Cancelada</option>
        </select><br><br>

        <button type="submit">Guardar cambios</button>
        <a href="admin_reservas.php">Cancelar</a>
    </form>
</body>
</html>
