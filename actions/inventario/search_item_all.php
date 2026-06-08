<?php
error_reporting(0);
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once '../../includes/session_check.php';
require_once '../../config/database.php';

ob_clean();
header('Content-Type: application/json');

$q = isset($_GET['q']) ? htmlspecialchars(trim($_GET['q'])) : '';

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    // Extraemos unit_of_measure y NO filtramos por current_stock > 0
    if (empty($q)) {
        $stmt = $conn->query("SELECT id, sku, description, current_stock, unit_of_measure FROM items ORDER BY description ASC LIMIT 15");
    } else {
        $stmt = $conn->prepare("SELECT id, sku, description, current_stock, unit_of_measure FROM items WHERE sku LIKE :q1 OR description LIKE :q2 LIMIT 15");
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