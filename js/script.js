
// ===========================
// Preloader
//============================

setTimeout(function () {
    const preloader = document.getElementById('preloader');
    preloader.style.opacity = '0';
    setTimeout(function () {
        preloader.style.display = 'none';
    }, 1500);
}, 5000);
function initPreloader() {
    const preloader = document.getElementById('preloader');

    if (!preloader) return;

    // Hide preloader after page loads
    function hidePreloader() {
        preloader.classList.add('fade-out');

        // Remove preloader from DOM after animation
        setTimeout(() => {
            if (preloader && preloader.parentNode) {
                preloader.parentNode.removeChild(preloader);
            }
        }, 500);
    }



    // Wait for all content to load
    if (document.readyState === 'complete') {
        // Page already loaded
        setTimeout(hidePreloader, 1500); // Show for at least 1.5 seconds
    } else {
        // Wait for page to load
        window.addEventListener('load', () => {
            setTimeout(hidePreloader, 3500); // Show for at least 3.5 seconds
        });
    }

    // Fallback: hide after 5 seconds maximum
    setTimeout(hidePreloader, 5000);
}


// ==========================================
// GLOBAL VARIABLES AND CONFIGURATION
// ==========================================
const CONFIG = {
    animationDuration: 300,
    scrollOffset: 80,
    statsAnimationSpeed: 50,
    debounceDelay: 250,
    apiEndpoint: '/api/contact' // For future backend integration
};

// ==========================================
// UTILITY FUNCTIONS
// ==========================================

/**
 * Debounce function to limit function calls
 * @param {Function} func - Function to debounce
 * @param {number} wait - Wait time in milliseconds
 * @returns {Function} Debounced function
 */
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

/**
 * Throttle function to limit function calls
 * @param {Function} func - Function to throttle
 * @param {number} limit - Time limit in milliseconds
 * @returns {Function} Throttled function
 */
function throttle(func, limit) {
    let inThrottle;
    return function () {
        const args = arguments;
        const context = this;
        if (!inThrottle) {
            func.apply(context, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    };
}

/**
 * Check if element is in viewport
 * @param {Element} element - DOM element to check
 * @returns {boolean} True if element is in viewport
 */
function isInViewport(element) {
    const rect = element.getBoundingClientRect();
    const windowHeight = window.innerHeight || document.documentElement.clientHeight;
    const windowWidth = window.innerWidth || document.documentElement.clientWidth;

    // Element is visible if any part of it is in the viewport
    return (
        // rect.top >= 0 &&
        // rect.left >= 0 &&
        // rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
        // rect.right <= (window.innerWidth || document.documentElement.clientWidth)
        rect.bottom >= 0 &&
        rect.top <= windowHeight &&
        rect.right >= 0 &&
        rect.left <= windowWidth
    );
}

/**
 * Animate number from start to end
 * @param {Element} element - Element containing the number
 * @param {number} start - Starting number
 * @param {number} end - Ending number
 * @param {number} duration - Animation duration in milliseconds
 */
function animateNumber(element, start, end, duration) {
    const startTime = performance.now();
    const difference = end - start;

    function updateNumber(currentTime) {
        const elapsed = currentTime - startTime;
        const progress = Math.min(elapsed / duration, 1);

        // Easing function for smooth animation
        const easeOutCubic = 1 - Math.pow(1 - progress, 3);
        const current = Math.floor(start + (difference * easeOutCubic));

        element.textContent = current.toLocaleString();

        if (progress < 1) {
            requestAnimationFrame(updateNumber);
        } else {
            element.textContent = end.toLocaleString();
        }
    }

    requestAnimationFrame(updateNumber);
}

// ==========================================
// NAVIGATION FUNCTIONALITY
// ==========================================

/**
 * Initialize navigation functionality
 */
function initNavigation() {
    const navbar = document.querySelector('.navbar');
    const navLinks = document.querySelectorAll('.nav-link');

    // Navbar background on scroll
    function handleScroll() {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    }

    // Smooth scroll for navigation links
    function smoothScroll(e) {
        const href = e.target.getAttribute('href');

        // Only handle internal links
        if (href && href.startsWith('#')) {
            e.preventDefault();
            const target = document.querySelector(href);

            if (target) {
                const offsetTop = target.offsetTop - CONFIG.scrollOffset;
                window.scrollTo({
                    top: offsetTop,
                    behavior: 'smooth'
                });
            }
        }
    }

    // Add event listeners
    window.addEventListener('scroll', throttle(handleScroll, 100));

    navLinks.forEach(link => {
        link.addEventListener('click', smoothScroll);
    });

    // Mobile menu close on click
    const navbarCollapse = document.querySelector('.navbar-collapse');
    const navbarToggler = document.querySelector('.navbar-toggler');

    if (navbarCollapse && navbarToggler) {
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                if (navbarCollapse.classList.contains('show')) {
                    navbarToggler.click();
                }
            });
        });
    }
}

