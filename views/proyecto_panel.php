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

    // 🌟 ACTUALIZACIÓN: Traemos TODAS las columnas, incluyendo las de maquinaria
    $stmtItems = $conn->prepare("SELECT * FROM project_items WHERE project_id = ? ORDER BY description ASC");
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

<!-- 🌟 MODAL DE EDICIÓN DE MATERIAL EN PROYECTO -->
<div id="modal_editar_proj_item" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); z-index: 9999; align-items: center; justify-content: center; backdrop-filter: blur(4px);">
    <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 16px; width: 90%; max-width: 850px; max-height: 90vh; overflow: hidden; display: flex; flex-direction: column; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); animation: modalFadeIn 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards;">
        
        <div style="padding: 1.5rem 2rem; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center; background: rgba(0,0,0,0.01);">
            <div style="display: flex; align-items: center; gap: 0.75rem;">
                <div style="width: 40px; height: 40px; background: rgba(46, 49, 146, 0.1); color: var(--prosime-blue); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                </div>
                <div>
                    <h3 style="margin: 0; font-size: 1.2rem; color: var(--text-main);">Ver / Editar Material en Contenedor</h3>
                    <p style="margin: 0; font-size: 0.85rem; color: var(--text-muted); font-family: monospace;" id="edit_proj_sku_subtitle">---</p>
                </div>
            </div>
            <button type="button" onclick="cerrarModalEditarProjItem()" style="background: none; border: none; color: var(--text-muted); cursor: pointer; padding: 0.5rem; border-radius: 50%; transition: background 0.2s;" onmouseover="this.style.background='rgba(0,0,0,0.05)'" onmouseout="this.style.background='none'">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <div style="flex: 1; overflow-y: auto; padding: 2rem;">
            <form id="form_editar_proj_item" action="../actions/proyectos/editar_item_proyecto.php" method="POST">
                <input type="hidden" name="project_id" value="<?= htmlspecialchars($project_id) ?>">
                <input type="hidden" name="item_id" id="edit_proj_id">
                
                <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                    <div>
                        <label class="font-medium" style="display: block; margin-bottom: 0.5rem;">Código SKU:</label>
                        <input type="text" id="edit_proj_sku" class="modern-input" readonly style="font-family: monospace; background: rgba(0,0,0,0.02); cursor: not-allowed;" title="El SKU es un identificador fijo.">
                    </div>
                    <div>
                        <label class="font-medium" style="display: block; margin-bottom: 0.5rem;">Descripción Completa:</label>
                        <input type="text" name="description" id="edit_proj_desc" class="modern-input" required>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                    <div>
                        <label class="font-medium" style="display: block; margin-bottom: 0.5rem;">Clasificación:</label>
                        <select name="type" id="edit_proj_type" class="modern-input" required>
                            <option value="CONSUMIBLE GENERAL">CONSUMIBLE GENERAL</option>
                            <option value="INVENTARIO GENERAL">INVENTARIO GENERAL</option>
                            <option value="EQUIPO">EQUIPO</option>
                            <option value="HERRAMIENTA">HERRAMIENTA</option>
                            <option value="MAQUINA">MAQUINA</option>
                        </select>
                    </div>
                    <div>
                        <label class="font-medium" style="display: block; margin-bottom: 0.5rem;">Ubicación en Contenedor:</label>
                        <input type="text" name="location" id="edit_proj_location" class="modern-input" placeholder="Ej. Estante 1">
                    </div>
                </div>

                <!-- Detalles de Maquinaria -->
                <div style="background: rgba(46, 49, 146, 0.03); border: 1px dashed rgba(46, 49, 146, 0.2); padding: 1.5rem; border-radius: 8px; margin-bottom: 1.5rem;">
                    <h4 style="margin-top: 0; margin-bottom: 1rem; font-size: 0.9rem; color: var(--prosime-blue);">Ficha Técnica (Opcional)</h4>
                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                        <div>
                            <label class="font-medium" style="display: block; margin-bottom: 0.5rem; font-size: 0.85rem;">Marca:</label>
                            <input type="text" name="brand" id="edit_proj_brand" class="modern-input">
                        </div>
                        <div>
                            <label class="font-medium" style="display: block; margin-bottom: 0.5rem; font-size: 0.85rem;">Modelo:</label>
                            <input type="text" name="model" id="edit_proj_model" class="modern-input">
                        </div>
                        <div>
                            <label class="font-medium" style="display: block; margin-bottom: 0.5rem; font-size: 0.85rem;">No. de Serie:</label>
                            <input type="text" name="serial_number" id="edit_proj_serial" class="modern-input">
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 1rem;">
                        <div>
                            <label class="font-medium" style="display: block; margin-bottom: 0.5rem; font-size: 0.85rem;">Características:</label>
                            <input type="text" name="technical_specs" id="edit_proj_specs" class="modern-input">
                        </div>
                        <div>
                            <label class="font-medium" style="display: block; margin-bottom: 0.5rem; font-size: 0.85rem;">O.C.:</label>
                            <input type="text" name="purchase_order" id="edit_proj_po" class="modern-input">
                        </div>
                        <div>
                            <label class="font-medium" style="display: block; margin-bottom: 0.5rem; font-size: 0.85rem;">Proveedor:</label>
                            <input type="text" name="supplier" id="edit_proj_supplier" class="modern-input">
                        </div>
                    </div>
                </div>

                <!-- Stock y Precios -->
                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                    <div>
                        <label class="font-medium" style="display: block; margin-bottom: 0.5rem;">Unidad (UoM)</label>
                        <select name="unit_of_measure" id="edit_proj_unit" class="modern-input" required>
                            <option value="PZA">PZA</option>
                            <option value="KG">KG</option>
                            <option value="LTS">LTS</option>
                            <option value="MTS">MTS</option>
                            <option value="TRAMO">TRAMO</option>
                            <option value="CAJA">CAJA</option>
                            <option value="PAR">PAR</option>
                        </select>
                    </div>
                    <div>
                        <label class="font-medium" style="display: block; margin-bottom: 0.5rem;">Precio Unit. ($)</label>
                        <input type="number" name="unit_price" id="edit_proj_price" class="modern-input" step="0.01" min="0" required style="border-color: rgba(5, 150, 105, 0.3);">
                    </div>
                    <div>
                        <label class="font-medium" style="display: block; margin-bottom: 0.5rem; color: var(--prosime-blue);">Stock Actual</label>
                        <input type="number" name="current_stock" id="edit_proj_stock" class="modern-input" step="0.01" required style="border-color: rgba(46, 49, 146, 0.3);">
                    </div>
                    <div>
                        <label class="font-medium" style="display: block; margin-bottom: 0.5rem;">Stock Mínimo</label>
                        <input type="number" name="minimum_stock" id="edit_proj_min" class="modern-input" step="0.01" required>
                    </div>
                </div>
            </form>
        </div>
        
        <div style="padding: 1.25rem 2rem; border-top: 1px solid var(--border-color); display: flex; justify-content: flex-end; gap: 1rem; background: rgba(0,0,0,0.01);">
            <button type="button" onclick="cerrarModalEditarProjItem()" class="btn-apple-secondary">Cancelar</button>
            <button type="submit" form="form_editar_proj_item" class="btn-apple-pill">Guardar Cambios</button>
        </div>
    </div>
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
    
    @keyframes modalFadeIn {
        from { opacity: 0; transform: translateY(15px) scale(0.97); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }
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

    // 🌟 FUNCIONES DEL MODAL DE EDICIÓN
    function abrirModalEditarProjItem(itemStr) {
        try {
            // Decodificamos el JSON que mandamos desde el botón HTML
            const item = JSON.parse(itemStr);
            
            document.getElementById('edit_proj_id').value = item.id;
            document.getElementById('edit_proj_sku').value = item.sku;
            document.getElementById('edit_proj_sku_subtitle').textContent = item.sku;
            document.getElementById('edit_proj_desc').value = item.description;
            document.getElementById('edit_proj_type').value = item.type;
            document.getElementById('edit_proj_location').value = item.location || '';
            
            // Ficha Técnica
            document.getElementById('edit_proj_brand').value = item.brand || '';
            document.getElementById('edit_proj_model').value = item.model || '';
            document.getElementById('edit_proj_serial').value = item.serial_number || '';
            document.getElementById('edit_proj_specs').value = item.technical_specs || '';
            document.getElementById('edit_proj_po').value = item.purchase_order || '';
            document.getElementById('edit_proj_supplier').value = item.supplier || '';
            
            // Finanzas y Cantidades
            document.getElementById('edit_proj_unit').value = item.unit_of_measure;
            document.getElementById('edit_proj_price').value = parseFloat(item.unit_price || 0).toFixed(2);
            document.getElementById('edit_proj_stock').value = item.current_stock;
            document.getElementById('edit_proj_min').value = item.minimum_stock;

            document.getElementById('modal_editar_proj_item').style.display = 'flex';
        } catch (error) {
            console.error("Error decodificando datos del artículo", error);
            alert("No se pudieron cargar los datos del material.");
        }
    }

    function cerrarModalEditarProjItem() {
        document.getElementById('modal_editar_proj_item').style.display = 'none';
    }
</script>

<?php require_once '../includes/footer.php'; ?>