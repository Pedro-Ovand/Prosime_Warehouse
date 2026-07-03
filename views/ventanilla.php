<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); }

$rol_actual = strtoupper(trim($_SESSION['role'] ?? 'ALMACENISTA'));

if ($rol_actual === 'VISUALIZADOR') {
    $_SESSION['mensaje_error'] = "Acceso Denegado: Tu rol de Visualizador no permite ingresar mercancía al sistema.";
    header("Location: dashboard.php");
}
require_once '../includes/header.php'; 
require_once '../config/database.php';

try {
    $dbConfig = new Database();
    $conn = $dbConfig->getConnection();
    
    $stmtProyectos = $conn->query("SELECT id, project_name AS name FROM projects WHERE status = 'ACTIVO' ORDER BY project_name ASC");
    $proyectos = $stmtProyectos->fetchAll();
} catch (PDOException $e) {
    error_log("Error cargando proyectos en ventanilla: " . $e->getMessage());
    $proyectos = [];
}
?>

<div class="main-content">
    
    <div class="metric-card" style="max-width: 800px; margin: 2rem auto;">
        
        <div class="text-center" style="margin-bottom: 2rem; padding-bottom: 2rem; border-bottom: 1px solid var(--border-color);">
            <div style="display: inline-flex; align-items: center; justify-content: center; width: 56px; height: 56px; background-color: rgba(46, 49, 146, 0.08); color: var(--prosime-blue); border-radius: 16px; margin-bottom: 1rem;">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" x2="12" y1="3" y2="15"/></svg>
            </div>
            <h1 class="apple-display-lg" style="margin-bottom: 0.5rem; font-size: 28px;">Ventanilla Operativa</h1>
            <p class="text-muted" style="margin: 0; font-size: 15px;">Registro de salida de herramientas y entrega de consumibles.</p>
        </div>

        <div style="padding-bottom: 1.5rem; border-bottom: 1px solid var(--border-color); margin-bottom: 1.5rem; display: flex; justify-content: center;">
            <div class="apple-segmented-control">
                <label class="apple-segment-label">
                    <input type="radio" name="tipo_operacion" id="op_prestamo" value="PRESTAMO" checked onchange="toggleFormMode()">
                    <span class="apple-segment-text">Herramienta General</span>
                </label>
                <label class="apple-segment-label">
                    <input type="radio" name="tipo_operacion" id="op_consumible" value="CONSUMIBLE" onchange="toggleFormMode()">
                    <span class="apple-segment-text">Consumible</span>
                </label>
            </div>
        </div>

        <form action="../actions/despachos/procesar_salida.php" method="POST" id="formVentanilla">
            
            <div class="form-group mb-4">
                <label class="font-medium" style="display: block; margin-bottom: 0.5rem;">Responsable (Empleado / Supervisor):</label>
                <div class="searchable-dropdown" id="dropdown_empleado">
                    <div class="dropdown-header modern-input" id="header_empleado" style="padding: 0.75rem 1rem;">
                        <span class="dropdown-selected" id="selected_empleado">Seleccione un empleado...</span>
                        <span class="dropdown-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                        </span>
                    </div>
                    
                    <div class="dropdown-menu" id="menu_empleado">
                        <div class="dropdown-search-box">
                            <input type="text" id="buscar_empleado" class="dropdown-search-input" placeholder="Buscar empleado..." autocomplete="off">
                        </div>
                        <ul id="lista_empleados" class="dropdown-options apple-scrollbar">
                            <div class="dropdown-empty">Escriba para buscar...</div>
                        </ul>
                    </div>
                    <input type="hidden" name="employee_id" id="employee_id" required>
                </div>
            </div>

            <div class="form-group mb-4">
                <label class="font-medium" style="display: block; margin-bottom: 0.5rem;">Material o Herramienta:</label>
                <div class="searchable-dropdown" id="dropdown_material">
                    <div class="dropdown-header modern-input" id="header_material" style="padding: 0.75rem 1rem;">
                        <span class="dropdown-selected" id="selected_material">Seleccione un material...</span>
                        <span class="dropdown-arrow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                        </span>
                    </div>
                    
                    <div class="dropdown-menu" id="menu_material">
                        <div class="dropdown-search-box">
                            <input type="text" id="buscar_material" class="dropdown-search-input" placeholder="Buscar SKU o nombre..." autocomplete="off">
                        </div>
                        <ul id="lista_materiales" class="dropdown-options apple-scrollbar">
                            <div class="dropdown-empty">Escriba para buscar...</div>
                        </ul>
                    </div>
                    <input type="hidden" name="item_id" id="item_id" required>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1.5rem;" class="mb-4">
                <div>
                    <label for="cantidad" class="font-medium" style="display: block; margin-bottom: 0.5rem;">Cantidad:</label>
                    <input type="number" name="cantidad" id="cantidad" class="modern-input" placeholder="Ej. 1" min="1" required style="padding: 0.75rem 1rem;">
                </div>
                <div>
                    <label for="proyecto" class="font-medium" style="display: block; margin-bottom: 0.5rem;">Proyecto / Destino (Opcional):</label>
                    <select name="proyecto_id" id="proyecto" class="modern-input text-placeholder" style="padding: 0.75rem 1rem;" onchange="this.classList.toggle('text-placeholder', this.value === '')">
                        <option value="" style="color: #9ca3af;">Ninguno / Uso Interno...</option>
                        <?php foreach ($proyectos as $proyecto): ?>
                            <option value="<?= htmlspecialchars($proyecto->id) ?>" style="color: var(--text-main);">
                                <?= htmlspecialchars($proyecto->name) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-group mb-4" id="div_fecha_devolucion">
                <label for="fecha_esperada" class="font-medium" style="display: block; margin-bottom: 0.5rem; color: #d97706;">
                    <span style="display: inline-flex; align-items: center; gap: 0.4rem;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
                        Fecha esperada de devolución:
                    </span>
                </label>
                <input type="datetime-local" name="expected_return_date" id="fecha_esperada" class="modern-input text-placeholder" style="padding: 0.75rem 1rem;" onchange="this.classList.toggle('text-placeholder', this.value === '')">
            </div>

            <div class="form-group mb-4">
                <label for="notas" class="font-medium" style="display: block; margin-bottom: 0.5rem;">Observaciones físicas:</label>
                <textarea name="notas" id="notas" rows="3" class="modern-input" placeholder="Ej. El equipo se entrega con raspones en la carcasa pero funcional..." style="resize: vertical;"></textarea>
            </div>

            <div style="display: flex; justify-content: flex-end; align-items: center; gap: 1rem; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--border-color);">
                <button type="reset" class="btn-apple-secondary" onclick="resetHiddenFields(); setTimeout(() => { document.getElementById('proyecto').classList.add('text-placeholder'); document.getElementById('fecha_esperada').classList.add('text-placeholder'); }, 10);">
                    Limpiar
                </button>
                <button type="submit" class="btn-apple-pill">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" x2="12" y1="3" y2="15"/></svg>
                    <span>Registrar Salida</span>
                </button>
            </div>
        </form>
    </div>
