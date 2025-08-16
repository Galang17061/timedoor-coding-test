// Animation on page load
document.addEventListener('DOMContentLoaded', function() {
    // Add fade-in class to elements
    const animatedElements = document.querySelectorAll('.card, .table-container, .form-group');
    animatedElements.forEach((el, index) => {
        el.classList.add('fade-in');
        el.style.opacity = '0';
        el.classList.add(`animate-delay-${(index % 3) + 1}`);
    });

    // Active page highlight
    const currentPath = window.location.pathname;
    const navLinks = document.querySelectorAll('.nav-links a');
    navLinks.forEach(link => {
        if (currentPath.includes(link.getAttribute('href'))) {
            link.classList.add('active');
        }
    });
});
