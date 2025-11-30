<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>HotelSys</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'menu.php'; ?>

<div class="container mt-5">

    <?php
    // DEFINIR VARIABLES
    $pagina = $_GET['pagina'] ?? 'principal';

    $secciones = [
        'principal'    => 'principal.php',
        'nosotros'     => 'nosotros.php',
        'habitaciones' => 'habitaciones.php',
        'galeria'      => 'galeria.php',
        'ubicacion'    => 'ubicacion.php',
        'contacto'     => 'contacto.php'
    ];

    // CARGAR SECCIÓN
    if (array_key_exists($pagina, $secciones) && file_exists($secciones[$pagina])) {
        include $secciones[$pagina];
    } else {
        echo '
        <div class="text-center mt-5">
            <h1>Bienvenido a HOTEL SAN MARTIN</h1>
            <p>PORQUE LOS DIOSES MERECEN DESCANSAR.</p>
        </div>
        ';
    }
    ?>

    <!-- IMAGEN SOLO EN EL INDEX -->
    <?php if ($pagina == 'principal'): ?>
        <div class="text-center mt-4 mb-5">
            <img src="Imagenes/HSM.jpeg" alt="Imagen" class="img-fluid" style="width: 50%;">
        </div>
    <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

<!-- ================= CHATBOT LANDOBOT ================= -->
<script>
  window.addEventListener('mouseover', initLandbot, { once: true });
  window.addEventListener('touchstart', initLandbot, { once: true });
  var myLandbot;

  function initLandbot() {
    if (!myLandbot) {
      var s = document.createElement('script');
      s.type = "module";
      s.async = true;

      s.addEventListener('load', function() {
        myLandbot = new Landbot.Livechat({
          configUrl: 'https://storage.googleapis.com/landbot.online/v3/H-3256390-DE0R4JPMDXZKMGTF/index.json',
        });
      });

      s.src = 'https://cdn.landbot.io/landbot-3/landbot-3.0.0.mjs';
      var x = document.getElementsByTagName('script')[0];
      x.parentNode.insertBefore(s, x);
    }
  }
</script>
<!-- ===================================================== -->

</body>
</html>