</div>

<div id="modal_alerta_stock" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.75); z-index: 9999; align-items: center; justify-content: center; backdrop-filter: blur(4px);">
    <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 16px; padding: 2.5rem; max-width: 420px; width: 90%; text-align: center; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5); animation: modalPulse 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards;">
        <div style="width: 64px; height: 64px; background: rgba(239, 68, 68, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
        </div>
        <h3 style="color: var(--text-main); margin-bottom: 0.75rem; font-size: 1.4rem;">Stock Insuficiente</h3>
        <p style="color: var(--text-muted); font-size: 1rem; margin-bottom: 2rem; line-height: 1.5;">
            Estás intentando despachar <strong id="alerta_stock_pedido" style="color: var(--text-main);">0</strong> unidades, pero actualmente solo tienes <strong id="alerta_stock_disponible" style="color: #ef4444;">0</strong> en el inventario.
        </p>
        <button type="button" onclick="cerrarModalStock()" class="btn-apple-pill" style="width: 100%; justify-content: center; padding: 0.8rem; background: #ef4444; border-color: #ef4444;">
            Corregir Cantidad
        </button>
    </div>
</div>
<style>
    @keyframes modalPulse { 0% { opacity: 0; transform: scale(0.9); } 50% { transform: scale(1.02); } 100% { opacity: 1; transform: scale(1); } }
    
    /* Nueva regla: Fuerza el color gris para campos opcionales que están vacíos */
    input.text-placeholder, select.text-placeholder {
        color: #9ca3af !important;
    }
</style>

<script src="../public/js/ventanilla.js?v=<?php echo time(); ?>"></script>
<?php include_once '../includes/footer.php'; ?>