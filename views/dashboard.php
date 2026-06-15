<?php 
// ==========================================================================
// 1. LÓGICA DE BACKEND (Consultas a la Base de Datos Corregidas)
// ==========================================================================
require_once '../includes/header.php';
require_once '../config/database.php';

// Inicializamos en 0 por seguridad
$herramientasRetenidas = 0;
$alertasVencimiento = 0;
$stockCritico = 0;
$movimientosHoy = 0;
$reabastecimiento = [];
$feedLogs = [];

try {
    $dbConfig = new Database();
    $conn = $dbConfig->getConnection();

    // 1. Herramientas en Campo (Retenidas) - Usamos fetchColumn para evitar errores si está vacío
    $stmtRetenidas = $conn->query("SELECT COUNT(id) FROM transactions WHERE tool_status = 'RETENIDO'");
    $herramientasRetenidas = $stmtRetenidas->fetchColumn() ?: 0;

    // 2. Alertas de Vencimiento (Retenidas y con fecha de retorno superada)
    $stmtVencidas = $conn->query("SELECT COUNT(id) FROM transactions WHERE tool_status = 'RETENIDO' AND expected_return_date < NOW()");
    $alertasVencimiento = $stmtVencidas->fetchColumn() ?: 0;

    // 3. Stock Crítico
    $stmtCritico = $conn->query("SELECT COUNT(id) FROM items WHERE current_stock <= minimum_stock AND minimum_stock > 0");
    $stockCritico = $stmtCritico->fetchColumn() ?: 0;

    // 4. Movimientos de Hoy
    $stmtHoy = $conn->query("SELECT COUNT(id) FROM transactions WHERE DATE(transaction_date) = CURDATE()");
    $movimientosHoy = $stmtHoy->fetchColumn() ?: 0;

    // Tablero B: Alerta de Reabastecimiento
    $stmtReabastecimiento = $conn->query("SELECT sku, description, current_stock, minimum_stock, location FROM items WHERE current_stock <= minimum_stock LIMIT 4");
    $reabastecimiento = $stmtReabastecimiento->fetchAll(PDO::FETCH_OBJ); // Usamos FETCH_OBJ para que funcione el $item->sku en el HTML

    // Live Execution Feed (Últimos 8 movimientos)
    // Conectamos también la tabla projects para sacar el project_name real
    $queryFeed = "
        SELECT t.transaction_type, t.quantity, t.transaction_date, 
               i.sku, i.description, 
               e.first_name, e.paternal_last_name, 
               p.project_name 
        FROM transactions t
        INNER JOIN items i ON t.item_id = i.id
        LEFT JOIN employees e ON t.employee_id = e.id
        LEFT JOIN projects p ON t.project_id = p.id
        ORDER BY t.transaction_date DESC 
        LIMIT 8
    ";
    $stmtFeed = $conn->query($queryFeed);
    $feedLogs = $stmtFeed->fetchAll(PDO::FETCH_OBJ);

} catch (PDOException $e) {
    error_log("Error en DB: " . $e->getMessage());
    $errorDashboard = "Error conectando a la base de datos.";
}

// Función helper para emular el formato de tiempo
function formatTimeAgo($datetime) {
    if (!$datetime) return 'Desconocido';
    $time = strtotime($datetime);
    $diff = time() - $time;
    if ($diff < 60) return 'Ahora';
    if ($diff < 3600) return 'Hace ' . floor($diff / 60) . ' min';
    if ($diff < 86400) return 'Hace ' . floor($diff / 3600) . ' h';
    return date('d M', $time);
}
?>

