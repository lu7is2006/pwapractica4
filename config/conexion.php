<?php
$host = "localhost";
$user = "root";
$password = ""; // Vacío por defecto en XAMPP
$database = "01_calif";

// Crear la conexión con la base de datos
$conn = mysqli_connect($host, $user, $password, $database);

// Validar si la conexión falló
if (!$conn) {
    die("Error crítico de conexión: " . mysqli_connect_error());
}
?>