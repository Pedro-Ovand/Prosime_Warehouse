<?php 
require_once '../includes/header.php'; 
require_once '../config/database.php';

// Inicialización segura de variables
$inventario = [];
$error_db = null;

try {
    $dbConfig = new Database();
    $conn = $dbConfig->getConnection();
    
    // Consulta plana y segura, ordenada alfabéticamente
    $query = "SELECT id, sku, description, type, unit_of_measure, current_stock, minimum_stock, location FROM items ORDER BY description ASC";
    $stmt = $conn->query($query);
    $inventario = $stmt->fetchAll(PDO::FETCH_OBJ);
    
} catch (PDOException $e) {
    error_log("Error crítico en consulta de inventario: " . $e->getMessage());
    $error_db = "No se pudo cargar el inventario de forma segura. Reporte este incidente al administrador.";
}

/**
 * Helper seguro para calcular las alertas de stock en base a reglas de negocio
 */
function determinarAlertaStock($current, $min) {
    if ($current <= 0) {
        return '<span class="badge-type badge-return" style="background: rgba(239, 68, 68, 0.1); color: #dc2626; border-color: #dc2626;">Agotado</span>';
    } elseif ($current <= $min) {
        return '<span class="badge-type badge-loan" style="background: rgba(245, 158, 11, 0.1); color: #d97706; border-color: #d97706;">Crítico</span>';
    } else {
        return '<span class="badge-type badge-consumable" style="background: rgba(16, 185, 129, 0.1); color: #059669; border-color: #059669;">Óptimo</span>';
    }
}
?>

<div class="main-content">
    <div class="dashboard-header mb-4">
        <h1>Inventario</h1>
        
    </div>

    <?php if ($error_db): ?>
        <div style="background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 8px; margin-bottom: 1rem; font-weight: 500;">
            ⚠️ <?= htmlspecialchars($error_db, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <div class="v0-controls">
        <div class="v0-tabs">
            <button class="v0-tab active" data-filter="all">Todos</button>
            <button class="v0-tab" data-filter="consumible">Consumibles</button>
            <button class="v0-tab" data-filter="activo">Activos Fijos</button>
        </div>
        
        <div class="v0-search">
            <span class="v0-search-icon" style="display: flex; align-items: center; justify-content: center;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="m21 21-4.3-4.3"/>
                </svg>
            </span>
            <input type="text" id="buscadorInventario" class="v0-search-input" placeholder="Buscar SKU o descripción..." autocomplete="off">
        </div>
    </div>

    <div class="metric-card">
        <div style="overflow-x: auto;">
            <table class="modern-table" id="tablaInventario">
                <thead>
                    <tr>
                        <th style="width: 130px;">CATEGORÍA</th>
                        <th>SKU</th>
                        <th>DESCRIPCIÓN</th>
                        <th>UBICACIÓN</th>
                        <th style="text-align: center;">MÍNIMO</th>
                        <th style="text-align: center;">STOCK</th>
                        <th style="text-align: center;">ESTADO</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($inventario)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted" style="padding: 3rem; font-style: italic;">
                                📦 El catálogo maestro de almacén se encuentra vacío en este momento.
                            </td>
                        </tr>
                    <?php else: foreach ($inventario as $item): 
                        // Mapeo seguro de categorías usando tu diccionario de datos
                        $is_consumible = (strpos(strtoupper($item->type), 'CONSUMIBLE') !== false);
                        $categoria_texto = $is_consumible ? 'Consumible' : 'Herramienta';
                        $clase_filtro = $is_consumible ? 'filter-consumible' : 'filter-activo';
                    ?>
                        <tr class="item-row <?= $clase_filtro ?>">
                            <td>
                                <span class="v0-badge-category"><?= $categoria_texto ?></span>
                            </td>
                            <td>
                                <span class="badge-sku"><?= htmlspecialchars($item->sku, ENT_QUOTES, 'UTF-8') ?></span>
                            </td>
                            <td class="font-medium">
                                <?= htmlspecialchars($item->description, ENT_QUOTES, 'UTF-8') ?>
                            </td>
                            <td class="text-muted" style="font-size: 0.85rem;">
                                <?= htmlspecialchars($item->location ?: 'Sin asignar', ENT_QUOTES, 'UTF-8') ?>
                            </td>
                            <td style="text-align: center; color: var(--text-muted);">
                                <?= (int)$item->minimum_stock ?>
                            </td>
                            <td style="text-align: center; font-size: 1rem;">
                                <span style="font-weight: bold; <?= $item->current_stock <= $item->minimum_stock ? 'color: #dc2626;' : 'color: var(--text-main);' ?>">
                                        <?= htmlspecialchars($item->current_stock, ENT_QUOTES, 'UTF-8') ?>
                                </span>
                                <span style="font-size: 0.75rem; color: var(--text-muted); margin-left: 2px;">
                                    <?= htmlspecialchars($item->unit_of_measure, ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </td>
                            <td style="text-align: center;">
                                <?= determinarAlertaStock($item->current_stock, $item->minimum_stock) ?>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php 
// El footer se encarga de cargar main.js automáticamente para activar las pestañas y el buscador
require_once '../includes/footer.php'; 
?>