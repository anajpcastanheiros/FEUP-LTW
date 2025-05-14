<?php
// Use an absolute path for SQLite DB
$dbPath = realpath(__DIR__ . '/../database/data.db');
$db = new PDO("sqlite:$dbPath");
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Fetch categories for dropdown
$stmt = $db->query("SELECT * FROM Categories");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Restrict banned users
if (isset($_SESSION['role']) && $_SESSION['role'] === 'banned') {
    echo "<h2>Access Denied</h2><p>Your account has been banned.</p>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Freelancehub</title>
    <link rel="stylesheet" href="../styles/header.css"/>
    <link rel="stylesheet" href="../styles/homepages.css">
    <link rel="stylesheet" href="../styles/services.css">
    <link rel="stylesheet" href="../styles/filters.css">
    <link rel="stylesheet" href="../styles/footer.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="../scripts/drawer.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Roboto:wght@400;700&display=swap');
    </style>

    <!-- Drawer Script -->
    <script src="/scripts/drawer.js"></script>
</head>

<body>
    <!-- Main Navigation -->
    <nav>
        <div class="nav-left">


            <button class="open-btn" onclick="toggleDrawer()"> ☰ </button> <!-- Move button here -->
                <div id="drawer" class="drawer">
                    <button class="close-btn" onclick="toggleDrawer()">&times;</button>
                    <nav>
                        <ul>
                            <li><a href="/pages/homepage.php">Home</a></li>
                            <li><a href="/pages/chat/messages.php">Inbox</a></li>
                            <li><a href="/pages/services.php">Services</a></li>
                            <li><a href="/pages/my_services.php">My Services</a></li>
                            <li><a href="/pages/ongoing_orders.php">My Orders</a></li>
                            <li>
                                <button class="dropdown-btn" onclick="toggleDropdown()">Categories</button>
                                <ul class="dropdown-list">
                                    <?php foreach ($categories as $category): ?>
                                        <li>
                                            <a href="/pages/services.php?category=<?= htmlspecialchars($category['id']) ?>">
                                                <?= htmlspecialchars($category['name']) ?>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>

                                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                                    <li>
                                        <a href="/pages/admin/add_category.php" class="tag-link-category">Add Category +</a>
                                    </li>
                                    <?php endif; ?>
                                </ul>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        <div class="nav-center">
            <a href="/pages/homepage.php" class="logo">Freelancehub</a>
        </div>
        <div class="nav-right">
             <a href="/pages/chat/messages.php?user=notifications" class = "notifications-icon">
                <i class="fa-regular fa-bell fa-xl"></i>
                <span class="notification-dot"></span> <!-- Red dot for unread notifications -->
            </a>

            <a href="/pages/profile.php" class="profile-img">
                <img src="https://cdn-icons-png.flaticon.com/512/6522/6522516.png" alt="Profile Icon" />
            </a>
        </div>
    </nav>
</body>
</html>