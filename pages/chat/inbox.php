<?php

session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../authentication/login.php");
    exit();
}

include('../db_connection.php');

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
    SELECT DISTINCT u.id, u.name, u.profile_picture
    FROM Users u
    JOIN Messages m ON (u.id = m.sender_id OR u.id = m.receiver_id)
    WHERE (m.sender_id = :uid OR m.receiver_id = :uid) AND u.id != :uid
");

$stmt->execute(['uid' => $user_id]);
$contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Inbox</title>
    <link rel="stylesheet" href="../../styles/chat.css">
</head>
<body>
    <h2>Your Inbox</h2>
    <ul class="chat-list">
    <?php foreach ($contacts as $contact): ?>
        <li>
            <a href="chat.php?user=<?= $contact['id'] ?>">
                <img src="../images/<?= htmlspecialchars($contact['profile_picture']) ?>" width="30">
                <?= htmlspecialchars($contact['name']) ?>
            </a>
        </li>
    <?php endforeach; ?>
    </ul>
</body>
</html>
