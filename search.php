<?php
/* Template Name: shop page */

?>

<?php get_template_part('template-parts/header'); ?>
<!-- Navbar & Hero End -->

<!-- Single Page Header start -->
<div class="container-fluid page-header py-5">
    <h1 class="text-center text-white display-6 wow fadeInUp" data-wow-delay="0.1s">Shop Page</h1>
    <ol class="breadcrumb justify-content-center mb-0 wow fadeInUp" data-wow-delay="0.3s">
        <li class="breadcrumb-item"><a href="#">Home</a></li>
        <li class="breadcrumb-item active text-white">Shop</li>
    </ol>
</div>
<!-- Single Page Header End -->

<!-- Services Start -->
<div class="container-fluid px-0">
    <div class="row g-0">
        <div class="col-6 col-md-4 col-lg-2 border-start border-end wow fadeInUp" data-wow-delay="0.1s">
            <div class="p-4">
                <div class="d-inline-flex align-items-center">
                    <i class="fa fa-sync-alt fa-2x text-primary"></i>
                    <div class="ms-4">
                        <h6 class="text-uppercase mb-2">Free Return</h6>
                        <p class="mb-0">30 days money back guarantee!</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2 border-end wow fadeInUp" data-wow-delay="0.2s">
            <div class="p-4">
                <div class="d-flex align-items-center">
                    <i class="fab fa-telegram-plane fa-2x text-primary"></i>
                    <div class="ms-4">
                        <h6 class="text-uppercase mb-2">Free Shipping</h6>
                        <p class="mb-0">Free shipping on all order</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2 border-end wow fadeInUp" data-wow-delay="0.3s">
            <div class="p-4">
                <div class="d-flex align-items-center">
                    <i class="fas fa-life-ring fa-2x text-primary"></i>
                    <div class="ms-4">
                        <h6 class="text-uppercase mb-2">Support 24/7</h6>
                        <p class="mb-0">We support online 24 hrs a day</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2 border-end wow fadeInUp" data-wow-delay="0.4s">
            <div class="p-4">
                <div class="d-flex align-items-center">
                    <i class="fas fa-credit-card fa-2x text-primary"></i>
                    <div class="ms-4">
                        <h6 class="text-uppercase mb-2">Receive Gift Card</h6>
                        <p class="mb-0">Recieve gift all over oder $50</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2 border-end wow fadeInUp" data-wow-delay="0.5s">
            <div class="p-4">
                <div class="d-flex align-items-center">
                    <i class="fas fa-lock fa-2x text-primary"></i>
                    <div class="ms-4">
                        <h6 class="text-uppercase mb-2">Secure Payment</h6>
                        <p class="mb-0">We Value Your Security</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2 border-end wow fadeInUp" data-wow-delay="0.6s">
            <div class="p-4">
                <div class="d-flex align-items-center">
                    <i class="fas fa-blog fa-2x text-primary"></i>
                    <div class="ms-4">
                        <h6 class="text-uppercase mb-2">Online Service</h6>
                        <p class="mb-0">Free return products in 30 days</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Services End -->


