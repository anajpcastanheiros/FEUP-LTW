<?php
session_start();

include('db_connection.php');
include('../includes/header2.php');


if (!isset($_SESSION['user_id'])) {
    header('Location: authentication/login.php');
    exit();
}


$user_id = $_SESSION['user_id'];
$error_message = '';
if (isset($_SESSION['error_message'])) {
    $error_message = $_SESSION['error_message'];
    unset($_SESSION['error_message']);
}

$query = "SELECT * FROM Users WHERE id = :user_id";
$stmt = $conn->prepare($query);
$stmt->bindParam(':user_id', $user_id);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <link rel="stylesheet" href="../styles/profile.css">
</head>
<body>

    <div class="edit-profile-container">
        <h2 style="text-align:center; margin-bottom: 24px;">Edit Profile</h2>
        <form action="process_edit_profile.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
            <div class="edit-profile-section">
                <h3>Account Information</h3>
                <label for="username">Username</label>
                <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>

                <label for="name">Full Name</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>

                <label for="email">Email</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
            </div>
            <div class="edit-profile-section">
                <h3>Bio</h3>
                <label for="bio">Tell us about yourself</label>
                <textarea name="bio" required><?php echo htmlspecialchars($user['bio']); ?></textarea>
            </div>
            <div class="edit-profile-section">
                <h3>Profile Picture</h3>
                <?php if (!empty($user['profile_picture'])): ?>
                    <div class="current-profile-picture">
                        <img src="<?php echo $user['profile_picture']; ?>" alt="Profile Picture">
                        <span>Current Picture</span>
                    </div>
                <?php endif; ?>
                <input type="file" name="profile_picture">
            </div>

            <div class="edit-profile-section">
                <h3>Change Password</h3>
                <label for="password">New Password</label>
                <input type="password" name="password" placeholder="Leave blank to keep current password">

                <label for="confirm_password">Confirm Password</label>
                <input type="password" name="confirm_password" placeholder="Confirm new password">
            </div>

            <?php if (!empty($error_message)): ?>
                <div class="error-message">
                    <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>

            <div class="form-buttons">
                <input type="submit" value="Update Profile" class="button">
                <a href="profile.php" class="red-button">Cancel</a>
            </div>
        </form>
    </div>

</body>
</html>