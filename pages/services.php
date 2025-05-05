<?php
     // Database connection
     $db = new PDO('sqlite:../database/data.db');
     $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
     $stmt = $db->query("SELECT * FROM Services");
 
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
 
 <?php include("../includes/header.php"); ?>

 
  <section class="services">
    <div class="explore-section">
      <h1>Explore Services</h1>

      <?php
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
 
 
     <?php if ($category): ?>
         <!-- Display category name if filtered by category -->
         <h2>Category: <?= htmlspecialchars($services[0]['category_name']) ?></h2>
     <?php endif; ?>
 
         
     <?php if ($search): ?>
         <p>Showing results for "<?= htmlspecialchars($search) ?>"</p>
     <?php endif; ?>
 
 
     <!-- Include services grid with the fetched services -->
     <?php include("../includes/filters.php"); ?>
     <?php include('../includes/services-grid.php'); ?>
     </div>
 </section>
 
 
 <?php include("../includes/footer.php"); ?>