<!-- Products Offer Start -->
<div class="container-fluid bg-light py-5 best-two-section">
    <div class="container">
        <div class="row g-4">
            <?php
            // جلب أعلى منتجين عليهما خصم
            $args = array(
                'post_type'      => 'product',
                'posts_per_page' => 2,
                'meta_query'     => array(
                    array(
                        'key'     => '_sale_price',
                        'value'   => 0,
                        'compare' => '>',
                        'type'    => 'NUMERIC'
                    )
                ),
                'orderby'        => 'date',
                'order'          => 'DESC'
            );
            $sale_query = new WP_Query($args);

            $delay = 0.2;
            $animation = ['fadeInLeft', 'fadeInRight'];

            if ($sale_query->have_posts()) :
                $i = 0;
                while ($sale_query->have_posts()) : $sale_query->the_post();
                    global $product;
                    $regular_price = $product->get_regular_price();
                    $sale_price    = $product->get_sale_price();
                    $discount_percent = round((($regular_price - $sale_price) / $regular_price) * 100);
            ?>
                    <div class="col-lg-6 wow <?php echo $animation[$i]; ?>" data-wow-delay="<?php echo $delay; ?>s">
                        <a href="<?php the_permalink(); ?>" class="d-flex align-items-center justify-content-between border bg-white rounded p-4">
                            <div>
                                <p class="text-muted mb-3">
                                    <?php
                                    $categories = wc_get_product_category_list($product->get_id(), ', ');
                                    echo 'Find The Best ' . strip_tags($categories) . ' for You!';
                                    ?>
                                </p>
                                <h3 class="text-primary"><?php the_title(); ?></h3>
                                <h1 class="display-3 text-secondary mb-0">
                                    <?php echo $discount_percent; ?>% <span class="text-primary fw-normal">Off</span>
                                </h1>
                            </div>
                            <?php echo $product->get_image('full', array('class' => 'img-fluid')); ?>
                        </a>
                    </div>
            <?php
                    $i++;
                    $delay += 0.1;
                endwhile;
            endif;
            wp_reset_postdata();
            ?>
        </div>
    </div>
</div>
<!-- Products Offer End -->


