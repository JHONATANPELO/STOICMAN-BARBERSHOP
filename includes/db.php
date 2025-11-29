<?php
// includes/db.php
$DB_HOST = '127.0.0.1';
$DB_NAME = 'barbershop_db';
$DB_USER = 'root';
$DB_PASS = ''; // en XAMPP por defecto es vacío

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_error) {
    die("Error de conexión a BD: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
