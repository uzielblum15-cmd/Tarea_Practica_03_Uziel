<?php
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Ejercicio 1 - Menú desplegable</title>
  <link rel="stylesheet" href="../assets/estilos.css">
  <style>
    .nav{display:flex;gap:16px;align-items:center}
    .menu-item{position:relative}
    .menu-btn{background:transparent;border:none;color:var(--accent);font-weight:600;cursor:pointer;padding:8px 10px;border-radius:8px}
    .submenu{position:absolute;left:0;top:48px;background:var(--card);min-width:200px;padding:8px;border-radius:10px;box-shadow:0 8px 20px rgba(2,6,12,0.6);display:none}
    .submenu a{display:block;padding:8px;border-radius:6px;color:#dbeafe;text-decoration:none}
    .submenu a:hover{background:rgba(255,255,255,0.02)}
  </style>
</head>
<body>
  <div class="container card">
    <div class="header">
      <div class="brand">Menu - Perisfericos</div>
      <div class="nav">
        <div class="menu-item">
          <button class="menu-btn" data-toggle="menu1">Productos ▾</button>
          <div class="submenu" id="menu1">
            <a href="#">Teclados</a>
            <a href="#">Mouse</a>
            <a href="#">Auriculares</a>
          </div>
        </div>

        <div class="menu-item">
          <button class="menu-btn" data-toggle="menu2">Cuenta ▾</button>
          <div class="submenu" id="menu2">
            <a href="#">Perfil</a>
            <a href="#">Ajustes</a>
            <a href="#">Salir</a>
          </div>
        </div>
      </div>
    </div>

    <p class="small">Haz clic en los elementos del menú para desplegar/ocultar opciones.</p>
  </div>

  <script>
    document.querySelectorAll('[data-toggle]').forEach(btn=>{
      btn.addEventListener('click', e=>{
        const id = btn.getAttribute('data-toggle');
        const el = document.getElementById(id);
        document.querySelectorAll('.submenu').forEach(s => { if(s !== el) s.style.display = 'none'; });
        el.style.display = (el.style.display === 'block') ? 'none' : 'block';
      });
    });

    document.addEventListener('click', e=>{
      if(!e.target.closest('.menu-item')) {
        document.querySelectorAll('.submenu').forEach(s => s.style.display = 'none');
      }
    });

    document.addEventListener('keydown', e=>{
      if(e.key === "Escape") document.querySelectorAll('.submenu').forEach(s => s.style.display = 'none');
    });
  </script>
</body>
</html>
