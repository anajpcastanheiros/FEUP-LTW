<?php

include('../db_connection.php');

// Check if the notification ID is provided
if (isset($_GET['id'])) {
    $notification_id = $_GET['id'];

    // Update the notification status to "read"
    $query = "UPDATE Notifications SET is_read = 1 WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->execute([$notification_id]);

    // Return a JSON response to indicate success
    echo json_encode(['status' => 'success']);
}

?>
