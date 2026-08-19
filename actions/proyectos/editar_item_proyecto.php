<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once '../../includes/session_check.php';
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../../views/proyectos.php");
    exit();
}

$project_id = filter_input(INPUT_POST, 'project_id', FILTER_VALIDATE_INT);
$item_id = filter_input(INPUT_POST, 'item_id', FILTER_VALIDATE_INT);

if (!$project_id || !$item_id) {
    $_SESSION['mensaje_error'] = "Error: Faltan identificadores de registro.";
    header("Location: ../../views/proyectos.php");
    exit();
}

try {
    // Recolectar datos
    $description = isset($_POST['description']) ? htmlspecialchars(trim($_POST['description'])) : '';
    $type = isset($_POST['type']) ? trim($_POST['type']) : 'INVENTARIO GENERAL';
    $unit = isset($_POST['unit_of_measure']) ? trim($_POST['unit_of_measure']) : 'PZA';
    $location = isset($_POST['location']) ? htmlspecialchars(trim($_POST['location'])) : '';
    
    // Ficha técnica (Nuevos campos)
    $brand = !empty($_POST['brand']) ? strtoupper(htmlspecialchars(trim($_POST['brand']))) : null;
    $model = !empty($_POST['model']) ? strtoupper(htmlspecialchars(trim($_POST['model']))) : null;
    $serial = !empty($_POST['serial_number']) ? strtoupper(htmlspecialchars(trim($_POST['serial_number']))) : null;
    $specs = !empty($_POST['technical_specs']) ? htmlspecialchars(trim($_POST['technical_specs'])) : null;
    $po = !empty($_POST['purchase_order']) ? strtoupper(htmlspecialchars(trim($_POST['purchase_order']))) : null;
    $supplier = !empty($_POST['supplier']) ? htmlspecialchars(trim($_POST['supplier'])) : null;

    // Números
    $price = filter_input(INPUT_POST, 'unit_price', FILTER_VALIDATE_FLOAT) ?: 0.00;
    $current = filter_input(INPUT_POST, 'current_stock', FILTER_VALIDATE_FLOAT) ?: 0.00;
    $min = filter_input(INPUT_POST, 'minimum_stock', FILTER_VALIDATE_FLOAT) ?: 0.00;

    $db = new Database();
    $conn = $db->getConnection();

    $stmt = $conn->prepare("
        UPDATE project_items 
        SET description = ?, type = ?, unit_of_measure = ?, location = ?,
            brand = ?, model = ?, serial_number = ?, technical_specs = ?, purchase_order = ?, supplier = ?,
            unit_price = ?, current_stock = ?, minimum_stock = ?
        WHERE id = ? AND project_id = ?
    ");
    
    $stmt->execute([
        $description, $type, $unit, $location, 
        $brand, $model, $serial, $specs, $po, $supplier,
        $price, $current, $min, 
        $item_id, $project_id
    ]);

    $_SESSION['mensaje_exito'] = "Características del material actualizadas correctamente.";

} catch (Exception $e) {
    error_log("Error al editar item proyecto: " . $e->getMessage());
    $_SESSION['mensaje_error'] = "Error interno al guardar cambios.";
}

header("Location: ../../views/proyecto_panel.php?id=" . $project_id);
exit();