<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once '../../includes/session_check.php';
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../../views/entrada.php");
    exit();
}

$rol_actual = strtoupper(trim($_SESSION['role'] ?? 'ALMACENISTA'));
$es_admin = ($rol_actual === 'ADMIN');

$modo_formulario = filter_input(INPUT_POST, 'modo_formulario', FILTER_SANITIZE_STRING) ?: 'EXISTENTE';

$cantidad_ingreso = filter_input(INPUT_POST, 'cantidad_ingreso', FILTER_VALIDATE_FLOAT) ?: 0;
$proveedor_notas = isset($_POST['proveedor_notas']) ? htmlspecialchars(trim($_POST['proveedor_notas'])) : 'N/A';
$user_id = $_SESSION['user_id'] ?? 1;

try {
    if ($cantidad_ingreso == 0) {
        throw new Exception("La cantidad ingresada no puede ser cero.");
    }

    $db = new Database();
    $conn = $db->getConnection();
    
    $conn->beginTransaction();

    $item_id_final = null;
    $tipo_transaccion_historial = 'ENTRADA_PROVEEDOR';

    if ($modo_formulario === 'EXISTENTE' || $modo_formulario === 'AJUSTE') {
        $item_id_existente = filter_input(INPUT_POST, 'item_id_existente', FILTER_VALIDATE_INT);
        
        if (!$item_id_existente) {
            throw new Exception("Debe seleccionar un material del catálogo.");
        }

        if ($modo_formulario === 'EXISTENTE' && $cantidad_ingreso < 0) {
            throw new Exception("No puedes ingresar una cantidad negativa en un ingreso de proveedor. Utiliza el módulo de Ajuste.");
        }

        if ($modo_formulario === 'AJUSTE') {
            $tipo_transaccion_historial = $es_admin ? 'AJUSTE_INVENTARIO' : 'AJUSTE_CORRECCION';
        }

        $stmtUpdate = $conn->prepare("UPDATE items SET current_stock = current_stock + ? WHERE id = ?");
        $stmtUpdate->execute([$cantidad_ingreso, $item_id_existente]);
        
        $item_id_final = $item_id_existente;

    } else if ($modo_formulario === 'NUEVO') {
        
        $sku = isset($_POST['nuevo_sku']) ? strtoupper(htmlspecialchars(trim($_POST['nuevo_sku']))) : '';
        $descripcion = isset($_POST['nueva_descripcion']) ? htmlspecialchars(trim($_POST['nueva_descripcion'])) : '';
        $tipo = filter_input(INPUT_POST, 'nuevo_tipo', FILTER_SANITIZE_STRING);
        $unidad = filter_input(INPUT_POST, 'nueva_unidad', FILTER_SANITIZE_STRING);
        
        $brand = !empty($_POST['nueva_marca']) ? strtoupper(htmlspecialchars(trim($_POST['nueva_marca']))) : null;
        $model = !empty($_POST['nuevo_modelo']) ? strtoupper(htmlspecialchars(trim($_POST['nuevo_modelo']))) : null;
        $serial_number = !empty($_POST['nuevo_n_serie']) ? strtoupper(htmlspecialchars(trim($_POST['nuevo_n_serie']))) : null;
        $technical_specs = !empty($_POST['nuevas_specs']) ? htmlspecialchars(trim($_POST['nuevas_specs'])) : null;
        $purchase_order = !empty($_POST['nueva_oc']) ? strtoupper(htmlspecialchars(trim($_POST['nueva_oc']))) : null;
        $supplier = !empty($_POST['nuevo_proveedor_fijo']) ? htmlspecialchars(trim($_POST['nuevo_proveedor_fijo'])) : null;
        
        $minimo = filter_input(INPUT_POST, 'nuevo_minimo', FILTER_VALIDATE_FLOAT) ?: 0;
        $precio = filter_input(INPUT_POST, 'nuevo_precio', FILTER_VALIDATE_FLOAT) ?: 0.00;
        $ubicacion = isset($_POST['nueva_ubicacion']) ? htmlspecialchars(trim($_POST['nueva_ubicacion'])) : '';

        if (empty($sku) || empty($descripcion) || empty($tipo) || empty($unidad)) {
            throw new Exception("Faltan campos obligatorios para registrar un nuevo artículo.");
        }

        if ($cantidad_ingreso < 0) {
            throw new Exception("El stock inicial de un nuevo material no puede ser negativo.");
        }

        $stmtInsertItem = $conn->prepare("
            INSERT INTO items (
                sku, description, type, unit_of_measure, 
                brand, model, serial_number, technical_specs, purchase_order, supplier,
                unit_price, current_stock, minimum_stock, location
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmtInsertItem->execute([
            $sku, 
            $descripcion, 
            $tipo, 
            $unidad, 
            $brand, 
            $model, 
            $serial_number, 
            $technical_specs, 
            $purchase_order, 
            $supplier, 
            $precio, 
            $cantidad_ingreso, 
            $minimo, 
            $ubicacion
        ]);
        
        $item_id_final = $conn->lastInsertId();
    }

    $stmtInsertTx = $conn->prepare("
        INSERT INTO transactions 
        (item_id, user_id, quantity, transaction_type, tool_status, notes) 
        VALUES (?, ?, ?, ?, 'DISPONIBLE', ?)
    ");
    $stmtInsertTx->execute([$item_id_final, $user_id, $cantidad_ingreso, $tipo_transaccion_historial, $proveedor_notas]);

    $conn->commit();

    if ($modo_formulario === 'NUEVO') {
        $_SESSION['mensaje_exito'] = "Nuevo material registrado con éxito en el catálogo.";
    } elseif ($modo_formulario === 'AJUSTE') {
        $_SESSION['mensaje_exito'] = "Ajuste de inventario aplicado y guardado en la bitácora.";
    } else {
        $_SESSION['mensaje_exito'] = "Stock actualizado correctamente.";
    }
        
    header("Location: ../../views/entrada.php");
    exit();

} catch (PDOException $e) {
    if (isset($conn)) { $conn->rollBack(); }
    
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