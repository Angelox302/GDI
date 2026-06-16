<?php
include('../includes/auth.php');
allowRoles(['admin', 'gestor']);
include('../config/db.php');

// Clases que usamos en este archivo
require_once '../classes/Log.php';
require_once '../classes/Producto.php';

$titulo = "Registrar Movimiento";
$error  = '';
$exito  = '';

// Traemos los productos activos para el select
$result_productos = $conn->query("SELECT id, name, stock FROM products WHERE is_active = 1 ORDER BY name");

// Traemos los tipos de operación (Entrada, Salida, Devolución)
$result_tipos = $conn->query("SELECT id, name FROM operation_types ORDER BY id");

// ── PROCESAMOS EL FORMULARIO ────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $product_id       = intval($_POST['product_id']       ?? 0);
    $operation_type_id = intval($_POST['operation_type_id'] ?? 0);
    $quantity         = intval($_POST['quantity']         ?? 0);
    $notes            = trim($_POST['notes']              ?? '');
    $user_id          = $_SESSION['user_id'];

    // Validaciones básicas
    if ($product_id === 0 || $operation_type_id === 0 || $quantity <= 0) {
        $error = "Todos los campos con * son obligatorios y la cantidad debe ser mayor a 0.";
    } else {

        try {
            // 1. Obtenemos el stock actual del producto
            $stmt_stock = $conn->prepare("SELECT name, stock FROM products WHERE id = ?");
            $stmt_stock->bind_param("i", $product_id);
            $stmt_stock->execute();
            $producto_actual = $stmt_stock->get_result()->fetch_assoc();
            $stmt_stock->close();

            if (!$producto_actual) {
                $error = "El producto seleccionado no existe.";
            } else {
                $stock_antes = intval($producto_actual['stock']);

                // 2. Obtenemos el tipo de operación (para saber si suma o resta)
                $stmt_tipo = $conn->prepare("SELECT name FROM operation_types WHERE id = ?");
                $stmt_tipo->bind_param("i", $operation_type_id);
                $stmt_tipo->execute();
                $tipo_op = $stmt_tipo->get_result()->fetch_assoc();
                $stmt_tipo->close();

                $nombre_tipo = $tipo_op['name']; // "Entrada", "Salida" o "Devolucion"

                // 3. Calculamos el stock nuevo
                if ($nombre_tipo === 'Salida') {
                    if ($quantity > $stock_antes) {
                        $error = "No hay suficiente stock. Stock actual: {$stock_antes}.";
                    } else {
                        $stock_despues = $stock_antes - $quantity;
                    }
                } elseif ($nombre_tipo === 'Entrada' || $nombre_tipo === 'Devolucion') {
                    $stock_despues = $stock_antes + $quantity;
                }

                // 4. Si no hay error, insertamos el movimiento y actualizamos el stock
                if ($error === '') {

                    // Insertamos el movimiento con los stocks guardados
                    $stmt = $conn->prepare("
                        INSERT INTO movements (product_id, user_id, operation_type_id, quantity, stock_antes, stock_despues, notes, movement_date)
                        VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
                    ");
                    $stmt->bind_param("iiiiiss", $product_id, $user_id, $operation_type_id, $quantity, $stock_antes, $stock_despues, $notes);
                    $stmt->execute();
                    $stmt->close();

                    // Actualizamos el stock del producto
                    $stmt_update = $conn->prepare("UPDATE products SET stock = ? WHERE id = ?");
                    $stmt_update->bind_param("ii", $stock_despues, $product_id);
                    $stmt_update->execute();
                    $stmt_update->close();

                    // 📋 Registramos el movimiento en el log de auditoría
                    Log::registrar(
                        'MOVIMIENTO_' . strtoupper($nombre_tipo),
                        "{$nombre_tipo} de {$quantity} unidad(es) del producto '{$producto_actual['name']}'. Stock: {$stock_antes} → {$stock_despues}."
                    );

                    $exito = "Movimiento registrado correctamente. Stock actualizado: {$stock_despues} unidades.";

                    // Recargamos el select de productos (el stock cambió)
                    $result_productos = $conn->query("SELECT id, name, stock FROM products WHERE is_active = 1 ORDER BY name");
                    $result_tipos     = $conn->query("SELECT id, name FROM operation_types ORDER BY id");
                }
            }
        } catch (Exception $e) {
            $error = "Ocurrió un error al procesar el movimiento. Intenta de nuevo.";
            error_log("Error en movimiento: " . $e->getMessage());
        }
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
        <h3 class="mb-0"><i class="bi bi-arrow-left-right"></i> Registrar Movimiento</h3>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <?php echo htmlspecialchars($error); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($exito): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2"></i>
            <?php echo htmlspecialchars($exito); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm p-4" style="max-width: 650px;">

        <form method="POST">

            <div class="row g-3">

                <!-- PRODUCTO -->
                <div class="col-12">
                    <label class="form-label fw-semibold">Producto <span class="text-danger">*</span></label>
                    <select name="product_id" class="form-control" required>
                        <option value="">— Seleccione un producto —</option>
                        <?php while ($p = $result_productos->fetch_assoc()): ?>
                            <option value="<?= $p['id'] ?>"
                                <?= (($_POST['product_id'] ?? '') == $p['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p['name']) ?> (Stock actual: <?= $p['stock'] ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <!-- TIPO DE OPERACIÓN -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Tipo de operación <span class="text-danger">*</span></label>
                    <select name="operation_type_id" class="form-control" required>
                        <option value="">— Seleccione —</option>
                        <?php while ($t = $result_tipos->fetch_assoc()): ?>
                            <option value="<?= $t['id'] ?>"
                                <?= (($_POST['operation_type_id'] ?? '') == $t['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($t['name']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <!-- CANTIDAD -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Cantidad <span class="text-danger">*</span></label>
                    <input type="number" name="quantity" class="form-control" min="1"
                           placeholder="Ej: 5"
                           value="<?= htmlspecialchars($_POST['quantity'] ?? '') ?>" required>
                </div>

                <!-- OBSERVACIONES -->
                <div class="col-12">
                    <label class="form-label fw-semibold">Observaciones</label>
                    <textarea name="notes" class="form-control" rows="2"
                              placeholder="Descripción del movimiento (opcional)..."><?= htmlspecialchars($_POST['notes'] ?? '') ?></textarea>
                </div>

            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-check-lg"></i> Guardar Movimiento
                </button>
            </div>

        </form>

    </div>

    <!-- Acceso rápido al historial -->
    <div class="mt-3">
        <a href="index.php" class="btn btn-outline-secondary">
            <i class="bi bi-clock-history"></i> Ver Historial de Movimientos
        </a>
    </div>

</div>
</div>

<?php include('../includes/footer.php'); ?>
