<?php
session_start();
include('../db_connection.php');

// Only allow admins
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../authentication/login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id_to_elevate'])) {
    $elevate_user_id = $_POST['user_id_to_elevate'];

    // Elevate the user to admin
    $elevateQuery = "UPDATE Users SET role = 'admin' WHERE id = :user_id";
    $elevateStmt = $conn->prepare($elevateQuery);
    $elevateStmt->execute([':user_id' => $elevate_user_id]);

    // Redirect to the elevated user's profile
    header('Location: ../profile.php?id=' . $elevate_user_id);
    exit();
} else {
    // Invalid access
    header('Location: ../profile.php');
    exit();
}
?>