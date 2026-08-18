<?php 
if (session_status() === PHP_SESSION_NONE) { 
    session_start(); 
}

require_once 'session_check.php'; 

// Leemos el nombre del archivo actual (ej. 'ventanilla.php')
$current_page = basename($_SERVER['PHP_SELF']); 

// Extraemos el nombre estandarizado y el rol de forma segura
$nombre_usuario = isset($_SESSION['user_nombre']) && !empty($_SESSION['user_nombre']) 
                ? htmlspecialchars($_SESSION['user_nombre']) 
                : 'Usuario Desconocido';

// Formatear el rol para que se vea estético
$rol_raw = strtoupper(trim($_SESSION['role'] ?? ''));
$rol_formateado = ($rol_raw === 'ADMIN') ? 'Administrador' : (($rol_raw === 'ALMACENISTA') ? 'Almacenista' : 'Sin Rol Asignado');
$rol_color = ($rol_raw === 'ADMIN') ? 'var(--color-danger, #ef4444)' : 'var(--text-muted)';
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
        <!-- Botón hamburguesa: solo visible en < 1024px mediante CSS -->
        <button id="menu-toggle" class="hamburger-btn" aria-label="Abrir menú" aria-expanded="false" aria-controls="mobile-nav-panel">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="18" y2="18"/>
            </svg>
        </button>

        <img src="../public/assets/logo_prosime.png" alt="Prosime Logo" class="logo_prosime">

        <!-- Navegación horizontal con Glider — solo visible en desktop (≥ 1024px) -->
        <nav class="nav-links">
            <a href="dashboard.php" class="nav-item <?= ($current_page == 'dashboard.php') ? 'active' : '' ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 3v16a2 2 0 0 0 2 2h16"/><path d="M18 17V9"/><path d="M13 17V5"/><path d="M8 17v-3"/>
                </svg>
                Panel de Control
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

            <a href="proyectos.php" class="nav-item <?= ($current_page == 'proyectos.php') ? 'active' : '' ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
                Proyectos
            </a>
        </nav>
    </div>

    <div class="nav-right">

        <!-- Bloque de usuario: oculto en móvil mediante CSS (.nav-user-block) -->
        <div class="nav-user-block">
            <div class="user-greeting-wrapper">
                
                <div class="greeting-text">
                    ¡Bienvenido! 
                </div>

                <div class="user-info-reveal" style="display: flex; flex-direction: column; line-height: 1.2;">
                    <span style="font-weight: 600; font-size: 0.9rem; color: var(--text-main); white-space: nowrap;"><?= $nombre_usuario ?></span>
                    <span style="font-size: 0.75rem; font-weight: 500; color: <?= $rol_color ?>;"><?= $rol_formateado ?></span>
                </div>

            </div>
        </div>

        <!-- Botones de acción: siempre visibles -->
        <div class="nav-actions">
            <button id="theme-toggle" class="theme-toggle" aria-label="Cambiar tema">
                <svg id="icon-moon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: block;"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
                <svg id="icon-sun" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
            </button>

            <a href="../actions/auth/logout.php" class="btn-logout">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                    <polyline points="16 17 21 12 16 7"></polyline>
                    <line x1="21" y1="12" x2="9" y2="12"></line>
                </svg>
                <span class="logout-label">Salir</span>
            </a>
        </div>
    </div>
</header>

<!-- =====================================================================
     PANEL DE NAVEGACIÓN MOBILE (dropdown debajo del navbar)
     Solo se muestra en pantallas < 1024px. El JS lo gestiona.
     ===================================================================== -->
