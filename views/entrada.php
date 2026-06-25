<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); }

$rol_actual = strtoupper(trim($_SESSION['role'] ?? 'ALMACENISTA'));

// 🛡️ REGLA MAESTRA DE SEGURIDAD (ANTES DE CARGAR EL HEADER): 
// Si es VISUALIZADOR, lo rebotamos inmediatamente al dashboard
if ($rol_actual === 'VISUALIZADOR') {
    $_SESSION['mensaje_error'] = "Acceso Denegado: Tu rol de Visualizador no permite ingresar mercancía al sistema.";
    header("Location: dashboard.php");
    exit();
}

require_once '../includes/header.php'; 
require_once '../config/database.php';

$es_admin = ($rol_actual === 'ADMIN' || $rol_actual === 'SUPER_ADMIN');

// Catálogos Estáticos de Control
$tipos = ['INVENTARIO GENERAL', 'CONSUMIBLE GENERAL'];
$unidades = ['PZA', 'KG', 'LTS', 'MTS', 'TRAMO', 'CAJA', 'PAR'];
?>

<div class="main-content">
    <div class="metric-card" style="max-width: 800px; margin: 2rem auto;">
        
        <?php include 'components/entrada/encabezado.php'; ?>
        <?php include 'components/entrada/formulario.php'; ?>

    </div>
</div>

<script src="../public/js/ventanilla.js?v=<?php echo time(); ?>"></script>
<script src="../public/js/entrada.js?v=<?php echo time(); ?>"></script>

<?php include_once '../includes/footer.php'; ?>