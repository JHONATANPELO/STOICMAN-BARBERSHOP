<?php
// dashboard.php
session_start();
include("includes/db.php");

// Verificar que el usuario esté logueado
if (!isset($_SESSION['usuario']) || !isset($_SESSION['correo'])) {
    header("Location: login.php");
    exit();
}

// Verificar si el usuario es administrador (por correo)
if ($_SESSION['correo'] !== 'admin@barbershop.com') {
    header("Location: index.php");
    exit();
}
?>

<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Dashboard - Barbershop</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include("includes/header.php"); ?>

<main class="container">
  <h2>Panel de Administración - Usuarios Registrados</h2>
  <p>Bienvenido, <strong><?= htmlspecialchars($_SESSION['usuario']) ?></strong> — 
    <a href="logout.php">Cerrar sesión</a>
  </p>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Correo</th>
        <th>Fecha Registro</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $stmt = $conn->prepare("SELECT id, nombre, correo, fecha_registro FROM usuarios ORDER BY id DESC");
      $stmt->execute();
      $res = $stmt->get_result();

      if ($res->num_rows === 0) {
          echo "<tr><td colspan='5'>No hay usuarios registrados</td></tr>";
      } else {
          while ($row = $res->fetch_assoc()) {
              echo "<tr>
                      <td>" . htmlspecialchars($row['id']) . "</td>
                      <td>" . htmlspecialchars($row['nombre']) . "</td>
                      <td>" . htmlspecialchars($row['correo']) . "</td>
                      <td>" . htmlspecialchars($row['fecha_registro']) . "</td>
                      <td class='table-actions'>
                        <a class='btn-edit' href='edit_user.php?id=" . $row['id'] . "'>Editar</a>
                        <a class='btn-delete' href='delete_user.php?id=" . $row['id'] . "' onclick=\"return confirm('¿Eliminar usuario?');\">Eliminar</a>
                      </td>
                    </tr>";
          }
      }
      ?>
    </tbody>
  </table>
</main>

<?php include("includes/footer.php"); ?>
</body>
</html>
