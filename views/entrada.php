<?php 
require_once '../includes/header.php'; 
require_once '../config/database.php';

// ==========================================================================
// 1. BACKEND: Extracción dinámica de Catálogos (Evitar Hardcodeo)
// ==========================================================================
$tipos = [];
$unidades = [];

try {
    $dbConfig = new Database();
    $conn = $dbConfig->getConnection();
    
    // Extraemos todos los tipos únicos que ya existen en el inventario
    $stmtTipos = $conn->query("SELECT DISTINCT type FROM items WHERE type IS NOT NULL AND type != '' ORDER BY type ASC");
    $tipos = $stmtTipos->fetchAll(PDO::FETCH_COLUMN);
    
    // Extraemos todas las unidades de medida únicas
    $stmtUnidades = $conn->query("SELECT DISTINCT unit_of_measure FROM items WHERE unit_of_measure IS NOT NULL AND unit_of_measure != '' ORDER BY unit_of_measure ASC");
    $unidades = $stmtUnidades->fetchAll(PDO::FETCH_COLUMN);
    
} catch (PDOException $e) {
    error_log("Error cargando catálogos en entrada: " . $e->getMessage());
}

// Fallback (Salvavidas) por si la base de datos está completamente vacía
if (empty($tipos)) {
    $tipos = ['INVENTARIO GENERAL', 'CONSUMIBLE GENERAL', 'CONSUMIBLE PROYECTO'];
}
if (empty($unidades)) {
    $unidades = ['PZA', 'KG', 'LTS', 'MTS', 'TRAMO', 'CAJA', 'PAR'];
}
?>

<div class="main-content">
    <div class="dashboard-header mb-4">
        <h1>📥 Entrada de Stock</h1>
        <p class="text-muted">Recepción de mercancía de proveedores y alta de nuevos artículos.</p>
    </div>

    <div class="metric-card" style="max-width: 800px; margin: 0 auto;">
        
        <div class="operation-toggle flex-align-center gap-4 mb-4" style="padding-bottom: 1rem; border-bottom: 1px solid var(--border-color);">
            <label style="cursor: pointer; display: flex; align-items: center; gap: 0.5rem; font-weight: 600;">
                <input type="radio" name="tipo_entrada" id="op_existente" value="EXISTENTE" checked onchange="toggleEntradaMode()">
                <span class="badge-type badge-return" style="font-size: 0.85rem;">📦 Sumar a Existente</span>
            </label>
            <label style="cursor: pointer; display: flex; align-items: center; gap: 0.5rem; font-weight: 600;">
                <input type="radio" name="tipo_entrada" id="op_nuevo" value="NUEVO" onchange="toggleEntradaMode()">
                <span class="badge-type badge-consumable" style="font-size: 0.85rem;">✨ Crear Nuevo Artículo</span>
            </label>
        </div>

        <form action="../actions/inventario/procesar_entrada.php" method="POST" id="formEntrada">
            
            <div id="seccion_existente">
                <div class="form-group mb-4">
                    <label class="font-medium" style="display: block; margin-bottom: 0.5rem;">Buscar Material Existente:</label>
                    <div class="searchable-dropdown" id="dropdown_material_entrada">
                        <div class="dropdown-header" id="header_material_entrada">
                            <span class="dropdown-selected" id="selected_material_entrada">Seleccione un material...</span>
                            <span class="dropdown-arrow">▼</span>
                        </div>
                        <div class="dropdown-menu" id="menu_material_entrada">
                            <div class="dropdown-search-box">
                                <input type="text" id="buscar_material_entrada" class="dropdown-search-input" placeholder="Buscar SKU o nombre..." autocomplete="off">
                            </div>
                            <ul id="lista_materiales_entrada" class="dropdown-options">
                                <div class="dropdown-empty">Cargando catálogo...</div>
                            </ul>
                        </div>
                        <input type="hidden" name="item_id_existente" id="item_id_existente">
                    </div>
                </div>
            </div>

            <div id="seccion_nuevo" style="display: none;">
                
                <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1rem;" class="mb-4">
                    <div>
                        <label for="nuevo_sku" class="font-medium" style="display: block; margin-bottom: 0.5rem;">Código / SKU:</label>
                        <input type="text" name="nuevo_sku" id="nuevo_sku" class="form-control modern-input" placeholder="Ej. HRM-010" style="text-transform: uppercase;">
                    </div>
                    <div>
                        <label for="nueva_descripcion" class="font-medium" style="display: block; margin-bottom: 0.5rem;">Descripción Completa:</label>
                        <input type="text" name="nueva_descripcion" id="nueva_descripcion" class="form-control modern-input" placeholder="Ej. Esmeriladora Angular Makita">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;" class="mb-4">
                    <div>
                        <label for="nuevo_tipo" class="font-medium" style="display: block; margin-bottom: 0.5rem;">Clasificación (Tipo):</label>
                        <select name="nuevo_tipo" id="nuevo_tipo" class="form-control modern-input">
                            <option value="">Seleccione tipo...</option>
                            <?php foreach($tipos as $tipo): ?>
                                <option value="<?= htmlspecialchars($tipo) ?>"><?= htmlspecialchars($tipo) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="nueva_unidad" class="font-medium" style="display: block; margin-bottom: 0.5rem;">Unidad de Medida:</label>
                        <select name="nueva_unidad" id="nueva_unidad" class="form-control modern-input">
                            <option value="">Seleccione UoM...</option>
                            <?php foreach($unidades as $unidad): ?>
                                <option value="<?= htmlspecialchars($unidad) ?>"><?= htmlspecialchars($unidad) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;" class="mb-4">
                    <div>
                        <label for="nuevo_minimo" class="font-medium" style="display: block; margin-bottom: 0.5rem;">Alerta de Stock Mínimo:</label>
                        <input type="number" name="nuevo_minimo" id="nuevo_minimo" class="form-control modern-input" value="1" min="0">
                    </div>
                    <div>
                        <label for="nueva_ubicacion" class="font-medium" style="display: block; margin-bottom: 0.5rem;">Ubicación Física:</label>
                        <input type="text" name="nueva_ubicacion" id="nueva_ubicacion" class="form-control modern-input" placeholder="Ej. Estante A-3">
                    </div>
                </div>
            </div>

            <hr style="border: 0; border-top: 1px solid var(--border-color); margin: 2rem 0;">

            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1rem;" class="mb-4">
                <div>
                    <label for="cantidad_ingreso" class="font-medium text-success" style="display: block; margin-bottom: 0.5rem; color: var(--color-success);">Cantidad a Ingresar:</label>
                    <input type="number" name="cantidad_ingreso" id="cantidad_ingreso" class="form-control modern-input input-success" value="1" min="1" required style="border-color: var(--color-success);">
                </div>
                <div>
                    <label for="proveedor_notas" class="font-medium" style="display: block; margin-bottom: 0.5rem;">Notas / Factura / Proveedor:</label>
                    <input type="text" name="proveedor_notas" id="proveedor_notas" class="form-control modern-input" placeholder="Ej. Factura F-4592 Proveedor Truper">
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 1rem; margin-top: 2rem;">
                <button type="reset" class="btn-action btn-secondary">Limpiar</button>
                <button type="submit" class="btn-action btn-primary" style="background-color: var(--color-success); border-color: var(--color-success);">📥 Registrar Entrada</button>
            </div>
            
            <input type="hidden" name="modo_formulario" id="modo_formulario" value="EXISTENTE">
        </form>
    </div>
