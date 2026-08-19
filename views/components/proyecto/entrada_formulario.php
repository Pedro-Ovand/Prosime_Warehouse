<div id="tab_entrada" class="tab-content-project" style="display: none;">
    <div class="metric-card" style="max-width: 800px; margin: 0 auto; padding: 2rem;">
        
        <div class="text-center" style="margin-bottom: 2rem; padding-bottom: 2rem; border-bottom: 1px solid var(--border-color);">
            <div style="display: inline-flex; align-items: center; justify-content: center; width: 56px; height: 56px; background-color: rgba(46, 49, 146, 0.08); color: var(--prosime-blue); border-radius: 16px; margin-bottom: 1rem;">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m7.5 4.27 9 5.15"/>
                    <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/>
                    <path d="m3.3 7 8.7 5 8.7-5"/>
                    <path d="M12 22V12"/>
                </svg>
            </div>
            
            <h1 class="apple-display-lg" style="margin-bottom: 0.5rem; font-size: 28px;">Ingreso de Material</h1>
            <p class="text-muted" style="margin: 0; font-size: 15px;">Surtir mercancía, alta de nuevos artículos y ajustes en este contenedor.</p>
        </div>

        <?php if (isset($_SESSION['mensaje_error'])): ?>
            <div class="auto-dismiss-alert text-danger" style="background: rgba(239, 68, 68, 0.1); border: 1px solid #ef4444; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-weight: 500;">
                <?= htmlspecialchars($_SESSION['mensaje_error']) ?>
            </div>
            <?php unset($_SESSION['mensaje_error']); ?>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['mensaje_exito'])): ?>
            <div class="auto-dismiss-alert" style="background: rgba(16, 185, 129, 0.1); color: #059669; border: 1px solid #10b981; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-weight: 500;">
                <?= htmlspecialchars($_SESSION['mensaje_exito']) ?>
            </div>
            <?php unset($_SESSION['mensaje_exito']); ?>
        <?php endif; ?>

        <div style="padding-bottom: 1.5rem; border-bottom: 1px solid var(--border-color); margin-bottom: 1.5rem; display: flex; justify-content: center;">
            <div class="apple-segmented-control" style="width: auto; padding: 4px;">
                <label class="apple-segment-label">
                    <input type="radio" name="tipo_entrada_proj" id="op_existente_proj" value="EXISTENTE" checked onchange="toggleEntradaModeProj()">
                    <span class="apple-segment-text">Surtir Existente en Obra</span>
                </label>
                <label class="apple-segment-label">
                    <input type="radio" name="tipo_entrada_proj" id="op_ajuste_proj" value="AJUSTE" onchange="toggleEntradaModeProj()">
                    <span class="apple-segment-text">Ajuste / Corrección</span>
                </label>
                <label class="apple-segment-label">
                    <input type="radio" name="tipo_entrada_proj" id="op_nuevo_proj" value="NUEVO" onchange="toggleEntradaModeProj()">
                    <span class="apple-segment-text">Alta de Nuevo Material</span>
                </label>
            </div>
        </div>

        <form action="../actions/proyectos/procesar_entrada_proyecto.php" method="POST" id="formEntradaProyecto">
            <input type="hidden" name="project_id" value="<?= $project_id ?>">
            <input type="hidden" name="modo_formulario" id="modo_formulario_proj" value="EXISTENTE">

            <div id="seccion_buscador_proj">
                <div class="form-group mb-4">
                    <label class="font-medium" style="display: block; margin-bottom: 0.5rem;">Buscar Material del Contenedor:</label>
                    <div class="searchable-dropdown" id="dropdown_material_proyecto">
                        <div class="dropdown-header modern-input" id="header_material_proyecto" style="padding: 0.75rem 1rem;" onclick="toggleDropdownProyecto()">
                            <span class="dropdown-selected" id="selected_material_proyecto">Seleccione un material...</span>
                            <span class="dropdown-arrow">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                            </span>
                        </div>
                        <div class="dropdown-menu" id="menu_material_proyecto">
                            <div class="dropdown-search-box">
                                <input type="text" id="buscar_material_proyecto" class="dropdown-search-input" placeholder="Buscar SKU o nombre..." autocomplete="off" onkeyup="filtrarDropdownProyecto()">
                            </div>
                            <ul id="lista_materiales_proyecto" class="dropdown-options apple-scrollbar">
                                <?php if(empty($items_proyecto)): ?>
                                    <div class="dropdown-empty">No hay materiales en este contenedor.</div>
                                <?php else: ?>
                                    <?php foreach($items_proyecto as $item): ?>
                                        <li onclick="seleccionarMaterialProyecto('<?= $item->id ?>', '<?= htmlspecialchars($item->sku . ' - ' . addslashes($item->description)) ?>')">
                                            <span><strong><?= htmlspecialchars($item->sku) ?></strong> - <?= htmlspecialchars($item->description) ?></span>
                                        </li>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </ul>
                        </div>
                        <input type="hidden" name="item_id_proyecto" id="item_id_proyecto">
                    </div>
                </div>
            </div>

            <div id="seccion_nuevo_proj" style="display: none;">
                <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1.5rem;" class="mb-4">
                    <div>
                        <label class="font-medium" style="display: block; margin-bottom: 0.5rem;">Código / SKU:</label>
                        <input type="text" name="nuevo_sku" class="modern-input" placeholder="Ej. PRJ-010" style="text-transform: uppercase; padding: 0.75rem 1rem;">
                    </div>
                    <div>
                        <label class="font-medium" style="display: block; margin-bottom: 0.5rem;">Descripción Completa:</label>
                        <input type="text" name="nueva_descripcion" class="modern-input" placeholder="Ej. Varilla 3/8" style="padding: 0.75rem 1rem;">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;" class="mb-4">
                    <div>
                        <label class="font-medium" style="display: block; margin-bottom: 0.5rem;">Clasificación:</label>
                        <select name="nuevo_tipo" class="modern-input" style="padding: 0.75rem 1rem;" required>
                            <option value="">Seleccione tipo...</option>
                            <option value="CONSUMIBLE PROYECTO">CONSUMIBLE PROYECTO</option>
                            <option value="HERRAMIENTA PROYECTO">HERRAMIENTA PROYECTO</option>
                            <option value="EQUIPO">EQUIPO</option>
                            <option value="HERRAMIENTA">HERRAMIENTA</option>
                            <option value="MAQUINA">MAQUINA</option>
                        </select>
                    </div>
                    <div>
                        <label class="font-medium" style="display: block; margin-bottom: 0.5rem;">Unidad de Medida:</label>
                        <select name="nueva_unidad" class="modern-input" style="padding: 0.75rem 1rem;">
                            <option value="">Seleccione UoM...</option>
                            <option value="PZA">PZA</option><option value="KG">KG</option><option value="LTS">LTS</option><option value="MTS">MTS</option><option value="TRAMO">TRAMO</option><option value="CAJA">CAJA</option>
                        </select>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;" class="mb-4">
                    <div>
                        <label class="font-medium" style="display: block; margin-bottom: 0.5rem;">Precio Unit. ($):</label>
                        <input type="number" name="nuevo_precio" class="modern-input" placeholder="0.00" min="0" step="0.01" style="padding: 0.75rem 1rem;">
                    </div>
                    <div>
                        <label class="font-medium" style="display: block; margin-bottom: 0.5rem;">Ubicación en Obra:</label>
                        <input type="text" name="nueva_ubicacion" class="modern-input" placeholder="Ej. Bodega Central" style="padding: 0.75rem 1rem;">
                    </div>
                </div>
            </div>

            <hr style="border: 0; border-top: 1px solid var(--border-color); margin: 2rem 0;">

            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1.5rem;" class="mb-4">
                <div>
                    <label id="label_cantidad_proj" class="font-medium" style="display: block; margin-bottom: 0.5rem; color: #10b981;">Cantidad a Ingresar:</label>
                    <input type="number" name="cantidad_ingreso" id="cantidad_ingreso_proj" class="modern-input" value="1" min="0.01" step="0.01" required style="padding: 0.75rem 1rem; border-color: #10b981; font-weight: bold; font-size: 1.1rem;">
                    <span id="help_ajuste_proj" style="display:none; font-size: 0.75rem; color: var(--text-muted); margin-top: 0.4rem;">Usa el signo "menos" (-) para restar piezas (ej: -2).</span>
                </div>
                <div>
                    <label id="label_notas_proj" class="font-medium" style="display: block; margin-bottom: 0.5rem;">Referencia / Proveedor:</label>
                    <input type="text" name="notas" id="notas_proj" class="modern-input" placeholder="Ej. Factura A-123" required style="padding: 0.75rem 1rem;">
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; align-items: center; gap: 1rem; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--border-color);">
                <button type="reset" class="btn-apple-secondary" style="background: #e2e8f0; color: #475569;" onclick="resetDropdownProyecto()">Limpiar</button>
                <button type="submit" id="btn_submit_proj" class="btn-apple-pill" style="color: #ffffff !important; background-color: #10b981;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 0.25rem;"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg>
                    Registrar Entrada
                </button>
            </div>
        </form>
    </div>
