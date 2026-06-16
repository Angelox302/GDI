<?php

require_once __DIR__ . '/../config/Database.php';

/**
 * Clase Producto
 * -------------------------------------------------
 * Operaciones básicas sobre la tabla `products` usando PDO.
 * -------------------------------------------------
 */
class Producto {

    private PDO $pdo;

    public function __construct() {
        $db        = new Database();
        $this->pdo = $db->conectar();
    }

    /**
     * Obtiene todos los productos activos con sus relaciones.
     * @return array Lista de productos
     */
    public function obtenerTodos(): array {
        try {
            $sql = "SELECT p.*, c.name AS categoria, b.name AS marca,
                           l.name AS ubicacion, u.f_name AS creado_por
                    FROM products p
                    LEFT JOIN categories c ON p.category_id = c.id
                    LEFT JOIN brands     b ON p.brand_id    = b.id
                    LEFT JOIN locations  l ON p.location_id = l.id
                    LEFT JOIN users      u ON p.user_id     = u.id
                    WHERE p.is_active = 1
                    ORDER BY p.created_at DESC";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();

        } catch (PDOException $e) {
            error_log("Error al obtener productos: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtiene un producto por su ID.
     * @param int $id
     * @return array|null El producto o null si no existe
     */
    public function obtenerPorId(int $id): ?array {
        try {
            $sql  = "SELECT * FROM products WHERE id = :id AND is_active = 1";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            $resultado = $stmt->fetch();
            return $resultado !== false ? $resultado : null;

        } catch (PDOException $e) {
            error_log("Error al obtener producto: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Actualiza el stock de un producto.
     * Se usa al registrar un movimiento de inventario.
     *
     * @param int    $id          ID del producto
     * @param int    $cantidad    Cantidad a sumar o restar
     * @param string $tipo        'Entrada', 'Salida' o 'Devolucion'
     * @return bool true si se actualizó correctamente
     */
    public function actualizarStock(int $id, int $cantidad, string $tipo): bool {
        try {
            // Determinamos si sumamos o restamos según el tipo
            if ($tipo === 'Entrada' || $tipo === 'Devolucion') {
                $sql = "UPDATE products SET stock = stock + :cantidad WHERE id = :id";
            } else {
                // Salida: restamos, pero no dejamos stock negativo
                $sql = "UPDATE products SET stock = GREATEST(0, stock - :cantidad) WHERE id = :id";
            }

            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':cantidad', $cantidad, PDO::PARAM_INT);
            $stmt->bindParam(':id',       $id,       PDO::PARAM_INT);
            $stmt->execute();

            return true;

        } catch (PDOException $e) {
            error_log("Error al actualizar stock: " . $e->getMessage());
            return false;
        }
    }
}
