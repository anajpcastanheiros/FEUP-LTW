console.log('Java')

// Function to toggle dropdown visibility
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

// Handle the min and max price input validation
function validatePrice() {
    let minPrice = parseInt(document.getElementById('min_price').value, 10) || 0;
    let maxPrice = parseInt(document.getElementById('max_price').value, 10) || 0;

    // Check if min price is greater than max price
    if (minPrice > maxPrice) {
        // If invalid, show an alert and return false to prevent applying filter
        alert("Min price cannot be greater than max price. Please adjust the range.");
        return false; // Stop the filter application
    }

    // If the validation passes, we can apply the filter
    return true;
}

// Listen for form submission or button click to apply the filter
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('applyFilter').addEventListener('click', function(event) {
        // Prevent form submission if validation fails
        if (!validatePrice()) {
            event.preventDefault();  // Prevent page reload (form submission)
        }
    });

    // Optionally, handle the form submission with custom validation
    const form = document.querySelector('form');
    form.addEventListener('submit', function(event) {
        if (!validatePrice()) {
            event.preventDefault(); // Prevent form from submitting if invalid range
        }
    });
});

document.addEventListener('DOMContentLoaded', function() {
    function clearPrice(event) {
        // Prevent the form from submitting
        event.preventDefault();

        // Reset the filter values to empty strings
        const minPriceInput = document.getElementById('min_price');
        const maxPriceInput = document.getElementById('max_price');
        const ratingSelect = document.querySelector('select[name="rating"]');
        const categorySelect = document.querySelector('select[name="category"]');

        // If they exist, reset their values
        if (minPriceInput) {
            minPriceInput.value = '';
        }
        if (maxPriceInput) {
            maxPriceInput.value = '';
        }
        if (ratingSelect) {
            ratingSelect.value = '';
        }
        if (categorySelect) {
            categorySelect.value = '';
        }
        
        // Submit the form with empty filter values (reload the page)
        //document.querySelector('form').submit();

        window.location.href = 'homepage2.php';
    }

    // Attach the clearPrice function to the button click event
    const clearButton = document.querySelector('button[type="button"][onclick="clearPrice()"]');
    if (clearButton) {
        clearButton.addEventListener('click', clearPrice);
    }
});







document.addEventListener('DOMContentLoaded', function() {
const ratingButtons = document.querySelectorAll('.rating-buttons button');
console.log(ratingButtons);  // This should print the NodeList of buttons
});


const ratingInput = document.getElementById('rating-hidden');
let selectedRating = 0;

document.addEventListener('DOMContentLoaded', function() {
    const ratingButtons = document.querySelectorAll('.rating-buttons button');
    console.log(ratingButtons);  // This should print the NodeList of buttons

    const ratingInput = document.getElementById('rating-hidden');
    let selectedRating = 0;

    ratingButtons.forEach(button => {
        button.addEventListener('click', () => {
            const value = button.dataset.value;
            console.log("Button clicked with value:", value);

            // If the same button is clicked again, unselect it
            if (selectedRating === value) {
                selectedRating = 0;
                ratingInput.value = '';  // Reset the hidden input
                button.classList.remove('selected');
            } else {
                selectedRating = value;
                ratingInput.value = value;  // Set the hidden input value
                ratingButtons.forEach(btn => btn.classList.remove('selected'));  // Remove 'selected' from all buttons
                button.classList.add('selected');  // Add 'selected' to the clicked button
            }
        });
    });
});


const categoryButtons = document.querySelectorAll('.category-buttons button');
const categoryInput = document.getElementById('category-hidden');
let selectedCategory = categoryInput?.value || 0;

categoryButtons.forEach(button => {
  const value = button.dataset.value;
  if (value === selectedCategory) button.classList.add('selected');

  button.addEventListener('click', () => {
    if (selectedCategory === value) {
      selectedCategory = 0;
      categoryInput.value = '';
      button.classList.remove('selected');
    } else {
      selectedCategory = value;
      categoryInput.value = value;
      categoryButtons.forEach(btn => btn.classList.remove('selected'));
      button.classList.add('selected');
    }
  });
});


