<?php
session_start();
// si no hay número en sesión, crear uno entre 1 y 50
if(!isset($_SESSION['target'])) {
  $_SESSION['target'] = rand(1,50);
  $_SESSION['attempts'] = 0;
  $_SESSION['last_result'] = null;
}
// manejar post de intento
if($_SERVER['REQUEST_METHOD']==='POST'){
  $guess = intval($_POST['guess'] ?? 0);
  $_SESSION['attempts']++;
  if($guess === (int)$_SESSION['target']){
    $_SESSION['last_result'] = "correct";
    $message = "¡Acierto! El número era {$_SESSION['target']}. Intentos: {$_SESSION['attempts']}.";
  } elseif($guess < $_SESSION['target']){
    $_SESSION['last_result'] = "higher";
    $message = "Demasiado bajo. Intenta un número mayor.";
  } else {
    $_SESSION['last_result'] = "lower";
    $message = "Demasiado alto. Intenta un número menor.";
  }
}
// reset
if(isset($_GET['reset'])){
  unset($_SESSION['target'], $_SESSION['attempts'], $_SESSION['last_result']);
  header("Location: index.php");
  exit;
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Ejercicio 4 - Adivinanza</title>
  <link rel="stylesheet" href="../assets/estilos.css">
</head>
<body>
  <div class="container card">
    <div class="header">
      <div class="brand">Adivina el número (1-50)</div>
      <div class="small">Intentos: <?php echo $_SESSION['attempts'] ?? 0; ?></div>
    </div>

    <?php if(isset($message)): ?>
      <div class="notice"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <?php if($_SESSION['last_result'] === 'correct'): ?>
      <div class="center" style="margin-top:12px">
        <a href="?reset=1" class="btn">Jugar otra vez</a>
      </div>
    <?php else: ?>
      <form method="post" class="grid">
        <label class="small">Tu suposición</label>
        <input class="input" name="guess" type="number" min="1" max="50" required>
        <div class="row">
          <button class="btn" type="submit">Probar</button>
          <a class="btn alt" href="?reset=1">Reiniciar</a>
        </div>
      </form>
    <?php endif; ?>
  </div>
</body>
</html>
