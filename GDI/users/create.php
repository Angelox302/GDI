<?php
include('../includes/auth.php');
allowRoles(['admin']);
include('../config/db.php');

$titulo = "Nuevo Usuario";
$error  = '';

// Cargar perfiles disponibles
$profiles = $conn->query("SELECT id, name FROM profiles ORDER BY name ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $f_name     = trim($_POST['f_name'] ?? '');
    $m_name     = trim($_POST['m_name'] ?? '');
    $l_name     = trim($_POST['l_name'] ?? '');
    $sl_name    = trim($_POST['sl_name'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $password   = $_POST['password'] ?? '';
    $profile_id = intval($_POST['profile_id'] ?? 0);

    // Validaciones básicas
    if ($f_name === '' || $l_name === '' || $email === '' || $password === '' || $profile_id === 0) {
        $error = "Los campos con * son obligatorios.";
    } elseif (strlen($password) < 6) {
        $error = "La contraseña debe tener al menos 6 caracteres.";
    } else {
        // Verificar que el email no exista
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "Ya existe un usuario con ese correo electrónico.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("
                INSERT INTO users (f_name, m_name, l_name, sl_name, email, password, profile_id, created_at, is_active)
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), 1)
            ");
            $stmt->bind_param("ssssssi", $f_name, $m_name, $l_name, $sl_name, $email, $hashed, $profile_id);
            $stmt->execute();
            $stmt->close();

            header("Location: index.php?msg=created");
            exit();
        }
        $check->close();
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
        <h3 class="mb-0"><i class="bi bi-person-plus"></i> Nuevo Usuario</h3>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card shadow-sm p-4" style="max-width: 700px;">
        <form method="POST">

            <div class="row g-3">

                <!-- PRIMER NOMBRE -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Primer nombre <span class="text-danger">*</span></label>
                    <input type="text" name="f_name" class="form-control"
                           placeholder="Ej: Juan"
                           value="<?= htmlspecialchars($_POST['f_name'] ?? '') ?>" required>
                </div>

                <!-- SEGUNDO NOMBRE -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Segundo nombre</label>
                    <input type="text" name="m_name" class="form-control"
                           placeholder="Opcional"
                           value="<?= htmlspecialchars($_POST['m_name'] ?? '') ?>">
                </div>

                <!-- PRIMER APELLIDO -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Primer apellido <span class="text-danger">*</span></label>
                    <input type="text" name="l_name" class="form-control"
                           placeholder="Ej: Pérez"
                           value="<?= htmlspecialchars($_POST['l_name'] ?? '') ?>" required>
                </div>

                <!-- SEGUNDO APELLIDO -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Segundo apellido</label>
                    <input type="text" name="sl_name" class="form-control"
                           placeholder="Opcional"
                           value="<?= htmlspecialchars($_POST['sl_name'] ?? '') ?>">
                </div>

                <!-- EMAIL -->
                <div class="col-12">
                    <label class="form-label fw-semibold">Correo electrónico <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control"
                           placeholder="correo@ejemplo.com"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                </div>

                <!-- CONTRASEÑA -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Contraseña <span class="text-danger">*</span></label>
                    <input type="password" name="password" class="form-control"
                           placeholder="Mínimo 6 caracteres" required>
                </div>

                <!-- PERFIL -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Perfil <span class="text-danger">*</span></label>
                    <select name="profile_id" class="form-control" required>
                        <option value="">— Seleccione —</option>
                        <?php while($p = $profiles->fetch_assoc()): ?>
                            <option value="<?= $p['id'] ?>"
                                <?= (($_POST['profile_id'] ?? '') == $p['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p['name']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

            </div><!-- /row -->

            <div class="mt-4">
                <button type="submit" class="btn btn-success w-100">
                    <i class="bi bi-check-lg"></i> Crear Usuario
                </button>
            </div>

        </form>
    </div>

</div>
</div>

<?php include('../includes/footer.php'); ?>
