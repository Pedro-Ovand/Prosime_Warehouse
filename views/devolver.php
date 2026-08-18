<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once '../includes/header.php'; 
require_once '../config/database.php';

// ==========================================================================
// 1. BACKEND: Cargar Herramientas en Campo (Retenidas) con su Unidad de Medida
// ==========================================================================
try {
    $dbConfig = new Database();
    $conn = $dbConfig->getConnection();
    
    $query = "
        SELECT 
            t.id AS transaction_id, 
            t.quantity, 
            t.expected_return_date, 
            t.transaction_date,
            t.notes,
            i.id AS item_id, 
            i.sku, 
            i.description,
            i.unit_of_measure, -- Traemos la unidad de medida desde el catálogo maestro
            e.id AS employee_id, 
            e.first_name, 
            e.paternal_last_name,
            p.project_name,
            u.first_name AS admin_first,
            u.paternal_last_name AS admin_paternal,
            u.maternal_last_name AS admin_maternal
        FROM transactions t
        INNER JOIN items i ON t.item_id = i.id
        INNER JOIN employees e ON t.employee_id = e.id
        LEFT JOIN projects p ON t.project_id = p.id
        LEFT JOIN users u ON t.user_id = u.id
        WHERE t.tool_status = 'RETENIDO'
        ORDER BY t.transaction_date DESC, t.expected_return_date ASC
    ";
    
    $stmt = $conn->query($query);
    $pendientes = $stmt->fetchAll(PDO::FETCH_OBJ);
    
} catch (PDOException $e) {
    error_log("Error cargando devoluciones: " . $e->getMessage());
    $pendientes = [];
    $error_db = "Error de BD: " . $e->getMessage();
}

function getDateBadge($expected_date) {
    if (!$expected_date) return '<span class="text-muted">Sin fecha</span>';
    
    $expected = new DateTime($expected_date);
    $now = new DateTime();
    $diff = $now->diff($expected);
    
    if ($expected < $now) {
        return '<span class="badge-type badge-return" style="background: rgba(239, 68, 68, 0.1); color: #dc2626; border-color: #dc2626;">Vencido</span>';
    }
    
    if ($diff->days === 0 && $expected->format('Y-m-d') === $now->format('Y-m-d')) {
        return '<span class="badge-type badge-loan" style="background: rgba(245, 158, 11, 0.1); color: #d97706; border-color: #d97706;">Vence hoy</span>';
    }
    
    return '<span class="text-success font-medium">En tiempo</span>';
}
?>

