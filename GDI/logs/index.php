<?php
include('../includes/auth.php');
allowRoles(['admin']); // Solo el administrador puede ver los logs

// Cargamos la clase Log (usa PDO internamente)
require_once '../classes/Log.php';

$titulo = "Auditoría del Sistema";

// ── FILTROS opcionales ──────────────────────────────────────
$filtro_accion  = trim($_GET['accion']  ?? '');
$filtro_usuario = trim($_GET['usuario'] ?? '');

// Obtenemos todos los logs aplicando los filtros
$logs    = Log::obtenerTodos($filtro_accion, $filtro_usuario);
$acciones = Log::obtenerAcciones(); // Para llenar el select de filtro

?>

<?php include('../includes/header.php'); ?>
<?php include('../includes/sidebar.php'); ?>

<div class="main-content">
<div class="container-fluid px-4 mt-4">

    <!-- ENCABEZADO -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0">
            <i class="bi bi-shield-check"></i> Auditoría del Sistema
        </h3>
        <span class="badge bg-danger fs-6">Solo Administradores</span>
    </div>

    <!-- FILTROS -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body py-3">
            <form method="GET" class="row g-2 align-items-end">

                <!-- Filtro por acción -->
                <div class="col-md-4">
                    <label class="form-label fw-semibold small mb-1">Tipo de acción</label>
                    <select name="accion" class="form-control form-control-sm">
                        <option value="">— Todas las acciones —</option>
                        <?php foreach ($acciones as $acc): ?>
                            <option value="<?= htmlspecialchars($acc) ?>"
                                <?= ($filtro_accion === $acc) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($acc) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Filtro por nombre de usuario -->
                <div class="col-md-4">
                    <label class="form-label fw-semibold small mb-1">Usuario</label>
                    <input type="text" name="usuario" class="form-control form-control-sm"
                           placeholder="Buscar por nombre..."
                           value="<?= htmlspecialchars($filtro_usuario) ?>">
                </div>

                <!-- Botones -->
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="bi bi-funnel"></i> Filtrar
                    </button>
                    <a href="index.php" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-x-circle"></i> Limpiar
                    </a>
                </div>

            </form>
        </div>
    </div>

    <!-- RESUMEN RÁPIDO: cuántos logs hay por tipo -->
    <?php if (!empty($logs)): ?>
    <div class="row g-3 mb-4">
        <?php
            // Contamos cuántos hay de cada tipo para mostrar stats
            $conteo = [];
            foreach ($logs as $log) {
                $conteo[$log['action']] = ($conteo[$log['action']] ?? 0) + 1;
            }

            // Colores para cada tipo de acción
            $colores = [
                'LOGIN_OK'          => 'stat-green',
                'LOGIN_FALLIDO'     => 'stat-red',
                'LOGOUT'            => 'stat-blue',
                'CREAR_PRODUCTO'    => 'stat-purple',
                'EDITAR_PRODUCTO'   => 'stat-yellow',
                'ELIMINAR_PRODUCTO' => 'stat-red',
                'MOVIMIENTO_ENTRADA'  => 'stat-green',
                'MOVIMIENTO_SALIDA'   => 'stat-red',
                'MOVIMIENTO_DEVOLUCION' => 'stat-yellow',
            ];
        ?>
        <?php foreach ($conteo as $tipo => $cantidad): ?>
            <div class="col-xl-2 col-md-4 col-6">
                <div class="stat-card <?= $colores[$tipo] ?? 'stat-purple' ?> text-center py-3">
                    <div class="stat-number"><?= $cantidad ?></div>
                    <div class="stat-label" style="font-size:0.7rem"><?= htmlspecialchars($tipo) ?></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- TABLA DE LOGS -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-semibold">
                <i class="bi bi-list-ul text-purple me-2"></i>
                Registro de acciones
            </h6>
            <span class="badge bg-secondary"><?= count($logs) ?> registros</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Usuario</th>
                            <th>Acción</th>
                            <th>Descripción</th>
                            <th>Fecha y Hora</th>
                        </tr>
                    </thead>
                    <tbody>

                    <?php if (empty($logs)): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                No hay registros de auditoría aún.
                            </td>
                        </tr>
                    <?php else: ?>

                        <?php foreach ($logs as $log): ?>
                            <?php
                                // Definimos badge según la acción
                                $badge = match(true) {
                                    str_contains($log['action'], 'LOGIN_OK')    => 'success',
                                    str_contains($log['action'], 'FALLIDO')     => 'danger',
                                    str_contains($log['action'], 'LOGOUT')      => 'secondary',
                                    str_contains($log['action'], 'CREAR')       => 'primary',
                                    str_contains($log['action'], 'EDITAR')      => 'warning',
                                    str_contains($log['action'], 'ELIMINAR')    => 'danger',
                                    str_contains($log['action'], 'ENTRADA')     => 'success',
                                    str_contains($log['action'], 'SALIDA')      => 'danger',
                                    str_contains($log['action'], 'DEVOLUCION')  => 'warning',
                                    default => 'secondary'
                                };
                            ?>
                            <tr>
                                <td class="text-muted small"><?= $log['id'] ?></td>
                                <td>
                                    <i class="bi bi-person-fill me-1 text-muted"></i>
                                    <?= htmlspecialchars($log['user_name'] ?? '—') ?>
                                </td>
                                <td>
                                    <span class="badge bg-<?= $badge ?>">
                                        <?= htmlspecialchars($log['action']) ?>
                                    </span>
                                </td>
                                <td class="small"><?= htmlspecialchars($log['description'] ?? '—') ?></td>
                                <td class="text-muted small">
                                    <?= date('d/m/Y H:i:s', strtotime($log['created_at'])) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php endif; ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
</div>

<?php include('../includes/footer.php'); ?>
