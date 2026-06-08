<?php
// 1. Inicialización y Seguridad
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once '../../includes/session_check.php';
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../../views/devolver.php");
    exit();
}

// 2. Recolección de Datos
$transaction_id = filter_input(INPUT_POST, 'transaction_id', FILTER_VALIDATE_INT);
$item_id = filter_input(INPUT_POST, 'item_id', FILTER_VALIDATE_INT);
$employee_id = filter_input(INPUT_POST, 'employee_id', FILTER_VALIDATE_INT);
$cantidad_devuelta = filter_input(INPUT_POST, 'cantidad_devuelta', FILTER_VALIDATE_INT);

$user_id = $_SESSION['user_id'] ?? 1;

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    // 3. INICIO DE TRANSACCIÓN (Blindaje de Datos)
    $conn->beginTransaction();

    // -- A. Verificamos la transacción original y la bloqueamos --
    $stmtTx = $conn->prepare("SELECT quantity FROM transactions WHERE id = ? FOR UPDATE");
    $stmtTx->execute([$transaction_id]);
    $txOriginal = $stmtTx->fetch(PDO::FETCH_ASSOC);

    if (!$txOriginal || $cantidad_devuelta > $txOriginal['quantity']) {
        throw new Exception("Error en las cantidades. Intentas devolver más de lo que se prestó.");
    }

    // -- B. Regresamos el stock físico al almacén --
    $stmtUpdateStock = $conn->prepare("UPDATE items SET current_stock = current_stock + ? WHERE id = ?");
    $stmtUpdateStock->execute([$cantidad_devuelta, $item_id]);

    // -- C. Actualizamos la Deuda Original --
    if ($cantidad_devuelta == $txOriginal['quantity']) {
        // Devolvió todo: Cerramos la transacción original
        $stmtUpdateTx = $conn->prepare("UPDATE transactions SET tool_status = 'DEVUELTO' WHERE id = ?");
        $stmtUpdateTx->execute([$transaction_id]);
    } else {
        // Devolución parcial: Solo restamos lo que trajo, la deuda sigue abierta por el resto
        $stmtUpdateTx = $conn->prepare("UPDATE transactions SET quantity = quantity - ? WHERE id = ?");
        $stmtUpdateTx->execute([$cantidad_devuelta, $transaction_id]);
    }

    // -- D. Creamos un nuevo registro de Auditoría (La Devolución) --
    // Usamos tu nomenclatura oficial: 'DEVOLUCION_HERRAMIENTA'
    $stmtInsertLog = $conn->prepare("
        INSERT INTO transactions 
        (item_id, user_id, employee_id, quantity, transaction_type, tool_status, notes) 
        VALUES (?, ?, ?, ?, 'DEVOLUCION_HERRAMIENTA', 'DISPONIBLE', 'Retorno a almacén')
    ");
    $stmtInsertLog->execute([$item_id, $user_id, $employee_id, $cantidad_devuelta]);

    // 4. CONFIRMAR TRANSACCIÓN
    $conn->commit();

    // 5. Éxito: Redirigir
    $_SESSION['mensaje_exito'] = "Herramienta(s) devuelta(s) y stock actualizado.";
    header("Location: ../../views/dashboard.php");
    exit();

} catch (Exception $e) {
    if (isset($conn)) { $conn->rollBack(); }
    
    $_SESSION['mensaje_error'] = $e->getMessage();
    header("Location: ../../views/devolver.php");
    exit();
}