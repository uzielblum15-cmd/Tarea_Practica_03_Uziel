<?php
session_start();
// usuarios predefinidos: username => password_hash
$users = [
  'admin' => password_hash('admin123', PASSWORD_DEFAULT),
  'user'  => password_hash('clave123', PASSWORD_DEFAULT)
];
// si ya autenticado redirigir
if(isset($_SESSION['user'])) header("Location: autenticado.php");

// manejar POST
$error = '';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $u = $_POST['username'] ?? '';
  $p = $_POST['password'] ?? '';
  if(isset($users[$u]) && password_verify($p, $users[$u])){
    $_SESSION['user'] = $u;
    header("Location: autenticado.php");
    exit;
  } else {
    $error = 'Credenciales inválidas';
  }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Ejercicio 6 - Login</title>
  <link rel="stylesheet" href="../assets/estilos.css">
</head>
<body>
  <div class="container card" style="max-width:420px">
    <h2 class="brand center">Iniciar sesión</h2>
    <?php if($error) echo '<div class="notice">'.$error.'</div>'; ?>
    <form method="post">
      <label class="small">Usuario</label>
      <input class="input" name="username" required>
      <label class="small">Contraseña</label>
      <input class="input" type="password" name="password" required>
      <div class="row" style="margin-top:10px">
        <button class="btn" type="submit">Entrar</button>
      </div>
    </form>
    <div class="footer">Usuarios de prueba: <strong>admin/admin123</strong> y <strong>user/clave123</strong></div>
  </div>
</body>
</html>
