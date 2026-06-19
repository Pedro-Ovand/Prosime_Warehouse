let currentUrlBusquedaMaterial = '../actions/inventario/search_item_filtered.php?type=INVENTARIO GENERAL';

document.addEventListener('DOMContentLoaded', function() {
    toggleFormMode();
    
    setupSearchableDropdown(
        'dropdown_empleado', 'header_empleado', 'selected_empleado', 'menu_empleado', 'buscar_empleado', 'lista_empleados', 'employee_id', 
        '../actions/personal/search_employee.php', renderEmployeeItem
    );

    setupSearchableDropdown(
        'dropdown_material', 'header_material', 'selected_material', 'menu_material', 'buscar_material', 'lista_materiales', 'item_id', 
        'DYNAMIC', renderMaterialItem
    );
});

function toggleFormMode() {
    const isConsumible = document.getElementById('op_consumible').checked;
    const divFecha = document.getElementById('div_fecha_devolucion');
    const inputFecha = document.getElementById('fecha_esperada');
    const btnSubmit = document.querySelector('#formVentanilla button[type="submit"] span');
    
    if (isConsumible) {
        currentUrlBusquedaMaterial = '../actions/inventario/search_item_filtered.php?type=CONSUMIBLE GENERAL';
        divFecha.style.display = 'none';
        inputFecha.removeAttribute('required');
        inputFecha.value = '';
        if(btnSubmit) btnSubmit.textContent = 'Despachar Consumible';
    } else {
        currentUrlBusquedaMaterial = '../actions/inventario/search_item_filtered.php?type=INVENTARIO GENERAL';
        divFecha.style.display = 'block';
        inputFecha.setAttribute('required', 'required');
        if(btnSubmit) btnSubmit.textContent = 'Registrar Préstamo';
    }
    
    resetDropdownMaterial();
}

function resetDropdownMaterial() {
    const hiddenInput = document.getElementById('item_id');
    const selectedText = document.getElementById('selected_material');
    const searchInput = document.getElementById('buscar_material');
    const inputCantidad = document.getElementById('cantidad');
    
    if (inputCantidad) inputCantidad.removeAttribute('data-max-stock');
    if(hiddenInput) hiddenInput.value = '';
    if(selectedText) {
        selectedText.textContent = 'Seleccione un material...';
        selectedText.style.color = '#9ca3af'; 
    }
    if(searchInput) {
        searchInput.value = '';
        searchInput.dispatchEvent(new Event('input')); 
    }
}

function resetHiddenFields() {
    document.getElementById('employee_id').value = '';
    document.getElementById('item_id').value = '';
    const selEmp = document.getElementById('selected_empleado');
    const selMat = document.getElementById('selected_material');
    const inputCantidad = document.getElementById('cantidad');
    
    if(selEmp) { selEmp.textContent = 'Seleccione un empleado...'; selEmp.style.color = '#9ca3af'; }
    if(selMat) { selMat.textContent = 'Seleccione un material...'; selMat.style.color = '#9ca3af'; }
    if (inputCantidad) inputCantidad.removeAttribute('data-max-stock');
}

function setupSearchableDropdown(dropdownId, headerId, selectedId, menuId, inputId, listId, hiddenId, endpoint, renderFn) {
    const dropdown = document.getElementById(dropdownId);
    const header = document.getElementById(headerId);
    const selectedText = document.getElementById(selectedId);
    const menu = document.getElementById(menuId);
    const input = document.getElementById(inputId);
    const list = document.getElementById(listId);
    const hidden = document.getElementById(hiddenId);
    let debounceTimer;

    if (selectedText && !hidden.value) selectedText.style.color = '#9ca3af';

    async function fetchDropdownData(query = '') {
        list.innerHTML = '<div class="dropdown-empty">Cargando opciones...</div>';
        try {
            const targetEndpoint = (endpoint === 'DYNAMIC') ? currentUrlBusquedaMaterial : endpoint;
            const separador = targetEndpoint.includes('?') ? '&' : '?';
            const response = await fetch(`${targetEndpoint}${separador}q=${encodeURIComponent(query)}`);
            const data = await response.json();
            
            list.innerHTML = '';
            if (data.length > 0) {
                data.forEach(item => {
                    const li = document.createElement('li');
                    li.innerHTML = renderFn(item);
                    li.addEventListener('click', () => {
                        selectedText.textContent = renderFn(item, true); 
                        selectedText.style.color = 'var(--text-main)';
                        hidden.value = item.id; 
                        
                        if (dropdownId === 'dropdown_material') {
                            const inputCantidad = document.getElementById('cantidad');
                            if (inputCantidad) inputCantidad.setAttribute('data-max-stock', item.current_stock);
                        }

                        menu.classList.remove('active'); 
                        header.classList.remove('input-error');
                    });
                    list.appendChild(li);
                });
            } else {
                list.innerHTML = '<div class="dropdown-empty">No hay registros con stock disponible para esta categoría.</div>';
            }
        } catch (error) {
            list.innerHTML = '<div class="dropdown-empty" style="color:var(--color-danger)">Error cargando la lista.</div>';
        }
    }

    header.addEventListener('click', function(e) {
        e.stopPropagation();
        const isActive = menu.classList.contains('active');
        document.querySelectorAll('.dropdown-menu').forEach(m => m.classList.remove('active'));
        if (!isActive) {
            menu.classList.add('active');
            input.focus();
            input.value = ''; 
            fetchDropdownData(''); 
        }
    });

    document.addEventListener('click', function(e) {
        if (!dropdown.contains(e.target)) menu.classList.remove('active');
    });

    input.addEventListener('input', function() {
        clearTimeout(debounceTimer);
        const query = input.value.trim();
        debounceTimer = setTimeout(() => fetchDropdownData(query), 300);
    });
}

