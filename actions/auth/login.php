<?php
/**
 * Controlador de Autenticación de Usuarios
 * Procesa el formulario de Login implementando contramedidas de seguridad.
 */

require_once __DIR__ . '/../../config/database.php';

// Iniciar sesión segura
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Inicializar variables de control de errores para la vista
$_SESSION['login_error'] = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // DIRECTRIZ DE SEGURIDAD: Validación y Sanitización de Entradas
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $password = filter_input(INPUT_POST, 'password', FILTER_DEFAULT);

    if (!$email || empty($password)) {
        $_SESSION['login_error'] = "Por favor, introduce un correo electrónico válido y tu contraseña.";
        header("Location: ../../index.php");
        exit();
    }

    try {
        $database = new Database();
        $db = $database->getConnection();

        // DIRECTRIZ DE SEGURIDAD: Sentencia Preparada para evitar Inyección SQL
        $query = "SELECT id, first_name, paternal_last_name, password, role, is_active FROM users WHERE email = :email LIMIT 1";
        $stmt = $db->prepare($query);
        
        // Vincular parámetro de forma segura
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();

        // CRÍTICO: Forzamos el tipado a Objeto para que $user->password sea leído correctamente
        $user = $stmt->fetch(PDO::FETCH_OBJ);

        // Verificar existencia del usuario y validar el hash criptográfico de la contraseña
        if ($user && password_verify($password, $user->password)) {
            
            // Verificar estatus de cuenta operativa
            if ((int)$user->is_active === 0) {
                $_SESSION['login_error'] = "Esta cuenta ha sido desactivada. Contacte al administrador.";
                header("Location: ../../index.php");
                exit();
            }

            // Regenerar ID de sesión para mitigar ataques de Fijación de Sesión (Session Fixation)
            session_regenerate_id(true);

            // Inyección de variables de sesión seguras
            $_SESSION['user_id'] = $user->id;
            $_SESSION['user_nombre'] = $user->first_name . ' ' . $user->paternal_last_name;
            
            // Conservamos esta para no romper tu Dashboard actual
            $_SESSION['user_rol'] = $user->role; 
            
            // LA NUEVA LLAVE MAESTRA para el módulo de Personal y futuros módulos
            $_SESSION['role'] = $user->role;     
            
            $_SESSION['user_logged'] = true;

            // Redirección al Dashboard operativo principal
            header("Location: ../../views/dashboard.php");
            exit();
            
        } else {
            // Mensaje genérico para no dar pistas a atacantes
            $_SESSION['login_error'] = "Credenciales incorrectas. Verifique sus datos.";
            header("Location: ../../index.php");
            exit();
        }

    } catch (PDOException $e) {
        error_log("Error en autenticación de usuario: " . $e->getMessage());
        $_SESSION['login_error'] = "Ocurrió un error en el servidor. Por favor, intente más tarde.";
        header("Location: ../../index.php");
        exit();
    }
} else {
    // Si intentan entrar por la barra de direcciones (GET), rebote directo al login
    header("Location: ../../index.php");
    exit();
}