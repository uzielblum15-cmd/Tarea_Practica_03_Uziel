<?php
session_start();
if(!isset($_SESSION['user'])) {
  header("Location: index.php");
  exit;
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Área Privada</title>
  <link rel="stylesheet" href="../assets/estilos.css">
</head>
<body>
  <div class="container card center">
    <h2 class="brand">Bienvenido, <?php echo htmlspecialchars($_SESSION['user']); ?></h2>
    <p class="small">Esta es la página protegida (simulación sin base de datos).</p>
    <div class="row" style="justify-content:center;margin-top:12px">
      <a class="btn" href="logout.php">Cerrar sesión</a>
    </div>
  </div>
</body>
</html>
