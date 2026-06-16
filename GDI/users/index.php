<?php
include('../includes/auth.php');
allowRoles(['admin']);
include('../config/db.php');

$titulo = "Usuarios";
$msg    = $_GET['msg'] ?? '';

$result = $conn->query("
    SELECT u.*, p.name AS profile
    FROM users u
    LEFT JOIN profiles p ON u.profile_id = p.id
    WHERE u.is_active = 1
    ORDER BY u.f_name ASC
");
?>

<?php include('../includes/header.php'); ?>
<?php include('../includes/sidebar.php'); ?>

<div class="main-content">
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3><i class="bi bi-people"></i> Usuarios</h3>
        <a href="create.php" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Nuevo Usuario
        </a>
    </div>

    <?php if ($msg === 'created'): ?>
        <div class="alert alert-success alert-dismissible fade show">
            ✅ Usuario creado correctamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($msg === 'updated'): ?>
        <div class="alert alert-info alert-dismissible fade show">
            ✏️ Usuario actualizado correctamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($msg === 'deleted'): ?>
        <div class="alert alert-warning alert-dismissible fade show">
            🗑️ Usuario desactivado.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Nombre completo</th>
                <th>Email</th>
                <th>Perfil</th>
                <th>Creado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>

        <?php if ($result->num_rows === 0): ?>
            <tr>
                <td colspan="6" class="text-center text-muted py-3">No hay usuarios registrados.</td>
            </tr>
        <?php endif; ?>

        <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td>
                    <?= htmlspecialchars(
                        trim($row['f_name'] . ' ' . $row['m_name'] . ' ' .
                             $row['l_name'] . ' ' . $row['sl_name'])
                    ) ?>
                </td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td>
                    <span class="badge bg-secondary"><?= htmlspecialchars($row['profile'] ?? '—') ?></span>
                </td>
                <td><?= date('d/m/Y', strtotime($row['created_at'])) ?></td>
                <td>
                    <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil"></i> Editar
                    </a>
                    <?php if ($row['id'] != $_SESSION['user_id']): ?>
                        <a href="delete.php?id=<?= $row['id'] ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('¿Desactivar al usuario <?= htmlspecialchars($row['f_name']) ?>?')">
                            <i class="bi bi-person-x"></i> Desactivar
                        </a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>

        </tbody>
    </table>

</div>
</div>

<?php include('../includes/footer.php'); ?>