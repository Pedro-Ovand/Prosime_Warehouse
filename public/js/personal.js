// Función para jalar los datos del contratista y mandarlos al formulario de edición
function prepararEdicionContratista(id, firstName, paternal, maternal, companyName, status) {
    // 1. Cambiamos de pestaña al formulario de Contratista
    switchTab('CONTRATISTA');
    
    // Marcar el botón de radio visualmente
    document.getElementById('tab_contratista_radio').checked = true;

    // 2. Cambiamos los controles de acción a modo EDICIÓN
    document.getElementById('accion_form').value = 'EDITAR';
    document.getElementById('registro_id').value = id;
    document.getElementById('titulo_form_contratista').textContent = "Modificar Contratista Externo";

    // 3. Inyectamos los datos en las cajas de texto
    document.getElementById('c_first_name').value = firstName;
    document.getElementById('c_paternal_last_name').value = paternal;
    document.getElementById('c_maternal_last_name').value = maternal;
    document.getElementById('company_name').value = companyName;
    document.getElementById('status_con').value = status;

    // 4. Mostramos el botón de estatus (Activo/Inactivo) y el de Cancelar Edición
    document.querySelectorAll('#seccion_contratista .div_estatus').forEach(el => el.style.display = 'block');
    document.querySelectorAll('#seccion_contratista .btn_cancelar_edicion').forEach(el => el.style.display = 'inline-block');

    // Cambiar texto del botón principal
    const btnSubmit = document.getElementById('btn_submit');
    btnSubmit.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg> Guardar Cambios`;
}

// Modificar o expander tu función cancelarEdicion() existente para limpiar contratistas
function cancelarEdicion() {
    document.getElementById('accion_form').value = 'NUEVO';
    document.getElementById('registro_id').value = '';
    
    // Resetear textos de títulos
    document.getElementById('titulo_form_empleado').textContent = "Datos del Trabajador";
    document.getElementById('titulo_form_contratista').textContent = "Datos del Personal Externo";
    document.getElementById('titulo_form_usuario').textContent = "Credenciales de Acceso";

    // Limpiar cajas de texto
    document.getElementById('formPersonal').reset();

    // Esconder selectores de estatus y botones de cancelar
    document.querySelectorAll('.div_estatus').forEach(el => el.style.display = 'none');
    document.querySelectorAll('.btn_cancelar_edicion').forEach(el => el.style.display = 'none');

    // Restaurar pestaña según lo que esté activo
    const tipoActual = document.getElementById('tipo_alta').value;
    switchTab(tipoActual);
}

// Función para jalar los datos del USUARIO al formulario de edición
function prepararEdicionUsuario(id, firstName, paternal, maternal, username, role, status) {
    // 1. Cambiamos de pestaña al formulario de Usuario
    switchTab('USUARIO');

    
    // Marcar el botón de radio visualmente
    document.getElementById('tab_usuario_radio').checked = true;

    // 2. Cambiamos los controles de acción a modo EDICIÓN
    document.getElementById('accion_form').value = 'EDITAR';
    document.getElementById('registro_id').value = id;
    document.getElementById('titulo_form_usuario').textContent = "Modificar Usuario de Sistema";

    // 3. Inyectamos los datos en las cajas de texto
    document.getElementById('u_first_name').value = firstName;
    document.getElementById('u_paternal_last_name').value = paternal;
    document.getElementById('u_maternal_last_name').value = maternal;
    document.getElementById('username').value = username;
    document.getElementById('role').value = role;
    document.getElementById('status_usu').value = status;
    
    // La contraseña la dejamos en blanco por seguridad. 
    // Solo si el administrador escribe algo nuevo aquí, se cambiará.
    document.getElementById('password').value = '';
    document.getElementById('password').required = false; 

    // 4. Mostramos el botón de estatus (Con Acceso / Bloqueado) y el de Cancelar Edición
    document.querySelectorAll('#seccion_usuario .div_estatus').forEach(el => el.style.display = 'block');
    document.querySelectorAll('#seccion_usuario .btn_cancelar_edicion').forEach(el => el.style.display = 'inline-block');

    // Cambiar texto del botón principal
    const btnSubmit = document.getElementById('btn_submit');
    btnSubmit.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg> Guardar Cambios`;
}

// Función para jalar los datos del EMPLEADO al formulario de edición
function prepararEdicionEmpleado(id, firstName, paternal, maternal, position, status) {
    // 1. Cambiamos de pestaña al formulario de Empleado
    switchTab('EMPLEADO');
    
    // Marcar el botón de radio visualmente
    document.getElementById('tab_empleado_radio').checked = true;

    // 2. Cambiamos los controles de acción a modo EDICIÓN
    document.getElementById('accion_form').value = 'EDITAR';
    document.getElementById('registro_id').value = id;
    document.getElementById('titulo_form_empleado').textContent = "Modificar Datos del Trabajador";

    // 3. Inyectamos los datos en las cajas de texto
    document.getElementById('first_name').value = firstName;
    document.getElementById('paternal_last_name').value = paternal;
    document.getElementById('maternal_last_name').value = maternal;
    document.getElementById('position').value = position;
    document.getElementById('status_emp').value = status;

    // 4. Mostramos el botón de estatus (Activo/Inactivo) y el de Cancelar Edición
    document.querySelectorAll('#seccion_empleado .div_estatus').forEach(el => el.style.display = 'block');
    document.querySelectorAll('#seccion_empleado .btn_cancelar_edicion').forEach(el => el.style.display = 'inline-block');

    // Cambiar texto del botón principal
    const btnSubmit = document.getElementById('btn_submit');
    btnSubmit.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg> Guardar Cambios`;
}



document.getElementById('formPersonal').addEventListener('submit', function(event) {
    const tipoAlta = document.getElementById('tipo_alta').value;

    // Solo si estamos en la pestaña de crear/editar un USUARIO de sistema
    if (tipoAlta === 'USUARIO') {
        const inputUsername = document.getElementById('username');
        const usernameValue = inputUsername.value.trim();
        
        // Expresión regular: requiere texto + @ + texto + .com obligatoriamente
        const emailRegex = /^[^\s@]+@[^\s@]+\.com$/i;

        if (!emailRegex.test(usernameValue)) {
            // 1. DETENEMOS EL ENVÍO DEL FORMULARIO
            event.preventDefault();

            // 2. Abrimos el modal de advertencia visual elegante
            const modalEmail = document.getElementById('modal_alerta_email');
            if (modalEmail) {
                modalEmail.style.display = 'flex';
            }
            
            // 3. Resaltamos la caja de texto en rojo para guiar la vista del almacenista
            inputUsername.style.borderColor = '#d97706';
            inputUsername.style.boxShadow = '0 0 0 3px rgba(245, 158, 11, 0.15)';
        }
    }
});

// Función para cerrar el modal de correo y enfocar el campo automáticamente
function cerrarModalEmail() {
    const modalEmail = document.getElementById('modal_alerta_email');
    if (modalEmail) {
        modalEmail.style.display = 'none';
    }
    
    const inputUsername = document.getElementById('username');
    if (inputUsername) {
        // Devolvemos sus estilos originales de Prosime
        inputUsername.style.borderColor = '';
        inputUsername.style.boxShadow = '';
        // Mandamos el cursor directo a la caja para que el usuario escriba el .com rápido
        inputUsername.focus();
    }
}
