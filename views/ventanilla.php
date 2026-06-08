<?php 
// 1. Invocar la seguridad, cabecera visual y conexión a la BD
require_once '../includes/header.php'; 
require_once '../config/database.php';

// 2. Cargar los proyectos activos dinámicamente para el menú desplegable
try {
    $dbConfig = new Database();
    $conn = $dbConfig->getConnection();
    
    $stmtProyectos = $conn->query("SELECT id, project_name AS name FROM projects WHERE status = 'ACTIVO' ORDER BY project_name ASC");
    $proyectos = $stmtProyectos->fetchAll();
} catch (PDOException $e) {
    error_log("Error cargando proyectos en ventanilla: " . $e->getMessage());
    $proyectos = []; // Fallback seguro en caso de error
}
?>

<div class="main-content">
    <div class="dashboard-header mb-4">
        <h1>Ventanilla Operativa</h1>
        <p class="text-muted">Registro de salida de herramientas y entrega de consumibles.</p>
    </div>

    <div class="metric-card" style="max-width: 800px; margin: 0 auto;">
        
        <div class="operation-toggle flex-align-center gap-4 mb-4" style="padding-bottom: 1rem; border-bottom: 1px solid var(--border-color);">
            <label style="cursor: pointer; display: flex; align-items: center; gap: 0.5rem; font-weight: 600;">
                <input type="radio" name="tipo_operacion" id="op_prestamo" value="PRESTAMO" checked onchange="toggleFormMode()">
                <span class="badge-type badge-loan" style="font-size: 0.85rem;">Herramienta general</span>
            </label>
            <label style="cursor: pointer; display: flex; align-items: center; gap: 0.5rem; font-weight: 600;">
                <input type="radio" name="tipo_operacion" id="op_consumible" value="CONSUMIBLE" onchange="toggleFormMode()">
                <span class="badge-type badge-consumable" style="font-size: 0.85rem;">Consumible</span>
            </label>
        </div>

        <form action="../actions/despachos/procesar_salida.php" method="POST" id="formVentanilla">
            
            <div class="form-group mb-4">
                <label class="font-medium" style="display: block; margin-bottom: 0.5rem;">Responsable (Empleado / Supervisor):</label>
                <div class="searchable-dropdown" id="dropdown_empleado">
                    
                    <div class="dropdown-header" id="header_empleado">
                        <span class="dropdown-selected" id="selected_empleado">Seleccione un empleado...</span>
                        <span class="dropdown-arrow">▼</span>
                    </div>
                    
                    <div class="dropdown-menu" id="menu_empleado">
                        <div class="dropdown-search-box">
                            <input type="text" id="buscar_empleado" class="dropdown-search-input" placeholder="Buscar empleado..." autocomplete="off">
                        </div>
                        <ul id="lista_empleados" class="dropdown-options">
                            <div class="dropdown-empty">Escriba para buscar...</div>
                        </ul>
                    </div>
                    
                    <input type="hidden" name="employee_id" id="employee_id" required>
                </div>
            </div>

            <div class="form-group mb-4">
                <label class="font-medium" style="display: block; margin-bottom: 0.5rem;">Material o Herramienta:</label>
                <div class="searchable-dropdown" id="dropdown_material">
                    
                    <div class="dropdown-header" id="header_material">
                        <span class="dropdown-selected" id="selected_material">Seleccione un material...</span>
                        <span class="dropdown-arrow">▼</span>
                    </div>
                    
                    <div class="dropdown-menu" id="menu_material">
                        <div class="dropdown-search-box">
                            <input type="text" id="buscar_material" class="dropdown-search-input" placeholder="Buscar SKU o nombre..." autocomplete="off">
                        </div>
                        <ul id="lista_materiales" class="dropdown-options">
                            <div class="dropdown-empty">Escriba para buscar...</div>
                        </ul>
                    </div>
                    
                    <input type="hidden" name="item_id" id="item_id" required>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1rem;" class="mb-4">
                <div>
                    <label for="cantidad" class="font-medium" style="display: block; margin-bottom: 0.5rem;">Cantidad:</label>
                    <input type="number" name="cantidad" id="cantidad" class="form-control modern-input" value="1" min="1" required>
                </div>
                <div>
                    <label for="proyecto" class="font-medium" style="display: block; margin-bottom: 0.5rem;">Proyecto / Destino:</label>
                    <select name="proyecto_id" id="proyecto" class="form-control modern-input" required>
                        <option value="">Seleccione un proyecto...</option>
                        <?php foreach ($proyectos as $proyecto): ?>
                            <option value="<?= htmlspecialchars($proyecto->id) ?>">
                                <?= htmlspecialchars($proyecto->name) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-group mb-4" id="div_fecha_devolucion">
                <label for="fecha_esperada" class="font-medium text-warning" style="display: block; margin-bottom: 0.5rem;">⚠️ Fecha esperada de devolución:</label>
                <input type="datetime-local" name="expected_return_date" id="fecha_esperada" class="form-control modern-input">
            </div>

            <div class="form-group mb-4">
                <label for="notas" class="font-medium" style="display: block; margin-bottom: 0.5rem;">Observaciones físicas:</label>
                <textarea name="notas" id="notas" rows="2" class="form-control modern-input" placeholder="Ej. El equipo se entrega con raspones en la carcasa pero funcional..."></textarea>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 1rem; margin-top: 2rem;">
                <button type="reset" class="btn-action btn-secondary" onclick="resetHiddenFields()">Limpiar</button>
                <button type="submit" class="btn-action btn-primary">Registrar Salida</button>
            </div>
        </form>
    </div>
</div>

<script src="../public/js/ventanilla.js"></script>

<?php include_once '../includes/footer.php'; ?>