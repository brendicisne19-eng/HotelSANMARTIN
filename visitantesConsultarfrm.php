<?php 
include 'hojitas.php';
require_once 'visitantesModelo.php';

// Si $datos no está definido (página abierta directa), lo cargamos
if (!isset($datos)) {
    $modelo = new visitantesModelo();
    $datos = $modelo->obtenerReservas();
}
?>
<body>
<div class="container-fluid">
  <?php include 'menu.php'; ?>
</div>

<div class="container mt-4">
<h1>Lista de Visitantes</h1>

<?php if (!empty($datos)) : ?>
  <table class="table table-bordered mt-3">
    <thead>
      <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Email</th>
        <th>Teléfono</th>
        <th>Fecha Reserva</th>
        <th>Fecha de Salida</th>
        <th>Forma de Pago</th>
        <th>Habitación</th>
        <th>Comentarios</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($datos as $fila) : ?>
        <tr>
          <td><?php echo $fila['id']; ?></td>
          <td><?php echo $fila['nombre']; ?></td>
          <td><?php echo $fila['email']; ?></td>
          <td><?php echo $fila['telefono']; ?></td>
          <td><?php echo $fila['fecha_reserva']; ?></td>
          <td><?php echo $fila['fecha_salida']; ?></td>
          <td><?php echo $fila['forma_pago']; ?></td>
          <td><?php echo $fila['habitacion']; ?></td>
          <td><?php echo $fila['comentarios']; ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php else: ?>
  <p>No hay reservas registradas.</p>
<?php endif; ?>
</div>
</body>
</html>
