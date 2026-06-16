<?php
include('../includes/auth.php');
allowRoles(['admin']);
include('../config/db.php');

$titulo = "Nueva Categoría";
$error  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name        = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($name === '') {
        $error = "El nombre es obligatorio.";
    } else {
        $stmt = $conn->prepare("
            INSERT INTO categories (name, description, is_active)
            VALUES (?, ?, 1)
        ");
        $stmt->bind_param("ss", $name, $description);
        $stmt->execute();
        $stmt->close();

        header("Location: index.php?msg=created");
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
        <h3 class="mb-0"><i class="bi bi-tags"></i> Nueva Categoría</h3>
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
                       placeholder="Ej: Electrónica, Mobiliario, Herramientas..."
                       value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
            </div>

            <!-- DESCRIPCIÓN -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Descripción</label>
                <textarea name="description" class="form-control" rows="3"
                          placeholder="Descripción opcional de la categoría..."><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
            </div>

            <button type="submit" class="btn btn-success w-100">
                <i class="bi bi-check-lg"></i> Guardar Categoría
            </button>

        </form>
    </div>

</div>
</div>

<?php include('../includes/footer.php'); ?>
