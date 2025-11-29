<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include('includes/db.php');

$error = ''; // Evita warnings

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $correo = $_POST['correo'];
    $password = $_POST['password'];

    // Consulta preparada para evitar inyección SQL
    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE correo = ?");
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Verificamos la contraseña (por ahora en texto plano)
        if ($user['contraseña'] === $password) {
            $_SESSION['usuario'] = $user['nombre'];
            $_SESSION['correo'] = $user['correo'];
            $_SESSION['rol'] = $user['rol']; // 🟢 Guardamos el rol del usuario

            // Redirigir según el rol
            if ($user['rol'] === 'Administrador') {
                header("Location: dashboard.php");
            } else {
                header("Location: index.php");
            }
            exit();
        } else {
            $error = "Contraseña incorrecta.";
        }
    } else {
        $error = "Usuario no encontrado.";
    }

    $stmt->close();
}
?>

<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Login - Barbershop</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include("includes/header.php"); ?>

<main class="container">
  <div class="form-container">
    <h2>Iniciar sesión</h2>

    <!-- Mensaje de error -->
    <?php if (!empty($error)) : ?>
        <p style="color:crimson;"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="post" action="login.php" autocomplete="off">
      <input type="email" name="correo" placeholder="Correo electrónico" required>
      <input type="password" name="password" placeholder="Contraseña" required>
      <button type="submit">Entrar</button>
    </form>
    <p style="margin-top:.6rem;">¿No tienes cuenta? <a href="register.php">Regístrate</a></p>
  </div>
</main>

<?php include("includes/footer.php"); ?>
</body>
</html>

