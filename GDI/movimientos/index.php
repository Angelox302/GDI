<?php
include('../includes/auth.php');
allowRoles(['admin', 'gestor', 'usuario']);
include('../config/db.php');

$titulo = "Movimientos de Inventario";

// ── FILTROS opcionales por GET ──────────────────────────────
$filtro_tipo    = intval($_GET['tipo']    ?? 0);
$filtro_producto = intval($_GET['producto'] ?? 0);

// Traemos los tipos de operación para el filtro
$result_tipos     = $conn->query("SELECT id, name FROM operation_types ORDER BY id");
$result_productos = $conn->query("SELECT id, name FROM products WHERE is_active = 1 ORDER BY name");

// ── CONSULTA PRINCIPAL con la vista ─────────────────────────
// Usamos la vista vista_movimientos que creamos en el SQL
$sql = "SELECT vm.*
        FROM vista_movimientos vm
        WHERE 1=1";

$params = [];

if ($filtro_tipo > 0) {
    // Como la vista no tiene la FK directa, filtramos por nombre del tipo
    $stmt_tipo_nombre = $conn->prepare("SELECT name FROM operation_types WHERE id = ?");
    $stmt_tipo_nombre->bind_param("i", $filtro_tipo);
    $stmt_tipo_nombre->execute();
    $tipo_nombre_row = $stmt_tipo_nombre->get_result()->fetch_assoc();
    $stmt_tipo_nombre->close();

    if ($tipo_nombre_row) {
        $nombre_filtro = $tipo_nombre_row['name'];
        $sql .= " AND vm.tipo_operacion = '{$conn->real_escape_string($nombre_filtro)}'";
    }
}

if ($filtro_producto > 0) {
    $sql .= " AND vm.producto_id = {$filtro_producto}";
}

$sql .= " ORDER BY vm.movement_date DESC";

$movimientos = $conn->query($sql);
?>

<?php include('../includes/header.php'); ?>
<?php include('../includes/sidebar.php'); ?>

<div class="main-content">
<div class="container-fluid px-4 mt-4">

    <!-- ENCABEZADO -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0"><i class="bi bi-arrow-left-right"></i> Movimientos de Inventario</h3>

        <?php if (in_array($_SESSION['profile'], ['admin', 'gestor'])): ?>
            <a href="create.php" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Nuevo Movimiento
            </a>
        <?php endif; ?>
    </div>

    <!-- FILTROS -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body py-3">
            <form method="GET" class="row g-2 align-items-end">

                <!-- Filtro por tipo -->
                <div class="col-md-4">
                    <label class="form-label fw-semibold small mb-1">Tipo de operación</label>
                    <select name="tipo" class="form-control form-control-sm">
                        <option value="0">— Todos los tipos —</option>
                        <?php while ($t = $result_tipos->fetch_assoc()): ?>
                            <option value="<?= $t['id'] ?>"
                                <?= ($filtro_tipo == $t['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($t['name']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <!-- Filtro por producto -->
                <div class="col-md-4">
                    <label class="form-label fw-semibold small mb-1">Producto</label>
                    <select name="producto" class="form-control form-control-sm">
                        <option value="0">— Todos los productos —</option>
                        <?php while ($p = $result_productos->fetch_assoc()): ?>
                            <option value="<?= $p['id'] ?>"
                                <?= ($filtro_producto == $p['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p['name']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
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

    <!-- TABLA DE MOVIMIENTOS -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h6 class="mb-0 fw-semibold">
                <i class="bi bi-clock-history text-purple me-2"></i>Historial de Movimientos
            </h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Producto</th>
                            <th>Tipo</th>
                            <th>Cantidad</th>
                            <th>Stock Anterior</th>
                            <th>Stock Nuevo</th>
                            <th>Usuario</th>
                            <th>Fecha</th>
                            <th>Observaciones</th>
                        </tr>
                    </thead>
                    <tbody>

                    <?php if ($movimientos === false || $movimientos->num_rows === 0): ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                No hay movimientos registrados aún.
                            </td>
                        </tr>
                    <?php else: ?>

                        <?php while ($mov = $movimientos->fetch_assoc()): ?>
                            <?php
                                // Definimos el color de la badge según el tipo de operación
                                $color_badge = match($mov['tipo_operacion']) {
                                    'Entrada'    => 'success',
                                    'Salida'     => 'danger',
                                    'Devolucion' => 'warning',
                                    default      => 'secondary'
                                };

                                // Icono según el tipo
                                $icono = match($mov['tipo_operacion']) {
                                    'Entrada'    => 'bi-arrow-down-circle-fill',
                                    'Salida'     => 'bi-arrow-up-circle-fill',
                                    'Devolucion' => 'bi-arrow-repeat',
                                    default      => 'bi-circle'
                                };
                            ?>
                            <tr>
                                <td class="text-muted small"><?= $mov['id'] ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($mov['producto']) ?></td>
                                <td>
                                    <span class="badge bg-<?= $color_badge ?>">
                                        <i class="bi <?= $icono ?> me-1"></i>
                                        <?= htmlspecialchars($mov['tipo_operacion']) ?>
                                    </span>
                                </td>
                                <td class="fw-semibold"><?= $mov['quantity'] ?></td>
                                <td class="text-muted"><?= $mov['stock_antes'] ?? '—' ?></td>
                                <td>
                                    <?php if ($mov['stock_despues'] !== null): ?>
                                        <span class="badge bg-<?= intval($mov['stock_despues']) > 10 ? 'success' : (intval($mov['stock_despues']) > 0 ? 'warning' : 'danger') ?>">
                                            <?= $mov['stock_despues'] ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($mov['usuario']) ?></td>
                                <td class="text-muted small">
                                    <?= date('d/m/Y H:i', strtotime($mov['movement_date'])) ?>
                                </td>
                                <td class="text-muted small">
                                    <?= htmlspecialchars($mov['notes'] ?? '—') ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>

                    <?php endif; ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
</div>

<?php include('../includes/footer.php'); ?>
