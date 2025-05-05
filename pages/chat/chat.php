<?php
session_start();
if (!isset($_SESSION['user_id']) || !isset($_GET['user'])) {
    header("Location: inbox.php");
    exit();
}

include('../db_connection.php');


$current_user_id = $_SESSION['user_id'];
$other_user_id = intval($_GET['user']);

// Handle new message submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['content'])) {
    $content = trim($_POST['content']);
    $stmt = $conn->prepare("INSERT INTO Messages (sender_id, receiver_id, content) VALUES (:s, :r, :c)");
    $stmt->execute(['s' => $current_user_id, 'r' => $other_user_id, 'c' => $content]);
    header("Location: chat.php?user=$other_user_id");
    exit();
}

// Fetch all messages between the users
$stmt = $conn->prepare("SELECT * FROM Messages
                        WHERE (sender_id = :me AND receiver_id = :other)
                           OR (sender_id = :other AND receiver_id = :me)
                        ORDER BY sent_at ASC");
$stmt->execute(['me' => $current_user_id, 'other' => $other_user_id]);
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Chat</title>
    <link rel="stylesheet" href="../../styles/chat.css">
</head>
<body>
    <h2>Conversation</h2>
    <div class="chat-window">
        <?php foreach ($messages as $message): ?>
            <div class="message <?= $message['sender_id'] == $current_user_id ? 'sent' : 'received' ?>">
                <p><?= htmlspecialchars($message['content']) ?></p>
                <span><?= htmlspecialchars($message['sent_at']) ?></span>
            </div>
        <?php endforeach; ?>
    </div>

    <form method="POST" class="chat-form">
        <input type="text" name="content" placeholder="Type a message..." required>
        <button type="submit">Send</button>
    </form>
</body>
</html>
