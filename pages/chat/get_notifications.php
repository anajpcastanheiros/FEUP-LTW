<?php
session_start();
include('../db_connection.php');

$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM Notifications WHERE user_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($query);
$stmt->execute([$user_id]);

$notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($notifications as &$notification) {
    $notification['message'] = htmlspecialchars($notification['message'], ENT_QUOTES, 'UTF-8');

    $canLeaveReview = false;
    if (
        isset($notification['type']) &&
        $notification['type'] === 'order_completed' &&
        isset($notification['order_id']) &&
        !empty($notification['order_id'])
    ) {
        $stmt2 = $conn->prepare("SELECT 1 FROM Reviews WHERE order_id = ?");
        $stmt2->execute([$notification['order_id']]);
        $canLeaveReview = !$stmt2->fetchColumn();
    }
    $notification['canLeaveReview'] = $canLeaveReview;
}
unset($notification);


echo json_encode(['notifications' => $notifications]);
?>