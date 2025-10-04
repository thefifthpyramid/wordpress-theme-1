<?php get_template_part('template-parts/header'); ?>

<!-- Carousel Start -->
<div class="container-fluid carousel bg-light px-0">
    <div class="row g-0 justify-content-end">
        <!--  -->
        <div class="col-12 col-lg-7 col-xl-9">
            <div id="headerCarousel" class="carousel slide bg-light py-5" data-bs-ride="carousel">
                <div class="carousel-inner">

                    <?php
                    // جلب أعلى 5 منتجات مبيعاً
                    $args = array(
                        'post_type'      => 'product',
                        'posts_per_page' => 5,
                        'meta_key'       => 'total_sales',
                        'orderby'        => 'meta_value_num',
                        'order'          => 'DESC'
                    );
                    $loop = new WP_Query($args);
                    $i = 0;

                    while ($loop->have_posts()) : $loop->the_post();
                        global $product;
                    ?>
                        <div class="carousel-item <?php if ($i == 0) echo 'active'; ?>">
                            <div class="row g-0 align-items-center">
                                <div class="col-xl-6 carousel-img">
                                    <a href="<?php the_permalink(); ?>">
                                        <?php echo $product->get_image('full', array('class' => 'img-fluid w-100')); ?>
                                    </a>
                                </div>
                                <div class="col-xl-6 carousel-content p-4">
                                    <h4 class="text-uppercase fw-bold mb-4">
                                        <?php echo $product->get_categories(); ?>
                                    </h4>
                                    <h1 class="display-3 text-capitalize mb-4"><?php the_title(); ?></h1>
                                    <p class="text-dark mb-3">
                                        <?php echo wp_trim_words(get_the_excerpt(), 15); ?>
                                    </p>
                                    <p class="text-primary fw-bold fs-4 mb-3">
                                        <?php echo $product->get_price_html(); ?>
                                    </p>
                                    <a class="btn btn-primary rounded-pill py-3 px-5" href="<?php the_permalink(); ?>">Shop Now</a>
                                </div>
                            </div>
                        </div>
                    <?php
                        $i++;
                    endwhile;
                    wp_reset_postdata();
                    ?>

                </div>

                <!-- Controls -->
                <button class="carousel-control-prev" type="button" data-bs-target="#headerCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#headerCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
            </div>
        </div>

        <!--  -->
        <div class="col-12 col-lg-5 col-xl-3 wow fadeInRight" data-wow-delay="0.1s">
    <?php
    // last two product with offer
    $args = array(
        'post_type'      => 'product',
        'posts_per_page' => 1,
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

    if ($sale_query->have_posts()) : while ($sale_query->have_posts()) : $sale_query->the_post();
        global $product;
        $regular_price = $product->get_regular_price();
        $sale_price = $product->get_sale_price();
        $discount = $regular_price - $sale_price;
    ?>
        <div class="carousel-header-banner h-100">
            <a href="<?php the_permalink(); ?>">
                <?php echo $product->get_image('full', array('class' => 'img-fluid w-100 h-100', 'style' => 'object-fit: cover;')); ?>
            </a>
            <div class="carousel-banner-offer">
                <p class="bg-primary text-white rounded fs-5 py-2 px-4 mb-0 me-3">
                    Save $<?php echo number_format($discount, 2); ?>
                </p>
                <p class="text-primary fs-5 fw-bold mb-0">Special Offer</p>
            </div>
            <div class="carousel-banner">
                <div class="carousel-banner-content text-center p-4">
                    <a href="<?php the_permalink(); ?>" class="d-block mb-2">
                        <?php echo wc_get_product_category_list($product->get_id()); ?>
                    </a>
                    <a href="<?php the_permalink(); ?>" class="d-block text-white fs-3">
                        <?php the_title(); ?>
                    </a>
                    <del class="me-2 text-white fs-5">$<?php echo number_format($regular_price, 2); ?></del>
                    <span class="text-primary fs-5">$<?php echo number_format($sale_price, 2); ?></span>
                </div>
                <a href="<?php echo esc_url($product->add_to_cart_url()); ?>" class="btn btn-primary rounded-pill py-2 px-4">
                    <i class="fas fa-shopping-cart me-2"></i> Add To Cart
                </a>
            </div>
        </div>
    <?php
    endwhile; endif;
    wp_reset_postdata();
    ?>
</div>

        <!--  -->
    </div>
</div>
<!-- Carousel End -->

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


<!-- Our Products Start -->
<?php echo do_shortcode('[my_products_tabs]'); ?>
<!-- Our Products End -->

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

<!-- Product List Start -->
<div class="container py-5 all-products-sections">
    <div class="text-center mb-5">
        <h4 class="text-primary border-bottom border-2 d-inline-block p-2 rounded">Products</h4>
        <h1 class="display-3">All Product Items</h1>
    </div>

    <div id="productsCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <?php
            // جلب كل المنتجات
            $args = array(
                'post_type' => 'product',
                'posts_per_page' => -1, // كل المنتجات
                'orderby' => 'date',
                'order' => 'DESC',
            );
            $products_query = new WP_Query($args);

            $products_per_slide = 4; // كل Slide يحتوي 4 منتجات
            $total_products = $products_query->post_count;
            $slide_index = 0;
            $product_count = 0;

            if ($products_query->have_posts()) :
                while ($products_query->have_posts()) : $products_query->the_post();
                    global $product;

                    // بداية Slide جديد
                    if ($product_count % $products_per_slide == 0) {
                        $active_class = ($slide_index == 0) ? 'active' : '';
                        echo '<div class="carousel-item ' . $active_class . '"><div class="row g-4">';
                        $slide_index++;
                    }
            ?>
                    <div class="col-6 col-md-3">
                        <div class="card h-100 border">
                            <?php echo $product->get_image('full', array('class' => 'card-img-top')); ?>
                            <div class="card-body">
                                <h6 class="text-muted"><?php echo wc_get_product_category_list($product->get_id(), ', '); ?></h6>
                                <h5><?php the_title(); ?></h5>
                                <p>
                                    <?php if ($product->is_on_sale()) : ?>
                                        <del><?php echo wc_price($product->get_regular_price()); ?></del>
                                        <span class="text-primary"><?php echo wc_price($product->get_sale_price()); ?></span>
                                    <?php else: ?>
                                        <span class="text-primary"><?php echo wc_price($product->get_price()); ?></span>
                                    <?php endif; ?>
                                </p>
                            </div>
                            <div class="card-footer d-flex justify-content-between">
                                <a href="<?php echo esc_url($product->add_to_cart_url()); ?>" class="btn btn-primary btn-sm rounded-pill"><i class="fas fa-shopping-cart me-2"></i>Add</a>
                                <div class="d-flex gap-2">
                                    <a href="<?php echo get_permalink(); ?>" class="btn btn-outline-primary btn-sm rounded-circle"><i class="fas fa-random"></i></a>
                                    <a href="<?php echo get_permalink(); ?>" class="btn btn-outline-primary btn-sm rounded-circle"><i class="fas fa-heart"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
            <?php
                    $product_count++;

                    // نهاية Slide
                    if ($product_count % $products_per_slide == 0 || $product_count == $total_products) {
                        echo '</div></div>'; // إغلاق row و carousel-item
                    }

                endwhile;
            endif;
            wp_reset_postdata();
            ?>
        </div>

        <!-- Controls -->
        <button class="carousel-control-prev" type="button" data-bs-target="#productsCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#productsCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
        </button>
    </div>
</div>

<!-- Product List End -->

<!-- Bestseller Products Start -->
<?php echo do_shortcode('[bestseller_products]'); ?>
<!-- Bestseller Products End -->

<?php get_template_part('template-parts/footer'); ?>