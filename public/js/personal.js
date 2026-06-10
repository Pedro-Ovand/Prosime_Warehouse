// ==========================================================================
// LÓGICA DE INTERFAZ: GESTIÓN DE PERSONAL Y SEGURIDAD RBAC
// ==========================================================================

document.addEventListener('DOMContentLoaded', function() {
    filtrarDirectorio(); // Oculta inactivos por defecto al cargar
});

// --- SEGURIDAD FRONTEND (MODAL) ---
function verificarPermisosAdmin() {
    const roleInput = document.getElementById('current_user_role');
    const rolActual = roleInput ? roleInput.value.trim().toUpperCase() : 'ALMACENISTA';
    
    console.log("Rol detectado por JS:", rolActual);

    if (rolActual !== 'ADMIN') {
        const modal = document.getElementById('modal_acceso_denegado');
        if (modal) {
            modal.style.display = 'flex';
        } else {
            alert('Para poder acceder a este apartado, necesitas ser Administrador');
        }
        return false;
    }
    return true;
}

// Función para cerrar el modal al hacer clic en "Entendido"
function cerrarModalAcceso() {
    document.getElementById('modal_acceso_denegado').style.display = 'none';
}

// --- CONTROL DE PESTAÑAS (FORMULARIO) ---
function switchTab(tipo) {
    // BLOQUEO DE SEGURIDAD
    if (tipo === 'USUARIO' && !verificarPermisosAdmin()) return;

    if(document.getElementById('accion_form').value === 'EDITAR') {
        cancelarEdicion();
    }
    
    document.getElementById('tipo_alta').value = tipo;
    const isEmp = (tipo === 'EMPLEADO');
    
    document.getElementById('tab_empleado').classList.toggle('active', isEmp);
    document.getElementById('tab_usuario').classList.toggle('active', !isEmp);
    
    document.getElementById('seccion_empleado').style.display = isEmp ? 'block' : 'none';
    document.getElementById('seccion_usuario').style.display = isEmp ? 'none' : 'block';
    
    const btnSubmit = document.getElementById('btn_submit');
    btnSubmit.textContent = isEmp ? 'Registrar Empleado' : 'Crear Usuario de Sistema';
    btnSubmit.style.backgroundColor = isEmp ? 'var(--prosime-blue)' : '#10b981';
    btnSubmit.style.borderColor = isEmp ? 'var(--prosime-blue)' : '#10b981';
    
    // --- MANEJO DE CAMPOS OBLIGATORIOS (REQUIRED) ---
    const isNuevo = document.getElementById('accion_form').value === 'NUEVO';
    
    document.getElementById('first_name').required = isEmp;
    document.getElementById('paternal_last_name').required = isEmp;
    document.getElementById('maternal_last_name').required = isEmp;
    
    document.getElementById('username').required = !isEmp;
    // La contraseña SOLO es obligatoria si estamos creando un NUEVO usuario.
    document.getElementById('password').required = (!isEmp && isNuevo); 
}

// --- CONTROL DE PESTAÑAS (DIRECTORIO) ---
function switchDirectory(tipo) {
    // BLOQUEO DE SEGURIDAD
    if (tipo === 'USU' && !verificarPermisosAdmin()) return;

    const isEmp = (tipo === 'EMP');
    document.getElementById('tab_dir_emp').classList.toggle('active', isEmp);
    document.getElementById('tab_dir_usu').classList.toggle('active', !isEmp);
    document.getElementById('vista_dir_emp').style.display = isEmp ? 'block' : 'none';
    document.getElementById('vista_dir_usu').style.display = isEmp ? 'none' : 'block';
    filtrarDirectorio();
}

// --- MOTOR DE BÚSQUEDA Y FILTRO DE INACTIVOS ---
function filtrarDirectorio() {
    const buscador = document.getElementById('buscadorDirectorio');
    if (!buscador) return; // Previene errores si el DOM no ha cargado
    
    const query = buscador.value.toLowerCase().trim();
    const chkInactivos = document.getElementById('chk_inactivos');
    const mostrarInactivos = chkInactivos ? chkInactivos.checked : false;
    const vistaActiva = document.getElementById('tab_dir_emp').classList.contains('active') ? 'vista_dir_emp' : 'vista_dir_usu';
    
    const filas = document.querySelectorAll(`#${vistaActiva} .fila-directorio`);
    
    filas.forEach(fila => {
        const contenido = fila.textContent.toLowerCase();
        const status = fila.getAttribute('data-status');
        
        const pasaTexto = contenido.includes(query);
        const pasaStatus = (status === 'ACTIVO') || (status === 'INACTIVO' && mostrarInactivos);

        fila.style.display = (pasaTexto && pasaStatus) ? '' : 'none';
    });
}

