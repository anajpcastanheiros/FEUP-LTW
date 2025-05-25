<?php

session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../pages/authentication/login.php");
    exit();
}
include('../pages/db_connection.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'])) {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die('Invalid CSRF token');
    }
    $order_id = $_POST['order_id'];

    $stmt = $conn->prepare("UPDATE Orders SET order_status = 'Completed' WHERE id = ?");
    $stmt->execute([$order_id]);

    $stmt = $conn->prepare("SELECT client_id, service_id FROM Orders WHERE id = ?");
    $stmt->execute([$order_id]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($order) {
        $client_id = $order['client_id'];
        $service_id = $order['service_id'];

        $stmt = $conn->prepare("SELECT title FROM Services WHERE id = ?");
        $stmt->execute([$service_id]);
        $service = $stmt->fetch(PDO::FETCH_ASSOC);
        $service_title = $service ? htmlspecialchars($service['title']) : 'your service';

        $message = "Your order for \"$service_title\" has been marked as completed by the freelancer.";

        $stmt = $conn->prepare("INSERT INTO Notifications (user_id, type, message, is_read, created_at, order_id) VALUES (?, 'order_completed', ?, 0, CURRENT_TIMESTAMP, ?)");
        $stmt->execute([$client_id, $message, $order_id]);
    }
}
header('Location: ../pages/my_services.php');
exit();
?>