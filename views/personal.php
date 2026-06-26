<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); }


$rol_actual = strtoupper(trim($_SESSION['role'] ?? 'ALMACENISTA'));

if ($rol_actual === 'VISUALIZADOR') {
    $_SESSION['mensaje_error'] = "Acceso Denegado: Tu rol de Visualizador no permite ingresar mercancía al sistema.";
    header("Location: dashboard.php");
    exit();
}


// CORRECCIÓN DE DIRECTORIOS: Como estamos en views/personal.php, solo subimos un nivel (../)
require_once '../includes/header.php'; 
require_once '../config/database.php'; 

$empleados = [];
$usuarios = [];
$contratistas = [];
$error_db = null;

$rol_actual = strtoupper(trim($_SESSION['role'] ?? 'ALMACENISTA'));

// Solo ADMIN y SUPER_ADMIN pueden entrar a esta pantalla
if ($rol_actual !== 'ADMIN' && $rol_actual !== 'SUPER_ADMIN') {
    $_SESSION['mensaje_error'] = "No tienes permisos de Administrador para acceder a la Gestión de Personal.";
    header("Location: dashboard.php");
    exit();
}

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    $stmtEmp = $conn->query("SELECT id, first_name, paternal_last_name, maternal_last_name, position, COALESCE(is_active, 1) as is_active FROM employees ORDER BY first_name ASC");
    $empleados = $stmtEmp->fetchAll(PDO::FETCH_OBJ);

    $stmtUsu = $conn->query("SELECT id, first_name, paternal_last_name, maternal_last_name, email AS username, role, COALESCE(is_active, 1) as is_active FROM users ORDER BY email ASC");
    $usuarios = $stmtUsu->fetchAll(PDO::FETCH_OBJ);

    $stmtCon = $conn->query("SELECT id, first_name, paternal_last_name, maternal_last_name, company_name, COALESCE(is_active, 1) as is_active FROM contractors ORDER BY first_name ASC");
    $contratistas = $stmtCon->fetchAll(PDO::FETCH_OBJ);

} catch (PDOException $e) {
    error_log("Error al cargar directorio: " . $e->getMessage());
    $error_db = "Error al conectar con la base de datos.";
}
?>

<div class="main-content">
    
    <input type="hidden" id="current_user_role" value="<?= htmlspecialchars($rol_actual) ?>">

    <?php if($error_db): ?>
        <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid #ef4444; color: #ef4444; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
            <?= $error_db ?>
        </div>
    <?php endif; ?>

    <?php if(isset($_SESSION['mensaje_exito'])): ?>
        <div style="background: rgba(34, 197, 94, 0.1); color: #166534; padding: 1rem; border-radius: 8px; margin-bottom: 1rem; border: 1px solid rgba(34, 197, 94, 0.2);">
            <?= $_SESSION['mensaje_exito']; unset($_SESSION['mensaje_exito']); ?>
        </div>
    <?php endif; ?>

    <div class="command-deck-container" style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; align-items: start;">
        
        <?php include 'components/personal/panel_izquierdo.php'; ?>
        <?php include 'components/personal/panel_derecho.php'; ?>

    </div>
</div>

<?php include 'components/personal/modales.php'; ?>

<script src="../public/js/personal.js?v=<?php echo time(); ?>"></script>

<script>
    function switchTab(tipo) {
        const secEmpleado = document.getElementById('seccion_empleado');
        const secContratista = document.getElementById('seccion_contratista');
        const secUsuario = document.getElementById('seccion_usuario');
        const hiddenTipo = document.getElementById('tipo_alta');
        const btnSubmit = document.getElementById('btn_submit');

        hiddenTipo.value = tipo;
        
        if (btnSubmit) {
            btnSubmit.style.display = 'inline-flex';
        }

        document.getElementById('first_name').required = false;
        document.getElementById('paternal_last_name').required = false;
        document.getElementById('c_first_name').required = false;
        document.getElementById('c_paternal_last_name').required = false;
        document.getElementById('company_name').required = false;
        document.getElementById('username').required = false;
        document.getElementById('password').required = false;

        if (tipo === 'EMPLEADO') {
            secEmpleado.style.display = 'block';
            secContratista.style.display = 'none';
            secUsuario.style.display = 'none';

            if(document.getElementById('accion_form').value === 'NUEVO') {
                btnSubmit.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg> Registrar Empleado`;
            }
            btnSubmit.style.backgroundColor = 'var(--color-prosime-blue)';
            
            document.getElementById('first_name').required = true;
            document.getElementById('paternal_last_name').required = true;

        } else if (tipo === 'CONTRATISTA') {
            secEmpleado.style.display = 'none';
            secContratista.style.display = 'block';
            secUsuario.style.display = 'none';

            if(document.getElementById('accion_form').value === 'NUEVO') {
                btnSubmit.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/></svg> Registrar Contratista`;
            }
            btnSubmit.style.backgroundColor = '#ea580c';
            
            document.getElementById('c_first_name').required = true;
            document.getElementById('c_paternal_last_name').required = true;
            document.getElementById('company_name').required = true;

        } else if (tipo === 'USUARIO') {
            secEmpleado.style.display = 'none';
            secContratista.style.display = 'none';
            secUsuario.style.display = 'block';

            if(document.getElementById('accion_form').value === 'NUEVO') {
                btnSubmit.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg> Crear Usuario de Sistema`;
            }
            btnSubmit.style.backgroundColor = 'var(--color-success)';

            document.getElementById('username').required = true;
            if(document.getElementById('accion_form').value === 'NUEVO') {
                document.getElementById('password').required = true;
            }
        }
    }

    function switchDirectory(tipo) {
        document.getElementById('vista_dir_emp').style.display = (tipo === 'EMP') ? 'block' : 'none';
        document.getElementById('vista_dir_con').style.display = (tipo === 'CON') ? 'block' : 'none';
        document.getElementById('vista_dir_usu').style.display = (tipo === 'USU') ? 'block' : 'none';
        filtrarDirectorioLocal();
    }

    function filtrarDirectorioLocal() {
        const inputBusqueda = document.getElementById('buscadorDirectorio').value.toLowerCase();
        const mostrarInactivos = document.getElementById('chk_inactivos').checked;
        const tablas = ['vista_dir_emp', 'vista_dir_con', 'vista_dir_usu'];
        
        tablas.forEach(tablaId => {
            const filas = document.querySelectorAll(`#${tablaId} .fila-directorio`);
            filas.forEach(fila => {
                const status = fila.getAttribute('data-status');
                const textosBuscables = fila.querySelectorAll('.searchable-text');
                let textoFila = '';
                textosBuscables.forEach(t => textoFila += t.textContent.toLowerCase() + ' ');

                const coincideBusqueda = textoFila.includes(inputBusqueda);
                const debeMostrarPorStatus = mostrarInactivos || status === 'ACTIVO';

                if (coincideBusqueda && debeMostrarPorStatus) {
                    fila.style.display = ''; 
                } else {
                    fila.style.display = 'none'; 
                }
            });
        });
    }

    document.addEventListener('DOMContentLoaded', filtrarDirectorioLocal);
</script>

<?php include_once '../includes/footer.php'; ?>