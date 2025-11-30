<?php 
include 'hojitas.php'; ?>
<body>
  <div class="container-fluid">
    <?php include 'menu.php'; ?>
  </div>

  <?php
    // Verificar si se envió el ID
    if (!isset($_POST['id']) || empty($_POST['id'])) {
        echo 
        exit;
    }

    $id = (int)$_POST['id'];

    require('conyA.php');
    global $conectarLaBase;

    $sqlRelacion = "SELECT * FROM reservas WHERE id = '$id'";
    $ejecucionRelacion = mysqli_query($conectarLaBase, $sqlRelacion);

    if (!$ejecucionRelacion || mysqli_num_rows($ejecucionRelacion) == 0) {
        echo "<div class='alert alert-danger mt-4'>Error: Visitante no encontrado.</div>";
        exit;
    }

    $renglon = mysqli_fetch_assoc($ejecucionRelacion);

    $nombre = $renglon['nombre'];
    $email = $renglon['email'];
    $telefono = $renglon['telefono'];
    $fecha_reserva = $renglon['fecha_reserva'];
    $habitacion = $renglon['habitacion'];
    $comentarios = $renglon['comentarios'];
  ?>

  <div class="container mt-4">
    <h1>Modificar datos del visitante</h1>
    <form class="row g-3" action="visitantesControlador.php" method="POST">
      <input type="hidden" name="id" value="<?php echo $id; ?>">

      <div class="mb-3">
        <label class="form-label" for="nombre">Nombre:</label>
        <input class="form-control" type="text" name="nombre" id="nombre" value="<?php echo htmlspecialchars($nombre); ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label" for="email">Email:</label>
        <input class="form-control" type="email" name="email" id="email" value="<?php echo htmlspecialchars($email); ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label" for="telefono">Teléfono:</label>
        <input class="form-control" type="text" name="telefono" id="telefono" value="<?php echo htmlspecialchars($telefono); ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label" for="fecha_reserva">Fecha de reserva:</label>
        <input class="form-control" type="date" name="fecha_reserva" id="fecha_reserva" value="<?php echo $fecha_reserva; ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label" for="fecha_reserva">Fecha de salida:</label>
        <input class="form-control" type="date" name="fecha_salida" id="fecha_salida" value="<?php echo $fecha_salida; ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label" for="habitacion">Habitación:</label>
        <input class="form-control" type="text" name="habitacion" id="habitacion" value="<?php echo htmlspecialchars($habitacion); ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label" for="comentarios">Comentarios:</label>
        <textarea class="form-control" name="comentarios" id="comentarios"><?php echo htmlspecialchars($comentarios); ?></textarea>
      </div>

      <input type="hidden" name="tipoDeMovimiento" value="modificarDatosFrm">

      <input type="submit" class="btn btn-primary" value="Modificar">
    </form>
  </div>
</body>
</html>
