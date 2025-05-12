<?php
// Start the session to store user data
session_start();

// Include the database connection file
include('../db_connection.php');


// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get user input from the form
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Prepare SQL query to fetch the user based on the provided username
    $query = "SELECT * FROM Users WHERE username = :username";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':username', $username);
    $stmt->execute();

    var_dump($db);

    // Fetch the result
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Check if the user exists and the password is correct
    if ($user && password_verify($password, $user['password'])) {
        // Correct password, store user info in the session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        // Redirect to the dashboard or home page
        header('Location: ../homepage.php'); // Or your home page
        exit();
    } else {
        // Invalid username or password
        $error_message = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login Page</title>
  <link rel="stylesheet" href="../../styles/logins.css">
</head>
<body>

<div class="login-container">
  <h2>Login</h2>
  
  <?php if (isset($error_message)): ?>
    <div class="error"><?php echo $error_message; ?></div>
  <?php endif; ?>

  <form action="login.php" method="post">
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <input type="submit" value="Login">
  </form>
  
  <p class="register-link">Don't have an account? <a href="register.php">Sign up</a></p>
</div>

</body>
</html>