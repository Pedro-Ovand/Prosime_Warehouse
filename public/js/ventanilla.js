// ==========================================================================
// PROSIME - LÓGICA DE VENTANILLA (IMMEDIATE SEARCHABLE DROPDOWNS)
// ==========================================================================

document.addEventListener('DOMContentLoaded', function() {
    toggleFormMode();
    
    // Inicializar el Dropdown de Empleados
    setupSearchableDropdown(
        'dropdown_empleado', 'header_empleado', 'selected_empleado', 'menu_empleado', 'buscar_empleado', 'lista_empleados', 'employee_id', 
        '../actions/personal/search_employee.php', renderEmployeeItem
    );

    // Inicializar el Dropdown de Materiales
    setupSearchableDropdown(
        'dropdown_material', 'header_material', 'selected_material', 'menu_material', 'buscar_material', 'lista_materiales', 'item_id', 
        '../actions/inventario/search_item.php', renderMaterialItem
    );
});

// --- 1. LÓGICA DE PRÉSTAMO VS CONSUMIBLE ---
function toggleFormMode() {
    const isConsumible = document.getElementById('op_consumible').checked;
    const divFecha = document.getElementById('div_fecha_devolucion');
    const inputFecha = document.getElementById('fecha_esperada');
    
    if (isConsumible) {
        divFecha.style.display = 'none';
        inputFecha.removeAttribute('required');
        inputFecha.value = '';
    } else {
        divFecha.style.display = 'block';
        inputFecha.setAttribute('required', 'required');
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

    // Función interna para traer datos (sirve para carga inicial y para cuando teclean)
    async function fetchDropdownData(query = '') {
        list.innerHTML = '<div class="dropdown-empty">Cargando opciones...</div>';
        try {
            const response = await fetch(`${endpoint}?q=${encodeURIComponent(query)}`);
            const data = await response.json();
            
            list.innerHTML = '';
            
            if (data.length > 0) {
                data.forEach(item => {
                    const li = document.createElement('li');
                    li.innerHTML = renderFn(item);
                    
                    li.addEventListener('click', () => {
                        selectedText.textContent = renderFn(item, true); // Actualizar texto en cabecera
                        selectedText.style.color = 'var(--text-main)';
                        hidden.value = item.id; // Guardar ID en input oculto
                        menu.classList.remove('active'); // Cerrar el dropdown
                        header.classList.remove('input-error');
                    });
                    list.appendChild(li);
                });
            } else {
                list.innerHTML = '<div class="dropdown-empty">No hay registros con stock disponible.</div>';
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
            fetchDropdownData(''); // <-- NUEVO: Trae todo de inmediato al abrir sin forzar letras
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