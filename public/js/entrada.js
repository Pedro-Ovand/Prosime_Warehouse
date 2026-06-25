function toggleEntradaMode() {
    const modoSeleccionadoElement = document.querySelector('input[name="tipo_entrada"]:checked');
    if (!modoSeleccionadoElement) return;

    const modoSeleccionado = modoSeleccionadoElement.value;
    const seccionBuscador = document.getElementById('seccion_buscador');
    const seccionNuevo = document.getElementById('seccion_nuevo');
    const hiddenModo = document.getElementById('modo_formulario');
    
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
    btnSubmit.style.color = "#ffffff";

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
        
        btnSubmit.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg> Crear e Ingresar`;
        btnSubmit.style.backgroundColor = "#2e3192"; 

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
        
        btnSubmit.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 21v-7"/><path d="M4 10V3"/><path d="M12 21v-9"/><path d="M12 8V3"/><path d="M20 21v-5"/><path d="M20 12V3"/><path d="M1 14h6"/><path d="M9 8h6"/><path d="M17 16h6"/></svg> Registrar Ajuste`;
        btnSubmit.style.backgroundColor = "#d97706"; 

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
        
        btnSubmit.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg> Registrar Entrada`;
        btnSubmit.style.backgroundColor = "#10b981"; 
    }
}

function renderMaterialItemConUnidad(item, plainText = false) {
    if (plainText) return `${item.sku} - ${item.description}`;
    return `<span><span class="badge-sku">${item.sku}</span> ${item.description} <span style="color:var(--text-muted); font-size:0.8rem;">(${item.unit_of_measure})</span></span>
            <span style="color: var(--text-muted); font-size: 0.85rem;">Stock actual: <strong>${item.current_stock}</strong></span>`;
}

document.addEventListener('DOMContentLoaded', () => {
    // 1. Auto-ocultar banners
    const alerts = document.querySelectorAll('.auto-dismiss-alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            setTimeout(() => alert.remove(), 500);
        }, 4000);
    });
    
    // 2. Inicializar el modo de formulario
    toggleEntradaMode();

    // 3. Inicializar el buscador de la ventanilla
    if(typeof setupSearchableDropdown === 'function') {
        setupSearchableDropdown(
            'dropdown_material_entrada', 'header_material_entrada', 'selected_material_entrada', 
            'menu_material_entrada', 'buscar_material_entrada', 'lista_materiales_entrada', 'item_id_existente', 
            '../actions/inventario/search_item_all.php', 
            renderMaterialItemConUnidad 
        );
    }
});