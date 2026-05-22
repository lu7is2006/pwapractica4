<?php
// 1. CONFIGURACIÓN DE ERRORES
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 2. INICIAR SESIÓN
session_start();

// 3. INCLUIR CONEXIÓN (E introducimos la variable global para asegurar su lectura)
require_once 'config/conexion.php';
global $conn;

$error = "";

// 4. PROCESAR FORMULARIO CUANDO SE HACE CLIC EN "INGRESAR"
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['contrasena'];

    // Validar que la variable de conexión exista antes de hacer la consulta
    if (isset($conn) && $conn !== null) {
        $query = "SELECT * FROM usuarios WHERE email = '$email' AND contrasena = '$password'";
        $result = mysqli_query($conn, $query);

        if ($result && mysqli_num_rows($result) == 1) {
            $usuario = mysqli_fetch_assoc($result);
            
            // Guardar datos en la sesión
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['nombre'] = $usuario['nombre'];
            $_SESSION['rol'] = $usuario['rol'];

            // Redirigir según el rol (1 = Docente, 2 = Estudiante)
            if ($usuario['rol'] == 1) {
                header("Location: docente.php");
            } else {
                header("Location: estudiante.php");
            }
            exit();
        } else {
            $error = "Credenciales incorrectas. Intente de nuevo.";
        }
    } else {
        $error = "Error interno: No se pudo establecer la conexión con el servidor de base de datos.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Calificaciones - Login</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <div class="login-container">
        <h2>Control de Calificaciones</h2>
        
        <?php if($error != ""): ?>
            <p class="error"><?php echo $error; ?></p>
        <?php endif; ?>
        
        <form action="" method="POST" onsubmit="return validarLogin();">
            <label for="email">Correo Electrónico:</label>
            <input type="email" name="email" id="email" placeholder="ejemplo@correo.com" required>
            
            <label for="contrasena">Contraseña:</label>
            <input type="password" name="contrasena" id="contrasena" placeholder="******" required>
            
            <button type="submit">Ingresar</button>
        </form>
    </div>

    <script src="js/scripts.js"></script>
</body>
</html>