// Mobile Menu Toggle
const menuBtn = document.getElementById('menu-btn');
const mobileMenu = document.getElementById('mobile-menu');
const mobileMenuOverlay = document.getElementById('mobile-menu-overlay');
const closeMenuBtn = document.getElementById('close-menu-btn');

function openMenu() {
    if (mobileMenu && mobileMenuOverlay) {
        mobileMenuOverlay.classList.remove('hidden');
        // Small delay to allow display:block to apply before opacity transition
        setTimeout(() => {
            mobileMenuOverlay.classList.remove('opacity-0');
            mobileMenu.classList.remove('translate-x-full');
        }, 10);
    }
}

function closeMenu() {
    if (mobileMenu && mobileMenuOverlay) {
        mobileMenu.classList.add('translate-x-full');
        mobileMenuOverlay.classList.add('opacity-0');
        setTimeout(() => {
            mobileMenuOverlay.classList.add('hidden');
        }, 300); // Match transition duration
    }
}

if (menuBtn) {
    menuBtn.addEventListener('click', openMenu);
}

if (closeMenuBtn) {
    closeMenuBtn.addEventListener('click', closeMenu);
}

if (mobileMenuOverlay) {
    mobileMenuOverlay.addEventListener('click', closeMenu);
}

document.querySelectorAll('#mobile-menu a').forEach(link => {
    link.addEventListener('click', closeMenu);
});

// SCROLL ANIMATION LOGIC (Intersection Observer)
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('fade-in-up');
            observer.unobserve(entry.target);
        }
    });
}, {
    threshold: 0.1,
});

document.querySelectorAll('.animate-on-scroll').forEach(element => {
    observer.observe(element);
});

// Hero Staggered Animation
document.querySelectorAll('.hero-bg span, .hero-bg h1, .hero-bg p, .hero-bg div').forEach(element => {
    // Check if the element contains the animation-delay class
    if (element.className.includes('[animation-delay:')) {
        // Extract the delay value
        const delayMatch = element.className.match(/\[animation-delay:([^\]]+)\]/);
        if (delayMatch && delayMatch[1]) {
            element.style.animationDelay = delayMatch[1];
            element.classList.add('fade-in-up');
        }
    }
});

// Hero Background Carousel
const heroBg = document.querySelector('.hero-bg');
if (heroBg) {
    const images = [
        'assets/images/pexels-chanwalrus-958545.jpg',
        'assets/images/pexels-igor-starkov-233202-914388.jpg',
        'assets/images/pexels-itfeelslikefilm-590477.jpg',
        'assets/images/pexels-mali-64208.jpg',
        'assets/images/pexels-robinstickel-70497.jpg',
        'assets/images/pexels-valeriya-1484516.jpg'
    ];

    let currentImageIndex = 0;

    // Preload images
    images.forEach(src => {
        const img = new Image();
        img.src = src;
    });

    function changeBackground() {
        currentImageIndex = (currentImageIndex + 1) % images.length;
        const imageUrl = images[currentImageIndex];
        heroBg.style.backgroundImage = `linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.6)), url('${imageUrl}')`;
    }

    // Change background every 5 seconds
    setInterval(changeBackground, 5000);
}