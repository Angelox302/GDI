<?php
include('../includes/auth.php');
allowRoles(['admin', 'gestor']);
include('../config/db.php');

// Cargamos la clase Log
require_once '../classes/Log.php';

$titulo = "Nuevo Producto";
$error  = '';

$categories = $conn->query("SELECT id, name FROM categories WHERE is_active = 1 ORDER BY name");
$brands     = $conn->query("SELECT id, name FROM brands     WHERE is_active = 1 ORDER BY name");
$locations  = $conn->query("SELECT id, name FROM locations  WHERE is_active = 1 ORDER BY name");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name        = trim($_POST['name']        ?? '');
    $description = trim($_POST['description'] ?? '');
    $category_id = intval($_POST['category_id'] ?? 0);
    $brand_id    = intval($_POST['brand_id']    ?? 0);
    $location_id = intval($_POST['location_id'] ?? 0);
    $stock       = intval($_POST['stock']       ?? 0);
    $user_id     = $_SESSION['user_id'];

    if ($name === '' || $category_id === 0 || $brand_id === 0 || $location_id === 0) {
        $error = "Los campos con * son obligatorios.";
    } else {
        $stmt = $conn->prepare("
            INSERT INTO products (name, description, category_id, brand_id, location_id, user_id, stock, created_at, is_active)
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), 1)
        ");
        $stmt->bind_param("ssiiiii", $name, $description, $category_id, $brand_id, $location_id, $user_id, $stock);
        $stmt->execute();
        $stmt->close();

        // 📋 Registramos la creación del producto
        Log::registrar('CREAR_PRODUCTO', "Creó el producto '{$name}' con stock inicial de {$stock}.");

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
        <h3 class="mb-0"><i class="bi bi-box-seam"></i> Nuevo Producto</h3>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card shadow-sm p-4" style="max-width: 700px;">
        <form method="POST">

            <div class="row g-3">

                <!-- NOMBRE -->
                <div class="col-12">
                    <label class="form-label fw-semibold">Nombre <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control"
                           placeholder="Nombre del producto"
                           value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
                </div>

                <!-- DESCRIPCIÓN -->
                <div class="col-12">
                    <label class="form-label fw-semibold">Descripción</label>
                    <textarea name="description" class="form-control" rows="3"
                              placeholder="Descripción del producto..."><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                </div>

                <!-- CATEGORÍA -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Categoría <span class="text-danger">*</span></label>
                    <select name="category_id" class="form-control" required>
                        <option value="">— Seleccione —</option>
                        <?php while($cat = $categories->fetch_assoc()): ?>
                            <option value="<?= $cat['id'] ?>"
                                <?= (($_POST['category_id'] ?? '') == $cat['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['name']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <!-- MARCA -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Marca <span class="text-danger">*</span></label>
                    <select name="brand_id" class="form-control" required>
                        <option value="">— Seleccione —</option>
                        <?php while($brand = $brands->fetch_assoc()): ?>
                            <option value="<?= $brand['id'] ?>"
                                <?= (($_POST['brand_id'] ?? '') == $brand['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($brand['name']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <!-- UBICACIÓN -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Ubicación <span class="text-danger">*</span></label>
                    <select name="location_id" class="form-control" required>
                        <option value="">— Seleccione —</option>
                        <?php while($loc = $locations->fetch_assoc()): ?>
                            <option value="<?= $loc['id'] ?>"
                                <?= (($_POST['location_id'] ?? '') == $loc['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($loc['name']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <!-- STOCK -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Stock <span class="text-danger">*</span></label>
                    <input type="number" name="stock" class="form-control" min="0"
                           placeholder="0"
                           value="<?= htmlspecialchars($_POST['stock'] ?? '0') ?>" required>
                </div>

            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-success w-100">
                    <i class="bi bi-check-lg"></i> Guardar Producto
                </button>
            </div>

        </form>
    </div>

</div>
</div>

<?php include('../includes/footer.php'); ?>