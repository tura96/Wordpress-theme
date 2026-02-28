/**
 * Carousel using Swiper.js
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize clients carousel with Swiper
    const clientsSwiper = new Swiper('.clients-swiper', {
        loop: true,
        slidesPerView: 1,
        spaceBetween: 10,
        // Responsive breakpoints
        breakpoints: {
            // when window width is >= 320px
            320: {
            slidesPerView: 2,
            spaceBetween: 20
            },
            // when window width is >= 480px
            480: {
            slidesPerView: 3,
            spaceBetween: 30
            },
            // when window width is >= 640px
            640: {
            slidesPerView: 4,
            spaceBetween: 40
            }
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        autoplay: {
            delay: 2000,
            disableOnInteraction: false,
        },
        keyboard: {
            enabled: true,
        },
    });

    // Initialize image carousels
    const imageCarousels = document.querySelectorAll('.image-carousel');
    imageCarousels.forEach(function(carousel) {
        initCarousel(carousel);
    });
});

function initCarousel(carousel) {
    const slides = carousel.querySelectorAll('.carousel-slide');
    const indicators = carousel.querySelectorAll('.indicator');
    const prevBtn = carousel.querySelector('.prev-btn');
    const nextBtn = carousel.querySelector('.next-btn');
    
    let currentSlide = 0;
    
    // Only initialize if there are multiple slides
    if (slides.length <= 1) {
        return;
    }
    
    // Update active slide
    function updateSlide(index) {
        // Hide all slides
        slides.forEach(function(slide, i) {
            slide.classList.toggle('active', i === index);
        });
        
        // Update indicators
        indicators.forEach(function(indicator, i) {
            indicator.classList.toggle('active', i === index);
        });
        
        currentSlide = index;
    }
    
    // Initialize first slide as active
    updateSlide(0);
    
    // Previous slide
    function prevSlide() {
        const newIndex = currentSlide === 0 ? slides.length - 1 : currentSlide - 1;
        updateSlide(newIndex);
    }
    
    // Next slide
    function nextSlide() {
        const newIndex = currentSlide === slides.length - 1 ? 0 : currentSlide + 1;
        updateSlide(newIndex);
    }
    
    // Event listeners for navigation buttons
    if (prevBtn) {
        prevBtn.addEventListener('click', prevSlide);
    }
    
    if (nextBtn) {
        nextBtn.addEventListener('click', nextSlide);
    }
    
    // Event listeners for indicators
    indicators.forEach(function(indicator, index) {
        indicator.addEventListener('click', function() {
            updateSlide(index);
        });
    });
    
    // Auto-play carousel (optional)
    let autoplayInterval;
    
    function startAutoplay() {
        autoplayInterval = setInterval(nextSlide, 5000); // 5 seconds
    }
    
    function stopAutoplay() {
        clearInterval(autoplayInterval);
    }
    
    // Start autoplay
    startAutoplay();
    
    // Pause autoplay on hover
    carousel.addEventListener('mouseenter', stopAutoplay);
    carousel.addEventListener('mouseleave', startAutoplay);
    
    // Keyboard navigation
    document.addEventListener('keydown', function(e) {
        if (carousel.matches(':hover')) {
            if (e.key === 'ArrowLeft') {
                prevSlide();
            } else if (e.key === 'ArrowRight') {
                nextSlide();
            }
        }
    });
    
    // Touch/swipe support for mobile
    let touchStartX = 0;
    let touchEndX = 0;
    
    carousel.addEventListener('touchstart', function(e) {
        touchStartX = e.changedTouches[0].screenX;
    });
    
    carousel.addEventListener('touchend', function(e) {
        touchEndX = e.changedTouches[0].screenX;
        handleSwipe();
    });
    
    function handleSwipe() {
        const swipeThreshold = 50;
        const diff = touchStartX - touchEndX;
        
        if (Math.abs(diff) > swipeThreshold) {
            if (diff > 0) {
                // Swiped left, show next slide
                nextSlide();
            } else {
                // Swiped right, show previous slide
                prevSlide();
            }
        }
    }
}