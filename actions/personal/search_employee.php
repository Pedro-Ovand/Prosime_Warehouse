<?php
error_reporting(0);
require_once '../../includes/session_check.php';
require_once '../../config/database.php';

ob_clean();
header('Content-Type: application/json');

$q = isset($_GET['q']) ? htmlspecialchars(trim($_GET['q'])) : '';

try {
    $db = (new Database())->getConnection();
    
    // Si no escribe nada, cargamos los primeros 10 empleados por defecto
    if (empty($q)) {
        $stmt = $db->query("SELECT id, first_name, paternal_last_name FROM employees ORDER BY first_name ASC LIMIT 10");
    } else {
        // Si escribe, filtramos por similitud
        $stmt = $db->prepare("SELECT id, first_name, paternal_last_name FROM employees WHERE first_name LIKE :q1 OR paternal_last_name LIKE :q2 LIMIT 10");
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