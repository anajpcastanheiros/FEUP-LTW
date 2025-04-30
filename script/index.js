console.log("Category changer script loaded!");

document.addEventListener("DOMContentLoaded", function () {
    const categories = [
      { name: 'Plumbing', image: '../images/plumbing_1.jpg' },
      { name: 'Electrical', image: '../images/electrical_1.jpg' },
      { name: 'Painting', image: '../images/painting_1.jpg' },
      { name: 'Carpentry', image: '../images/carpentry_1.jpg' },
      { name: 'Landscaping', image: '../images/landscaping_1.jpg' }
    ];
  
    let currentCategoryIndex = 0;
    let isPrimaryVisible = true;
  
    const img1 = document.getElementById('category-img-1');
    const img2 = document.getElementById('category-img-2');
    const categoryName = document.getElementById('category-name');
  
    function changeCategory() {
      currentCategoryIndex = (currentCategoryIndex + 1) % categories.length;
      const category = categories[currentCategoryIndex];
  
      categoryName.textContent = category.name;
  
      const nextImg = isPrimaryVisible ? img2 : img1;
      const currentImg = isPrimaryVisible ? img1 : img2;
  
      nextImg.src = category.image;
  
      // Wait until the next image is loaded before switching
      nextImg.onload = () => {
        nextImg.classList.add('visible');
        currentImg.classList.remove('visible');
        isPrimaryVisible = !isPrimaryVisible;
      };
    }
  
    // Initialize first image
    img1.classList.add('visible');
    img2.classList.remove('visible');
  
    setInterval(changeCategory, 5000);
  });
  






