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



// =============================================================================
// MENÚ MOBILE — Toggle dropdown panel
// Gestiona el botón hamburguesa y el panel de navegación mobile.
// No interfiere con el glider de desktop (.nav-links) que opera en header.php.
// =============================================================================
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        const menuToggle  = document.getElementById('menu-toggle');
        const mobilePanel = document.getElementById('mobile-nav-panel');

        if (!menuToggle || !mobilePanel) return;

        const ICON_MENU  = `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="18" y2="18"/></svg>`;
        const ICON_CLOSE = `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" x2="6" y1="6" y2="18"/><line x1="6" x2="18" y1="6" y2="18"/></svg>`;

        function openMenu() {
            mobilePanel.classList.add('is-open');
            menuToggle.setAttribute('aria-expanded', 'true');
            menuToggle.innerHTML = ICON_CLOSE;
        }

        function closeMenu() {
            mobilePanel.classList.remove('is-open');
            menuToggle.setAttribute('aria-expanded', 'false');
            menuToggle.innerHTML = ICON_MENU;
        }

        function toggleMenu() {
            mobilePanel.classList.contains('is-open') ? closeMenu() : openMenu();
        }

        menuToggle.addEventListener('click', function (e) {
            e.stopPropagation();
            toggleMenu();
        });

        document.addEventListener('click', function (e) {
            if (!mobilePanel.contains(e.target) && e.target !== menuToggle && !menuToggle.contains(e.target)) {
                closeMenu();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') { closeMenu(); menuToggle.focus(); }
        });

        // Cerrar si el usuario redimensiona a desktop con el panel abierto
        window.matchMedia('(min-width: 1024px)').addEventListener('change', function (e) {
            if (e.matches) closeMenu();
        });
    });
}());
