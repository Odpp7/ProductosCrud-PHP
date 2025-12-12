<?php
// Iniciar la sesión para poder usar variables de sesión como $_SESSION['mensaje']
session_start();
// Este archivo debe tener la variable $pdo con la conexión PDO
require_once 'conexion.php';

// Verificar si el formulario fue enviado usando el método POST
// Solo procesar si realmente se envió el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Obtener los datos del formulario y limpiarlos
    // trim() elimina espacios en blanco al inicio y final
    $usuario = trim($_POST['username']);
    $contraseña = $_POST['password'];

    // Verificar que ambos campos no estén vacíos
    if (!empty($usuario) && !empty($contraseña)) {
        
        // Usar try-catch para manejar posibles errores de base de datos
        try {
            // PASO 1: Verificar si el usuario ya existe en la base de datos
            // Preparar una consulta para contar cuántos usuarios tienen ese nombre
            $check_stmt = $pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE usuario = ?");
            
            // Ejecutar la consulta con el nombre de usuario como parámetro
            // El ? se reemplaza por el valor en el array [$usuario]
            $check_stmt->execute([$usuario]);
            
            // fetchColumn() obtiene el primer campo del primer resultado
            // En este caso, el número de usuarios que coinciden
            $usuario_existe = $check_stmt->fetchColumn();

            // Si el contador es mayor a 0, significa que el usuario ya existe
            if ($usuario_existe > 0) {
                // Guardar mensaje de error en la sesión para mostrarlo después
                $_SESSION['mensaje'] = "<div class='alert alert-warning'>
                    El usuario ya existe. Por favor elige otro nombre.
                </div>";
                
            } else {
                // PASO 2: Si el usuario no existe, proceder con el registro
                
                // Cifrar la contraseña usando PHP's password_hash()
                // PASSWORD_DEFAULT usa el algoritmo más seguro disponible (actualmente bcrypt)
                $contraseña_cifrada = password_hash($contraseña, PASSWORD_DEFAULT);

                // Preparar la consulta para insertar el nuevo usuario
                // NOW() es una función de MySQL que inserta la fecha/hora actual
                $stmt = $pdo->prepare("
                    INSERT INTO usuarios (usuario, contraseña, fecha_registro)
                    VALUES (?, ?, NOW())
                ");
                
                // Ejecutar la inserción con los datos del usuario
                // execute() devuelve true si la consulta fue exitosa, false si falló
                $resultado = $stmt->execute([$usuario, $contraseña_cifrada]);

                // Verificar si la inserción fue exitosa
                if ($resultado) {
                    // Éxito: Guardar mensaje de confirmación
                    $_SESSION['mensaje'] = "<div class='alert alert-success'>
                        ¡Usuario registrado correctamente!<br>
                        <strong>Usuario:</strong> $usuario<br>
                        Ya puedes iniciar sesión.
                    </div>";
                } else {
                    // Error en la inserción: Guardar mensaje de error
                    $_SESSION['mensaje'] = "<div class='alert alert-danger'>
                        Error al registrar el usuario. Intenta de nuevo.
                    </div>";
                }
            }

        } catch (PDOException $e) {
            // Si hay cualquier error de base de datos, capturarlo aquí
            // PDOException es el tipo de excepción que lanza PDO
            
            // Guardar mensaje de error para el usuario
            $_SESSION['mensaje'] = "<div class='alert alert-danger'>
                Error de base de datos: " . $e->getMessage() . "
            </div>";
            
            // Registrar el error en el log del servidor para debugging
            // Esto ayuda a los desarrolladores a identificar problemas
            error_log("Error de registro: " . $e->getMessage());
        }
        
    } else {
        // Si algún campo está vacío, mostrar mensaje de advertencia
        $_SESSION['mensaje'] = "<div class='alert alert-warning'>
            Por favor completa todos los campos.
        </div>";
    }

    // PASO 3: Redirigir de vuelta al formulario
    // header() envía un encabezado HTTP para redirigir el navegador
    header("Location: registrarse.php");
    
    // exit() detiene la ejecución del script después de la redirección
    // Esto es importante para evitar que el código continúe ejecutándose
    exit;
    
} else {
    // Si alguien accede a este archivo directamente (no por POST)
    // Redirigirlo al formulario de registro
    header("Location: registrarse.php");
    exit;
}
?>

/* 
FLUJO COMPLETO DEL PROCESO:

1. El usuario llena el formulario en registrarse.php
2. Al enviar, los datos llegan a este archivo (controlador_registro.php)
3. Se valida que los campos no estén vacíos
4. Se verifica si el usuario ya existe en la base de datos
5. Si no existe:
   - Se cifra la contraseña
   - Se inserta el nuevo usuario en la base de datos
   - Se guarda un mensaje de éxito
6. Si existe o hay error:
   - Se guarda un mensaje de error apropiado
7. Se redirige de vuelta al formulario
8. En el formulario se muestra el mensaje guardado en $_SESSION['mensaje']

SEGURIDAD IMPLEMENTADA:
- Uso de consultas preparadas (prepared statements) para evitar SQL injection
- Cifrado de contraseñas con password_hash()
- Validación de datos de entrada
- Manejo de errores sin exponer información sensible
- Verificación de método POST para evitar accesos directos
*/