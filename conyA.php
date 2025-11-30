<?php
$server = "localhost";
$base = "hotel_db"; // <-- Aquí va el nombre real de tu base
$user = "root";
$contra = "";

// Conexión a la base de datos
$conectarLaBase = mysqli_connect($server, $user, $contra, $base);

if (!$conectarLaBase) {
    die("Error: No se pudo conectar a la base de datos. Por favor, intente más tarde. " . mysqli_connect_error());
} else {
   // echo "Conexión correcta"
}
