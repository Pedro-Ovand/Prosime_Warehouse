<?php
error_reporting(0);
require_once '../../includes/session_check.php';
require_once '../../config/database.php';

ob_clean();
header('Content-Type: application/json');

$q = isset($_GET['q']) ? htmlspecialchars(trim($_GET['q'])) : '';

try {
    $db = (new Database())->getConnection();
    
    // Si no escribe nada, cargamos los materiales que TENGAN STOCK (current_stock > 0)
    if (empty($q)) {
        $stmt = $db->query("SELECT id, sku, description, unit_of_measure, current_stock FROM items WHERE current_stock > 0 ORDER BY description ASC LIMIT 10");
    } else {
        // Si escribe, filtramos por similitud pero OJO: manteniendo la regla de que haya stock
        $stmt = $db->prepare("SELECT id, sku, description, current_stock FROM items WHERE (sku LIKE :q1 OR description LIKE :q2) AND current_stock > 0 LIMIT 10");
        $searchTerm = "%{$q}%";
        $stmt->execute([
            ':q1' => $searchTerm,
            ':q2' => $searchTerm
        ]);
    }
    
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}