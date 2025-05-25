<?php
session_start();

include('../db_connection.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die('Invalid CSRF token');
    }
    $username = $_POST['username'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $error_message = "Passwords do not match.";
    }
    else {
        $query = "SELECT * FROM Users WHERE username = :username OR email = :email";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        $existing_user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($existing_user) {
            $error_message = "Username or email already taken.";
        }
        else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $default_rating = 5;

            $query = "INSERT INTO Users (username, name, email, password, overall_rating) VALUES (:username, :name, :email, :password, :overall_rating)";
            $stmt = $conn->prepare($query);
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $hashed_password);
            $stmt->bindParam(':overall_rating', $default_rating);

            if ($stmt->execute()) {
                header('Location: login.php');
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
  <title>Sign Up Page</title>
  <link rel="stylesheet" href="../../styles/logins.css">
  <link rel="stylesheet" href="../../styles/main.css">

</head>
<body>

<div class="login-container">
  <h2>Sign Up</h2>

  <?php if (isset($error_message)): ?>
    <div class="error"><?php echo htmlspecialchars($error_message); ?></div>
  <?php endif; ?>

  <form action="register.php" method="post">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
    <input type="text" name="username" placeholder="Username" required>
    <input type="text" name="name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <input type="password" name="confirm_password" placeholder="Confirm Password" required>
    <input type="submit" value="Sign Up" class="button">
  </form>

  <p class="login-link">Already have an account? <a href="login.php">Login</a></p>
</div>

</body>
</html>
