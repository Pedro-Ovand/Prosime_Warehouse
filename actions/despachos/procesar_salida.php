<?php
// 1. Forzar el inicio de sesión desde la línea 1
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../../includes/session_check.php';
require_once '../../config/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Acceso denegado']);
    exit();
}

$employee_id = filter_input(INPUT_POST, 'employee_id', FILTER_VALIDATE_INT);
$item_id = filter_input(INPUT_POST, 'item_id', FILTER_VALIDATE_INT);
$cantidad = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_FLOAT) ?: 1; // Soporta decimales (KG/MTS)
$proyecto_id = !empty($_POST['proyecto_id']) ? filter_input(INPUT_POST, 'proyecto_id', FILTER_VALIDATE_INT) : null;
$notas = isset($_POST['notas']) ? htmlspecialchars(trim($_POST['notas'])) : '';
$fecha_enviada = !empty($_POST['expected_return_date']) ? $_POST['expected_return_date'] : null;

$user_id = $_SESSION['user_id'] ?? 1;

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    $conn->beginTransaction();

    // 🌟 MAGIA: Traemos el stock actual Y EL TIPO DE MATERIAL desde el catálogo maestro
    $stmtItem = $conn->prepare("SELECT current_stock, type FROM items WHERE id = ? FOR UPDATE");
    $stmtItem->execute([$item_id]);
    $item = $stmtItem->fetch(PDO::FETCH_ASSOC);

    if (!$item || $item['current_stock'] < $cantidad) {
        $stockActual = $item ? $item['current_stock'] : 0;
        
        echo json_encode([
            'success' => false, 
            'error_type' => 'STOCK_INSUFFICIENT',
            'available' => $stockActual,
            'requested' => $cantidad
        ]);
        
        $conn->rollBack();
        exit(); 
    }

    // 💡 Lógica Automática (Reglas de Negocio)
    $tipo_bd = strtoupper($item['type']);
    // Si la categoría contiene la palabra "CONSUMIBLE", lo descontamos de por vida.
    $es_consumible = (strpos($tipo_bd, 'CONSUMIBLE') !== false); 

    if ($es_consumible) {
        $tool_status = 'CONSUMIDO';
        $trans_type = 'CONSUMO_DIRECTO';
        $expected_date = null; // Destruimos la fecha por seguridad
    } else {
        $tool_status = 'RETENIDO';
        $trans_type = 'PRESTAMO_HERRAMIENTA';
        $expected_date = $fecha_enviada;
    }

    // Descuento de Inventario
    $stmtUpdateStock = $conn->prepare("UPDATE items SET current_stock = current_stock - ? WHERE id = ?");
    $stmtUpdateStock->execute([$cantidad, $item_id]);

    // Registro en Bitácora (Transactions)
    $stmtInsertTx = $conn->prepare("
        INSERT INTO transactions 
        (item_id, user_id, employee_id, project_id, quantity, transaction_type, tool_status, expected_return_date, notes) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    
    $stmtInsertTx->execute([
        $item_id, 
        $user_id, 
        $employee_id, 
        $proyecto_id, 
        $cantidad, 
        $trans_type, 
        $tool_status, 
        $expected_date, 
        $notas
    ]);

    $conn->commit();

    $_SESSION['mensaje_exito'] = "Salida registrada correctamente.";
    echo json_encode(['success' => true]);
    exit();

} catch (Exception $e) {
    if (isset($conn)) {
        $conn->rollBack();
    }
    error_log("Error en procesar_salida: " . $e->getMessage());
    echo json_encode(['success' => false, 'error_type' => 'SYSTEM_ERROR', 'message' => $e->getMessage()]);
    exit();
}