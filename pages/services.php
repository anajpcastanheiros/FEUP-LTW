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
    ?>

    <!-- : for the openning bracket -->
    <?php if ($category): ?>
        <!-- like using echo -->
        <h2><?= $category ?></h2>   
    <!-- : for the closing bracket -->
    <?php endif; ?> 

    <?php if ($search): ?>

        <p>Showing results for "<?= $search ?>"</p>   

    <?php endif; ?> 


    <div class="services-grid">
  <?php foreach ($services as $service): ?>
    <div class="service-card">
      <div class="service-card-header">
        <h3><?= htmlspecialchars($service['title']) ?></h3>
        <p class="rating"> 5.0 (499)</p>
      </div>
      <div class="service-card-middle">
        <img src="../images/<?= htmlspecialchars($service['media_url']) ?>" alt="<?= htmlspecialchars($service['title']) ?>">
        <div class="description">
          <p><?= htmlspecialchars($service['description']) ?></p>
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
