<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../../config/database.php';

if (!isset($_SESSION['user_logged']) || strtoupper(trim($_SESSION['role'] ?? '')) !== 'ADMIN') {
    $_SESSION['inventario_error'] = "Acceso denegado. Se detectó un intento de vulneración de permisos.";
    header("Location: ../../views/inventario.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $item_id = filter_input(INPUT_POST, 'item_id', FILTER_VALIDATE_INT);

    if (!$item_id) {
        $_SESSION['inventario_error'] = "Error de sistema: ID de material no válido.";
        header("Location: ../../views/inventario.php");
        exit();
    }

    try {
        $dbConfig = new Database();
        $conn = $dbConfig->getConnection();
        
        $conn->beginTransaction();

        $stmtCheck = $conn->prepare("SELECT COUNT(*) FROM transactions WHERE item_id = :id AND tool_status = 'RETENIDO'");
        $stmtCheck->bindParam(':id', $item_id, PDO::PARAM_INT);
        $stmtCheck->execute();
        $herramientasPrestadas = $stmtCheck->fetchColumn();

        if ($herramientasPrestadas > 0) {
            $conn->rollBack();
            $_SESSION['inventario_error'] = "No se puede eliminar. Este material está prestado a un trabajador en este momento. Debe ser devuelto primero.";
            header("Location: ../../views/inventario.php");
            exit();
        }

        $stmtClean = $conn->prepare("DELETE FROM transactions WHERE item_id = :id");
        $stmtClean->bindParam(':id', $item_id, PDO::PARAM_INT);
        $stmtClean->execute();

        $stmtDelete = $conn->prepare("DELETE FROM items WHERE id = :id");
        $stmtDelete->bindParam(':id', $item_id, PDO::PARAM_INT);
        $stmtDelete->execute();

        $conn->commit();

        $_SESSION['inventario_success'] = "El material y su historial fueron eliminados permanentemente del sistema.";

    } catch (PDOException $e) {
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }
        error_log("Error crítico borrando material ID {$item_id}: " . $e->getMessage());
        $_SESSION['inventario_error'] = "Ocurrió un error interno al intentar borrar el registro.";
    }
}

header("Location: ../../views/inventario.php");
exit();