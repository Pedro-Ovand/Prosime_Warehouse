<?php 
require_once '../includes/header.php'; 
require_once '../config/database.php';

// 🛡️ REGLA DE SEGURIDAD (RBAC)
$rol_actual = strtoupper(trim($_SESSION['role'] ?? 'ALMACENISTA'));
$es_admin = ($rol_actual === 'ADMIN');

// Catálogos Estáticos de Control
$tipos = ['INVENTARIO GENERAL', 'CONSUMIBLE GENERAL'];
$unidades = ['PZA', 'KG', 'LTS', 'MTS', 'TRAMO', 'CAJA', 'PAR'];
?>

<div class="main-content">
    
    <div class="metric-card" style="max-width: 800px; margin: 2rem auto;">
        
        <div class="text-center" style="margin-bottom: 2rem; padding-bottom: 2rem; border-bottom: 1px solid var(--border-color);">
            
            <div style="display: inline-flex; align-items: center; justify-content: center; width: 56px; height: 56px; background-color: rgba(46, 49, 146, 0.08); color: var(--prosime-blue); border-radius: 16px; margin-bottom: 1rem;">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m7.5 4.27 9 5.15"/>
                    <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/>
                    <path d="m3.3 7 8.7 5 8.7-5"/>
                    <path d="M12 22V12"/>
                </svg>
            </div>
            
            <h1 class="apple-display-lg" style="margin-bottom: 0.5rem; font-size: 28px;">Entrada de Stock</h1>
            <p class="text-muted" style="margin: 0; font-size: 15px;">Recepción de mercancía de proveedores, alta de nuevos artículos y ajustes de almacén.</p>
        </div>

        <?php if (isset($_SESSION['mensaje_error'])): ?>
            <div class="auto-dismiss-alert" style="background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid #ef4444; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-weight: 500; display: flex; align-items: center; gap: 0.5rem; transition: opacity 0.5s ease, transform 0.5s ease;">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
                <?= htmlspecialchars($_SESSION['mensaje_error']) ?>
            </div>
            <?php unset($_SESSION['mensaje_error']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['mensaje_exito'])): ?>
            <div class="auto-dismiss-alert" style="background: rgba(16, 185, 129, 0.1); color: #059669; border: 1px solid #10b981; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-weight: 500; display: flex; align-items: center; gap: 0.5rem; transition: opacity 0.5s ease, transform 0.5s ease;">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
                <?= htmlspecialchars($_SESSION['mensaje_exito']) ?>
            </div>
            <?php unset($_SESSION['mensaje_exito']); ?>
        <?php endif; ?>

        <div style="padding-bottom: 1.5rem; border-bottom: 1px solid var(--border-color); margin-bottom: 1.5rem; display: flex; justify-content: center;">
            <div class="apple-segmented-control" style="width: auto; padding: 4px;">
                <label class="apple-segment-label">
                    <input type="radio" name="tipo_entrada" id="op_existente" value="EXISTENTE" checked onchange="toggleEntradaMode()">
                    <span class="apple-segment-text">Ingreso de Proveedor</span>
                </label>
                <label class="apple-segment-label">
                    <input type="radio" name="tipo_entrada" id="op_ajuste" value="AJUSTE" onchange="toggleEntradaMode()">
                    <span class="apple-segment-text">Ajuste / Corrección</span>
                </label>
                <label class="apple-segment-label">
                    <input type="radio" name="tipo_entrada" id="op_nuevo" value="NUEVO" onchange="toggleEntradaMode()">
                    <span class="apple-segment-text">Crear Nuevo Artículo</span>
                </label>
            </div>
        </div>

        <form action="../actions/inventario/procesar_entrada.php" method="POST" id="formEntrada">
            
            <div id="seccion_buscador">
                <div class="form-group mb-4">
                    <label class="font-medium" style="display: block; margin-bottom: 0.5rem;">Buscar Material Existente:</label>
                    <div class="searchable-dropdown" id="dropdown_material_entrada">
                        <div class="dropdown-header modern-input" id="header_material_entrada" style="padding: 0.75rem 1rem;">
                            <span class="dropdown-selected" id="selected_material_entrada">Seleccione un material...</span>
                            <span class="dropdown-arrow">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                            </span>
                        </div>
                        <div class="dropdown-menu" id="menu_material_entrada">
                            <div class="dropdown-search-box">
                                <input type="text" id="buscar_material_entrada" class="dropdown-search-input" placeholder="Buscar SKU o nombre..." autocomplete="off">
                            </div>
                            <ul id="lista_materiales_entrada" class="dropdown-options apple-scrollbar">
                                <div class="dropdown-empty">Cargando catálogo...</div>
                            </ul>
                        </div>
                        <input type="hidden" name="item_id_existente" id="item_id_existente">
                    </div>
                </div>
            </div>

            <div id="seccion_nuevo" style="display: none;">
                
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
                        <label for="nuevo_tipo" class="font-medium" style="display: block; margin-bottom: 0.5rem;">Clasificación (Tipo):</label>
                        <select name="nuevo_tipo" id="nuevo_tipo" class="modern-input" style="padding: 0.75rem 1rem;">
                            <option value="">Seleccione tipo...</option>
                            <?php foreach($tipos as $tipo): ?>
                                <option value="<?= htmlspecialchars($tipo) ?>"><?= htmlspecialchars($tipo) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="nueva_unidad" class="font-medium" style="display: block; margin-bottom: 0.5rem;">Unidad de Medida:</label>
                        <select name="nueva_unidad" id="nueva_unidad" class="modern-input" style="padding: 0.75rem 1rem;">
                            <option value="">Seleccione UoM...</option>
                            <?php foreach($unidades as $unidad): ?>
                                <option value="<?= htmlspecialchars($unidad) ?>"><?= htmlspecialchars($unidad) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;" class="mb-4">
                    <div>
                        <label for="nuevo_minimo" class="font-medium" style="display: block; margin-bottom: 0.5rem;">Alerta de Stock Mínimo:</label>
                        <input type="number" name="nuevo_minimo" id="nuevo_minimo" class="modern-input" value="1" min="0" step="0.01" style="padding: 0.75rem 1rem;">
                    </div>
                    <div>
                        <label for="nueva_ubicacion" class="font-medium" style="display: block; margin-bottom: 0.5rem;">Ubicación Física:</label>
                        <input type="text" name="nueva_ubicacion" id="nueva_ubicacion" class="modern-input" placeholder="Ej. Estante A-3" style="padding: 0.75rem 1rem;">
                    </div>
                </div>
            </div>

            <hr style="border: 0; border-top: 1px solid var(--border-color); margin: 2rem 0;">

            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1.5rem;" class="mb-4">
                <div>
                    <label id="label_cantidad" for="cantidad_ingreso" class="font-medium" style="display: block; margin-bottom: 0.5rem; color: #059669;">Cantidad a Ingresar:</label>
                    <input type="number" name="cantidad_ingreso" id="cantidad_ingreso" class="modern-input" value="1" min="0.01" step="0.01" required style="padding: 0.75rem 1rem; border-color: #059669; font-weight: bold; font-size: 1.1rem;">
                    <span id="help_ajuste" style="display:none; font-size: 0.75rem; color: var(--text-muted); margin-top: 0.4rem;">Usa el signo "menos" (-) para restar piezas (ej: -2).</span>
                </div>
                <div>
                    <label id="label_notas" for="proveedor_notas" class="font-medium" style="display: block; margin-bottom: 0.5rem;">Notas / Factura / Proveedor:</label>
                    <input type="text" name="proveedor_notas" id="proveedor_notas" class="modern-input" placeholder="Ej. Factura F-4592 Proveedor Truper" required style="padding: 0.75rem 1rem;">
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; align-items: center; gap: 1rem; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--border-color);">
                
                <button type="reset" class="btn-apple-secondary" style="background: #e2e8f0; color: #475569;">
                    Limpiar
                </button>
                
                <button type="submit" id="btn_submit_entrada" class="btn-apple-pill" style="color: #ffffff !important;">
                    Registrar
                </button>
                
            </div>
            
            <input type="hidden" name="modo_formulario" id="modo_formulario" value="EXISTENTE">
        </form>
    </div>
