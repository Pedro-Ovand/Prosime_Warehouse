<?php 
require_once '../includes/header.php'; 
require_once '../config/database.php';

// Inicialización segura de variables
$inventario = [];
$error_db = null;

$rol_actual = strtoupper(trim($_SESSION['role'] ?? 'ALMACENISTA'));

// 🛡️ REGLA MAESTRA DE PERMISOS: 
// SUPER_ADMIN, ADMIN y ALMACENISTA pueden editar. El VISUALIZADOR no.
$puede_editar = ($rol_actual !== 'VISUALIZADOR');

try {
    $dbConfig = new Database();
    $conn = $dbConfig->getConnection();
    
    $query = "SELECT id, sku, description, type, unit_of_measure, current_stock, minimum_stock, location FROM items ORDER BY description ASC";
    $stmt = $conn->query($query);
    $inventario = $stmt->fetchAll(PDO::FETCH_OBJ);
    
} catch (PDOException $e) {
    error_log("Error crítico en consulta de inventario: " . $e->getMessage());
    $error_db = "No se pudo cargar el inventario de forma segura. Reporte este incidente al administrador.";
}

function determinarAlertaStock($current, $min) {
    if ($current <= 0) {
        return '<span class="badge-type badge-return" style="background: rgba(239, 68, 68, 0.1); color: #dc2626; border-color: #dc2626;">Agotado</span>';
    } elseif ($current <= $min) {
        return '<span class="badge-type badge-loan" style="background: rgba(245, 158, 11, 0.1); color: #d97706; border-color: #d97706;">Crítico</span>';
    } else {
        return '<span class="badge-type badge-consumable" style="background: rgba(16, 185, 129, 0.1); color: #059669; border-color: #059669;">Óptimo</span>';
    }
}
?>

