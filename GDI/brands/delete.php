<?php
include('../includes/auth.php');
allowRoles(['admin']);          // Solo admin puede eliminar marcas
include('../config/db.php');

$id = intval($_GET['id'] ?? 0);

// Borrado lógico: is_active = 0
$stmt = $conn->prepare("UPDATE brands SET is_active = 0 WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

header("Location: index.php?msg=deleted");
exit();
