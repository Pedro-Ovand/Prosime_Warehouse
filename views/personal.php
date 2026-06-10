<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); } // CRÍTICO: Iniciar sesión primero
require_once '../includes/header.php'; 
require_once '../config/database.php'; 

$empleados = [];
$usuarios = [];
$error_db = null;

// Limpiamos el rol desde el servidor para evitar errores de espacios o minúsculas
$rol_actual = strtoupper(trim($_SESSION['role'] ?? 'ALMACENISTA'));
try {
    $db = new Database();
    $conn = $db->getConnection();
    
    $stmtEmp = $conn->query("SELECT id, first_name, paternal_last_name, maternal_last_name, position, COALESCE(is_active, 1) as is_active FROM employees ORDER BY first_name ASC");
    $empleados = $stmtEmp->fetchAll(PDO::FETCH_OBJ);

    $stmtUsu = $conn->query("SELECT id, email AS username, role, COALESCE(is_active, 1) as is_active FROM users ORDER BY email ASC");
    $usuarios = $stmtUsu->fetchAll(PDO::FETCH_OBJ);

} catch (PDOException $e) {
    error_log("Error al cargar directorio: " . $e->getMessage());
    $error_db = "Error al conectar con la base de datos.";
}
?>

<div class="main-content">
    
    <input type="hidden" id="current_user_role" value="<?= htmlspecialchars($rol_actual) ?>">

    <div class="dashboard-header mb-4">
        <h1>👥 Gestión de Personal</h1>
        <p class="text-muted">Alta, modificación y control de estatus de los trabajadores.</p>
    </div>

    <?php if($error_db): ?>
        <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid #ef4444; color: #ef4444; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
            ⚠️ <?= $error_db ?>
        </div>
    <?php endif; ?>

    <div class="command-deck-container" style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; align-items: start;">
        
        <div class="left-panel">
            <div class="v0-controls mb-4">
                <div class="v0-tabs">
                    <button class="v0-tab active" id="tab_empleado" onclick="switchTab('EMPLEADO')">👷‍♂️ Empleado</button>
                    <button class="v0-tab <?= $rol_actual !== 'ADMIN' ? 'btn-locked' : '' ?>" id="tab_usuario" onclick="switchTab('USUARIO')">🔐 Usuario</button>
                </div>
            </div>

            <div class="metric-card">
                <form action="../actions/personal/procesar_alta.php" method="POST" id="formPersonal">
                    <input type="hidden" name="tipo_alta" id="tipo_alta" value="EMPLEADO">
                    <input type="hidden" name="accion_form" id="accion_form" value="NUEVO">
                    <input type="hidden" name="registro_id" id="registro_id" value="">

                    <div id="seccion_empleado">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                            <h3 id="titulo_form_empleado" style="color: var(--prosime-blue); margin: 0;">Datos del Trabajador</h3>
                            <button type="button" class="btn_cancelar_edicion" onclick="cancelarEdicion()" style="display: none; background: none; border: none; color: #ef4444; cursor: pointer; font-size: 0.85rem; text-decoration: underline;">Cancelar Edición</button>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;" class="mb-4">
                            <div>
                                <label for="first_name" class="font-medium">Nombre(s):</label>
                                <input type="text" name="first_name" id="first_name" class="form-control modern-input" required>
                            </div>
                            <div>
                                <label for="paternal_last_name" class="font-medium">A. Paterno:</label>
                                <input type="text" name="paternal_last_name" id="paternal_last_name" class="form-control modern-input" required>
                            </div>
                            <div>
                                <label for="maternal_last_name" class="font-medium">A. Materno:</label>
                                <input type="text" name="maternal_last_name" id="maternal_last_name" class="form-control modern-input" required>
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1rem;" class="mb-4">
                            <div class="form-group">
                                <label for="position" class="font-medium">Puesto / Cuadrilla:</label>
                                <input type="text" name="position" id="position" class="form-control modern-input" placeholder="Ej. Soldador / Mantenimiento">
                            </div>
                            
                            <div class="form-group div_estatus" style="display: none;">
                                <label for="status_emp" class="font-medium">Estatus:</label>
                                <select name="status_emp" id="status_emp" class="form-control modern-input">
                                    <option value="ACTIVO">Activo</option>
                                    <option value="INACTIVO">Inactivo (Baja)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div id="seccion_usuario" style="display: none;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                            <h3 id="titulo_form_usuario" style="color: #10b981; margin: 0;">Credenciales de Acceso</h3>
                            <button type="button" class="btn_cancelar_edicion" onclick="cancelarEdicion()" style="display: none; background: none; border: none; color: #ef4444; cursor: pointer; font-size: 0.85rem; text-decoration: underline;">Cancelar Edición</button>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;" class="mb-4">
                            <div>
                                <label for="username" class="font-medium">Usuario (Email):</label>
                                <input type="email" name="username" id="username" class="form-control modern-input">
                            </div>
                            <div>
                                <label for="password" class="font-medium" id="lbl_password">Contraseña Temporal:</label>
                                <input type="password" name="password" id="password" class="form-control modern-input" placeholder="Llenar solo si desea cambiarla">
                            </div>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1rem;" class="mb-4">
                            <div class="form-group">
                                <label for="role" class="font-medium">Nivel de Acceso (Rol):</label>
                                <select name="role" id="role" class="form-control modern-input">
                                    <option value="ALMACENISTA">Almacenista (Operación)</option>
                                    <option value="ADMIN">Administrador (Total)</option>
                                </select>
                            </div>

                            <div class="form-group div_estatus" style="display: none;">
                                <label for="status_usu" class="font-medium">Estatus:</label>
                                <select name="status_usu" id="status_usu" class="form-control modern-input">
                                    <option value="ACTIVO">Con Acceso</option>
                                    <option value="INACTIVO">Sin Acceso (Bloqueado)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div style="display: flex; justify-content: flex-end; gap: 1rem; margin-top: 1rem;">
                        <button type="submit" class="btn-action btn-primary" id="btn_submit">Registrar Empleado</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="right-panel">
            <div class="metric-card" style="height: 100%;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                    <h3 style="margin: 0;">📇 Directorio Activo</h3>
                    <div class="v0-tabs" style="padding: 0.15rem;">
                        <button class="v0-tab active" id="tab_dir_emp" onclick="switchDirectory('EMP')" style="padding: 0.3rem 0.8rem;">Empleados</button>
                        <button class="v0-tab <?= $rol_actual !== 'ADMIN' ? 'btn-locked' : '' ?>" id="tab_dir_usu" onclick="switchDirectory('USU')" style="padding: 0.3rem 0.8rem;">Usuarios</button>
                    </div>
                </div>

                <div style="margin-bottom: 1rem;">
                    <div class="v0-search mb-2" style="max-width: 100%;">
                        <span class="v0-search-icon">🔍</span>
                        <input type="text" id="buscadorDirectorio" class="v0-search-input modern-input" style="border-radius: 999px; padding-left: 2.5rem;" placeholder="Buscar por nombre, puesto o rol..." onkeyup="filtrarDirectorio()">
                    </div>
                    
                    <div class="custom-checkbox-wrapper">
                        <input type="checkbox" id="chk_inactivos" class="custom-checkbox" onchange="filtrarDirectorio()">
                        <label for="chk_inactivos" style="font-size: 0.85rem; color: var(--text-muted); cursor: pointer; user-select: none;">
                            Mostrar personal inactivo (dados de baja o bloqueados)
                        </label>
                    </div>
                </div>

                <div id="vista_dir_emp" style="max-height: 400px; overflow-y: auto;">
                    <table class="modern-table" style="width: 100%;">
                        <tbody>
                            <?php if(empty($empleados)): ?>
                                <tr><td class="text-center text-muted" style="padding: 2rem;">No hay empleados registrados.</td></tr>
                            <?php else: foreach($empleados as $emp): 
                                $isActivo = ($emp->is_active == 1);
                            ?>
                                <tr class="fila-directorio" data-status="<?= $isActivo ? 'ACTIVO' : 'INACTIVO' ?>">
                                    <td>
                                        <div style="font-weight: 600; <?= !$isActivo ? 'color: #9ca3af; text-decoration: line-through;' : '' ?>">
                                            <?= htmlspecialchars($emp->first_name . ' ' . $emp->paternal_last_name . ' ' . $emp->maternal_last_name) ?>
                                        </div>
                                        <div class="text-muted" style="font-size: 0.8rem;">
                                            <?= htmlspecialchars($emp->position ?? 'Sin puesto asignado') ?>
                                            <?= !$isActivo ? ' <span style="color:#ef4444; font-weight:bold;">(INACTIVO)</span>' : '' ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="action-btns">
                                            <button type="button" class="btn-icon btn-edit" title="Editar / Cambiar Estatus" 
                                                onclick="prepararEdicionEmpleado('<?= $emp->id ?>', '<?= htmlspecialchars(addslashes($emp->first_name)) ?>', '<?= htmlspecialchars(addslashes($emp->paternal_last_name)) ?>', '<?= htmlspecialchars(addslashes($emp->maternal_last_name)) ?>', '<?= htmlspecialchars(addslashes($emp->position ?? '')) ?>', '<?= $isActivo ? 'ACTIVO' : 'INACTIVO' ?>')">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>

                <div id="vista_dir_usu" style="display: none; max-height: 400px; overflow-y: auto;">
                    <table class="modern-table" style="width: 100%;">
                        <tbody>
                            <?php if(empty($usuarios)): ?>
                                <tr><td class="text-center text-muted" style="padding: 2rem;">No hay usuarios registrados.</td></tr>
                            <?php else: foreach($usuarios as $usu): 
                                $isActivo = ($usu->is_active == 1);
                                $rolColor = $usu->role === 'ADMIN' ? 'color: #ef4444;' : 'color: var(--prosime-blue);';
                            ?>
                                <tr class="fila-directorio" data-status="<?= $isActivo ? 'ACTIVO' : 'INACTIVO' ?>">
                                    <td>
                                        <div style="font-weight: 600; <?= !$isActivo ? 'color: #9ca3af; text-decoration: line-through;' : '' ?>">
                                            @<?= htmlspecialchars($usu->username) ?>
                                            <?= !$isActivo ? ' <span style="color:#ef4444; font-size: 0.75rem;">(BLOQUEADO)</span>' : '' ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="action-btns">
                                            <span style="font-size: 0.8rem; font-weight: bold; <?= $rolColor ?> margin-right: 1rem; align-self: center;"><?= htmlspecialchars($usu->role) ?></span>
                                            
                                            <button type="button" class="btn-icon btn-edit <?= $rol_actual !== 'ADMIN' ? 'btn-locked' : '' ?>" title="Editar / Bloquear Acceso"
                                                onclick="prepararEdicionUsuario('<?= $usu->id ?>', '<?= htmlspecialchars(addslashes($usu->username)) ?>', '<?= $usu->role ?>', '<?= $isActivo ? 'ACTIVO' : 'INACTIVO' ?>')">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>

