<?php
include('../db_connection.php');
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../homepage.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['service_id'])) {
    $service_id = intval($_POST['service_id']);

    // Get service info including owner user_id and title
    $stmt = $conn->prepare("SELECT user_id, title FROM Services WHERE id = ?");
    $stmt->execute([$service_id]);
    $service = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$service) {
        // Service does not exist, redirect or error
        header('Location: ../pages/services.php');
        exit();
    }

    $owner_id = $service['user_id'];
    $service_title = htmlspecialchars($service['title']);

    // Prepare notification message
    $message = "Your service \"$service_title\" has been removed by the administrators due to violation of the platform policies.";

    // Insert notification to the service owner
    $stmt = $conn->prepare("INSERT INTO Notifications (user_id, type, message, is_read, created_at) VALUES (?, 'ban', ?, 0, CURRENT_TIMESTAMP)");
    $stmt->execute([$owner_id, $message]);

    // Delete the service
    $stmt = $conn->prepare("DELETE FROM Services WHERE id = ?");
    $stmt->execute([$service_id]);

    // Redirect to services listing or admin page
    header('Location: ../services.php');
    exit();
}

// If invalid access, redirect home
header('Location: ../homepage.php');
exit();
?>
