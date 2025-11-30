<?php 
include 'hojitas.php'; 
include 'menu.php';
require_once "visitantesModelo.php";

// Si no viene id por GET, mostramos un formulario para buscar visitante
if (!isset($_GET['id'])) {

    echo '
    <div class="container mt-4">
        <h1>Dar de Baja Visitante</h1>
        <p>Seleccione un visitante para dar de baja.</p>

        <form class="row g-3" method="GET" action="visitantesBajafrm.php">
            <div class="col-md-4">
                <label for="id" class="form-label">ID del Visitante:</label>
                <input type="number" name="id" id="id" class="form-control" required>
            </div>

            <div class="col-md-4 mt-4">
                <button type="submit" class="btn btn-danger">Buscar</button>
            </div>
        </form>
    </div>';
    exit;
}

// Si ya viene ID, buscamos los datos
$id = intval($_GET['id']);
$modelo = new visitantesModelo();
$dato = $modelo->obtenerPorId($id);

if (!$dato) {
    echo "<div class='container mt-4'><div class='alert alert-danger'>Error: Visitante no encontrado.</div></div>";
    exit;
}
?>

<body>
<div class="container mt-4">
    <h1>Confirmar Baja del Visitante</h1>
    <p>¿Estás seguro que deseas eliminar al siguiente visitante?</p>

    <table class="table table-bordered">
        <tr><th>ID</th><td><?php echo $dato['id']; ?></td></tr>
        <tr><th>Nombre</th><td><?php echo htmlspecialchars($dato['nombre']); ?></td></tr>
        <tr><th>Email</th><td><?php echo htmlspecialchars($dato['email']); ?></td></tr>
        <tr><th>Teléfono</th><td><?php echo htmlspecialchars($dato['telefono']); ?></td></tr>
        <tr><th>Fecha Reserva</th><td><?php echo $dato['fecha_reserva']; ?></td></tr>
        <tr><th>Habitación</th><td><?php echo htmlspecialchars($dato['habitacion']); ?></td></tr>
        <tr><th>Comentarios</th><td><?php echo htmlspecialchars($dato['comentarios']); ?></td></tr>
    </table>

    <form action="visitantesControlador.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $dato['id']; ?>">
        <input type="hidden" name="tipoDeMovimiento" value="bajaDatos">

        <button type="submit" class="btn btn-danger">Confirmar Baja</button>
        <a href="visitantesControlador.php?tipoDeMovimiento=consulta" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
</body>
</html>
