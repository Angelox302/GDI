<?php

require_once __DIR__ . '/../config/Database.php';

/**
 * Clase Log
 * -------------------------------------------------
 * Registra acciones del sistema en la tabla audit_logs.
 * Uso simple: Log::registrar("accion", "descripcion");
 * -------------------------------------------------
 */
class Log {

    // Conexión PDO (se comparte entre todos los métodos)
    private static ?PDO $pdo = null;

    /**
     * Inicializa la conexión PDO si aún no existe.
     */
    private static function conectar(): void {
        if (self::$pdo === null) {
            $db = new Database();
            self::$pdo = $db->conectar();
        }
    }

    /**
     * Registra una acción en la tabla audit_logs.
     *
     * @param string $accion      Acción realizada (ej: "LOGIN", "CREAR_PRODUCTO")
     * @param string $descripcion Descripción detallada (ej: "Creó el producto 'Ratón'")
     */
    public static function registrar(string $accion, string $descripcion = ''): void {

        try {
            self::conectar();

            // Tomamos datos del usuario de la sesión (si existe)
            $user_id   = $_SESSION['user_id']   ?? null;
            $user_name = $_SESSION['user_name'] ?? 'Sistema';

            $sql = "INSERT INTO audit_logs (user_id, user_name, action, description)
                    VALUES (:user_id, :user_name, :action, :description)";

            $stmt = self::$pdo->prepare($sql);

            $stmt->bindParam(':user_id',     $user_id,     PDO::PARAM_INT);
            $stmt->bindParam(':user_name',   $user_name,   PDO::PARAM_STR);
            $stmt->bindParam(':action',      $accion,      PDO::PARAM_STR);
            $stmt->bindParam(':description', $descripcion, PDO::PARAM_STR);

            $stmt->execute();

        } catch (PDOException $e) {
            // Si el log falla, NO rompemos el sistema — solo lo ignoramos
            // En un proyecto real se podría guardar en un archivo de texto
            error_log("Error al guardar log: " . $e->getMessage());
        }
    }

    /**
     * Obtiene todos los logs para mostrar en la interfaz.
     * Se puede filtrar por acción o por usuario.
     *
     * @param string $filtro_accion   Filtrar por tipo de acción (opcional)
     * @param string $filtro_usuario  Filtrar por nombre de usuario (opcional)
     * @return array Lista de logs
     */
    public static function obtenerTodos(string $filtro_accion = '', string $filtro_usuario = ''): array {

        try {
            self::conectar();

            // Construimos la consulta con filtros opcionales
            $sql    = "SELECT * FROM audit_logs WHERE 1=1";
            $params = [];

            if ($filtro_accion !== '') {
                $sql .= " AND action = :accion";
                $params[':accion'] = $filtro_accion;
            }

            if ($filtro_usuario !== '') {
                $sql .= " AND user_name LIKE :usuario";
                $params[':usuario'] = "%" . $filtro_usuario . "%";
            }

            $sql .= " ORDER BY created_at DESC";

            $stmt = self::$pdo->prepare($sql);
            $stmt->execute($params);

            return $stmt->fetchAll();

        } catch (PDOException $e) {
            error_log("Error al obtener logs: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtiene los tipos de acciones distintas que existen en los logs.
     * Útil para llenar el filtro del select en la interfaz.
     *
     * @return array Lista de acciones únicas
     */
    public static function obtenerAcciones(): array {

        try {
            self::conectar();

            $stmt = self::$pdo->query("SELECT DISTINCT action FROM audit_logs ORDER BY action");
            return $stmt->fetchAll(PDO::FETCH_COLUMN);

        } catch (PDOException $e) {
            error_log("Error al obtener acciones: " . $e->getMessage());
            return [];
        }
    }
}
