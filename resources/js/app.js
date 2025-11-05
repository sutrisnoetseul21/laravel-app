// Import file bootstrap default Laravel (jika ada)
// import './bootstrap';
import Alpine from 'alpinejs';
window.Alpine = Alpine;
Alpine.start();
// Script dari versi1.html

function toggleFAQ(button) {
    const content = button.nextElementSibling;
    const icon = button.querySelector('span.faq-icon'); // Kita beri class agar lebih spesifik
    
    if (content.classList.contains('hidden')) {
        content.classList.remove('hidden');
        icon.textContent = '−';
    } else {
        content.classList.add('hidden');
        icon.textContent = '+';
    }
}

// Buat fungsi toggleFAQ bisa diakses global oleh HTML
window.toggleFAQ = toggleFAQ;

// Smooth scrolling for navigation links
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            const target = document.querySelector(targetId);
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
});