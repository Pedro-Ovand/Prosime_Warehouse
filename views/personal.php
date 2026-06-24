<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); } // CRÍTICO: Iniciar sesión primero
require_once '../includes/header.php'; 
require_once '../config/database.php'; 

$empleados = [];
$usuarios = [];
$contratistas = [];
$error_db = null;

$rol_actual = strtoupper(trim($_SESSION['role'] ?? 'ALMACENISTA'));
try {
    $db = new Database();
    $conn = $db->getConnection();
    
    $stmtEmp = $conn->query("SELECT id, first_name, paternal_last_name, maternal_last_name, position, COALESCE(is_active, 1) as is_active FROM employees ORDER BY first_name ASC");
    $empleados = $stmtEmp->fetchAll(PDO::FETCH_OBJ);

    $stmtUsu = $conn->query("SELECT id, email AS username, role, COALESCE(is_active, 1) as is_active FROM users ORDER BY email ASC");
    $usuarios = $stmtUsu->fetchAll(PDO::FETCH_OBJ);

    // 🛡️ Traemos la lista de contratistas externos
    $stmtCon = $conn->query("SELECT id, first_name, paternal_last_name, maternal_last_name, company_name, COALESCE(is_active, 1) as is_active FROM contractors ORDER BY first_name ASC");
    $contratistas = $stmtCon->fetchAll(PDO::FETCH_OBJ);

} catch (PDOException $e) {
    error_log("Error al cargar directorio: " . $e->getMessage());
    $error_db = "Error al conectar con la base de datos.";
}
?>

