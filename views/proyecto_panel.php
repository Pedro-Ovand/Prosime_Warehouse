<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once '../includes/header.php'; 
require_once '../config/database.php';

$rol_actual = strtoupper(trim($_SESSION['role'] ?? 'ALMACENISTA'));
$puede_editar = ($rol_actual !== 'VISUALIZADOR');

$project_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$project_id) {
    echo "<div class='main-content'><div class='auto-dismiss-alert text-danger' style='background:rgba(239,68,68,0.1); border:1px solid #ef4444; padding:1rem; border-radius:8px;'>Error: ID de proyecto no válido.</div></div>";
    require_once '../includes/footer.php';
    exit();
}

$proyecto = null;
$items_proyecto = [];
$error_db = null;

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    $stmtProj = $conn->prepare("SELECT project_name, client_or_location, status FROM projects WHERE id = ?");
    $stmtProj->execute([$project_id]);
    $proyecto = $stmtProj->fetch(PDO::FETCH_OBJ);
    
    if (!$proyecto) {
        throw new Exception("El proyecto solicitado no existe en el sistema.");
    }

    $stmtItems = $conn->prepare("SELECT id, sku, description, type, unit_of_measure, unit_price, current_stock, minimum_stock, location FROM project_items WHERE project_id = ? ORDER BY description ASC");
    $stmtItems->execute([$project_id]);
    $items_proyecto = $stmtItems->fetchAll(PDO::FETCH_OBJ);
    
} catch (Exception $e) {
    $error_db = $e->getMessage();
}
?>

<div class="main-content">
    
    <?php if ($error_db): ?>
        <div class="auto-dismiss-alert text-danger" style="background: rgba(239, 68, 68, 0.1); border: 1px solid #ef4444; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-weight: 500;">
            <?= htmlspecialchars($error_db) ?>
        </div>
    <?php else: ?>

        <div class="project-mode-banner mb-4">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <div class="project-banner-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                </div>
                <div>
                    <span class="project-banner-badge"><?= htmlspecialchars($proyecto->status) ?></span>
                    <h1 class="project-banner-title"><?= htmlspecialchars($proyecto->project_name) ?></h1>
                    <p class="project-banner-subtitle">Locación: <?= htmlspecialchars($proyecto->client_or_location ?: 'Sin locación asignada') ?></p>
                </div>
            </div>
            
            <a href="proyectos.php" class="btn-apple-secondary" style="text-decoration: none; font-size: 0.85rem; padding: 0.5rem 1rem; background: rgba(255,255,255,0.2); color: #ffffff !important; border: 1px solid rgba(255,255,255,0.4);">
                Volver a Proyectos
            </a>
        </div>

        <div class="v0-controls mb-4">
            <div class="v0-tabs">
                <button class="v0-tab active" data-tab="panel">Panel de Control</button>
                <button class="v0-tab" data-tab="inventario">Inventario del Contenedor</button>
                <button class="v0-tab" data-tab="entrada" <?= !$puede_editar ? 'style="display:none;"' : '' ?>>Ingresar Material</button>
            </div>
            
            <div class="v0-search" id="buscador_container" style="visibility: hidden;">
                <span class="v0-search-icon" style="display: flex; align-items: center; justify-content: center;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                </span>
                <input type="text" id="buscarItemProyecto" class="v0-search-input" placeholder="Buscar en este proyecto..." autocomplete="off" onkeyup="filtrarItemsProyecto()">
            </div>
        </div>

        <?php include 'components/proyecto/dashboard_panel.php'; ?>

        <?php include 'components/proyecto/inventario_tabla.php'; ?>
        
        <?php if($puede_editar): ?>
            <?php include 'components/proyecto/entrada_formulario.php'; ?>
            
        <?php endif; ?>

    <?php endif; ?>
</div>

<style>
    .project-mode-banner {
        background: linear-gradient(135deg, #1e1b4b 0%, #2e3192 100%);
        color: #ffffff;
        padding: 1.5rem 2rem;
        border-radius: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 4px 15px rgba(30, 27, 75, 0.15);
    }
    .project-banner-icon {
        width: 48px;
        height: 48px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .project-banner-badge {
        background: #10b981;
        color: white;
        font-size: 0.7rem;
        font-weight: 700;
        padding: 0.1rem 0.5rem;
        border-radius: 4px;
        text-transform: uppercase;
        display: inline-block;
        margin-bottom: 0.25rem;
    }
    .project-banner-title { margin: 0; font-size: 1.4rem; font-weight: 700; letter-spacing: -0.5px; text-transform: uppercase;}
    .project-banner-subtitle { margin: 0; font-size: 0.85rem; color: #cbd5e1; text-transform: uppercase;}
</style>

<script>
    document.querySelectorAll('.v0-tab').forEach(tab => {
        tab.addEventListener('click', function() {
            document.querySelectorAll('.v0-tab').forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            
            const targetTab = this.getAttribute('data-tab');
            document.querySelectorAll('.tab-content-project').forEach(content => content.style.display = 'none');
            document.getElementById('tab_' + targetTab).style.display = 'block';
            
            // Gestionar visibilidad del buscador de manera inteligente
            const buscador = document.getElementById('buscador_container');
            if(targetTab === 'inventario') {
                buscador.style.visibility = 'visible';
            } else {
                buscador.style.visibility = 'hidden';
            }
        });
    });

    function filtrarItemsProyecto() {
        const query = document.getElementById('buscarItemProyecto').value.toLowerCase();
        const rows = document.querySelectorAll('.item-row-project');
        rows.forEach(row => {
            const desc = row.cells[2].innerText.toLowerCase();
            const sku = row.cells[1].innerText.toLowerCase();
            if(desc.includes(query) || sku.includes(query)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
</script>

<?php require_once '../includes/footer.php'; ?>