// --- CONTROLADORES DE EDICIÓN ---
function prepararEdicionEmpleado(id, nombre, paterno, materno, puesto, status) {
    switchTab('EMPLEADO');
    document.getElementById('accion_form').value = 'EDITAR';
    document.getElementById('registro_id').value = id;
    
    document.getElementById('first_name').value = nombre;
    document.getElementById('paternal_last_name').value = paterno;
    document.getElementById('maternal_last_name').value = materno;
    document.getElementById('position').value = puesto;
    document.getElementById('status_emp').value = status;
    
    const titulo = document.getElementById('titulo_form_empleado');
    titulo.textContent = '✏️ Editando: ' + nombre;
    titulo.style.color = '#d97706'; 
    
    const btnSubmit = document.getElementById('btn_submit');
    btnSubmit.textContent = 'Actualizar Empleado';
    btnSubmit.style.backgroundColor = '#d97706';
    btnSubmit.style.borderColor = '#d97706';
    
    document.querySelectorAll('.div_estatus').forEach(el => el.style.display = 'block');
    document.querySelectorAll('.btn_cancelar_edicion').forEach(el => el.style.display = 'block');
    
    document.getElementById('formPersonal').action = '../actions/personal/procesar_edicion.php';
    document.getElementById('formPersonal').scrollIntoView({ behavior: 'smooth' });
}

function prepararEdicionUsuario(id, username, role, status) {
    if (!verificarPermisosAdmin()) return; // Doble validación

    switchTab('USUARIO');
    document.getElementById('accion_form').value = 'EDITAR';
    document.getElementById('registro_id').value = id;
    
    document.getElementById('username').value = username;
    document.getElementById('password').required = false; 
    document.getElementById('lbl_password').textContent = 'Nueva Contraseña (Opcional):';
    document.getElementById('role').value = role;
    document.getElementById('status_usu').value = status;
    
    const titulo = document.getElementById('titulo_form_usuario');
    titulo.textContent = '✏️ Editando: @' + username;
    titulo.style.color = '#d97706'; 
    
    const btnSubmit = document.getElementById('btn_submit');
    btnSubmit.textContent = 'Actualizar Usuario';
    btnSubmit.style.backgroundColor = '#d97706';
    btnSubmit.style.borderColor = '#d97706';
    
    document.querySelectorAll('.div_estatus').forEach(el => el.style.display = 'block');
    document.querySelectorAll('.btn_cancelar_edicion').forEach(el => el.style.display = 'block');
    
    document.getElementById('formPersonal').action = '../actions/personal/procesar_edicion.php';
    document.getElementById('formPersonal').scrollIntoView({ behavior: 'smooth' });
}

function cancelarEdicion() {
    document.getElementById('accion_form').value = 'NUEVO';
    document.getElementById('registro_id').value = '';
    
    const form = document.getElementById('formPersonal');
    form.reset();
    form.action = '../actions/personal/procesar_alta.php';
    
    const titEmp = document.getElementById('titulo_form_empleado');
    titEmp.textContent = 'Datos del Trabajador';
    titEmp.style.color = 'var(--prosime-blue)';
    
    const titUsu = document.getElementById('titulo_form_usuario');
    titUsu.textContent = 'Credenciales de Acceso';
    titUsu.style.color = '#10b981';
    
    document.getElementById('lbl_password').textContent = 'Contraseña Temporal:';
    
    const isEmp = document.getElementById('tipo_alta').value === 'EMPLEADO';
    const btnSubmit = document.getElementById('btn_submit');
    btnSubmit.textContent = isEmp ? 'Registrar Empleado' : 'Crear Usuario de Sistema';
    btnSubmit.style.backgroundColor = isEmp ? 'var(--prosime-blue)' : '#10b981';
    btnSubmit.style.borderColor = isEmp ? 'var(--prosime-blue)' : '#10b981';
    
    // Al cancelar la edición, restauramos la obligatoriedad de la contraseña para un usuario nuevo
    document.getElementById('password').required = !isEmp;
    
    document.querySelectorAll('.div_estatus').forEach(el => el.style.display = 'none');
    document.querySelectorAll('.btn_cancelar_edicion').forEach(el => el.style.display = 'none');
}