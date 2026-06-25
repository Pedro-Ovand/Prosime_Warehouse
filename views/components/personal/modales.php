<div id="modal_acceso_denegado" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.75); z-index: 9999; align-items: center; justify-content: center; backdrop-filter: blur(4px);">
    <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 12px; padding: 2rem; max-width: 400px; width: 90%; text-align: center; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2); animation: modalFadeIn 0.3s ease-out forwards;">
        <div style="width: 56px; height: 56px; background: rgba(239, 68, 68, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.25rem;">
            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
        </div>
        <h3 style="color: var(--text-main); margin-bottom: 0.5rem; font-size: 1.25rem;">Acceso Restringido</h3>
        <p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 1.5rem; line-height: 1.5;">
            Para poder acceder a este apartado, necesitas tener privilegios de <strong>Administrador</strong>.
        </p>
        <button onclick="cerrarModalAcceso()" class="btn-apple-pill" style="width: 100%; justify-content: center; padding: 0.75rem;">Entendido</button>
    </div>
</div>

<div id="modal_alerta_email" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); z-index: 9999; align-items: center; justify-content: center; backdrop-filter: blur(4px);">
    <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 16px; padding: 2.5rem; max-width: 420px; width: 90%; text-align: center; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); animation: modalPersonalFade 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards;">
        <div style="width: 64px; height: 64px; background: rgba(245, 158, 11, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/>
                <path d="M12 9v4"/><path d="M12 17h.01"/>
            </svg>
        </div>
        <h3 style="color: var(--text-main); margin-bottom: 0.75rem; font-size: 1.35rem; font-weight: 600;">Formato de Usuario Inválido</h3>
        <p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 2rem; line-height: 1.6;">
            Por la seguridad del sistema, el nombre de usuario debe tener formato de correo electronico y terminar obligatoriamente en <strong style="color: var(--text-main); background: rgba(0,0,0,0.04); padding: 0.2rem 0.4rem; border-radius: 4px;">.com</strong>
            <br><span style="font-size: 0.85rem; display:block; margin-top: 0.5rem; color: var(--prosime-blue);">Ejemplo: nombre@prosime.com</span>
        </p>
        <button type="button" onclick="cerrarModalEmail()" class="btn-apple-pill" style="width: 100%; justify-content: center; padding: 0.8rem; background: #d97706; border-color: #d97706;">
            Corregir Registro
        </button>
    </div>
</div>

<style>
    @keyframes modalPersonalFade {
        from { opacity: 0; transform: translateY(15px) scale(0.97); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }
</style>