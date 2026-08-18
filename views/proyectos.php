<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once '../includes/header.php'; 
require_once '../config/database.php';

$rol_actual = strtoupper(trim($_SESSION['role'] ?? 'ALMACENISTA'));
$puede_editar = ($rol_actual !== 'VISUALIZADOR');

$proyectos = [];
$error_db = null;

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    // Subconsulta para contar los artículos reales de cada proyecto
    $query = "
        SELECT p.*, 
               (SELECT COUNT(id) FROM project_items WHERE project_id = p.id) as total_items 
        FROM projects p 
        ORDER BY p.status ASC, p.project_name ASC
    ";
    $stmt = $conn->query($query);
    $proyectos = $stmt->fetchAll(PDO::FETCH_OBJ);
    
} catch (PDOException $e) {
    $error_db = "Error al cargar los proyectos: " . $e->getMessage();
}
?>

<div class="main-content">
    <div class="dashboard-header mb-4" style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1 style="margin-bottom: 0.2rem;">Proyectos / Almacenes</h1>
            <p class="text-muted" style="margin: 0; font-size: 0.9rem;">Contenedores de inventario independientes por obra o locación.</p>
        </div>
        
        <?php if ($puede_editar): ?>
        <button onclick="abrirModalProyecto()" class="btn-apple-pill" style="border: none; cursor: pointer;">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 0.25rem;"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            Nuevo Proyecto
        </button>
        <?php endif; ?>
    </div>

    <?php if (isset($_SESSION['mensaje_exito'])): ?>
        <div class="auto-dismiss-alert" style="background: rgba(16, 185, 129, 0.1); color: #059669; border: 1px solid #10b981; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-weight: 500; display: flex; align-items: center; gap: 0.5rem; transition: opacity 0.5s ease, transform 0.5s ease;">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
            <?= htmlspecialchars($_SESSION['mensaje_exito']) ?>
        </div>
        <?php unset($_SESSION['mensaje_exito']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['mensaje_error'])): ?>
        <div class="auto-dismiss-alert" style="background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid #ef4444; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-weight: 500; display: flex; align-items: center; gap: 0.5rem; transition: opacity 0.5s ease, transform 0.5s ease;">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
            <?= htmlspecialchars($_SESSION['mensaje_error']) ?>
        </div>
        <?php unset($_SESSION['mensaje_error']); ?>
    <?php endif; ?>

    <div style="max-width: 400px; margin-bottom: 2rem; position: relative;">
        <span style="position: absolute; left: 1.2rem; top: 50%; transform: translateY(-50%); color: var(--text-muted); display: flex; align-items: center;">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
            </svg>
        </span>
        <input type="text" id="buscadorProyectos" class="modern-input" placeholder="Buscar proyecto o locación..." autocomplete="off" onkeyup="filtrarProyectos()" style="padding-left: 3rem; border-radius: 9999px; height: 46px; box-shadow: 0 2px 5px rgba(0,0,0,0.02);">
    </div>

    <div class="projects-grid" id="grid_proyectos">
        <?php if (empty($proyectos)): ?>
            <div style="grid-column: 1 / -1; text-align: center; padding: 4rem; background: var(--bg-card); border-radius: 12px; border: 1px dashed var(--border-color);">
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" style="color: var(--text-muted); margin-bottom: 1rem;"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                <h3 style="color: var(--text-main); margin-bottom: 0.5rem;">No hay proyectos activos</h3>
                <p style="color: var(--text-muted);">Crea tu primer proyecto para empezar a asignar inventario separado.</p>
            </div>
        <?php else: foreach ($proyectos as $p): 
            $isActivo = ($p->status === 'ACTIVO');
        ?>
            <div class="project-card <?= $isActivo ? '' : 'project-closed' ?>" onclick="entrarProyecto(<?= $p->id ?>, '<?= htmlspecialchars(addslashes($p->project_name)) ?>')">
                <div class="project-header" style="justify-content: flex-end;">
                    <?php if($puede_editar): ?>
                    <button class="project-dots" onclick="event.stopPropagation(); prepararEdicionProyecto('<?= $p->id ?>', '<?= htmlspecialchars(addslashes($p->project_name)) ?>', '<?= htmlspecialchars(addslashes($p->client_or_location ?? '')) ?>', '<?= $p->status ?>')" title="Opciones">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="1"/><circle cx="12" cy="5" r="1"/><circle cx="12" cy="19" r="1"/></svg>
                    </button>
                    <?php endif; ?>
                </div>
                
                <div class="project-body">
                    <h3 class="project-name"><?= htmlspecialchars($p->project_name) ?></h3>
                    <p class="project-client"><?= htmlspecialchars($p->client_or_location ?: 'Sin locación asignada') ?></p>
                    
                    <div class="project-watermark">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 18a1 1 0 0 0 1 1h18a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v2z"/>
                            <path d="M10 10V5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v5"/>
                            <path d="M4 15v-3a6 6 0 0 1 6-6h0"/>
                            <path d="M14 6h0a6 6 0 0 1 6 6v3"/>
                        </svg>
                    </div>
                </div>
                
                <div class="project-footer">
                    <span class="project-items">Artículos en contenedor: <strong><?= $p->total_items ?></strong></span>
                    <span class="project-status <?= $isActivo ? 'status-green' : 'status-red' ?>">
                        <?= $p->status ?>
                    </span>
                </div>
            </div>
        <?php endforeach; endif; ?>
    </div>
