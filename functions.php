<?php
// ##############################################################
// Start myTheme enqueue assets
function myTheme_enqueue_assets() {
    // 🎨 CSS
    wp_enqueue_style('myTheme-google-fonts', 'https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700&family=Roboto:wght@400;500;700&display=swap');
    wp_enqueue_style('myTheme-fontAwesome', 'https://use.fontawesome.com/releases/v5.15.4/css/all.css');
    wp_enqueue_style('myTheme-bootstrap-icons', 'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css');
    wp_enqueue_style('myTheme-animate', get_template_directory_uri() . '/lib/animate/animate.min.css');
    // wp_enqueue_style('myTheme-owl-carousel', get_template_directory_uri() . '/lib/owlcarousel/assets/owl.carousel.min.css');
    wp_enqueue_style('myTheme-bootstrap', get_template_directory_uri() . '/css/bootstrap.min.css');
    wp_enqueue_style('myTheme-style', get_template_directory_uri() . '/css/style.css');

    // ⚡ JS
    wp_enqueue_script('myTheme-jquery', 'https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js', array(), null, true);

    wp_enqueue_script('myTheme-bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js', array('myTheme-jquery'), null, true);

    wp_enqueue_script('myTheme-wow', get_template_directory_uri() . '/lib/wow/wow.min.js', array('myTheme-jquery'), null, true);

    // wp_enqueue_script('myTheme-owl-carousel', get_template_directory_uri() . '/lib/owlcarousel/owl.carousel.min.js', array('myTheme-jquery'), null, true);

    // My script
    wp_enqueue_script('myTheme-main', get_template_directory_uri() . '/js/main.js', array('myTheme-jquery', 'myTheme-wow'), null, true);
}
add_action('wp_enqueue_scripts', 'myTheme_enqueue_assets');
// End myTheme enqueue assets
// ##############################################################

// Start Register theme menus
function myTheme_register_menus() {
    register_nav_menus(array(
        // TopBar
        'top_left'    => 'TopBar Left Menu',
        'top_center'  => 'TopBar Center Menu',
        'top_right'   => 'TopBar Right Menu',

        // Navbar
        'nav_left'    => 'Navbar Left Menu',
        'nav_right'   => 'Navbar Right Menu',

        // Footer
        'footer_1'    => 'Footer Column 1',
        'footer_2'    => 'Footer Column 2',
        'footer_3'    => 'Footer Column 3',
        'footer_4'    => 'Footer Column 4',
    ));
}
add_action('init', 'myTheme_register_menus');
// End Register theme menus


// ##############################################################

// Add custom classes to top menus links
add_filter('nav_menu_link_attributes', 'add_link_class_to_top_menus', 10, 3);
function add_link_class_to_top_menus($atts, $item, $args) {
    $locations = array('top_left', 'top_center', 'top_right');

    if (in_array($args->theme_location, $locations)) {
        $atts['class'] = 'text-muted ms-2';
    }

    return $atts;
}
// End Add custom classes to top menus links
// ##############################################################

// Start Bootstrap_Dropdown_Walker
class Bootstrap_Dropdown_Walker extends Walker_Nav_Menu {

    // Start submenu
    function start_lvl(&$output, $depth = 0, $args = array()) {
        $output .= '<div class="dropdown-menu rounded">';
    }

    // End submenu
    function end_lvl(&$output, $depth = 0, $args = array()) {
        $output .= '</div>';
    }

    // Start menu item
    function start_el(&$output, $item, $depth = 0, $args = array(), $id = 0) {
        $has_children = in_array('menu-item-has-children', (array) $item->classes);

        // Menu link attributes
        $atts = array();
        $atts['href'] = ! empty($item->url) ? $item->url : '#';

        if ($depth === 0 && $has_children) {
            // Parent with submenu
            $atts['class'] = 'dropdown-toggle text-muted ms-2';
            $atts['data-bs-toggle'] = 'dropdown';
            $atts['aria-expanded'] = 'false';
        } elseif ($depth > 0) {
            // Submenu item
            $atts['class'] = 'dropdown-item';
        } else {
            // Normal top-level item
            $atts['class'] = 'text-muted ms-2';
        }

        $attributes = '';
        foreach ($atts as $attr => $value) {
            $attributes .= ' ' . $attr . '="' . esc_attr($value) . '"';
        }

        $output .= '<div class="dropdown">';
        $output .= '<a' . $attributes . '>' . apply_filters('the_title', $item->title, $item->ID) . '</a>';
    }

