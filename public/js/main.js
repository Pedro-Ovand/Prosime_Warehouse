// --- FILTRADO Y BÚSQUEDA DE INVENTARIO (ESTILO V0) ---
document.addEventListener('DOMContentLoaded', function() {
    const buscador = document.getElementById('buscadorInventario');
    const tabs = document.querySelectorAll('.v0-tab');
    const filas = document.querySelectorAll('.item-row');
    
    if (!buscador || filas.length === 0) return;

    let filtroActual = 'all';

    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            tabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            filtroActual = this.getAttribute('data-filter');
            aplicarFiltrosMaestros();
        });
    });

    buscador.addEventListener('keyup', aplicarFiltrosMaestros);

    function aplicarFiltrosMaestros() {
        const query = buscador.value.toLowerCase().trim();

        filas.forEach(fila => {
            const contenidoTexto = fila.textContent.toLowerCase();
            
            let pasaCategoria = false;
            if (filtroActual === 'all') {
                pasaCategoria = true;
            } else if (filtroActual === 'consumible' && fila.classList.contains('filter-consumible')) {
                pasaCategoria = true;
            } else if (filtroActual === 'activo' && fila.classList.contains('filter-activo')) {
                pasaCategoria = true;
            }

            const pasaTexto = contenidoTexto.includes(query);

            if (pasaCategoria && pasaTexto) {
                fila.style.display = '';
            } else {
                fila.style.display = 'none';
            }
        });
    }
});