<nav class="mobile-nav-panel" id="mobile-nav-panel" aria-label="Navegación móvil">

    <a href="dashboard.php" class="nav-item-mobile <?= ($current_page == 'dashboard.php') ? 'active' : '' ?>">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 3v16a2 2 0 0 0 2 2h16"/><path d="M18 17V9"/><path d="M13 17V5"/><path d="M8 17v-3"/>
        </svg>
        Panel de Control
    </a>

    <a href="ventanilla.php" class="nav-item-mobile <?= ($current_page == 'ventanilla.php') ? 'active' : '' ?>">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" x2="12" y1="3" y2="15"/>
        </svg>
        Prestar
    </a>

    <a href="devolver.php" class="nav-item-mobile <?= ($current_page == 'devolver.php') ? 'active' : '' ?>">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/>
        </svg>
        Devolver
    </a>

    <a href="entrada.php" class="nav-item-mobile <?= ($current_page == 'entrada.php') ? 'active' : '' ?>">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/>
        </svg>
        Entrada Stock
    </a>

    <a href="inventario.php" class="nav-item-mobile <?= ($current_page == 'inventario.php') ? 'active' : '' ?>">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect width="8" height="4" x="8" y="2" rx="1" ry="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="M12 11h4"/><path d="M12 16h4"/><path d="M8 11h.01"/><path d="M8 16h.01"/>
        </svg>
        Inventario
    </a>

    <a href="personal.php" class="nav-item-mobile <?= ($current_page == 'personal.php') ? 'active' : '' ?>">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
        </svg>
        Personal
    </a>

    <a href="proyectos.php" class="nav-item-mobile <?= ($current_page == 'proyectos.php') ? 'active' : '' ?>">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
        </svg>
        Proyectos
    </a>

    <div class="mobile-nav-divider"></div>

    <!-- Info del usuario en el panel mobile -->
    <div style="padding: 0.5rem 1rem; display: flex; align-items: center; gap: 0.75rem;">
        <div style="width: 36px; height: 36px; border-radius: 50%; background: rgba(46,49,146,0.1); display: flex; align-items: center; justify-content: center; font-weight: 700; color: var(--color-prosime-blue, #2e3192); font-size: 0.9rem; flex-shrink: 0;">
            <?= mb_strtoupper(mb_substr($nombre_usuario, 0, 1, 'UTF-8'), 'UTF-8') ?>
        </div>
        <div style="display: flex; flex-direction: column; line-height: 1.3;">
            <span style="font-weight: 600; font-size: 0.9rem; color: var(--text-main);"><?= $nombre_usuario ?></span>
            <span style="font-size: 0.75rem; font-weight: 500; color: <?= $rol_color ?>;"><?= $rol_formateado ?></span>
        </div>
    </div>

    <a href="../actions/auth/logout.php" class="btn-logout-mobile">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
            <polyline points="16 17 21 12 16 7"></polyline>
            <line x1="21" y1="12" x2="9" y2="12"></line>
        </svg>
        Cerrar sesión
    </a>

</nav>

<style>
    /* El texto de "Bienvenido" personalizado */
    .greeting-text {
        position: absolute; /* Evita que empuje el layout mientras anima */
        width: 100%;
        text-align: center;
        color: #f59e0b;
        font-size: 1rem;
        font-weight: 700;
        letter-spacing: -0.2px;
        text-shadow: 0 1px 2px rgba(0,0,0,0.05);
        animation: slideUpFadeOut 0.6s cubic-bezier(0.16, 1, 0.3, 1) 1.2s forwards;
    }

    /* La info del usuario que entra desde abajo */
    .user-info-reveal {
        opacity: 0;
        transform: translateY(20px);
        animation: slideUpFadeIn 0.6s cubic-bezier(0.16, 1, 0.3, 1) 1.4s forwards;
    }

    @keyframes slideUpFadeOut {
        0% { opacity: 1; transform: translateY(0); }
        100% { opacity: 0; transform: translateY(-20px); visibility: hidden; }
    }

    @keyframes slideUpFadeIn {
        0% { opacity: 0; transform: translateY(20px); }
        100% { opacity: 1; transform: translateY(0); }
    }
</style>

<main class="main-content">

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