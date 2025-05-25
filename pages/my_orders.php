<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: authentication/login.php");
    exit();
}

include('../includes/header2.php');
$db = new PDO('sqlite:../database/data.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$user_id = $_SESSION['user_id'];
$stmt_orders = $db->prepare("
    SELECT s.* FROM Services s
    JOIN Orders o ON s.id = o.service_id
    WHERE o.client_id = :user_id AND o.order_status IN ('Pending', 'Completed')
");
$stmt_orders->execute(['user_id' => $user_id]);
$bought_services = $stmt_orders->fetchAll(PDO::FETCH_ASSOC);

$stmt_pending = $db->prepare("
    SELECT s.*, o.order_status,
           COALESCE(r.avg_rating, 0) AS avg_rating,
           COALESCE(r.review_count, 0) AS review_count
    FROM Services s
    JOIN Orders o ON s.id = o.service_id
    LEFT JOIN (
        SELECT o.service_id,
               COUNT(*) AS review_count,
               AVG(r.rating * 1.0) AS avg_rating
        FROM Reviews r
        JOIN Orders o ON r.order_id = o.id
        GROUP BY o.service_id
    ) r ON s.id = r.service_id
    WHERE o.client_id = :user_id AND o.order_status = 'Pending'
");

$stmt_pending->execute(['user_id' => $user_id]);
$current_orders = $stmt_pending->fetchAll(PDO::FETCH_ASSOC);

$stmt_completed = $db->prepare("
    SELECT s.*, o.order_status,
           COALESCE(r.avg_rating, 0) AS avg_rating,
           COALESCE(r.review_count, 0) AS review_count
    FROM Services s
    JOIN Orders o ON s.id = o.service_id
    LEFT JOIN (
        SELECT o.service_id,
               COUNT(*) AS review_count,
               AVG(r.rating * 1.0) AS avg_rating
        FROM Reviews r
        JOIN Orders o ON r.order_id = o.id
        GROUP BY o.service_id
    ) r ON s.id = r.service_id
    WHERE o.client_id = :user_id AND o.order_status = 'Completed'
");

$stmt_completed->execute(['user_id' => $user_id]);
$completed_orders = $stmt_completed->fetchAll(PDO::FETCH_ASSOC);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Bought Orders</title>
    <link rel="stylesheet" href="../styles/services.css">
    <link rel="stylesheet" href="../styles/main.css">
        <style>
        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

    </style>

</head>
<body>
    <section class="services">
            <h1>My Orders</h1>
            <div class="tabs">
                <button class="tab-button active" onclick="showTab('current-orders')">Current Orders</button>
                <button class="tab-button" onclick="showTab('completed-orders')">Completed Orders</button>
            </div>

            <div class="tab-content active" id="current-orders">
                <h2>Current Orders</h2>
                <div class="services-grid">
                    <?php if (count($current_orders) === 0): ?>
                        <p>You don’t have any current orders.</p>
                    <?php endif; ?>
                    <?php foreach ($current_orders as $service): ?>
                        <a href="service_exp.php?id=<?= $service['id'] ?>" class="service-link">
                            <div class="service-card">
                                <div class="service-card-header">
                                    <div class="service-title">
                                        <span class="title-text"><?= htmlspecialchars($service['title']) ?></span>
                                    </div>
                                    <p class="rating">⭐ <?= htmlspecialchars(number_format($service['avg_rating'], 1)) ?> (<?= htmlspecialchars($service['review_count']) ?>)</p>
                                </div>
                                <div class="service-card-middle">
                                    <img src="../images/<?= htmlspecialchars($service['media_url']) ?>" alt="<?= htmlspecialchars($service['title']) ?>">
                                    <div class="description">
                                        <p><?= htmlspecialchars($service['description']) ?></p>
                                        <?php $skills_array = explode(",", $service['skills'] ?? ''); ?>
                                        <ul class="skills-list">
                                            <?php foreach ($skills_array as $skill): ?>
                                                <li><?= htmlspecialchars(trim($skill)) ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                </div>
                                <div class="service-card-price">
                                    <p class="price">From €<?= htmlspecialchars($service['price']) ?></p>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="tab-content" id="completed-orders">
                <h2>Completed Orders</h2>
                <div class="services-grid">
                    <?php if (count($completed_orders) === 0): ?>
                        <p>You don’t have any completed orders.</p>
                    <?php endif; ?>
                    <?php foreach ($completed_orders as $service): ?>
                        <a href="service_exp.php?id=<?= $service['id'] ?>" class="service-link">
                            <div class="service-card">
                                <div class="service-card-header">
                                    <div class="service-title">
                                        <span class="title-text"><?= htmlspecialchars($service['title']) ?></span>
                                    </div>
                                    <p class="rating">⭐ <?= htmlspecialchars(number_format($service['avg_rating'], 1)) ?> (<?= htmlspecialchars($service['review_count']) ?>)</p>
                                </div>
                                <div class="service-card-middle">
                                    <img src="../images/<?= htmlspecialchars($service['media_url']) ?>" alt="<?= htmlspecialchars($service['title']) ?>">
                                    <div class="description">
                                        <p><?= htmlspecialchars($service['description']) ?></p>
                                        <?php $skills_array = explode(",", $service['skills'] ?? ''); ?>
                                        <ul class="skills-list">
                                            <?php foreach ($skills_array as $skill): ?>
                                                <li><?= htmlspecialchars(trim($skill)) ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                </div>
                                <div class="service-card-price">
                                    <p class="price">From €<?= htmlspecialchars($service['price']) ?></p>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

    <script>
        function showTab(tab) {
            const tabs = document.querySelectorAll('.tab-content');
            tabs.forEach(tabContent => tabContent.classList.remove('active'));

            const buttons = document.querySelectorAll('.tab-button');
            buttons.forEach(button => {
                button.classList.remove('active');
                button.classList.add('inactive');
            });

            document.getElementById(tab).classList.add('active');
            const activeButton = document.querySelector(`[onclick="showTab('${tab}')"]`);
            activeButton.classList.add('active');
            activeButton.classList.remove('inactive');
        }
    </script>
</body>
</html>
