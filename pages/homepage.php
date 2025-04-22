<?php include("../includes/header.php"); ?>

<section class="hero">
    <div class="hero-left"> 
        <h1>Find your next expert in <span class="changing-text">Design</span></h1>
        <h2>“Hire trusted freelancers at the distance of your fingertips”</h2>

        <form action="services.php" method="get" class="search-bar">
            <i class="fas fa-search search-icon"></i>
            <input type="text" name="search" placeholder="Search for a service..." required>
            <button type="submit">Search</button>
        </form>
        <div class="categories-buttons">
            <a href="services.php?category=1" class="tag-link">Web Development</a>
            <a href="services.php?category=2" class="tag-link">Writing</a>
            <a href="services.php?category=3" class="tag-link">Video Editing</a>
            <a href="services.php?category=4" class="tag-link">Graphic Design</a>
            <a href="services.php?category=5" class="tag-link">Photography</a>
            <a href="services.php?category=6" class="tag-link">SEO Services</a>
            <a href="services.php?category=7" class="tag-link">Social Media Marketing</a>

        </div>


    </div>
    <div class="hero-right">
        <img src="../images/designer.jpg" alt="Designer working">
    </div>
</section>



<?php include("../includes/footer.php"); ?>
