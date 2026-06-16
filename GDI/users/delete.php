<?php
include('../includes/auth.php');
allowRoles(['admin']);
include('../config/db.php');

$id = intval($_GET['id'] ?? 0);

// Protección: no puedes desactivarte a ti mismo
if ($id === intval($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$stmt = $conn->prepare("UPDATE users SET is_active = 0 WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

header("Location: index.php?msg=deleted");
exit();