<!-- Shop Page Start -->
<div class="container-fluid shop py-5">
    <div class="container py-5">
        <div class="row g-4">
            <!--  -->
            <div class="col-lg-3 wow fadeInUp" data-wow-delay="0.1s">

                <!-- Product Categories -->
                <div class="product-categories mb-4">
                    <h4>Products Categories</h4>
                    <ul class="list-unstyled">
                        <?php
                        $product_categories = get_terms(array(
                            'taxonomy' => 'product_cat',
                            'hide_empty' => true
                        ));
                        foreach ($product_categories as $category): ?>
                            <li>
                                <div class="categories-item">
                                    <a href="<?php echo get_term_link($category); ?>" class="text-dark">
                                        <i class="fas fa-apple-alt text-secondary me-2"></i>
                                        <?php echo $category->name; ?>
                                    </a>
                                    <span>(<?php echo $category->count; ?>)</span>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Price Filter -->
                <div class="price mb-4">
                    <h4 class="mb-2">Price</h4>
                    <input type="range" class="form-range w-100" id="rangeInput" name="rangeInput" min="0" max="500" value="0" oninput="amount.value=rangeInput.value">
                    <output id="amount" name="amount" min-velue="0" max-value="500" for="rangeInput">0</output>
                </div>

                <!-- Product Color -->
                <div class="product-color mb-3">
                    <h4>Select By Color</h4>
                    <ul class="list-unstyled">
                        <?php
                        $colors = array('Gold', 'Green', 'White');
                        foreach ($colors as $color): ?>
                            <li>
                                <div class="product-color-item">
                                    <a href="<?php echo esc_url(add_query_arg('color', strtolower($color), get_permalink(wc_get_page_id('shop')))); ?>" class="text-dark">
                                        <i class="fas fa-apple-alt text-secondary me-2"></i>
                                        <?php echo $color; ?>
                                    </a>
                                    <span>(<?php echo wp_count_posts('product')->publish; ?>)</span>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Additional Products -->
                <div class="additional-product mb-4">
                    <h4>Additional Products</h4>
                    <?php
                    foreach ($product_categories as $index => $category): ?>
                        <div class="additional-product-item">
                            <input type="radio" class="me-2" id="Categories-<?php echo $index + 1; ?>" name="Categories-1" value="<?php echo $category->slug; ?>">
                            <label for="Categories-<?php echo $index + 1; ?>" class="text-dark"> <?php echo $category->name; ?></label>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Featured Products -->
                <div class="featured-product mb-4">
                    <h4 class="mb-3">Featured products</h4>
                    <?php
                    $featured_products = wc_get_products(array(
                        'limit' => 3,
                        'status' => 'publish',
                        'featured' => true
                    ));
                    foreach ($featured_products as $product): ?>
                        <div class="featured-product-item">
                            <div class="rounded me-4" style="width: 100px; height: 100px;">
                                <img src="<?php echo wp_get_attachment_url($product->get_image_id()); ?>" class="img-fluid rounded" alt="<?php echo $product->get_name(); ?>">
                            </div>
                            <div>
                                <h6 class="mb-2"><?php echo $product->get_name(); ?></h6>
                                <div class="d-flex mb-2">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="fa fa-star <?php echo ($i <= $product->get_average_rating()) ? '' : 'text-secondary'; ?>"></i>
                                    <?php endfor; ?>
                                </div>
                                <div class="d-flex mb-2">
                                    <h5 class="fw-bold me-2"><?php echo wc_price($product->get_price()); ?></h5>
                                    <?php if ($product->get_sale_price()): ?>
                                        <h5 class="text-danger text-decoration-line-through"><?php echo wc_price($product->get_regular_price()); ?></h5>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <div class="d-flex justify-content-center my-4">
                        <a href="<?php echo wc_get_page_permalink('shop'); ?>" class="btn btn-primary px-4 py-3 rounded-pill w-100">Vew More</a>
                    </div>
                </div>

                <!-- Promo Banner -->
                <a href="<?php echo wc_get_page_permalink('shop'); ?>">
                    <div class="position-relative">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/product-banner-2.jpg" class="img-fluid w-100 rounded" alt="Image">
                        <div class="text-center position-absolute d-flex flex-column align-items-center justify-content-center rounded p-4"
                            style="width: 100%; height: 100%; top: 0; right: 0; background: rgba(242, 139, 0, 0.3);">
                            <h5 class="display-6 text-primary">SALE</h5>
                            <h4 class="text-secondary">Get UP To 50% Off</h4>
                            <a href="<?php echo wc_get_page_permalink('shop'); ?>" class="btn btn-primary rounded-pill px-4">Shop Now</a>
                        </div>
                    </div>
                </a>

                <!-- Product Tags -->
                <div class="product-tags py-4">
                    <h4 class="mb-3">PRODUCT TAGS</h4>
                    <div class="product-tags-items bg-light rounded p-3">
                        <?php
                        $tags = get_terms('product_tag', array('hide_empty' => true));
                        foreach ($tags as $tag): ?>
                            <a href="<?php echo get_term_link($tag); ?>" class="border rounded py-1 px-2 mb-2"><?php echo $tag->name; ?></a>
                        <?php endforeach; ?>
                    </div>
                </div>

            </div>

            <!--  -->
            <div class="col-lg-9 wow fadeInUp" data-wow-delay="0.1s">
                <!--  -->
                <?php
                // استعلام لأكثر منتج مبيعًا
                $args = array(
                    'post_type' => 'product',
                    'posts_per_page' => 1,
                    'meta_key' => 'total_sales',
                    'orderby' => 'meta_value_num',
                    'order' => 'DESC'
                );
                $best_selling = new WP_Query($args);

                if ($best_selling->have_posts()) :
                    while ($best_selling->have_posts()) : $best_selling->the_post();
                        global $product;
                        $image_url = wp_get_attachment_url(get_post_thumbnail_id($product->get_id()));
                ?>
                        <div class="rounded mb-4 position-relative">
                            <img src="<?php echo esc_url($image_url); ?>" class="img-fluid rounded w-100" style="height: 250px;" alt="<?php the_title(); ?>">
                            <div class="position-absolute rounded d-flex flex-column align-items-center justify-content-center text-center"
                                style="width: 100%; height: 250px; top: 0; left: 0; background: rgba(242, 139, 0, 0.3);">
                                <h4 class="display-5 text-primary">SALE</h4>
                                <h3 class="display-4 text-white mb-4"><?php the_title(); ?></h3>
                                <a href="<?php the_permalink(); ?>" class="btn btn-primary rounded-pill">Shop Now</a>
                            </div>
                        </div>
                <?php
                    endwhile;
                endif;
                wp_reset_postdata();
                ?>

                <!--  -->
                <div class="row g-4">
                    <!-- search -->
                    <div class="col-xl-7">
                        <div class="input-group w-100 mx-auto d-flex">
                            <?php $shop_page_url = get_permalink(wc_get_page_id('shop')); ?>
                            <form role="search" method="get" class="w-100 d-flex" action="<?php echo esc_url($shop_page_url); ?>">
                                <input type="search" class="form-control p-3" placeholder="keywords" value="<?php echo get_search_query(); ?>" name="s" aria-describedby="search-icon-1">
                                <input type="hidden" name="post_type" value="product" />
                                <button type="submit" class="btn btn-primary p-3" id="search-icon-1">
                                    <i class="fa fa-search"></i>
                                </button>
                            </form>
                        </div>
                    </div>


                    <!-- Sort By -->
                    <div class="col-xl-3 text-end">
                        <div class="bg-light ps-3 py-3 rounded d-flex justify-content-between">
                            <label for="electronics">Sort By:</label>
                            <form method="get" id="electronicsform">
                                <?php
                                // نحافظ على HTML الأصلي مع دمج WooCommerce orderby
                                $sort_options = array(
                                    '' => 'Default Sorting',
                                    'popularity' => 'Popularity',
                                    'date' => 'Newness',
                                    'rating' => 'Average Rating',
                                    'price' => 'Low to high',
                                    'price-desc' => 'High to low'
                                );
                                ?>
                                <select id="electronics" name="orderby" class="border-0 form-select-sm bg-light me-3" form="electronicsform" onchange="this.form.submit()">
                                    <?php foreach ($sort_options as $value => $label): ?>
                                        <option value="<?php echo esc_attr($value); ?>" <?php selected(isset($_GET['orderby']) ? $_GET['orderby'] : '', $value); ?>><?php echo esc_html($label); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </form>
                        </div>
                    </div>

                    <!--   /  -->
                    <div class="col-lg-4 col-xl-2">
                        <ul class="nav nav-pills d-inline-flex text-center py-2 px-2 rounded bg-light mb-4">
                            <li class="nav-item me-4">
                                <a class="bg-light" data-bs-toggle="pill" href="#tab-5">
                                    <i class="fas fa-th fa-3x text-primary"></i>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="bg-light" data-bs-toggle="pill" href="#tab-6">
                                    <i class="fas fa-bars fa-3x text-primary"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>


                <!--  -->
                <div class="tab-content">
                    <!-- Grid View -->
                    <div id="tab-5" class="tab-pane fade show p-0 active">
                        <div class="row g-4 product">
                            <?php
                            // WooCommerce Query
                            $args = array(
                                'post_type'      => 'product',
                                'posts_per_page' => 6,
                                'orderby'        => isset($_GET['orderby']) ? wc_clean($_GET['orderby']) : 'date',
                                'order'          => 'DESC'
                            );

                            // إضافة البحث إذا موجود
                            if (isset($_GET['s']) && !empty($_GET['s'])) {
                                $args['s'] = sanitize_text_field($_GET['s']);
                            }

                            $loop = new WP_Query($args);

                            if ($loop->have_posts()) :
                                while ($loop->have_posts()) : $loop->the_post();
                                    global $product;
                                    $image_url = wp_get_attachment_url($product->get_image_id());
                            ?>
                                    <div class="col-lg-4">
                                        <div class="product-item rounded wow fadeInUp" data-wow-delay="0.1s">
                                            <div class="product-item-inner border rounded">
                                                <div class="product-item-inner-item">
                                                    <img src="<?php echo esc_url($image_url); ?>" class="img-fluid w-100 rounded-top" alt="">
                                                    <?php if ($product->is_on_sale()) : ?>
                                                        <div class="product-new">New</div>
                                                    <?php endif; ?>
                                                    <div class="product-details">
                                                        <a href="<?php the_permalink(); ?>"><i class="fa fa-eye fa-1x"></i></a>
                                                    </div>
                                                </div>
                                                <div class="text-center rounded-bottom p-4">
                                                    <a href="<?php the_permalink(); ?>" class="d-block mb-2"><?php the_title(); ?></a>
                                                    <a href="<?php the_permalink(); ?>" class="d-block h4"><?php echo wp_trim_words(get_the_title(), 5, ''); ?></a>
                                                    <?php if ($product->is_on_sale()) : ?>
                                                        <del class="me-2 fs-5"><?php echo wc_price($product->get_regular_price()); ?></del>
                                                        <span class="text-primary fs-5"><?php echo wc_price($product->get_sale_price()); ?></span>
                                                    <?php else: ?>
                                                        <span class="text-primary fs-5"><?php echo wc_price($product->get_regular_price()); ?></span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <div class="product-item-add border border-top-0 rounded-bottom text-center p-4 pt-0">
                                                <a href="<?php echo esc_url($product->add_to_cart_url()); ?>" class="btn btn-primary border-secondary rounded-pill py-2 px-4 mb-4"><i class="fas fa-shopping-cart me-2"></i> Add To Cart</a>
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div class="d-flex">
                                                        <?php
                                                        $average = $product->get_average_rating();
                                                        for ($i = 1; $i <= 5; $i++) {
                                                            echo '<i class="fas fa-star' . ($i <= $average ? ' text-primary' : '') . '"></i>';
                                                        }
                                                        ?>
                                                    </div>
                                                    <div class="d-flex">
                                                        <a href="<?php the_permalink(); ?>" class="text-primary d-flex align-items-center justify-content-center me-3"><span class="rounded-circle btn-sm-square border"><i class="fas fa-random"></i></span></a>
                                                        <a href="#" class="text-primary d-flex align-items-center justify-content-center me-0"><span class="rounded-circle btn-sm-square border"><i class="fas fa-heart"></i></span></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                            <?php
                                endwhile;
                                wp_reset_postdata();
                            else:
                                echo '<p class="text-center">No products found.</p>';
                            endif;
                            ?>

                            <!-- Pagination -->
                            <div class="col-12 wow fadeInUp" data-wow-delay="0.1s">
                                <div class="pagination d-flex justify-content-center mt-5">
                                    <?php
                                    // Pagination for WooCommerce
                                    echo paginate_links(array(
                                        'total'   => $loop->max_num_pages,
                                        'prev_text' => '&laquo;',
                                        'next_text' => '&raquo;',
                                    ));
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- List View -->
                    <div id="tab-6" class="products tab-pane fade show p-0">
                        <div class="row g-4 products-mini">
                            <?php
                            // إعادة استخدام نفس $args
                            $loop = new WP_Query($args);
                            if ($loop->have_posts()) :
                                while ($loop->have_posts()) : $loop->the_post();
                                    global $product;
                                    $image_url = wp_get_attachment_url($product->get_image_id());
                            ?>
                                    <div class="col-lg-6">
                                        <div class="products-mini-item border">
                                            <div class="row g-0">
                                                <div class="col-5">
                                                    <div class="products-mini-img border-end h-100">
                                                        <img src="<?php echo esc_url($image_url); ?>" class="img-fluid w-100 h-100" alt="Image">
                                                        <div class="products-mini-icon rounded-circle bg-primary">
                                                            <a href="<?php the_permalink(); ?>"><i class="fa fa-eye fa-1x text-white"></i></a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-7">
                                                    <div class="products-mini-content p-3">
                                                        <a href="<?php the_permalink(); ?>" class="d-block mb-2"><?php the_title(); ?></a>
                                                        <a href="<?php the_permalink(); ?>" class="d-block h4"><?php echo wp_trim_words(get_the_title(), 5, ''); ?></a>
                                                        <?php if ($product->is_on_sale()) : ?>
                                                            <del class="me-2 fs-5"><?php echo wc_price($product->get_regular_price()); ?></del>
                                                            <span class="text-primary fs-5"><?php echo wc_price($product->get_sale_price()); ?></span>
                                                        <?php else: ?>
                                                            <span class="text-primary fs-5"><?php echo wc_price($product->get_regular_price()); ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="products-mini-add border p-3">
                                                <a href="<?php echo esc_url($product->add_to_cart_url()); ?>" class="btn btn-primary border-secondary rounded-pill py-2 px-4"><i class="fas fa-shopping-cart me-2"></i> Add To Cart</a>
                                                <div class="d-flex">
                                                    <a href="<?php the_permalink(); ?>" class="text-primary d-flex align-items-center justify-content-center me-3"><span class="rounded-circle btn-sm-square border"><i class="fas fa-random"></i></span></a>
                                                    <a href="#" class="text-primary d-flex align-items-center justify-content-center me-0"><span class="rounded-circle btn-sm-square border"><i class="fas fa-heart"></i></span></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                            <?php
                                endwhile;
                                wp_reset_postdata();
                            else:
                                echo '<p class="text-center">No products found.</p>';
                            endif;
                            ?>
                        </div>
                    </div>
                </div>


                <!--  -->
            </div>
        </div>
    </div>