    // End menu item
    function end_el(&$output, $item, $depth = 0, $args = array()) {
        $output .= '</div>';
    }
}

// End Bootstrap_Dropdown_Walker
// ##############################################################

class Categories_Walker extends Walker_Nav_Menu {
    function start_el(&$output, $item, $depth = 0, $args = array(), $id = 0) {
        $output .= '<li><div class="categories-bars-item">';
        $output .= '<a href="' . esc_url($item->url) . '">' . esc_html($item->title) . '</a>';
        $output .= '<span>(3)</span>'; // Example placeholder for product count
        $output .= '</div></li>';
    }
    function end_el(&$output, $item, $depth = 0, $args = array()) {
        $output .= '';
    }
}


// ##############################################################
class Bootstrap_Walker extends Walker_Nav_Menu {
    function start_lvl(&$output, $depth = 0, $args = array()) {
        $output .= '<div class="dropdown-menu m-0">';
    }
    function end_lvl(&$output, $depth = 0, $args = array()) {
        $output .= '</div>';
    }
    function start_el(&$output, $item, $depth = 0, $args = array(), $id = 0) {
        $has_children = in_array('menu-item-has-children', (array)$item->classes);
        $classes = $has_children ? 'nav-item dropdown' : 'nav-item';
        $output .= '<div class="' . $classes . '">';
        $atts = ' href="' . esc_url($item->url) . '" class="nav-link';
        if ($has_children) {
            $atts .= ' dropdown-toggle" data-bs-toggle="dropdown"';
        } else {
            $atts .= '"';
        }
        $output .= '<a' . $atts . '>' . esc_html($item->title) . '</a>';
    }
    function end_el(&$output, $item, $depth = 0, $args = array()) {
        $output .= '</div>';
    }
}

// Add special button style for phone menu item
add_filter('nav_menu_link_attributes', function($atts, $item, $args){
    if (in_array('btn-phone', $item->classes)) {
        $atts['class'] = 'btn btn-secondary rounded-pill py-2 px-4 px-lg-3 mb-3 mb-md-3 mb-lg-0';
    }
    return $atts;
}, 10, 3);

// ##############################################################

