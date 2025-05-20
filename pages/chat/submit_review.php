<?php
session_start();
header('Content-Type: application/json');
include('../db_connection.php');

$notification_id = $_POST['notification_id'] ?? null;
$rating = $_POST['rating'] ?? null;
$comment = $_POST['review'] ?? null;

$order_id = $_POST['order_id'] ?? null;

if ($notification_id) {
    $stmt = $conn->prepare("SELECT message FROM Notifications WHERE id = ?");
    $stmt->execute([$notification_id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row && preg_match('/Order\s+#(\d+)/i', $row['message'], $matches)) {
        $order_id = $matches[1];
    }
}

if (!$order_id || !$rating || !$comment) {
    echo json_encode(['success' => false, 'error' => 'Missing data or cannot find order.']);
    exit;
}

try {
    $stmt = $conn->prepare("INSERT INTO Reviews (order_id, rating, comment) VALUES (?, ?, ?)");
    $stmt->execute([$order_id, $rating, $comment]);
    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}