<?php
// handle post server-side (simple echo, no mailing)
$enviado = false;
$errores = [];
if($_SERVER['REQUEST_METHOD']==='POST'){
  $nombre = trim($_POST['nombre'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $mensaje = trim($_POST['mensaje'] ?? '');
  if($nombre==='') $errores[]='Nombre es obligatorio';
  if($email==='' || !filter_var($email,FILTER_VALIDATE_EMAIL)) $errores[]='Email inválido';
  if($mensaje==='') $errores[]='Mensaje es obligatorio';
  if(empty($errores)) $enviado = true; // en app real enviar mail o guardar
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Ejercicio 2 - Contacto</title>
  <link rel="stylesheet" href="../assets/estilos.css">
</head>
<body>
  <div class="container card">
    <div class="header">
      <div class="brand">Contacto</div>
    </div>

    <?php if($enviado): ?>
      <div class="notice">✅ Mensaje enviado correctamente. Gracias, <?php echo htmlspecialchars($nombre); ?>.</div>
    <?php else: ?>
      <?php if($errores): ?>
        <div class="notice"><strong>Errores:</strong><ul><?php foreach($errores as $e) echo '<li>'.htmlspecialchars($e).'</li>'; ?></ul></div>
      <?php endif; ?>

      <form id="contactForm" method="post" novalidate>
        <label class="small">Nombre</label>
        <input class="input" name="nombre" id="nombre" value="<?php echo htmlspecialchars($_POST['nombre'] ?? ''); ?>" required>

        <label class="small">Correo electrónico</label>
        <input class="input" type="email" name="email" id="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>

        <label class="small">Mensaje</label>
        <textarea class="input" name="mensaje" id="mensaje" rows="6" required><?php echo htmlspecialchars($_POST['mensaje'] ?? ''); ?></textarea>

        <div class="row" style="margin-top:10px">
          <button class="btn" type="submit">Enviar</button>
          <button type="button" class="btn alt" id="limpiar">Limpiar</button>
        </div>
      </form>

      <script>
        // client-side validation
        const form = document.getElementById('contactForm');
        form.addEventListener('submit', e=>{
          const nombre = document.getElementById('nombre').value.trim();
          const email = document.getElementById('email').value.trim();
          const mensaje = document.getElementById('mensaje').value.trim();
          const errors = [];
          if(!nombre) errors.push('Nombre requerido');
          if(!email || !/^\S+@\S+\.\S+$/.test(email)) errors.push('Email inválido');
          if(!mensaje) errors.push('Mensaje requerido');
          if(errors.length){
            e.preventDefault();
            alert(errors.join('\\n'));
          }
        });
        document.getElementById('limpiar').addEventListener('click', ()=> form.reset());
      </script>
    <?php endif; ?>
  </div>
</body>
</html>
