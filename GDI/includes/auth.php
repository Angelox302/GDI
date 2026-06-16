<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

function allowRoles($roles) {
    if (!in_array($_SESSION['profile'], $roles)) {
        header("Location: ../dashboard/index.php");
        exit();
    }
}