<?php
session_start();
if (!isset($_SESSION['username'])) {
  header('Location: login.php');
  exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Panel – Belleza</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="dashboard-container">
    <h2>¡Bienvenida, <?= htmlspecialchars($_SESSION['username']) ?>!</h2>
    <p>Bienvenida a tu espacio de maquillaje y estilo. Aquí podrás explorar todas nuestras novedades.</p>
    <a href="logout.php" class="btn-rosa">Cerrar Sesión</a>
  </div>
</body>
</html>
