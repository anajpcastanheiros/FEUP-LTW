<?php
session_start();
include('../db_connection.php');

// Only allow admins to ban
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit('Unauthorized');
}

// Get the ID of the user to ban
if (!isset($_GET['id'])) {
    exit('No user ID provided.');
}

$user_id_to_ban = intval($_GET['id']);

try {
    // Update the user's role to 'banned'
    $stmt = $conn->prepare("UPDATE Users SET role = 'banned' WHERE id = :id");
    $stmt->bindParam(':id', $user_id_to_ban);
    $stmt->execute();

    header('Location: ../homepage.php?');
    exit();
} catch (PDOException $e) {
    echo "Error banning user: " . $e->getMessage();
}
