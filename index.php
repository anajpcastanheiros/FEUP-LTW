<?php include("includes/header.php"); ?>

<section class="hero">
    <div class="hero-left"> 
        <h1>Find your next expert in <span class="changing-text" id="category-name">Plumbing</span></h1>
        <h2>“Hire trusted freelancers at the distance of your fingertips”</h2>

        <form action="services.php" method="get" class="search-bar">
            <i class="fas fa-search search-icon"></i>
            <input type="text" name="search" placeholder="Search for a service..." required>
            <button type="submit">Search</button>
        </form>
        <div class="categories-buttons">
            <a href="pages/services.php?category=1" class="tag-link">Plumbing</a>
            <a href="pages/services.php?category=2" class="tag-link">Electrical</a>
            <a href="pages/services.php?category=3" class="tag-link">Painting</a>
            <a href="pages/services.php?category=4" class="tag-link">Carpentry</a>
            <a href="pages/services.php?category=5" class="tag-link">Landscaping</a>

        </div>
    

    </div>
    <div class="hero-right">
        <img id="category-img-1" class="category-img visible" src="../images/plumbing_1.jpg" alt="Category image">
        <img id="category-img-2" class="category-img" src="../images/plumbing_1.jpg" alt="Category image">
    </div>

</section>

<script src="../scripts/fade-images.js"></script>

<?php include("includes/footer.php"); ?>
