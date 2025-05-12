<?php
session_start();
include("../includes/header2.php");
include("../includes/add_service.php");

ini_set('display_errors', 1);
error_reporting(E_ALL);    

// DB connection
$db = new PDO('sqlite:../database/data.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Get filters
$min_price = $_GET['min_price'] ?? 0;
$max_price = $_GET['max_price'] ?? 10000;
$rating = $_GET['rating'] ?? null;
$category = $_GET['category'] ?? null;

// Build base query
$query = "SELECT s.*, c.name AS category_name FROM Services s
          JOIN Users u ON s.user_id = u.id
          LEFT JOIN Categories c ON s.category_id = c.id
          WHERE u.role != 'banned' AND s.price >= :min_price AND s.price <= :max_price";

// Fetch all categories
$categoryStmt = $db->query("SELECT * FROM Categories");
$categories = $categoryStmt->fetchAll(PDO::FETCH_ASSOC);


// Optional filters
$params = [
    ':min_price' => $min_price,
    ':max_price' => $max_price
];

if (!empty($rating)) {
    $query .= " AND s.rating >= :rating";
    $params[':rating'] = $rating;
}

if (!empty($category)) {
    $query .= " AND s.category_id = :category";
    $params[':category'] = $category;
}

// Randomize results if no filter is set
if (empty($rating) && empty($category) && !isset($_GET['min_price']) && !isset($_GET['max_price'])) {
    $query .= " ORDER BY RANDOM()";  //LIMIT 6
}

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

        <div class="services-grid">
            <?php foreach ($services as $service): ?>
                <a href="service_exp.php?id=<?= $service['id'] ?>" class="service-link">
                    <div class="service-card">
                        <div class="service-card-header">
                            <div class="service-title">
                                <?php
                                switch ((int)$service['category_id']) {
                                    case 1: echo '<i class="fas fa-code"></i>'; break;
                                    case 2: echo '<i class="fas fa-pen-nib"></i>'; break;
                                    case 3: echo '<i class="fas fa-bullhorn"></i>'; break;
                                    default: echo '<i class="fas fa-cube"></i>';
                                }
                                ?>
                                <span class="title-text"><?= htmlspecialchars($service['title']) ?></span>
                            </div>
                            <p class="rating">⭐ <?= htmlspecialchars($service['rating'] ?? '5.0') ?> (499)</p>
                        </div>

                        <div class="service-card-middle">
                            <img src="../images/<?= htmlspecialchars($service['media_url']) ?>" alt="<?= htmlspecialchars($service['title']) ?>">
                            <div class="description">
                                <p><?= htmlspecialchars($service['description']) ?></p>
                                <ul class="skills-list">
                                    <?php foreach (explode(", ", $service['skills']) as $skill): ?>
                                        <li><?= htmlspecialchars($skill) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>

                        <div class="service-card-price">
                            <p class="price">From €<?= htmlspecialchars($service['price']) ?></p>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include("../includes/footer.php"); ?>
