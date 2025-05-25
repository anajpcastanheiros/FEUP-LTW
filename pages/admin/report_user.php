<?php

include('../db_connection.php');


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die('Invalid CSRF token');
    }
}


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_POST['user_id'];
    $reported_user_id = $_POST['reported_user_id'];

    $stmt = $conn->prepare("SELECT id, name FROM Users WHERE id IN (?, ?)");
    $stmt->execute([$user_id, $reported_user_id]);
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $reporter_name = '';
    $reported_name = '';
    foreach ($users as $user) {
        if ($user['id'] == $user_id) $reporter_name = $user['name'];
        if ($user['id'] == $reported_user_id) $reported_name = $user['name'];
    }

    $reporter_link = "<a href='/pages/profile.php?id=$user_id'>" . htmlspecialchars($reporter_name) . " (user: $user_id)</a>";
    $reported_link = "<a href='/pages/profile.php?id=$reported_user_id'>" . htmlspecialchars($reported_name) . " (user: $reported_user_id)</a>";

    $message = "$reporter_link reported $reported_link.";
    
    $query = "SELECT id FROM Users WHERE role = 'admin'";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($admins as $admin) {
        $admin_id = $admin['id'];

        $query = "INSERT INTO Notifications (user_id, type, message, is_read, created_at) 
                  VALUES (?, 'report', ?, 0, CURRENT_TIMESTAMP)";
        $stmt = $conn->prepare($query);
        $stmt->execute([$admin_id, $message]);
    }

    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit();
}

?>
