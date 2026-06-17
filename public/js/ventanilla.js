// ==========================================================================
// PROSIME - LÓGICA DE VENTANILLA (IMMEDIATE SEARCHABLE DROPDOWNS)
// ==========================================================================

// 🛡️ VARIABLE GLOBAL: Almacena la URL dinámica para buscar por categoría
let currentUrlBusquedaMaterial = '../actions/inventario/search_item_filtered.php?type=INVENTARIO GENERAL';

document.addEventListener('DOMContentLoaded', function() {
    toggleFormMode();
    
    // Inicializar el Dropdown de Empleados (Este no cambia, siempre busca empleados)
    setupSearchableDropdown(
        'dropdown_empleado', 'header_empleado', 'selected_empleado', 'menu_empleado', 'buscar_empleado', 'lista_empleados', 'employee_id', 
        '../actions/personal/search_employee.php', renderEmployeeItem
    );

    // Inicializar el Dropdown de Materiales (Le pasamos 'DYNAMIC' para que sepa que debe leer la variable global)
    setupSearchableDropdown(
        'dropdown_material', 'header_material', 'selected_material', 'menu_material', 'buscar_material', 'lista_materiales', 'item_id', 
        'DYNAMIC', renderMaterialItem
    );
});

// --- 1. LÓGICA DE PRÉSTAMO VS CONSUMIBLE ---
function toggleFormMode() {
    const isConsumible = document.getElementById('op_consumible').checked;
    const divFecha = document.getElementById('div_fecha_devolucion');
    const inputFecha = document.getElementById('fecha_esperada');
    
    // 1. Cambiamos la URL global dependiendo de qué botón esté activo
    if (isConsumible) {
        currentUrlBusquedaMaterial = '../actions/inventario/search_item_filtered.php?type=CONSUMIBLE GENERAL';
        
        divFecha.style.display = 'none';
        inputFecha.removeAttribute('required');
        inputFecha.value = '';
    } else {
        currentUrlBusquedaMaterial = '../actions/inventario/search_item_filtered.php?type=INVENTARIO GENERAL';
        
        divFecha.style.display = 'block';
        inputFecha.setAttribute('required', 'required');
    }
    
    // 2. Limpiamos el buscador para que no se quede con el artículo equivocado seleccionado
    resetDropdownMaterial();
}

// Función para vaciar la selección al cambiar de pestaña
function resetDropdownMaterial() {
    const hiddenInput = document.getElementById('item_id');
    const selectedText = document.getElementById('selected_material');
    const searchInput = document.getElementById('buscar_material');
    
    if(hiddenInput) hiddenInput.value = '';
    if(selectedText) {
        selectedText.textContent = 'Seleccione un material...';
        selectedText.style.color = '#9ca3af'; // 🪙 UX: Regresa a gris de sugerencia
    }
    if(searchInput) {
        searchInput.value = '';
        // Simulamos que el usuario borró el texto para que la lista se limpie en memoria
        searchInput.dispatchEvent(new Event('input')); 
    }
}

// Función para limpiar todo el formulario al presionar "Limpiar"
function resetHiddenFields() {
    document.getElementById('employee_id').value = '';
    document.getElementById('item_id').value = '';
    
    const selEmp = document.getElementById('selected_empleado');
    const selMat = document.getElementById('selected_material');
    
    if(selEmp) {
        selEmp.textContent = 'Seleccione un empleado...';
        selEmp.style.color = '#9ca3af'; // 🪙 UX: Forzar gris
    }
    if(selMat) {
        selMat.textContent = 'Seleccione un material...';
        selMat.style.color = '#9ca3af'; // 🪙 UX: Forzar gris
    }
}

