<?php
require('conyA.php'); // Asegúrate de que $conectarLaBase exista

class visitantesModelo {

    // Obtener todas las reservas
    public function obtenerReservas() {
        global $conectarLaBase;
        $relacion = [];
        $sql = "SELECT * FROM reservas ORDER BY fecha_reserva ASC";
        $resultado = mysqli_query($conectarLaBase, $sql);

        if ($resultado) {
            while ($registro = mysqli_fetch_assoc($resultado)) {
                $relacion[] = $registro;
            }
        }
        return $relacion;
    }

    // Guardar nueva reserva
    public function guardarReserva($nombre, $email, $telefono, $fecha_reserva, $fecha_salida, $forma_pago, $habitacion, $comentarios) {
        global $conectarLaBase;
        $sql = "INSERT INTO reservas 
                    (nombre, email, telefono, fecha_reserva, fecha_salida, forma_pago, habitacion, comentarios)
                VALUES
                    ('$nombre', '$email', '$telefono', '$fecha_reserva', '$fecha_salida', '$forma_pago', '$habitacion', '$comentarios')";
        return mysqli_query($conectarLaBase, $sql);
    }

    // Obtener reserva por ID
    public function obtenerPorId($id) {
    global $conectarLaBase;
    $id = (int)$id;
    $sql = "SELECT * FROM reservas WHERE id='$id'";
    $resultado = mysqli_query($conectarLaBase, $sql);
    if ($resultado) {
        $registro = mysqli_fetch_assoc($resultado);
        // Asegurarse de que todos los campos estén incluidos
        return [
            'id' => $registro['id'],
            'nombre' => $registro['nombre'],
            'email' => $registro['email'],
            'telefono' => $registro['telefono'],
            'fecha_reserva' => $registro['fecha_reserva'],
            'fecha_salida' => $registro['fecha_salida'],
            'forma_pago' => $registro['forma_pago'],   // <-- esto es clave
            'habitacion' => $registro['habitacion'],
            'comentarios' => $registro['comentarios']
        ];
    }
    return null;
}

    // Modificar reserva existente
    public function modificarReserva($id, $nombre, $email, $telefono, $fecha_reserva, $fecha_salida, $forma_pago, $habitacion, $comentarios) {
        global $conectarLaBase;
        $id = (int)$id;
        $sql = "UPDATE reservas SET
                    nombre = '$nombre',
                    email = '$email',
                    telefono = '$telefono',
                    fecha_reserva = '$fecha_reserva',
                    fecha_salida = '$fecha_salida',
                    forma_pago = '$forma_pago',
                    habitacion = '$habitacion',
                    comentarios = '$comentarios'
                WHERE id = $id";
        return mysqli_query($conectarLaBase, $sql);
    }

    // Eliminar reserva
    public function eliminarReserva($id) {
        global $conectarLaBase;
        $id = (int)$id;
        $sql = "DELETE FROM reservas WHERE id='$id'";
        return mysqli_query($conectarLaBase, $sql);
    }
}
?>
