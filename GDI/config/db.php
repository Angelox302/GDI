<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "inventario"; // IMPORTANTE

// PHP 8+ lanza excepciones en MySQLi por defecto.
// Con MYSQLI_REPORT_OFF desactivamos eso para manejar
// el error nosotros mismos con try/catch.
mysqli_report(MYSQLI_REPORT_OFF);

try {
    $conn = new mysqli($host, $user, $pass, $db);

    // Verificamos si hubo error de conexión
    if ($conn->connect_error) {
        throw new Exception($conn->connect_error);
    }

} catch (Exception $e) {
    // Guardamos el error técnico en el log del servidor
    error_log("Error de conexión MySQLi: " . $e->getMessage());

    // db.php se incluye ANTES que header.php, así que SweetAlert2
    // aún no está cargado. Generamos una página completa con el CDN.
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Error — GDI Inventario</title>
        <!-- SweetAlert2 embebido porque aún no se cargó el header -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>
    <body>
        <script>
            // Disparamos la alerta tan pronto carga el script
            Swal.fire({
                icon: "error",
                title: "Oops...",
                text: " <?php echo $e->getMessage(); ?>",
            }).then(function() {
                // Al cerrar la alerta, volvemos al login
                window.location.href = "/GDI/auth/login.php";
            });
        </script>
    </body>
    </html>
    <?php
    exit();
}
