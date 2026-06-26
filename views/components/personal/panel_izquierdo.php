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
                <label class="apple-segment-label" <?= $rol_actual !== 'ADMIN' && $rol_actual !== 'SUPER_ADMIN' ? 'onclick="event.preventDefault(); verificarPermisosAdmin();"' : '' ?>>
                    <input type="radio" name="tabs_personal" id="tab_usuario_radio" value="USUARIO" <?= ($rol_actual === 'ADMIN' || $rol_actual === 'SUPER_ADMIN') ? 'onchange="switchTab(\'USUARIO\')"' : '' ?> <?= $rol_actual !== 'ADMIN' && $rol_actual !== 'SUPER_ADMIN' ? 'disabled' : '' ?>>
                    <span class="apple-segment-text" style="display: flex; align-items: center; gap: 0.5rem; <?= $rol_actual !== 'ADMIN' && $rol_actual !== 'SUPER_ADMIN' ? 'opacity: 0.5; cursor: not-allowed;' : '' ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        Usuario
                    </span>
                </label>
            </div>
        </div>

        <form action="../actions/personal/procesar_alta.php" method="POST" id="formPersonal" style="max-height: 550px; overflow-y: auto; overflow-x: hidden; padding-right: 0.5rem;" class="apple-scrollbar">
            <input type="hidden" name="tipo_alta" id="tipo_alta" value="EMPLEADO">
            <input type="hidden" name="accion_form" id="accion_form" value="NUEVO">
            <input type="hidden" name="registro_id" id="registro_id" value="">

            <div id="seccion_empleado">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                    <h3 id="titulo_form_empleado" style="color: var(--prosime-blue); margin: 0;">Datos del Trabajador</h3>
                    <button type="button" class="btn_cancelar_edicion" onclick="cancelarEdicion()" style="display: none; background: #ef4444; border: none; color: #ffffff; cursor: pointer; font-size: 0.85rem; width: 130px; height: 40px; border-radius: 20px; text-decoration: none; font-weight: bold;">Cancelar Edición</button>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;" class="mb-4">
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
                
                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;" class="mb-4">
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

                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;" class="mb-4">
                    <div>
                        <label for="u_first_name" class="font-medium">Nombre(s):</label>
                        <input type="text" name="u_first_name" id="u_first_name" class="modern-input" required>
                    </div>
                    <div>
                        <label for="u_paternal_last_name" class="font-medium">A. Paterno:</label>
                        <input type="text" name="u_paternal_last_name" id="u_paternal_last_name" class="modern-input" required>
                    </div>
                    <div>
                        <label for="u_maternal_last_name" class="font-medium">A. Materno:</label>
                        <input type="text" name="u_maternal_last_name" id="u_maternal_last_name" class="modern-input">
                    </div>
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
                            <option value="VISUALIZADOR">Visualizador (Solo lectura)</option>
                            <option value="ADMIN">Administrador (Total)</option>
                            <?php if($rol_actual === 'SUPER_ADMIN'): ?>
                                <option value="SUPER_ADMIN" style="color:#dc2626; font-weight:bold;">Super Administrador</option>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="form-group div_estatus" style="display: none;">
                        <label for="status_usu" class="font-medium">Estatus:</label>
                        <select name="status_usu" id="status_usu" class="modern-input" <?= $rol_actual !== 'SUPER_ADMIN' ? 'disabled title="Solo el Super Admin puede bloquear usuarios"' : '' ?>>
                            <option value="ACTIVO">Con Acceso</option>
                            <option value="INACTIVO">Sin Acceso (Bloqueado)</option>
                        </select>
                        <?php if($rol_actual !== 'SUPER_ADMIN'): ?>
                            <small style="color: #ef4444; font-size: 0.75rem; display: block; margin-top: 0.2rem;">Solo Super Admin puede cambiar el estatus.</small>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 1rem; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--border-color);">
                <button type="submit" class="btn-apple-pill" id="btn_submit" style="display: inline-flex !important;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                    Registrar Empleado
                </button>
            </div>
        </form>
    </div>
</div>