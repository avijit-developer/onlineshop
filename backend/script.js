// Initialize WOW.js with faster animation duration
new WOW({
    animateClass: 'animate__animated',
    offset: 100,
    mobile: true,
    live: true,
    duration: 0.6
}).init();

// Initialize Owl Carousel for Testimonials
$(document).ready(function() {
    $('.testimonial-carousel').owlCarousel({
        loop: true,
        margin: 30,
        nav: true,
        dots: true,
        autoplay: true,
        autoplayTimeout: 5000,
        autoplayHoverPause: true,
        responsive: {
            0: {
                items: 1
            },
            768: {
                items: 2
            },
            1024: {
                items: 3
            }
        },
        navText: [
            '<i class="fas fa-chevron-left"></i>',
            '<i class="fas fa-chevron-right"></i>'
        ]
    });
});

// Smooth scroll for anchor links
$(document).ready(function() {
    $('a[href^="#"]').on('click', function(event) {
        var target = $(this.getAttribute('href'));
        if (target.length) {
            event.preventDefault();
            $('html, body').stop().animate({
                scrollTop: target.offset().top - 80
            }, 600);
        }
    });
});

// Navbar background on scroll
$(window).scroll(function() {
    if ($(window).scrollTop() > 50) {
        $('.navbar').addClass('scrolled');
    } else {
        $('.navbar').removeClass('scrolled');
    }
});

// Form validation and submission
$(document).ready(function() {
    $('#enquiryForm').on('submit', function(e) {
        // Form will submit to thank-you.html
        // You can add AJAX submission here if needed
        return true;
    });
});

// Add active class to nav links on scroll
$(window).scroll(function() {
    var scrollDistance = $(window).scrollTop() + 100;
    
    $('section[id]').each(function() {
        var sectionTop = $(this).offset().top;
        var sectionHeight = $(this).outerHeight();
        var sectionId = $(this).attr('id');
        
        if (scrollDistance >= sectionTop && scrollDistance < sectionTop + sectionHeight) {
            $('.navbar-nav .nav-link').removeClass('active');
            $('.navbar-nav .nav-link[href="#' + sectionId + '"]').addClass('active');
        }
    });
});

// Lazy loading for images (if needed)
if ('loading' in HTMLImageElement.prototype) {
    const images = document.querySelectorAll('img[loading="lazy"]');
    images.forEach(img => {
        img.src = img.dataset.src;
    });
}

// Initialize Fancybox for Gallery
$(document).ready(function() {
    Fancybox.bind("[data-fancybox]", {
        Toolbar: {
            display: {
                left: ["infobar"],
                middle: [],
                right: ["slideshow", "download", "thumbs", "close"],
            },
        },
        Thumbs: {
            autoStart: false,
        },
    });
});


// Initialize Fancybox for Gallery
$(document).ready(function() {
    Fancybox.bind("[data-fancybox]", {
        Toolbar: {
            display: {
                left: ["infobar"],
                middle: [],
                right: ["slideshow", "download", "thumbs", "close"],
            },
        },
        Thumbs: {
            autoStart: false,
        },
    });
});

// Scroll to Top Button
$(document).ready(function() {
    var scrollToTopBtn = $('#scrollToTop');
    
    // Show/hide button based on scroll position
    $(window).scroll(function() {
        if ($(window).scrollTop() > 300) {
            scrollToTopBtn.addClass('show');
        } else {
            scrollToTopBtn.removeClass('show');
        }
    });
    
    // Smooth scroll to top when button is clicked
    scrollToTopBtn.on('click', function(e) {
        e.preventDefault();
        $('html, body').animate({
            scrollTop: 0
        }, 500);
    });
});

// Close mobile menu when nav link is clicked
$(document).ready(function() {
    $('.navbar-nav .nav-link').on('click', function() {
        // Check if the menu is open (mobile view)
        var navbarCollapse = $('#navbarNav');
        if (navbarCollapse.hasClass('show')) {
            // Close the Bootstrap collapse menu using Bootstrap 5 API
            var collapseElement = document.getElementById('navbarNav');
            if (collapseElement) {
                var bsCollapse = bootstrap.Collapse.getInstance(collapseElement);
                if (!bsCollapse) {
                    bsCollapse = new bootstrap.Collapse(collapseElement, {
                        toggle: false
                    });
                }
                bsCollapse.hide();
            }
        }
    });
});


