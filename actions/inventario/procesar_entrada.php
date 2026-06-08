<?php
// 1. Inicialización y Seguridad
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once '../../includes/session_check.php';
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../../views/entrada.php");
    exit();
}

// 2. Recolección de Datos Comunes
$modo_formulario = filter_input(INPUT_POST, 'modo_formulario', FILTER_SANITIZE_STRING) ?: 'EXISTENTE';
$cantidad_ingreso = filter_input(INPUT_POST, 'cantidad_ingreso', FILTER_VALIDATE_INT) ?: 1;
$proveedor_notas = isset($_POST['proveedor_notas']) ? htmlspecialchars(trim($_POST['proveedor_notas'])) : '';
$user_id = $_SESSION['user_id'] ?? 1;

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    // 3. INICIO DE TRANSACCIÓN (Blindaje de Datos)
    $conn->beginTransaction();

    $item_id_final = null;

    // =========================================================
    // FLUJO A: ACTUALIZAR STOCK EXISTENTE
    // =========================================================
    if ($modo_formulario === 'EXISTENTE') {
        $item_id_existente = filter_input(INPUT_POST, 'item_id_existente', FILTER_VALIDATE_INT);
        
        if (!$item_id_existente) {
            throw new Exception("Debe seleccionar un material del catálogo.");
        }

        // Sumamos la cantidad al stock actual
        $stmtUpdate = $conn->prepare("UPDATE items SET current_stock = current_stock + ? WHERE id = ?");
        $stmtUpdate->execute([$cantidad_ingreso, $item_id_existente]);
        
        $item_id_final = $item_id_existente;

    // =========================================================
    // FLUJO B: CREAR NUEVO ARTÍCULO
    // =========================================================
    } else if ($modo_formulario === 'NUEVO') {
        $sku = isset($_POST['nuevo_sku']) ? strtoupper(htmlspecialchars(trim($_POST['nuevo_sku']))) : '';
        $descripcion = isset($_POST['nueva_descripcion']) ? htmlspecialchars(trim($_POST['nueva_descripcion'])) : '';
        $tipo = filter_input(INPUT_POST, 'nuevo_tipo', FILTER_SANITIZE_STRING);
        $unidad = filter_input(INPUT_POST, 'nueva_unidad', FILTER_SANITIZE_STRING);
        $minimo = filter_input(INPUT_POST, 'nuevo_minimo', FILTER_VALIDATE_INT) ?: 0;
        $ubicacion = isset($_POST['nueva_ubicacion']) ? htmlspecialchars(trim($_POST['nueva_ubicacion'])) : '';

        if (empty($sku) || empty($descripcion) || empty($tipo) || empty($unidad)) {
            throw new Exception("Faltan campos obligatorios para registrar un nuevo artículo.");
        }

        // Insertamos el nuevo artículo con el stock inicial proporcionado
        $stmtInsertItem = $conn->prepare("
            INSERT INTO items (sku, description, type, unit_of_measure, current_stock, minimum_stock, location) 
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmtInsertItem->execute([$sku, $descripcion, $tipo, $unidad, $cantidad_ingreso, $minimo, $ubicacion]);
        
        // Recuperamos el ID que MySQL le acaba de asignar al nuevo material
        $item_id_final = $conn->lastInsertId();
    }

    // =========================================================
    // 4. REGISTRO EN BITÁCORA (Auditoría)
    // =========================================================
    $stmtInsertTx = $conn->prepare("
        INSERT INTO transactions 
        (item_id, user_id, quantity, transaction_type, tool_status, notes) 
        VALUES (?, ?, ?, 'ENTRADA_PROVEEDOR', 'DISPONIBLE', ?)
    ");
    // Nota: Dejamos employee_id y project_id como NULL porque esto es un ingreso al almacén, no una salida a obra.
    $stmtInsertTx->execute([$item_id_final, $user_id, $cantidad_ingreso, $proveedor_notas]);

    // 5. CONFIRMAR TRANSACCIÓN
    $conn->commit();

    // 6. Redirección de Éxito
    $_SESSION['mensaje_exito'] = $modo_formulario === 'NUEVO' 
        ? "Nuevo material registrado e ingresado al inventario." 
        : "Stock actualizado correctamente.";
        
    header("Location: ../../views/dashboard.php");
    exit();

} catch (PDOException $e) {
    if (isset($conn)) { $conn->rollBack(); }
    
    // PM ALERT: Riesgo mitigado de SKUs duplicados
    if ($e->getCode() == 23000) { 
        $_SESSION['mensaje_error'] = "Error: El Código o SKU ingresado ya existe en la base de datos.";
    } else {
        $_SESSION['mensaje_error'] = "Error de base de datos: " . $e->getMessage();
    }
    
    header("Location: ../../views/entrada.php");
    exit();
} catch (Exception $e) {
    if (isset($conn)) { $conn->rollBack(); }
    $_SESSION['mensaje_error'] = $e->getMessage();
    header("Location: ../../views/entrada.php");
    exit();
}