<div class="main-content">
    
    <input type="hidden" id="current_user_role" value="<?= htmlspecialchars($rol_actual) ?>">

    <?php if($error_db): ?>
        <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid #ef4444; color: #ef4444; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; margin-right: 0.5rem;"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
            <?= $error_db ?>
        </div>
    <?php endif; ?>

    <?php if(isset($_SESSION['mensaje_exito'])): ?>
        <div style="background: rgba(34, 197, 94, 0.1); color: #166534; padding: 1rem; border-radius: 8px; margin-bottom: 1rem; border: 1px solid rgba(34, 197, 94, 0.2);">
            <?= $_SESSION['mensaje_exito']; unset($_SESSION['mensaje_exito']); ?>
        </div>
    <?php endif; ?>

    <div class="command-deck-container" style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; align-items: start;">
        
        <div class="left-panel">
            <div class="metric-card">
                
                <div class="text-center" style="margin-bottom: 2rem; padding-bottom: 2rem; border-bottom: 1px solid var(--border-color);">
                    <div style="display: inline-flex; align-items: center; justify-content: center; width: 56px; height: 56px; background-color: rgba(46, 49, 146, 0.08); color: var(--prosime-blue); border-radius: 16px; margin-bottom: 1rem;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                    </div>
                    <h1 class="apple-display-lg" style="margin-bottom: 0.5rem; font-size: 28px;">Gestión de Personal</h1>
                    <p class="text-muted" style="margin: 0; font-size: 15px;">Alta, modificación y control de estatus de los trabajadores.</p>
                </div>

                <div style="padding-bottom: 1.5rem; border-bottom: 1px solid var(--border-color); margin-bottom: 1.5rem; display: flex; justify-content: center;">
                    <div class="apple-segmented-control">
                        <label class="apple-segment-label">
                            <input type="radio" name="tabs_personal" id="tab_empleado_radio" value="EMPLEADO" checked onchange="switchTab('EMPLEADO')">
                            <span class="apple-segment-text" style="display: flex; align-items: center; gap: 0.5rem;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 18v-2a4 4 0 0 1 4-4h12a4 4 0 0 1 4 4v2"/><circle cx="12" cy="7" r="4"/><path d="M8 7v-2a4 4 0 0 1 8 0v2"/></svg>
                                Empleado
                            </span>
                        </label>
                        <label class="apple-segment-label">
                            <input type="radio" name="tabs_personal" id="tab_contratista_radio" value="CONTRATISTA" onchange="switchTab('CONTRATISTA')">
                            <span class="apple-segment-text" style="display: flex; align-items: center; gap: 0.5rem;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/></svg>
                                Contratista
                            </span>
                        </label>
                        <label class="apple-segment-label" <?= $rol_actual !== 'ADMIN' ? 'onclick="event.preventDefault(); verificarPermisosAdmin();"' : '' ?>>
                            <input type="radio" name="tabs_personal" id="tab_usuario_radio" value="USUARIO" <?= $rol_actual === 'ADMIN' ? 'onchange="switchTab(\'USUARIO\')"' : '' ?> <?= $rol_actual !== 'ADMIN' ? 'disabled' : '' ?>>
                            <span class="apple-segment-text" style="display: flex; align-items: center; gap: 0.5rem; <?= $rol_actual !== 'ADMIN' ? 'opacity: 0.5; cursor: not-allowed;' : '' ?>">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                Usuario
                            </span>
                        </label>
                    </div>
                </div>

                <form action="../actions/personal/procesar_alta.php" method="POST" id="formPersonal">
                    <input type="hidden" name="tipo_alta" id="tipo_alta" value="EMPLEADO">
                    <input type="hidden" name="accion_form" id="accion_form" value="NUEVO">
                    <input type="hidden" name="registro_id" id="registro_id" value="">

                    <div id="seccion_empleado">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                            <h3 id="titulo_form_empleado" style="color: var(--prosime-blue); margin: 0;">Datos del Trabajador</h3>
                            <button type="button" class="btn_cancelar_edicion" onclick="cancelarEdicion()" style="display: none; background: #ef4444; border: none; color: #ffffff; cursor: pointer; font-size: 0.85rem; width: 130px; height: 40px; border-radius: 20px; text-decoration: none; font-weight: bold;">Cancelar Edición</button>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;" class="mb-4">
                            <div>
                                <label for="first_name" class="font-medium">Nombre(s):</label>
                                <input type="text" name="first_name" id="first_name" class="modern-input" required>
                            </div>
                            <div>
                                <label for="paternal_last_name" class="font-medium">A. Paterno:</label>
                                <input type="text" name="paternal_last_name" id="paternal_last_name" class="modern-input" required>
                            </div>
                            <div>
                                <label for="maternal_last_name" class="font-medium">A. Materno:</label>
                                <input type="text" name="maternal_last_name" id="maternal_last_name" class="modern-input">
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1rem;" class="mb-4">
                            <div class="form-group">
                                <label for="position" class="font-medium">Puesto / Cuadrilla:</label>
                                <input type="text" name="position" id="position" class="modern-input" placeholder="Ej. Soldador / Mantenimiento">
                            </div>
                            <div class="form-group div_estatus" style="display: none;">
                                <label for="status_emp" class="font-medium">Estatus:</label>
                                <select name="status_emp" id="status_emp" class="modern-input">
                                    <option value="ACTIVO">Activo</option>
                                    <option value="INACTIVO">Inactivo (Baja)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div id="seccion_contratista" style="display: none;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                            <h3 id="titulo_form_contratista" style="color: #ea580c; margin: 0;">Datos del Personal Externo</h3>
                            <button type="button" class="btn_cancelar_edicion" onclick="cancelarEdicion()" style="display: none; background: #ef4444; border: none; color: #ffffff; cursor: pointer; font-size: 0.85rem; width: 130px; height: 40px; border-radius: 20px; text-decoration: none; font-weight: bold;">Cancelar Edición</button>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;" class="mb-4">
                            <div>
                                <label for="c_first_name" class="font-medium">Nombre(s):</label>
                                <input type="text" name="c_first_name" id="c_first_name" class="modern-input">
                            </div>
                            <div>
                                <label for="c_paternal_last_name" class="font-medium">A. Paterno:</label>
                                <input type="text" name="c_paternal_last_name" id="c_paternal_last_name" class="modern-input">
                            </div>
                            <div>
                                <label for="c_maternal_last_name" class="font-medium">A. Materno:</label>
                                <input type="text" name="c_maternal_last_name" id="c_maternal_last_name" class="modern-input">
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1rem;" class="mb-4">
                            <div class="form-group">
                                <label for="company_name" class="font-medium">Empresa Contratista / Razón Social:</label>
                                <input type="text" name="company_name" id="company_name" class="modern-input" placeholder="Ej. Herrería Ramírez / Elevadores Otis">
                            </div>
                            <div class="form-group div_estatus" style="display: none;">
                                <label for="status_con" class="font-medium">Estatus:</label>
                                <select name="status_con" id="status_con" class="modern-input">
                                    <option value="ACTIVO">Autorizado</option>
                                    <option value="INACTIVO">Vetado / Bloqueado</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div id="seccion_usuario" style="display: none;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                            <h3 id="titulo_form_usuario" style="color: var(--color-success); margin: 0;">Credenciales de Acceso</h3>
                            <button type="button" class="btn_cancelar_edicion" onclick="cancelarEdicion()" style="display: none; background: none; border: none; color: #ef4444; cursor: pointer; font-size: 0.85rem; text-decoration: underline;">Cancelar Edición</button>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;" class="mb-4">
                            <div>
                                <label for="username" class="font-medium">Usuario (Email):</label>
                                <input type="email" name="username" id="username" class="modern-input">
                            </div>
                            <div>
                                <label for="password" class="font-medium" id="lbl_password">Contraseña Temporal:</label>
                                <input type="password" name="password" id="password" class="modern-input" placeholder="Llenar solo si desea cambiarla">
                            </div>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1rem;" class="mb-4">
                            <div class="form-group">
                                <label for="role" class="font-medium">Nivel de Acceso (Rol):</label>
                                <select name="role" id="role" class="modern-input">
                                    <option value="ALMACENISTA">Almacenista (Operación)</option>
                                    <option value="ADMIN">Administrador (Total)</option>
                                </select>
                            </div>
                            <div class="form-group div_estatus" style="display: none;">
                                <label for="status_usu" class="font-medium">Estatus:</label>
                                <select name="status_usu" id="status_usu" class="modern-input">
                                    <option value="ACTIVO">Con Acceso</option>
                                    <option value="INACTIVO">Sin Acceso (Bloqueado)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div style="display: flex; justify-content: flex-end; gap: 1rem; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--border-color);">
                        <button type="submit" class="btn-apple-pill" id="btn_submit">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                            Registrar Empleado
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="right-panel">
            <div class="metric-card" style="height: 100%;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                    
                    <h3 style="margin: 0; display: flex; align-items: center; gap: 0.5rem;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                        Directorio Activo
                    </h3>
                    
                    <div class="apple-segmented-control" style="transform: scale(0.85); transform-origin: right center;">
                        <label class="apple-segment-label">
                            <input type="radio" name="dir_tabs" id="tab_dir_emp" value="EMP" checked onchange="switchDirectory('EMP')">
                            <span class="apple-segment-text">Empleados</span>
                        </label>
                        <label class="apple-segment-label">
                            <input type="radio" name="dir_tabs" id="tab_dir_con" value="CON" onchange="switchDirectory('CON')">
                            <span class="apple-segment-text">Contratistas</span>
                        </label>
                        <label class="apple-segment-label">
                            <input type="radio" name="dir_tabs" id="tab_dir_usu" value="USU" onchange="switchDirectory('USU')">
                            <span class="apple-segment-text">Usuarios</span>
                        </label>
                    </div>
                </div>

                <div style="margin-bottom: 1rem;">
                    <div class="v0-search mb-2" style="max-width: 100%;">
                        <span class="v0-search-icon" style="display: flex; align-items: center; justify-content: center;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                        </span>
                        <input type="text" id="buscadorDirectorio" class="modern-input" style="border-radius: 999px; padding-left: 2.5rem;" placeholder="Buscar por nombre, puesto, empresa o rol..." onkeyup="filtrarDirectorioLocal()">
                    </div>
                    
                    <div class="custom-checkbox-wrapper">
                        <input type="checkbox" id="chk_inactivos" class="custom-checkbox" onchange="filtrarDirectorioLocal()">
                        <label for="chk_inactivos" style="font-size: 0.85rem; color: var(--text-muted); cursor: pointer; user-select: none;">
                            Mostrar personal inactivo (dados de baja o bloqueados)
                        </label>
                    </div>
                </div>

                <div id="vista_dir_emp" class="apple-scrollbar" style="max-height: 500px; overflow-y: auto;">
                    <table class="modern-table" style="width: 100%;">
                        <tbody>
                            <?php if(empty($empleados)): ?>
                                <tr><td class="text-center text-muted" style="padding: 2rem;">No hay empleados registrados.</td></tr>
                            <?php else: foreach($empleados as $emp): 
                                $isActivo = ($emp->is_active == 1);
                            ?>
                                <tr class="fila-directorio" data-status="<?= $isActivo ? 'ACTIVO' : 'INACTIVO' ?>" style="<?= !$isActivo ? 'display: none;' : '' ?>">
                                    <td>
                                        <div class="searchable-text" style="font-weight: 600; <?= !$isActivo ? 'color: #9ca3af; text-decoration: line-through;' : '' ?>">
                                            <?= htmlspecialchars($emp->first_name . ' ' . $emp->paternal_last_name . ' ' . $emp->maternal_last_name) ?>
                                        </div>
                                        <div class="text-muted searchable-text" style="font-size: 0.8rem;">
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

                <div id="vista_dir_con" class="apple-scrollbar" style="display: none; max-height: 500px; overflow-y: auto;">
                    <table class="modern-table" style="width: 100%;">
                        <tbody>
                            <?php if(empty($contratistas)): ?>
                                <tr><td class="text-center text-muted" style="padding: 2rem;">No hay contratistas registrados.</td></tr>
                            <?php else: foreach($contratistas as $con): 
                                $isActivo = ($con->is_active == 1);
                            ?>
                                <tr class="fila-directorio" data-status="<?= $isActivo ? 'ACTIVO' : 'INACTIVO' ?>" style="<?= !$isActivo ? 'display: none;' : '' ?>">
                                    <td>
                                        <div class="searchable-text" style="font-weight: 600; <?= !$isActivo ? 'color: #9ca3af; text-decoration: line-through;' : '' ?>">
                                            <?= htmlspecialchars($con->first_name . ' ' . $con->paternal_last_name . ' ' . $con->maternal_last_name) ?>
                                        </div>
                                        <div class="text-muted searchable-text" style="font-size: 0.8rem; font-weight: bold; color: #ea580c;">
                                            Empresa: <?= htmlspecialchars($con->company_name) ?>
                                            <?= !$isActivo ? ' <span style="color:#ef4444; font-weight:bold;">(BLOQUEADO)</span>' : '' ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="action-btns">
                                            <button type="button" class="btn-icon btn-edit" title="Editar / Cambiar Estatus" 
                                                onclick="prepararEdicionContratista('<?= $con->id ?>', '<?= htmlspecialchars(addslashes($con->first_name)) ?>', '<?= htmlspecialchars(addslashes($con->paternal_last_name)) ?>', '<?= htmlspecialchars(addslashes($con->maternal_last_name)) ?>', '<?= htmlspecialchars(addslashes($con->company_name)) ?>', '<?= $isActivo ? 'ACTIVO' : 'INACTIVO' ?>')">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>

                <div id="vista_dir_usu" class="apple-scrollbar" style="display: none; max-height: 500px; overflow-y: auto;">
                    <table class="modern-table" style="width: 100%;">
                        <tbody>
                            <?php if(empty($usuarios)): ?>
                                <tr><td class="text-center text-muted" style="padding: 2rem;">No hay usuarios registrados.</td></tr>
                            <?php else: foreach($usuarios as $usu): 
                                $isActivo = ($usu->is_active == 1);
                                $rolColor = $usu->role === 'ADMIN' ? 'color: #ef4444;' : 'color: var(--prosime-blue);';
                            ?>
                                <tr class="fila-directorio" data-status="<?= $isActivo ? 'ACTIVO' : 'INACTIVO' ?>" style="<?= !$isActivo ? 'display: none;' : '' ?>">
                                    <td>
                                        <div class="searchable-text" style="font-weight: 600; <?= !$isActivo ? 'color: #9ca3af; text-decoration: line-through;' : '' ?>">
                                            <?= htmlspecialchars($usu->username) ?>
                                            <?= !$isActivo ? ' <span style="color:#ef4444; font-size: 0.75rem;">(BLOQUEADO)</span>' : '' ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="action-btns">
                                            <span class="searchable-text" style="font-size: 0.8rem; font-weight: bold; <?= $rolColor ?> margin-right: 1rem; align-self: center;"><?= htmlspecialchars($usu->role) ?></span>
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
            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
        </div>
        <h3 style="color: var(--text-main); margin-bottom: 0.5rem; font-size: 1.25rem;">Acceso Restringido</h3>
        <p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 1.5rem; line-height: 1.5;">
            Para poder acceder a este apartado, necesitas tener privilegios de <strong>Administrador</strong>.
        </p>
        <button onclick="cerrarModalAcceso()" class="btn-apple-pill" style="width: 100%; justify-content: center; padding: 0.75rem;">Entendido</button>
    </div>
