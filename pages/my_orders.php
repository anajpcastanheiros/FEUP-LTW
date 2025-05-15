<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: authentication/login.php");
    exit();
}

include('../includes/header2.php'); // Include your appropriate header
$db = new PDO('sqlite:../database/data.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Fetch bought services by the logged-in user
$user_id = $_SESSION['user_id'];
$stmt_orders = $db->prepare("
    SELECT s.* FROM Services s
    JOIN Orders o ON s.id = o.service_id
    WHERE o.client_id = :user_id AND o.order_status IN ('Pending', 'Completed')
");
$stmt_orders->execute(['user_id' => $user_id]);
$bought_services = $stmt_orders->fetchAll(PDO::FETCH_ASSOC);

$stmt_pending = $db->prepare("
    SELECT s.*, o.order_status
    FROM Services s
    JOIN Orders o ON s.id = o.service_id
    WHERE o.client_id = :user_id AND o.order_status = 'Pending'
");
$stmt_pending->execute(['user_id' => $user_id]);
$current_orders = $stmt_pending->fetchAll(PDO::FETCH_ASSOC);

// Fetch completed orders
$stmt_completed = $db->prepare("
    SELECT s.*, o.order_status
    FROM Services s
    JOIN Orders o ON s.id = o.service_id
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
    <style>
                /* Styling for the tabs */
        .tabs {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
        }

        .tab-button {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 160px;
            height: 40px;
            margin: 5px;
            padding: 10px 20px;
            border-radius: 10px;
            background: #f5f5f5; /* Default to inactive color */
            color: #333;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            overflow: hidden;
            transition: all 0.3s ease;
            border: 1.5px solid #ccc;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        /* Active tab styling */
        .tab-button.active {
            background-color: #0056b3;
            color: white;
            border: none; /* Remove border for active state */
        }


        /* Hover effect for tab buttons */
        .tab-button:hover {
            transform: translateY(-5px);
            background-color: #0056b3;
            color: white;
            border-color: #007bff;
        }

        /* Hide the sections by default, and only show the active section */
        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }
        .complete-btn {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: background-color 0.2s;
        }
        .complete-btn:hover {
            background-color: #0056b3;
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

            <!-- Current Orders Tab -->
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
                                    <p class="rating">⭐ 5.0 (499)</p>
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

            <!-- Completed Orders Tab -->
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
                                    <p class="rating">⭐ 5.0 (499)</p>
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
            // Hide all tabs
            const tabs = document.querySelectorAll('.tab-content');
            tabs.forEach(tabContent => tabContent.classList.remove('active'));

            // Remove active class from all tab buttons
            const buttons = document.querySelectorAll('.tab-button');
            buttons.forEach(button => {
                button.classList.remove('active');
                button.classList.add('inactive');
            });

            // Show the selected tab and add active class to the button
            document.getElementById(tab).classList.add('active');
            const activeButton = document.querySelector(`[onclick="showTab('${tab}')"]`);
            activeButton.classList.add('active');
            activeButton.classList.remove('inactive');
        }
    </script>
</body>
</html>
