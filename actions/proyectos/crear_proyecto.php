<?php
session_start();
require_once '../../includes/session_check.php';
require_once '../../config/database.php';

// Verificación de seguridad: Solo métodos POST y NO visualizadores
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || strtoupper(trim($_SESSION['role'] ?? '')) === 'VISUALIZADOR') {
    header("Location: ../../views/proyectos.php");
    exit();
}

try {
    $db = new Database();
    $conn = $db->getConnection();

    // Recibir y limpiar datos
    $project_name = htmlspecialchars(trim($_POST['project_name']));
    $client_or_location = htmlspecialchars(trim($_POST['client_or_location'] ?? ''));

    if (empty($project_name)) {
        throw new Exception("El nombre del proyecto es obligatorio.");
    }

    // Insertar en la base de datos
    $stmt = $conn->prepare("INSERT INTO projects (project_name, client_or_location, status) VALUES (?, ?, 'ACTIVO')");
    $stmt->execute([$project_name, $client_or_location]);

    $_SESSION['mensaje_exito'] = "Proyecto '$project_name' creado con éxito.";
    header("Location: ../../views/proyectos.php");
    exit();

} catch (PDOException $e) {
    error_log("Error DB en crear proyecto: " . $e->getMessage());
    header("Location: ../../views/proyectos.php");
    exit();
} catch (Exception $e) {
    header("Location: ../../views/proyectos.php");
    exit();
}