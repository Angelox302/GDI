<?php
include('../includes/auth.php');
allowRoles(['admin']);
include('../config/db.php');

$id = intval($_GET['id'] ?? 0);

$stmt = $conn->prepare("UPDATE categories SET is_active = 0 WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

header("Location: index.php?msg=deleted");
exit();
