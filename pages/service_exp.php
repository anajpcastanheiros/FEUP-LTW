<?php

session_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


if (!isset($_SESSION['user_id'])) {
    header('Location: authentication/login.php');
    exit();
}
$user_id = $_SESSION['user_id'];

$db = new PDO('sqlite:../database/data.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$service_id = $_GET['id'] ?? null;
if (!$service_id) {
    header("Location: services.php");
    exit;
}

$sql = "SELECT s.*, u.name AS seller_name, u.profile_picture
        FROM Services s
        JOIN Users u ON s.user_id = u.id
        WHERE s.id = :id AND u.role != 'banned'";
$stmt = $db->prepare($sql);
$stmt->execute(['id' => $service_id]);
$service = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$service) {
    header("Location: services.php");
    exit;
}


$ratingSql = "SELECT COUNT(*) AS review_count, AVG(r.rating) AS avg_rating
              FROM Reviews r
              JOIN Orders o ON r.order_id = o.id
              WHERE o.service_id = :id";
$stmtRating = $db->prepare($ratingSql);
$stmtRating->execute(['id' => $service_id]);
$stats = $stmtRating->fetch(PDO::FETCH_ASSOC);
$review_count = $stats['review_count'] ?? 0;
$average_rating = $stats['avg_rating'] ? round($stats['avg_rating'], 1) : 0;


$_SESSION['service_id'] = $service['id'];  
$_SESSION['freelancer_id'] = $service['user_id']; 
$_SESSION['client_id'] = $_SESSION['user_id'];
$_SESSION['delivery_time_days'] = $service['delivery_time_days'];

$_SESSION['service_title'] = $service['title'];
$_SESSION['price'] = $service['price'];


include("../includes/header2.php");
include('../includes/delete_service.php');

$package = 'basic';

$continueLink = "checkout.php?id=" . $service['id'] . "&package=" . $package;

/*
$checkOrdersSql = "SELECT o.id 
                   FROM Orders o
                   LEFT JOIN Reviews r ON o.id = r.order_id
                   WHERE o.service_id = :service_id
                     AND o.client_id = :user_id
                     AND o.order_status = 'Completed'
                     AND r.order_id IS NULL";
$stmtCheckOrders = $db->prepare($checkOrdersSql);
$stmtCheckOrders->execute(['service_id' => $service_id, 'user_id' => $user_id]);
$ordersWithoutReview = $stmtCheckOrders->fetchAll(PDO::FETCH_COLUMN);
*/

$reviewSql = "SELECT r.rating, r.comment, r.created_at, u.username
                FROM Reviews r
                JOIN Orders o ON r.order_id = o.id
                JOIN Users u ON o.client_id = u.id
                WHERE o.service_id = :id
                ORDER BY r.created_at DESC";
$stmtReviews = $db->prepare($reviewSql);
$stmtReviews->execute(['id' => $service_id]);
$reviews = $stmtReviews->fetchAll(PDO::FETCH_ASSOC);
?>



<link rel="stylesheet" href="../styles/services_exp.css">

<style>
  .report-button {
    background-color: #ff4d4d;
    color: white;
    border: none;
    padding: 10px 20px;
    cursor: pointer;
    font-size: 16px;
    border-radius: 5px;
    margin-top: 20px;
}

.report-button:hover {
    background-color: #e60000;
}
</style>

