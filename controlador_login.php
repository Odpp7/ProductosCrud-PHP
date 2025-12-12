<?php
// Inicia la sesión para poder usar $_SESSION (guardar mensajes, usuario, etc.)
session_start();
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    if (!empty($username) && !empty($password)) {
        try {
            // Prepara una consulta segura para buscar al usuario por nombre
            $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE usuario = ?");
            $stmt->execute([$username]);

            // Obtiene el resultado como un arreglo asociativo
            $user = $stmt->fetch();

            // Verifica si el usuario existe y la contraseña coincide (verificada con password_verify)
            if ($user && password_verify($password, $user['contraseña'])) {
                // Si todo está bien, guarda el ID del usuario en la sesión
                $_SESSION['id'] = $user['id'];

                // Prepara un mensaje de bienvenida
                $_SESSION['mensaje'] = "<div class='alert alert-success'>Inicio de sesión exitoso. Bienvenido.</div>";

                // Redirige de vuelta al login (o podrías redirigir a index.php u otra página protegida)
                header("Location: index.php");
            } else {
                // Si el usuario no existe o la contraseña no coincide
                $_SESSION['mensaje'] = "<div class='alert alert-danger'>Usuario o contraseña incorrectos.</div>";
                header("Location: login.php");
                exit;
            }

        } catch (PDOException $e) {
            // Si ocurre un error en la base de datos, guarda el mensaje en la sesión
            $_SESSION['mensaje'] = "<div class='alert alert-danger'>Error de base de datos: " . $e->getMessage() . "</div>";
            header("Location: login.php");
            exit;
        }
    } else {
        // Si el usuario dejó campos vacíos, muestra una advertencia
        $_SESSION['mensaje'] = "<div class='alert alert-warning'>Por favor completa todos los campos.</div>";
        header("Location: login.php");
        exit;
    }
} else {
    // Si alguien intenta acceder al archivo directamente sin enviar formulario, lo redirige
    header("Location: login.php");
    exit;
}
?>


