
<link rel="stylesheet" href="../styles/main.css">

<div class="services-grid">
      <?php foreach ($services as $service): ?>
        <a href="service_exp.php?id=<?= $service['id'] ?>" class="service-link">
        <div class="service-card">
          <div class="service-card-header">
            <div class="service-title">
              <?php
              switch (strtolower($service['category_id'])) {
                case 1:
                  echo '<i class="fas fa-wrench"></i>';
                  break;
              case 2:
                  echo '<i class="fas fa-bolt"></i>';
                  break;
              case 3:
                  echo '<i class="fas fa-paint-roller"></i>';
                  break;
              case 4:
                  echo '<i class="fas fa-hammer"></i>';
                  break;
              case 5:
                  echo '<i class="fas fa-leaf"></i>';
              default:
                  echo '<i class="fas fa-cogs"></i>';
          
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