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
    JOIN Messages m 
      ON (u.id = m.sender_id OR u.id = m.receiver_id)
    WHERE (m.sender_id = :uid OR m.receiver_id = :uid)
      AND u.id != :uid
");
$stmt->execute(['uid' => $user_id]);
$contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);

$other_user_id = isset($_GET['user']) ? intval($_GET['user']) : null;
$other_name   = '';
$messages     = [];


// proposals

if (isset($_GET['start_chat_with'])) {
  $targetUser = intval($_GET['start_chat_with']);

  // Check if a conversation already exists
  $check = $conn->prepare("
      SELECT 1 FROM Messages 
      WHERE (sender_id = :a AND receiver_id = :b)
         OR (sender_id = :b AND receiver_id = :a)
      LIMIT 1
  ");
  $check->execute(['a' => $user_id, 'b' => $targetUser]);
  $exists = $check->fetch();

  // If no conversation exists, insert an initial message
  if (!$exists) {
      $init = $conn->prepare("
          INSERT INTO Messages (sender_id, receiver_id, content, sent_at) 
          VALUES (:a, :b, '', datetime('now'))
      ");
      $init->execute(['a' => $user_id, 'b' => $targetUser]);
  }

  // Redirect to the chat with the target user
  header("Location: messages.php?user=" . $targetUser);
  exit();
}

// Ensure contacts always exists
$contacts = [];

// Load contacts (always needed)
$contactStmt = $conn->prepare("SELECT DISTINCT u.id, u.name, u.profile_picture FROM Users u JOIN Messages m ON (u.id = m.sender_id OR u.id = m.receiver_id) WHERE (m.sender_id = :uid OR m.receiver_id = :uid) AND u.id != :uid");
$contactStmt->execute(['uid' => $user_id]);
$contacts = $contactStmt->fetchAll(PDO::FETCH_ASSOC);

$user_param = isset($_GET['user']) ? $_GET['user'] : null;
$other_user_id = is_numeric($user_param) ? intval($user_param) : null;
$other_name = '';
$messages = [];

if (isset($_POST['set_service_id'], $_POST['set_price'])) {
    $_SESSION['service_id'] = intval($_POST['set_service_id']);
    $_SESSION['price'] = floatval($_POST['set_price']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['decline_offer_id'])) {
        $messageId = intval($_POST['decline_offer_id']);
        $stmt = $conn->prepare("UPDATE Messages SET offer_status = 'declined' WHERE id = :id AND receiver_id = :uid");
        $stmt->execute(['id' => $messageId, 'uid' => $user_id]);
        header("Location: messages.php?user={$other_user_id}");
        exit();
    }

    if (isset($_POST['submit_offer']) && isset($_SESSION['service_id'])) {
      $proposed_price = floatval($_POST['offer_price']);
      $service_id = $_SESSION['service_id'];
  
      // Get current user and other user in conversation
      $user_id = $_SESSION['user_id'];
      $other_user_id = $_GET['user']; // Or however you're identifying the other user in the chat
  
      // 🔍 Get the most recent offer in this conversation
      $lastOfferStmt = $conn->prepare("
          SELECT sender_id, content 
          FROM Messages 
          WHERE (sender_id = :uid1 AND receiver_id = :uid2) 
             OR (sender_id = :uid2 AND receiver_id = :uid1)
            AND content LIKE '%\"type\":\"offer\"%' 
          ORDER BY sent_at DESC 
          LIMIT 1
      ");
      $lastOfferStmt->execute([':uid1' => $user_id, ':uid2' => $other_user_id]);
      $lastOffer = $lastOfferStmt->fetch(PDO::FETCH_ASSOC);
  
      // 🎯 Default to DB service price
      $serviceStmt = $conn->prepare("SELECT price FROM Services WHERE id = :sid");
      $serviceStmt->execute([':sid' => $service_id]);
      $serviceData = $serviceStmt->fetch();
      $original_price_db = $serviceData ? floatval($serviceData['price']) : 0.0;
  
      if ($lastOffer) {
          $lastData = json_decode($lastOffer['content'], true);
          $lastProposed = $lastData['proposed_price'] ?? $original_price_db;
          $original_price = $lastProposed;
      } else {
          $original_price = $original_price_db;
      }
  
      // 🧱 Build the new offer
      $content = json_encode([
          'type' => 'offer',
          'service_id' => $service_id,
          'original_price' => $original_price,
          'proposed_price' => $proposed_price
      ]);
  
      // 💾 Save the message
      $stmt = $conn->prepare("
          INSERT INTO Messages (sender_id, receiver_id, content, sent_at)
          VALUES (:sid, :rid, :content, datetime('now'))
      ");
      $stmt->execute([
          ':sid' => $user_id,
          ':rid' => $other_user_id,
          ':content' => $content
      ]);
  
      // 📦 Update session for user's last proposed price
      $_SESSION['price'] = $proposed_price;
  
      header("Location: messages.php?user=$other_user_id");
      exit();
  }
}


//end

if ($other_user_id) {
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
        header("Location: messages.php?user={$other_user_id}");
        exit();
    }

    $nq = $conn->prepare("SELECT name FROM Users WHERE id = :oid");
    $nq->execute(['oid' => $other_user_id]);
    $row = $nq->fetch(PDO::FETCH_ASSOC);
    $other_name = $row ? $row['name'] : 'Unknown';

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


  <link rel="stylesheet" href="../../styles/main.css">
</head>
<body>

  <?php include('../../includes/header2.php'); ?>

  <hr class="messages-separator">
  
  <div class="site-content">

    <div class="inbox-container">
      <div class="inbox-header">Inbox</div>
      <ul class="chat-list">
        <li>
          <a href="messages.php?user=notifications" class="notifications-icon">
            <i class="fa-regular fa-bell fa-xl"></i>
            <span>Notifications</span>
          </a>
        </li>
        <?php foreach ($contacts as $c): ?>
          <li>
            <a href="messages.php?user=<?= $c['id'] ?>">
              <img
                src="../../images/<?= htmlspecialchars($c['profile_picture']) ?>"
                width="40" height="40">
              <span class="contact-name"><?= htmlspecialchars($c['name']) ?></span>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>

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
                  div.setAttribute('data-id', n.id);
                  div.innerHTML = `
                    <p>${n.message}</p>
                    <div class="notification-actions">
                      ${n.type === 'order_completed' && n.canLeaveReview ? `<button class="review-btn" onclick="leaveReview(${n.id}, ${n.order_id}, this)">Leave a Review</button>` : ''}
                      ${!n.is_read ? `<button class="read-btn" onclick="markAsRead(${n.id})">Mark as Read</button>` : ''}
                    </div>
                  `;
                  container.appendChild(div);
                });
              }
            });
        </script>
      <?php elseif ($other_user_id): ?>
      <div class="chat-header">
        Conversation with <?= htmlspecialchars($other_name) ?>
        <button type="button" class="info-button" onclick="window.location.href='chat_info.php?user=<?= $other_user_id ?>'">
          <i class="fa fa-info-circle"></i>
        </button>
      </div>
      <div class="chat-window" id="messages-chat-window">
      <?php foreach ($messages as $m): 
          $data = json_decode($m['content'], true);
          $is_offer = is_array($data) && isset($data['type']) && $data['type'] === 'offer';
          $is_declined = ($m['offer_status'] ?? '') === 'declined';
          $sentByMe = ($m['sender_id'] == $user_id);
          $alignment = $sentByMe ? 'sent' : 'received';
      ?>
      <div class="message <?= $alignment ?>">
        <?php if ($is_offer): ?>
          <div class="offer-box <?= $is_declined ? 'declined' : '' ?>">
            <div class="offer-line">
              <span class="original-price">€<?= number_format($data['original_price'], 2) ?></span>
              <span class="proposed-price">€<?= number_format($data['proposed_price'], 2) ?></span>
            </div>
            <?php if ($is_declined): ?>
              <!-- Offer was declined -->
              <div class="offer-status">Offer Refused</div>
              <?php if (!$sentByMe): ?>
                <!-- I declined their offer, so I can counter -->
                <button type="button" class="btn-counter" 
                  onclick="prepareCounterOffer(<?= htmlspecialchars($data['service_id']) ?>, <?= htmlspecialchars($data['proposed_price']) ?>)">
                  Propose New Price
                </button>
              <?php endif; ?>
            <?php else: ?>
              <!-- Offer is active (not declined) -->
              <?php if (!$sentByMe): ?>
                <!-- Received offer: show accept/decline/counter -->
                <div class="offer-actions">
                  <a href="/pages/checkout.php?id=<?= htmlspecialchars($data['service_id']) ?>&offer=<?= htmlspecialchars($data['proposed_price']) ?>" class="btn-accept">Accept</a>
                  <button type="button" class="btn-outline"
                    onclick="submitDecline(<?= $m['id'] ?>)">
                    Refuse
                  </button>
                  <button type="button" class="btn-outline"
                    onclick="prepareCounterOffer(<?= htmlspecialchars($data['service_id']) ?>, <?= htmlspecialchars($data['proposed_price']) ?>)">
                    Propose New Price
                  </button>
                </div>
              <?php endif; ?>
              <!-- If sentByMe (my own offer), no action buttons -->
            <?php endif; ?>
          </div>
        <?php elseif (trim($m['content']) !== ''): ?>
          <!-- regular text message -->
          <p><?= htmlspecialchars($m['content']) ?></p>
        <?php endif; ?>
        <span class="timestamp"><?= htmlspecialchars($m['sent_at']) ?></span>
      </div>
      <?php endforeach; ?>
    </div>

    <form method="POST" class="chat-form" style="margin-top: 10px; display:none;" id="offer-box" action="messages.php?user=<?= $other_user_id ?>">
      <input type="hidden" id="offerServiceId" name="set_service_id">
      <input type="hidden" id="offerPrevPrice" name="set_price">
      <label style="font-weight: bold;">Your Offer (€):</label>
      <input type="number" name="offer_price" step="0.01" min="1" required>
      <button type="submit" name="submit_offer" class="button">Submit Offer</button>
    </form>
    <form method="POST" class="chat-form" action="messages.php?user=<?= $other_user_id ?>">
      <input type="text" name="content" placeholder="Type a message…" required>
      <button type="submit" class="button" >Send</button>
      <button type="button" onclick="handleOfferClick()" class="button">Make an Offer</button>
    </form>

    <?php else: ?>
      <p style="padding: 20px; color:#555;">Select a contact to start chatting!</p>
    <?php endif; ?>
  </div>