</div>

<script>
    function toggleEntradaMode() {
        const modoSeleccionadoElement = document.querySelector('input[name="tipo_entrada"]:checked');
        if (!modoSeleccionadoElement) return;

        const modoSeleccionado = modoSeleccionadoElement.value;
        const seccionBuscador = document.getElementById('seccion_buscador');
        const seccionNuevo = document.getElementById('seccion_nuevo');
        const hiddenModo = document.getElementById('modo_formulario');
        
        // Elementos dinámicos
        const inputCantidad = document.getElementById('cantidad_ingreso');
        const labelCantidad = document.getElementById('label_cantidad');
        const helpAjuste = document.getElementById('help_ajuste');
        const labelNotas = document.getElementById('label_notas');
        const inputNotas = document.getElementById('proveedor_notas');
        const btnSubmit = document.getElementById('btn_submit_entrada');
        
        const reqSku = document.getElementById('nuevo_sku');
        const reqDesc = document.getElementById('nueva_descripcion');
        const reqTipo = document.getElementById('nuevo_tipo');
        const reqUnidad = document.getElementById('nueva_unidad');

        hiddenModo.value = modoSeleccionado;
        
        // Forzamos el color de texto blanco para evitar que desaparezca
        btnSubmit.style.color = "#ffffff";

        // 1. MODO: NUEVO ARTÍCULO
        if (modoSeleccionado === 'NUEVO') {
            seccionBuscador.style.display = 'none';
            if (seccionNuevo) seccionNuevo.style.display = 'block';
            
            if (reqSku) reqSku.setAttribute('required', 'required');
            if (reqDesc) reqDesc.setAttribute('required', 'required');
            if (reqTipo) reqTipo.setAttribute('required', 'required');
            if (reqUnidad) reqUnidad.setAttribute('required', 'required');
            
            inputCantidad.min = "0.01";
            labelCantidad.textContent = "Stock Inicial:";
            labelCantidad.style.color = "#2e3192";
            inputCantidad.style.borderColor = "#2e3192";
            helpAjuste.style.display = "none";
            
            labelNotas.textContent = "Notas / Factura / Proveedor:";
            inputNotas.placeholder = "Ej. Factura F-4592 Proveedor Truper";
            
            // Botón Azul
            btnSubmit.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg> Crear e Ingresar`;
            btnSubmit.style.backgroundColor = "#2e3192"; // Azul Prosime

        // 2. MODO: AJUSTE / CORRECCIÓN
        } else if (modoSeleccionado === 'AJUSTE') {
            seccionBuscador.style.display = 'block';
            if (seccionNuevo) seccionNuevo.style.display = 'none';
            
            if (reqSku) reqSku.removeAttribute('required');
            if (reqDesc) reqDesc.removeAttribute('required');
            if (reqTipo) reqTipo.removeAttribute('required');
            if (reqUnidad) reqUnidad.removeAttribute('required');
            
            inputCantidad.removeAttribute('min'); 
            labelCantidad.textContent = "Diferencia de Ajuste:";
            labelCantidad.style.color = "#d97706";
            inputCantidad.style.borderColor = "#d97706";
            helpAjuste.style.display = "block";
            
            labelNotas.textContent = "Motivo del Ajuste (Obligatorio):";
            inputNotas.placeholder = "Ej. Error en captura anterior / Merma no reportada";
            
            // Botón Naranja con ícono de Sliders (Ajuste) en lugar de Signo de Dólar
            btnSubmit.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 21v-7"/><path d="M4 10V3"/><path d="M12 21v-9"/><path d="M12 8V3"/><path d="M20 21v-5"/><path d="M20 12V3"/><path d="M1 14h6"/><path d="M9 8h6"/><path d="M17 16h6"/></svg> Registrar Ajuste`;
            btnSubmit.style.backgroundColor = "#d97706"; // Ámbar/Naranja

        // 3. MODO: EXISTENTE (INGRESO PROVEEDOR)
        } else {
            seccionBuscador.style.display = 'block';
            if (seccionNuevo) seccionNuevo.style.display = 'none';
            
            if (reqSku) reqSku.removeAttribute('required');
            if (reqDesc) reqDesc.removeAttribute('required');
            if (reqTipo) reqTipo.removeAttribute('required');
            if (reqUnidad) reqUnidad.removeAttribute('required');
            
            inputCantidad.min = "0.01";
            labelCantidad.textContent = "Cantidad a Ingresar:";
            labelCantidad.style.color = "#059669";
            inputCantidad.style.borderColor = "#059669";
            helpAjuste.style.display = "none";
            
            labelNotas.textContent = "Notas / Factura / Proveedor:";
            inputNotas.placeholder = "Ej. Factura F-4592 Proveedor Truper";
            
            // Botón Verde
            btnSubmit.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg> Registrar Entrada`;
            btnSubmit.style.backgroundColor = "#10b981"; // Verde Esmeralda
        }
    }

    // Auto-ocultar banners de error/éxito
    document.addEventListener('DOMContentLoaded', () => {
        const alerts = document.querySelectorAll('.auto-dismiss-alert');
        alerts.forEach(alert => {
            setTimeout(() => {
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-10px)';
                setTimeout(() => alert.remove(), 500);
            }, 4000);
        });
        
        // Ejecutamos la función al cargar para pintar el botón correctamente desde el inicio
        toggleEntradaMode();
    });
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