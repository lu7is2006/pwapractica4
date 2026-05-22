<?php
// 1. Configuración de errores para desarrollo
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require 'config/conexion.php';

// Seguridad: Si no ha iniciado sesión o no es Docente (rol 1), mandarlo al Login
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 1) {
    header("Location: index.php");
    exit();
}

// 2. Procesar el formulario cuando el docente guarda una nota
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $asignatura_id = $_POST['asignatura_id'];
    $estudiante_id = $_POST['estudiante_id'];
    $parcial = $_POST['parcial'];
    $teoria = $_POST['teoria'];
    $practica = $_POST['practica'];
    $obs = $_POST['obs'];

    // Insertar la calificación en la base de datos
    $insertQuery = "INSERT INTO notas (asignatura_id, usuario_id, parcial, teoria, practica, obs) 
                    VALUES ('$asignatura_id', '$estudiante_id', '$parcial', '$teoria', '$practica', '$obs')";
    
    if (mysqli_query($conn, $insertQuery)) {
        echo "<script>alert('¡Calificación registrada con éxito!'); window.location='docente.php';</script>";
    } else {
        echo "Error al guardar: " . mysqli_error($conn);
    }
}

// 3. Consultar datos para llenar los selectores (dropdowns)
$estudiantes = mysqli_query($conn, "SELECT id, nombre FROM usuarios WHERE rol = 2");
$asignaturas = mysqli_query($conn, "SELECT id, nombre FROM asignaturas");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Gestión - Docente</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <div class="container">
        <header style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #4e4e61; padding-bottom: 10px; margin-bottom: 30px;">
            <h1 style="color: #ffcc00; margin: 0; font-size: 24px;">Panel Docente: <?php echo $_SESSION['nombre']; ?></h1>
            <a href="index.php" style="color: #ff4444; text-decoration: none; font-weight: bold;">Cerrar Sesión</a>
        </header>

        <div class="form-box" style="background-color: #2a2a35; padding: 30px; border-radius: 8px; max-width: 500px; margin: 0 auto; box-shadow: 0px 4px 15px rgba(0,0,0,0.2);">
            <h2 style="text-align: center; color: #fff; margin-top: 0;">Ingresar Calificación</h2>
            
            <form action="" method="POST">
                <label>Seleccionar Estudiante:</label>
                <select name="estudiante_id" required style="width:100%; padding:10px; background:#1f1f29; color:white; border:1px solid #4e4e61; border-radius:4px; margin-bottom:15px;">
                    <?php while($e = mysqli_fetch_assoc($estudiantes)): ?>
                        <option value="<?php echo $e['id']; ?>"><?php echo $e['nombre']; ?></option>
                    <?php endwhile; ?>
                </select>

                <label>Seleccionar Asignatura:</label>
                <select name="asignatura_id" required style="width:100%; padding:10px; background:#1f1f29; color:white; border:1px solid #4e4e61; border-radius:4px; margin-bottom:15px;">
                    <?php while($a = mysqli_fetch_assoc($asignaturas)): ?>
                        <option value="<?php echo $a['id']; ?>"><?php echo $a['nombre']; ?></option>
                    <?php endwhile; ?>
                </select>

                <label>Parcial:</label>
                <select name="parcial" required style="width:100%; padding:10px; background:#1f1f29; color:white; border:1px solid #4e4e61; border-radius:4px; margin-bottom:15px;">
                    <option value="1">1er Parcial</option>
                    <option value="2">2do Parcial</option>
                    <option value="3">Mejoramiento</option>
                </select>

                <label>Nota de Teoría (0.00 - 10.00):</label>
                <input type="number" step="0.01" name="teoria" min="0" max="10" required>

                <label>Nota de Práctica (0.00 - 10.00):</label>
                <input type="number" step="0.01" name="practica" min="0" max="10" required>

                <label>Observaciones:</label>
                <textarea name="obs" rows="3" style="width:100%; padding:10px; background:#1f1f29; color:white; border:1px solid #4e4e61; border-radius:4px; margin-bottom:20px; box-sizing:border-box; font-family:sans-serif;"></textarea>

                <button type="submit">Guardar Calificación</button>
            </form>
        </div>
    </div>
</body>
</html>