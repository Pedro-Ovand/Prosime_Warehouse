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

    <!-- SECCIÓN: ALTA DE NUEVO ARTÍCULO -->
    <div id="seccion_nuevo" style="display: none;">
        
        <!-- Bloque 1: Identificación Básica -->
        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1.5rem;" class="mb-4">
            <div>
                <label for="nuevo_sku" class="font-medium" style="display: block; margin-bottom: 0.5rem;">Código / SKU:</label>
                <input type="text" name="nuevo_sku" id="nuevo_sku" class="modern-input" placeholder="Ej. MAQ-001" style="text-transform: uppercase; padding: 0.75rem 1rem;">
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

        <!-- 🌟 Bloque 2: NUEVOS CAMPOS - Control de Maquinaria y Herramientas -->
        <hr style="border: 0; border-top: 1px dashed var(--border-color); margin: 1.5rem 0;">
        <h4 style="font-size: 0.85rem; color: var(--prosime-blue); text-transform: uppercase; margin-bottom: 1rem; font-weight: 700; letter-spacing: 0.5px;">Control Específico de Maquinaria y Equipo (Opcional)</h4>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1.5rem;" class="mb-4">
            <div>
                <label for="nueva_marca" class="font-medium" style="display: block; margin-bottom: 0.5rem;">Marca:</label>
                <input type="text" name="nueva_marca" id="nueva_marca" class="modern-input" placeholder="Ej. Miller" style="padding: 0.75rem 1rem; text-transform: uppercase;">
            </div>
            <div>
                <label for="nuevo_modelo" class="font-medium" style="display: block; margin-bottom: 0.5rem;">Modelo:</label>
                <input type="text" name="nuevo_modelo" id="nuevo_modelo" class="modern-input" placeholder="Ej. 650" style="padding: 0.75rem 1rem; text-transform: uppercase;">
            </div>
            <div>
                <label for="nuevo_n_serie" class="font-medium" style="display: block; margin-bottom: 0.5rem;">No. de Serie:</label>
                <input type="text" name="nuevo_n_serie" id="nuevo_n_serie" class="modern-input" placeholder="Ej. OM-263655M" style="padding: 0.75rem 1rem; text-transform: uppercase;">
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 1.5rem;" class="mb-4">
            <div>
                <label for="nuevas_specs" class="font-medium" style="display: block; margin-bottom: 0.5rem;">Otras Características Técnicas:</label>
                <input type="text" name="nuevas_specs" id="nuevas_specs" class="modern-input" placeholder="Ej. Eléctrica 900W, Trifásica" style="padding: 0.75rem 1rem;">
            </div>
            <div>
                <label for="nueva_oc" class="font-medium" style="display: block; margin-bottom: 0.5rem;">Orden de Compra:</label>
                <input type="text" name="nueva_oc" id="nueva_oc" class="modern-input" placeholder="Ej. PI10020-00097" style="padding: 0.75rem 1rem; text-transform: uppercase;">
            </div>
            <div>
                <label for="nuevo_proveedor_fijo" class="font-medium" style="display: block; margin-bottom: 0.5rem;">Proveedor Origen:</label>
                <input type="text" name="nuevo_proveedor_fijo" id="nuevo_proveedor_fijo" class="modern-input" placeholder="Ej. Andamios Amarillos" style="padding: 0.75rem 1rem;">
            </div>
        </div>
        <hr style="border: 0; border-top: 1px dashed var(--border-color); margin: 1.5rem 0;">

        <!-- Bloque 3: Alertas, Costos y Ubicación -->
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1.5rem;" class="mb-4">
            <div>
                <label for="nuevo_minimo" class="font-medium" style="display: block; margin-bottom: 0.5rem;">Alerta Stock Mínimo:</label>
                <input type="number" name="nuevo_minimo" id="nuevo_minimo" class="modern-input" value="1" min="0" step="0.01" style="padding: 0.75rem 1rem;">
            </div>
            <div>
                <label for="nuevo_precio" class="font-medium" style="display: block; margin-bottom: 0.5rem; ">Precio Unit. ($):</label>
                <input type="number" name="nuevo_precio" id="nuevo_precio" class="modern-input" placeholder="0.00" min="0" step="0.01" style="padding: 0.75rem 1rem; border-color: rgba(5, 150, 105, 0.3);">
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
            <label id="label_notas" for="proveedor_notas" class="font-medium" style="display: block; margin-bottom: 0.5rem;">Referencia de la Operación / Factura:</label>
            <input type="text" name="proveedor_notas" id="proveedor_notas" class="modern-input" placeholder="Ej. Factura F-4592 / Ingreso Inicial" required style="padding: 0.75rem 1rem;">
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