<?php
  session_start();

  // Database connection
  $db = new PDO('sqlite:../database/data.db');
  $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  $stmt = $db->query("SELECT * FROM Services");

  // Include appropriate header
  if (isset($_SESSION['user_id'])) {
      include("../includes/header2.php");
  } else {
      include("../includes/header.php");
  }

  $min_price = $_GET['min_price'] ?? 0;
  $max_price = $_GET['max_price'] ?? 10000;
  $rating = $_GET['rating'] ?? null;
  $category = $_GET['category'] ?? null;
  $search = $_GET['search'] ?? null;

  $query = "
  SELECT s.* FROM Services s
  JOIN Users u ON s.user_id = u.id
  WHERE u.role != 'banned'
  AND s.price BETWEEN :min_price AND :max_price
  ";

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

  if (!empty($search)) {
      $query .= " AND (s.title LIKE :search OR s.description LIKE :search)";
      $params[':search'] = '%' . $search . '%';
  }

  $query .= " ORDER BY RANDOM()";

  $stmt = $db->prepare($query);
  $stmt->execute($params);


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

        <?php include("../includes/services-grid.php"); ?>
      
    </div>
</section>

<?php include("../includes/footer.php"); ?>
