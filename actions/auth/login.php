<?php
/**
 * Controlador de Autenticación de Usuarios
 * Procesa el formulario de Login implementando contramedidas de seguridad.
 * Adaptado al esquema definitivo de BD en Inglés y árbol de carpetas.
 */

require_once __DIR__ . '/../../config/database.php';

// Iniciar sesión segura
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Inicializar variables de control de errores para la vista
$_SESSION['login_error'] = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // DIRECTRIZ DE SEGURIDAD: Validación y Sanitización de Entradas utilizando filtros nativos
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

        // DIRECTRIZ DE SEGURIDAD: Sentencia Preparada (Prepared Statement) con Named Placeholders para evitar Inyección SQL
        $query = "SELECT id, first_name, paternal_last_name, password, role, is_active FROM users WHERE email = :email LIMIT 1";
        $stmt = $db->prepare($query);
        
        // Vincular parámetro de forma segura
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();

        // Obtener el registro del usuario como objeto (FETCH_OBJ configurado en database.php)
        $user = $stmt->fetch();

        // Verificar existencia del usuario, validación de hash de contraseña y estatus de cuenta operativa
        if ($user && password_verify($password, $user->password)) {
            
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
            $_SESSION['user_rol'] = $user->role;
            $_SESSION['user_logged'] = true;

            // Redirección al Dashboard operativo principal
            header("Location: ../../views/dashboard.php");
            exit();
            
        } else {
            // Mensaje genérico para no dar pistas a atacantes (Mitigación de Enumeración de Usuarios)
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
    // Si intentan entrar por GET, rebote directo al login
    header("Location: ../../index.php");
    exit();
}