<?php
$file = __DIR__ . '/visitas.txt';
if(!file_exists($file)) file_put_contents($file, "0");
$count = (int)file_get_contents($file);
$count++;
file_put_contents($file, (string)$count);
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Ejercicio 3 - Contador</title>
  <link rel="stylesheet" href="../assets/estilos.css">
</head>
<body>
  <div class="container card center">
    <div class="brand">Contador de visitas</div>
    <p class="small">Visitas totales a esta página:</p>
    <h2><?php echo $count; ?></h2>
    <p class="small">Nota: el contador se almacena en <code>visitas.txt</code>.</p>
  </div>
</body>
</html>
