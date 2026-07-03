/**
 * Lógica del Modal Informativo en Devolver.php con Soporte de UoM
 */

document.addEventListener('DOMContentLoaded', function() {
    // 1. Asignamos el evento de clic a todas las filas con la clase .fila-prestamo
    const filas = document.querySelectorAll('.fila-prestamo');
    
    filas.forEach(fila => {
        fila.addEventListener('click', function(event) {
            
            // 2. Si el clic fue en un input o botón (dentro de la celda de acción), abortamos
            if (event.target.closest('.no-modal-trigger') || event.target.closest('form')) {
                return;
            }

            // 3. Extraemos los datos limpios de los atributos data-*
            const sku = this.getAttribute('data-sku');
            const desc = this.getAttribute('data-desc');
            const emp = this.getAttribute('data-emp');
            const qty = this.getAttribute('data-qty');
            const uom = this.getAttribute('data-uom'); // 🛡️ Leemos la unidad de medida (PZA, KG, MTS, etc.)
            const dateOut = this.getAttribute('data-out');
            const dateIn = this.getAttribute('data-in');
            const proj = this.getAttribute('data-proj');
            const notes = this.getAttribute('data-notes');
            const badgeHtml = this.getAttribute('data-badge');
            const admin = this.getAttribute('data-admin'); 

            // 4. Se los pasamos a la función de renderizado combinando la cantidad con su medida
            const cantidadConMedida = qty + " " + uom;
            abrirModalInfo(sku, desc, emp, cantidadConMedida, dateOut, dateIn, proj, notes, badgeHtml, admin);
        });
    });
});

function abrirModalInfo(sku, description, employee, quantity, dateOut, dateIn, project, notes, statusBadgeHtml, admin) {
    const modal = document.getElementById('modal_info_prestamo');
    if (!modal) return;

    // Inyectamos los datos en el DOM
    document.getElementById('info_modal_sku_subtitle').textContent = sku;
    document.getElementById('info_modal_description').textContent = description;
    document.getElementById('info_modal_employee').textContent = employee;
    document.getElementById('info_modal_quantity').textContent = quantity; // Muestra "X PZA" de forma vistosa
    document.getElementById('info_modal_date_out').textContent = dateOut;
    document.getElementById('info_modal_date_in').textContent = dateIn;
    document.getElementById('info_modal_project').textContent = project;
    document.getElementById('info_modal_admin').textContent = admin;
    
    const notesEl = document.getElementById('info_modal_notes');
    if (notes === 'Ninguna.' || notes === '') {
        notesEl.style.opacity = '0.5';
        notesEl.textContent = "El almacenista no registró observaciones físicas durante la salida.";
    } else {
        notesEl.style.opacity = '1';
        notesEl.textContent = notes;
    }

    // Inyectamos el badge de estatus directamente como HTML (Decodificado)
    const badgeContainer = document.getElementById('info_modal_badge_status');
    const txt = document.createElement("textarea");
    txt.innerHTML = statusBadgeHtml;
    badgeContainer.innerHTML = txt.value;

    // Mostramos el modal
    modal.style.display = 'flex';
}

function cerrarModalInfo() {
    const modal = document.getElementById('modal_info_prestamo');
    if (modal) {
        modal.style.display = 'none';
    }
}