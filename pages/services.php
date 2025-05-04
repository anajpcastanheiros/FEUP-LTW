<?php
    $db = new PDO('sqlite:../database/data.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $db->query("SELECT s.* FROM Services s
      JOIN Users u ON s.user_id = u.id
      WHERE u.role != 'banned'
      ");
    $services = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php
session_start();
if (isset($_SESSION['user_id'])) {
    include("../includes/header2.php");
} else {
    include("../includes/header.php");
}
?>


<section class="services">
    <h1>Explore Services</h1>
    <?php
        $search = $_GET['search'] ?? null;
        $category = $_GET['category'] ?? null;

        if ($category) {
          $stmt = $db->prepare("SELECT s.* FROM Services s
          JOIN Users u ON s.user_id = u.id
          WHERE u.role != 'banned'
          AND category_id = :category");
          $stmt->execute(['category' => $category]);
      } elseif ($search) {
          $stmt = $db->prepare("SELECT s.* FROM Services s
          JOIN Users u ON s.user_id = u.id
          WHERE u.role != 'banned'
          AND title LIKE :search");
          $stmt->execute(['search' => "%$search%"]);
      } else {  
          $stmt = $db->query("SELECT s.* FROM Services s
          JOIN Users u ON s.user_id = u.id
          AND u.role != 'banned'
          ");
      }
      
      $services = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <!-- : for the openning bracket -->
    <?php if ($category): ?>
        <!-- like using echo -->
        <h2><?= htmlspecialchars($category) ?></h2>   
    <!-- : for the closing bracket -->
    <?php endif; ?> 

    <?php if ($search): ?>

        <p>Showing results for "<?= $search ?>"</p>   

    <?php endif; ?> 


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