<div id="modal_acceso_denegado" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.75); z-index: 9999; align-items: center; justify-content: center; backdrop-filter: blur(4px);">
    <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 12px; padding: 2rem; max-width: 400px; width: 90%; text-align: center; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2); animation: modalFadeIn 0.3s ease-out forwards;">
        
        <div style="width: 56px; height: 56px; background: rgba(239, 68, 68, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.25rem;">
            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/>
                <path d="M12 9v4"/><path d="M12 17h.01"/>
            </svg>
        </div>
        
        <h3 style="color: var(--text-main); margin-bottom: 0.5rem; font-size: 1.25rem;">Acceso Restringido</h3>
        <p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 1.5rem; line-height: 1.5;">
            Para poder acceder a este apartado, necesitas tener privilegios de <strong>Administrador</strong>.
        </p>
        
        <button onclick="cerrarModalAcceso()" class="btn-action btn-primary" style="width: 100%; justify-content: center; padding: 0.75rem;">
            Entendido
        </button>
    </div>
</div>

<style>
    /* Animación de entrada para el modal */
    @keyframes modalFadeIn {
        from { opacity: 0; transform: translateY(-20px) scale(0.95); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }
</style>


<script src="../public/js/personal.js?v=<?php echo time(); ?>"></script>

<?php include_once '../includes/footer.php'; ?>