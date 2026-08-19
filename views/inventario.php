<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once '../includes/header.php'; 
require_once '../config/database.php';

$inventario = [];
$error_db = null;

$rol_actual = strtoupper(trim($_SESSION['role'] ?? 'ALMACENISTA'));
$puede_editar = ($rol_actual !== 'VISUALIZADOR');

try {
    $dbConfig = new Database();
    $conn = $dbConfig->getConnection();
    $query = "SELECT * FROM items ORDER BY description ASC";
    $stmt = $conn->query($query);
    $inventario = $stmt->fetchAll(PDO::FETCH_OBJ);
    
} catch (PDOException $e) {
    error_log("Error crítico en consulta de inventario: " . $e->getMessage());
    $error_db = "No se pudo cargar el inventario de forma segura. Reporte este incidente al administrador.";
}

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
    <div class="dashboard-header mb-4" style="display: flex; justify-content: space-between; align-items: center;">
        <h1>Inventario</h1>
        
        <?php if ($puede_editar): ?>
        <a href="entrada.php" class="btn-apple-pill" style="text-decoration: none;">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            Nuevo Material
        </a>
        <?php endif; ?>
    </div>

    <?php if ($error_db): ?>
        <div class="auto-dismiss-alert" style="background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid #ef4444; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-weight: 500; display: flex; align-items: center; gap: 0.5rem;">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
            <?= htmlspecialchars($error_db, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['inventario_error'])): ?>
        <div class="auto-dismiss-alert" style="background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid #ef4444; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-weight: 500; display: flex; align-items: center; gap: 0.5rem;">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
            <?= htmlspecialchars($_SESSION['inventario_error']) ?>
        </div>
        <?php unset($_SESSION['inventario_error']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['inventario_success'])): ?>
        <div class="auto-dismiss-alert" style="background: rgba(16, 185, 129, 0.1); color: #059669; border: 1px solid #10b981; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-weight: 500; display: flex; align-items: center; gap: 0.5rem;">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
            <?= htmlspecialchars($_SESSION['inventario_success']) ?>
        </div>
        <?php unset($_SESSION['inventario_success']); ?>
    <?php endif; ?>

    <div class="v0-controls">
        <div class="v0-tabs" style="display: flex; gap: 0.5rem; overflow-x: auto; padding-bottom: 0.2rem; scrollbar-width: none;">
            <button type="button" class="v0-tab active" data-filter="all" onclick="filtrarInventario('all', this, event)">Todos</button>
            <button type="button" class="v0-tab" data-filter="consumible" onclick="filtrarInventario('consumible', this, event)">Consumibles</button>
            <button type="button" class="v0-tab" data-filter="general" onclick="filtrarInventario('general', this, event)">Inv. General</button>  
            <button type="button" class="v0-tab" data-filter="maquina" onclick="filtrarInventario('maquina', this, event)">Máquinas</button>
            <button type="button" class="v0-tab" data-filter="equipo" onclick="filtrarInventario('equipo', this, event)">Equipos</button>
            <button type="button" class="v0-tab" data-filter="herramienta" onclick="filtrarInventario('herramienta', this, event)">Herramientas</button>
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
        <div class="table-responsive">
            <table class="modern-table card-table" id="tablaInventario">
                <thead>
                    <tr>
                        <th style="width: 150px;">CATEGORÍA</th>
                        <th>SKU</th>
                        <th>DESCRIPCIÓN</th>
                        <th>UBICACIÓN</th>
                        <th style="text-align: center;">MÍNIMO</th>
                        <th style="text-align: center;">STOCK</th>
                        <th style="text-align: right;">PRECIO UNIT.</th>
                        <th style="text-align: center;">ESTADO</th>
                        <?php if($puede_editar): ?>
                            <th style="text-align: center; width: 100px;">ACCIONES</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($inventario)): ?>
                        <tr>
                            <td colspan="<?= $puede_editar ? '9' : '8' ?>" class="text-center text-muted" style="padding: 3rem; font-style: italic;">
                                El almacén se encuentra vacío en este momento.
                            </td>
                        </tr>
                    <?php else: foreach ($inventario as $item): 
                        
                        $tipo_raw = strtoupper(trim($item->type ?? ''));
                        
                        $tipo_normalizado = str_replace(
                            ['Á', 'É', 'Í', 'Ó', 'Ú', 'á', 'é', 'í', 'ó', 'ú'], 
                            ['A', 'E', 'I', 'O', 'U', 'a', 'e', 'i', 'o', 'u'], 
                            $tipo_raw
                        );
                        
                        $clases = "";
                        
                        if (strpos($tipo_normalizado, 'CONSUMIBLE') !== false) {
                            $clases = "filter-consumible";
                        } elseif (strpos($tipo_normalizado, 'HERRAMIENTA') !== false) {
                            $clases = "filter-herramienta";
                        } elseif (strpos($tipo_normalizado, 'EQUIPO') !== false) {
                            $clases = "filter-equipo";
                        } elseif (strpos($tipo_normalizado, 'MAQUINA') !== false) {
                            $clases = "filter-maquina";
                        } else {
                            $clases = "filter-general";
                        }
                    ?>
                        <tr class="item-row <?= $clases ?>">
                            <td data-label="Categoría"><span class="v0-badge-category"><?= htmlspecialchars($tipo_raw, ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="SKU"><span class="badge-sku"><?= htmlspecialchars($item->sku, ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Descripción" class="font-medium"><?= htmlspecialchars($item->description, ENT_QUOTES, 'UTF-8') ?></td>
                            <td data-label="Ubicación" class="text-muted" style="font-size: 0.85rem;"><?= htmlspecialchars($item->location ?: 'Sin asignar', ENT_QUOTES, 'UTF-8') ?></td>
                            <td data-label="Mínimo" style="text-align: center; color: var(--text-muted);"><?= (int)$item->minimum_stock ?></td>
                            <td data-label="Stock" style="text-align: center; font-size: 1rem;">
                                <span style="font-weight: bold; <?= $item->current_stock <= $item->minimum_stock ? 'color: #dc2626;' : 'color: var(--text-main);' ?>">
                                        <?= htmlspecialchars($item->current_stock, ENT_QUOTES, 'UTF-8') ?>
                                </span>
                                <span style="font-size: 0.75rem; color: var(--text-muted); margin-left: 2px;"><?= htmlspecialchars($item->unit_of_measure, ENT_QUOTES, 'UTF-8') ?></span>
                            </td>
                            
                            <td data-label="Precio" style="text-align: right; font-weight: 500; color: #059669;">
                                $<?= number_format($item->unit_price ?? 0, 2) ?>
                            </td>

                            <td data-label="Estado" style="text-align: center;"><?= determinarAlertaStock($item->current_stock, $item->minimum_stock) ?></td>
                            
                            <?php if($puede_editar): ?>
                                <td data-label="Acciones" style="text-align: center;">
                                    <div class="action-btns" style="justify-content: center;">
                                        
                                        <!-- 🌟 CORRECCIÓN AQUÍ: Usamos data-item y pasamos 'this' a la función -->
                                        <button type="button" class="btn-icon btn-edit" title="Editar Material" 
                                                data-item="<?= htmlspecialchars(json_encode($item, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8') ?>"
                                                onclick="editarMaterial(this)">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                                        </button>
                                        
                                        <?php if($rol_actual === 'ADMIN' || $rol_actual === 'SUPER_ADMIN'): ?>
                                        <button type="button" class="btn-icon" title="Eliminar Material" style="color: #ef4444;" onclick="solicitarConfirmacionEliminar(<?= $item->id ?>, '<?= htmlspecialchars(addslashes($item->sku)) ?>')">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg>
                                        </button>
                                        <?php else: ?>
                                        <button type="button" class="btn-icon btn-locked" title="Solo el Administrador puede eliminar material">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                        </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; endif; ?>
                    
                    <tr id="fila_vacia_filtro" style="display: none;">
                        <td colspan="<?= $puede_editar ? '9' : '8' ?>" class="text-center text-muted" style="padding: 3rem; font-style: italic;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="opacity: 0.5; margin-bottom: 0.5rem;"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                            <br>No hay artículos registrados en esta categoría o búsqueda.
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'components/inventario/modales.php'; ?>

<!-- 🌟 MOTOR DE FILTRADO DIRECTO INCORPORADO -->
<script>
function filtrarInventario(categoria, btn, event) {
    if (event) {
        event.preventDefault();
        event.stopPropagation();
        if (event.stopImmediatePropagation) event.stopImmediatePropagation();
    }

    document.querySelectorAll('.v0-tab').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    const filas = document.querySelectorAll('.item-row');
    let visibles = 0;

    filas.forEach(fila => {
        if (categoria === 'all' || fila.classList.contains('filter-' + categoria)) {
            fila.style.display = '';
            visibles++;
        } else {
            fila.style.display = 'none';
        }
    });

    const filaVacia = document.getElementById('fila_vacia_filtro');
    if (filaVacia) {
        filaVacia.style.display = (visibles === 0) ? '' : 'none';
    }

    const buscador = document.getElementById('buscadorInventario');
    if (buscador) buscador.value = '';
}

document.addEventListener('DOMContentLoaded', () => {
    // Buscador
    const inputBuscador = document.getElementById('buscadorInventario');
    if (inputBuscador) {
        inputBuscador.addEventListener('input', function() {
            const query = this.value.toLowerCase().trim();
            const tabActivo = document.querySelector('.v0-tab.active');
            const filtro = tabActivo ? tabActivo.getAttribute('data-filter') : 'all';

            const filas = document.querySelectorAll('.item-row');
            let visibles = 0;

            filas.forEach(fila => {
                const perteneceAlTab = (filtro === 'all') || fila.classList.contains('filter-' + filtro);

                if (perteneceAlTab) {
                    const sku = fila.querySelector('.badge-sku')?.textContent.toLowerCase() || '';
                    const descripcion = fila.querySelector('td[data-label="Descripción"]')?.textContent.toLowerCase() || '';

                    if (sku.includes(query) || descripcion.includes(query)) {
                        fila.style.display = '';
                        visibles++;
                    } else {
                        fila.style.display = 'none';
                    }
                } else {
                    fila.style.display = 'none';
                }
            });

            const filaVacia = document.getElementById('fila_vacia_filtro');
            if (filaVacia) {
                filaVacia.style.display = (visibles === 0) ? '' : 'none';
            }
        });
    }

    const alerts = document.querySelectorAll('.auto-dismiss-alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)'; 
            setTimeout(() => {
                alert.remove();
            }, 500);
        }, 4000);
    });
});
</script>

<script src="../public/js/inventario.js?v=<?php echo time(); ?>"></script>

<?php require_once '../includes/footer.php'; ?>