</div>

<div id="modal_nuevo_proyecto" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); z-index: 9999; align-items: center; justify-content: center; backdrop-filter: blur(4px);">
    <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 16px; width: 90%; max-width: 500px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); animation: modalFadeIn 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards;">
        
        <div style="padding: 1.5rem 2rem; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center; background: rgba(0,0,0,0.01);">
            <div style="display: flex; align-items: center; gap: 0.75rem;">
                <div style="width: 40px; height: 40px; background: rgba(46, 49, 146, 0.1); color: var(--prosime-blue); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                </div>
                <h3 style="margin: 0; font-size: 1.2rem; color: var(--text-main);">Nuevo Proyecto</h3>
            </div>
            <button type="button" onclick="cerrarModalProyecto()" style="background: none; border: none; color: var(--text-muted); cursor: pointer; padding: 0.5rem; border-radius: 50%; transition: background 0.2s;" onmouseover="this.style.background='rgba(0,0,0,0.05)'" onmouseout="this.style.background='none'">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <form action="../actions/proyectos/crear_proyecto.php" method="POST" style="padding: 2rem;">
            <div class="mb-4">
                <label for="p_name" class="font-medium" style="display: block; margin-bottom: 0.5rem;">Nombre del Proyecto:</label>
                <input type="text" name="project_name" id="p_name" class="modern-input" placeholder="Ej. Mantenimiento Refinería" required>
            </div>
            <div class="mb-4">
                <label for="p_loc" class="font-medium" style="display: block; margin-bottom: 0.5rem;">Cliente / Locación (Opcional):</label>
                <input type="text" name="client_or_location" id="p_loc" class="modern-input" placeholder="Ej. Dos Bocas / PEMEX">
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 1rem; margin-top: 2rem;">
                <button type="button" onclick="cerrarModalProyecto()" class="btn-apple-secondary">Cancelar</button>
                <button type="submit" class="btn-apple-pill">Crear Contenedor</button>
            </div>
        </form>
    </div>
</div>

<div id="modal_editar_proyecto" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); z-index: 9999; align-items: center; justify-content: center; backdrop-filter: blur(4px);">
    <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 16px; width: 90%; max-width: 500px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); animation: modalFadeIn 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards;">
        
        <div style="padding: 1.5rem 2rem; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center; background: rgba(0,0,0,0.01);">
            <div style="display: flex; align-items: center; gap: 0.75rem;">
                <div style="width: 40px; height: 40px; background: rgba(46, 49, 146, 0.1); color: var(--prosime-blue); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                </div>
                <h3 style="margin: 0; font-size: 1.2rem; color: var(--text-main);">Configuración del Proyecto</h3>
            </div>
            <button type="button" onclick="cerrarModalEditarProyecto()" style="background: none; border: none; color: var(--text-muted); cursor: pointer; padding: 0.5rem; border-radius: 50%; transition: background 0.2s;" onmouseover="this.style.background='rgba(0,0,0,0.05)'" onmouseout="this.style.background='none'">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <form action="../actions/proyectos/editar_proyecto.php" method="POST" style="padding: 2rem;">
            <input type="hidden" name="project_id" id="edit_p_id">
            
            <div class="mb-4">
                <label for="edit_p_name" class="font-medium" style="display: block; margin-bottom: 0.5rem;">Nombre del Proyecto:</label>
                <input type="text" name="project_name" id="edit_p_name" class="modern-input" required>
            </div>
            
            <div class="mb-4">
                <label for="edit_p_loc" class="font-medium" style="display: block; margin-bottom: 0.5rem;">Cliente / Locación:</label>
                <input type="text" name="client_or_location" id="edit_p_loc" class="modern-input">
            </div>

            <div class="mb-4">
                <label for="edit_p_status" class="font-medium" style="display: block; margin-bottom: 0.5rem;">Estatus Operativo:</label>
                <select name="status" id="edit_p_status" class="modern-input" style="padding: 0.75rem 1rem;">
                    <option value="ACTIVO">ACTIVO (Abierto para movimientos)</option>
                    <option value="CERRADO">CERRADO (Inventario Bloqueado / Obra Finalizada)</option>
                </select>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 1rem; margin-top: 2rem;">
                <button type="button" onclick="cerrarModalEditarProyecto()" class="btn-apple-secondary">Cancelar</button>
                <button type="submit" class="btn-apple-pill">Guardar Cambios</button>
            </div>
        </form>
    </div>
