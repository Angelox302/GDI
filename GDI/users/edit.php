<?php
include('../includes/auth.php');
allowRoles(['admin']);
include('../config/db.php');

$titulo = "Editar Usuario";
$error  = '';

$id = intval($_GET['id'] ?? 0);

// Cargar perfiles
$profiles = $conn->query("SELECT id, name FROM profiles ORDER BY name ASC");

// Traer usuario existente
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ? AND is_active = 1");
$stmt->bind_param("i", $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $f_name     = trim($_POST['f_name'] ?? '');
    $m_name     = trim($_POST['m_name'] ?? '');
    $l_name     = trim($_POST['l_name'] ?? '');
    $sl_name    = trim($_POST['sl_name'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $profile_id = intval($_POST['profile_id'] ?? 0);
    $password   = $_POST['password'] ?? '';

    if ($f_name === '' || $l_name === '' || $email === '' || $profile_id === 0) {
        $error = "Los campos con * son obligatorios.";
    } elseif ($password !== '' && strlen($password) < 6) {
        $error = "Si cambias la contraseña debe tener al menos 6 caracteres.";
    } else {
        // Verificar email único (excluyendo al usuario actual)
        $check = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $check->bind_param("si", $email, $id);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "Ya existe otro usuario con ese correo electrónico.";
        } else {
            if ($password !== '') {
                // Actualizar con nueva contraseña
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("
                    UPDATE users
                    SET f_name=?, m_name=?, l_name=?, sl_name=?, email=?, password=?, profile_id=?
                    WHERE id=?
                ");
                $stmt->bind_param("ssssssii", $f_name, $m_name, $l_name, $sl_name, $email, $hashed, $profile_id, $id);
            } else {
                // Actualizar sin cambiar contraseña
                $stmt = $conn->prepare("
                    UPDATE users
                    SET f_name=?, m_name=?, l_name=?, sl_name=?, email=?, profile_id=?
                    WHERE id=?
                ");
                $stmt->bind_param("sssssii", $f_name, $m_name, $l_name, $sl_name, $email, $profile_id, $id);
            }

            $stmt->execute();
            $stmt->close();

            header("Location: index.php?msg=updated");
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
        <h3 class="mb-0"><i class="bi bi-pencil-square"></i> Editar Usuario</h3>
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
                           value="<?= htmlspecialchars($_POST['f_name'] ?? $user['f_name']) ?>" required>
                </div>

                <!-- SEGUNDO NOMBRE -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Segundo nombre</label>
                    <input type="text" name="m_name" class="form-control"
                           value="<?= htmlspecialchars($_POST['m_name'] ?? $user['m_name'] ?? '') ?>">
                </div>

                <!-- PRIMER APELLIDO -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Primer apellido <span class="text-danger">*</span></label>
                    <input type="text" name="l_name" class="form-control"
                           value="<?= htmlspecialchars($_POST['l_name'] ?? $user['l_name']) ?>" required>
                </div>

                <!-- SEGUNDO APELLIDO -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Segundo apellido</label>
                    <input type="text" name="sl_name" class="form-control"
                           value="<?= htmlspecialchars($_POST['sl_name'] ?? $user['sl_name'] ?? '') ?>">
                </div>

                <!-- EMAIL -->
                <div class="col-12">
                    <label class="form-label fw-semibold">Correo electrónico <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control"
                           value="<?= htmlspecialchars($_POST['email'] ?? $user['email']) ?>" required>
                </div>

                <!-- CONTRASEÑA -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nueva contraseña</label>
                    <input type="password" name="password" class="form-control"
                           placeholder="Dejar vacío para no cambiar">
                    <small class="text-muted">Solo rellena si quieres cambiar la contraseña.</small>
                </div>

                <!-- PERFIL -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Perfil <span class="text-danger">*</span></label>
                    <select name="profile_id" class="form-control" required>
                        <option value="">— Seleccione —</option>
                        <?php while($p = $profiles->fetch_assoc()): ?>
                            <option value="<?= $p['id'] ?>"
                                <?= (($_POST['profile_id'] ?? $user['profile_id']) == $p['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p['name']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

            </div><!-- /row -->

            <div class="mt-4">
                <button type="submit" class="btn btn-warning w-100">
                    <i class="bi bi-arrow-repeat"></i> Actualizar Usuario
                </button>
            </div>

        </form>
    </div>

</div>
</div>

<?php include('../includes/footer.php'); ?>
