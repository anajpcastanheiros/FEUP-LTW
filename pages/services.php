<?php
    $db = new PDO('sqlite:../database/data.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $db->query("SELECT * FROM Services");
    $services = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include("../includes/header.php"); ?>


  <section class="services">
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
  </section>



    <div class="services-grid">
      <?php foreach ($services as $service): ?>
        <div class="service-card">
          <div class="service-card-header">
            <div class="service-title">
              <?php
              switch (strtolower($service['category_id'])) {
                case 1:
                  echo '<i class="fas fa-code"></i>';
                  break;
                case 2:
                  echo '<i class="fas fa-pen-nib"></i>';
                  break;
                case 3:
                  echo '<i class="fas fa-bullhorn"></i>';
                  break;
                default:
                  echo '<i class="fas fa-cube"></i>';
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
  <?php endforeach; ?>
</div>

        
    

</section>


<?php include("../includes/footer.php"); ?>
