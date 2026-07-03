<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Aseguramos que tengamos la conexión y el ID del proyecto disponibles
if (!isset($conn) || !isset($project_id)) {
    return;
}

// Inicialización de acumuladores locales del proyecto
$projRetenidas = 0;
$projVencidas = 0;
$projStockCritico = 0;
$projMovimientosHoy = 0;
$projReabastecimiento = [];
$projFeedLogs = [];

try {
    // 1. Herramientas actualmente retenidas en esta obra específica
    $stmtRet = $conn->prepare("SELECT COUNT(id) FROM transactions WHERE project_id = ? AND tool_status = 'RETENIDO'");
    $stmtRet->execute([$project_id]);
    $projRetenidas = $stmtRet->fetchColumn() ?: 0;

    // 2. Alertas de vencimiento de herramientas asignadas a esta obra
    $stmtVen = $conn->prepare("SELECT COUNT(id) FROM transactions WHERE project_id = ? AND tool_status = 'RETENIDO' AND expected_return_date < NOW()");
    $stmtVen->execute([$project_id]);
    $projVencidas = $stmtVen->fetchColumn() ?: 0;

    // 3. Materiales del contenedor en stock crítico o agotados
    $stmtCri = $conn->prepare("SELECT COUNT(id) FROM project_items WHERE project_id = ? AND current_stock <= minimum_stock AND minimum_stock > 0");
    $stmtCri->execute([$project_id]);
    $projStockCritico = $stmtCri->fetchColumn() ?: 0;

    // 4. Total de transacciones ejecutadas en el contenedor durante el día actual
    $stmtHoyProj = $conn->prepare("SELECT COUNT(id) FROM transactions WHERE project_id = ? AND DATE(transaction_date) = CURDATE()");
    $stmtHoyProj->execute([$project_id]);
    $projMovimientosHoy = $stmtHoyProj->fetchColumn() ?: 0;

    // 5. Lista de materiales que requieren reabastecimiento urgente en la obra
    $stmtReab = $conn->prepare("SELECT sku, description, current_stock, minimum_stock FROM project_items WHERE project_id = ? AND current_stock <= minimum_stock LIMIT 4");
    $stmtReab->execute([$project_id]);
    $projReabastecimiento = $stmtReab->fetchAll(PDO::FETCH_OBJ);

    // 6. Historial de los últimos 8 eventos ocurridos exclusivamente en este proyecto
    $queryProjFeed = "
        SELECT t.transaction_type, t.quantity, t.transaction_date, 
               COALESCE(pi.sku, i.sku) AS sku, 
               COALESCE(pi.description, i.description) AS description, 
               e.first_name, e.paternal_last_name
        FROM transactions t
        LEFT JOIN items i ON t.item_id = i.id
        LEFT JOIN project_items pi ON t.project_item_id = pi.id
        LEFT JOIN employees e ON t.employee_id = e.id
        WHERE t.project_id = ?
        ORDER BY t.transaction_date DESC 
        LIMIT 8
    ";
    $stmtFeedProj = $conn->prepare($queryProjFeed);
    $stmtFeedProj->execute([$project_id]);
    $projFeedLogs = $stmtFeedProj->fetchAll(PDO::FETCH_OBJ);

} catch (PDOException $e) {
    error_log("Error en Panel de Proyecto ID {$project_id}: " . $e->getMessage());
}

if (!function_exists('formatProjTimeAgo')) {
    function formatProjTimeAgo($datetime) {
        if (!$datetime) return 'Desconocido';
        $time = strtotime($datetime);
        $diff = time() - $time;
        if ($diff < 60) return 'Ahora';
        if ($diff < 3600) return 'Hace ' . floor($diff / 60) . ' min';
        if ($diff < 86400) return 'Hace ' . floor($diff / 3600) . ' h';
        return date('d M', $time);
    }
}
?>

