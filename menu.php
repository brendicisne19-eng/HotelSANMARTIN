<?php
echo '
<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">

    <!-- Logo un poco más pequeño -->
    <a class="navbar-brand" href="index.php">
      <img src="Imagenes/logo.jpg" alt="Logo" style="height: 70px;">
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
        data-bs-target="#navbarNav" aria-controls="navbarNav" 
        aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">

        <li class="nav-item">
          <a class="nav-link" href="index.php?pagina=nosotros">Nosotros</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="index.php?pagina=habitaciones">Habitaciones</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="index.php?pagina=galeria">Galería</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="index.php?pagina=ubicacion">Ubicación</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="index.php?pagina=contacto">Contacto</a>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle active" href="#" 
            role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Visitantes
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="visitantesNuevoFrm.php">Registrar</a></li>
            <li><a class="dropdown-item" href="visitantesModificarfrm.php">Modificar</a></li>
            <li><a class="dropdown-item" href="visitantesBajafrm.php">Baja</a></li>
            <li><a class="dropdown-item" href="visitantesConsultarfrm.php">Consultar</a></li>
          </ul>
        </li>

      </ul>
    </div>
  </div>
</nav>
';
?>
