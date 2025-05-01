<?php
    // Database connection
    $db = new PDO('sqlite:../database/data.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Fetch the category and search filters
    $search = $_GET['search'] ?? null;
    $category = $_GET['category'] ?? null;

    if ($category) {
        // Fetch services based on category_id and include category_name
        $stmt = $db->prepare("SELECT s.*, c.name AS category_name FROM Services s
                              LEFT JOIN Categories c ON s.category_id = c.id
                              WHERE s.category_id = :category");
        $stmt->execute(['category' => $category]);
    } elseif ($search) {
        // Fetch services based on search and include category_name
        $stmt = $db->prepare("SELECT s.*, c.name AS category_name FROM Services s
                              LEFT JOIN Categories c ON s.category_id = c.id
                              WHERE s.title LIKE :search");
        $stmt->execute(['search' => "%$search%"]);
    } else {
        // Fetch all services and include category_name
        $stmt = $db->query("SELECT s.*, c.name AS category_name FROM Services s
                            LEFT JOIN Categories c ON s.category_id = c.id");
    }

    $services = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php
session_start(); // Start the session

$isLoggedIn = isset($_SESSION['username']); // Replace with your actual session variable for logged-in users

if ($isLoggedIn) {
    // Include header for logged-in users
    include('../includes/header2.php');
} else {
    // Include header for non-logged-in users
    include('../includes/header.php');
}
?>

<section class="services">
    <h1>Explore Services</h1>

    <?php if ($category): ?>
        <!-- Display category name if filtered by category -->
        <h2>Category: <?= htmlspecialchars($services[0]['category_name']) ?></h2>
    <?php endif; ?>

    <?php if ($search): ?>
        <p>Showing results for "<?= htmlspecialchars($search) ?>"</p>
    <?php endif; ?>
    
    <!-- Include services grid with the fetched services -->
    <?php include('../includes/services-grid.php'); ?>
</section>

<?php include("../includes/footer.php"); ?>
