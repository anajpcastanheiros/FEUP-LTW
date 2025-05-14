<?php
session_start();

// Redirect to login if not authenticated
if (!isset($_SESSION['user_id'])) {
    header("Location: ../authentication/login.php");
    exit();
}

include('../db_connection.php');

$user_id = $_SESSION['user_id'];

// 1) Fetch your contacts for the left‐hand inbox
$stmt = $conn->prepare("
    SELECT DISTINCT u.id, u.name, u.profile_picture
    FROM Users u
    JOIN Messages m 
      ON (u.id = m.sender_id OR u.id = m.receiver_id)
    WHERE (m.sender_id = :uid OR m.receiver_id = :uid)
      AND u.id != :uid
");
$stmt->execute(['uid' => $user_id]);
$contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 2) Determine if we're viewing a particular chat
$other_user_id = isset($_GET['user']) ? intval($_GET['user']) : null;
$other_name   = '';
$messages     = [];

if ($other_user_id) {
    // 2a) Handle new message submissions
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['content'])) {
        $content = trim($_POST['content']);
        $insert = $conn->prepare("
            INSERT INTO Messages (sender_id, receiver_id, content) 
            VALUES (:s, :r, :c)
        ");
        $insert->execute([
            's' => $user_id,
            'r' => $other_user_id,
            'c' => $content
        ]);
        // reload to show the new message
        header("Location: messages.php?user={$other_user_id}");
        exit();
    }

    // 2b) Pull the other user's name (for the chat header)
    $nq = $conn->prepare("SELECT name FROM Users WHERE id = :oid");
    $nq->execute(['oid' => $other_user_id]);
    $row = $nq->fetch(PDO::FETCH_ASSOC);
    $other_name = $row ? $row['name'] : 'Unknown';

    // 2c) Fetch the back–and–forth messages
    $mq = $conn->prepare("
        SELECT * FROM Messages
        WHERE (sender_id = :me AND receiver_id = :other)
           OR (sender_id = :other AND receiver_id = :me)
        ORDER BY sent_at ASC
    ");
    $mq->execute([
        'me'    => $user_id,
        'other' => $other_user_id
    ]);
    $messages = $mq->fetchAll(PDO::FETCH_ASSOC);
}

$user_param = isset($_GET['user']) ? $_GET['user'] : null;
$other_user_id = is_numeric($user_param) ? intval($user_param) : null;

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Messages</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- your CSS -->
  <link rel="stylesheet" href="../../styles/chat.css">
  <link rel="stylesheet" href="../../styles/header.css">
  <link rel="stylesheet" href="../../styles/footer.css">

  <!-- fonts & icons -->
  <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

  <!-- site header/nav -->
  <?php include('../../includes/header2.php'); ?>

  <hr class="messages-separator">
  
  <div class="site-content">

    <!-- LEFT SIDEBAR: Inbox -->
    <div class="inbox-container">
      <div class="inbox-header">Inbox</div>
      <ul class="chat-list">
        <li>
          <a href="messages.php?user=notifications">
            <img src="../images/bell.png" width="40" height="40" alt="Notifications">
          </a>
        </li>
        <?php foreach ($contacts as $c): ?>
          <li>
            <a href="messages.php?user=<?= $c['id'] ?>">
              <img
                src="../images/<?= htmlspecialchars($c['profile_picture'])?>"
                width="40" height="40" alt="Profile">
              <?= htmlspecialchars($c['name']) ?>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>

    <!-- RIGHT MAIN AREA: Chat Window or Placeholder -->
    <div class="main-content">
      <?php if ($user_param === 'notifications'): ?>
        <div class="chat-header">Notifications</div>
        <div class="chat-window">
          <div id="notifications-chat-window"></div>
        </div>
        <script src="../../scripts/display_notifications.js"></script>
        <script>
          fetch('get_notifications.php')
            .then(response => response.json())
            .then(data => {
              const container = document.getElementById('notifications-chat-window');
              if (data.notifications) {
                data.notifications.forEach(n => {
                  const div = document.createElement('div');
                  div.className = 'notification' + (n.is_read ? ' read' : '');
                  div.setAttribute('data-id', n.id); // <-- Add this line!
                  div.innerHTML = `
                    <p>${n.message}</p>
                    ${!n.is_read ? `<button class="read-btn" onclick="markAsRead(${n.id})">Mark as Read</button>` : ''}
                  `;
                  container.appendChild(div);
                });
              }
            });
        </script>
      <?php elseif ($other_user_id): ?>
        <!-- Your chat window code here -->
        <div class="chat-header">
            Conversation with <?= htmlspecialchars($other_name) ?>
            <button type="button" class="info-button" aria-label="Chat info" onclick="window.location.href='chat_info.php?user=<?= $other_user_id ?>'">
                <i class="fa fa-info-circle"></i>
            </button>
        </div>
        <div class="chat-window">
          <?php foreach ($messages as $m): ?>
            <div class="message <?= $m['sender_id'] == $user_id ? 'sent' : 'received' ?>">
              <p><?= htmlspecialchars($m['content']) ?></p>
              <span><?= htmlspecialchars($m['sent_at']) ?></span>
            </div>
          <?php endforeach; ?>
        </div>
        <form
          method="POST"
          class="chat-form"
          action="messages.php?user=<?= $other_user_id ?>">
          <input
            type="text"
            name="content"
            placeholder="Type a message…"
            required>
          <button type="submit">Send</button>
        </form>
      <?php else: ?>
        <p style="padding: 20px; color:#555;">
          Select a contact to start chatting!
        </p>
      <?php endif; ?>
  </div>

  </div>

  <!-- site footer -->
  <?php include('../../includes/footer.php'); ?>

  <!-- your JS -->
  <script src="../../scripts/drawer.js"></script>
  <script src="../../scripts/fade-images.js"></script>
  <script src="../../scripts/filters.js"></script>
  <script src="../../scripts/display_notifications.js"></script>
</body>
</html>
