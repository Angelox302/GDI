<?php

require_once __DIR__ . '/../config/Database.php';

/**
 * Clase Usuario
 * -------------------------------------------------
 * Operaciones básicas sobre la tabla `users` usando PDO.
 * -------------------------------------------------
 */
class Usuario {

    private PDO $pdo;

    public function __construct() {
        $db        = new Database();
        $this->pdo = $db->conectar();
    }

    /**
     * Busca un usuario por su email (para el login).
     * @param string $email
     * @return array|null Datos del usuario o null si no existe
     */
    public function buscarPorEmail(string $email): ?array {
        try {
            $sql = "SELECT u.*, p.name AS perfil
                    FROM users u
                    JOIN profiles p ON u.profile_id = p.id
                    WHERE u.email = :email AND u.is_active = 1";

            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->execute();

            $resultado = $stmt->fetch();
            return $resultado !== false ? $resultado : null;

        } catch (PDOException $e) {
            error_log("Error al buscar usuario: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Verifica si una contraseña coincide con el hash guardado.
     * @param string $password   Contraseña en texto plano (la que escribe el usuario)
     * @param string $hash       Hash guardado en la base de datos
     * @return bool
     */
    public function verificarPassword(string $password, string $hash): bool {
        return password_verify($password, $hash);
    }

    /**
     * Obtiene todos los usuarios activos con su perfil.
     * @return array
     */
    public function obtenerTodos(): array {
        try {
            $sql = "SELECT u.*, p.name AS perfil
                    FROM users u
                    JOIN profiles p ON u.profile_id = p.id
                    WHERE u.is_active = 1
                    ORDER BY u.created_at DESC";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();

        } catch (PDOException $e) {
            error_log("Error al obtener usuarios: " . $e->getMessage());
            return [];
        }
    }
}
