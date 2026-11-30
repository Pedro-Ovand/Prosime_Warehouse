function prepararEdicionContratista(id, firstName, paternal, maternal, companyName, status) {
    switchTab('CONTRATISTA');
    
    document.getElementById('tab_contratista_radio').checked = true;

    document.getElementById('accion_form').value = 'EDITAR';
    document.getElementById('registro_id').value = id;
    document.getElementById('titulo_form_contratista').textContent = "Modificar Contratista Externo";

    document.getElementById('c_first_name').value = firstName;
    document.getElementById('c_paternal_last_name').value = paternal;
    document.getElementById('c_maternal_last_name').value = maternal;
    document.getElementById('company_name').value = companyName;
    document.getElementById('status_con').value = status;

    document.querySelectorAll('#seccion_contratista .div_estatus').forEach(el => el.style.display = 'block');
    document.querySelectorAll('#seccion_contratista .btn_cancelar_edicion').forEach(el => el.style.display = 'inline-block');


    const btnSubmit = document.getElementById('btn_submit');
    btnSubmit.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg> Guardar Cambios`;
}

function cancelarEdicion() {
    document.getElementById('accion_form').value = 'NUEVO';
    document.getElementById('registro_id').value = '';
    
    document.getElementById('titulo_form_empleado').textContent = "Datos del Trabajador";
    document.getElementById('titulo_form_contratista').textContent = "Datos del Personal Externo";
    document.getElementById('titulo_form_usuario').textContent = "Credenciales de Acceso";

    document.getElementById('formPersonal').reset();

    document.querySelectorAll('.div_estatus').forEach(el => el.style.display = 'none');
    document.querySelectorAll('.btn_cancelar_edicion').forEach(el => el.style.display = 'none');

    const tipoActual = document.getElementById('tipo_alta').value;
    switchTab(tipoActual);
}

function prepararEdicionUsuario(id, firstName, paternal, maternal, username, role, status) {
    switchTab('USUARIO');

    document.getElementById('tab_usuario_radio').checked = true;

    document.getElementById('accion_form').value = 'EDITAR';
    document.getElementById('registro_id').value = id;
    document.getElementById('titulo_form_usuario').textContent = "Modificar Usuario de Sistema";

    document.getElementById('u_first_name').value = firstName;
    document.getElementById('u_paternal_last_name').value = paternal;
    document.getElementById('u_maternal_last_name').value = maternal;
    document.getElementById('username').value = username;
    document.getElementById('role').value = role;
    document.getElementById('status_usu').value = status;
    
    document.getElementById('password').value = '';
    document.getElementById('password').required = false; 

    document.querySelectorAll('#seccion_usuario .div_estatus').forEach(el => el.style.display = 'block');
    document.querySelectorAll('#seccion_usuario .btn_cancelar_edicion').forEach(el => el.style.display = 'inline-block');

    const btnSubmit = document.getElementById('btn_submit');
    btnSubmit.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg> Guardar Cambios`;
}

function prepararEdicionEmpleado(id, firstName, paternal, maternal, position, status) {
    switchTab('EMPLEADO');
    
    document.getElementById('tab_empleado_radio').checked = true;

    document.getElementById('accion_form').value = 'EDITAR';
    document.getElementById('registro_id').value = id;
    document.getElementById('titulo_form_empleado').textContent = "Modificar Datos del Trabajador";

    document.getElementById('first_name').value = firstName;
    document.getElementById('paternal_last_name').value = paternal;
    document.getElementById('maternal_last_name').value = maternal;
    document.getElementById('position').value = position;
    document.getElementById('status_emp').value = status;

    document.querySelectorAll('#seccion_empleado .div_estatus').forEach(el => el.style.display = 'block');
    document.querySelectorAll('#seccion_empleado .btn_cancelar_edicion').forEach(el => el.style.display = 'inline-block');

    const btnSubmit = document.getElementById('btn_submit');
    btnSubmit.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg> Guardar Cambios`;
}

document.getElementById('formPersonal').addEventListener('submit', function(event) {
    const tipoAlta = document.getElementById('tipo_alta').value;

    if (tipoAlta === 'USUARIO') {
        const inputUsername = document.getElementById('username');
        const usernameValue = inputUsername.value.trim();
        
        const emailRegex = /^[^\s@]+@[^\s@]+\.com$/i;

        if (!emailRegex.test(usernameValue)) {
          
            event.preventDefault();

            const modalEmail = document.getElementById('modal_alerta_email');
            if (modalEmail) {
                modalEmail.style.display = 'flex';
            }
            
            inputUsername.style.borderColor = '#d97706';
            inputUsername.style.boxShadow = '0 0 0 3px rgba(245, 158, 11, 0.15)';
        }
    }
});

function cerrarModalEmail() {
    const modalEmail = document.getElementById('modal_alerta_email');
    if (modalEmail) {
        modalEmail.style.display = 'none';
    }
    
    const inputUsername = document.getElementById('username');
    if (inputUsername) {
        
        inputUsername.style.borderColor = '';
        inputUsername.style.boxShadow = '';
        inputUsername.focus();
    }
}
