// resources/js/theme.js
function toggleFAQ(button) {
    const content = button.nextElementSibling;
    const icon = button.querySelector('span');

    if (content.classList.contains('hidden')) {
        content.classList.remove('hidden');
        icon.textContent = '−';
        icon.style.transform = 'rotate(0deg)';
    } else {
        content.classList.add('hidden');
        icon.textContent = '+';
        icon.style.transform = 'rotate(0deg)';
    }
}

// Smooth scrolling for navigation links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Pasang listener ke semua tombol FAQ
document.querySelectorAll('.faq-toggle-btn').forEach(button => {
    button.addEventListener('click', () => toggleFAQ(button));
});