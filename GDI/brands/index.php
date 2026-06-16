<?php
include('../includes/auth.php');
allowRoles(['admin', 'gestor', 'usuario']);
include('../config/db.php');

$titulo = "Marcas";

// Mensaje de éxito si viene de create/edit
$msg = $_GET['msg'] ?? '';

$result = $conn->query("SELECT * FROM brands WHERE is_active = 1 ORDER BY name ASC");
?>

<?php include('../includes/header.php'); ?>
<?php include('../includes/sidebar.php'); ?>

<div class="main-content">
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3><i class="bi bi-building"></i> Marcas</h3>
        <?php if ($_SESSION['profile'] === 'admin'): ?>
            <a href="create.php" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Nueva Marca
            </a>
        <?php endif; ?>
    </div>

    <?php if ($msg === 'created'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            ✅ Marca creada correctamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($msg === 'updated'): ?>
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            ✏️ Marca actualizada correctamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($msg === 'deleted'): ?>
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            🗑️ Marca eliminada.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>

        <?php if ($result->num_rows === 0): ?>
            <tr>
                <td colspan="4" class="text-center text-muted py-3">No hay marcas registradas.</td>
            </tr>
        <?php endif; ?>

        <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['description'] ?? '—') ?></td>
                <td>
                    <?php if (in_array($_SESSION['profile'], ['admin', 'gestor'])): ?>
                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i> Editar
                        </a>
                    <?php endif; ?>
                    <?php if ($_SESSION['profile'] === 'admin'): ?>
                        <a href="delete.php?id=<?= $row['id'] ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('¿Eliminar la marca <?= htmlspecialchars($row['name']) ?>?')">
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