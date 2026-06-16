<?php

class Database {

    // Datos de conexión
    private string $host   = "localhost";
    private string $dbname = "inventario";
    private string $user   = "root";
    private string $pass   = "";

    // La conexión PDO (se guarda aquí)
    private ?PDO $conexion = null;

    /**
     * Retorna la conexión PDO.
     * Si ya existe, la reutiliza (patrón simple de singleton).
     */
    public function conectar(): PDO {

        if ($this->conexion === null) {

            try {
                $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4";

                $opciones = [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  // Lanza excepciones en errores
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        // Resultados como arrays asociativos
                    PDO::ATTR_EMULATE_PREPARES   => false,                   // Usar prepared statements reales
                ];

                $this->conexion = new PDO($dsn, $this->user, $this->pass, $opciones);

            } catch (PDOException $e) {
                // Guardamos el error en el log del servidor (no lo mostramos al usuario)
                error_log("Error de conexión PDO: " . $e->getMessage());

                // Mostramos SweetAlert2 — el CDN ya está cargado en header.php
                echo "
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'Something went wrong!',
                            footer: '<a href=\"#\">Why do I have this issue?</a>'
                        }).then(function() {
                            // Al cerrar la alerta, volvemos al dashboard
                            window.location.href = '/GDI/dashboard/index.php';
                        });
                    });
                </script>";
                // Detenemos la ejecución para no continuar con la conexión fallida
                exit();
            }
        }

        return $this->conexion;
    }
}
