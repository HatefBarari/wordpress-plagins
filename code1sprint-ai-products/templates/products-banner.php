<?php
/**
 * Products Banner Template
 * 
 * Template for displaying products in banner format
 * 
 * @package Code1Sprint_AI_Products
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Get banner settings
$banner_enabled = get_option('ai_products_banner_enabled', false);
$banner_style = get_option('ai_products_banner_style', 'carousel');
$banner_items_per_view = get_option('ai_products_banner_items_per_view', 3);
$banner_auto_play = get_option('ai_products_banner_auto_play', true);
$banner_autoplay_delay = get_option('ai_products_banner_autoplay_delay', 3000);
$banner_show_price = get_option('ai_products_banner_show_price', true);
$banner_show_rating = get_option('ai_products_banner_show_rating', true);
$banner_show_add_to_cart = get_option('ai_products_banner_show_add_to_cart', true);

// Override with shortcode attributes
if (isset($atts)) {
    $banner_show_price = ($atts['show_price'] === 'true');
}

if (empty($products)) {
    return;
}

// Get WooCommerce importer to check if products are imported
$importer = new AI_Products_WooCommerce_Importer();
?>

<div class="code1sprint_ai_product_banner code1sprint_ai_product_banner_<?php echo esc_attr($banner_style); ?>" 
     data-style="<?php echo esc_attr($banner_style); ?>"
     data-items-per-view="<?php echo esc_attr($banner_items_per_view); ?>"
     data-auto-play="<?php echo esc_attr($banner_auto_play ? 'true' : 'false'); ?>"
     data-autoplay-delay="<?php echo esc_attr($banner_autoplay_delay); ?>">
    
    <?php if ($banner_style === 'carousel'): ?>
        <div class="swiper-container">
            <div class="swiper-wrapper">
                <?php foreach ($products as $product): ?>
                    <div class="swiper-slide">
                        <div class="code1sprint_ai_product_item">
                            <?php if (!empty($product['image'])): ?>
                                <div class="code1sprint_ai_product_image_container">
                                    <img src="<?php echo esc_url($product['image']); ?>" 
                                         alt="<?php echo esc_attr($product['title']); ?>" 
                                         class="code1sprint_ai_product_image"
                                         loading="lazy">
                                </div>
                            <?php endif; ?>
                            
                            <div class="code1sprint_ai_product_content">
                                <h3 class="code1sprint_ai_product_title"><?php echo esc_html($product['title']); ?></h3>
                                
                                <?php if (!empty($product['category'])): ?>
                                    <div class="code1sprint_ai_product_category"><?php echo esc_html($product['category']); ?></div>
                                <?php endif; ?>
                                
                                <?php if ($banner_show_price): ?>
                                    <div class="code1sprint_ai_product_price">$<?php echo number_format($product['price'], 2); ?></div>
                                <?php endif; ?>
                                
                                <?php if ($banner_show_rating && !empty($product['rating']['rate'])): ?>
                                    <div class="code1sprint_ai_product_rating">
                                        <span class="code1sprint_ai_product_stars">
                                            <?php 
                                            $rating = $product['rating']['rate'];
                                            for ($i = 1; $i <= 5; $i++) {
                                                if ($i <= $rating) {
                                                    echo '★';
                                                } elseif ($i - 0.5 <= $rating) {
                                                    echo '☆';
                                                } else {
                                                    echo '☆';
                                                }
                                            }
                                            ?>
                                        </span>
                                        <span class="code1sprint_ai_product_rating_text">
                                            <?php echo number_format($product['rating']['rate'], 1); ?> 
                                            (<?php echo intval($product['rating']['count']); ?>)
                                        </span>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if ($banner_show_add_to_cart): ?>
                                    <div class="code1sprint_ai_product_actions">
                                        <?php
                                        $woo_product_id = $importer->is_product_imported($product['id']);
                                        if ($woo_product_id) {
                                            // Product is imported, link to WooCommerce product
                                            $product_url = get_permalink($woo_product_id);
                                            echo '<a href="' . esc_url($product_url) . '" class="code1sprint_ai_product_add_to_cart_btn code1sprint_ai_product_view_product_btn">' . __('View Product', 'code1sprint-ai-products') . '</a>';
                                        } else {
                                            // Product not imported, show add to store button
                                            echo '<button type="button" class="code1sprint_ai_product_add_to_cart_btn add-to-store-btn" data-product-id="' . esc_attr($product['id']) . '">' . __('Add to Store', 'code1sprint-ai-products') . '</button>';
                                        }
                                        ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Navigation arrows -->
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
            
            <!-- Pagination -->
            <div class="swiper-pagination"></div>
        </div>
        
    <?php elseif ($banner_style === 'grid'): ?>
        <div class="products-grid" style="display: grid; grid-template-columns: repeat(<?php echo esc_attr($banner_items_per_view); ?>, 1fr); gap: 20px;">
            <?php foreach ($products as $product): ?>
                <div class="product-item">
                    <?php if (!empty($product['image'])): ?>
                        <div class="product-image-container">
                            <img src="<?php echo esc_url($product['image']); ?>" 
                                 alt="<?php echo esc_attr($product['title']); ?>" 
                                 class="product-image"
                                 loading="lazy">
                        </div>
                    <?php endif; ?>
                    
                    <div class="product-content">
                        <h3 class="product-title"><?php echo esc_html($product['title']); ?></h3>
                        
                        <?php if (!empty($product['category'])): ?>
                            <div class="product-category"><?php echo esc_html($product['category']); ?></div>
                        <?php endif; ?>
                        
                        <?php if ($banner_show_price): ?>
                            <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
                        <?php endif; ?>
                        
                        <?php if ($banner_show_rating && !empty($product['rating']['rate'])): ?>
                            <div class="product-rating">
                                <span class="stars">
                                    <?php 
                                    $rating = $product['rating']['rate'];
                                    for ($i = 1; $i <= 5; $i++) {
                                        if ($i <= $rating) {
                                            echo '★';
                                        } elseif ($i - 0.5 <= $rating) {
                                            echo '☆';
                                        } else {
                                            echo '☆';
                                        }
                                    }
                                    ?>
                                </span>
                                <span class="rating-text">
                                    <?php echo number_format($product['rating']['rate'], 1); ?> 
                                    (<?php echo intval($product['rating']['count']); ?>)
                                </span>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($banner_show_add_to_cart): ?>
                            <div class="product-actions">
                                <?php
                                $woo_product_id = $importer->is_product_imported($product['id']);
                                if ($woo_product_id) {
                                    $product_url = get_permalink($woo_product_id);
                                    echo '<a href="' . esc_url($product_url) . '" class="add-to-cart-btn view-product-btn">' . __('View Product', 'code1sprint-ai-products') . '</a>';
                                } else {
                                    echo '<button type="button" class="add-to-cart-btn add-to-store-btn" data-product-id="' . esc_attr($product['id']) . '">' . __('Add to Store', 'code1sprint-ai-products') . '</button>';
                                }
                                ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
    <?php else: // List style ?>
        <div class="products-list">
            <?php foreach ($products as $product): ?>
                <div class="product-item product-item-list">
                    <div class="product-image-container">
                        <?php if (!empty($product['image'])): ?>
                            <img src="<?php echo esc_url($product['image']); ?>" 
                                 alt="<?php echo esc_attr($product['title']); ?>" 
                                 class="product-image"
                                 loading="lazy">
                        <?php endif; ?>
                    </div>
                    
                    <div class="product-content">
                        <h3 class="product-title"><?php echo esc_html($product['title']); ?></h3>
                        
                        <?php if (!empty($product['category'])): ?>
                            <div class="product-category"><?php echo esc_html($product['category']); ?></div>
                        <?php endif; ?>
                        
                        <?php if (!empty($product['description'])): ?>
                            <div class="product-description"><?php echo esc_html(wp_trim_words($product['description'], 20)); ?></div>
                        <?php endif; ?>
                        
                        <div class="product-meta">
                            <?php if ($banner_show_price): ?>
                                <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
                            <?php endif; ?>
                            
                            <?php if ($banner_show_rating && !empty($product['rating']['rate'])): ?>
                                <div class="product-rating">
                                    <span class="stars">
                                        <?php 
                                        $rating = $product['rating']['rate'];
                                        for ($i = 1; $i <= 5; $i++) {
                                            if ($i <= $rating) {
                                                echo '★';
                                            } elseif ($i - 0.5 <= $rating) {
                                                echo '☆';
                                            } else {
                                                echo '☆';
                                            }
                                        }
                                        ?>
                                    </span>
                                    <span class="rating-text">
                                        <?php echo number_format($product['rating']['rate'], 1); ?> 
                                        (<?php echo intval($product['rating']['count']); ?>)
                                    </span>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <?php if ($banner_show_add_to_cart): ?>
                            <div class="product-actions">
                                <?php
                                $woo_product_id = $importer->is_product_imported($product['id']);
                                if ($woo_product_id) {
                                    $product_url = get_permalink($woo_product_id);
                                    echo '<a href="' . esc_url($product_url) . '" class="add-to-cart-btn view-product-btn">' . __('View Product', 'code1sprint-ai-products') . '</a>';
                                } else {
                                    echo '<button type="button" class="add-to-cart-btn add-to-store-btn" data-product-id="' . esc_attr($product['id']) . '">' . __('Add to Store', 'code1sprint-ai-products') . '</button>';
                                }
                                ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script>
jQuery(document).ready(function($) {
    // Track product views
    $('.code1sprint_ai_product_item').each(function() {
        var $item = $(this);
        var productId = $item.find('[data-product-id]').data('product-id');
        
        if (productId) {
            // Track view after 2 seconds (user is actually viewing)
            setTimeout(function() {
                $.ajax({
                    url: '<?php echo admin_url('admin-ajax.php'); ?>',
                    type: 'POST',
                    data: {
                        action: 'track_product_view',
                        product_id: productId
                    },
                    success: function(response) {
                        if (response.success) {
                            console.log('Product view tracked:', response.data.views);
                        }
                    }
                });
            }, 2000);
        }
    });
    
    // Initialize Swiper for carousel
    if ($('.code1sprint_ai_product_banner_carousel .swiper-container').length) {
        var swiper = new Swiper('.code1sprint_ai_product_banner_carousel .swiper-container', {
            slidesPerView: <?php echo esc_js($banner_items_per_view); ?>,
            spaceBetween: 20,
            loop: true,
            autoplay: <?php echo $banner_auto_play ? 'true' : 'false'; ?>,
            autoplayDelay: <?php echo esc_js($banner_autoplay_delay); ?>,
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
                    slidesPerView: <?php echo esc_js($banner_items_per_view); ?>,
                    spaceBetween: 20
                }
            }
        });
    }
    
    // Handle add to store button clicks
    $('.add-to-store-btn').on('click', function() {
        var button = $(this);
        var productId = button.data('product-id');
        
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
                nonce: '<?php echo wp_create_nonce('ai_products_import'); ?>'
            },
            success: function(response) {
                if (response.success) {
                    button.removeClass('add-to-store-btn').addClass('view-product-btn')
                          .text('<?php _e('View Product', 'code1sprint-ai-products'); ?>')
                          .attr('href', response.data.product_url);
                } else {
                    alert('Error: ' + response.data);
                    button.prop('disabled', false).text('<?php _e('Add to Store', 'code1sprint-ai-products'); ?>');
                }
            },
            error: function() {
                alert('<?php _e('An error occurred while adding the product to your store.', 'code1sprint-ai-products'); ?>');
                button.prop('disabled', false).text('<?php _e('Add to Store', 'code1sprint-ai-products'); ?>');
            }
        });
    });
});
</script>