// ==========================================
// STATISTICS ANIMATION
// ==========================================

/**
 * Initialize statistics counter animation
 */
function initStatsAnimation() {
    const statNumbers = document.querySelectorAll('.stat-number');
    let animated = false;

    function checkStatsVisibility() {
        if (animated) return;

        const statsSection = document.querySelector('.stats-section');
        if (!statsSection || !isInViewport(statsSection)) return;

        animated = true;

        statNumbers.forEach(element => {
            const target = parseInt(element.getAttribute('data-target'));
            if (target) {
                animateNumber(element, 0, target, 2000);
            }
        });
    }

    // Check on scroll and initial load
    window.addEventListener('scroll', throttle(checkStatsVisibility, 100));
    setTimeout(checkStatsVisibility, 500); // Check after page load
}

// ==========================================
// FORM HANDLING
// ==========================================

/**
 * Initialize contact form functionality
 */
function initContactForm() {
    const contactForm = document.getElementById('contactForm');

    if (!contactForm) return;

    // Form validation
    function validateForm(formData) {
        const errors = [];

        // // Required fields validation
        // const requiredFields = ['firstName', 'lastName', 'email', 'phone', 'subject', 'message'];
        // requiredFields.forEach(field => {
        //     if (!formData.get(field) || formData.get(field).trim() === '') {
        //         errors.push(`${field.charAt(0).toUpperCase() + field.slice(1)} is required`);
        //     }
        // });

        // Email validation
        const email = formData.get('email');
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (email && !emailRegex.test(email)) {
            errors.push('Please enter a valid email address');
        }

        // Phone validation (if provided)
        const phone = formData.get('phone');
        if (phone) {
            const phoneRegex = /^[\+]?[0-9][\d]{0,15}$/;
            if (!phoneRegex.test(phone.replace(/[\s\-\(\)]/g, ''))) {
                errors.push('Please enter a valid phone number');
            }
        }

        return errors;
    }

    // Display form messages
    function showFormMessage(message, type = 'info') {
        // Remove existing message
        const existingMessage = contactForm.querySelector('.form-message');
        if (existingMessage) {
            existingMessage.remove();
        }

        // Create new message
        const messageDiv = document.createElement('div');
        messageDiv.className = `alert alert-${type} form-message`;
        messageDiv.innerHTML = message;

        // Insert at the beginning of the form
        contactForm.insertBefore(messageDiv, contactForm.firstChild);

        // Scroll to message
        messageDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });

        // Auto-remove success messages after 5 seconds
        if (type === 'success') {
            setTimeout(() => {
                if (messageDiv.parentNode) {
                    messageDiv.remove();
                }
            }, 5000);
        }
    }

    // Handle form submission
    async function handleSubmit(e) {
        e.preventDefault();

        const submitButton = contactForm.querySelector('button[type="submit"]');
        const originalText = submitButton.innerHTML;

        try {
            // Show loading state
            submitButton.innerHTML = '<span class="spinner me-2"></span>Sending...';
            submitButton.disabled = true;

            // Get form data
            const formData = new FormData(contactForm);

            // Validate form
            const errors = validateForm(formData);
            if (errors.length > 0) {
                throw new Error(errors.join('<br>'));
            }

            // Simulate API call (replace with actual endpoint)
            await new Promise(resolve => setTimeout(resolve, 2000));

            // Show success message
            showFormMessage(
                '<i class="fas fa-check-circle me-2"></i><strong>Message sent successfully!</strong><br>We\'ll get back to you within 24 hours.',
                'success'
            );

            // Reset form
            contactForm.reset();

        } catch (error) {
            // Show error message
            showFormMessage(
                `<i class="fas fa-exclamation-triangle me-2"></i><strong>Error:</strong><br>${error.message}`,
                'danger'
            );
        } finally {
            // Restore button state
            submitButton.innerHTML = originalText;
            submitButton.disabled = false;
        }
    }

    // Handle form submission - Removed fake API simulation to allow PHP handling
    /*
    contactForm.addEventListener('submit', handleSubmit);
    */

    // Real-time validation feedback
    const inputs = contactForm.querySelectorAll('input, select, textarea');
    inputs.forEach(input => {
        input.addEventListener('blur', function () {
            validateField(this);
        });

        input.addEventListener('input', debounce(function () {
            if (this.classList.contains('is-invalid')) {
                validateField(this);
            }
        }, CONFIG.debounceDelay));
    });

    function validateField(field) {
        const value = field.value.trim();
        const isRequired = field.hasAttribute('required');

        // Remove existing validation classes and feedback
        field.classList.remove('is-valid', 'is-invalid');
        const existingFeedback = field.parentNode.querySelector('.invalid-feedback, .valid-feedback');
        if (existingFeedback) {
            existingFeedback.remove();
        }

        // Skip validation if field is empty and not required
        if (!value && !isRequired) {
            return;
        }

        let isValid = true;
        let message = '';

        // Required field validation
        if (isRequired && !value) {
            isValid = false;
            message = 'This field is required';
        }

        // Email validation
        if (field.type === 'email' && value) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(value)) {
                isValid = false;
                message = 'Please enter a valid email address';
            }
        }

        // Phone validation
        if (field.type === 'tel' && value) {
            const phoneRegex = /^[\+]?[0-9][\d]{0,15}$/;
            if (!phoneRegex.test(value.replace(/[\s\-\(\)]/g, ''))) {
                isValid = false;
                message = 'Please enter a valid phone number';
            }
        }

        // Apply validation styling
        if (isValid) {
            field.classList.add('is-valid');
        } else {
            field.classList.add('is-invalid');

            // Add feedback message
            const feedback = document.createElement('div');
            feedback.className = 'invalid-feedback';
            feedback.textContent = message;
            field.parentNode.appendChild(feedback);
        }
    }
}

