const moreButton = document.getElementById('moreButton');
const dropdownMenu = document.getElementById('dropdownMenu');

// Toggle dropdown on button click
moreButton.addEventListener('click', (e) => {
    e.stopPropagation();
    const isExpanded = dropdownMenu.classList.toggle('show');
    moreButton.setAttribute('aria-expanded', isExpanded);
});

// Close dropdown when clicking outside
document.addEventListener('click', (e) => {
    if (!moreButton.contains(e.target) && !dropdownMenu.contains(e.target)) {
        dropdownMenu.classList.remove('show');
        moreButton.setAttribute('aria-expanded', 'false');
    }
});

// Handle menu item clicks
const menuItems = document.querySelectorAll('.menu-item');
menuItems.forEach(item => {
    item.addEventListener('click', (e) => {
        console.log('Menu item clicked:', e.currentTarget.querySelector('.text-wrapper-6').textContent);
        // Add your menu item action here
        dropdownMenu.classList.remove('show');
        moreButton.setAttribute('aria-expanded', 'false');
    });
});

