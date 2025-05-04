// function toggleDrawer() {
//     const drawer = document.getElementById('drawer');
//     const body = document.body;
//     drawer.classList.toggle('open');
//     body.classList.toggle('drawer-open'); // Prevent scrolling of the body when the drawer is open
//   }

  
//   function toggleDrawer() {
//     const drawer = document.getElementById('drawer');
//     const button = document.querySelector('.open-btn'); // Get the drawer button
//     drawer.classList.toggle('open');
    
//     // Toggle a class on the button to hide/show it based on the drawer state
//     if (drawer.classList.contains('open')) {
//         button.classList.add('hidden'); // Hide the button when the drawer is open
//     } else {
//         button.classList.remove('hidden'); // Show the button when the drawer is closed
//     }
// }


function toggleDropdown() {
  const dropdownList = document.querySelector('.dropdown-list');
  dropdownList.classList.toggle('show'); // Toggle the visibility of the dropdown
}

function toggleDrawer() {
  const drawer = document.getElementById('drawer');
  const button = document.querySelector('.open-btn');
  drawer.classList.toggle('open');
  if (drawer.classList.contains('open')) {
      button.classList.add('hidden');
  } else {
      button.classList.remove('hidden');
  }
}
