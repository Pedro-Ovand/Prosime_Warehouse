
let materialIdSeleccionadoParaEliminar = null;

document.addEventListener('DOMContentLoaded', () => {
    inicializarFiltrosTabs();
    inicializarBuscador();
});

function inicializarFiltrosTabs() {
    const tabs = document.querySelectorAll('.v0-tab');
    const filas = document.querySelectorAll('.item-row');
    const filaVacia = document.getElementById('fila_vacia_filtro'); 

    tabs.forEach(tab => {
        tab.addEventListener('click', (e) => {
            e.preventDefault();
            tabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');

            const filtro = tab.getAttribute('data-filter');
            let itemsVisibles = 0;

            filas.forEach(fila => {
                if (filtro === 'all') {
                    fila.style.display = '';
                    itemsVisibles++;
                } else {
                    if (fila.classList.contains(`filter-${filtro}`)) {
                        fila.style.display = '';
                        itemsVisibles++;
                    } else {
                        fila.style.display = 'none'; 
                    }
                }
            });

            if (filaVacia) {
                filaVacia.style.display = (itemsVisibles === 0) ? '' : 'none';
            }
            
            const buscador = document.getElementById('buscadorInventario');
            if(buscador) buscador.value = '';
        });
    });
}

function inicializarBuscador() {
    const inputBuscador = document.getElementById('buscadorInventario');
    const filas = document.querySelectorAll('.item-row');
    const filaVacia = document.getElementById('fila_vacia_filtro');

    if (!inputBuscador) return;

    inputBuscador.addEventListener('input', function() {
        const query = this.value.toLowerCase().trim();
        const tabActivo = document.querySelector('.v0-tab.active');
        const filtro = tabActivo ? tabActivo.getAttribute('data-filter') : 'all';

        let itemsVisibles = 0;

        filas.forEach(fila => {
            const coincideConTab = (filtro === 'all') || fila.classList.contains(`filter-${filtro}`);
            
            if (coincideConTab) {
                const sku = fila.querySelector('.badge-sku')?.textContent.toLowerCase() || '';
                const descripcion = fila.querySelector('td[data-label="Descripción"]')?.textContent.toLowerCase() || '';

                if (sku.includes(query) || descripcion.includes(query)) {
                    fila.style.display = '';
                    itemsVisibles++;
                } else {
                    fila.style.display = 'none';
                }
            } else {
                fila.style.display = 'none';
            }
        });

        if (filaVacia) {
            filaVacia.style.display = (itemsVisibles === 0) ? '' : 'none';
        }
    });
}

/**
 * ==========================================
 * LÓGICA DEL MODAL DE EDICIÓN (LECTURA SEGURA DE ATRIBUTOS HTML)
 * ==========================================
 */
function editarMaterial(btnElement) {
    try {
        let item;
        
        // 🌟 LECTURA BLINDADA: Extraemos los datos desde el atributo data-item del botón
        if (typeof btnElement === 'string') {
            // Retrocompatibilidad por si un botón viejo se quedó en caché
            item = JSON.parse(btnElement);
        } else if (btnElement && btnElement.getAttribute) {
            // Lectura segura
            const rawData = btnElement.getAttribute('data-item');
            item = JSON.parse(rawData);
        } else {
            throw new Error("Botón de origen no válido.");
        }

        const modal = document.getElementById('modal_editar_material');

        // Inyectar datos básicos
        document.getElementById('edit_item_id').value = item.id;
        document.getElementById('edit_sku').value = item.sku;
        document.getElementById('edit_modal_sku_subtitle').textContent = item.sku;
        document.getElementById('edit_description').value = item.description;
        document.getElementById('edit_type').value = (item.type || 'INVENTARIO GENERAL').toUpperCase();
        document.getElementById('edit_location').value = item.location || '';
        
        // Inyectar Ficha Técnica de Maquinaria
        document.getElementById('edit_brand').value = item.brand || '';
        document.getElementById('edit_model').value = item.model || '';
        document.getElementById('edit_serial').value = item.serial_number || '';
        document.getElementById('edit_specs').value = item.technical_specs || '';
        document.getElementById('edit_po').value = item.purchase_order || '';
        document.getElementById('edit_supplier').value = item.supplier || '';

        // Inyectar Stock y Finanzas
        document.getElementById('edit_unit').value = item.unit_of_measure || 'PZA';
        document.getElementById('edit_unit_price').value = parseFloat(item.unit_price || 0).toFixed(2);
        document.getElementById('edit_current_stock').value = item.current_stock;
        document.getElementById('edit_min_stock').value = item.minimum_stock;

        if(modal) modal.style.display = 'flex';
        
    } catch (error) {
        console.error("Error decodificando datos del artículo:", error);
        alert("No se pudieron cargar los datos del material. Es posible que el texto contenga caracteres inválidos.");
    }
}

function cerrarModalEditar() {
    const modal = document.getElementById('modal_editar_material');
    if (modal) {
        modal.style.display = 'none';
        document.getElementById('form_editar_material').reset();
    }
}

/**
 * LÓGICA DEL MODAL DE ELIMINACIÓN
 */
function solicitarConfirmacionEliminar(id, sku) {
    try {
        const modal = document.getElementById('modal_confirmar_eliminar');
        const txtSku = document.getElementById('sku_target_modal');
        
        if (modal && txtSku) {
            materialIdSeleccionadoParaEliminar = id;
            txtSku.textContent = sku;
            modal.style.display = 'flex';
        }
    } catch (error) {
        console.error("Error al abrir modal de eliminación:", error);
    }
}

function cerrarModalEliminar() {
    const modal = document.getElementById('modal_confirmar_eliminar');
    if (modal) {
        modal.style.display = 'none';
        materialIdSeleccionadoParaEliminar = null; 
    }
}

function ejecutarEliminacionBackend() {
    if (materialIdSeleccionadoParaEliminar) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '../actions/inventario/eliminar_material.php';

        const inputId = document.createElement('input');
        inputId.type = 'hidden';
        inputId.name = 'item_id';
        inputId.value = materialIdSeleccionadoParaEliminar;

        form.appendChild(inputId);
        document.body.appendChild(form);
        form.submit();
    }
}