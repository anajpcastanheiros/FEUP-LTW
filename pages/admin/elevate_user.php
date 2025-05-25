<?php
session_start();
include('../db_connection.php');

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../authentication/login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die('Invalid CSRF token');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id_to_elevate'])) {
    $elevate_user_id = $_POST['user_id_to_elevate'];

    $elevateQuery = "UPDATE Users SET role = 'admin' WHERE id = :user_id";
    $elevateStmt = $conn->prepare($elevateQuery);
    $elevateStmt->execute([':user_id' => $elevate_user_id]);

    header('Location: ../profile.php?id=' . $elevate_user_id);
    exit();
} else {
    header('Location: ../profile.php');
    exit();
}
?>