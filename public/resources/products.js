// Products Page JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // Add animation to product cards
    const productCards = document.querySelectorAll('.product-card');
    productCards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        setTimeout(() => {
            card.style.transition = 'all 0.3s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 50);
    });
    
    // Handle category filter clicks
    document.querySelectorAll('.category-filter a').forEach(link => {
        link.addEventListener('click', function(e) {
            // Navigation handled by links
        });
    });
    
    // Pagination button hover effects
    document.querySelectorAll('.page-num, .btn-page').forEach(btn => {
        btn.addEventListener('mouseenter', function() {
            if (!this.classList.contains('disabled')) {
                this.style.transform = 'scale(1.05)';
            }
        });
        btn.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
    });
});
