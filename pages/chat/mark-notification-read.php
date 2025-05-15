<?php

include('../db_connection.php');

if (isset($_GET['id'])) {
    $notification_id = $_GET['id'];

    $query = "UPDATE Notifications SET is_read = 1 WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->execute([$notification_id]);

    echo json_encode(['status' => 'success']);
}

?>
