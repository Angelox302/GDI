<?php
include('../includes/auth.php');
allowRoles(['admin']);
include('../config/db.php');

// Cargamos la clase Log
require_once '../classes/Log.php';

$id = intval($_GET['id'] ?? 0);

// Obtenemos el nombre del producto antes de eliminarlo (para el log)
$stmt_nombre = $conn->prepare("SELECT name FROM products WHERE id = ?");
$stmt_nombre->bind_param("i", $id);
$stmt_nombre->execute();
$resultado = $stmt_nombre->get_result()->fetch_assoc();
$nombre_producto = $resultado['name'] ?? "ID {$id}";
$stmt_nombre->close();

// Hacemos el "soft delete" (no eliminamos físicamente)
$stmt = $conn->prepare("UPDATE products SET is_active = 0 WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

// 📋 Registramos la eliminación
Log::registrar('ELIMINAR_PRODUCTO', "Eliminó el producto '{$nombre_producto}' (ID: {$id}).");

header("Location: index.php?msg=deleted");
exit();