// Show only 6 bestseller products
function mytheme_bestseller_products_shortcode() {
    ob_start();
    ?>
    <div class="container-fluid products pb-5">
        <div class="container products-mini py-5">
            <div class="mx-auto text-center mb-5" style="max-width: 700px;">
                <h4 class="text-primary mb-4 border-bottom border-primary border-2 d-inline-block p-2 title-border-radius wow fadeInUp"
                    data-wow-delay="0.1s">Bestseller Products</h4>
                <p class="mb-0 wow fadeInUp" data-wow-delay="0.2s">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit.
                </p>
            </div>

            <div class="row g-4">
                <?php
                $args = array(
                    'post_type' => 'product',
                    'posts_per_page' => 6, // Limit to 6 products only
                    'orderby' => 'date',
                    'order' => 'DESC'
                );
                $loop = new WP_Query($args);
                if ($loop->have_posts()) :
                    while ($loop->have_posts()) : $loop->the_post();
                        global $product; ?>
                        
                        <div class="col-md-6 col-lg-6 col-xl-4 wow fadeInUp" data-wow-delay="0.1s">
                            <div class="products-mini-item border">
                                <div class="row g-0">
                                    <div class="col-5">
                                        <div class="products-mini-img border-end h-100">
                                            <a href="<?php the_permalink(); ?>">
                                                <?php echo $product->get_image('medium', array('class' => 'img-fluid w-100 h-100')); ?>
                                            </a>
                                            <div class="products-mini-icon rounded-circle bg-primary">
                                                <a href="<?php the_permalink(); ?>"><i class="fa fa-eye fa-1x text-white"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-7">
                                        <div class="products-mini-content p-3">
                                            <a href="<?php the_permalink(); ?>" class="d-block mb-2">
                                                <?php echo wc_get_product_category_list($product->get_id()); ?>
                                            </a>
                                            <a href="<?php the_permalink(); ?>" class="d-block h4"><?php the_title(); ?></a>
                                            <?php if ($product->get_regular_price()) : ?>
                                                <del class="me-2 fs-5"><?php echo wc_price($product->get_regular_price()); ?></del>
                                            <?php endif; ?>
                                            <span class="text-primary fs-5"><?php echo $product->get_price_html(); ?></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="products-mini-add border p-3">
                                    <?php woocommerce_template_loop_add_to_cart(); ?>
                                    <div class="d-flex">
                                        <a href="#" class="text-primary d-flex align-items-center justify-content-center me-3">
                                            <span class="rounded-circle btn-sm-square border"><i class="fas fa-random"></i></span>
                                        </a>
                                        <a href="#" class="text-primary d-flex align-items-center justify-content-center me-0">
                                            <span class="rounded-circle btn-sm-square border"><i class="fas fa-heart"></i></span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                <?php endwhile; else: ?>
                    <p>No products found.</p>
                <?php endif;
                wp_reset_postdata();
                ?>
            </div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('bestseller_products', 'mytheme_bestseller_products_shortcode');


// Show 6 products from categories with tabs
function myTheme_products_tabs_shortcode() {
    ob_start(); ?>
    
    <div class="container-fluid product py-5">
        <div class="container py-5">
            <div class="tab-class">
                <div class="row g-4">
                    <div class="col-lg-4 text-start wow fadeInLeft" data-wow-delay="0.1s">
                        <h1>Our Products</h1>
                    </div>
                    <div class="col-lg-8 text-end wow fadeInRight" data-wow-delay="0.1s">
                        <ul class="nav nav-pills d-inline-flex text-center mb-5">
                            <li class="nav-item mb-4">
                                <a class="d-flex mx-2 py-2 bg-light rounded-pill active" data-bs-toggle="pill" href="#tab-1">
                                    <span class="text-dark" style="width: 130px;">All Products</span>
                                </a>
                            </li>
                            <li class="nav-item mb-4">
                                <a class="d-flex py-2 mx-2 bg-light rounded-pill" data-bs-toggle="pill" href="#tab-2">
                                    <span class="text-dark" style="width: 130px;">New Arrivals</span>
                                </a>
                            </li>
                            <li class="nav-item mb-4">
                                <a class="d-flex mx-2 py-2 bg-light rounded-pill" data-bs-toggle="pill" href="#tab-3">
                                    <span class="text-dark" style="width: 130px;">Featured</span>
                                </a>
                            </li>
                            <li class="nav-item mb-4">
                                <a class="d-flex mx-2 py-2 bg-light rounded-pill" data-bs-toggle="pill" href="#tab-4">
                                    <span class="text-dark" style="width: 130px;">Top Selling</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="tab-content">
                    <!-- All Products -->
                    <div id="tab-1" class="tab-pane fade show p-0 active">
                        <div class="row g-4">
                            <?php
                            $args = array('post_type' => 'product','posts_per_page' => 8);
                            $loop = new WP_Query($args);
                            while ($loop->have_posts()) : $loop->the_post(); global $product; ?>
                                <div class="col-md-6 col-lg-4 col-xl-3">
                                    <div class="product-item rounded wow fadeInUp" data-wow-delay="0.1s">
                                        <div class="product-item-inner border rounded">
                                            <div class="product-item-inner-item">
                                                <a href="<?php the_permalink(); ?>">
                                                    <?php woocommerce_show_product_loop_sale_flash(); ?>
                                                    <?php woocommerce_template_loop_product_thumbnail(); ?>
                                                </a>
                                                <div class="product-details">
                                                    <a href="<?php the_permalink(); ?>"><i class="fa fa-eye fa-1x"></i></a>
                                                </div>
                                            </div>
                                            <div class="text-center rounded-bottom p-4">
                                                <a href="<?php the_permalink(); ?>" class="d-block mb-2">
                                                    <?php echo wc_get_product_category_list( get_the_ID(), ', ' ); ?>
                                                </a>
                                                <a href="<?php the_permalink(); ?>" class="d-block h4"><?php the_title(); ?></a>
                                                <span class="text-primary fs-5"><?php echo $product->get_price_html(); ?></span>
                                            </div>
                                        </div>
                                        <div class="product-item-add border border-top-0 rounded-bottom text-center p-4 pt-0">
                                            <?php woocommerce_template_loop_add_to_cart(); ?>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div class="d-flex">
                                                    <?php
                                                    if ( function_exists('woocommerce_template_loop_rating') ) {
                                                        woocommerce_template_loop_rating();
                                                    } ?>
                                                </div>
                                                <div class="d-flex">
                                                    <a href="#" class="text-primary d-flex align-items-center justify-content-center me-3">
                                                        <span class="rounded-circle btn-sm-square border"><i class="fas fa-random"></i></span>
                                                    </a>
                                                    <a href="#" class="text-primary d-flex align-items-center justify-content-center me-0">
                                                        <span class="rounded-circle btn-sm-square border"><i class="fas fa-heart"></i></span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; wp_reset_query(); ?>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <?php
    return ob_get_clean();
}
add_shortcode('my_products_tabs', 'myTheme_products_tabs_shortcode');


if ( ! class_exists( 'WooCommerce' ) ) {
    add_action( 'admin_notices', function() {
        echo '<div class="error"><p><strong>
        احمد علي يرحب بك
        يرجي العلم ان
        هذا الثيم يحتاج إلى WooCommerce. من فضلك قم بتثبيت وتفعيل الإضافة.
        </strong></p></div>';
    });
}
// ##############################################################
//footer menus
function register_footer_menus() {
    register_nav_menus(array(
        'footer_customer_service' => __('Footer Customer Service Menu'),
        'footer_information'      => __('Footer Information Menu'),
        'footer_extras'           => __('Footer Extras Menu'),
    ));
}
add_action('after_setup_theme', 'register_footer_menus');

// ##############################################################
// Admin Bar
add_filter('show_admin_bar', '__return_false');

// منع الثيم من إعادة توجيه البحث إلى الصفحة الرئيسية
add_action('template_redirect', 'mytheme_fix_search_redirect');
function mytheme_fix_search_redirect() {
    if (is_search() && !is_admin()) {
        global $wp_query;
        // منع الصفحة الرئيسية من الظهور عند البحث
        $wp_query->is_page = false;
        $wp_query->is_home = false;
        $wp_query->is_archive = true;
    }
}

/*
=== cart page
*/
// cart page - updating the products number
add_action('wp_ajax_update_cart_item_qty', 'update_cart_item_qty');
add_action('wp_ajax_nopriv_update_cart_item_qty', 'update_cart_item_qty');
function update_cart_item_qty() {
    $cart_item_key = sanitize_text_field($_POST['cart_item_key']);
    $quantity = intval($_POST['quantity']);
    if($quantity >= 1){
        WC()->cart->set_quantity($cart_item_key, $quantity, true);
    }
    wp_die();
}

// cart page - deleting product
add_action('wp_ajax_remove_cart_item', 'remove_cart_item');
add_action('wp_ajax_nopriv_remove_cart_item', 'remove_cart_item');
function remove_cart_item() {
    $cart_item_key = sanitize_text_field($_POST['cart_item_key']);
    WC()->cart->remove_cart_item($cart_item_key);
    wp_die();
}
/*
=== End cart page
*/

// add_action('after_setup_theme', function() {
//     add_theme_support('woocommerce');
// });

// //  WooCommerce 
// add_filter('woocommerce_locate_template', function($template, $template_name, $template_path) {
//     // the source link
//     $theme_path = get_stylesheet_directory() . '/woocommerce/';

//     // use theme template if its exist
//     if (file_exists($theme_path . $template_name)) {
//         return $theme_path . $template_name;
//     }

//     // or use WooCommerce pages
//     if (file_exists(get_stylesheet_directory() . '/' . $template_name)) {
//         return get_stylesheet_directory() . '/' . $template_name;
//     }

//     return $template;
// }, 10, 3);


























?>