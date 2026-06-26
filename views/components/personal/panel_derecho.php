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
                        
                        // 🛡️ Lógica de colores por Rol
                        $rolColor = 'color: var(--prosime-blue);';
                        if($usu->role === 'SUPER_ADMIN') $rolColor = 'color: #dc2626;';
                        if($usu->role === 'ADMIN') $rolColor = 'color: #ea580c;';
                        if($usu->role === 'VISUALIZADOR') $rolColor = 'color: #16a34a;';
                        
                        // 🛡️ Lógica de Permisos de Edición
                        $puedeEditar = true;
                        if ($rol_actual !== 'SUPER_ADMIN' && $usu->role === 'SUPER_ADMIN') {
                            $puedeEditar = false;
                        }
                    ?>
                        <tr class="fila-directorio" data-status="<?= $isActivo ? 'ACTIVO' : 'INACTIVO' ?>" style="<?= !$isActivo ? 'display: none;' : '' ?>">
                            <td>
                                <div class="searchable-text" style="font-weight: 600; <?= !$isActivo ? 'color: #9ca3af; text-decoration: line-through;' : '' ?>">
                                    <?= htmlspecialchars(($usu->first_name ?? '') . ' ' . ($usu->paternal_last_name ?? '') . ' ' . ($usu->maternal_last_name ?? '')) ?: 'Usuario sin nombre' ?>
                                </div>
                                <div class="text-muted searchable-text" style="font-size: 0.8rem;">
                                    <?= htmlspecialchars($usu->username) ?>
                                    <?= !$isActivo ? ' <span style="color:#ef4444; font-weight:bold;">(BLOQUEADO)</span>' : '' ?>
                                </div>
                            </td>
                            <td>
                                <div class="action-btns">
                                    <span class="searchable-text" style="font-size: 0.8rem; font-weight: bold; <?= $rolColor ?> margin-right: 1rem; align-self: center;"><?= htmlspecialchars(str_replace('_', ' ', $usu->role)) ?></span>
                                    
                                    <?php if($puedeEditar): ?>
                                        <button type="button" class="btn-icon btn-edit <?= ($rol_actual !== 'ADMIN' && $rol_actual !== 'SUPER_ADMIN') ? 'btn-locked' : '' ?>" title="Editar / Bloquear Acceso"
                                            onclick="prepararEdicionUsuario(
                                                '<?= $usu->id ?>', 
                                                '<?= htmlspecialchars(addslashes($usu->first_name ?? '')) ?>', 
                                                '<?= htmlspecialchars(addslashes($usu->paternal_last_name ?? '')) ?>', 
                                                '<?= htmlspecialchars(addslashes($usu->maternal_last_name ?? '')) ?>', 
                                                '<?= htmlspecialchars(addslashes($usu->username)) ?>', 
                                                '<?= $usu->role ?>', 
                                                '<?= $isActivo ? 'ACTIVO' : 'INACTIVO' ?>'
                                            )">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                                        </button>
                                    <?php else: ?>
                                        <button type="button" class="btn-icon btn-locked" title="No tienes permisos para editar a un Super Admin">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>