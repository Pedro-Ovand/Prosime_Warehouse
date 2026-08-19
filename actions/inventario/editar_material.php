<?php
/**
 * 🛡️ CONTROLADOR DE EDICIÓN DE INVENTARIO
 * Procesa la actualización de datos de un material.
 * Solo accesible mediante POST y exclusivamente para roles autorizados.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../../config/database.php';

// 1. REGLA DE SEGURIDAD (RBAC): ¿Tiene permisos para editar?
$rol_actual = strtoupper(trim($_SESSION['role'] ?? 'VISUALIZADOR'));
if (!isset($_SESSION['user_logged']) || $rol_actual === 'VISUALIZADOR') {
    $_SESSION['inventario_error'] = "Acceso denegado. Se detectó un intento de vulneración de permisos.";
    header("Location: ../../views/inventario.php");
    exit();
}

// 2. Verificamos que la petición sea POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 3. Recepción y Sanitización de Datos (Datos Obligatorios)
    $item_id       = filter_input(INPUT_POST, 'edit_item_id', FILTER_VALIDATE_INT);
    $description   = trim(filter_input(INPUT_POST, 'edit_description', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
    $type          = trim(filter_input(INPUT_POST, 'edit_type', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
    $location      = trim(filter_input(INPUT_POST, 'edit_location', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
    $unit          = trim(filter_input(INPUT_POST, 'edit_unit', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
    
    // Recepción de Ficha Técnica de Maquinaria (Opcionales)
    $brand         = !empty($_POST['edit_brand']) ? strtoupper(trim(filter_input(INPUT_POST, 'edit_brand', FILTER_SANITIZE_FULL_SPECIAL_CHARS))) : null;
    $model         = !empty($_POST['edit_model']) ? strtoupper(trim(filter_input(INPUT_POST, 'edit_model', FILTER_SANITIZE_FULL_SPECIAL_CHARS))) : null;
    $serial_number = !empty($_POST['edit_serial']) ? strtoupper(trim(filter_input(INPUT_POST, 'edit_serial', FILTER_SANITIZE_FULL_SPECIAL_CHARS))) : null;
    $tech_specs    = !empty($_POST['edit_specs']) ? trim(filter_input(INPUT_POST, 'edit_specs', FILTER_SANITIZE_FULL_SPECIAL_CHARS)) : null;
    $purchase_ord  = !empty($_POST['edit_po']) ? strtoupper(trim(filter_input(INPUT_POST, 'edit_po', FILTER_SANITIZE_FULL_SPECIAL_CHARS))) : null;
    $supplier      = !empty($_POST['edit_supplier']) ? trim(filter_input(INPUT_POST, 'edit_supplier', FILTER_SANITIZE_FULL_SPECIAL_CHARS)) : null;

    // Números Financieros y de Stock
    $unit_price    = filter_input(INPUT_POST, 'edit_unit_price', FILTER_VALIDATE_FLOAT);
    $current_stock = filter_input(INPUT_POST, 'edit_current_stock', FILTER_VALIDATE_FLOAT);
    $min_stock     = filter_input(INPUT_POST, 'edit_min_stock', FILTER_VALIDATE_FLOAT);

    // Si el usuario deja la ubicación vacía, le ponemos "N/A" por defecto
    if (empty($location)) {
        $location = 'N/A';
    }
    if ($unit_price === false) $unit_price = 0.00;

    // Validación de campos estrictamente obligatorios
    if (!$item_id || empty($description) || empty($type) || empty($unit) || $current_stock === false || $min_stock === false) {
        $_SESSION['inventario_error'] = "Error de validación: Faltan datos obligatorios o el formato es incorrecto.";
        header("Location: ../../views/inventario.php");
        exit();
    }

    try {
        $dbConfig = new Database();
        $conn = $dbConfig->getConnection();

        // 4. Sentencia Preparada (UPDATE con TODAS las columnas)
        // Ojo: Nunca actualizamos el SKU por reglas estrictas de auditoría
        $query = "UPDATE items SET 
                    description = :description,
                    type = :type,
                    location = :location,
                    unit_of_measure = :unit,
                    brand = :brand,
                    model = :model,
                    serial_number = :serial_number,
                    technical_specs = :tech_specs,
                    purchase_order = :purchase_ord,
                    supplier = :supplier,
                    unit_price = :unit_price,
                    current_stock = :current_stock,
                    minimum_stock = :min_stock
                  WHERE id = :id";
                  
        $stmt = $conn->prepare($query);
        
        $stmt->bindParam(':description', $description, PDO::PARAM_STR);
        $stmt->bindParam(':type', $type, PDO::PARAM_STR);
        $stmt->bindParam(':location', $location, PDO::PARAM_STR);
        $stmt->bindParam(':unit', $unit, PDO::PARAM_STR);
        
        // Parámetros de maquinaria
        $stmt->bindParam(':brand', $brand, PDO::PARAM_STR);
        $stmt->bindParam(':model', $model, PDO::PARAM_STR);
        $stmt->bindParam(':serial_number', $serial_number, PDO::PARAM_STR);
        $stmt->bindParam(':tech_specs', $tech_specs, PDO::PARAM_STR);
        $stmt->bindParam(':purchase_ord', $purchase_ord, PDO::PARAM_STR);
        $stmt->bindParam(':supplier', $supplier, PDO::PARAM_STR);
        
        // Números
        $stmt->bindParam(':unit_price', $unit_price, PDO::PARAM_STR);
        $stmt->bindParam(':current_stock', $current_stock, PDO::PARAM_STR); 
        $stmt->bindParam(':min_stock', $min_stock, PDO::PARAM_STR);
        
        // Identificador
        $stmt->bindParam(':id', $item_id, PDO::PARAM_INT);

        $stmt->execute();

        // 5. Verificamos si realmente se cambió algo
        if ($stmt->rowCount() > 0) {
            $_SESSION['inventario_success'] = "El material y su ficha técnica fueron actualizados exitosamente.";
        } else {
            $_SESSION['inventario_success'] = "No se detectaron cambios en el material.";
        }

    } catch (PDOException $e) {
        error_log("Error crítico actualizando material ID {$item_id}: " . $e->getMessage());
        $_SESSION['inventario_error'] = "Ocurrió un error interno en el servidor al intentar guardar los cambios.";
    }
} else {
    $_SESSION['inventario_error'] = "Método de solicitud no permitido.";
}

// 6. Devolvemos al usuario a la pantalla de inventario
header("Location: ../../views/inventario.php");
exit();