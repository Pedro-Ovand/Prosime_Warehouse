<?php
/**
 * 🛡️ CONTROLADOR DE ELIMINACIÓN DE INVENTARIO (VERSIÓN AVANZADA)
 * Elimina un material del catálogo y limpia su historial huérfano de entradas.
 * Bloquea la eliminación si la herramienta está actualmente prestada.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../../config/database.php';

// 1. REGLA DE ORO: Verificación estricta de seguridad (RBAC)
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
        
        // Iniciamos una transacción de BD. O se hace todo, o no se hace nada.
        $conn->beginTransaction();

        // 2. VERIFICACIÓN DE SEGURIDAD FÍSICA: ¿Está la herramienta en campo?
        // Buscamos si hay alguna transacción de este ítem que esté en estado 'RETENIDO' (prestada)
        $stmtCheck = $conn->prepare("SELECT COUNT(*) FROM transactions WHERE item_id = :id AND tool_status = 'RETENIDO'");
        $stmtCheck->bindParam(':id', $item_id, PDO::PARAM_INT);
        $stmtCheck->execute();
        $herramientasPrestadas = $stmtCheck->fetchColumn();

        if ($herramientasPrestadas > 0) {
            // Si hay préstamos activos, abortamos la misión inmediatamente.
            $conn->rollBack();
            $_SESSION['inventario_error'] = "No se puede eliminar. Este material está prestado a un trabajador en este momento. Debe ser devuelto primero.";
            header("Location: ../../views/inventario.php");
            exit();
        }

        // 3. LIMPIEZA DE HISTORIAL HUÉRFANO
        // Si llegamos aquí, no está prestado. Borramos todo su historial (entradas, consumos, devoluciones viejas)
        $stmtClean = $conn->prepare("DELETE FROM transactions WHERE item_id = :id");
        $stmtClean->bindParam(':id', $item_id, PDO::PARAM_INT);
        $stmtClean->execute();

        // 4. ELIMINACIÓN FINAL DEL CATÁLOGO
        $stmtDelete = $conn->prepare("DELETE FROM items WHERE id = :id");
        $stmtDelete->bindParam(':id', $item_id, PDO::PARAM_INT);
        $stmtDelete->execute();

        // 5. Confirmamos todos los cambios en la BD
        $conn->commit();

        $_SESSION['inventario_success'] = "El material y su historial fueron eliminados permanentemente del sistema.";

    } catch (PDOException $e) {
        // Si algo falla, deshacemos todo para no dejar la BD a medias
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }
        error_log("Error crítico borrando material ID {$item_id}: " . $e->getMessage());
        $_SESSION['inventario_error'] = "Ocurrió un error interno al intentar borrar el registro.";
    }
}

// Devolvemos al usuario a la pantalla de inventario
header("Location: ../../views/inventario.php");
exit();