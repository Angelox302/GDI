<?php
include('../includes/auth.php');
allowRoles(['admin', 'gestor']);
include('../config/db.php');

// Cargamos la clase Log
require_once '../classes/Log.php';

$titulo = "Editar Producto";
$error  = '';

$id = intval($_GET['id'] ?? 0);

// Traer producto
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ? AND is_active = 1");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$product) {
    header("Location: index.php");
    exit();
}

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

    if ($name === '' || $category_id === 0 || $brand_id === 0 || $location_id === 0) {
        $error = "Los campos con * son obligatorios.";
    } else {
        $stmt = $conn->prepare("
            UPDATE products
            SET name=?, description=?, category_id=?, brand_id=?, location_id=?, stock=?
            WHERE id=?
        ");
        $stmt->bind_param("ssiiiii", $name, $description, $category_id, $brand_id, $location_id, $stock, $id);
        $stmt->execute();
        $stmt->close();

        // 📋 Registramos la edición del producto
        Log::registrar('EDITAR_PRODUCTO', "Editó el producto ID {$id}: '{$name}' — nuevo stock: {$stock}.");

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
        <h3 class="mb-0"><i class="bi bi-pencil-square"></i> Editar Producto</h3>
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
                           value="<?= htmlspecialchars($_POST['name'] ?? $product['name']) ?>" required>
                </div>

                <!-- DESCRIPCIÓN -->
                <div class="col-12">
                    <label class="form-label fw-semibold">Descripción</label>
                    <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($_POST['description'] ?? $product['description'] ?? '') ?></textarea>
                </div>

                <!-- CATEGORÍA -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Categoría <span class="text-danger">*</span></label>
                    <select name="category_id" class="form-control" required>
                        <option value="">— Seleccione —</option>
                        <?php while($cat = $categories->fetch_assoc()): ?>
                            <option value="<?= $cat['id'] ?>"
                                <?= (($_POST['category_id'] ?? $product['category_id']) == $cat['id']) ? 'selected' : '' ?>>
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
                                <?= (($_POST['brand_id'] ?? $product['brand_id']) == $brand['id']) ? 'selected' : '' ?>>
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
                                <?= (($_POST['location_id'] ?? $product['location_id']) == $loc['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($loc['name']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <!-- STOCK -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Stock <span class="text-danger">*</span></label>
                    <input type="number" name="stock" class="form-control" min="0"
                           value="<?= htmlspecialchars($_POST['stock'] ?? $product['stock']) ?>" required>
                </div>

            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-warning w-100">
                    <i class="bi bi-arrow-repeat"></i> Actualizar Producto
                </button>
            </div>

        </form>
    </div>

</div>
</div>

<?php include('../includes/footer.php'); ?>