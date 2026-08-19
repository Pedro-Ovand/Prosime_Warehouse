<?php

require_once __DIR__ . '/../../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$_SESSION['login_error'] = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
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

        
        $query = "SELECT id, first_name, paternal_last_name, password, role, is_active FROM users WHERE email = :email LIMIT 1";
        $stmt = $db->prepare($query);
        
        
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();

        
        $user = $stmt->fetch(PDO::FETCH_OBJ);

        
        if ($user && password_verify($password, $user->password)) {
            
            // Verificar estatus de cuenta operativa
            if ((int)$user->is_active === 0) {
                $_SESSION['login_error'] = "Esta cuenta ha sido desactivada. Contacte al administrador.";
                header("Location: ../../index.php");
                exit();
            }

            
            session_regenerate_id(true);

           
            $_SESSION['user_id'] = $user->id;
            
            
            $_SESSION['user_nombre'] = trim($user->first_name . ' ' . $user->paternal_last_name);
            
            $_SESSION['role'] = $user->role;     
            $_SESSION['user_logged'] = true;

            
            header("Location: ../../views/dashboard.php");
            exit();
            
        } else {
            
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
    
    header("Location: ../../index.php");
    exit();
}