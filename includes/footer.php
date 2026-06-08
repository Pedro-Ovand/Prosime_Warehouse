<script src="../public/js/main.js?v=<?php echo time(); ?>"></script>

    <?php
    // ==========================================================================
    // SISTEMA GLOBAL DE NOTIFICACIONES (INYECCIÓN SEGURA)
    // ==========================================================================
    
    if (isset($_SESSION['mensaje_exito'])) {
        $msg = htmlspecialchars($_SESSION['mensaje_exito'], ENT_QUOTES, 'UTF-8');
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                if(typeof showToast === 'function') showToast('{$msg}', 'success');
            });
        </script>";
        unset($_SESSION['mensaje_exito']);
    }

    if (isset($_SESSION['mensaje_error'])) {
        $msg = htmlspecialchars($_SESSION['mensaje_error'], ENT_QUOTES, 'UTF-8');
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                if(typeof showToast === 'function') showToast('{$msg}', 'error');
            });
        </script>";
        unset($_SESSION['mensaje_error']);
    }
    ?>
</body>
</html>