</div>

<style>
    /* Grid de proyectos: 1 columna en móvil, múltiples en pantallas más grandes */
    .projects-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 280px), 1fr)); gap: 1.5rem; }
    
    .project-card { 
        background: var(--bg-card); 
        border: 1px solid var(--border-color); 
        border-radius: 12px; 
        display: flex; 
        flex-direction: column; 
        cursor: pointer; 
        transition: all 0.2s ease; 
        position: relative; 
        overflow: hidden; 
        height: 100%; 
    }
    
    .project-card:hover { transform: translateY(-4px); box-shadow: 0 12px 20px -3px rgba(46, 49, 146, 0.1); border-color: var(--prosime-blue); }
    .project-closed { opacity: 0.65; background-color: rgba(0, 0, 0, 0.02); }
    body.dark-theme .project-closed { background-color: rgba(255, 255, 255, 0.01); }
    
    .project-header { display: flex; padding: 1rem 1.25rem 0 1.25rem; height: 35px;}
    .project-dots { background: none; border: none; color: var(--text-muted); cursor: pointer; padding: 0.5rem; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-top: -0.5rem; margin-right: -0.5rem; transition: background 0.2s; }
    .project-dots:hover { color: var(--text-main); background: rgba(0,0,0,0.05); }
    body.dark-theme .project-dots:hover { background: rgba(255,255,255,0.05); }
    
    .project-body { 
        padding: 0.5rem 1.25rem 2rem 1.25rem; 
        position: relative; 
        z-index: 1; 
        flex-grow: 1; 
        display: flex;
        flex-direction: column;
    }
    
    .project-name { margin: 0 0 0.25rem 0; font-size: 1.15rem; color: var(--text-main); text-transform: uppercase; font-weight: 700; width: 85%; letter-spacing: -0.5px;}
    .project-client { margin: 0; font-size: 0.85rem; color: var(--text-muted); text-transform: uppercase; }
    .project-watermark { position: absolute; bottom: 1rem; right: 1rem; color: rgba(46, 49, 146, 0.08); width: 48px; height: 48px; z-index: -1; }
    
    .project-footer { 
        background-color: rgba(100, 116, 139, 0.02); 
        border-top: 1px solid var(--border-color); 
        padding: 1rem 1.25rem; 
        display: flex; 
        justify-content: space-between; 
        align-items: center;
        font-size: 0.85rem; 
        margin-top: auto; 
    }
    
    .project-items { color: var(--text-muted); font-size: 0.8rem;}
    .status-green { color: #059669; font-weight: 700; background: rgba(16, 185, 129, 0.1); padding: 0.2rem 0.5rem; border-radius: 4px; font-size: 0.7rem;}
    .status-red { color: #ef4444; font-weight: 700; background: rgba(239, 68, 68, 0.1); padding: 0.2rem 0.5rem; border-radius: 4px; font-size: 0.7rem;}

    @keyframes modalFadeIn {
        from { opacity: 0; transform: translateY(15px) scale(0.97); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }
</style>

<script>
    function abrirModalProyecto() { document.getElementById('modal_nuevo_proyecto').style.display = 'flex'; }
    function cerrarModalProyecto() { document.getElementById('modal_nuevo_proyecto').style.display = 'none'; }

    // 🛠️ FUNCIONES JAVASCRIPT PARA PASAR LOS DATOS AL FORMULARIO DE EDICIÓN
    function prepararEdicionProyecto(id, name, location, status) {
        document.getElementById('edit_p_id').value = id;
        document.getElementById('edit_p_name').value = name;
        document.getElementById('edit_p_loc').value = location;
        document.getElementById('edit_p_status').value = status;
        document.getElementById('modal_editar_proyecto').style.display = 'flex';
    }
    
    function cerrarModalEditarProyecto() { 
        document.getElementById('modal_editar_proyecto').style.display = 'none'; 
    }

    function entrarProyecto(id, nombre) {
        window.location.href = `proyecto_panel.php?id=${id}`;
    }

    function filtrarProyectos() {
        const query = document.getElementById('buscadorProyectos').value.toLowerCase();
        const cards = document.querySelectorAll('.project-card');

        cards.forEach(card => {
            const nombre = card.querySelector('.project-name').innerText.toLowerCase();
            const loc = card.querySelector('.project-client').innerText.toLowerCase();
            
            if (nombre.includes(query) || loc.includes(query)) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });
    }

    // Auto-ocultar alertas
    document.addEventListener('DOMContentLoaded', () => {
        const alerts = document.querySelectorAll('.auto-dismiss-alert');
        alerts.forEach(alert => {
            setTimeout(() => {
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-10px)'; 
                setTimeout(() => alert.remove(), 500);
            }, 4000);
        });
    });
</script>

<?php require_once '../includes/header.php'; ?>