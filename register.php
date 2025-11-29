<?php
// register.php
session_start();
include("includes/db.php");

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $pass = $_POST['password'] ?? '';

    if (!$nombre || !filter_var($correo, FILTER_VALIDATE_EMAIL) || strlen($pass) < 6) {
        $message = "Revisa los campos: nombre, email válido, y contraseña (mín 6 caracteres).";
    } else {
        // verificar duplicado
        $stmt = $conn->prepare("SELECT id FROM usuarios WHERE correo = ?");
        $stmt->bind_param("s", $correo);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res->num_rows > 0) {
            $message = "El correo ya está registrado.";
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO usuarios (nombre, correo, contraseña) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $nombre, $correo, $hash);
            if ($stmt->execute()) {
                // opcional: iniciar sesión automáticamente
                $_SESSION['usuario'] = $nombre;
                $_SESSION['usuario_id'] = $conn->insert_id;
                header("Location: dashboard.php");
                exit();
            } else {
                $message = "Error al registrar. Intenta de nuevo.";
            }
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Registro - Barbershop</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include("includes/header.php"); ?>

<main class="container">
  <div class="form-container">
    <h2>Registro de usuario</h2>
    <?php if($message): ?>
      <p style="color:crimson;"><?=htmlspecialchars($message)?></p>
    <?php endif; ?>
    <form method="post" action="register.php" autocomplete="off">
      <input type="text" name="nombre" placeholder="Nombre completo" required>
      <input type="email" name="correo" placeholder="Correo electrónico" required>
      <input type="password" name="password" placeholder="Contraseña (min 6)" required>
      <button type="submit">Registrarse</button>
    </form>
  </div>
</main>

<?php include("includes/footer.php"); ?>
</body>
</html>
