/**
 * 🛡️ CONTROLADOR DE INTERACCIONES DE INVENTARIO (CÓDIGO LIMPIO)
 * Encapsula la lógica de los modales y las interacciones del catálogo maestro.
 */

// Variable de estado global (Mantiene en memoria el ID que se va a borrar)
let materialIdSeleccionadoParaEliminar = null;

/**
 * Abre el modal premium de confirmación de borrado
 * @param {number} id - El ID del material en la base de datos
 * @param {string} sku - El código SKU para mostrar en el texto descriptivo
 */
function solicitarConfirmacionEliminar(id, sku) {
    try {
        const modal = document.getElementById('modal_confirmar_eliminar');
        const txtSku = document.getElementById('sku_target_modal');
        
        if (modal && txtSku) {
            // Guardamos el ID en la variable de control
            materialIdSeleccionadoParaEliminar = id;
            
            // Inyectamos el SKU en el texto para que el usuario esté seguro de qué borra
            txtSku.textContent = sku;
            
            // Mostramos el modal usando flex para centrarlo perfectamente
            modal.style.display = 'flex';
        }
    } catch (error) {
        console.error("Error al abrir modal de eliminación:", error);
    }
}

/**
 * Cierra el modal de eliminación de forma segura y limpia la memoria
 */
function cerrarModalEliminar() {
    const modal = document.getElementById('modal_confirmar_eliminar');
    if (modal) {
        modal.style.display = 'none';
        materialIdSeleccionadoParaEliminar = null; // Limpieza de seguridad
    }
}

/**
 * Envía la instrucción de borrado final hacia el backend de PHP
 */
function ejecutarEliminacionBackend() {
    if (materialIdSeleccionadoParaEliminar) {
        
        // 🛡️ CÓDIGO LIMPIO: Creamos un formulario virtual para enviar la petición POST
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '../actions/inventario/eliminar_material.php';

        const inputId = document.createElement('input');
        inputId.type = 'hidden';
        inputId.name = 'item_id';
        inputId.value = materialIdSeleccionadoParaEliminar;

        form.appendChild(inputId);
        document.body.appendChild(form);

        // Disparamos la petición al backend
        form.submit();
    }
}

/**
 * ==========================================
 * LÓGICA DEL MODAL DE EDICIÓN
 * ==========================================
 */

/**
 * Lee los datos de la fila de la tabla y los inyecta en el formulario del modal
 * @param {number} id - El ID del material en la base de datos
 * @param {HTMLElement} btnElement - El botón que disparó el evento (para ubicar la fila)
 */
function editarMaterial(id, btnElement) {
    try {
        const modal = document.getElementById('modal_editar_material');
        
        // Buscamos el elemento "tr" (la fila entera) a la que pertenece el botón
        const fila = btnElement.closest('tr');
        if (!fila) return;

        // Extraemos los datos crudos del HTML de la tabla
        const sku = fila.querySelector('.badge-sku').textContent.trim();
        // La descripción es el texto del tercer 'td' (índice 2)
        const descripcion = fila.querySelectorAll('td')[2].textContent.trim();
        const ubicacion = fila.querySelectorAll('td')[3].textContent.trim() === 'Sin asignar' ? '' : fila.querySelectorAll('td')[3].textContent.trim();
        const stockMinimo = fila.querySelectorAll('td')[4].textContent.trim();
        
        // El stock actual y la unidad están juntos en el mismo 'td', los separamos
        const tdStock = fila.querySelectorAll('td')[5];
        const stockActual = tdStock.querySelector('span:first-child').textContent.trim();
        const unidad = tdStock.querySelector('span:last-child').textContent.trim();

        // El tipo (INVENTARIO GENERAL o CONSUMIBLE GENERAL) lo sacamos de las clases de la fila
        let tipo = "INVENTARIO GENERAL";
        if (fila.classList.contains('filter-consumible')) {
            tipo = "CONSUMIBLE GENERAL";
        }

        // =====================================
        // INYECCIÓN DE DATOS EN EL FORMULARIO
        // =====================================
        document.getElementById('edit_item_id').value = id;
        document.getElementById('edit_sku').value = sku;
        document.getElementById('edit_modal_sku_subtitle').textContent = sku;
        document.getElementById('edit_description').value = descripcion;
        document.getElementById('edit_type').value = tipo;
        document.getElementById('edit_location').value = ubicacion;
        document.getElementById('edit_unit').value = unidad;
        document.getElementById('edit_current_stock').value = stockActual;
        document.getElementById('edit_min_stock').value = stockMinimo;

        // Mostramos el modal
        if(modal) modal.style.display = 'flex';
        
    } catch (error) {
        console.error("Error extrayendo datos para edición:", error);
    }
}

/**
 * Cierra el modal de edición
 */
function cerrarModalEditar() {
    const modal = document.getElementById('modal_editar_material');
    if (modal) {
        modal.style.display = 'none';
        document.getElementById('form_editar_material').reset();
    }
}