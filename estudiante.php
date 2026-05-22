<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require 'config/conexion.php';

// Seguridad: Si no ha iniciado sesión o no es Estudiante (rol 2), mandarlo al Login
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 2) {
    header("Location: index.php");
    exit();
}

$estudiante_id = $_SESSION['usuario_id'];

// Consultar las notas que pertenecen únicamente a este estudiante
$query = "SELECT a.nombre AS asignatura, n.parcial, n.teoria, n.practica, n.obs 
          FROM notas n 
          JOIN asignaturas a ON n.asignatura_id = a.id 
          WHERE n.usuario_id = '$estudiante_id'";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Calificaciones - Estudiante</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <div class="container" style="max-width: 900px; margin: 40px auto; background-color: #2a2a35; padding: 30px; border-radius: 8px; box-shadow: 0px 4px 15px rgba(0,0,0,0.2);">
        <header style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #4e4e61; padding-bottom: 10px; margin-bottom: 30px;">
            <h1 style="color: #ffcc00; margin: 0; font-size: 24px;">Estudiante: <?php echo $_SESSION['nombre']; ?></h1>
            <a href="index.php" style="color: #ff4444; text-decoration: none; font-weight: bold;">Cerrar Sesión</a>
        </header>

        <h2 style="color: #fff; margin-bottom: 20px;">Mi Reporte de Notas</h2>
        
        <table style="width: 100%; border-collapse: collapse; color: #fff; background-color: #1f1f29; border-radius: 6px; overflow: hidden;">
            <thead>
                <tr style="background-color: #ffcc00; color: #1e1e24;">
                    <th style="padding: 12px; text-align: left;">Asignatura</th>
                    <th style="padding: 12px; text-align: center;">Parcial</th>
                    <th style="padding: 12px; text-align: center;">Nota Teoría</th>
                    <th style="padding: 12px; text-align: center;">Nota Práctica</th>
                    <th style="padding: 12px; text-align: center;">Promedio Final</th>
                    <th style="padding: 12px; text-align: left;">Observación</th>
                </tr>
            </thead>
            <tbody>
                <?php if(mysqli_num_rows($result) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($result)): 
                        $promedio = ($row['teoria'] + $row['practica']) / 2;
                    ?>
                        <tr style="border-bottom: 1px solid #4e4e61;">
                            <td style="padding: 12px;"><?php echo $row['asignatura']; ?></td>
                            <td style="padding: 12px; text-align: center;"><?php echo $row['parcial']; ?>°</td>
                            <td style="padding: 12px; text-align: center;"><?php echo $row['teoria']; ?></td>
                            <td style="padding: 12px; text-align: center;"><?php echo $row['practica']; ?></td>
                            <td style="padding: 12px; text-align: center; color: #ffcc00; font-weight: bold;"><?php echo number_format($promedio, 2); ?></td>
                            <td style="padding: 12px; color: #cbd5e1; font-size: 14px;"><?php echo $row['obs']; ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="padding: 20px; text-align: center; color: #aaa;">Aún no tienes calificaciones registradas por tu docente.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>