<?php
session_start();
include('../db_connection.php');

// Use the logged-in user's ID
$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM Notifications WHERE user_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($query);
$stmt->execute([$user_id]);

$notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode(['notifications' => $notifications]);
?>