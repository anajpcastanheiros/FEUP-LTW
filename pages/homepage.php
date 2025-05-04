<?php include("../includes/header2.php"); ?>
<?php include("../includes/add_service.php"); ?>


<?php
    // Assuming you have a connection to your database
    $db = new PDO('sqlite:../database/data.db'); // Adjust path as necessary
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Fetch 6 random services from the database
    $query = "
    SELECT s.* FROM Services s
    JOIN Users u ON s.user_id = u.id
    WHERE u.role != 'banned'
    ORDER BY RANDOM()
  ";
      $stmt = $db->query($query);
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
        <a href="services.php?category=1" class="tag-link">Web Development</a>
        <a href="services.php?category=2" class="tag-link">Writing</a>
        <a href="services.php?category=3" class="tag-link">Video Editing</a>
        <a href="services.php?category=4" class="tag-link">Graphic Design</a>
        <a href="services.php?category=5" class="tag-link">Photography</a>
        <a href="services.php?category=6" class="tag-link">SEO Services</a>
        <a href="services.php?category=7" class="tag-link">Social Media Marketing</a>
    </div>
</section>

<!-- Include the services-grid.php and pass the query -->

<section class="explore-section">
    <h1>Explore services</h1>
    <div class="explore-services">
    <div class="services-grid">
      <?php foreach ($services as $service): ?>
        <a href="service_exp.php?id=<?= $service['id'] ?>" class="service-link">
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
    </a>
  <?php endforeach; ?>
        
    </div>
</section>

<?php include("../includes/footer.php"); ?>
