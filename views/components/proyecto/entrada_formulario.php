<div id="tab_entrada" class="tab-content-project" style="display: none;">
    <div class="metric-card" style="max-width: 800px; margin: 0 auto;">
        
        <div class="text-center" style="margin-bottom: 2rem; padding-bottom: 2rem; border-bottom: 1px solid var(--border-color);">
            <div style="display: inline-flex; align-items: center; justify-content: center; width: 56px; height: 56px; background-color: rgba(46, 49, 146, 0.08); color: var(--prosime-blue); border-radius: 16px; margin-bottom: 1rem;">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
            </div>
            <h2 class="apple-display-lg" style="margin-bottom: 0.5rem; font-size: 24px;">Ingreso de Material</h2>
            <p class="text-muted" style="margin: 0; font-size: 15px;">Surtir mercancía, alta de nuevos artículos y ajustes en este contenedor.</p>
        </div>

        <div style="padding-bottom: 1.5rem; border-bottom: 1px solid var(--border-color); margin-bottom: 1.5rem; display: flex; justify-content: center;">
            <div class="apple-segmented-control">
                <label class="apple-segment-label">
                    <input type="radio" name="modo_entrada_proj" id="op_proj_existente" value="EXISTENTE" checked onchange="toggleProjFormMode()">
                    <span class="apple-segment-text">Surtir Existente en Obra</span>
                </label>
                <label class="apple-segment-label">
                    <input type="radio" name="modo_entrada_proj" id="op_proj_ajuste" value="AJUSTE" onchange="toggleProjFormMode()">
                    <span class="apple-segment-text">Ajuste / Corrección</span>
                </label>
                <label class="apple-segment-label">
                    <input type="radio" name="modo_entrada_proj" id="op_proj_nuevo" value="NUEVO" onchange="toggleProjFormMode()">
                    <span class="apple-segment-text">Alta de Nuevo Material</span>
                </label>
            </div>
        </div>

        <form action="../actions/proyectos/procesar_entrada_proyecto.php" method="POST" id="formEntradaProyecto">
            <input type="hidden" name="project_id" value="<?= htmlspecialchars($project_id) ?>">
            <input type="hidden" name="modo_formulario" id="modo_formulario_proj" value="EXISTENTE">

            <!-- SECCIÓN: BUSCADOR DE MATERIAL EXISTENTE EN PROYECTO -->
            <div id="seccion_proj_buscador">
                <div class="form-group mb-4">
                    <label class="font-medium" style="display: block; margin-bottom: 0.5rem;">Buscar Material del Contenedor:</label>
                    <div class="searchable-dropdown" id="dropdown_proj_material">
                        <div class="dropdown-header modern-input" id="header_proj_material" style="padding: 0.75rem 1rem;">
                            <span class="dropdown-selected" id="selected_proj_material">Seleccione un material...</span>
                            <span class="dropdown-arrow">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                            </span>
                        </div>
                        
                        <div class="dropdown-menu" id="menu_proj_material">
                            <div class="dropdown-search-box">
                                <input type="text" id="buscar_proj_material" class="dropdown-search-input" placeholder="Buscar SKU o nombre..." autocomplete="off">
                            </div>
                            <ul id="lista_proj_materiales" class="dropdown-options apple-scrollbar">
                                <div class="dropdown-empty">Cargando catálogo...</div>
                            </ul>
                        </div>
                        <input type="hidden" name="item_id_existente" id="item_id_proj_existente">
                    </div>
                </div>
            </div>

            <!-- SECCIÓN: ALTA DE NUEVO ARTÍCULO -->
            <div id="seccion_proj_nuevo" style="display: none;">
                
                <!-- Bloque 1: Identificación Básica -->
                <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1.5rem;" class="mb-4">
                    <div>
                        <label for="nuevo_sku" class="font-medium" style="display: block; margin-bottom: 0.5rem;">Código / SKU:</label>
                        <input type="text" name="nuevo_sku" id="nuevo_sku" class="modern-input" placeholder="Ej. HRM-010" style="text-transform: uppercase; padding: 0.75rem 1rem;">
                    </div>
                    <div>
                        <label for="nueva_descripcion" class="font-medium" style="display: block; margin-bottom: 0.5rem;">Descripción Completa:</label>
                        <input type="text" name="nueva_descripcion" id="nueva_descripcion" class="modern-input" placeholder="Ej. Esmeriladora Angular Makita" style="padding: 0.75rem 1rem;">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;" class="mb-4">
                    <div>
                        <label class="font-medium" style="display: block; margin-bottom: 0.5rem;">Clasificación:</label>
                        <select name="nuevo_tipo" class="modern-input" style="padding: 0.75rem 1rem;">
                            <option value="">Seleccione tipo...</option>
                            <option value="CONSUMIBLE GENERAL">CONSUMIBLE GENERAL</option>
                            <option value="INVENTARIO GENERAL">INVENTARIO GENERAL</option>
                            <option value="EQUIPO">EQUIPO</option>
                            <option value="HERRAMIENTA">HERRAMIENTA</option>
                            <option value="MAQUINA">MAQUINA</option>
                        </select>
                    </div>
                    <div>
                        <label class="font-medium" style="display: block; margin-bottom: 0.5rem;">Unidad de Medida:</label>
                        <select name="nueva_unidad" class="modern-input" style="padding: 0.75rem 1rem;">
                            <option value="">Seleccione UoM...</option>
                            <option value="PZA">PZA</option>
                            <option value="KG">KG</option>
                            <option value="LTS">LTS</option>
                            <option value="MTS">MTS</option>
                            <option value="TRAMO">TRAMO</option>
                            <option value="CAJA">CAJA</option>
                            <option value="PAR">PAR</option>
                        </select>
                    </div>
                </div>

                <!-- 🌟 Bloque 2: NUEVOS CAMPOS - Control de Maquinaria y Equipo -->
                <hr style="border: 0; border-top: 1px dashed var(--border-color); margin: 1.5rem 0;">
                <h4 style="font-size: 0.85rem; color: var(--prosime-blue); text-transform: uppercase; margin-bottom: 1rem; font-weight: 700; letter-spacing: 0.5px;">Control Específico de Maquinaria y Equipo (Opcional)</h4>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1.5rem;" class="mb-4">
                    <div>
                        <label class="font-medium" style="display: block; margin-bottom: 0.5rem;">Marca:</label>
                        <input type="text" name="nueva_marca" class="modern-input" placeholder="Ej. Miller" style="padding: 0.75rem 1rem; text-transform: uppercase;">
                    </div>
                    <div>
                        <label class="font-medium" style="display: block; margin-bottom: 0.5rem;">Modelo:</label>
                        <input type="text" name="nuevo_modelo" class="modern-input" placeholder="Ej. 650" style="padding: 0.75rem 1rem; text-transform: uppercase;">
                    </div>
                    <div>
                        <label class="font-medium" style="display: block; margin-bottom: 0.5rem;">No. de Serie:</label>
                        <input type="text" name="nuevo_n_serie" class="modern-input" placeholder="Ej. OM-263655M" style="padding: 0.75rem 1rem; text-transform: uppercase;">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 1.5rem;" class="mb-4">
                    <div>
                        <label class="font-medium" style="display: block; margin-bottom: 0.5rem;">Otras Características Técnicas:</label>
                        <input type="text" name="nuevas_specs" class="modern-input" placeholder="Ej. Eléctrica 900W, Trifásica" style="padding: 0.75rem 1rem;">
                    </div>
                    <div>
                        <label class="font-medium" style="display: block; margin-bottom: 0.5rem;">Orden de Compra:</label>
                        <input type="text" name="nueva_oc" class="modern-input" placeholder="Ej. PI10020" style="padding: 0.75rem 1rem; text-transform: uppercase;">
                    </div>
                    <div>
                        <label class="font-medium" style="display: block; margin-bottom: 0.5rem;">Proveedor Origen:</label>
                        <input type="text" name="nuevo_proveedor_fijo" class="modern-input" placeholder="Ej. Andamios Amarillos" style="padding: 0.75rem 1rem;">
                    </div>
                </div>
                <hr style="border: 0; border-top: 1px dashed var(--border-color); margin: 1.5rem 0;">

                <!-- Bloque 3: Alertas y Ubicación -->
                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1.5rem;" class="mb-4">
                    <div>
                        <label class="font-medium" style="display: block; margin-bottom: 0.5rem;">Alerta Stock Mínimo:</label>
                        <input type="number" name="nuevo_minimo" class="modern-input" value="1" min="0" step="0.01" style="padding: 0.75rem 1rem;">
                    </div>
                    <div>
                        <label class="font-medium" style="display: block; margin-bottom: 0.5rem;">Precio Unit. ($):</label>
                        <input type="number" name="nuevo_precio" class="modern-input" placeholder="0.00" min="0" step="0.01" style="padding: 0.75rem 1rem; border-color: rgba(5, 150, 105, 0.3);">
                    </div>
                    <div>
                        <label class="font-medium" style="display: block; margin-bottom: 0.5rem;">Ubicación (Contenedor):</label>
                        <input type="text" name="nueva_ubicacion" class="modern-input" placeholder="Ej. Pasillo 1" style="padding: 0.75rem 1rem;">
                    </div>
                </div>
            </div>

            <hr style="border: 0; border-top: 1px solid var(--border-color); margin: 2rem 0;">

            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1.5rem;" class="mb-4">
                <div>
                    <label id="label_proj_cantidad" class="font-medium" style="display: block; margin-bottom: 0.5rem; color: #059669;">Cantidad a Ingresar:</label>
                    <input type="number" name="cantidad_ingreso" id="cantidad_proj_ingreso" class="modern-input" value="1" min="0.01" step="0.01" required style="padding: 0.75rem 1rem; border-color: #059669; font-weight: bold; font-size: 1.1rem;">
                    <span id="help_proj_ajuste" style="display:none; font-size: 0.75rem; color: var(--text-muted); margin-top: 0.4rem;">Usa el signo "menos" (-) para restar piezas.</span>
                </div>
                <div>
                    <label id="label_proj_notas" class="font-medium" style="display: block; margin-bottom: 0.5rem;">Referencia / Proveedor:</label>
                    <input type="text" name="proveedor_notas" class="modern-input" placeholder="Ej. Traspaso de Almacén General" required style="padding: 0.75rem 1rem;">
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; align-items: center; gap: 1rem; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--border-color);">
                <button type="reset" class="btn-apple-secondary" style="background: #e2e8f0; color: #475569;" onclick="resetProjHiddenFields()">
                    Limpiar
                </button>
                <button type="submit" class="btn-apple-pill" style="color: #ffffff !important;">
                    Registrar Entrada
                </button>
            </div>
            
        </form>
    </div>
