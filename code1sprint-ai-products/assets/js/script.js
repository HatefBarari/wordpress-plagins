/**
 * Frontend JavaScript for AI Products Banner
 * 
 * @package Code1Sprint_AI_Products
 */

jQuery(document).ready(function($) {
    // Initialize Swiper for carousel
    if ($('.code1sprint_ai_product_banner_carousel .swiper-container').length) {
        var swiper = new Swiper('.code1sprint_ai_product_banner_carousel .swiper-container', {
            slidesPerView: 3,
            spaceBetween: 20,
            loop: true,
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            breakpoints: {
                320: {
                    slidesPerView: 1,
                    spaceBetween: 10
                },
                768: {
                    slidesPerView: 2,
                    spaceBetween: 15
                },
                1024: {
                    slidesPerView: 3,
                    spaceBetween: 20
                }
            }
        });
    }
    
    // Handle add to store button clicks
    $('.add-to-store-btn').on('click', function() {
        var button = $(this);
        var productId = button.data('product-id');
        var productTitle = button.data('product-title');
        
        if (!confirm('<?php _e('Are you sure you want to add this product to your store?', 'code1sprint-ai-products'); ?>')) {
            return;
        }
        
        button.prop('disabled', true).text('<?php _e('Adding...', 'code1sprint-ai-products'); ?>');
        
        $.ajax({
            url: '<?php echo admin_url('admin-ajax.php'); ?>',
            type: 'POST',
            data: {
                action: 'ai_products_import_product',
                product_id: productId,
                nonce: '<?php echo wp_create_nonce('ai_products_import_product'); ?>'
            },
            success: function(response) {
                if (response.success) {
                    button.text('<?php _e('Added!', 'code1sprint-ai-products'); ?>').removeClass('add-to-store-btn').addClass('view-product-btn');
                    button.attr('href', response.data.product_url);
                    button.off('click').on('click', function(e) {
                        e.preventDefault();
                        window.location.href = response.data.product_url;
                    });
                } else {
                    alert('<?php _e('Error adding product to store: ', 'code1sprint-ai-products'); ?>' + response.data);
                    button.prop('disabled', false).text('<?php _e('Add to Store', 'code1sprint-ai-products'); ?>');
                }
            },
            error: function() {
                alert('<?php _e('Error adding product to store.', 'code1sprint-ai-products'); ?>');
                button.prop('disabled', false).text('<?php _e('Add to Store', 'code1sprint-ai-products'); ?>');
            }
        });
    });
    
    // Handle view product button clicks
    $('.code1sprint_ai_product_view_product_btn').on('click', function(e) {
        // This will naturally navigate to the product page
        // No additional JavaScript needed
    });
    
    // Smooth scrolling for anchor links
    $('a[href*="#"]').on('click', function(e) {
        var target = $(this.getAttribute('href'));
        if (target.length) {
            e.preventDefault();
            $('html, body').animate({
                scrollTop: target.offset().top - 100
            }, 1000);
        }
    });
    
    // Lazy loading for images
    if ('IntersectionObserver' in window) {
        var imageObserver = new IntersectionObserver(function(entries, observer) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    var img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.remove('lazy');
                    imageObserver.unobserve(img);
                }
            });
        });
        
        $('.code1sprint_ai_product_image[data-src]').each(function() {
            imageObserver.observe(this);
        });
    }
    
    // Add animation classes on scroll
    $(window).on('scroll', function() {
        $('.code1sprint_ai_product_item').each(function() {
            var elementTop = $(this).offset().top;
            var elementBottom = elementTop + $(this).outerHeight();
            var viewportTop = $(window).scrollTop();
            var viewportBottom = viewportTop + $(window).height();
            
            if (elementBottom > viewportTop && elementTop < viewportBottom) {
                $(this).addClass('in-view');
            }
        });
    });
    
    // Initialize tooltips
    $('[data-tooltip]').each(function() {
        var tooltip = $(this).attr('data-tooltip');
        $(this).attr('title', tooltip);
    });
    
    // Handle responsive menu toggle (if needed)
    $('.mobile-menu-toggle').on('click', function() {
        $(this).toggleClass('active');
        $('.mobile-menu').toggleClass('active');
    });
    
    // Close mobile menu when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.mobile-menu, .mobile-menu-toggle').length) {
            $('.mobile-menu').removeClass('active');
            $('.mobile-menu-toggle').removeClass('active');
        }
    });
    
    // Add loading states to buttons
    $('.code1sprint_ai_product_add_to_cart_btn, .code1sprint_ai_product_view_product_btn').on('click', function() {
        var button = $(this);
        if (!button.hasClass('loading')) {
            button.addClass('loading');
            setTimeout(function() {
                button.removeClass('loading');
            }, 2000);
        }
    });
    
    // Handle form submissions
    $('form').on('submit', function() {
        var submitButton = $(this).find('input[type="submit"], button[type="submit"]');
        submitButton.prop('disabled', true).addClass('loading');
    });
    
    // Add hover effects
    $('.code1sprint_ai_product_item').hover(
        function() {
            $(this).addClass('hover');
        },
        function() {
            $(this).removeClass('hover');
        }
    );
    
    // Handle keyboard navigation
    $('.code1sprint_ai_product_item').on('keydown', function(e) {
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            $(this).click();
        }
    });
    
    // Add focus management
    $('.code1sprint_ai_product_add_to_cart_btn, .code1sprint_ai_product_view_product_btn').on('focus', function() {
        $(this).closest('.code1sprint_ai_product_item').addClass('focused');
    }).on('blur', function() {
        $(this).closest('.code1sprint_ai_product_item').removeClass('focused');
    });
    
    // Initialize any third-party libraries
    if (typeof Swiper !== 'undefined') {
        // Swiper is already initialized above
    }
    
    // Add custom event listeners
    $(document).on('ai_products_product_imported', function(e, data) {
        console.log('Product imported:', data);
        // You can add custom logic here when a product is imported
    });
    
    $(document).on('ai_products_product_viewed', function(e, data) {
        console.log('Product viewed:', data);
        // You can add custom logic here when a product is viewed
    });
    
    // Handle errors gracefully
    window.addEventListener('error', function(e) {
        console.error('AI Products Error:', e.error);
    });
    
    // Add performance monitoring
    if (window.performance && window.performance.mark) {
        window.performance.mark('ai-products-script-loaded');
    }
});