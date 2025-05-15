<?php
include('../db_connection.php');

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reporter_id = $_SESSION['user_id'] ?? null;  // Logged-in user reporting the service
    $service_id = $_POST['service_id'] ?? null;

    if (!$reporter_id || !$service_id) {
        // Missing data, redirect or show error
        header('Location: ../pages/services.php');
        exit();
    }

    // Get reporter name
    $stmt = $conn->prepare("SELECT name FROM Users WHERE id = ?");
    $stmt->execute([$reporter_id]);
    $reporter = $stmt->fetch(PDO::FETCH_ASSOC);

    // Get service info and seller
    $stmt = $conn->prepare("SELECT s.title, u.id AS seller_id, u.name AS seller_name FROM Services s JOIN Users u ON s.user_id = u.id WHERE s.id = ?");
    $stmt->execute([$service_id]);
    $service = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$service) {
        // Service not found
        header('Location: ../services.php');
        exit();
    }

    $reporter_name = htmlspecialchars($reporter['name']);
    $service_title = htmlspecialchars($service['title']);
    $seller_id = $service['seller_id'];
    $seller_name = htmlspecialchars($service['seller_name']);

    // Prepare links for message
    $reporter_link = "<a href='/pages/profile.php?id=$reporter_id'>$reporter_name (user: $reporter_id)</a>";
    $service_link = "<a href='/pages/service_exp.php?id=$service_id'>$service_title (service: $service_id)</a>";
    $seller_link = "<a href='/pages/profile.php?id=$seller_id'>$seller_name (user: $seller_id)</a>";

    // Message to admins
    $message = "$reporter_link reported the service $service_link by seller $seller_link.";

    // Notify all admins
    $stmt = $conn->prepare("SELECT id FROM Users WHERE role = 'admin'");
    $stmt->execute();
    $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($admins as $admin) {
        $admin_id = $admin['id'];
        $stmt = $conn->prepare("INSERT INTO Notifications (user_id, type, message, is_read, created_at) VALUES (?, 'report', ?, 0, CURRENT_TIMESTAMP)");
        $stmt->execute([$admin_id, $message]);
    }

    // Redirect back to service page or wherever you want
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit();
}
?>
