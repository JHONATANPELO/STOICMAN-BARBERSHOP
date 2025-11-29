<?php
session_start();
include("includes/db.php"); // conexión
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Servicios</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include("includes/header.php"); ?>

<main class="container">
  <h2 class="titulo-seccion">Nuestros Servicios</h2>

  <div class="card-container" role="list">
    <?php
    // Obtener servicios
    $query = "SELECT * FROM servicios ORDER BY id DESC";
    $result = $conn->query($query);

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {

            $id = (int)$row['id'];
            $nombre = htmlspecialchars($row['nombre']);
            $descripcion = htmlspecialchars($row['descripcion']);
            $precio = number_format($row['precio'], 0, ',', '.');

            // Imagen
            $imagen = (!empty($row['imagen']) && file_exists($row['imagen']))
                ? $row['imagen']
                : 'img/placeholder.jpg';

            // URL para reservar con datos incluidos
            $url_reservar = "reservar.php?id={$id}&nombre=" . urlencode($nombre) .
                            "&precio={$row['precio']}&imagen=" . urlencode($imagen);

            echo "
            <article class='card' role='listitem'>
              <div class='card-media'>
                <img src='{$imagen}' alt='Imagen: {$nombre}' class='card-img'>
              </div>

              <div class='card-body'>
                <h3>{$nombre}</h3>
                <p class='card-desc'>{$descripcion}</p>
                <p class='precio'>\${$precio}</p>
              </div>

              <a href='{$url_reservar}' class='btn-reservar'>Reservar</a>
            </article>";
        }
    } else {
        echo '<p class="no-servicios">No hay servicios registrados aún.</p>';
    }
    ?>
  </div>
</main>

<?php include("includes/footer.php"); ?>

</body>
</html>


