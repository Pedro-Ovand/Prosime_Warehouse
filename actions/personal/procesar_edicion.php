<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); } // CRÍTICO: Iniciar sesión primero
require_once '../includes/header.php'; 
require_once '../config/database.php'; 

$empleados = [];
$usuarios = [];
$error_db = null;

// Limpiamos el rol desde el servidor para evitar errores de espacios o minúsculas
$rol_actual = strtoupper(trim($_SESSION['role'] ?? 'ALMACENISTA'));

$tipo_alta = filter_input(INPUT_POST, 'tipo_alta', FILTER_SANITIZE_STRING);
$id = filter_input(INPUT_POST, 'registro_id', FILTER_VALIDATE_INT);

try {
    if (!$id) throw new Exception("ID de registro no válido.");

    $db = new Database();
    $conn = $db->getConnection();
    
    // Limpieza a prueba de fallos del rol de la sesión
    $rol_sesion = strtoupper(trim($_SESSION['role'] ?? ''));
    
    if ($tipo_alta === 'EMPLEADO') {
        // --- 1. ACTUALIZAR EMPLEADO ---
        $nombre  = htmlspecialchars(trim($_POST['first_name']));
        $paterno = htmlspecialchars(trim($_POST['paternal_last_name']));
        $materno = htmlspecialchars(trim($_POST['maternal_last_name']));
        $puesto  = htmlspecialchars(trim($_POST['position']));
        
        $is_active = ($_POST['status_emp'] === 'ACTIVO') ? 1 : 0;

        if (empty($nombre) || empty($paterno) || empty($materno)) {
            throw new Exception("El nombre, apellido paterno y materno son obligatorios.");
        }

        $query = "UPDATE employees SET first_name = ?, paternal_last_name = ?, maternal_last_name = ?, position = ?, is_active = ? WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->execute([$nombre, $paterno, $materno, $puesto, $is_active, $id]);

        $_SESSION['mensaje_exito'] = "Empleado {$nombre} actualizado correctamente.";

    } else if ($tipo_alta === 'USUARIO') {
        // --- BLINDAJE INFESTABLE DE ROL ---
        if ($rol_sesion !== 'ADMIN') {
            throw new Exception("Acceso denegado: Se requieren privilegios de Administrador.");
        }

        // --- 2. ACTUALIZAR USUARIO ---
        $email = htmlspecialchars(trim($_POST['username'])); 
        $rol = filter_input(INPUT_POST, 'role', FILTER_SANITIZE_STRING);
        $password_plano = trim($_POST['password']); 
        
        $is_active = ($_POST['status_usu'] === 'ACTIVO') ? 1 : 0;

        if (empty($email)) {
            throw new Exception("El correo/usuario no puede estar vacío.");
        }

        if (!empty($password_plano)) {
            if (strlen($password_plano) < 6) {
                throw new Exception("La nueva contraseña debe tener al menos 6 caracteres.");
            }
            $pass_hash = password_hash($password_plano, PASSWORD_DEFAULT);
            $query = "UPDATE users SET email = ?, role = ?, is_active = ?, password = ? WHERE id = ?";
            $stmt = $conn->prepare($query);
            $stmt->execute([$email, $rol, $is_active, $pass_hash, $id]);
        } else {
            $query = "UPDATE users SET email = ?, role = ?, is_active = ? WHERE id = ?";
            $stmt = $conn->prepare($query);
            $stmt->execute([$email, $rol, $is_active, $id]);
        }

        $_SESSION['mensaje_exito'] = "Usuario actualizado correctamente.";
    }

    header("Location: ../../views/personal.php");
    exit();

} catch (PDOException $e) {
    error_log("Error BD al editar: " . $e->getMessage());
    $_SESSION['mensaje_error'] = "Error de base de datos al actualizar. Contacte al administrador.";
    header("Location: ../../views/personal.php");
    exit();
} catch (Exception $e) {
    $_SESSION['mensaje_error'] = $e->getMessage();
    header("Location: ../../views/personal.php");
    exit();
}