<?php
// 1. Inicialización y Seguridad
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once '../../includes/session_check.php';
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../../views/personal.php");
    exit();
}

$tipo_alta = filter_input(INPUT_POST, 'tipo_alta', FILTER_SANITIZE_STRING);

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    // Convertimos a mayúsculas y limpiamos espacios para evitar bloqueos falsos
    $rol_sesion = strtoupper(trim($_SESSION['role'] ?? ''));

    if ($tipo_alta === 'EMPLEADO') {
        // --- LÓGICA DE ALTA DE EMPLEADO (Alineada a tu DB real) ---
        $nombre  = htmlspecialchars(trim($_POST['first_name']));
        $paterno = htmlspecialchars(trim($_POST['paternal_last_name']));
        $materno = htmlspecialchars(trim($_POST['maternal_last_name']));
        $puesto  = htmlspecialchars(trim($_POST['position']));

        if (empty($nombre) || empty($paterno) || empty($materno)) {
            throw new Exception("El nombre, apellido paterno y materno son obligatorios.");
        }

        // Insertamos usando tus columnas reales: maternal_last_name, position e is_active
        $stmt = $conn->prepare("INSERT INTO employees (first_name, paternal_last_name, maternal_last_name, position, is_active) VALUES (?, ?, ?, ?, 1)");
        $stmt->execute([$nombre, $paterno, $materno, $puesto]);

        $_SESSION['mensaje_exito'] = "Empleado {$nombre} {$paterno} registrado correctamente.";

    } else if ($tipo_alta === 'USUARIO') {
        // --- BLINDAJE INFESTABLE DE ROL ---
        if ($rol_sesion !== 'ADMIN') {
            throw new Exception("Acceso denegado: Se requieren privilegios de Administrador.");
        }

        // --- LÓGICA DE ALTA DE USUARIO ---
        $usuario = htmlspecialchars(trim($_POST['username'])); // Viene del input 'username'
        $password_plano = trim($_POST['password']);
        $rol = filter_input(INPUT_POST, 'role', FILTER_SANITIZE_STRING);

        if (empty($usuario) || empty($password_plano)) {
            throw new Exception("El correo de usuario y la contraseña son obligatorios.");
        }

        if (strlen($password_plano) < 6) {
            throw new Exception("Por seguridad, la contraseña debe tener al menos 6 caracteres.");
        }

        // Tu columna real se llama 'email', verificamos ahí
        $stmtCheck = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmtCheck->execute([$usuario]);
        if ($stmtCheck->rowCount() > 0) {
            throw new Exception("El correo '{$usuario}' ya está registrado. Elija otro.");
        }

        $password_encriptado = password_hash($password_plano, PASSWORD_DEFAULT);

        // Tu tabla real usa las columnas 'email' e 'is_active'
        $stmtUser = $conn->prepare("INSERT INTO users (email, password, role, is_active) VALUES (?, ?, ?, 1)");
        $stmtUser->execute([$usuario, $password_encriptado, $rol]);

        $_SESSION['mensaje_exito'] = "Usuario '{$usuario}' creado con éxito.";
    }

    header("Location: ../../views/personal.php");
    exit();

} catch (PDOException $e) {
    error_log("Error de BD en procesar_alta: " . $e->getMessage());
    $_SESSION['mensaje_error'] = "Error interno de base de datos al guardar.";
    header("Location: ../../views/personal.php");
    exit();
} catch (Exception $e) {
    $_SESSION['mensaje_error'] = $e->getMessage();
    header("Location: ../../views/personal.php");
    exit();
}