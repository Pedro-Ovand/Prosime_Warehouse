<?php
// 1. Forzar el inicio de sesión desde la línea 1 para evitar el error de $_SESSION
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../../includes/session_check.php';
require_once '../../config/database.php';

// Evitar acceso directo por URL (Solo POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../../views/ventanilla.php");
    exit();
}

// 2. Recolección segura (Evitamos FILTER_SANITIZE_STRING por compatibilidad con PHP 8.1+)
$tipo_operacion = isset($_POST['tipo_operacion']) ? htmlspecialchars(trim($_POST['tipo_operacion'])) : 'PRESTAMO';
$employee_id = filter_input(INPUT_POST, 'employee_id', FILTER_VALIDATE_INT);
$item_id = filter_input(INPUT_POST, 'item_id', FILTER_VALIDATE_INT);
$cantidad = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT) ?: 1;
$proyecto_id = filter_input(INPUT_POST, 'proyecto_id', FILTER_VALIDATE_INT);
$notas = isset($_POST['notas']) ? htmlspecialchars(trim($_POST['notas'])) : '';

// 🛡️ SEGURIDAD EXTRA: Si es consumible, forzamos la fecha a NULL aunque el HTML envíe algo
if ($tipo_operacion === 'CONSUMIBLE') {
    $expected_date = null;
} else {
    $expected_date = !empty($_POST['expected_return_date']) ? $_POST['expected_return_date'] : null;
}

// ID del Almacenista (Protegido por si la sesión llega a fallar)
$user_id = $_SESSION['user_id'] ?? 1;

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    // 3. INICIO DE TRANSACCIÓN SEGURA (Todo o Nada)
    $conn->beginTransaction();

    // -- A. Bloqueo y Verificación de Stock --
    $stmtItem = $conn->prepare("SELECT current_stock FROM items WHERE id = ? FOR UPDATE");
    $stmtItem->execute([$item_id]);
    $item = $stmtItem->fetch(PDO::FETCH_ASSOC);

    if (!$item || $item['current_stock'] < $cantidad) {
        throw new Exception("Stock insuficiente. Hay {$item['current_stock']} disponibles, pero intentas sacar {$cantidad}.");
    }

    // -- B. Descuento de Inventario --
    $stmtUpdateStock = $conn->prepare("UPDATE items SET current_stock = current_stock - ? WHERE id = ?");
    $stmtUpdateStock->execute([$cantidad, $item_id]);

    // -- C. Lógica de Reglas de Negocio (Mapeo Oficial de Estados) --
    // Traducimos la selección del usuario a la nomenclatura exacta de tu base de datos
    $tool_status = ($tipo_operacion === 'PRESTAMO') ? 'RETENIDO' : 'CONSUMIDO';
    $trans_type = ($tipo_operacion === 'PRESTAMO') ? 'PRESTAMO_HERRAMIENTA' : 'CONSUMO_DIRECTO';

    // -- D. Registro en Bitácora (Transactions) --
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
        $trans_type, // Aquí inyecta 'PRESTAMO_HERRAMIENTA' o 'CONSUMO_DIRECTO'
        $tool_status, 
        $expected_date, 
        $notas
    ]);

    // 4. CONFIRMAR CAMBIOS EN LA BASE DE DATOS
    $conn->commit();

    // 5. Éxito: Guardar mensaje en sesión y redirigir
    $_SESSION['mensaje_exito'] = "Salida registrada correctamente.";
    header("Location: ../../views/dashboard.php");
    exit();

} catch (Exception $e) {
    // Si falla, revertimos TODO
    if (isset($conn)) {
        $conn->rollBack();
    }
    error_log("Error en procesar_salida: " . $e->getMessage());
    
    $_SESSION['mensaje_error'] = "Error al procesar: " . $e->getMessage();
    header("Location: ../../views/ventanilla.php");
    exit();
}