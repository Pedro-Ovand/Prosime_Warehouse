<?php
error_reporting(0);
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once '../../includes/session_check.php';
require_once '../../config/database.php';

ob_clean();
header('Content-Type: application/json');

// Recibimos la letra de búsqueda (q) y el tipo de categoría (type)
$q = isset($_GET['q']) ? htmlspecialchars(trim($_GET['q'])) : '';
$type = isset($_GET['type']) ? htmlspecialchars(trim($_GET['type'])) : '';

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    if (empty($q)) {
        // Si no escribe nada, trae los primeros 15 que pertenezcan a la categoría activa
        $stmt = $conn->prepare("SELECT id, sku, description, current_stock, unit_of_measure FROM items WHERE type = :t ORDER BY description ASC LIMIT 15");
        $stmt->execute([':t' => $type]);
    } else {
        // Si escribe, busca por SKU o Descripción, pero obligatoriamente dentro de su categoría (type)
        $stmt = $conn->prepare("SELECT id, sku, description, current_stock, unit_of_measure FROM items WHERE (sku LIKE :q1 OR description LIKE :q2) AND type = :t LIMIT 15");
        $searchTerm = "%{$q}%";
        $stmt->execute([
            ':q1' => $searchTerm,
            ':q2' => $searchTerm,
            ':t' => $type
        ]);
    }
    
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}