<?php
require_once "visitantesModelo.php";

class visitantesControlador {

    public function inicio() {
        include "visitantesNuevofrm.php";
    }

    public function consulta() {
        $modelo = new visitantesModelo();
        $datos = $modelo->obtenerReservas();
        include "visitantesConsultarfrm.php";
    }

    public function nuevoFrm() {
        include "visitantesNuevofrm.php";
    }

    public function guardar() {
        $modelo = new visitantesModelo();
        $modelo->guardarReserva(
            $_POST['nombre'],
            $_POST['email'],
            $_POST['telefono'],
            $_POST['fecha_reserva'],
            $_POST['fecha_salida'],
            $_POST['forma_pago'],
            $_POST['habitacion'],
            $_POST['comentarios']
        );
        $this->consulta();
    }

    // Formulario para modificar visitante
    public function modificarFrm() {
        $modelo = new visitantesModelo();

        if (!isset($_GET['id']) && !isset($_POST['id'])) {
            // No se ha seleccionado visitante, mostramos un select
            $datos = $modelo->obtenerReservas();
            include "visitantesModificarFrm.php";
        } else {
            // Se seleccionó un visitante, cargamos sus datos
            $id = isset($_GET['id']) ? $_GET['id'] : $_POST['id'];
            $dato = $modelo->obtenerPorId($id);
            include "visitantesModificarFrm.php";
        }
    }

    // Guardar datos modificados
    public function modificarDatosFrm() {
        $modelo = new visitantesModelo();

        $forma_pago = isset($_POST['forma_pago']) ? $_POST['forma_pago'] : '';

        $modelo->modificarReserva(
            $_POST['id'],
            $_POST['nombre'],
            $_POST['email'],
            $_POST['telefono'],
            $_POST['fecha_reserva'],
            $_POST['fecha_salida'],
            $forma_pago,
            $_POST['habitacion'],
            $_POST['comentarios']
        );

        $this->consulta();
    }

    public function bajaFrm() {
        $modelo = new visitantesModelo();
        $dato = $modelo->obtenerPorId($_GET['id']);
        include "visitantesBajafrm.php";
    }

    public function bajaDatos() {
        $modelo = new visitantesModelo();
        $modelo->eliminarReserva($_POST['id']);
        $this->consulta();
    }
}

// --- Flujo principal ---
$controlador = new visitantesControlador();

if (isset($_REQUEST['tipoDeMovimiento'])) {
    switch ($_REQUEST['tipoDeMovimiento']) {
        case 'nuevo':
            $controlador->nuevoFrm();
            break;
        case 'guardar':
            $controlador->guardar();
            break;
        case 'consulta':
            $controlador->consulta();
            break;
        case 'modificarFrm':
            $controlador->modificarFrm();
            break;
        case 'modificarDatosFrm':
            $controlador->modificarDatosFrm();
            break;
        case 'bajaFrm':
            $controlador->bajaFrm();
            break;
        case 'bajaDatos':
            $controlador->bajaDatos();
            break;
        default:
            $controlador->inicio();
            break;
    }
} else {
    $controlador->inicio();
}
?>
