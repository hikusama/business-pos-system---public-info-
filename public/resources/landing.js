// Mobile menu toggle
document.addEventListener('DOMContentLoaded', function () {
    const navToggle = document.getElementById('navToggle');
    const navMenu = document.querySelector('.nav-menu');

    if (navToggle) {
        navToggle.addEventListener('click', function (e) {
            e.stopPropagation();
            navMenu.classList.toggle('active');
        });

        // Close menu when a link is clicked
        const navLinks = navMenu.querySelectorAll('.nav-link');
        navLinks.forEach(link => {
            link.addEventListener('click', function () {
                navMenu.classList.remove('active');
            });
        });

        // Close menu when clicking outside
        document.addEventListener('click', function (event) {
            if (!event.target.closest('.navbar-container')) {
                navMenu.classList.remove('active');
            }
        });
    }

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (href !== '#' && document.querySelector(href)) {
                e.preventDefault();
                document.querySelector(href).scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Active nav link on scroll
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.nav-link');

    window.addEventListener('scroll', () => {
        let current = '';
        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.clientHeight;
            if (window.pageYOffset >= sectionTop - 200) {
                current = section.getAttribute('id');
            }
        });

        navLinks.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href') === `#${current}`) {
                link.classList.add('active');
            }
        });
    });

    // Add product card animation
    const productCards = document.querySelectorAll('.product-card');
    productCards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        setTimeout(() => {
            card.style.transition = 'all 0.3s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });


    const today = new Date();
    const dayOfWeek = today.getDay();
    const currentHour = today.getHours();
    const currentMinute = today.getMinutes();
    const currentTime = currentHour + currentMinute / 60;

    let isOpen = false;
    let openTime = 10; // 10:00 AM
    let closeTime = 21; // 9:00 PM
    let closeTimeFormatted = '9:00 PM';

    // Determine open/close times based on day
    if (dayOfWeek >= 1 && dayOfWeek <= 4) { // Monday - Thursday
        document.getElementById('mtth').classList.add('hrstoday');
        openTime = 10;
        closeTime = 21;
        closeTimeFormatted = '9:00 PM';
        isOpen = currentTime >= openTime && currentTime < closeTime;
    } else if (dayOfWeek === 0 || dayOfWeek === 5) { // Friday & Sunday
        document.getElementById('fns').classList.add('hrstoday');
        openTime = 10;
        closeTime = 20;
        closeTimeFormatted = '8:00 PM';
        isOpen = currentTime >= openTime && currentTime < closeTime;
    } else { // Saturday
        document.getElementById('strd').classList.add('hrstoday');
        openTime = 14; // 2:00 PM
        closeTime = 20.5; // 8:30 PM
        closeTimeFormatted = '8:30 PM';
        isOpen = currentTime >= openTime && currentTime < closeTime;
    }

    // Update until time dynamically
    const untilTime = document.getElementById('untilTime');
    if (untilTime) {
        untilTime.textContent = closeTimeFormatted;
    }

    // Update h4 status text
    const hrsStatus = document.getElementById('hrsStatus');
    if (hrsStatus) {
        hrsStatus.textContent = isOpen ? 'Open Today Until:' : 'Closed Today';
    }

    // Update isopen text
    const isOpenDiv = document.getElementById('isopen');
    if (isOpenDiv) {
        const textElement = isOpenDiv.querySelector('p');
        if (textElement) {
            textElement.textContent = isOpen ? 'We are open today' : 'Sorry, we are closed today';
        }
    }

    // Add open/closed class and update status attribute
    const heroSection = document.getElementById('home');
    if (heroSection) {
        heroSection.classList.add(isOpen ? 'open' : 'closed');
        heroSection.setAttribute('data-status', isOpen ? 'open' : 'closed');
    }

    // Toggle hrs visibility on circle click
    const circleCont = document.querySelector('.circleCont');
    const hrs = document.querySelector('.hrs');
    if (circleCont && hrs) {
        circleCont.style.cursor = 'pointer';
        circleCont.addEventListener('click', function () {
            hrs.classList.toggle('hidden');
            circleCont.classList.toggle('active');
        });
    }
});
