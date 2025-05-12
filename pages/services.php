<?php
session_start();

// Database connection
$db = new PDO('sqlite:../database/data.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Include appropriate header
if (isset($_SESSION['user_id'])) {
    include("../includes/header2.php");
} else {
    include("../includes/header.php");
}

// Get filters
$search = $_GET['search'] ?? null;
$category = $_GET['category'] ?? null;

// Fetch filtered services (only from non-banned users)
if ($category) {
    $stmt = $db->prepare("SELECT s.*, c.name AS category_name FROM Services s
                          JOIN Users u ON s.user_id = u.id
                          LEFT JOIN Categories c ON s.category_id = c.id
                          WHERE u.role != 'banned' AND s.category_id = :category");
    $stmt->execute(['category' => $category]);
} elseif ($search) {
    $stmt = $db->prepare("SELECT s.*, c.name AS category_name FROM Services s
                          JOIN Users u ON s.user_id = u.id
                          LEFT JOIN Categories c ON s.category_id = c.id
                          WHERE u.role != 'banned' AND s.title LIKE :search");
    $stmt->execute(['search' => "%$search%"]);
} else {
    $stmt = $db->query("SELECT s.*, c.name AS category_name FROM Services s
                        JOIN Users u ON s.user_id = u.id
                        LEFT JOIN Categories c ON s.category_id = c.id
                        WHERE u.role != 'banned'");
}

$services = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="services">
    <div class="explore-section">
        <h1>Explore Services</h1>

        <?php if ($category && isset($services[0]['category_name'])): ?>
            <h2>Category: <?= htmlspecialchars($services[0]['category_name']) ?></h2>
        <?php endif; ?>

        <?php if ($search): ?>
            <p>Showing results for "<?= htmlspecialchars($search) ?>"</p>
        <?php endif; ?>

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
                            <p class="rating">⭐ 5.0 (499)</p>
                        </div>

                        <div class="service-card-middle">
                            <img src="../images/<?= htmlspecialchars($service['media_url']) ?>" alt="<?= htmlspecialchars($service['title']) ?>">
                            <div class="description">
                                <p><?= htmlspecialchars($service['description']) ?></p>
                                <?php
                                $skills_array = explode(", ", $service['skills']);
                                ?>
                                <ul class="skills-list">
                                    <?php foreach ($skills_array as $skill): ?>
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