<div class="main-content">
    
    <div class="metric-card" style="margin: 1rem auto;">
        
        <div class="text-center" style="margin-bottom: 2rem; padding-bottom: 2rem; border-bottom: 1px solid var(--border-color);">
            <div style="display: inline-flex; align-items: center; justify-content: center; width: 56px; height: 56px; background-color: rgba(46, 49, 146, 0.08); color: var(--prosime-blue); border-radius: 16px; margin-bottom: 1rem;">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                    <polyline points="7 10 12 15 17 10"/>
                    <line x1="12" x2="12" y1="15" y2="3"/>
                </svg>
            </div>
            <h1 class="apple-display-lg" style="margin-bottom: 0.5rem; font-size: 28px;">Retorno de Herramientas</h1>
            <p class="text-muted" style="margin: 0; font-size: 15px;">Gestión de activos físicos actualmente en frentes de trabajo.</p>
        </div>

    <?php if(isset($error_db)): ?>
        <div style="background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid #ef4444; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
            <?= htmlspecialchars($error_db) ?>
        </div>
    <?php endif; ?>

    <div class="urgency-board">
        <div class="board-header flex-align-center" style="justify-content: space-between;">
            <h3 style="display: flex; align-items: center; gap: 0.5rem; margin: 0; color: var(--text-main);">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect width="8" height="4" x="8" y="2" rx="1" ry="1"/>
                    <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/>
                    <path d="M12 11h4"/>
                    <path d="M12 16h4"/>
                    <path d="M8 11h.01"/>
                    <path d="M8 16h.01"/>
                </svg>
                Herramientas Pendientes de Devolución
            </h3>
            <span class="badge-sku">Total en campo: <?= count($pendientes) ?></span>
        </div>
        
        <div class="table-responsive">
            <table class="modern-table card-table">
                <thead>
                    <tr>
                        <th>Responsable</th>
                        <th>Herramienta</th>
                        <th>Destino</th>
                        <th>Prestado el</th>
                        <th>Entrega esperada el</th>
                        <th>Estatus</th>
                        <th style="text-align: right; width: 280px;">Acción de Retorno</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($pendientes)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted" style="padding: 3rem; font-style: italic;">
                                No hay herramientas prestadas en este momento.
                            </td>
                        </tr>
                    <?php else: foreach($pendientes as $row): 
                        $fecha_prestamo = date('d M Y, H:i', strtotime($row->transaction_date));
                        $fecha_devolucion = !empty($row->expected_return_date) 
                            ? date('d M Y, H:i', strtotime($row->expected_return_date)) 
                            : 'Sin fecha asignada';
                            
                        $notas_seguras = !empty($row->notes) ? $row->notes : 'Ninguna.';
                        $status_badge = getDateBadge($row->expected_return_date);
                        
                        if (!empty($row->admin_first)) {
                            $nombre_completo_admin = trim($row->admin_first . ' ' . $row->admin_paternal . ' ' . $row->admin_maternal);
                        } else {
                            $nombre_completo_admin = 'Usuario Desconocido';
                        }
                    ?>
                        <tr class="fila-prestamo" style="cursor: pointer; transition: background 0.2s;" 
                            onmouseover="this.style.background='rgba(46, 49, 146, 0.02)'" 
                            onmouseout="this.style.background='transparent'"
                            data-sku="<?= htmlspecialchars($row->sku, ENT_QUOTES, 'UTF-8') ?>"
                            data-desc="<?= htmlspecialchars($row->description, ENT_QUOTES, 'UTF-8') ?>"
                            data-emp="<?= htmlspecialchars($row->first_name . ' ' . $row->paternal_last_name, ENT_QUOTES, 'UTF-8') ?>"
                            data-qty="<?= (float)$row->quantity ?>"
                            data-uom="<?= htmlspecialchars($row->unit_of_measure, ENT_QUOTES, 'UTF-8') ?>"
                            data-out="<?= htmlspecialchars($fecha_prestamo, ENT_QUOTES, 'UTF-8') ?>"
                            data-in="<?= htmlspecialchars($fecha_devolucion, ENT_QUOTES, 'UTF-8') ?>"
                            data-proj="<?= htmlspecialchars($row->project_name ?: 'N/A', ENT_QUOTES, 'UTF-8') ?>"
                            data-notes="<?= htmlspecialchars($notas_seguras, ENT_QUOTES, 'UTF-8') ?>"
                            data-badge="<?= htmlspecialchars($status_badge, ENT_QUOTES, 'UTF-8') ?>"
                            data-admin="<?= htmlspecialchars($nombre_completo_admin, ENT_QUOTES, 'UTF-8') ?>">
                            
                            <td data-label="Responsable">
                                <strong><?= htmlspecialchars($row->first_name . ' ' . $row->paternal_last_name) ?></strong>
                            </td>
                            <td data-label="Herramienta">
                                <div class="flex-align-center gap-2">
                                    <span class="badge-sku"><?= htmlspecialchars($row->sku) ?></span>
                                    <span style="max-width: 230px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?= htmlspecialchars($row->description) ?>">
                                        <?= htmlspecialchars($row->description) ?>
                                    </span>
                                </div>
                            </td>
                            <td data-label="Destino" class="text-muted font-medium"><?= htmlspecialchars($row->project_name ?: 'N/A') ?></td>
                            <td data-label="Prestado el" class="text-muted" style="font-size: 0.85rem;"><?= $fecha_prestamo ?></td>
                            <td data-label="Entrega esperada" class="text-muted" style="font-size: 0.85rem; font-style: <?= empty($row->expected_return_date) ? 'italic' : 'normal' ?>;">
                                <?= $fecha_devolucion ?>
                            </td>
                            <td data-label="Estatus"><?= $status_badge ?></td>
                            
                            <!-- DISEÑO AVANZADO DE CELDA DE ACCIÓN -->
                            <td data-label="Acción" style="text-align: right;" class="celda-accion">
                                <form action="../actions/despachos/procesar_devolucion.php" method="POST" style="display: flex; align-items: center; justify-content: flex-end; gap: 0.75rem;" class="no-modal-trigger">
                                    
                                    <input type="hidden" name="transaction_id" value="<?= $row->transaction_id ?>">
                                    <input type="hidden" name="item_id" value="<?= $row->item_id ?>">
                                    <input type="hidden" name="employee_id" value="<?= $row->employee_id ?>">
                                    
                                    <!-- NUEVO DISEÑO MÁS CLARO PARA LA LECTURA DEL TOTAL -->
                                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                                        
                                        <!-- Texto descriptivo más grande y visible -->
                                        <div style="display: flex; flex-direction: column; align-items: flex-end; justify-content: center; margin-right: 0.25rem;">
                                            <span style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; font-weight: 600; letter-spacing: 0.5px;">Prestadas:</span>
                                            <span style="font-size: 0.95rem; font-weight: bold; color: var(--prosime-blue);"><?= (float)$row->quantity ?></span>
                                        </div>
                                        
                                        <!-- Caja de entrada y Unidad de medida -->
                                        <div style="display: flex; align-items: center; gap: 0.4rem; background: rgba(100, 116, 139, 0.05); padding: 0.25rem; border-radius: 8px; border: 1px solid var(--border-color);">
                                            <input type="number" name="cantidad_devuelta" class="modern-input no-modal-trigger" 
                                            value="<?= (float)$row->quantity ?>" placeholder="0" min="0.01" step="any" max="<?= $row->quantity ?>" 
                                            style="width: 75px; padding: 0.4rem; border-radius: 6px; text-align: center; font-weight: bold; color: var(--text-main); height: 34px; border: none; box-shadow: none;" 
                                            title="Cantidad a recibir" required>
                                            
                                            <span style="font-weight: 700; font-size: 0.75rem; color: var(--text-muted); padding: 0.25rem 0.5rem; text-transform: uppercase; min-width: 45px; text-align: center;">
                                                <?= htmlspecialchars($row->unit_of_measure) ?>
                                            </span>
                                        </div>
                                        
                                    </div>
                                    
                                    <button type="submit" class="no-modal-trigger" style="cursor: pointer; padding: 0 1rem; border: none; font-weight: 600; font-size: 0.9rem; background-color: var(--color-success); color: white; border-radius: 8px; height: 42px; transition: filter 0.2s; box-shadow: 0 2px 4px rgba(16, 185, 129, 0.2);" onmouseover="this.style.filter='brightness(1.08)'" onmouseout="this.style.filter='none'">
                                        Recibir
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="modal_info_prestamo" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); z-index: 9999; align-items: center; justify-content: center; backdrop-filter: blur(4px);">
    <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 16px; width: 90%; max-width: 800px; max-height: 90vh; overflow: hidden; display: flex; flex-direction: column; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); animation: modalFadeIn 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards;">
        
        <div style="padding: 1.5rem 2rem; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center; background: rgba(0,0,0,0.01);">
            <div style="display: flex; align-items: center; gap: 0.75rem;">
                <div style="width: 40px; height: 40px; background: rgba(46, 49, 146, 0.1); color: var(--prosime-blue); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" x2="8" y1="13" y2="13"/><line x1="16" x2="8" y1="17" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                </div>
                <div>
                    <h3 style="margin: 0; font-size: 1.2rem; color: var(--text-main);">Detalle de Préstamo</h3>
                    <p style="margin: 0; font-size: 0.85rem; color: var(--text-muted); font-family: monospace;" id="info_modal_sku_subtitle">---</p>
                </div>
            </div>
            <button onclick="cerrarModalInfo()" style="background: none; border: none; color: var(--text-muted); cursor: pointer; padding: 0.5rem; border-radius: 50%; transition: background 0.2s;" onmouseover="this.style.background='rgba(0,0,0,0.05)'" onmouseout="this.style.background='none'">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" x2="6" y1="18" y2="18"/></svg>
            </button>
        </div>

        <div style="display: flex; flex: 1; overflow-y: auto;">
            <div style="width: 35%; background: rgba(0,0,0,0.02); border-right: 1px solid var(--border-color); padding: 2rem; display: flex; flex-direction: column; align-items: center; justify-content: flex-start; gap: 1rem;">
                <div style="width: 100%; aspect-ratio: 1/1; background: var(--bg-body); border: 2px dashed var(--border-color); border-radius: 12px; display: flex; flex-direction: column; align-items: center; justify-content: center; color: var(--text-muted); position: relative; overflow: hidden;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="margin-bottom: 0.5rem; opacity: 0.5;"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
                    <span style="font-size: 0.85rem; text-align: center; padding: 0 1rem;">Fotografía no disponible</span>
                </div>
                
                <div style="width: 100%; background: #ffffff; border: 1px solid var(--border-color); border-radius: 8px; padding: 1rem; text-align: center; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                    <p style="font-size: 0.75rem; color: var(--text-muted); margin: 0 0 0.2rem 0; text-transform: uppercase; font-weight: bold;">Estatus Actual</p>
                    <div id="info_modal_badge_status" style="margin-top: 0.5rem;">---</div>
                </div>
            </div>

            <div style="flex: 1; padding: 2rem;">
                <div style="margin-bottom: 1.5rem;">
                    <label class="font-medium" style="display: block; margin-bottom: 0.2rem; font-size: 0.85rem; color: var(--text-muted);">Descripción Completa</label>
                    <p id="info_modal_description" style="margin: 0; font-size: 1.05rem; font-weight: 500; color: var(--text-main);">---</p>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem; padding-bottom: 1.5rem; border-bottom: 1px solid rgba(0,0,0,0.05);">
                    <div>
                        <label class="font-medium" style="display: block; margin-bottom: 0.2rem; font-size: 0.85rem; color: var(--text-muted);">Se prestó a:</label>
                        <p id="info_modal_employee" style="margin: 0; font-weight: 600; color: var(--prosime-blue);">---</p>
                    </div>
                    <div>
                        <label class="font-medium" style="display: block; margin-bottom: 0.2rem; font-size: 0.85rem; color: var(--text-muted);">Cantidad Prestada</label>
                        <p id="info_modal_quantity" style="margin: 0; font-weight: bold; color: var(--text-main); font-size: 1.25rem; letter-spacing: -0.5px;">---</p>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                    <div>
                        <label class="font-medium" style="display: block; margin-bottom: 0.2rem; font-size: 0.85rem; color: var(--text-muted);">Fecha de Préstamo</label>
                        <p id="info_modal_date_out" style="margin: 0; color: var(--text-main); font-family: monospace;">---</p>
                    </div>
                    <div>
                        <label class="font-medium" style="display: block; margin-bottom: 0.2rem; font-size: 0.85rem; color: var(--text-muted);">Fecha Esperada de Devolución</label>
                        <p id="info_modal_date_in" style="margin: 0; color: var(--text-main); font-family: monospace;">---</p>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                    <div>
                        <label class="font-medium" style="display: block; margin-bottom: 0.2rem; font-size: 0.85rem; color: var(--text-muted);">Proyecto / Destino Físico</label>
                        <p id="info_modal_project" style="margin: 0; color: var(--text-main); background: rgba(0,0,0,0.03); padding: 0.5rem 0.75rem; border-radius: 6px; border: 1px solid rgba(0,0,0,0.05);">---</p>
                    </div>
                    <div>
                        <label class="font-medium" style="display: block; margin-bottom: 0.2rem; font-size: 0.85rem; color: var(--color-success);">Autorizado / Despachado por:</label>
                        <div style="display: flex; align-items: center; gap: 0.5rem; margin-top: 0.2rem;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--color-success)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
                            <p id="info_modal_admin" style="margin: 0; font-weight: 600; color: var(--text-main);">---</p>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="font-medium" style="display: block; margin-bottom: 0.2rem; font-size: 0.85rem; color: var(--text-muted);">Observaciones de Salida</label>
                    <div id="info_modal_notes" style="margin: 0; color: var(--text-main); background: rgba(245, 158, 11, 0.05); padding: 0.75rem; border-radius: 6px; border: 1px dashed rgba(245, 158, 11, 0.3); font-style: italic; min-height: 60px;">---</div>
                </div>
            </div>
        </div>
        
        <div style="padding: 1.25rem 2rem; border-top: 1px solid var(--border-color); display: flex; justify-content: flex-end; background: rgba(0,0,0,0.01);">
            <button type="button" onclick="cerrarModalInfo()" class="btn-apple-secondary">
                Cerrar Ventana
            </button>
        </div>
    </div>
</div>

<style>
    @keyframes modalFadeIn {
        from { opacity: 0; transform: translateY(15px) scale(0.97); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }
</style>

<script src="../public/js/devolver.js?v=<?php echo time(); ?>"></script>
<?php include_once '../includes/footer.php'; ?>