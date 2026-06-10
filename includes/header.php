<?php require_once 'session_check.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prosime Almacén</title>
    
    <link rel="stylesheet" href="../public/css/variables.css">
    <link rel="stylesheet" href="../public/css/main.css">
    
    <!-- Script para evitar el parpadeo blanco al cargar en modo oscuro -->
    <script>
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark-theme');
        }
    </script>
</head>
<!-- Aplicamos la clase si el theme está guardado -->
<body class="<?= isset($_COOKIE['theme']) && $_COOKIE['theme'] === 'dark' ? 'dark-theme' : '' ?>">

<header class="top-navbar">
    <div class="nav-left">
        <a href="dashboard.php" class="brand">
            <div class="brand-icon">
                <!-- Icono SVG Almacén -->
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 8.35V20a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V8.35A2 2 0 0 1 3.26 6.5l8-3.2a2 2 0 0 1 1.48 0l8 3.2A2 2 0 0 1 22 8.35Z"/><path d="M6 18h12"/><path d="M6 14h12"/><rect width="12" height="12" x="6" y="10"/></svg>
            </div>
            Prosime Almacén
        </a>

        <nav class="nav-links">
            <a href="dashboard.php" class="nav-item active">📊 Command Deck</a>
            <a href="ventanilla.php" class="nav-item">📤 Prestar</a>
            <a href="devolver.php" class="nav-item">📥 Devolver</a>
            <a href="entrada.php" class="nav-item">📦 Entrada Stock</a>
            <a href="inventario.php" class="nav-item">📋 Inventario</a>
            <a href="personal.php" class="nav-item">📋 Personal</a>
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