</div>
  <?php include('../../includes/review_modal.php'); ?>

  <?php include('../../includes/footer.php'); ?>
  <script>
    function handleOfferClick() {
      const serviceId = <?= isset($_SESSION['service_id']) ? $_SESSION['service_id'] : 'null' ?>;
      const price = <?= isset($_SESSION['price']) ? $_SESSION['price'] : 'null' ?>;
      if (serviceId && price) {
        document.getElementById('offer-box').style.display = 'flex';
      } else {
        document.getElementById('offer-warning').style.display = 'block';
        setTimeout(() => document.getElementById('offer-warning').style.display = 'none', 3000);
      }
    }

    function prepareCounterOffer(serviceId, prevPrice) {
      document.getElementById('offer-box').style.display = 'flex';
      document.getElementById('offerServiceId').value = serviceId;
      document.getElementById('offerPrevPrice').value = prevPrice;
      document.querySelector('#offer-box input[name="offer_price"]').focus();
    }

    function submitDecline(messageId) {
      const form = document.createElement('form');
      form.method = 'POST';
      form.action = ''; // Submit to same page

      const input = document.createElement('input');
      input.type = 'hidden';
      input.name = 'decline_offer_id';
      input.value = messageId;

      form.appendChild(input);
      document.body.appendChild(form);
      form.submit();
    }

    document.addEventListener('DOMContentLoaded', function() {
      const chatWindow = document.getElementById('messages-chat-window');
      if (chatWindow) {
        chatWindow.scrollTop = chatWindow.scrollHeight;
      }
    });
  </script>
  <script src="../../scripts/drawer.js"></script>
  <script src="../../scripts/fade-images.js"></script>
  <script src="../../scripts/filters.js"></script>
  <script src="../../scripts/display_notifications.js"></script>
</body>
</html>