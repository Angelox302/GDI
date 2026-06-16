<?php
include('../includes/auth.php');
allowRoles(['admin', 'gestor']);          // Gestor puede editar marcas
include('../config/db.php');

$titulo = "Editar Marca";
$error  = '';

$id = intval($_GET['id'] ?? 0);

// Traer marca existente
$stmt = $conn->prepare("SELECT * FROM brands WHERE id = ? AND is_active = 1");
$stmt->bind_param("i", $id);
$stmt->execute();
$brand = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$brand) {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name        = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($name === '') {
        $error = "El nombre es obligatorio.";
    } else {
        $stmt = $conn->prepare("
            UPDATE brands SET name = ?, description = ? WHERE id = ?
        ");
        $stmt->bind_param("ssi", $name, $description, $id);
        $stmt->execute();
        $stmt->close();

        header("Location: index.php?msg=updated");
        exit();
    }
}
?>

<?php include('../includes/header.php'); ?>
<?php include('../includes/sidebar.php'); ?>

<div class="main-content">
<div class="container mt-4">

    <div class="d-flex align-items-center mb-4">
        <a href="index.php" class="btn btn-outline-secondary me-3">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h3 class="mb-0"><i class="bi bi-pencil-square"></i> Editar Marca</h3>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <div class="card shadow-sm p-4" style="max-width: 600px;">
        <form method="POST">

            <!-- NOMBRE -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Nombre <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control"
                       value="<?= htmlspecialchars($_POST['name'] ?? $brand['name']) ?>" required>
            </div>

            <!-- DESCRIPCIÓN -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Descripción</label>
                <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($_POST['description'] ?? $brand['description'] ?? '') ?></textarea>
            </div>

            <button type="submit" class="btn btn-warning w-100">
                <i class="bi bi-arrow-repeat"></i> Actualizar Marca
            </button>

        </form>
    </div>

</div>
</div>

<?php include('../includes/footer.php'); ?>
