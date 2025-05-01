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

// Fetch current user data from the database
$query = "SELECT * FROM Users WHERE id = :user_id";
$stmt = $conn->prepare($query);
$stmt->bindParam(':user_id', $user_id);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Handle form submission for profile update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $bio = $_POST['bio'];
    
    // Default profile picture is set to the current one
    $profile_picture = $user['profile_picture'];  // Keep the existing profile picture by default

    // Check if a new profile picture is uploaded
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
        // Define the upload directory
        $upload_dir = '../images/';
        $profile_picture = $upload_dir . basename($_FILES['profile_picture']['name']);

        // Move the uploaded file to the uploads directory
        if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $profile_picture)) {
            // If file upload is successful, update the profile picture path
            echo "Profile picture uploaded successfully.";
        } else {
            echo "There was an error uploading the profile picture.";
        }
    }

    // Update user info in the database
    $updateQuery = "UPDATE Users SET name = :name, bio = :bio, profile_picture = :profile_picture WHERE id = :user_id";
    $updateStmt = $conn->prepare($updateQuery);
    $updateStmt->bindParam(':name', $name);
    $updateStmt->bindParam(':bio', $bio);
    $updateStmt->bindParam(':profile_picture', $profile_picture);  // Save file path to DB
    $updateStmt->bindParam(':user_id', $user_id);

    if ($updateStmt->execute()) {
        // Redirect to the profile page after successful update
        header('Location: profile.php');
        exit();
    } else {
        echo "Something went wrong. Please try again.";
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
            <label for="name">Name</label>
            <input type="text" name="name" value="<?php echo $user['name']; ?>" required>
            
            <label for="bio">Bio</label>
            <textarea name="bio" required><?php echo $user['bio']; ?></textarea>

            <label for="profile_picture">Profile Picture (Upload New or Provide URL)</label>
            <input type="text" name="profile_picture" value="<?php echo $user['profile_picture']; ?>" placeholder="Enter image URL (optional)">
            <input type="file" name="profile_picture">  <!-- Allow file upload -->

            <input type="submit" value="Update Profile">
        </form>
    </div>

</body>
</html>