<div class="command-deck-container" style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; padding: 1.5rem;">
    
    <div class="left-panel">
        
        <div class="metric-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; margin-bottom: 2rem;">
            <div class="metric-card" style="padding: 1.5rem; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 8px;">
                <span class="metric-label" style="font-size: 0.85rem; color: var(--text-muted); display: block; margin-bottom: 0.5rem; font-weight: 600;">EN CAMPO (RETENIDAS)</span>
                <span class="metric-value text-warning" style="font-size: 2.5rem; font-weight: bold; color: #1e3a8a;"><?= htmlspecialchars($herramientasRetenidas) ?></span>
            </div>
            <div class="metric-card" style="padding: 1.5rem; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 8px;">
                <span class="metric-label" style="font-size: 0.85rem; color: var(--text-muted); display: block; margin-bottom: 0.5rem; font-weight: 600;">ALERTAS DE VENCIMIENTO</span>
                <span class="metric-value <?= $alertasVencimiento > 0 ? 'text-danger' : '' ?>" style="font-size: 2.5rem; font-weight: bold; color: <?= $alertasVencimiento > 0 ? '#dc2626' : '#1e3a8a' ?>;"><?= htmlspecialchars($alertasVencimiento) ?></span>
            </div>
            <div class="metric-card" style="padding: 1.5rem; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 8px;">
                <span class="metric-label" style="font-size: 0.85rem; color: var(--text-muted); display: block; margin-bottom: 0.5rem; font-weight: 600;">STOCK CRÍTICO</span>
                <span class="metric-value <?= $stockCritico > 0 ? 'text-danger' : '' ?>" style="font-size: 2.5rem; font-weight: bold; color: <?= $stockCritico > 0 ? '#dc2626' : '#1e3a8a' ?>;"><?= htmlspecialchars($stockCritico) ?></span>
            </div>
            <div class="metric-card" style="padding: 1.5rem; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 8px;">
                <span class="metric-label" style="font-size: 0.85rem; color: var(--text-muted); display: block; margin-bottom: 0.5rem; font-weight: 600;">MOVIMIENTOS HOY</span>
                <span class="metric-value text-info" style="font-size: 2.5rem; font-weight: bold; color: #1e3a8a;"><?= htmlspecialchars($movimientosHoy) ?></span>
            </div>
        </div>

        <div class="urgency-board mt-4" style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 8px; overflow: hidden;">
            <div class="board-header" style="background: rgba(245, 158, 11, 0.1); padding: 1rem 1.5rem; border-bottom: 1px solid var(--border-color);">
                <h3 style="margin: 0; font-size: 1.1rem; color: #d97706; display: flex; align-items: center; gap: 0.5rem;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/>
                        <path d="M12 9v4"/>
                        <path d="M12 17h.01"/>
                    </svg>
                    Alerta de Reabastecimiento
                </h3>
            </div>
            <table class="modern-table" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="text-align: left; border-bottom: 1px solid var(--border-color);">
                        <th style="padding: 1rem 1.5rem; font-size: 0.85rem;">SKU</th>
                        <th style="padding: 1rem 1.5rem; font-size: 0.85rem;">Descripción</th>
                        <th style="padding: 1rem 1.5rem; font-size: 0.85rem;">Stock Actual</th>
                        <th style="padding: 1rem 1.5rem; font-size: 0.85rem;">Mínimo</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($reabastecimiento)): ?>
                        <tr><td colspan="4" class="text-center text-muted" style="padding: 2rem; text-align: center;">Stock en niveles óptimos.</td></tr>
                    <?php else: foreach($reabastecimiento as $item): ?>
                        <tr style="border-bottom: 1px solid var(--border-color);">
                            <td style="padding: 1rem 1.5rem;"><span class="badge-sku"><?= htmlspecialchars($item->sku) ?></span></td>
                            <td class="font-medium" style="padding: 1rem 1.5rem; font-weight: 500;"><?= htmlspecialchars($item->description) ?></td>
                            <td class="text-danger font-bold" style="padding: 1rem 1.5rem; color: #dc2626; font-weight: bold;"><?= htmlspecialchars($item->current_stock) ?></td>
                            <td class="text-muted" style="padding: 1rem 1.5rem;"><?= htmlspecialchars($item->minimum_stock) ?></td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="right-panel">
        <div class="feed-container" style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 8px; height: 100%;">
            <div class="feed-header" style="padding: 1.5rem; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
                <div class="flex-align-center gap-2" style="display: flex; align-items: center; gap: 0.5rem;">
                    <div class="pulse-dot" style="width: 10px; height: 10px; background: #10b981; border-radius: 50%;"></div>
                    <h2 style="margin: 0; font-size: 1.1rem;">Últimos Movimientos</h2>
                </div>
                <span class="feed-count" style="font-size: 0.85rem; color: var(--text-muted); font-family: monospace;"><?= count($feedLogs) ?> eventos recientes</span>
            </div>
            
            <div class="feed-list" style="padding: 1rem; max-height: 517px; overflow-y: auto; scrollbar-width: none; -ms-overflow-style: none;">
                <?php if(empty($feedLogs)): ?>
                    <div class="p-4 text-muted text-center" style="padding: 2rem; text-align: center;">No hay actividad registrada.</div>
                <?php else: foreach($feedLogs as $log): 
                    
                    // Adaptamos las etiquetas a la nomenclatura real de tu BD
                    $typeClass = 'badge-consumable';
                    $typeLabel = 'MOVIMIENTO';
                    
                    if ($log->transaction_type == 'PRESTAMO_HERRAMIENTA') { 
                        $typeClass = 'badge-loan'; 
                        $typeLabel = 'PRÉSTAMO'; 
                    } elseif ($log->transaction_type == 'DEVOLUCION_HERRAMIENTA') { 
                        $typeClass = 'badge-return'; 
                        $typeLabel = 'DEVOLUCIÓN'; 
                    } elseif ($log->transaction_type == 'ENTRADA_PROVEEDOR') { 
                        $typeClass = 'badge-return'; 
                        $typeLabel = 'ENTRADA'; 
                    } elseif ($log->transaction_type == 'CONSUMO_DIRECTO') { 
                        $typeClass = 'badge-consumable'; 
                        $typeLabel = 'CONSUMO'; 
                    }
                    
                    $userName = $log->first_name ? $log->first_name . ' ' . $log->paternal_last_name : 'Proveedor / Ajuste';
                    $projectName = $log->project_name ?: 'Almacén Central';
                ?>
                    <div class="feed-item" style="display: flex; justify-content: space-between; padding: 1rem 0; border-bottom: 1px solid #f1f5f9;">
                        <div class="feed-content">
                            <div class="feed-tags mb-1" style="margin-bottom: 0.5rem;">
                                <span class="badge-type <?= $typeClass ?>" style="font-size: 0.7rem; padding: 0.2rem 0.5rem; border-radius: 4px;"><?= $typeLabel ?></span>
                                <span class="badge-sku" style="font-size: 0.75rem; background: #f1f5f9; padding: 0.2rem 0.5rem; border-radius: 4px; font-family: monospace;"><?= htmlspecialchars($log->sku) ?></span>
                            </div>
                            <p class="feed-desc" style="margin: 0 0 0.25rem 0; font-weight: 500; font-size: 0.95rem;">
                                <?= htmlspecialchars($log->description) ?>
                                <?php if($log->quantity > 0): ?>
                                    <span class="feed-qty" style="color: var(--prosime-blue); font-weight: bold;">(<?= htmlspecialchars($log->quantity) ?> ud)</span>
                                <?php endif; ?>
                            </p>
                            <p class="feed-meta" style="margin: 0; font-size: 0.8rem; color: var(--text-muted);">
                                <?= htmlspecialchars($projectName) ?> · <?= htmlspecialchars($userName) ?>
                            </p>
                        </div>
                        <div class="feed-time" style="font-size: 0.8rem; color: var(--text-muted); white-space: nowrap;">
                            <?= formatTimeAgo($log->transaction_date) ?>
                        </div>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </div>

</div>

<?php include_once '../includes/footer.php'; ?>