<?php
  session_start();

  $db = new PDO('sqlite:../database/data.db');
  $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  $stmt = $db->query("SELECT * FROM Services");

  if (isset($_SESSION['user_id'])) {
      include("../includes/header2.php");
  } else {
      include("../includes/header.php");
  }

  $min_price = isset($_GET['min_price']) && $_GET['min_price'] !== '' ? $_GET['min_price'] : 0;
$max_price = isset($_GET['max_price']) && $_GET['max_price'] !== '' ? $_GET['max_price'] : 10000;
$rating = isset($_GET['rating']) && is_numeric($_GET['rating']) ? floatval($_GET['rating']) : null;
$category = isset($_GET['category']) && $_GET['category'] !== '' ? $_GET['category'] : null;
$search = isset($_GET['search']) ? $_GET['search'] : null;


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
