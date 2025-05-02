<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Freelancehub</title>
    <link rel="stylesheet" href="../styles/header2.css"/>
    <link rel="stylesheet" href="../styles/homepage2.css">
    <link rel="stylesheet" href="../styles/services.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap');
    </style>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap');
    </style>
</head>

<body>
    <nav>
        <div class="nav-left">
            <button class="open-btn" onclick="toggleDrawer()"> ☰ </button> <!-- Move button here -->
            <div id="drawer" class="drawer">
                <button class="close-btn" onclick="toggleDrawer()">x</button>
                <nav>
                    <ul>
                        <li><a href="../pages/homepage2.php">Home</a></li>
                        <li><a href="../pages/inbox.php">Inbox</a></li>
                        <li><a href="../pages/services.php">Services</a></li>
                        <li><a href="../pages/ongoing_orders.php">My Orders</a></li>
                        <li>
                    <button class="dropdown-btn" onclick="toggleDropdown()">Categories</button>
                        <ul class="dropdown-list">
                        <li><a href="../pages/services.php?category=1" class="tag-link">Plumbing</a></li>
                        <li><a href="../pages/services.php?category=2" class="tag-link">Electrical</a></li>
                        <li><a href="../pages/services.php?category=3" class="tag-link">Painting</a></li>
                        <li><a href="../pages/services.php?category=4" class="tag-link">Carpentry</a></li>
                        <li><a href="../pages/services.php?category=5" class="tag-link">Landscaping</a></li>
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                            <li><a href="../pages/admin/add_category.php" class="tag-link">Add Category +</a></li>
                            <?php endif; ?>

                </ul>
            </li>
                    </ul>
                </nav>
            </div>
            <!-- <div class="logo">Freelancehub</div> -->
        </div>
        <div class="nav-center">
                <a href="../pages/homepage2.php" class="logo">Freelancehub</a>
            <!-- Search bar in the center -->
            <!-- <form action="dashboard.php" method="GET" class="search-form">
                <input type="text" name="search" placeholder="Search for..." value="<?php echo isset($search_query) ? $search_query : ''; ?>" required>
                <button type="submit">Search</button>
            </form> -->
        </div>
        <div class="nav-right">
            <!-- Profile icon linked to profile page -->
            <a href="profile.php" class="profile-img">
                <img src="https://cdn-icons-png.flaticon.com/512/6522/6522516.png" alt="Profile Icon" class="profile-img">
            </a>
        </div>
    </nav>

        <script src="../scripts/drawer.js"></script>
</body>