<?php
// Detect current page
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<div class="filters-bar">
    <form method="get" action="">
        <!-- 💸 Price Range Inputs -->
        <div class="custom-dropdown">

            <div class="dropdown-toggle" onclick="toggleDropdown('price-dropdown')">
                Budget <i class="fas fa-chevron-down"></i>
            </div>
            <div class="dropdown-content" id="price-dropdown">
                <label>
                    Min price:
                <div class="price-input-wrapper">
                    <input type="text" name="min_price" placeholder="0" oninput="this.value=this.value.replace(/[^0-9]/g,'')">
                    <span class="currency">€</span>
                </div>
                </label>

                <label>
                    Max price:
                <div class="price-input-wrapper">
                    <input type="text" name="max_price" placeholder="0" oninput="this.value=this.value.replace(/[^0-9]/g,'')">
                    <span class="currency">€</span>
                </div>
                </label>


                <div class="dropdown-actions">
                    <button type="button" onclick="clearPrice()">Clear all</button>
                    <button type="submit" class="apply-btn">Apply</button>
                </div>
            </div>
        </div>

        <div class="custom-dropdown">
            <div class="dropdown-toggle" onclick="toggleDropdown('rating-dropdown')">
                Rating <i class="fas fa-chevron-down"></i>
            </div>
            <div class="dropdown-content" id="rating-dropdown">
                <label class="rating-option">
                <input type="radio" name="rating" value="5"><span>5 stars</span>
                </label>
                <label class="rating-option">
                <input type="radio" name="rating" value="4">
                <span>4 stars & up</span>
                </label>
                <label class="rating-option">
                <input type="radio" name="rating" value="3">
                <span>3 stars & up</span>
                </label>
                <label class="rating-option">
                <input type="radio" name="rating" value="2">
                <span>2 stars & up</span>
                </label>
                <label class="rating-option">
                <input type="radio" name="rating" value="1">
                <span>1 star & up</span>
                </label>
            </div>
            </div>



        <!-- Category Filter (only on homepage2.php) -->
        <?php if ($currentPage === 'homepage2.php'): ?>
            <select name="category">
                <option value="">All categories</option>
                <option value="1">Plumbing</option>
                <option value="2">Electrical</option>
                <option value="3">Painting</option>
                <option value="4">Carpentry</option>
                <option value="5">Landscaping</option>
            </select>
        <?php endif; ?>

        <button type="submit">Apply</button>
    </form>
</div>


<script>

    function toggleDropdown(id) {
    document.querySelectorAll('.dropdown-content').forEach(el => {
        const toggle = el.previousElementSibling;
        if (el.id === id) {
        el.classList.toggle('visible');
        toggle.classList.toggle('open');
        } else {
        el.classList.remove('visible');
        if (toggle) toggle.classList.remove('open');
        }
    });
    }

        // Handle the min and max price input
    function updatePriceLabel() {
    const minPrice = document.getElementById('min_price').value;
    const maxPrice = document.getElementById('max_price').value;

    const priceLabel = document.getElementById('price-label'); // Reference to the label element

    // Update the label text based on the selected range
    if (minPrice && maxPrice) {
        priceLabel.textContent = `Budget: €${minPrice} - €${maxPrice}`;
    } else if (minPrice) {
        priceLabel.textContent = `Budget: From €${minPrice}`;
    } else if (maxPrice) {
        priceLabel.textContent = `Budget: Up to €${maxPrice}`;
    } else {
        priceLabel.textContent = 'Budget'; // Default label if no price is set
    }
    }

    // Listen for input changes on min and max price inputs
    document.getElementById('min_price').addEventListener('input', updatePriceLabel);
    document.getElementById('max_price').addEventListener('input', updatePriceLabel);

    // Clear price inputs when clicking on "Clear all"
    function clearPrice() {
    document.getElementById('min_price').value = '';
    document.getElementById('max_price').value = '';
    updatePriceLabel(); // Reset label after clearing inputs
    }


    // Clear the selection on "Clear all"
    function clearPrice() {
    document.querySelector('input[name="min_price"]').value = '';
    document.querySelector('input[name="max_price"]').value = '';
    }

    // Handle the rating selection (no need for price slider logic)
    const ratingRadios = document.querySelectorAll('input[name="rating"]');
    ratingRadios.forEach(radio => {
    radio.addEventListener('change', () => {
        const selectedValue = radio.nextElementSibling.textContent; // Get the rating text
        console.log(`Selected rating: ${selectedValue}`); // You can use this to update a label or handle further logic
    });
    });



</script>

