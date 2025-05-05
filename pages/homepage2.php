<?php include("../includes/header2.php"); ?>

<?php
    ini_set('display_errors', 1);
    error_reporting(E_ALL);    

    // Assuming you have a connection to your database
    $db = new PDO('sqlite:../database/data.db'); // Adjust path as necessary
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Step 1: Retrieve filter parameters from the URL
    $min_price = isset($_GET['min_price']) ? $_GET['min_price'] : 0;
    $max_price = isset($_GET['max_price']) ? $_GET['max_price'] : 10000; // Default max value
    $rating = isset($_GET['rating']) ? $_GET['rating'] : null;
    $category = isset($_GET['category']) ? $_GET['category'] : null;

    // Step 2: Build the SQL query with the filters
    $query = "SELECT * FROM services WHERE price >= :min_price AND price <= :max_price";

    // Add rating filter if provided
    if (!empty($rating)) {
        $query .= " AND rating >= :rating";
    }

    // Add category filter if provided
    if (!empty($category)) {
        $query .= " AND category_id = :category";
    }

    // Prepare the query
    $stmt = $db->prepare($query);

    // Prepare and execute the query
    $params = [
        ':min_price' => $min_price,
        ':max_price' => $max_price
    ];
    
    if (!empty($rating)) {
        $params[':rating'] = $rating;
    }
    
    if (!empty($category)) {
        $params[':category'] = $category;
    }
    

    $stmt->execute($params);

    // Step 3: Fetch the filtered services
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
        <a href="services.php?category=1" class="tag-link">Plumbing</a>
        <a href="services.php?category=2" class="tag-link">Electrical</a>
        <a href="services.php?category=3" class="tag-link">Painting</a>
        <a href="services.php?category=4" class="tag-link">Carpentry</a>
        <a href="services.php?category=5" class="tag-link">Landscaping</a>
    </div>
</section>


<section class="explore-section">
    <h1>Explore services</h1>
    <div class="explore-services">
        <?php include("../includes/filters.php"); ?>
        <?php include("../includes/services-grid.php"); ?>
    </div>
</section>

<?php include("../includes/footer.php"); ?>
