<?php
session_start();
include("includes/db.php");

// Verificar que el usuario esté logueado y sea administrador
if (!isset($_SESSION['usuario']) || $_SESSION['usuario'] !== 'Administrador') {
    header("Location: login.php");
    exit();
}

// Agregar nuevo servicio
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['agregar'])) {
    $nombre = trim($_POST['nombre']);
    $descripcion = trim($_POST['descripcion']);
    $precio = trim($_POST['precio']);
    $duracion = trim($_POST['duracion']);
    // Manejo de imagen
    $imagenRuta = null;

    if (!empty($_FILES['imagen']['name'])) {
        $directorio = "uploads/servicios/";

    if (!file_exists($directorio)) {
        mkdir($directorio, 0777, true);
    }

    $imagenNombre = time() . "_" . basename($_FILES["imagen"]["name"]);
    $imagenRuta = $directorio . $imagenNombre;

    move_uploaded_file($_FILES["imagen"]["tmp_name"], $imagenRuta);
    }

    if (!empty($nombre) && !empty($precio) && !empty($duracion)) {
        $stmt = $conn->prepare("INSERT INTO servicios (nombre, descripcion, precio, duracion, imagen) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdis", $nombre, $descripcion, $precio, $duracion, $imagenRuta);
        $stmt->execute();

        $mensaje = "Servicio agregado correctamente.";
    } else {
        $error = "Por favor completa todos los campos obligatorios.";
    }
}

// Eliminar servicio
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    $stmt = $conn->prepare("DELETE FROM servicios WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $mensaje = "Servicio eliminado correctamente.";
}

// Obtener lista de servicios
$result = $conn->query("SELECT * FROM servicios ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar Servicios - Barbershop</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include("includes/header.php"); ?>

<main class="container">
    <h2>Panel de Administración - Servicios</h2>

    <?php if (!empty($mensaje)) echo "<p class='mensaje'>$mensaje</p>"; ?>
    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>

    <section class="form-section">
        <h3>Agregar Nuevo Servicio</h3>
        <form method="POST" enctype="multipart/form-data">

            <label>Imagen del servicio:</label>
            <input type="file" name="imagen" accept="image/*">

            <label>Nombre del servicio:</label>
            <input type="text" name="nombre" required>

            <label>Descripción:</label>
            <textarea name="descripcion" rows="3"></textarea>

            <label>Precio (en pesos):</label>
            <input type="number" step="0.01" name="precio" required>

            <label>Duración (minutos):</label>
            <input type="number" name="duracion" required>

            <button type="submit" name="agregar">Agregar Servicio</button>
        </form>
    </section>

    <section class="table-section">
        <h3>Lista de Servicios</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Imagen</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Precio</th>
                    <th>Duración</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows === 0) {
                    echo "<tr><td colspan='6'>No hay servicios registrados</td></tr>";
                } else {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td>{$row['id']}</td>
                                <td><img src='{$row['imagen']}' width='80' style='border-radius:5px;'></td>

                                <td>".htmlspecialchars($row['nombre'])."</td>
                                <td>".htmlspecialchars($row['descripcion'])."</td>
                                <td>\${$row['precio']}</td>
                                <td>{$row['duracion']} min</td>
                                <td>
                                    <a class='btn-edit' href='editar_servicio.php?id={$row['id']}'>Editar</a>
                                    <a class='btn-delete' href='servicios_admin.php?eliminar={$row['id']}' onclick=\"return confirm('¿Eliminar este servicio?');\">Eliminar</a>
                                </td>
                                
                              </tr>";
                    }
                }
                ?>
            </tbody>
        </table>
    </section>
</main>

<?php include("includes/footer.php"); ?>
</body>
</html>

