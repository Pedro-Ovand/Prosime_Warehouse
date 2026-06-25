<div class="text-center" style="margin-bottom: 2rem; padding-bottom: 2rem; border-bottom: 1px solid var(--border-color);">
    <div style="display: inline-flex; align-items: center; justify-content: center; width: 56px; height: 56px; background-color: rgba(46, 49, 146, 0.08); color: var(--prosime-blue); border-radius: 16px; margin-bottom: 1rem;">
        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="m7.5 4.27 9 5.15"/>
            <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/>
            <path d="m3.3 7 8.7 5 8.7-5"/>
            <path d="M12 22V12"/>
        </svg>
    </div>
    
    <h1 class="apple-display-lg" style="margin-bottom: 0.5rem; font-size: 28px;">Entrada de Stock</h1>
    <p class="text-muted" style="margin: 0; font-size: 15px;">Recepción de mercancía de proveedores, alta de nuevos artículos y ajustes de almacén.</p>
</div>

<?php if (isset($_SESSION['mensaje_error'])): ?>
    <div class="auto-dismiss-alert" style="background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid #ef4444; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-weight: 500; display: flex; align-items: center; gap: 0.5rem; transition: opacity 0.5s ease, transform 0.5s ease;">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
        <?= htmlspecialchars($_SESSION['mensaje_error']) ?>
    </div>
    <?php unset($_SESSION['mensaje_error']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['mensaje_exito'])): ?>
    <div class="auto-dismiss-alert" style="background: rgba(16, 185, 129, 0.1); color: #059669; border: 1px solid #10b981; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-weight: 500; display: flex; align-items: center; gap: 0.5rem; transition: opacity 0.5s ease, transform 0.5s ease;">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
        <?= htmlspecialchars($_SESSION['mensaje_exito']) ?>
    </div>
    <?php unset($_SESSION['mensaje_exito']); ?>
<?php endif; ?>

<div style="padding-bottom: 1.5rem; border-bottom: 1px solid var(--border-color); margin-bottom: 1.5rem; display: flex; justify-content: center;">
    <div class="apple-segmented-control" style="width: auto; padding: 4px;">
        <label class="apple-segment-label">
            <input type="radio" name="tipo_entrada" id="op_existente" value="EXISTENTE" checked onchange="toggleEntradaMode()">
            <span class="apple-segment-text">Ingreso de Proveedor</span>
        </label>
        <label class="apple-segment-label">
            <input type="radio" name="tipo_entrada" id="op_ajuste" value="AJUSTE" onchange="toggleEntradaMode()">
            <span class="apple-segment-text">Ajuste / Corrección</span>
        </label>
        <label class="apple-segment-label">
            <input type="radio" name="tipo_entrada" id="op_nuevo" value="NUEVO" onchange="toggleEntradaMode()">
            <span class="apple-segment-text">Crear Nuevo Artículo</span>
        </label>
    </div>
</div>