</div>

<script>
/* =========================================================
   LÓGICA DEL BUSCADOR DESPLEGABLE (DROPDOWN MODERNO)
   ========================================================= */
function toggleDropdownProyecto() {
    const menu = document.getElementById('menu_material_proyecto');
    menu.classList.toggle('active');
    if(menu.classList.contains('active')) {
        document.getElementById('buscar_material_proyecto').focus();
    }
}

function filtrarDropdownProyecto() {
    const query = document.getElementById('buscar_material_proyecto').value.toLowerCase();
    const items = document.querySelectorAll('#lista_materiales_proyecto li');
    items.forEach(item => {
        const text = item.innerText.toLowerCase();
        if(text.includes(query)) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}

function seleccionarMaterialProyecto(id, text) {
    document.getElementById('item_id_proyecto').value = id;
    document.getElementById('selected_material_proyecto').innerText = text;
    document.getElementById('selected_material_proyecto').style.color = 'var(--text-main)';
    document.getElementById('menu_material_proyecto').classList.remove('active');
    document.getElementById('header_material_proyecto').classList.remove('input-error');
}

function resetDropdownProyecto() {
    document.getElementById('selected_material_proyecto').innerText = 'Seleccione un material...';
    document.getElementById('selected_material_proyecto').style.color = 'var(--text-muted)';
    document.getElementById('item_id_proyecto').value = '';
}

// Cerrar dropdown al dar clic fuera
document.addEventListener('click', function(e) {
    const dropdown = document.getElementById('dropdown_material_proyecto');
    if (dropdown && !dropdown.contains(e.target)) {
        const menu = document.getElementById('menu_material_proyecto');
        if (menu) menu.classList.remove('active');
    }
});

/* =========================================================
   LÓGICA DE COLORES Y PESTAÑAS DINÁMICAS
   ========================================================= */
function toggleEntradaModeProj() {
    const modo = document.querySelector('input[name="tipo_entrada_proj"]:checked').value;
    document.getElementById('modo_formulario_proj').value = modo;
    
    const divBuscador = document.getElementById('seccion_buscador_proj');
    const divNuevo = document.getElementById('seccion_nuevo_proj');
    
    // Elementos UI que cambian de color / texto
    const cantLabel = document.getElementById('label_cantidad_proj');
    const cantInput = document.getElementById('cantidad_ingreso_proj');
    const helpAjuste = document.getElementById('help_ajuste_proj');
    const notasLabel = document.getElementById('label_notas_proj');
    const btnSubmit = document.getElementById('btn_submit_proj');
    
    if (modo === 'EXISTENTE' || modo === 'AJUSTE') {
        divBuscador.style.display = 'block';
        divNuevo.style.display = 'none';
        document.getElementById('item_id_proyecto').setAttribute('required', 'required');
        
        document.querySelector('input[name="nuevo_sku"]').removeAttribute('required');
        document.querySelector('input[name="nueva_descripcion"]').removeAttribute('required');
        
        if (modo === 'AJUSTE') {
            // DISEÑO NARANJA PARA AJUSTES
            cantLabel.innerText = "Cantidad a Ajustar:";
            cantLabel.style.color = "#f59e0b";
            cantInput.style.borderColor = "#f59e0b";
            cantInput.removeAttribute('min');
            helpAjuste.style.display = 'block';
            notasLabel.innerText = "Motivo del Ajuste:";
            btnSubmit.style.backgroundColor = "#f59e0b";
            btnSubmit.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 0.25rem;"><path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"/><path d="M16 21v-5h5"/></svg> Registrar Ajuste`;
        } else {
            // DISEÑO VERDE PARA SURTIR
            cantLabel.innerText = "Cantidad a Ingresar:";
            cantLabel.style.color = "#10b981"; 
            cantInput.style.borderColor = "#10b981";
            cantInput.setAttribute('min', '0.01');
            helpAjuste.style.display = 'none';
            notasLabel.innerText = "Referencia / Proveedor:";
            btnSubmit.style.backgroundColor = "#10b981";
            btnSubmit.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 0.25rem;"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg> Registrar Entrada`;
        }
    } else {
        // DISEÑO AZUL PARA ALTA DE NUEVO MATERIAL
        divBuscador.style.display = 'none';
        divNuevo.style.display = 'block';
        document.getElementById('item_id_proyecto').removeAttribute('required');
        
        document.querySelector('input[name="nuevo_sku"]').setAttribute('required', 'required');
        document.querySelector('input[name="nueva_descripcion"]').setAttribute('required', 'required');
        
        cantLabel.innerText = "Stock Inicial:";
        cantLabel.style.color = "#3b82f6"; 
        cantInput.style.borderColor = "#3b82f6";
        cantInput.setAttribute('min', '0');
        helpAjuste.style.display = 'none';
        notasLabel.innerText = "Notas Adicionales:";
        btnSubmit.style.backgroundColor = "#3b82f6";
        btnSubmit.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 0.25rem;"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg> Crear Material`;
    }
}

// Validación antes de enviar (Asegura que eligan una opción del menú)
document.getElementById('formEntradaProyecto').addEventListener('submit', function(e) {
    const modo = document.getElementById('modo_formulario_proj').value;
    if ((modo === 'EXISTENTE' || modo === 'AJUSTE') && document.getElementById('item_id_proyecto').value === '') {
        e.preventDefault();
        alert('Por favor seleccione un material de la lista.');
        document.getElementById('header_material_proyecto').classList.add('input-error');
    }
});
</script>