</div>

<script>
    let allProjectItems = [];
    const projectId = "<?= $project_id ?>";

    document.addEventListener('DOMContentLoaded', () => {
        fetch(`../actions/proyectos/search_project_items.php?project_id=${projectId}`)
            .then(res => res.json())
            .then(data => {
                allProjectItems = data;
                renderProjItems(data);
            });

        // Configuración de Dropdown Custom
        const header = document.getElementById('header_proj_material');
        const menu = document.getElementById('menu_proj_material');
        const search = document.getElementById('buscar_proj_material');

        header.addEventListener('click', () => {
            menu.classList.toggle('show');
            header.classList.toggle('active');
            if(menu.classList.contains('show')) search.focus();
        });

        search.addEventListener('input', (e) => {
            const v = e.target.value.toLowerCase();
            const filtered = allProjectItems.filter(item => item.sku.toLowerCase().includes(v) || item.description.toLowerCase().includes(v));
            renderProjItems(filtered);
        });

        document.addEventListener('click', (e) => {
            if (!header.contains(e.target) && !menu.contains(e.target)) {
                menu.classList.remove('show');
                header.classList.remove('active');
            }
        });
    });

    function renderProjItems(data) {
        const list = document.getElementById('lista_proj_materiales');
        list.innerHTML = '';
        if (data.length === 0) {
            list.innerHTML = '<div class="dropdown-empty">No se encontraron materiales.</div>';
            return;
        }
        data.forEach(item => {
            const li = document.createElement('li');
            li.innerHTML = `<div style="display: flex; justify-content: space-between; width: 100%;">
                <span><span class="badge-sku">${item.sku}</span> ${item.description}</span>
                <span style="color: var(--color-success); font-weight:bold; font-size: 0.85rem;">Stock: ${item.current_stock} ${item.unit_of_measure}</span>
            </div>`;
            li.addEventListener('click', () => {
                document.getElementById('selected_proj_material').textContent = `${item.sku} - ${item.description}`;
                document.getElementById('selected_proj_material').style.color = 'var(--text-main)';
                document.getElementById('item_id_proj_existente').value = item.id;
                document.getElementById('menu_proj_material').classList.remove('show');
                document.getElementById('header_proj_material').classList.remove('active');
            });
            list.appendChild(li);
        });
    }

    function toggleProjFormMode() {
        const mode = document.querySelector('input[name="modo_entrada_proj"]:checked').value;
        const formInputMode = document.getElementById('modo_formulario_proj');
        const secBuscador = document.getElementById('seccion_proj_buscador');
        const secNuevo = document.getElementById('seccion_proj_nuevo');
        
        const lblCantidad = document.getElementById('label_proj_cantidad');
        const inputCantidad = document.getElementById('cantidad_proj_ingreso');
        const helpAjuste = document.getElementById('help_proj_ajuste');
        const lblNotas = document.getElementById('label_proj_notas');

        formInputMode.value = mode;

        if (mode === 'EXISTENTE') {
            secBuscador.style.display = 'block';
            secNuevo.style.display = 'none';
            lblCantidad.textContent = 'Cantidad a Surtir:';
            lblCantidad.style.color = '#059669';
            inputCantidad.style.borderColor = '#059669';
            inputCantidad.min = '0.01';
            helpAjuste.style.display = 'none';
            lblNotas.textContent = 'Referencia de Salida (Almacén General):';

        } else if (mode === 'AJUSTE') {
            secBuscador.style.display = 'block';
            secNuevo.style.display = 'none';
            lblCantidad.textContent = 'Ajustar (+/-):';
            lblCantidad.style.color = '#d97706';
            inputCantidad.style.borderColor = '#d97706';
            inputCantidad.removeAttribute('min');
            helpAjuste.style.display = 'block';
            lblNotas.textContent = 'Motivo del Ajuste (Obligatorio):';

        } else if (mode === 'NUEVO') {
            secBuscador.style.display = 'none';
            secNuevo.style.display = 'block';
            lblCantidad.textContent = 'Stock Inicial (Contenedor):';
            lblCantidad.style.color = '#2563eb';
            inputCantidad.style.borderColor = '#2563eb';
            inputCantidad.min = '0';
            helpAjuste.style.display = 'none';
            lblNotas.textContent = 'Proveedor / Notas de Alta:';
        }
    }

    function resetProjHiddenFields() {
        document.getElementById('item_id_proj_existente').value = '';
        document.getElementById('selected_proj_material').textContent = 'Seleccione un material...';
        document.getElementById('selected_proj_material').style.color = '#9ca3af';
    }
</script>