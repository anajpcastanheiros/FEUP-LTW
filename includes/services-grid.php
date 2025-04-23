<?php
    $db = new PDO('sqlite:../database/data.db'); // Adjust path as necessary
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // If no query is provided, use a default one (random services)
    $query = isset($query) ? $query : "SELECT * FROM services ORDER BY RANDOM() LIMIT 6";
    
    // Execute the query
    $stmt = $db->query($query);
    $services = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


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