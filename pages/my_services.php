<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: authentication/login.php");
    exit();
}

include('../includes/header2.php'); // or your appropriate header
$db = new PDO('sqlite:../database/data.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Fetch services by the logged-in user
$user_id = $_SESSION['user_id'];
$stmt = $db->prepare("SELECT * FROM Services WHERE user_id = :user_id");
$stmt->execute(['user_id' => $user_id]);
$services = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Services</title>
    <link rel="stylesheet" href="../styles/services.css"> <!-- Adjust as needed -->
</head>
<body>
    <section class="services">
        <h1>My Services</h1>

        <div class="services-grid">
            <?php if (count($services) === 0): ?>
                <p>You haven’t added any services yet.</p>
            <?php endif; ?>

            <?php foreach ($services as $service): ?>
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
    </section>
</body>
</html>
