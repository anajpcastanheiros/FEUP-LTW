<?php

include('../db_connection.php');

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_POST['user_id'];  // The user who is reporting
    $reported_user_id = $_POST['reported_user_id'];  // The user being reported

    $stmt = $conn->prepare("SELECT id, name FROM Users WHERE id IN (?, ?)");
    $stmt->execute([$user_id, $reported_user_id]);
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Assign names to variables
    $reporter_name = '';
    $reported_name = '';
    foreach ($users as $user) {
        if ($user['id'] == $user_id) $reporter_name = $user['name'];
        if ($user['id'] == $reported_user_id) $reported_name = $user['name'];
    }

    $reporter_link = "<a href='/pages/profile.php?id=$user_id'>" . htmlspecialchars($reporter_name) . " (user: $user_id)</a>";
    $reported_link = "<a href='/pages/profile.php?id=$reported_user_id'>" . htmlspecialchars($reported_name) . " (user: $reported_user_id)</a>";

    $message = "$reporter_link reported $reported_link.";
    
    // Fetch all admin users to notify them
    $query = "SELECT id FROM Users WHERE role = 'admin'";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Insert the notification for each admin
    foreach ($admins as $admin) {
        $admin_id = $admin['id'];

        // Insert the notification into the Notifications table
        $query = "INSERT INTO Notifications (user_id, type, message, is_read, created_at) 
                  VALUES (?, 'report', ?, 0, CURRENT_TIMESTAMP)";
        $stmt = $conn->prepare($query);
        $stmt->execute([$admin_id, $message]);
    }

    // Redirect back to the profile or wherever you want after the report is submitted
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit();
}

?>
