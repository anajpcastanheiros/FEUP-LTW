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
$stmt = $conn->prepare($query);
$stmt->bindParam(':user_id', $profile_id);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);
$isAdmin = ($user && $user['role'] === 'admin');


// Check if user data is found
if ($user['role'] === 'banned') {
    echo "<h2>This user has been banned.</h2>";
    exit();
}


// Handle profile picture path if the user has one
$profile_picture = $user['profile_picture'];
if (empty($profile_picture)) {
    $profile_picture = 'default-profile.jpg';  // Default image if no profile picture
} else {
    // If it's a relative path (e.g., 'uploads/filename.jpg'), prepend the base directory
    if (!filter_var($profile_picture, FILTER_VALIDATE_URL)) {
        $profile_picture = '../images/' . $profile_picture;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title> 
    <link rel="stylesheet" href="../styles/profile.css"> <!-- Link to CSS file for styling -->

</head>
<body>

    <div class="profile-container">
        <!-- Profile Picture -->
        <div class="profile-picture">
            <img src="<?php echo $profile_picture; ?>" alt="Profile Picture">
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

            <?php if (isset($user) && $user['id'] != $_SESSION['user_id']): ?>
            <a href="chat/chat.php?user=<?= $user['id'] ?>" class="contact-button">Contact</a>
            <?php endif; ?>

            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <a href="admin/ban_user.php?id=<?= $profile_id ?>" class="report-button" onclick="return confirm('Are you sure you want to ban this user?');">Ban</a>
            <?php else: ?>
                <button class="report-button">Report</button>
            <?php endif; ?>
        <?php endif; ?>



    </div>

</body>
</html>
