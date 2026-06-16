<?php
/**
 * 🛡️ CONTROLADOR DE EDICIÓN DE INVENTARIO
 * Procesa la actualización de datos de un material.
 * Solo accesible mediante POST y exclusivamente para Administradores.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../../config/database.php';

// 1. REGLA DE SEGURIDAD (RBAC): ¿Es Administrador?
if (!isset($_SESSION['user_logged']) || strtoupper(trim($_SESSION['role'] ?? '')) !== 'ADMIN') {
    $_SESSION['inventario_error'] = "Acceso denegado. Se detectó un intento de vulneración de permisos.";
    header("Location: ../../views/inventario.php");
    exit();
}

// 2. Verificamos que la petición sea POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 3. Recepción y Sanitización de Datos
    // Usamos FILTER_SANITIZE_FULL_SPECIAL_CHARS para evitar inyecciones XSS en textos
    $item_id       = filter_input(INPUT_POST, 'edit_item_id', FILTER_VALIDATE_INT);
    $description   = trim(filter_input(INPUT_POST, 'edit_description', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
    $type          = trim(filter_input(INPUT_POST, 'edit_type', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
    $location      = trim(filter_input(INPUT_POST, 'edit_location', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
    $unit          = trim(filter_input(INPUT_POST, 'edit_unit', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
    
    // Los stocks pueden llevar decimales (ej. 1.5 KG), validamos como FLOAT
    $current_stock = filter_input(INPUT_POST, 'edit_current_stock', FILTER_VALIDATE_FLOAT);
    $min_stock     = filter_input(INPUT_POST, 'edit_min_stock', FILTER_VALIDATE_FLOAT);

    // Si el usuario deja la ubicación vacía, le ponemos "N/A" por defecto
    if (empty($location)) {
        $location = 'N/A';
    }

    // Validación de campos obligatorios
    if (!$item_id || empty($description) || empty($type) || empty($unit) || $current_stock === false || $min_stock === false) {
        $_SESSION['inventario_error'] = "Error de validación: Faltan datos obligatorios o el formato es incorrecto.";
        header("Location: ../../views/inventario.php");
        exit();
    }

    try {
        $dbConfig = new Database();
        $conn = $dbConfig->getConnection();

        // 4. Sentencia Preparada (UPDATE)
        // Ojo: Nunca actualizamos el SKU por reglas estrictas de auditoría
        $query = "UPDATE items SET 
                    description = :description,
                    type = :type,
                    location = :location,
                    unit_of_measure = :unit,
                    current_stock = :current_stock,
                    minimum_stock = :min_stock
                  WHERE id = :id";
                  
        $stmt = $conn->prepare($query);
        
        $stmt->bindParam(':description', $description, PDO::PARAM_STR);
        $stmt->bindParam(':type', $type, PDO::PARAM_STR);
        $stmt->bindParam(':location', $location, PDO::PARAM_STR);
        $stmt->bindParam(':unit', $unit, PDO::PARAM_STR);
        $stmt->bindParam(':current_stock', $current_stock, PDO::PARAM_STR); // PDO maneja decimales como string
        $stmt->bindParam(':min_stock', $min_stock, PDO::PARAM_STR);
        $stmt->bindParam(':id', $item_id, PDO::PARAM_INT);

        $stmt->execute();

        // 5. Verificamos si realmente se cambió algo
        if ($stmt->rowCount() > 0) {
            $_SESSION['inventario_success'] = "El material fue actualizado exitosamente.";
        } else {
            // Si guardó pero no modificó ninguna letra o número
            $_SESSION['inventario_success'] = "No se detectaron cambios en el material.";
        }

    } catch (PDOException $e) {
        error_log("Error crítico actualizando material ID {$item_id}: " . $e->getMessage());
        $_SESSION['inventario_error'] = "Ocurrió un error interno en el servidor al intentar guardar los cambios.";
    }
} else {
    // Si intentan entrar por URL (GET)
    $_SESSION['inventario_error'] = "Método de solicitud no permitido.";
}

// 6. Devolvemos al usuario a la pantalla de inventario
header("Location: ../../views/inventario.php");
exit();