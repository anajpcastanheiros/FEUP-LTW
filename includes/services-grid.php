
<div class="services-grid">
      <?php foreach ($services as $service): ?>
        <a href="service_exp.php?id=<?= $service['id'] ?>" class="service-link">
        <div class="service-card">
          <div class="service-card-header">
            <div class="service-title">
              <?php
              switch (strtolower($service['category_id'])) {
                case 1:
                  // Plumbing
                  echo '<i class="fas fa-wrench"></i>';  // Icon for plumbing
                  break;
              case 2:
                  // Electrical
                  echo '<i class="fas fa-bolt"></i>';  // Icon for electrical
                  break;
              case 3:
                  // Painting
                  echo '<i class="fas fa-paint-roller"></i>';  // Icon for painting
                  break;
              case 4:
                  // Carpentry
                  echo '<i class="fas fa-hammer"></i>';  // Icon for carpentry
                  break;
              case 5:
                  // Landscaping
                  echo '<i class="fas fa-leaf"></i>';  // Icon for landscaping
                  break;
              default:
                  echo '<i class="fas fa-cogs"></i>';  // Default icon
          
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