</div>

<div id="modal_alerta_email" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); z-index: 9999; align-items: center; justify-content: center; backdrop-filter: blur(4px);">
    <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 16px; padding: 2.5rem; max-width: 420px; width: 90%; text-align: center; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); animation: modalPersonalFade 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards;">
        
        <div style="width: 64px; height: 64px; background: rgba(245, 158, 11, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/>
                <path d="M12 9v4"/><path d="M12 17h.01"/>
            </svg>
        </div>
        
        <h3 style="color: var(--text-main); margin-bottom: 0.75rem; font-size: 1.35rem; font-weight: 600;">Formato de Usuario Inválido</h3>
        <p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 2rem; line-height: 1.6;">
            Por la seguridad del sistema, el nombre de usuario debe tener formato de correo electronico y terminar obligatoriamente en <strong style="color: var(--text-main); background: rgba(0,0,0,0.04); padding: 0.2rem 0.4rem; border-radius: 4px;">.com</strong>
            <br><span style="font-size: 0.85rem; display:block; margin-top: 0.5rem; color: var(--prosime-blue);">Ejemplo: nombre@prosime.com</span>
        </p>
        
        <button type="button" onclick="cerrarModalEmail()" class="btn-apple-pill" style="width: 100%; justify-content: center; padding: 0.8rem; background: #d97706; border-color: #d97706;">
            Corregir Registro
        </button>
    </div>
