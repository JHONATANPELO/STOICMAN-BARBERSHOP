<?php
session_start();
include("includes/db.php");
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Barbershop</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include("includes/header.php"); ?>

<main class="container">
  
  <section class="hero">
    <div class="hero-text">
      <h2>Bienvenido a  Stoicman Barbershop</h2>
      <p>Reserva tu cita y luce un estilo único.</p>
      <a class="btn" href="register.php">Regístrate</a>
      <a class="btn" href="login.php">Inicia sesión</a>
    </div>
  </section>
  
</main>
 
<?php include("includes/footer.php"); ?>
</body>
</html>
