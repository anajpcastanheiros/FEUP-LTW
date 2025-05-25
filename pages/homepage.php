<?php
session_start();
include("../includes/header2.php");
include("../includes/add_service.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: authentication/login.php");
    exit();
}

$db = new PDO('sqlite:../database/data.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$min_price = isset($_GET['min_price']) && $_GET['min_price'] !== '' ? $_GET['min_price'] : 0;
$max_price = isset($_GET['max_price']) && $_GET['max_price'] !== '' ? $_GET['max_price'] : 10000;
$rating = isset($_GET['rating']) && is_numeric($_GET['rating']) ? floatval($_GET['rating']) : null;
$category = isset($_GET['category']) && $_GET['category'] !== '' ? $_GET['category'] : null;


$search = $_GET['search'] ?? null;


$query = "
    SELECT s.*, 
           COALESCE(r.avg_rating, 0) AS avg_rating, 
           COALESCE(r.review_count, 0) AS review_count
    FROM Services s
    JOIN Users u ON s.user_id = u.id
    LEFT JOIN (
        SELECT o.service_id, 
               COUNT(*) AS review_count, 
               AVG(r.rating * 1.0) AS avg_rating
        FROM Reviews r
        JOIN Orders o ON r.order_id = o.id
        GROUP BY o.service_id   
    ) r ON s.id = r.service_id
    WHERE u.role != 'banned'
    AND s.price BETWEEN :min_price AND :max_price
";



$params = [
    ':min_price' => $min_price,
    ':max_price' => $max_price
];


if (!empty($rating)) {
    $query .= " AND COALESCE(r.avg_rating, 0) >= :rating";
    $params[':rating'] = $rating;
}


if ($rating !== null) {
    $query .= " AND COALESCE(r.avg_rating, 0) >= :rating";
    $params[':rating'] = $rating;
}
        

if (!empty($category)) {
    $query .= " AND s.category_id = :category";
    $params[':category'] = $category;
}

if (!empty($search)) {
    $query .= " AND (s.title LIKE :search OR s.description LIKE :search)";
    $params[':search'] = '%' . $search . '%';
}

$query .= " ORDER BY RANDOM()";


$stmt = $db->prepare($query);
$stmt->execute($params);
$services = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<section class="nav-section">
    <h1>Find your work</h1>
    <div class="search-container">
        <form action="services.php" method="get" class="search-bar">
            <i class="fas fa-search search-icon"></i>
            <input type="text" name="search" placeholder="Search for a service..." required>
            <button type="submit">Search</button>
        </form>
    </div>

    <div class="categories-buttons">
        <a href="services.php?category=1" class="tag-link">Plumbing</a>
        <a href="services.php?category=2" class="tag-link">Electrical</a>
        <a href="services.php?category=3" class="tag-link">Painting</a>
        <a href="services.php?category=4" class="tag-link">Carpentry</a>
        <a href="services.php?category=5" class="tag-link">Landscaping</a>
    </div>
</section>

<section class="explore-section">
    <h1>Explore services</h1>

    <div class="explore-services">
        <?php include("../includes/filters.php"); ?>

        <?php include("../includes/services-grid.php"); ?>
        
    </div>
</section>

<?php include("../includes/footer.php"); ?>