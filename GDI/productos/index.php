<?php
include('../includes/auth.php');
allowRoles(['admin', 'gestor', 'usuario']);
include('../config/db.php');

$titulo = "Productos";
$msg    = $_GET['msg'] ?? '';

$result = $conn->query("
    SELECT
        p.*,
        c.name AS category,
        b.name AS brand,
        l.name AS location,
        u.f_name AS user
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN brands     b ON p.brand_id    = b.id
    LEFT JOIN locations  l ON p.location_id = l.id
    LEFT JOIN users      u ON p.user_id     = u.id
    WHERE p.is_active = 1
    ORDER BY p.created_at DESC
");
?>

<?php include('../includes/header.php'); ?>
<?php include('../includes/sidebar.php'); ?>

<div class="main-content">
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3><i class="bi bi-box-seam"></i> Productos</h3>
        <?php if (in_array($_SESSION['profile'], ['admin', 'gestor'])): ?>
            <a href="create.php" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Nuevo Producto
            </a>
        <?php endif; ?>
    </div>

    <?php if ($msg === 'created'): ?>
        <div class="alert alert-success alert-dismissible fade show">
            ✅ Producto creado correctamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($msg === 'updated'): ?>
        <div class="alert alert-info alert-dismissible fade show">
            ✏️ Producto actualizado correctamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($msg === 'deleted'): ?>
        <div class="alert alert-warning alert-dismissible fade show">
            🗑️ Producto eliminado.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Marca</th>
                <th>Ubicación</th>
                <th>Stock</th>
                <th>Creado por</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>

        <?php if ($result->num_rows === 0): ?>
            <tr>
                <td colspan="8" class="text-center text-muted py-3">No hay productos registrados.</td>
            </tr>
        <?php endif; ?>

        <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td class="fw-semibold"><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['category'] ?? '—') ?></td>
                <td><?= htmlspecialchars($row['brand']    ?? '—') ?></td>
                <td><?= htmlspecialchars($row['location'] ?? '—') ?></td>
                <td>
                    <?php $s = intval($row['stock']); $c = $s > 10 ? 'success' : ($s > 0 ? 'warning' : 'danger'); ?>
                    <span class="badge bg-<?= $c ?>"><?= $s ?></span>
                </td>
                <td><?= htmlspecialchars($row['user'] ?? '—') ?></td>
                <td>
                    <?php if (in_array($_SESSION['profile'], ['admin', 'gestor'])): ?>
                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i> Editar
                        </a>
                    <?php endif; ?>
                    <?php if ($_SESSION['profile'] === 'admin'): ?>
                        <a href="delete.php?id=<?= $row['id'] ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('¿Eliminar el producto <?= htmlspecialchars($row['name']) ?>?')">
                            <i class="bi bi-trash"></i> Eliminar
                        </a>
                    <?php endif; ?>
                    <?php if ($_SESSION['profile'] === 'usuario'): ?>
                        <span class="text-muted">—</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>

        </tbody>
    </table>

</div>
</div>

<?php include('../includes/footer.php'); ?>