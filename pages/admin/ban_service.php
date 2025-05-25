<?php
include('../db_connection.php');
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../homepage.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die('Invalid CSRF token');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['service_id'])) {
    $service_id = intval($_POST['service_id']);

    $stmt = $conn->prepare("SELECT user_id, title FROM Services WHERE id = ?");
    $stmt->execute([$service_id]);
    $service = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$service) {
        header('Location: ../pages/services.php');
        exit();
    }

    $owner_id = $service['user_id'];
    $service_title = htmlspecialchars($service['title']);

    $message = "Your service \"$service_title\" has been removed by the administrators due to violation of the platform policies.";

    $stmt = $conn->prepare("INSERT INTO Notifications (user_id, type, message, is_read, created_at) VALUES (?, 'ban', ?, 0, CURRENT_TIMESTAMP)");
    $stmt->execute([$owner_id, $message]);

    $stmt = $conn->prepare("DELETE FROM Services WHERE id = ?");
    $stmt->execute([$service_id]);

    header('Location: ../services.php');
    exit();
}

header('Location: ../homepage.php');
exit();
?>
