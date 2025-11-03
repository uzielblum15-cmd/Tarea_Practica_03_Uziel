<?php
$dir = __DIR__ . '/gallery';
$images = [];
if(is_dir($dir)){
  foreach(scandir($dir) as $f){
    if(in_array(strtolower(pathinfo($f, PATHINFO_EXTENSION)), ['jpg','jpeg','png','webp','gif'])){
      $images[] = 'gallery/' . $f;
    }
  }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Ejercicio 5 - Galería</title>
  <link rel="stylesheet" href="../assets/estilos.css">
  <style>
    .grid-gallery{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:14px}
    .card img{width:100%;height:140px;object-fit:cover;border-radius:10px}
  </style>
</head>
<body>
  <div class="container">
    <div class="header"><div class="brand">Galería</div></div>
    <?php if(empty($images)): ?>
      <div class="card center"><p class="small">No hay imágenes en la carpeta <code>gallery/</code>. Súbelas allí.</p></div>
    <?php else: ?>
      <div class="grid-gallery">
        <?php foreach($images as $img): ?>
          <div class="card">
            <img src="<?php echo $img; ?>" alt="">
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
    <div class="footer">Coloca imágenes en la carpeta <code>ejercicio5_galeria/gallery/</code></div>
  </div>
</body>
</html>
