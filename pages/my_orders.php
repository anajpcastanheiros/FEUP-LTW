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
    WHERE o.user_id = :user_id AND o.status IN ('pending', 'completed')
");
$stmt_orders->execute(['user_id' => $user_id]);
$bought_services = $stmt_orders->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Bought Orders</title>
    <link rel="stylesheet" href="../styles/services.css">

</head>
<body>
    <section class="services">
        <h1>My Bought Orders</h1>


        <!-- Ongoing Orders Section -->
        <div class="tab-content active" id="orders">
            <h2>My Bought Orders</h2>
            <div class="services-grid">
                <?php if (count($bought_services) === 0): ?>
                    <p>You haven’t bought any services yet.</p>
                <?php endif; ?>

                <?php foreach ($bought_services as $service): ?>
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
        // Function to show the selected tab and hide others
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
