<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once '../../config/database.php';

// Validar que solo entre por POST e id válido
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../../views/proyectos.php");
    exit();
}

$id = filter_input(INPUT_POST, 'project_id', FILTER_VALIDATE_INT);
$name = isset($_POST['project_name']) ? strtoupper(htmlspecialchars(trim($_POST['project_name']))) : '';
$location = isset($_POST['client_or_location']) ? strtoupper(htmlspecialchars(trim($_POST['client_or_location']))) : null;
$status = isset($_POST['status']) ? strtoupper(trim($_POST['status'])) : 'ACTIVO';

if (empty($id) || empty($name)) {
    $_SESSION['mensaje_error'] = "Error: Parámetros del proyecto incompletos.";
    header("Location: ../../views/proyectos.php");
    exit();
}

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    $stmt = $conn->prepare("UPDATE projects SET project_name = ?, client_or_location = ?, status = ? WHERE id = ?");
    $stmt->execute([$name, $location, $status, $id]);
    
    $_SESSION['mensaje_exito'] = "Configuración del proyecto actualizada correctamente.";
} catch (PDOException $e) {
    error_log("Error al editar proyecto ID {$id}: " . $e->getMessage());
    $_SESSION['mensaje_error'] = "Error interno en el sistema al guardar cambios.";
}

header("Location: ../../views/proyectos.php");
exit();