<section class="service-detail">
  <div class="detail-container">

    <div class="detail-left">

      <div class="service-header-left">
        <div class="service-user-info">
          <h1 class="service-title"><?= htmlspecialchars($service['title']) ?></h1>
          <div class="user-avatar">
            <img src="../images/<?= htmlspecialchars($service['profile_picture']) ?>" alt="Seller Avatar">
          </div>
          <div class="user-details">
          <a href="profile.php?id=<?= htmlspecialchars($service['user_id']) ?>"class="user-profile-link">

          <p><?= htmlspecialchars($service['seller_name']) ?></p>
          </a>
          <p>
          <?php
            $fullStars = floor($average_rating);
            $emptyStars = 5 - $fullStars;
            for ($i = 0; $i < $fullStars; $i++) {
                echo '⭐';
            }
            for ($i = 0; $i < $emptyStars; $i++) {
                echo '☆';
            }
          ?>
          <span>(<?= $review_count ?> reviews)</span>
          </p>

          </div>

        </div>
        <img src="../images/<?= htmlspecialchars($service['media_url']) ?>"
             alt="<?= htmlspecialchars($service['title']) ?>"
             class="service-image">
      </div>

      <div class="service-description">
        <h2>About My Service</h2>
        <p><?= htmlspecialchars($service['description']) ?></p>
      </div>

      <?php if (!empty(trim($service['skills']))): ?>
      <div class="service-requirements">
        <h2>Requirements</h2>
        <ul>
          <?php foreach (explode(',', $service['skills']) as $req): ?>
            <li><?= htmlspecialchars(trim($req)) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php endif; ?>

      <div class="service-comments">
        <h2>Client Reviews</h2>
        <?php
        if ($reviews):
          foreach ($reviews as $review): ?>
            <div class="review">
              <p>
                <?php for ($i = 0; $i < 5; $i++): ?>
                  <?= $i < $review['rating'] ? '⭐' : '☆' ?>
                <?php endfor; ?>
                <span>(<?= $review['rating'] ?>/5)</span>
              </p>
              <p><strong><?= htmlspecialchars($review['username']) ?></strong> wrote on <?= htmlspecialchars(date('Y-m-d', strtotime($review['created_at']))) ?>:</p>
              <p><?= htmlspecialchars($review['comment']) ?></p>
            </div>
          <?php endforeach;
        else: ?>
          <p>No reviews yet for this service.</p>
        <?php endif; ?>
      </div>

    </div>

    <aside class="detail-right">
      <div class="pricing-panel">
        <ul class="package-tabs">
          <li class="active">Basic</li>
        </ul>
        <div class="package-details">
          <div class="package-header">
            <h3>Basic Package</h3>
            <h3 class="package-price">€<?= htmlspecialchars($service['price']) ?></h3>
          </div>
          <?php if (!empty($service['summary'])): ?>
            <p class="service-summary"><em><?= htmlspecialchars($service['summary']) ?></em></p>
          <?php endif; ?>
          <p>
            <strong>Delivery:</strong> <?= $service['delivery_time_days'] ?> days &nbsp;
            <strong>Revisions:</strong> Unlimited
          </p>
          <ul class="feature-list">
            <?php foreach (explode(',', $service['skills']) as $feat): ?>
              <li><?= htmlspecialchars(trim($feat)) ?></li>
            <?php endforeach; ?>
          </ul>
          <?php if ($user_id != $service['user_id']): ?>
            <button href="<?= $continueLink ?>" class="service-button">Continue</button>
            <button href="chat/messages.php?user=<?= $service['user_id'] ?>" class="contact-button">Contact</button>
            <?php endif; ?>

            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin' && $user_id != $service['user_id']): ?>
              <form action="admin/ban_service.php" method="POST" onsubmit="return confirm('Are you sure you want to ban this service?');">
                  <input type="hidden" name="service_id" value="<?= $service['id'] ?>">
                  <button type="submit" class="report-button">Ban Service</button>
              </form>
          <?php elseif ($user_id == $service['user_id']): ?>
              <form action="../includes/delete_service.php" method="POST" onsubmit="return confirmDelete();">
                  <input type="hidden" name="delete_service" value="1">
                  <input type="hidden" name="service_id" value="<?= $service['id'] ?>">
                  <button type="submit" class="report-button">Delete Service</button>
              </form>
          <?php else: ?>
              <form action="admin/report_service.php" method="POST" onsubmit="return confirmReport();">
                  <input type="hidden" name="service_id" value="<?= $service['id'] ?>">
                  <button type="submit" class="report-button">Report Service</button>
              </form>
          <?php endif; ?>


            <script>
                function confirmDelete() {
                    return confirm('Are you sure you want to delete this service? This action cannot be undone.');
                }

                function confirmReport() {
                    return confirm('Are you sure you want to report this service?');
                }
            </script>

        </div>
      </div>
    </aside>

  </div>
</section>

<?php include("../includes/footer.php"); ?>