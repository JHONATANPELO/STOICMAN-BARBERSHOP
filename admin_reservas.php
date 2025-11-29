<?php
include("includes/db.php");
session_start();

// Comprobación de sesión y rol
if (!isset($_SESSION['correo']) || $_SESSION['rol'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Si el admin actualiza el estado de una reserva
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_reserva'], $_POST['nuevo_estado'])) {
    $id_reserva = intval($_POST['id_reserva']);
    $nuevo_estado = $_POST['nuevo_estado'];

    $stmt = $conn->prepare("UPDATE reservas SET estado = ? WHERE id = ?");
    $stmt->bind_param("si", $nuevo_estado, $id_reserva);
    $stmt->execute();
    $stmt->close();

    header("Location: admin_reservas.php?mensaje=actualizado");
    exit();
}

// Consultar las reservas
$sql = "SELECT 
            reservas.id,
            usuarios.nombre AS cliente,
            servicios.nombre AS servicio,
            reservas.fecha,
            reservas.hora,
            reservas.estado
        FROM reservas
        INNER JOIN usuarios ON reservas.usuario_id = usuarios.id
        INNER JOIN servicios ON reservas.servicio_id = servicios.id
        ORDER BY reservas.fecha DESC";

$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Reservas - Barbershop</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include("includes/header.php"); ?> 

    <main class="container" style="padding: 2rem;">
        <h2>Gestión de Reservas</h2>
        <p>Bienvenido, <b><?= htmlspecialchars($_SESSION['usuario']) ?></b> (Administrador)</p>

        <?php if (isset($_GET['mensaje']) && $_GET['mensaje'] == 'actualizado'): ?>
            <p style="color:green;">✅ Estado de la reserva actualizado correctamente.</p>
        <?php endif; ?>

        <div style="overflow-x:auto;">
            <table border="1" cellpadding="8" cellspacing="0" style="width:100%; border-collapse:collapse; margin-top:1rem;">
                <thead>
                    <tr style="background:#222; color:white;">
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Servicio</th>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($fila = $resultado->fetch_assoc()): ?>
                    <tr>
                        <td><?= $fila['id'] ?></td>
                        <td><?= htmlspecialchars($fila['cliente']) ?></td>
                        <td><?= htmlspecialchars($fila['servicio']) ?></td>
                        <td><?= $fila['fecha'] ?></td>
                        <td><?= $fila['hora'] ?></td>
                        <td>
                            <form method="post" action="admin_reservas.php" style="display:inline;">
                                <input type="hidden" name="id_reserva" value="<?= $fila['id'] ?>">
                                <select name="nuevo_estado" onchange="this.form.submit()">
                                    <option value="pendiente" <?= $fila['estado']=='pendiente'?'selected':'' ?>>Pendiente</option>
                                    <option value="confirmada" <?= $fila['estado']=='confirmada'?'selected':'' ?>>Confirmada</option>
                                    <option value="completada" <?= $fila['estado']=='completada'?'selected':'' ?>>Completada</option>
                                    <option value="cancelada" <?= $fila['estado']=='cancelada'?'selected':'' ?>>Cancelada</option>
                                </select>
                            </form>
                        </td>
                        <td>
                            <a href="editar_reserva.php?id=<?= $fila['id'] ?>">Editar</a> |
                            <a href="eliminar_reserva.php?id=<?= $fila['id'] ?>" onclick="return confirm('¿Seguro que deseas eliminar esta reserva?');">Eliminar</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>

    <?php include("includes/footer.php"); ?>
</body>
</html>


