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

$query = "SELECT * FROM Users WHERE id = :user_id";
$stmt = $conn->prepare($query);
$stmt->bindParam(':user_id', $user_id);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
$username = $_POST['username'];
$email = $_POST['email'];
$bio = $_POST['bio'];
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

$profile_picture = $user['profile_picture'];

if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
    $upload_dir = '../images/';
    $profile_picture = $upload_dir . basename($_FILES['profile_picture']['name']);
    if (!move_uploaded_file($_FILES['profile_picture']['tmp_name'], $profile_picture)) {
        $error_message = "There was an error uploading the profile picture.";
    }
}

// Only proceed with update if no error
if (empty($error_message)) {
    $updatePassword = false;

    if (!empty($password)) {
        if ($password === $confirm_password) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $updatePassword = true;
        } else {
            $error_message = "Passwords do not match.";
        }
    }

    // Proceed with DB update if still no error
    if (empty($error_message)) {
        $updateQuery = "UPDATE Users SET username = :username, email = :email, name = :name, bio = :bio, profile_picture = :profile_picture";
        if ($updatePassword) {
            $updateQuery .= ", password = :password";
        }
        $updateQuery .= " WHERE id = :user_id";

        $updateStmt = $conn->prepare($updateQuery);
        $updateStmt->bindParam(':username', $username);
        $updateStmt->bindParam(':email', $email);
        $updateStmt->bindParam(':name', $name);
        $updateStmt->bindParam(':bio', $bio);
        $updateStmt->bindParam(':profile_picture', $profile_picture);
        if ($updatePassword) {
            $updateStmt->bindParam(':password', $hashed_password);
        }
        $updateStmt->bindParam(':user_id', $user_id);

        if ($updateStmt->execute()) {
            header('Location: profile.php');
            exit();
        } else {
            $error_message = "Something went wrong. Please try again.";
        }
    }
}

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <link rel="stylesheet" href="../styles/profile.css"> <!-- Link to your CSS file -->
</head>
<body>

    <div class="edit-profile-container">
        <h2>Edit Profile</h2>
        
        <!-- Edit profile form -->
        <form action="edit_profile.php" method="POST" enctype="multipart/form-data">
        <label for="username">Username</label>
        <input type="text" name="username" value="<?php echo $user['username']; ?>" required>

        <label for="name">Full Name</label>
        <input type="text" name="name" value="<?php echo $user['name']; ?>" required>

        <label for="email">Email</label>
        <input type="email" name="email" value="<?php echo $user['email']; ?>" required>

        <label for="bio">Bio</label>
        <textarea name="bio" required><?php echo $user['bio']; ?></textarea>

        <label for="profile_picture">Profile Picture (Upload New or Provide URL)</label>

        <?php if (!empty($user['profile_picture'])): ?>
            <div class="current-profile-picture">
                <p>Current Profile Picture:</p>
                <img src="<?php echo $user['profile_picture']; ?>" alt="Profile Picture" style="max-width: 150px; border-radius: 8px;">
            </div>
        <?php endif; ?>

        <input type="file" name="profile_picture">

        <?php if (!empty($error_message)): ?>
        <div class="error-message" style="color: red; margin-bottom: 15px;">
        <?php echo $error_message; ?>
        </div>
        <?php endif; ?>

        <label for="password">New Password</label>
        <input type="password" name="password" placeholder="Leave blank to keep current password">

        <label for="confirm_password">Confirm Password</label>
        <input type="password" name="confirm_password" placeholder="Confirm new password">

        <div class="form-buttons">
        <input type="submit" value="Update Profile" class="btn-submit">
        <a href="profile.php" class="btn-cancel">Cancel</a>
        </div>


    </form>
    </div>

</body>
</html>
