<?php 
// ==========================================================================
// 1. LÓGICA DE BACKEND (Consultas a la Base de Datos)
// ==========================================================================
require_once '../includes/header.php'; // Aquí ya viene el session_check y el Top Nav
require_once '../config/database.php';

try {
    $dbConfig = new Database();
    $conn = $dbConfig->getConnection();

    // 1. Herramientas en Campo (Retenidas)
    $stmtRetenidas = $conn->query("SELECT COUNT(id) as total FROM transactions WHERE tool_status = 'RETENIDO'");
    $herramientasRetenidas = $stmtRetenidas->fetch()->total ?? 0;

    // 2. Alertas de Vencimiento (Asumimos retenidas por más de 3 días para la v0)
    $stmtVencidas = $conn->query("SELECT COUNT(id) as total FROM transactions WHERE tool_status = 'RETENIDO' AND DATEDIFF(NOW(), transaction_date) > 3");
    $alertasVencimiento = $stmtVencidas->fetch()->total ?? 0;

    // 3. Stock Crítico
    $stmtCritico = $conn->query("SELECT COUNT(id) as total FROM items WHERE current_stock <= minimum_stock");
    $stockCritico = $stmtCritico->fetch()->total ?? 0;

    // 4. Movimientos de Hoy
    $stmtHoy = $conn->query("SELECT COUNT(id) as total FROM transactions WHERE DATE(transaction_date) = CURDATE()");
    $movimientosHoy = $stmtHoy->fetch()->total ?? 0;

    // Tablero B: Alerta de Reabastecimiento
    $stmtReabastecimiento = $conn->query("SELECT sku, description, current_stock, minimum_stock, location FROM items WHERE current_stock <= minimum_stock LIMIT 4");
    $reabastecimiento = $stmtReabastecimiento->fetchAll();

    // Live Execution Feed (Últimos 8 movimientos)
    // Usamos LEFT JOIN por si es un consumible y no tiene empleado asignado
    $queryFeed = "
        SELECT t.transaction_type, t.quantity, i.sku, i.description, 
               e.first_name, e.paternal_last_name, t.project_name, t.transaction_date 
        FROM transactions t
        INNER JOIN items i ON t.item_id = i.id
        LEFT JOIN employees e ON t.employee_id = e.id
        ORDER BY t.transaction_date DESC 
        LIMIT 8
    ";
    $stmtFeed = $conn->query($queryFeed);
    $feedLogs = $stmtFeed->fetchAll();

} catch (PDOException $e) {
    error_log("Error en DB: " . $e->getMessage());
    $errorDashboard = "Error conectando a la base de datos.";
    $herramientasRetenidas = $alertasVencimiento = $stockCritico = $movimientosHoy = 0;
    $reabastecimiento = $feedLogs = [];
}

// Función helper para emular el formato de tiempo de V0 ("Hace 5 min", "Hace 2h")
function formatTimeAgo($datetime) {
    $time = strtotime($datetime);
    $diff = time() - $time;
    if ($diff < 60) return 'Ahora';
    if ($diff < 3600) return 'Hace ' . floor($diff / 60) . ' min';
    if ($diff < 86400) return 'Hace ' . floor($diff / 3600) . ' h';
    return date('d M', $time);
}
?>

<div class="command-deck-container">
    
    <div class="left-panel">
        
        <div class="metric-grid">
            <div class="metric-card">
                <span class="metric-label">En Campo (Retenidas)</span>
                <span class="metric-value text-warning"><?= htmlspecialchars($herramientasRetenidas) ?></span>
            </div>
            <div class="metric-card">
                <span class="metric-label">Alertas de Vencimiento</span>
                <span class="metric-value <?= $alertasVencimiento > 0 ? 'text-danger' : '' ?>"><?= htmlspecialchars($alertasVencimiento) ?></span>
            </div>
            <div class="metric-card">
                <span class="metric-label">Stock Crítico</span>
                <span class="metric-value <?= $stockCritico > 0 ? 'text-danger' : '' ?>"><?= htmlspecialchars($stockCritico) ?></span>
            </div>
            <div class="metric-card">
                <span class="metric-label">Movimientos Hoy</span>
                <span class="metric-value text-info"><?= htmlspecialchars($movimientosHoy) ?></span>
            </div>
        </div>

        <div class="urgency-board mt-4">
            <div class="board-header">
                <h3>⚠️ Alerta de Reabastecimiento</h3>
            </div>
            <table class="modern-table">
                <thead>
                    <tr>
                        <th>SKU</th>
                        <th>Descripción</th>
                        <th>Stock Actual</th>
                        <th>Mínimo</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($reabastecimiento)): ?>
                        <tr><td colspan="4" class="text-center text-muted">Stock en niveles óptimos.</td></tr>
                    <?php else: foreach($reabastecimiento as $item): ?>
                        <tr>
                            <td><span class="badge-sku"><?= htmlspecialchars($item->sku) ?></span></td>
                            <td class="font-medium"><?= htmlspecialchars($item->description) ?></td>
                            <td class="text-danger font-bold"><?= htmlspecialchars($item->current_stock) ?></td>
                            <td class="text-muted"><?= htmlspecialchars($item->minimum_stock) ?></td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="right-panel">
        <div class="feed-container">
            <div class="feed-header">
                <div class="flex-align-center gap-2">
                    <div class="pulse-dot"></div>
                    <h2>Live Execution Feed</h2>
                </div>
                <span class="feed-count"><?= count($feedLogs) ?> eventos recientes</span>
            </div>
            
            <div class="feed-list">
                <?php if(empty($feedLogs)): ?>
                    <div class="p-4 text-muted text-center">No hay actividad registrada.</div>
                <?php else: foreach($feedLogs as $log): 
                    // Lógica para etiquetas visuales
                    $typeClass = 'badge-consumable';
                    $typeLabel = 'CONSUMIBLE';
                    if ($log->transaction_type == 'PRESTAMO') { $typeClass = 'badge-loan'; $typeLabel = 'PRÉSTAMO'; }
                    if ($log->transaction_type == 'DEVOLUCION') { $typeClass = 'badge-return'; $typeLabel = 'DEVOLUCIÓN'; }
                    
                    $userName = $log->first_name ? $log->first_name . ' ' . $log->paternal_last_name : 'N/A';
                    $projectName = $log->project_name ?: 'Almacén Central';
                ?>
                    <div class="feed-item">
                        <div class="feed-content">
                            <div class="feed-tags mb-1">
                                <span class="badge-type <?= $typeClass ?>"><?= $typeLabel ?></span>
                                <span class="badge-sku"><?= htmlspecialchars($log->sku) ?></span>
                            </div>
                            <p class="feed-desc">
                                <?= htmlspecialchars($log->description) ?>
                                <?php if($log->quantity > 1): ?>
                                    <span class="feed-qty">(<?= htmlspecialchars($log->quantity) ?> un)</span>
                                <?php endif; ?>
                            </p>
                            <p class="feed-meta"><?= htmlspecialchars($projectName) ?> · <?= htmlspecialchars($userName) ?></p>
                        </div>
                        <div class="feed-time">
                            🕒 <?= formatTimeAgo($log->transaction_date) ?>
                        </div>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </div>

</div>

<?php include_once '../includes/footer.php'; ?>