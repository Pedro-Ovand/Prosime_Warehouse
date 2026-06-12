<?php 
require_once 'session_check.php'; 

// AGREGAMOS ESTO: Leemos el nombre del archivo actual (ej. 'ventanilla.php')
$current_page = basename($_SERVER['PHP_SELF']); 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prosime Almacén</title>
    
    <link rel="stylesheet" href="../public/css/variables.css">
    <link rel="stylesheet" href="../public/css/main.css">
    
    <script>
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark-theme');
        }
    </script>
</head>
<body class="<?= isset($_COOKIE['theme']) && $_COOKIE['theme'] === 'dark' ? 'dark-theme' : '' ?>">

<header class="top-navbar">
    <div class="nav-left">
            <img src="../public/assets/logo_prosime.png" alt="Prosime Logo" class="logo_prosime">

        <nav class="nav-links">
            <a href="dashboard.php" class="nav-item <?= ($current_page == 'dashboard.php') ? 'active' : '' ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 3v16a2 2 0 0 0 2 2h16"/><path d="M18 17V9"/><path d="M13 17V5"/><path d="M8 17v-3"/>
                </svg>
                Command Deck
            </a>
            
            <a href="ventanilla.php" class="nav-item <?= ($current_page == 'ventanilla.php') ? 'active' : '' ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" x2="12" y1="3" y2="15"/>
                </svg>
                Prestar
            </a>
            
            <a href="devolver.php" class="nav-item <?= ($current_page == 'devolver.php') ? 'active' : '' ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/>
                </svg>
                Devolver
            </a>
            
            <a href="entrada.php" class="nav-item <?= ($current_page == 'entrada.php') ? 'active' : '' ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/>
                </svg>
                Entrada Stock
            </a>
            
            <a href="inventario.php" class="nav-item <?= ($current_page == 'inventario.php') ? 'active' : '' ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect width="8" height="4" x="8" y="2" rx="1" ry="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="M12 11h4"/><path d="M12 16h4"/><path d="M8 11h.01"/><path d="M8 16h.01"/>
                </svg>
                Inventario
            </a>
            
            <a href="personal.php" class="nav-item <?= ($current_page == 'personal.php') ? 'active' : '' ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
                Personal
            </a>
        </nav>
    </div>

    <div class="nav-right">
        <!-- Botón Toggle de Tema -->
        <button id="theme-toggle" class="theme-toggle" aria-label="Cambiar tema">
            <!-- Icono Luna -->
            <svg id="icon-moon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: block;"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
            <!-- Icono Sol -->
            <svg id="icon-sun" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
        </button>

        <a href="../actions/auth/logout.php" class="btn-logout" style="text-decoration: none; display: flex; align-items: center; gap: 0.5rem; color: #ef4444; font-weight: 500; cursor: pointer;">
    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
        <polyline points="16 17 21 12 16 7"></polyline>
        <line x1="21" y1="12" x2="9" y2="12"></line>
    </svg>
    Salir
</a>
    </div>
</header>

<main class="main-content">

<!-- Script lógico para el botón Toggle -->
<script>
    const themeBtn = document.getElementById('theme-toggle');
    const body = document.body;
    const iconMoon = document.getElementById('icon-moon');
    const iconSun = document.getElementById('icon-sun');

    // Revisar estado inicial
    if (localStorage.getItem('theme') === 'dark') {
        body.classList.add('dark-theme');
        iconMoon.style.display = 'none';
        iconSun.style.display = 'block';
    }

    themeBtn.addEventListener('click', () => {
        body.classList.toggle('dark-theme');
        
        if (body.classList.contains('dark-theme')) {
            localStorage.setItem('theme', 'dark');
            document.cookie = "theme=dark; path=/; max-age=31536000"; // Guardar para PHP
            iconMoon.style.display = 'none';
            iconSun.style.display = 'block';
        } else {
            localStorage.setItem('theme', 'light');
            document.cookie = "theme=light; path=/; max-age=31536000";
            iconMoon.style.display = 'block';
            iconSun.style.display = 'none';
        }
    });
</script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const navLinksContainer = document.querySelector('.nav-links');
    const activeItem = document.querySelector('.nav-item.active');
    const allItems = document.querySelectorAll('.nav-item');

    // Función para calcular y mover la pastilla
    function updateGlider(element) {
        if (!element || !navLinksContainer) return;
        
        const containerRect = navLinksContainer.getBoundingClientRect();
        const elementRect = element.getBoundingClientRect();
        
        navLinksContainer.style.setProperty('--glider-pos', `${elementRect.left - containerRect.left}px`);
        navLinksContainer.style.setProperty('--glider-width', `${elementRect.width}px`);
    }

    if (activeItem) {
        // 1. Posicionamos la pastilla inmediatamente (mientras es invisible)
        updateGlider(activeItem);
        
        // 2. Damos 50ms para que la fuente cargue bien, recalculamos, y ENCENDEMOS la visibilidad
        setTimeout(() => {
            updateGlider(activeItem); 
            navLinksContainer.classList.add('is-ready'); // Activa la opacidad y las animaciones
        }, 50);
    }

    // 3. Cuando el mouse pasa por otros botones, la pastilla lo sigue
    allItems.forEach(item => {
        item.addEventListener('mouseenter', (e) => updateGlider(e.target));
    });

    // 4. Cuando el mouse sale de todo el menú, la pastilla regresa a su dueño original
    navLinksContainer.addEventListener('mouseleave', () => {
        updateGlider(activeItem);
    });
});
</script>
</body>
</html>