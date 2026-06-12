<?php 
require_once '../includes/header.php'; 
require_once '../config/database.php';

// ==========================================================================
// 1. BACKEND: Cargar Herramientas en Campo (Retenidas)
// ==========================================================================
try {
    $dbConfig = new Database();
    $conn = $dbConfig->getConnection();
    
    // Extraemos solo lo que está prestado actualmente
    // FIX: Cambiamos p.name a p.project_name para respetar tu esquema de base de datos
    $query = "
        SELECT 
            t.id AS transaction_id, 
            t.quantity, 
            t.expected_return_date, 
            t.transaction_date,
            i.id AS item_id, 
            i.sku, 
            i.description,
            e.id AS employee_id, 
            e.first_name, 
            e.paternal_last_name,
            p.project_name
        FROM transactions t
        INNER JOIN items i ON t.item_id = i.id
        INNER JOIN employees e ON t.employee_id = e.id
        LEFT JOIN projects p ON t.project_id = p.id
        WHERE t.tool_status = 'RETENIDO'
        ORDER BY t.expected_return_date ASC
    ";
    
    $stmt = $conn->query($query);
    $pendientes = $stmt->fetchAll(PDO::FETCH_OBJ);
    
} catch (PDOException $e) {
    // Ahora sí sabremos exactamente qué duele si vuelve a fallar
    error_log("Error cargando devoluciones: " . $e->getMessage());
    $pendientes = [];
    $error_db = "Error de BD: " . $e->getMessage();
}

// Función helper para alertas visuales de fecha
function getDateBadge($expected_date) {
    if (!$expected_date) return '<span class="text-muted">Sin fecha</span>';
    
    $expected = new DateTime($expected_date);
    $now = new DateTime();
    $diff = $now->diff($expected);
    
    // Si la fecha ya pasó
    if ($expected < $now) {
        return '<span class="badge-type badge-return" style="background: rgba(239, 68, 68, 0.1); color: #dc2626; border-color: #dc2626;">Vencido</span>';
    }
    
    // Si vence hoy
    if ($diff->days === 0 && $expected->format('Y-m-d') === $now->format('Y-m-d')) {
        return '<span class="badge-type badge-loan">Vence hoy</span>';
    }
    
    // Si vence después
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
            <p class="text-muted" style="margin: 0; font-size: 15px;">Gestión de activos físicos actualmente en campo.</p>
        </div>

    <?php if(isset($error_db)): ?>
        <div style="background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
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
        
        <div style="overflow-x: auto;">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th>Responsable</th>
                        <th>Herramienta</th>
                        <th>Destino</th>
                        <th>Prestado el</th>
                        <th>Entrega esperada el</th>
                        <th>Estatus</th>
                        <th style="text-align: right;">Devolver</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($pendientes)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted" style="padding: 3rem;">
                                🎉 ¡Excelente! No hay herramientas prestadas en este momento.
                            </td>
                        </tr>
                    <?php else: foreach($pendientes as $row): 
                        // Formateo de fechas
                        $fecha_prestamo = date('d M Y, H:i', strtotime($row->transaction_date));
                        $fecha_devolucion = !empty($row->expected_return_date) 
                            ? date('d M Y, H:i', strtotime($row->expected_return_date)) 
                            : '<span class="text-muted" style="font-style: italic;">Sin fecha asignada</span>';
                    ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($row->first_name . ' ' . $row->paternal_last_name) ?></strong>
                            </td>
                            <td>
                                <div class="flex-align-center gap-2">
                                    <span class="badge-sku"><?= htmlspecialchars($row->sku) ?></span>
                                    <span><?= htmlspecialchars($row->description) ?></span>
                                </div>
                            </td>
                            <td class="text-muted font-medium"><?= htmlspecialchars($row->project_name ?: 'N/A') ?></td>
                            <td class="text-muted" style="font-size: 0.85rem;"><?= $fecha_prestamo ?></td>
                            <td class="text-muted" style="font-size: 0.85rem;"><?= $fecha_devolucion ?></td>
                            <td><?= getDateBadge($row->expected_return_date) ?></td>
                            
                            
                            <td style="text-align: right;">
                                <form action="../actions/despachos/procesar_devolucion.php" method="POST" style="display: flex; align-items: center; justify-content: flex-end; gap: 0.5rem;">
                                    
                                    <input type="hidden" name="transaction_id" value="<?= $row->transaction_id ?>">
                                    <input type="hidden" name="item_id" value="<?= $row->item_id ?>">
                                    <input type="hidden" name="employee_id" value="<?= $row->employee_id ?>">
                                    
                                    <input type="number" name="cantidad_devuelta" class="form-control" 
                                    value="" placeholder="0" min="0.01" step="any" max="<?= $row->quantity ?>" 
                                    style="width: 70px; padding: 0.4rem; border: 1px solid var(--border-color); border-radius: 6px; text-align: center;" 
                                    title="Cantidad a devolver" required>
                                    <span class="text-muted" style="font-size: 0.8rem;">/ <?= $row->quantity ?></span>
                                    
                                    <button type="submit" class="badge-type badge-return" style="cursor: pointer; padding: 0.5rem 1rem; margin-left: 0.5rem;">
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

<?php include_once '../includes/footer.php'; ?>