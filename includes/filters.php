<?php
// Detect current page
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<div class="filters-bar">
    <form id="filters-form" method="get" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>">
        <div class="custom-dropdown">

            <div class="dropdown-toggle" onclick="toggleDropdownF('price-dropdown')">
                Budget <i class="fas fa-chevron-down"></i>
            </div>
            <div class="dropdown-content" id="price-dropdown">
                <label>
                    Min price:
                <div class="price-input-wrapper">
                    <input type="text" id="min_price" name="min_price" placeholder="0" value="<?= isset($_GET['min_price']) ? htmlspecialchars($_GET['min_price']) : '' ?>">
                    <span class="currency">€</span>
                </div>
                </label>

                <label>
                    Max price:
                <div class="price-input-wrapper">
                    <input type="text" id="max_price" name="max_price" placeholder="0" value="<?= isset($_GET['max_price']) ? htmlspecialchars($_GET['max_price']) : '' ?>">
                    <span class="currency">€</span>
                </div>
                </label>

                <div class="dropdown-actions">
                    <button type="button" id="clear-price-btn" onclick="clearPrice()">Clear all</button>
                </div>
            </div>
        </div>

        <div class="custom-dropdown">
            <div class="dropdown-toggle" onclick="toggleDropdownF('rating-dropdown')">
                Rating <i class="fas fa-chevron-down"></i>
            </div>
            <div class="dropdown-content" id="rating-dropdown">
                <div class="rating-buttons">
                    <button type="button" data-value="5">★★★★★</button>
                    <button type="button" data-value="4">★★★★☆</button>
                    <button type="button" data-value="3">★★★☆☆</button>
                    <button type="button" data-value="2">★★☆☆☆</button>
                    <button type="button" data-value="1">★☆☆☆☆</button>
                </div>
                <input type="hidden" name="rating" id="rating-hidden" value="">
            </div>

            </div>



        <?php if ($currentPage === 'homepage.php'): ?>
            <div class="custom-dropdown">
            <div class="dropdown-toggle" onclick="toggleDropdownF('category-dropdown')">
                Categories <i class="fas fa-chevron-down"></i>
            </div>
            <div class="dropdown-content" id="category-dropdown">
                <div class="category-buttons">
                <button type="button" data-value="1">Plumbing</button>
                <button type="button" data-value="2">Electrical</button>
                <button type="button" data-value="3">Painting</button>
                <button type="button" data-value="4">Carpentry</button>
                <button type="button" data-value="5">Landscaping</button>
                </div>
                <input type="hidden" name="category" id="category-hidden" value="<?= isset($_GET['category']) ? htmlspecialchars($_GET['category']) : '' ?>">
            </div>
            </div>

            <?php endif; ?>

        <button type="submit" id="applyFilter">Apply</button>
    </form>
</div>

<script src="../scripts/filters.js"></script>