</div>

<style>
    @keyframes modalPersonalFade {
        from { opacity: 0; transform: translateY(15px) scale(0.97); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }
</style>

<script src="../public/js/personal.js?v=<?php echo time(); ?>"></script>

<script>
    function switchTab(tipo) {
        const secEmpleado = document.getElementById('seccion_empleado');
        const secContratista = document.getElementById('seccion_contratista');
        const secUsuario = document.getElementById('seccion_usuario');
        const hiddenTipo = document.getElementById('tipo_alta');
        const btnSubmit = document.getElementById('btn_submit');

        hiddenTipo.value = tipo;
        btnSubmit.style.display = 'inline-flex';

        // Reseteamos validaciones requeridas antes de activar la pestaña correcta
        document.getElementById('first_name').required = false;
        document.getElementById('paternal_last_name').required = false;
        document.getElementById('c_first_name').required = false;
        document.getElementById('c_paternal_last_name').required = false;
        document.getElementById('company_name').required = false;
        document.getElementById('username').required = false;
        document.getElementById('password').required = false;

        if (tipo === 'EMPLEADO') {
            secEmpleado.style.display = 'block';
            secContratista.style.display = 'none';
            secUsuario.style.display = 'none';

            btnSubmit.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg> Registrar Empleado`;
            
            
            document.getElementById('first_name').required = true;
            document.getElementById('paternal_last_name').required = true;

        } else if (tipo === 'CONTRATISTA') {
            secEmpleado.style.display = 'none';
            secContratista.style.display = 'block';
            secUsuario.style.display = 'none';

            btnSubmit.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/></svg> Registrar Contratista`;
            btnSubmit.style.backgroundColor = '#ea580c'; // Color Naranja para Contratistas
            
            document.getElementById('c_first_name').required = true;
            document.getElementById('c_paternal_last_name').required = true;
            document.getElementById('company_name').required = true;

        } else if (tipo === 'USUARIO') {
            secEmpleado.style.display = 'none';
            secContratista.style.display = 'none';
            secUsuario.style.display = 'block';

            btnSubmit.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg> Crear Usuario de Sistema`;
            btnSubmit.style.backgroundColor = 'var(--color-success)';

            document.getElementById('username').required = true;
            if(document.getElementById('accion_form').value === 'NUEVO') {
                document.getElementById('password').required = true;
            }
        }
    }

    function switchDirectory(tipo) {
        document.getElementById('vista_dir_emp').style.display = (tipo === 'EMP') ? 'block' : 'none';
        document.getElementById('vista_dir_con').style.display = (tipo === 'CON') ? 'block' : 'none';
        document.getElementById('vista_dir_usu').style.display = (tipo === 'USU') ? 'block' : 'none';
        filtrarDirectorioLocal();
    }

    function filtrarDirectorioLocal() {
        const inputBusqueda = document.getElementById('buscadorDirectorio').value.toLowerCase();
        const mostrarInactivos = document.getElementById('chk_inactivos').checked;
        const tablas = ['vista_dir_emp', 'vista_dir_con', 'vista_dir_usu'];
        
        tablas.forEach(tablaId => {
            const filas = document.querySelectorAll(`#${tablaId} .fila-directorio`);
            filas.forEach(fila => {
                const status = fila.getAttribute('data-status');
                const textosBuscables = fila.querySelectorAll('.searchable-text');
                let textoFila = '';
                textosBuscables.forEach(t => textoFila += t.textContent.toLowerCase() + ' ');

                const coincideBusqueda = textoFila.includes(inputBusqueda);
                const debeMostrarPorStatus = mostrarInactivos || status === 'ACTIVO';

                if (coincideBusqueda && debeMostrarPorStatus) {
                    fila.style.display = ''; 
                } else {
                    fila.style.display = 'none'; 
                }
            });
        });
    }

    document.addEventListener('DOMContentLoaded', filtrarDirectorioLocal);
</script>

<?php include_once '../includes/footer.php'; ?>