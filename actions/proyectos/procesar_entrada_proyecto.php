<?php
session_start();
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { exit("Acceso restringido"); }

$project_id = $_POST['project_id'];
$modo = $_POST['modo_formulario'];
$user_id = $_SESSION['user_id'];
$cantidad = floatval($_POST['cantidad_ingreso']);
$notas = $_POST['notas'];

try {
    $db = new Database();
    $conn = $db->getConnection();
    $conn->beginTransaction();

    if ($modo === 'EXISTENTE' || $modo === 'AJUSTE') {
        $item_id = $_POST['item_id_proyecto'];
        if(empty($item_id)) throw new Exception("Debe seleccionar un material del listado.");
        
        // Aumentar (o restar si es ajuste negativo) el stock en el proyecto
        $stmt = $conn->prepare("UPDATE project_items SET current_stock = current_stock + ? WHERE id = ?");
        $stmt->execute([$cantidad, $item_id]);
        
        // Identificar el tipo de transacción para la bitácora
        $trans_type = ($modo === 'AJUSTE') ? 'AJUSTE_PROYECTO' : 'ENTRADA_PROYECTO';
        
    } else if ($modo === 'NUEVO') {
        // Crear nuevo registro en el contenedor
        $stmt = $conn->prepare("INSERT INTO project_items (project_id, sku, description, type, unit_of_measure, unit_price, current_stock, location) VALUES (?,?,?,?,?,?,?,?)");
        $stmt->execute([
            $project_id,
            strtoupper($_POST['nuevo_sku']),
            strtoupper($_POST['nueva_descripcion']),
            $_POST['nuevo_tipo'],
            $_POST['nueva_unidad'],
            $_POST['nuevo_precio'] ?: 0,
            $cantidad,
            $_POST['nueva_ubicacion']
        ]);
        $item_id = $conn->lastInsertId();
        $trans_type = 'ALTA_PROYECTO';
    }

    // Registrar Transacción (Auditoría)
    // Mandamos NULL a item_id general y guardamos el ID en project_item_id
    $stmtT = $conn->prepare("INSERT INTO transactions (item_id, project_item_id, user_id, project_id, quantity, transaction_type, notes) VALUES (NULL, ?, ?, ?, ?, ?, ?)");
    $stmtT->execute([$item_id, $user_id, $project_id, $cantidad, $trans_type, $notas]);

    $conn->commit();
    $_SESSION['mensaje_exito'] = ($modo === 'AJUSTE') ? "Ajuste de inventario registrado correctamente." : "Material ingresado correctamente al contenedor.";

} catch (Exception $e) {
    if (isset($conn)) $conn->rollBack();
    $_SESSION['mensaje_error'] = "Error al procesar: " . $e->getMessage();
}

header("Location: ../../views/proyecto_panel.php?id=" . $project_id);
exit();