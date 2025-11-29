<?php
// edit_user.php
session_start();
include("includes/db.php");
if (!isset($_SESSION['usuario'])) { header("Location: login.php"); exit(); }

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}
$id = (int)$_GET['id'];
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    if (!$nombre || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $message = "Datos inválidos.";
    } else {
        $stmt = $conn->prepare("UPDATE usuarios SET nombre = ?, correo = ? WHERE id = ?");
        $stmt->bind_param("ssi", $nombre, $correo, $id);
        if ($stmt->execute()) {
            header("Location: dashboard.php");
            exit();
        } else {
            $message = "Error al actualizar.";
        }
    }
}

// obtener datos actuales
$stmt = $conn->prepare("SELECT nombre, correo FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows !== 1) { header("Location: dashboard.php"); exit(); }
$user = $res->fetch_assoc();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Editar Usuario</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include("includes/header.php"); ?>

<main class="container">
  <h2>Editar Usuario</h2>
  <?php if($message): ?><p style="color:crimson;"><?=htmlspecialchars($message)?></p><?php endif; ?>
  <form method="post" action="edit_user.php?id=<?=$id?>">
    <input type="text" name="nombre" value="<?=htmlspecialchars($user['nombre'])?>" required>
    <input type="email" name="correo" value="<?=htmlspecialchars($user['correo'])?>" required>
    <button type="submit">Guardar</button>
    <a class="btn" href="dashboard.php" style="margin-left:8px;">Cancelar</a>
  </form>
</main>

<?php include("includes/footer.php"); ?>
</body>
</html>