// --- 2. MOTOR DEL COMBO-BOX PROFESIONAL ---
function setupSearchableDropdown(dropdownId, headerId, selectedId, menuId, inputId, listId, hiddenId, endpoint, renderFn) {
    const dropdown = document.getElementById(dropdownId);
    const header = document.getElementById(headerId);
    const selectedText = document.getElementById(selectedId);
    const menu = document.getElementById(menuId);
    const input = document.getElementById(inputId);
    const list = document.getElementById(listId);
    const hidden = document.getElementById(hiddenId);
    let debounceTimer;

    // Al iniciar, nos aseguramos de que el texto de cabecera sea gris por defecto
    if (selectedText && !hidden.value) {
        selectedText.style.color = '#9ca3af';
    }

    async function fetchDropdownData(query = '') {
        list.innerHTML = '<div class="dropdown-empty">Cargando opciones...</div>';
        try {
            // 🛡️ MAGIA: Si el endpoint dice DYNAMIC, leemos la variable global que cambia con los botones.
            const targetEndpoint = (endpoint === 'DYNAMIC') ? currentUrlBusquedaMaterial : endpoint;
            
            // Verificamos si la URL ya tiene parámetros para saber si poner ? o &
            const separador = targetEndpoint.includes('?') ? '&' : '?';
            const response = await fetch(`${targetEndpoint}${separador}q=${encodeURIComponent(query)}`);
            
            const data = await response.json();
            
            list.innerHTML = '';
            
            if (data.length > 0) {
                data.forEach(item => {
                    const li = document.createElement('li');
                    li.innerHTML = renderFn(item);
                    
                    li.addEventListener('click', () => {
                        selectedText.textContent = renderFn(item, true); // Actualizar texto en cabecera
                        
                        // 🖤 MAGIA UX: Cambia el texto a negro cuando el usuario ya seleccionó un registro real
                        selectedText.style.color = 'var(--text-main)';
                        
                        hidden.value = item.id; // Guardar ID en input oculto
                        menu.classList.remove('active'); // Cerrar el dropdown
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

    // Al hacer clic en el componente, abrimos y disparamos la consulta INMEDIATA
    header.addEventListener('click', function(e) {
        e.stopPropagation();
        const isActive = menu.classList.contains('active');
        
        document.querySelectorAll('.dropdown-menu').forEach(m => m.classList.remove('active'));

        if (!isActive) {
            menu.classList.add('active');
            input.focus();
            input.value = ''; // Limpiar campo visual de búsqueda
            fetchDropdownData(''); // Trae todo de inmediato al abrir sin forzar letras
        }
    });

    // Cerrar al hacer clic afuera
    document.addEventListener('click', function(e) {
        if (!dropdown.contains(e.target)) {
            menu.classList.remove('active');
        }
    });

    // Lógica al teclear dentro de la barra de búsqueda interna
    input.addEventListener('input', function() {
        clearTimeout(debounceTimer);
        const query = input.value.trim();
        
        // Debounce de 300ms para no sobrecargar de consultas repetitivas la BD
        debounceTimer = setTimeout(() => {
            fetchDropdownData(query);
        }, 300);
    });
}

function renderEmployeeItem(item, plainText = false) {
    const fullName = `${item.first_name} ${item.paternal_last_name}`;
    if (plainText) return fullName;
    return `<span><strong>${item.first_name}</strong> ${item.paternal_last_name}</span>`;
}

function renderMaterialItem(item, plainText = false) {
    // 1. Esto es lo que se queda escrito en la caja blanca cuando ya seleccionas algo
    if (plainText) return `${item.sku} - ${item.description} (${item.unit_of_measure})`;
    
    // 2. Esto es lo que se dibuja en la lista desplegable
    return `<div style="display: flex; justify-content: space-between; width: 100%;">
                <span>
                    <span class="badge-sku">${item.sku}</span> 
                    ${item.description}
                </span>
                <span style="color: var(--color-success); font-weight:bold; font-size: 0.85rem;">
                    Stock: ${item.current_stock} ${item.unit_of_measure}
                </span>
            </div>`;
}

// --- 3. VALIDACIÓN ESTRICTA AL GUARDAR ---
document.getElementById('formVentanilla').addEventListener('submit', function(event) {
    const empHidden = document.getElementById('employee_id').value;
    const matHidden = document.getElementById('item_id').value;
    let hasError = false;

    if (empHidden === '') {
        alert('⚠️ Empleado no válido. Despliegue el menú y seleccione uno de la lista.');
        document.getElementById('header_empleado').classList.add('input-error');
        setTimeout(() => document.getElementById('header_empleado').classList.remove('input-error'), 3000);
        hasError = true;
    }

    if (!hasError && matHidden === '') {
        alert('⚠️ Material no válido. Despliegue el menú y seleccione un artículo de la lista.');
        document.getElementById('header_material').classList.add('input-error');
        setTimeout(() => document.getElementById('header_material').classList.remove('input-error'), 3000);
        hasError = true;
    }

    if (hasError) event.preventDefault(); 
});