<div class="main-content">
    <div class="dashboard-header mb-4" style="display: flex; justify-content: space-between; align-items: center;">
        <h1>Inventario</h1>
        
        <?php if ($puede_editar): ?>
        <a href="entrada.php" class="btn-apple-pill" style="text-decoration: none;">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            Nuevo Material
        </a>
        <?php endif; ?>
    </div>

    <?php if ($error_db): ?>
        <div class="auto-dismiss-alert" style="background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid #ef4444; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-weight: 500; display: flex; align-items: center; gap: 0.5rem; transition: opacity 0.5s ease, transform 0.5s ease;">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
            <?= htmlspecialchars($error_db, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['inventario_error'])): ?>
        <div class="auto-dismiss-alert" style="background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid #ef4444; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-weight: 500; display: flex; align-items: center; gap: 0.5rem; transition: opacity 0.5s ease, transform 0.5s ease;">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
            <?= htmlspecialchars($_SESSION['inventario_error']) ?>
        </div>
        <?php unset($_SESSION['inventario_error']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['inventario_success'])): ?>
        <div class="auto-dismiss-alert" style="background: rgba(16, 185, 129, 0.1); color: #059669; border: 1px solid #10b981; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-weight: 500; display: flex; align-items: center; gap: 0.5rem; transition: opacity 0.5s ease, transform 0.5s ease;">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
            <?= htmlspecialchars($_SESSION['inventario_success']) ?>
        </div>
        <?php unset($_SESSION['inventario_success']); ?>
    <?php endif; ?>

    <div class="v0-controls">
        <div class="v0-tabs">
            <button class="v0-tab active" data-filter="all">Todos</button>
            <button class="v0-tab" data-filter="consumible">Consumibles</button>
            <button class="v0-tab" data-filter="activo">Activos Fijos</button>
        </div>
        
        <div class="v0-search">
            <span class="v0-search-icon" style="display: flex; align-items: center; justify-content: center;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="m21 21-4.3-4.3"/>
                </svg>
            </span>
            <input type="text" id="buscadorInventario" class="v0-search-input" placeholder="Buscar SKU o descripción..." autocomplete="off">
        </div>
    </div>

    <div class="metric-card">
        <div style="overflow-x: auto;">
            <table class="modern-table" id="tablaInventario">
                <thead>
                    <tr>
                        <th style="width: 130px;">CATEGORÍA</th>
                        <th>SKU</th>
                        <th>DESCRIPCIÓN</th>
                        <th>UBICACIÓN</th>
                        <th style="text-align: center;">MÍNIMO</th>
                        <th style="text-align: center;">STOCK</th>
                        <th style="text-align: center;">ESTADO</th>
                        <?php if($puede_editar): ?>
                            <th style="text-align: center; width: 100px;">ACCIONES</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($inventario)): ?>
                        <tr>
                            <td colspan="<?= $puede_editar ? '8' : '7' ?>" class="text-center text-muted" style="padding: 3rem; font-style: italic;">
                                El almacén se encuentra vacío en este momento.
                            </td>
                        </tr>
                    <?php else: foreach ($inventario as $item): 
                        $is_consumible = (strpos(strtoupper($item->type), 'CONSUMIBLE') !== false);
                        $categoria_texto = $is_consumible ? 'Consumible' : 'Herramienta';
                        $clase_filtro = $is_consumible ? 'filter-consumible' : 'filter-activo';
                    ?>
                        <tr class="item-row <?= $clase_filtro ?>">
                            <td><span class="v0-badge-category"><?= $categoria_texto ?></span></td>
                            <td><span class="badge-sku"><?= htmlspecialchars($item->sku, ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td class="font-medium"><?= htmlspecialchars($item->description, ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="text-muted" style="font-size: 0.85rem;"><?= htmlspecialchars($item->location ?: 'Sin asignar', ENT_QUOTES, 'UTF-8') ?></td>
                            <td style="text-align: center; color: var(--text-muted);"><?= (int)$item->minimum_stock ?></td>
                            <td style="text-align: center; font-size: 1rem;">
                                <span style="font-weight: bold; <?= $item->current_stock <= $item->minimum_stock ? 'color: #dc2626;' : 'color: var(--text-main);' ?>">
                                        <?= htmlspecialchars($item->current_stock, ENT_QUOTES, 'UTF-8') ?>
                                </span>
                                <span style="font-size: 0.75rem; color: var(--text-muted); margin-left: 2px;"><?= htmlspecialchars($item->unit_of_measure, ENT_QUOTES, 'UTF-8') ?></span>
                            </td>
                            <td style="text-align: center;"><?= determinarAlertaStock($item->current_stock, $item->minimum_stock) ?></td>
                            
                            <?php if($puede_editar): ?>
                                <td style="text-align: center;">
                                    <div class="action-btns" style="justify-content: center;">
                                        <button type="button" class="btn-icon btn-edit" title="Editar Material" onclick="editarMaterial(<?= $item->id ?>, this)">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                                        </button>
                                        
                                        <?php if($rol_actual === 'ADMIN' || $rol_actual === 'SUPER_ADMIN'): ?>
                                        <button type="button" class="btn-icon" title="Eliminar Material" style="color: #ef4444;" onclick="solicitarConfirmacionEliminar(<?= $item->id ?>, '<?= htmlspecialchars(addslashes($item->sku)) ?>')">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg>
                                        </button>
                                        <?php else: ?>
                                        <button type="button" class="btn-icon btn-locked" title="Solo el Administrador puede eliminar material">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                        </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if($puede_editar): ?>
<?php if($rol_actual === 'ADMIN' || $rol_actual === 'SUPER_ADMIN'): ?>
<div id="modal_confirmar_eliminar" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); z-index: 9999; align-items: center; justify-content: center; backdrop-filter: blur(4px);">
    <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 14px; padding: 2rem; max-width: 440px; width: 90%; text-align: center; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2); animation: modalFadeIn 0.25s cubic-bezier(0.16, 1, 0.3, 1) forwards;">
        
        <div style="width: 56px; height: 56px; background: rgba(239, 68, 68, 0.08); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.25rem; color: #ef4444;">
            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
            </svg>
        </div>
        
        <h3 style="color: var(--text-main); margin-bottom: 0.5rem; font-size: 1.3rem; font-weight: 700;">¿Eliminar este artículo?</h3>
        
        <p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 1.75rem; line-height: 1.5;">
            Estás a punto de borrar el material <strong id="sku_target_modal" style="color: var(--text-main); background: rgba(0,0,0,0.04); padding: 0.1rem 0.4rem; border-radius: 4px; font-family: monospace;">---</strong> del inventario. Esta acción es definitiva y no se puede deshacer.
        </p>
        
        <div style="display: flex; gap: 0.75rem; justify-content: flex-end;">
            <button onclick="cerrarModalEliminar()" class="btn-apple-secondary" style="padding: 0.65rem 1.25rem; font-size: 0.9rem;">
                Cancelar
            </button>
            <button onclick="ejecutarEliminacionBackend()" class="btn-apple-pill" style="background-color: #ef4444; padding: 0.65rem 1.25rem; font-size: 0.9rem;">
                Eliminar Permanentemente
            </button>
        </div>
    </div>