function renderEmployeeItem(item, plainText = false) {
    const fullName = `${item.first_name} ${item.paternal_last_name}`;
    if (plainText) return fullName;
    return `<span><strong>${item.first_name}</strong> ${item.paternal_last_name}</span>`;
}

function renderMaterialItem(item, plainText = false) {
    if (plainText) return `${item.sku} - ${item.description} (${item.unit_of_measure})`;
    return `<div style="display: flex; justify-content: space-between; width: 100%;">
                <span><span class="badge-sku">${item.sku}</span> ${item.description}</span>
                <span style="color: var(--color-success); font-weight:bold; font-size: 0.85rem;">Stock: ${item.current_stock} ${item.unit_of_measure}</span>
            </div>`;
}

// --- 3. VALIDACIÓN ESTRICTA AL GUARDAR ---
document.getElementById('formVentanilla').addEventListener('submit', async function(event) {
    event.preventDefault(); 

    const empHidden = document.getElementById('employee_id').value;
    const matHidden = document.getElementById('item_id').value;
    const inputCantidad = document.getElementById('cantidad');
    const inputFecha = document.getElementById('fecha_esperada');
    const isConsumible = document.getElementById('op_consumible').checked;
    
    let hasError = false;

    if (empHidden === '') {
        alert('⚠️ Empleado no válido. Seleccione uno de la lista.');
        document.getElementById('header_empleado').classList.add('input-error');
        setTimeout(() => document.getElementById('header_empleado').classList.remove('input-error'), 3000);
        hasError = true;
    }

    if (!hasError && matHidden === '') {
        alert('⚠️ Material no válido. Seleccione un artículo de la lista.');
        document.getElementById('header_material').classList.add('input-error');
        setTimeout(() => document.getElementById('header_material').classList.remove('input-error'), 3000);
        hasError = true;
    }

    if (!isConsumible && !hasError && inputFecha.value === '') {
        alert('⚠️ Seleccione una fecha esperada de devolución.');
        inputFecha.style.borderColor = '#ef4444';
        setTimeout(() => inputFecha.style.borderColor = '', 3000);
        hasError = true;
    }

    if (!hasError && inputCantidad.hasAttribute('data-max-stock')) {
        const cantidadPedida = parseFloat(inputCantidad.value);
        const stockDisponible = parseFloat(inputCantidad.getAttribute('data-max-stock'));

        if (cantidadPedida > stockDisponible) {
            mostrarModalStock(cantidadPedida, stockDisponible);
            hasError = true;
        }
    }

    if (hasError) return;

    // --- 🚀 COMUNICACIÓN CON EL SERVIDOR VÍA AJAX ---
    const form = this;
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalBtnHtml = submitBtn.innerHTML;
    
    submitBtn.disabled = true;
    submitBtn.innerHTML = 'Procesando...';

    try {
        const formData = new FormData(form);
        const response = await fetch(form.action, {
            method: 'POST',
            body: formData
        });

        // Revisamos primero si la respuesta es JSON válido para evitar que reviente JS
        const responseText = await response.text();
        let result;
        try {
            result = JSON.parse(responseText);
        } catch(e) {
            console.error("Respuesta no es JSON:", responseText);
            throw new Error("El servidor devolvió un error interno o texto plano.");
        }

        if (result.success === true) {
            window.location.href = '../views/dashboard.php';
        } else {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalBtnHtml;

            if (result.error_type === 'STOCK_INSUFFICIENT') {
                mostrarModalStock(result.requested, result.available);
            } else {
                alert('⚠️ Error en el servidor: ' + result.message);
            }
        }
    } catch (error) {
        console.error("Error al procesar la salida:", error);
        alert('⚠️ Error crítico: ' + error.message);
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalBtnHtml;
    }
});

function mostrarModalStock(pedido, disponible) {
    const inputCantidad = document.getElementById('cantidad');
    const modal = document.getElementById('modal_alerta_stock');
    if(!modal) return; // Antifallo si el modal no existe

    document.getElementById('alerta_stock_pedido').textContent = pedido;
    document.getElementById('alerta_stock_disponible').textContent = disponible;
    modal.style.display = 'flex';
    
    if (inputCantidad) {
        inputCantidad.style.borderColor = '#ef4444';
        inputCantidad.style.color = '#ef4444';
    }
}

function cerrarModalStock() {
    const modal = document.getElementById('modal_alerta_stock');
    if(modal) modal.style.display = 'none';
    
    const inputCantidad = document.getElementById('cantidad');
    if (inputCantidad) {
        inputCantidad.style.borderColor = ''; 
        inputCantidad.style.color = 'var(--text-main)';
        inputCantidad.focus(); 
    }
}