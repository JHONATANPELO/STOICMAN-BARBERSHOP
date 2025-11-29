<?php
// delete_user.php
session_start();
include("includes/db.php");
if (!isset($_SESSION['usuario'])) { header("Location: login.php"); exit(); }

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $conn->prepare("DELETE FROM usuarios WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}
header("Location: dashboard.php");
exit();
