<?php if($puede_editar): ?>

    <?php if($rol_actual === 'ADMIN' || $rol_actual === 'SUPER_ADMIN'): ?>
    <div id="modal_confirmar_eliminar" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); z-index: 9999; align-items: center; justify-content: center; backdrop-filter: blur(4px);">
        <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 14px; padding: 2rem; max-width: 440px; width: 90%; text-align: center; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2); animation: modalFadeIn 0.25s cubic-bezier(0.16, 1, 0.3, 1) forwards;">
            
            <div style="width: 56px; height: 56px; background: rgba(239, 68, 68, 0.08); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.25rem; color: #ef4444;">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
                </svg>
            </div>
            
            <h3 style="color: var(--text-main); margin-bottom: 0.5rem; font-size: 1.3rem; font-weight: 700;">¿Eliminar este artículo?</h3>
            
            <p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 1.75rem; line-height: 1.5;">
                Estás a punto de borrar el material <strong id="sku_target_modal" style="color: var(--text-main); background: rgba(0,0,0,0.04); padding: 0.1rem 0.4rem; border-radius: 4px; font-family: monospace;">---</strong> del inventario. Esta acción es definitiva y no se puede deshacer.
            </p>
            
            <div style="display: flex; gap: 0.75rem; justify-content: flex-end;">
                <button onclick="cerrarModalEliminar()" class="btn-apple-secondary" style="padding: 0.65rem 1.25rem; font-size: 0.9rem;">
                    Cancelar
                </button>
                <button onclick="ejecutarEliminacionBackend()" class="btn-apple-pill" style="background-color: #ef4444; padding: 0.65rem 1.25rem; font-size: 0.9rem;">
                    Eliminar Permanentemente
                </button>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- 🌟 MODAL DE EDICIÓN ACTUALIZADO (Sin foto, centrado y limpio) -->
    <div id="modal_editar_material" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); z-index: 9999; align-items: center; justify-content: center; backdrop-filter: blur(4px);">
        <!-- Cambié el max-width de 850 a 750px para que el formulario no quede tan estirado al quitar la foto -->
        <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 16px; width: 90%; max-width: 750px; max-height: 90vh; overflow: hidden; display: flex; flex-direction: column; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); animation: modalFadeIn 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards;">
            
            <div style="padding: 1.5rem 2rem; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center; background: rgba(0,0,0,0.01);">
                <div style="display: flex; align-items: center; gap: 0.75rem;">
                    <div style="width: 40px; height: 40px; background: rgba(46, 49, 146, 0.1); color: var(--prosime-blue); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                    </div>
                    <div>
                        <h3 style="margin: 0; font-size: 1.2rem; color: var(--text-main);">Editar Material</h3>
                        <p style="margin: 0; font-size: 0.85rem; color: var(--text-muted); font-family: monospace;" id="edit_modal_sku_subtitle">---</p>
                    </div>
                </div>
                <button type="button" onclick="cerrarModalEditar()" style="background: none; border: none; color: var(--text-muted); cursor: pointer; padding: 0.5rem; border-radius: 50%; transition: background 0.2s;" onmouseover="this.style.background='rgba(0,0,0,0.05)'" onmouseout="this.style.background='none'">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>

            <div style="display: flex; flex: 1; overflow-y: auto;">
                <div style="flex: 1; padding: 2rem;">
                    <form id="form_editar_material" action="../actions/inventario/editar_material.php" method="POST">
                        <input type="hidden" name="edit_item_id" id="edit_item_id">
                        
                        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                            <div>
                                <label for="edit_sku" class="font-medium" style="display: block; margin-bottom: 0.5rem; font-size: 0.9rem;">Código SKU</label>
                                <input type="text" name="edit_sku" id="edit_sku" class="modern-input" required style="font-family: monospace; background: rgba(0,0,0,0.02); cursor: not-allowed;" readonly title="El SKU no se puede modificar por seguridad.">
                            </div>
                            <div>
                                <label for="edit_description" class="font-medium" style="display: block; margin-bottom: 0.5rem; font-size: 0.9rem;">Descripción Completa</label>
                                <input type="text" name="edit_description" id="edit_description" class="modern-input" required>
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                            <div>
                                <label for="edit_type" class="font-medium" style="display: block; margin-bottom: 0.5rem; font-size: 0.9rem;">Clasificación</label>
                                <select name="edit_type" id="edit_type" class="modern-input" required>
                                    <option value="INVENTARIO GENERAL">INVENTARIO GENERAL</option>
                                    <option value="CONSUMIBLE GENERAL">CONSUMIBLE GENERAL</option>
                                    <option value="EQUIPO">EQUIPO</option>
                                    <option value="HERRAMIENTA">HERRAMIENTA</option>
                                    <option value="MAQUINA">MAQUINA</option>
                                </select>
                            </div>
                            <div>
                                <label for="edit_location" class="font-medium" style="display: block; margin-bottom: 0.5rem; font-size: 0.9rem;">Ubicación Física</label>
                                <input type="text" name="edit_location" id="edit_location" class="modern-input" placeholder="Ej. Estante A-3">
                            </div>
                        </div>

                        <!-- 🌟 SECCIÓN: Ficha Técnica (Maquinaria/Equipo) -->
                        <div style="background: rgba(46, 49, 146, 0.03); border: 1px dashed rgba(46, 49, 146, 0.2); padding: 1.5rem; border-radius: 8px; margin-bottom: 1.5rem;">
                            <h4 style="margin-top: 0; margin-bottom: 1rem; font-size: 0.9rem; color: var(--prosime-blue);">Ficha Técnica (Maquinaria/Equipo)</h4>
                            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                                <div>
                                    <label class="font-medium" style="display: block; margin-bottom: 0.5rem; font-size: 0.85rem;">Marca:</label>
                                    <input type="text" name="edit_brand" id="edit_brand" class="modern-input">
                                </div>
                                <div>
                                    <label class="font-medium" style="display: block; margin-bottom: 0.5rem; font-size: 0.85rem;">Modelo:</label>
                                    <input type="text" name="edit_model" id="edit_model" class="modern-input">
                                </div>
                                <div>
                                    <label class="font-medium" style="display: block; margin-bottom: 0.5rem; font-size: 0.85rem;">No. de Serie:</label>
                                    <input type="text" name="edit_serial" id="edit_serial" class="modern-input">
                                </div>
                            </div>
                            <div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 1rem;">
                                <div>
                                    <label class="font-medium" style="display: block; margin-bottom: 0.5rem; font-size: 0.85rem;">Características:</label>
                                    <input type="text" name="edit_specs" id="edit_specs" class="modern-input">
                                </div>
                                <div>
                                    <label class="font-medium" style="display: block; margin-bottom: 0.5rem; font-size: 0.85rem;">O.C.:</label>
                                    <input type="text" name="edit_po" id="edit_po" class="modern-input">
                                </div>
                                <div>
                                    <label class="font-medium" style="display: block; margin-bottom: 0.5rem; font-size: 0.85rem;">Proveedor:</label>
                                    <input type="text" name="edit_supplier" id="edit_supplier" class="modern-input">
                                </div>
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 1rem; margin-bottom: 2rem;">
                            <div>
                                <label for="edit_unit" class="font-medium" style="display: block; margin-bottom: 0.5rem; font-size: 0.9rem;">Unidad (UoM)</label>
                                <select name="edit_unit" id="edit_unit" class="modern-input" required>
                                    <option value="PZA">PZA</option>
                                    <option value="KG">KG</option>
                                    <option value="LTS">LTS</option>
                                    <option value="MTS">MTS</option>
                                    <option value="TRAMO">TRAMO</option>
                                    <option value="CAJA">CAJA</option>
                                    <option value="PAR">PAR</option>
                                    <option value="JGO">JGO</option>
                                </select>
                            </div>
                            
                            <div>
                                <label for="edit_unit_price" class="font-medium" style="display: block; margin-bottom: 0.5rem; font-size: 0.9rem;">Precio Unit. ($)</label>
                                <input type="number" name="edit_unit_price" id="edit_unit_price" class="modern-input" step="0.01" min="0" required style="border-color: rgba(5, 150, 105, 0.3); font-weight: 500;">
                            </div>

                            <div>
                                <label for="edit_current_stock" class="font-medium" style="display: block; margin-bottom: 0.5rem; font-size: 0.9rem; color: var(--prosime-blue);">Stock Actual</label>
                                <input type="number" name="edit_current_stock" id="edit_current_stock" class="modern-input" step="0.01" required style="border-color: rgba(46, 49, 146, 0.3);">
                            </div>
                            <div>
                                <label for="edit_min_stock" class="font-medium" style="display: block; margin-bottom: 0.5rem; font-size: 0.9rem;">Stock Mínimo</label>
                                <input type="number" name="edit_min_stock" id="edit_min_stock" class="modern-input" step="0.01" required>
                            </div>
                        </div>

                        <div style="background: rgba(245, 158, 11, 0.05); border: 1px solid rgba(245, 158, 11, 0.2); padding: 1rem; border-radius: 8px; margin-bottom: 1rem; display: flex; gap: 0.75rem;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0; margin-top: 0.1rem;"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                            <p style="margin: 0; font-size: 0.85rem; color: #b45309; line-height: 1.4;">
                                <strong>Nota de Auditoría:</strong> Modificar el <em>Stock Actual</em> directamente desde esta pantalla es una operación administrativa excepcional. Para ingresos regulares de almacén, utilice la pantalla de "Entrada Stock".
                            </p>
                        </div>

                    </form>
                </div>
            </div>
            
            <div style="padding: 1.25rem 2rem; border-top: 1px solid var(--border-color); display: flex; justify-content: flex-end; gap: 1rem; background: rgba(0,0,0,0.01);">
                <button type="button" onclick="cerrarModalEditar()" class="btn-apple-secondary">
                    Cancelar
                </button>
                <button type="submit" form="form_editar_material" class="btn-apple-pill">
                    Guardar Cambios
                </button>
            </div>

        </div>
    </div>
<?php endif; ?>

<style>
    @keyframes modalFadeIn {
        from { opacity: 0; transform: translateY(15px) scale(0.97); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }
</style>