</div>
<!-- Shop Page End -->

<!-- Product Banner Start -->
<div class="container-fluid py-5 last-two-DB">
    <div class="container">
        <div class="row g-4">
            <?php
            // جلب آخر منتجين
            $args = array(
                'post_type'      => 'product',
                'posts_per_page' => 2,
                'orderby'        => 'date',
                'order'          => 'DESC'
            );
            $latest_query = new WP_Query($args);

            $delay = 0.1;
            $animation = ['fadeInLeft', 'fadeInRight'];

            if ($latest_query->have_posts()) :
                $i = 0;
                while ($latest_query->have_posts()) : $latest_query->the_post();
                    global $product;
                    $price_html = $product->get_price_html();
                    $bg_color = ($i == 0) ? 'rgba(255, 255, 255, 0.5)' : 'rgba(242, 139, 0, 0.5)';
                    $btn_class = ($i == 0) ? 'btn-primary' : 'btn-secondary';
            ?>
                    <div class="col-lg-6 wow <?php echo $animation[$i]; ?>" data-wow-delay="<?php echo $delay; ?>s">
                        <a href="<?php the_permalink(); ?>">
                            <div class="<?php echo ($i == 0) ? 'bg-primary' : 'text-center bg-primary'; ?> rounded position-relative">
                                <?php echo $product->get_image('full', array('class' => 'img-fluid w-100 rounded')); ?>
                                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex flex-column justify-content-center rounded p-4"
                                    style="background: <?php echo $bg_color; ?>;">
                                    <h3 class="<?php echo ($i == 0) ? 'display-5 text-primary' : 'display-2 text-secondary'; ?>">
                                        <?php the_title(); ?>
                                        <?php if ($i == 0) echo '<br><span>' . $product->get_type() . '</span>'; ?>
                                    </h3>
                                    <?php if ($i == 0) : ?>
                                        <p class="fs-4 text-muted"><?php echo $price_html; ?></p>
                                    <?php else: ?>
                                        <h4 class="display-5 text-white mb-4">Get UP To <?php echo $product->get_sale_price() ? round((($product->get_regular_price() - $product->get_sale_price()) / $product->get_regular_price()) * 100) : 0; ?>% Off</h4>
                                    <?php endif; ?>
                                    <a href="<?php the_permalink(); ?>" class="btn <?php echo $btn_class; ?> rounded-pill align-self-<?php echo ($i == 0) ? 'start' : 'center'; ?> py-2 px-4">Shop Now</a>
                                </div>
                            </div>
                        </a>
                    </div>
            <?php
                    $i++;
                    $delay += 0.1;
                endwhile;
            endif;
            wp_reset_postdata();
            ?>
        </div>
    </div>
</div>
<!-- Product Banner End -->

<!-- Footer Start -->


<?php get_template_part('template-parts/footer'); ?>