// ==========================================
// SCROLL ANIMATIONS
// ==========================================

/**
 * Initialize scroll-based animations
 */
function initScrollAnimations() {
    const animatedElements = document.querySelectorAll('.feature-card, .game-card, .console-card, .service-card, .pricing-card, .contact-card, .gallery-item, .category-card, .category-card-large, .game-tile, .feature-item, .event-type-card, .service-feature');
    function checkAnimations() {
        animatedElements.forEach((element, index) => {
            if (isInViewport(element) && !element.classList.contains('animate-fadeInUp')) {
                // Add staggered delay for gallery items
                if (element.classList.contains('gallery-item')) {
                    setTimeout(() => {
                        element.classList.add('animate-fadeInUp');
                    }, index * 100);
                } else {
                    element.classList.add('animate-fadeInUp');
                }
            }
        });
    }

    // Enhanced viewport check for better performance
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && !entry.target.classList.contains('animate-fadeInUp')) {
                    entry.target.classList.add('animate-fadeInUp');
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '50px'
        });

        animatedElements.forEach(element => {
            observer.observe(element);
        });
    } else {
        // Fallback for older browsers
        window.addEventListener('scroll', throttle(checkAnimations, 100));
        setTimeout(checkAnimations, 100);
    }
}

// ==========================================
// INTERACTIVE ELEMENTS
// ==========================================

/**
 * Initialize interactive hover effects
 */
function initInteractiveEffects() {
    // Card hover effects
    const cards = document.querySelectorAll('.feature-card, .game-card, .console-card, .service-card, .pricing-card, .contact-card, .gallery-item, .category-card, .category-card-large, .game-tile, .feature-item, .event-type-card, .service-feature');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function () {
            if (!this.classList.contains('gallery-item')) {
                this.style.transform = 'translateY(-10px)';
            }
        });

        card.addEventListener('mouseleave', function () {
            if (!this.classList.contains('gallery-item')) {
                this.style.transform = 'translateY(0)';
            }
        });
    });

    // Gallery click functionality - removed annoying alert
    // const galleryItems = document.querySelectorAll('.gallery-item');
    // galleryItems.forEach(item => { ... });

    // Button ripple effect
    const buttons = document.querySelectorAll('.btn');

    buttons.forEach(button => {
        button.addEventListener('click', function (e) {
            const ripple = document.createElement('span');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;

            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';
            ripple.classList.add('ripple');

            this.appendChild(ripple);

            setTimeout(() => {
                ripple.remove();
            }, 600);
        });
    });
}