</div>
<?php endif; ?>

<div id="modal_editar_material" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); z-index: 9999; align-items: center; justify-content: center; backdrop-filter: blur(4px);">
    <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 16px; width: 90%; max-width: 800px; max-height: 90vh; overflow: hidden; display: flex; flex-direction: column; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); animation: modalFadeIn 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards;">
        
        <div style="padding: 1.5rem 2rem; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center; background: rgba(0,0,0,0.01);">
            <div style="display: flex; align-items: center; gap: 0.75rem;">
                <div style="width: 40px; height: 40px; background: rgba(46, 49, 146, 0.1); color: var(--prosime-blue); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                </div>
                <div>
                    <h3 style="margin: 0; font-size: 1.2rem; color: var(--text-main);">Editar Material</h3>
                    <p style="margin: 0; font-size: 0.85rem; color: var(--text-muted); font-family: monospace;" id="edit_modal_sku_subtitle">---</p>
                </div>
            </div>
            <button onclick="cerrarModalEditar()" style="background: none; border: none; color: var(--text-muted); cursor: pointer; padding: 0.5rem; border-radius: 50%; transition: background 0.2s;" onmouseover="this.style.background='rgba(0,0,0,0.05)'" onmouseout="this.style.background='none'">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <div style="display: flex; flex: 1; overflow-y: auto;">
            
            <div style="width: 35%; background: rgba(0,0,0,0.02); border-right: 1px solid var(--border-color); padding: 2rem; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 1rem;">
                <div style="width: 100%; aspect-ratio: 1/1; background: var(--bg-body); border: 2px dashed var(--border-color); border-radius: 12px; display: flex; flex-direction: column; align-items: center; justify-content: center; color: var(--text-muted); position: relative; overflow: hidden;">
                    
                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="margin-bottom: 0.5rem; opacity: 0.5;"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
                    <span style="font-size: 0.85rem; text-align: center; padding: 0 1rem;">Fotografía no disponible</span>
                    
                    <button type="button" style="position: absolute; bottom: 1rem; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 20px; padding: 0.4rem 1rem; font-size: 0.8rem; font-weight: 500; cursor: pointer; display: flex; align-items: center; gap: 0.4rem; box-shadow: 0 2px 5px rgba(0,0,0,0.05); color: var(--text-main);">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" x2="12" y1="3" y2="15"/></svg>
                        Actualizar Foto
                    </button>
                </div>
                <p style="font-size: 0.75rem; color: var(--text-muted); text-align: center; margin: 0;">Formatos soportados: JPG, PNG, WEBP (Max 2MB)</p>
            </div>

            <div style="flex: 1; padding: 2rem;">
                <form id="form_editar_material" action="../actions/inventario/editar_material.php" method="POST">
                    <input type="hidden" name="edit_item_id" id="edit_item_id">
                    
                    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                        <div>
                            <label for="edit_sku" class="font-medium" style="display: block; margin-bottom: 0.5rem; font-size: 0.9rem;">Código SKU</label>
                            
                            <input type="text" name="edit_sku" id="edit_sku" class="modern-input" required style="font-family: monospace; background: rgba(0,0,0,0.02); cursor: not-allowed;" readonly title="El SKU no se puede modificar por seguridad.">
                        </div>
                        <div>
                            <label for="edit_description" class="font-medium" style="display: block; margin-bottom: 0.5rem; font-size: 0.9rem;">Descripción Completa</label>
                            <input type="text" name="edit_description" id="edit_description" class="modern-input" required>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                        <div>
                            <label for="edit_type" class="font-medium" style="display: block; margin-bottom: 0.5rem; font-size: 0.9rem;">Clasificación</label>
                            <select name="edit_type" id="edit_type" class="modern-input" required>
                                <option value="INVENTARIO GENERAL">Inventario General</option>
                                <option value="CONSUMIBLE GENERAL">Consumible General</option>
                            </select>
                        </div>
                        <div>
                            <label for="edit_location" class="font-medium" style="display: block; margin-bottom: 0.5rem; font-size: 0.9rem;">Ubicación Física</label>
                            <input type="text" name="edit_location" id="edit_location" class="modern-input" placeholder="Ej. Estante A-3">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1.5rem; margin-bottom: 2rem;">
                        <div>
                            <label for="edit_unit" class="font-medium" style="display: block; margin-bottom: 0.5rem; font-size: 0.9rem;">Unidad (UoM)</label>
                            <select name="edit_unit" id="edit_unit" class="modern-input" required>
                                <option value="PZA">PZA</option>
                                <option value="KG">KG</option>
                                <option value="LTS">LTS</option>
                                <option value="MTS">MTS</option>
                                <option value="TRAMO">TRAMO</option>
                                <option value="CAJA">CAJA</option>
                                <option value="PAR">PAR</option>
                                <option value="JGO">JGO</option>
                            </select>
                        </div>
                        <div>
                            <label for="edit_current_stock" class="font-medium" style="display: block; margin-bottom: 0.5rem; font-size: 0.9rem; color: var(--prosime-blue);">Stock Actual</label>
                            <input type="number" name="edit_current_stock" id="edit_current_stock" class="modern-input" step="0.01" required style="border-color: rgba(46, 49, 146, 0.3);">
                        </div>
                        <div>
                            <label for="edit_min_stock" class="font-medium" style="display: block; margin-bottom: 0.5rem; font-size: 0.9rem;">Stock Mínimo</label>
                            <input type="number" name="edit_min_stock" id="edit_min_stock" class="modern-input" step="0.01" required>
                        </div>
                    </div>

                    <div style="background: rgba(245, 158, 11, 0.05); border: 1px solid rgba(245, 158, 11, 0.2); padding: 1rem; border-radius: 8px; margin-bottom: 2rem; display: flex; gap: 0.75rem;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0; margin-top: 0.1rem;"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                        <p style="margin: 0; font-size: 0.85rem; color: #b45309; line-height: 1.4;">
                            <strong>Nota de Auditoría:</strong> Modificar el <em>Stock Actual</em> directamente desde esta pantalla es una operación administrativa excepcional. Para ingresos regulares de almacén, utilice la pantalla de "Entrada Stock".
                        </p>
                    </div>

                </form>
            </div>
        </div>
        
        <div style="padding: 1.25rem 2rem; border-top: 1px solid var(--border-color); display: flex; justify-content: flex-end; gap: 1rem; background: rgba(0,0,0,0.01);">
            <button type="button" onclick="cerrarModalEditar()" class="btn-apple-secondary">
                Cancelar
            </button>
            <button type="submit" form="form_editar_material" class="btn-apple-pill">
                Guardar Cambios
            </button>
        </div>

    </div>
</div>
<?php endif; ?>

<style>
    @keyframes modalFadeIn {
        from { opacity: 0; transform: translateY(15px) scale(0.97); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const alerts = document.querySelectorAll('.auto-dismiss-alert');
    
    alerts.forEach(alert => {
        // Le damos 4 segundos (4000 milisegundos) de vida al anuncio
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)'; 
            
            // Esperamos 500ms a que termine la animación CSS para borrarlo del HTML
            setTimeout(() => {
                alert.remove();
            }, 500);
            
        }, 4000);
    });
});
</script>

<script src="../public/js/inventario.js?v=<?php echo time(); ?>"></script>

<?php require_once '../includes/footer.php'; ?>