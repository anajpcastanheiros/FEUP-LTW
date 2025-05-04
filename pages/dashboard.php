<?php
// Start the session to track user login
session_start();

// Include the database connection file
include('../database/db_connection.php');
include('../includes/header2.php');

// Handle search form submission
$search_results = [];
if (isset($_GET['search'])) {
    $search_query = $_GET['search'];

    // Query to search for users by name or username
    $query = "SELECT * FROM Users WHERE username LIKE :search OR name LIKE :search";
    $stmt = $conn->prepare($query);
    $search_term = "%" . $search_query . "%";  // Adding wildcards for partial match
    $stmt->bindParam(':search', $search_term);
    $stmt->execute();
    $search_results = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="../styles/dashboard.css"> <!-- Link to your CSS file -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap');
    </style>
</head>
    <body>
        <div class="search-results">
            <h2>Search Results</h2>
            <?php if (count($search_results) > 0): ?>
                <ul>
                    <?php foreach ($search_results as $user): ?>
                        <li>
                            <a href="profile.php?id=<?php echo $user['id']; ?>">
                                <h3><?php echo $user['name']; ?> (<?php echo $user['username']; ?>)</h3>
                                <p><?php echo $user['bio']; ?></p>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>No users found matching your search.</p>
            <?php endif; ?>
        </div>
    </body>
</html>
