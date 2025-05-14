<?php
// Start the session to track user login
session_start();

// Include the database connection file
include('db_connection.php');
include('../includes/header2.php');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    // If not logged in, redirect to login page
    header('Location: authentication/login.php');
    exit();
}

// Get the current user's ID from the session
$user_id = $_SESSION['user_id'];

// Check if a specific user profile is being viewed (via the 'id' parameter in the URL)
$profile_id = isset($_GET['id']) ? $_GET['id'] : $user_id; // Default to logged-in user if no 'id' parameter is present

// Fetch the user data (either own profile or the one being viewed)
$query = "SELECT * FROM Users WHERE id = :user_id";
$stmt = $db->prepare($query);
$stmt->bindParam(':user_id', $profile_id);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);
$isAdmin = ($user && $user['role'] === 'admin');

// Check if user data is found
if ($user['role'] === 'banned') {
    echo "<h2>This user has been banned.</h2>";
    exit();
}

// Fetch user services if viewing own profile
$user_services = [];
// Fetch services for the profile being viewed (own profile or another user's profile)
$serviceQuery = "SELECT * FROM Services WHERE user_id = :profile_id";
$serviceStmt = $conn->prepare($serviceQuery);
$serviceStmt->bindParam(':profile_id', $profile_id);
$serviceStmt->execute();
$user_services = $serviceStmt->fetchAll(PDO::FETCH_ASSOC);


// Handle admin elevation if admin is viewing
if ($isAdmin && isset($_POST['elevate_user'])) {
    $elevate_user_id = $_POST['user_id_to_elevate'];
    $elevateQuery = "UPDATE Users SET role = 'admin' WHERE id = :user_id";
    $elevateStmt = $conn->prepare($elevateQuery);
    $elevateStmt->execute([':user_id' => $elevate_user_id]);
    header('Location: profile.php?id=' . $elevate_user_id);
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title> 
    <link rel="stylesheet" href="../styles/profile.css"> <!-- Link to CSS file for styling -->
    <link rel="stylesheet" href="../styles/services.css"> <!-- Link to CSS file for styling -->

</head>
<body>

    <div class="profile-container">
        <!-- Profile Picture -->
        <div class="profile-picture">
            <img src="<?php echo $user['profile_picture'] ?: 'default-profile.jpg'; ?>" alt="Profile Picture">
        </div>

        <!-- User Info (Name and Bio) -->
        <div class="profile-info">
            <h2><?php echo $user['name']; ?></h2>
            <p><strong>Email:</strong> <?php echo $user['email']; ?></p>
            <p><strong>Bio:</strong> <?php echo $user['bio']; ?></p>
        </div>

        <?php if ($user_id == $profile_id): ?>
            <!-- Own Profile: Edit Profile and Logout -->
            <a href="edit_profile.php" class="edit-button">&#9998; Edit Profile</a>
            <form action="authentication/logout.php" method="post">
                <button type="submit" class="logout-button">Logout</button>
            </form>
        <?php else: ?>

            <?php if ($user['id'] != $_SESSION['user_id']): ?>
                <a href="chat/messages.php?user=<?= $user['id'] ?>" class="contact-button">Contact</a>
            <?php endif; ?>

            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <form action="profile.php?id=<?= $user['id'] ?>" method="POST">
                    <input type="hidden" name="user_id_to_elevate" value="<?= $user['id'] ?>">
                    <button type="submit" name="elevate_user" class="contact-button">Elevate to Admin</button>
                </form>
                <button href="admin/ban_user.php?id=<?= $profile_id ?>" class="report-button" onclick="return confirm('Are you sure you want to ban this user?');">Ban</a>
            <?php else: ?>
                <!-- Report Button for Non-Admins -->
                <form action="admin/report_user.php" method="POST" class="report-form">
                    <input type="hidden" name="user_id" value="<?= $_SESSION['user_id'] ?>">
                    <input type="hidden" name="reported_user_id" value="<?= $user['id'] ?>">
                    <button type="submit" class="report-button" onclick="return confirm('Are you sure you want to report this user?');">Report</button>
                </form>
            <?php endif; ?>

        <?php endif; ?>

    </div>
    <div class="user-services">
        <h3>Services</h3>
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
            <p>No services uploaded yet.</p>
        <?php endif; ?>
    </div>


</body>
</html>