// ==========================================
// PERFORMANCE OPTIMIZATION
// ==========================================

/**
 * Lazy load images when they come into viewport
 */
function initLazyLoading() {
    // This would be used for actual images when they're added
    const lazyImages = document.querySelectorAll('img[data-src]');

    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.remove('lazy');
                    imageObserver.unobserve(img);
                }
            });
        });

        lazyImages.forEach(img => imageObserver.observe(img));
    } else {
        // Fallback for browsers without IntersectionObserver
        lazyImages.forEach(img => {
            img.src = img.dataset.src;
            img.classList.remove('lazy');
        });
    }
}

// ==========================================
// ACCESSIBILITY ENHANCEMENTS
// ==========================================

/**
 * Initialize accessibility features
 */
function initAccessibility() {
    // Skip to main content link
    const skipLink = document.createElement('a');
    skipLink.href = '#main-content';
    skipLink.className = 'skip-link sr-only sr-only-focusable';
    skipLink.textContent = 'Skip to main content';
    document.body.insertBefore(skipLink, document.body.firstChild);

    // Keyboard navigation for cards
    const interactiveCards = document.querySelectorAll('.category-card, .game-card');

    interactiveCards.forEach(card => {
        // Make cards focusable
        card.setAttribute('tabindex', '0');

        // Handle Enter and Space key presses
        card.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                const link = this.querySelector('a');
                if (link) {
                    link.click();
                }
            }
        });
    });

    // Enhanced focus indicators
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Tab') {
            document.body.classList.add('using-keyboard');
        }
    });

    document.addEventListener('mousedown', function () {
        document.body.classList.remove('using-keyboard');
    });
}

// ==========================================
// ERROR HANDLING
// ==========================================

/**
 * Global error handler
 */
function initErrorHandling() {
    window.addEventListener('error', function (e) {
        console.error('JavaScript Error:', e.error);

        // In production, you might want to send errors to a logging service
        // logError(e.error);
    });

    window.addEventListener('unhandledrejection', function (e) {
        console.error('Unhandled Promise Rejection:', e.reason);
        e.preventDefault();
    });
}

// ==========================================
// INITIALIZATION
// ==========================================

/**
 * Initialize all functionality when DOM is ready
 */
function init() {
    try {
        console.log('🎮 Initializing Greed Island Gaming Lounge...');

        // Initialize preloader first
        initPreloader();

        // Core functionality
        initNavigation();
        initContactForm();
        initStatsAnimation();
        initScrollAnimations();
        initInteractiveEffects();

        // Performance and accessibility
        initLazyLoading();
        initAccessibility();
        initErrorHandling();

        console.log('✅ Greed Island Gaming Lounge initialized successfully!');

        // Add loaded class to body for CSS animations
        document.body.classList.add('loaded');

    } catch (error) {
        console.error('❌ Error initializing Greed Island Gaming Lounge:', error);
    }
}

// ==========================================
// DOM READY AND LOAD EVENTS
// ==========================================

// Initialize when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
} else {
    init();
}

// Additional setup after everything is loaded
window.addEventListener('load', function () {
    // Remove any loading states
    const loadingElements = document.querySelectorAll('.loading');
    loadingElements.forEach(element => {
        element.classList.remove('loading');
    });

    // Trigger any final animations
    document.body.classList.add('fully-loaded');
});



// ==========================================
// CSS FOR RIPPLE EFFECT
// ==========================================

// Add CSS for ripple effect
// const rippleCSS = `
// .btn {
//     position: relative;
//     overflow: hidden;
// }

// .ripple {
//     position: absolute;
//     border-radius: 50%;
//     background: rgba(255, 255, 255, 0.6);
//     transform: scale(0);
//     animation: ripple-animation 0.6s linear;
//     pointer-events: none;
// }

// @keyframes ripple-animation {
//     to {
//         transform: scale(4);
//         opacity: 0;
//     }
// }

// .skip-link {
//     position: absolute;
//     top: -40px;
//     left: 6px;
//     background: hsl(var(--primary));
//     color: white;
//     padding: 8px;
//     text-decoration: none;
//     border-radius: 4px;
//     z-index: 9999;
// }

// .skip-link:focus {
//     top: 6px;
// }

// .using-keyboard *:focus {
//     outline: 2px solid hsl(var(--primary)) !important;
//     outline-offset: 2px !important;
// }
// `;

// Inject CSS
const style = document.createElement('style');
style.textContent = rippleCSS;
document.head.appendChild(style);
