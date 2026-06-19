<?php
/**
 * VISTA: Login Light Theme (Acceso Prosime)
 * Traducido de React/Tailwind a PHP/Vanilla CSS
 */
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: views/dashboard.php");
    exit();
}

$error_message = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso - Prosime Industrial</title>
    
    <link rel="stylesheet" href="public/css/variables.css">
    <link rel="stylesheet" href="public/css/login.css">
</head>
<body>

<div class="split-container">
    
    <aside class="image-side">
        <div class="overlay"></div>
        <div class="brand-text">
            <h1>Prosime Almacén</h1>
            <p>Control de Inventario y Activos</p>
        </div>
    </aside>

    <main class="form-side">
        <div class="login-box">
            
            <div class="header-form">
                <div class="logo-wrapper" style="display: flex; justify-content: center; margin-bottom: 1rem;">
                    <video id="prosime_logo_vid" src="public/assets/video.mp4" class="logo_prosime" muted playsinline disablePictureInPicture oncontextmenu="return false;" style="width: 250px; height: auto; border-radius: 15px;"></video>
                </div> 
                <h2>Bienvenido de nuevo</h2>
                <p class="subtitle">Ingresa tus credenciales para acceder.</p>
            </div>

            <?php if (!empty($error_message)): ?>
                <div class="alert-error">
                    <?= htmlspecialchars($error_message, ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>

            <form action="actions/auth/login.php" method="POST" autocomplete="off">
                
                <div class="form-group">
                    <label for="email">Correo electrónico</label>
                    <div class="input-wrapper">
                        <svg class="icon-left" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                        <input type="email" id="email" name="email" required placeholder="tu@correo.com">
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <div class="input-wrapper">
                        <svg class="icon-left" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        <input type="password" id="password" name="password" required placeholder="••••••••">
                        <button type="button" class="btn-toggle-password" onclick="togglePassword()" aria-label="Mostrar contraseña">
                            <svg id="eye-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-submit">Iniciar Sesión</button>
            </form>

            
        </div>
    </main>

</div>

<script>
    // ==========================================================================
    // 🛡️ CONTROL DEL VIDEO DE PROSIME
    // ==========================================================================
    document.addEventListener('DOMContentLoaded', function() {
        const video = document.getElementById('prosime_logo_vid');
        
        // ⏱️ Define aquí en qué segundo exacto quieres que se congele el video
        const segundoDeCorte = 7; 
        
        if (video) {
            // Le damos play manualmente
            video.play().catch(error => {
                console.log("El autoplay fue bloqueado por el navegador:", error);
            });

            // Escuchamos el progreso y pausamos en el segundo indicado
            video.addEventListener('timeupdate', function() {
                if (video.currentTime >= segundoDeCorte) {
                    video.pause(); 
                }
            });
        }
    });

    // ==========================================================================
    // 👁️ MOSTRAR / OCULTAR CONTRASEÑA
    // ==========================================================================
    function togglePassword() {
        const pwdInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eye-icon');
        
        if (pwdInput.type === 'password') {
            pwdInput.type = 'text';
            // Cambia al ícono de ojo tachado (EyeOff)
            eyeIcon.innerHTML = '<path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" x2="22" y1="2" y2="22"/>';
        } else {
            pwdInput.type = 'password';
            // Regresa al ícono de ojo normal (Eye)
            eyeIcon.innerHTML = '<path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>';
        }
    }
</script>

</body>
</html>