<div id="tab_panel" class="tab-content-project">
    <div class="command-deck-container" style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem; padding-top: 0.5rem;">
        
        <div class="left-panel">
            <div class="metric-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; margin-bottom: 1.5rem;">
                <div class="metric-card">
                    <span class="metric-label">En Obra (Retenidas)</span>
                    <span class="metric-value" style="color: #d97706;"><?= htmlspecialchars($projRetenidas) ?></span>
                </div>
                <div class="metric-card">
                    <span class="metric-label">Vencidas / Alertas</span>
                    <span class="metric-value <?= $projVencidas > 0 ? 'text-danger' : '' ?>" style="color: <?= $projVencidas > 0 ? '#ef4444' : 'var(--text-main)' ?>;"><?= htmlspecialchars($projVencidas) ?></span>
                </div>
                <div class="metric-card">
                    <span class="metric-label">Stock Crítico</span>
                    <span class="metric-value <?= $projStockCritico > 0 ? 'text-danger' : '' ?>" style="color: <?= $projStockCritico > 0 ? '#ef4444' : 'var(--text-main)' ?>;"><?= htmlspecialchars($projStockCritico) ?></span>
                </div>
                <div class="metric-card">
                    <span class="metric-label">Movimientos Hoy</span>
                    <span class="metric-value" style="color: #3b82f6;"><?= htmlspecialchars($projMovimientosHoy) ?></span>
                </div>
            </div>

            <div class="urgency-board">
                <div class="board-header" style="background: rgba(245, 158, 11, 0.04); display: flex; align-items: center; gap: 0.5rem;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
                    <h3 style="color: #d97706; font-weight: 600;">Sugerencia de Reabastecimiento de Contenedor</h3>
                </div>
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>SKU</th>
                            <th>DESCRIPCIÓN</th>
                            <th style="text-align: center;">STOCK ACTUAL</th>
                            <th style="text-align: center;">MÍNIMO</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($projReabastecimiento)): ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted" style="padding: 2.5rem; font-style: italic;">
                                    El stock del contenedor se encuentra en niveles óptimos.
                                </td>
                            </tr>
                        <?php else: foreach($projReabastecimiento as $item): ?>
                            <tr>
                                <td><span class="badge-sku"><?= htmlspecialchars($item->sku) ?></span></td>
                                <td class="font-medium"><?= htmlspecialchars($item->description) ?></td>
                                <td style="text-align: center; color: #ef4444; font-weight: bold;"><?= htmlspecialchars($item->current_stock) ?></td>
                                <td style="text-align: center;" class="text-muted"><?= htmlspecialchars($item->minimum_stock) ?></td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="right-panel">
            <div class="feed-container" style="height: auto; max-height: 480px;">
                <div class="feed-header">
                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                        <div class="pulse-dot"></div>
                        <h2 style="font-weight: 600;">Actividad de la Obra</h2>
                    </div>
                    <span class="feed-count"><?= count($projFeedLogs) ?> eventos</span>
                </div>
                
                <div class="feed-list" style="padding: 0 1.25rem 1.25rem 1.25rem;">
                    <?php if(empty($projFeedLogs)): ?>
                        <div class="text-center text-muted" style="padding: 3rem 1rem; font-style: italic; font-size: 0.9rem;">
                            No se registran transacciones recientes en este frente de trabajo.
                        </div>
                    <?php else: foreach($projFeedLogs as $log): 
                        $classBadge = 'badge-consumable';
                        $lblBadge = 'MOVIMIENTO';
                        
                        switch ($log->transaction_type) {
                            case 'PRESTAMO_HERRAMIENTA':
                                $classBadge = 'badge-loan';
                                $lblBadge = 'PRÉSTAMO';
                                break;
                            case 'DEVOLUCION_HERRAMIENTA':
                                $classBadge = 'badge-return';
                                $lblBadge = 'DEVOLUCIÓN';
                                break;
                            case 'ENTRADA_PROYECTO':
                                $classBadge = 'badge-return';
                                $lblBadge = 'SURTIDO';
                                break;
                            case 'AJUSTE_PROYECTO':
                                $classBadge = 'badge-loan';
                                $lblBadge = 'AJUSTE';
                                break;
                            case 'ALTA_PROYECTO':
                                $classBadge = 'badge-consumable';
                                $lblBadge = 'ALTA';
                                break;
                        }
                        
                        $operador = $log->first_name ? htmlspecialchars($log->first_name . ' ' . $log->paternal_last_name) : 'Ajuste de Sistema';
                    ?>
                        <div class="feed-item" style="flex-direction: column; align-items: flex-start; gap: 0.25rem; padding: 0.85rem 0;">
                            <div style="display: flex; justify-content: space-between; width: 100%; align-items: center;">
                                <div class="feed-tags">
                                    <span class="badge-type <?= $classBadge ?>"><?= $lblBadge ?></span>
                                    <span class="badge-sku"><?= htmlspecialchars($log->sku) ?></span>
                                </div>
                                <span class="feed-time"><?= formatProjTimeAgo($log->transaction_date) ?></span>
                            </div>
                            <p class="feed-desc" style="font-size: 0.9rem; margin-top: 0.25rem;">
                                <?= htmlspecialchars($log->description) ?> 
                                <span style="color: var(--color-prosime-blue); font-weight: 700;">(<?= htmlspecialchars($log->quantity) ?>)</span>
                            </p>
                            <p class="feed-meta" style="font-size: 0.75rem;">Resp: <?= $operador ?></p>
                        </div>
                    <?php endforeach; endif; ?>
                </div>
            </div>
        </div>

    </div>
</div>