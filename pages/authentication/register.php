<?php
// Start the session to store user data
session_start();

// Include the database connection file
include('../db_connection.php');

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get user input from the form
    $username = $_POST['username'];
    $name = $_POST['name'];  // Collect the 'name' field
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Check if passwords match
    if ($password !== $confirm_password) {
        $error_message = "Passwords do not match.";
    } else {
        // Check if the username or email already exists in the database
        $query = "SELECT * FROM Users WHERE username = :username OR email = :email";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        $existing_user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($existing_user) {
            // Username or email already exists
            $error_message = "Username or email already taken.";
        } else {
            // Hash the password for security
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Set a default overall_rating (you can change this value if needed)
            $default_rating = 5;  // You could choose 1, 3, or any number depending on your logic

            // Insert new user into the database
            $query = "INSERT INTO Users (username, name, email, password, overall_rating) VALUES (:username, :name, :email, :password, :overall_rating)";
            $stmt = $conn->prepare($query);
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':name', $name);  // Bind 'name' field
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $hashed_password);
            $stmt->bindParam(':overall_rating', $default_rating);  // Bind default overall_rating

            if ($stmt->execute()) {
                // Redirect to the login page after successful registration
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
</head>
<body>

<div class="login-container">
  <h2>Sign Up</h2>

  <!-- Show error message if there is any -->
  <?php if (isset($error_message)): ?>
    <div class="error"><?php echo $error_message; ?></div>
  <?php endif; ?>

  <!-- Registration form -->
  <form action="register.php" method="post">
    <input type="text" name="username" placeholder="Username" required>
    <input type="text" name="name" placeholder="Full Name" required> <!-- Full name field added -->
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <input type="password" name="confirm_password" placeholder="Confirm Password" required>
    <input type="submit" value="Sign Up">
  </form>

  <p class="login-link">Already have an account? <a href="login.php">Login</a></p>
</div>

</body>
</html>
