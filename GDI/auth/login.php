<?php
session_start();
include('../config/db.php');

// Cargamos la clase Log para registrar acciones
require_once '../classes/Log.php';

include('../includes/header.php');

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($email == '' || $password == '') {
        $error = "Todos los campos son obligatorios";
    } else {

        $sql = "SELECT u.*, p.name AS profiles_name 
                FROM users u
                JOIN profiles p ON u.profile_id = p.id
                WHERE u.email = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows > 0) {

            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {

                // 🔐 Guardamos la sesión
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['user_name'] = $user['f_name'];
                $_SESSION['profile']   = $user['profiles_name'];

                // 📋 Registramos el inicio de sesión exitoso
                Log::registrar('LOGIN_OK', "El usuario '{$user['f_name']}' inició sesión correctamente.");

                header("Location: ../dashboard/index.php");
                exit();

            } else {
                // 📋 Registramos el intento fallido
                Log::registrar('LOGIN_FALLIDO', "Contraseña incorrecta para el correo: {$email}");
                $error = "Contraseña incorrecta";
            }

        } else {
            // 📋 Registramos que el correo no existe
            Log::registrar('LOGIN_FALLIDO', "Intento de acceso con correo no registrado: {$email}");
            $error = "Usuario no encontrado";
        }
    }
}
?>

<body class="login-body d-flex align-items-center justify-content-center">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">

            <div class="card login-card shadow">

                <div class="card-body text-center">

                    <div class="login-logo-circle mb-3">
                        🔐
                    </div>

                    <h4 class="mb-3 litoral-purple">Iniciar Sesión</h4>

                    <?php if ($error): ?>
                        <div class="alert alert-danger">
                            <?php echo $error; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">

                        <div class="mb-3">
                            <input type="email" name="email" class="form-control" placeholder="Correo">
                        </div>
                        <div class="mb-3">
                            <input type="password" name="password" class="form-control" placeholder="Contraseña">
                        </div>

                        <button class="btn btn-litoral w-100">
                            Entrar
                        </button>

                    </form>

                </div>

            </div>

        </div>
    </div>
</div>

<?php include('../includes/footer.php');?>