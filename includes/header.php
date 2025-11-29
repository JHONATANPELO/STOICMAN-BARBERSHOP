<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<header>
  <div class="navbar">
    <div class="logo">
      <a href="index.php">
        <img src="img/LogoStoicman.png" alt="Logo Barbershop" height="45">
      </a>
    </div>

    <nav>
      <ul>
        <li><a href="index.php">Inicio</a></li>

        <?php if (isset($_SESSION['correo']) && $_SESSION['correo'] === 'admin@barbershop.com') : ?>
          <!-- Menú del ADMIN -->
          <li><a href="dashboard.php">Registros</a></li>
          <li><a href="servicios_admin.php">Modificar Servicios</a></li>
          <li><a href="contacto.php">Contacto</a></li>
          <li><a href="logout.php">Cerrar sesión</a></li>
          <li><a href="admin_reservas.php">Gestión de Reservas</a></li>


        <?php elseif (isset($_SESSION['correo'])) : ?>
          <!-- Menú del CLIENTE -->
          <li><a href="servicios.php">Servicios</a></li>
          <li><a href="reservar.php">Reservas</a></li>
          <li><a href="contacto.php">Contacto</a></li>
          <li><a href="logout.php">Cerrar sesión</a></li>

        <?php else : ?>
          <!-- Menú para VISITANTES -->
          <li><a href="servicios.php">Servicios</a></li>
          <li><a href="reservar.php">Reservas</a></li>
          <li><a href="contacto.php">Contacto</a></li>
          <li><a href="login.php">Login</a></li>
        <?php endif; ?>
      </ul>
    </nav>
  </div>
</header>