</div>

<script>
    function toggleEntradaMode() {
        const isNuevo = document.getElementById('op_nuevo').checked;
        const seccionExistente = document.getElementById('seccion_existente');
        const seccionNuevo = document.getElementById('seccion_nuevo');
        const hiddenModo = document.getElementById('modo_formulario');
        
        const reqSku = document.getElementById('nuevo_sku');
        const reqDesc = document.getElementById('nueva_descripcion');
        const reqTipo = document.getElementById('nuevo_tipo');
        const reqUnidad = document.getElementById('nueva_unidad');
        
        if (isNuevo) {
            seccionExistente.style.display = 'none';
            seccionNuevo.style.display = 'block';
            hiddenModo.value = 'NUEVO';
            
            reqSku.setAttribute('required', 'required');
            reqDesc.setAttribute('required', 'required');
            reqTipo.setAttribute('required', 'required');
            reqUnidad.setAttribute('required', 'required');
        } else {
            seccionExistente.style.display = 'block';
            seccionNuevo.style.display = 'none';
            hiddenModo.value = 'EXISTENTE';
            
            reqSku.removeAttribute('required');
            reqDesc.removeAttribute('required');
            reqTipo.removeAttribute('required');
            reqUnidad.removeAttribute('required');
        }
    }
</script>

<script src="../public/js/ventanilla.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if(typeof setupSearchableDropdown === 'function') {
            setupSearchableDropdown(
                'dropdown_material_entrada', 'header_material_entrada', 'selected_material_entrada', 
                'menu_material_entrada', 'buscar_material_entrada', 'lista_materiales_entrada', 'item_id_existente', 
                '../actions/inventario/search_item_all.php', 
                renderMaterialItemConUnidad 
            );
        }
    });

    function renderMaterialItemConUnidad(item, plainText = false) {
        if (plainText) return `${item.sku} - ${item.description}`;
        return `<span><span class="badge-sku">${item.sku}</span> ${item.description} <span style="color:var(--text-muted); font-size:0.8rem;">(${item.unit_of_measure})</span></span>
                <span style="color: var(--text-muted); font-size: 0.85rem;">Stock actual: <strong>${item.current_stock}</strong></span>`;
    }
</script>

<?php include_once '../includes/footer.php'; ?>