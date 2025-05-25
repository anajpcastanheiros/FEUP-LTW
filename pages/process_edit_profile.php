<?php
session_start();
include('db_connection.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: authentication/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$userStmt = $conn->prepare("SELECT * FROM Users WHERE id = :id");
$userStmt->execute([':id' => $user_id]);
$user = $userStmt->fetch(PDO::FETCH_ASSOC);
$profile_picture = $user['profile_picture'];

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
        $profile_picture = '../images/' . basename($_FILES['profile_picture']['name']);
        if (!move_uploaded_file($_FILES['profile_picture']['tmp_name'], $profile_picture)) {
            $error_message = "There was an error uploading the profile picture.";
        }
    }

    if (empty($error_message)) {
        $updatePassword = false;

        if (!empty($password)) {
            if ($password === $confirm_password) {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $updatePassword = true;
            } else {
                $error_message = "Passwords do not match.";
                $_SESSION['error_message'] = "Passwords do not match.";
                header('Location: edit_profile.php');
                exit();
            }
        }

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
                $_SESSION['error_message'] = "Something went wrong. Please try again.";
                header('Location: edit_profile.php');
                exit();
            }
        }
    }
}
?>