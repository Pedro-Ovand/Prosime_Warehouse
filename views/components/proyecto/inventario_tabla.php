<div id="tab_inventario" class="tab-content-project" style="display: none;">
    <div class="metric-card">
        <div style="overflow-x: auto;">
            <table class="modern-table" id="tablaItemsProyecto">
                <thead>
                    <tr>
                        <th style="width: 130px;">CATEGORÍA</th>
                        <th>SKU</th>
                        <th>DESCRIPCIÓN</th>
                        <th>UBICACIÓN</th>
                        <th style="text-align: center;">MÍNIMO</th>
                        <th style="text-align: center;">STOCK</th>
                        <th style="text-align: right;">PRECIO UNIT.</th>
                        <?php if($puede_editar): ?>
                            <th style="text-align: center; width: 100px;">ACCIONES</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($items_proyecto)): ?>
                        <tr>
                            <td colspan="<?= $puede_editar ? '8' : '7' ?>" class="text-center text-muted" style="padding: 3rem; font-style: italic;">
                                Este contenedor de proyecto no tiene materiales registrados todavía.
                            </td>
                        </tr>
                    <?php else: foreach ($items_proyecto as $item): ?>
                        <tr class="item-row-project">
                            <td><span class="v0-badge-category"><?= htmlspecialchars($item->type) ?></span></td>
                            <td><span class="badge-sku"><?= htmlspecialchars($item->sku) ?></span></td>
                            <td class="font-medium"><?= htmlspecialchars($item->description) ?></td>
                            <td class="text-muted" style="font-size: 0.85rem;"><?= htmlspecialchars($item->location ?: 'Sin asignar') ?></td>
                            <td style="text-align: center; color: var(--text-muted);"><?= (int)$item->minimum_stock ?></td>
                            <td style="text-align: center; font-weight: bold;"><?= htmlspecialchars($item->current_stock) ?> <span style="font-size:0.75rem; font-weight:normal; color:var(--text-muted);"><?= htmlspecialchars($item->unit_of_measure) ?></span></td>
                            <td style="text-align: right; font-weight: 500; color: #059669;">$<?= number_format($item->unit_price, 2) ?></td>
                            
                            <?php if($puede_editar): ?>
                                <td style="text-align: center;">
                                    <div class="action-btns" style="justify-content: center;">
                                        <!-- 🌟 Pasamos TODO el objeto PHP codificado como un String JSON seguro a la función JavaScript -->
                                        <button type="button" class="btn-icon btn-edit" title="Ver / Editar Material" 
                                                onclick='abrirModalEditarProjItem(`<?= htmlspecialchars(json_encode($item), ENT_QUOTES, 'UTF-8') ?>`)'>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                                        </button>
                                    </div>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>