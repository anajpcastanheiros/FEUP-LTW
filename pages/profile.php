<?php
session_start();

include('db_connection.php');
include('../includes/header2.php');

if (!isset($_SESSION['user_id'])) {
    header('Location: authentication/login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

$profile_id = isset($_GET['id']) ? $_GET['id'] : $user_id; // Default to logged-in user if no 'id' parameter is present

$query = "SELECT * FROM Users WHERE id = :user_id";
$stmt = $conn->prepare($query);
$stmt->bindParam(':user_id', $profile_id);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user['role'] === 'banned') {
    echo "<h2>This user has been banned.</h2>";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die('Invalid CSRF token');
    }
}

$user_services = [];
$serviceQuery = "SELECT * FROM Services WHERE user_id = :profile_id";
$serviceStmt = $conn->prepare($serviceQuery);
$serviceStmt->bindParam(':profile_id', $profile_id);
$serviceStmt->execute();
$user_services = $serviceStmt->fetchAll(PDO::FETCH_ASSOC);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title> 
    <link rel="stylesheet" href="../styles/profile.css"> 
    <link rel="stylesheet" href="../styles/main.css">
    <link rel="stylesheet" href="../styles/buttons.css">


</head>
<body>

    <div class="profile-container">
        <div class="profile-picture">
            <img src="<?php echo $user['profile_picture'] ?: 'https://cdn-icons-png.flaticon.com/512/6522/6522516.png'; ?>" alt="Profile Picture">
        </div>

        <div class="profile-info">
            <h2><?php echo $user['name']; ?></h2>
            <p><strong>Email:</strong> <?php echo $user['email']; ?></p>
            <p><strong>Bio:</strong> <?php echo $user['bio']; ?></p>
        </div>

        <?php if ($user_id == $profile_id): ?>
            <a href="edit_profile.php" class="button">&#9998; Edit Profile</a>
            <form action="authentication/logout.php" method="post">
                <button type="submit" class="red-button">Logout</button>
            </form>
        <?php else: ?>

            <?php if ($user['id'] != $_SESSION['user_id']): ?>
                <a href="chat/messages.php?user=<?= $user['id'] ?>" class="button">Contact</a>
            <?php endif; ?>

            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <?php if ($user['role'] !== 'admin'): ?>
                    <form action="admin/elevate_user.php" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                        <input type="hidden" name="user_id_to_elevate" value="<?= $user['id'] ?>">
                        <button type="submit" name="elevate_user" class="button">Elevate to Admin</button>
                    </form>
                <?php endif; ?>
                <button href="admin/ban_user.php?id=<?= $profile_id ?>" class="red-button" onclick="return confirm('Are you sure you want to ban this user?');">Ban</a>
            <?php else: ?>
                <form action="admin/report_user.php" method="POST" class="report-form">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                    <input type="hidden" name="user_id" value="<?= $_SESSION['user_id'] ?>">
                    <input type="hidden" name="reported_user_id" value="<?= $user['id'] ?>">
                    <button type="submit" class="red-button" onclick="return confirm('Are you sure you want to report this user?');">Report</button>
                </form>
            <?php endif; ?>

        <?php endif; ?>

    </div>
    <div class="user-services">
        <h1>Services</h1>
        <?php if (count($user_services) > 0): ?>
            <div class="services-grid">
                <?php foreach ($user_services as $service): ?>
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
        <?php else: ?>
            <h1>No services uploaded yet.</>
        <?php endif; ?>
    </div>


</body>
</html>