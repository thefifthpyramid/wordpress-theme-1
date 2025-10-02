<?php
/* Template Name: Product page */
defined('ABSPATH') || exit;
?>

<?php get_template_part('template-parts/header'); ?>
<!-- Navbar & Hero End -->

<!-- Single Page Header start -->
<div class="container-fluid page-header py-5">
    <h1 class="text-center text-white display-6 wow fadeInUp" data-wow-delay="0.1s">Single Product</h1>
    <ol class="breadcrumb justify-content-center mb-0 wow fadeInUp" data-wow-delay="0.3s">
        <li class="breadcrumb-item"><a href="#">Home</a></li>
        <li class="breadcrumb-item"><a href="#">Pages</a></li>
        <li class="breadcrumb-item active text-white">Single Product</li>
    </ol>
</div>
<!-- Single Page Header End -->


<!-- Single Products Start -->
<div class="container-fluid shop py-5">
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-lg-5 col-xl-3 wow fadeInUp" data-wow-delay="0.1s">
                <div class="input-group w-100 mx-auto d-flex mb-4">
                    <input type="search" class="form-control p-3" placeholder="keywords"
                        aria-describedby="search-icon-1">
                    <span id="search-icon-1" class="input-group-text p-3"><i class="fa fa-search"></i></span>
                </div>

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

                <div class="featured-product mb-4">
    <h4 class="mb-3">Featured products</h4>

    <?php
    // استدعاء المنتجات (6 منتجات فقط كمثال)
    $args = array(
        'post_type' => 'product',
        'posts_per_page' => 6,
        'orderby' => 'date',
        'order' => 'DESC'
    );
    $loop = new WP_Query($args);

    if ( $loop->have_posts() ) :
        while ( $loop->have_posts() ) : $loop->the_post();
            global $product;
            $image = get_the_post_thumbnail_url( get_the_ID(), 'full' );
            $title = get_the_title();
            $price = $product->get_price_html();
            $regular_price = $product->get_regular_price();
            $rating = $product->get_average_rating();
    ?>
        <div class="featured-product-item">
            <div class="rounded me-4" style="width: 100px; height: 100px;">
                <img src="<?php echo esc_url($image); ?>" class="img-fluid rounded" alt="<?php echo esc_attr($title); ?>">
            </div>
            <div>
                <h6 class="mb-2"><?php echo esc_html($title); ?></h6>
                <div class="d-flex mb-2">
                    <?php
                    for($i=1; $i<=5; $i++){
                        if($i <= $rating){
                            echo '<i class="fa fa-star"></i>';
                        } else {
                            echo '<i class="fa fa-star text-secondary"></i>';
                        }
                    }
                    ?>
                </div>
                <div class="d-flex mb-2">
                    <h5 class="fw-bold me-2"><?php echo $price; ?></h5>
                    <?php if($product->is_on_sale()): ?>
                        <h5 class="text-danger text-decoration-line-through"><?php echo wc_price($regular_price); ?></h5>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php
        endwhile;
        wp_reset_postdata();
    else :
        echo '<p>No products found</p>';
    endif;
    ?>

    <div class="d-flex justify-content-center my-4">
        <a href="<?php echo get_permalink( wc_get_page_id( 'shop' ) ); ?>" class="btn btn-primary px-4 py-3 rounded-pill w-100">View More</a>
    </div>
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
                <!-- PRODUCT TAGS -->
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
            <!-- Wordpress Single product -->
            <?php
            defined('ABSPATH') || exit;

            global $post;
            $product = wc_get_product($post->ID);

            if ($product && is_a($product, 'WC_Product')) :
                $images = $product->get_gallery_image_ids();
                $main_image_url = wp_get_attachment_url($product->get_image_id());
            ?>

                <div class="col-lg-7 col-xl-9 wow fadeInUp single-product-page" data-wow-delay="0.1s">
                    <div class="row g-4 single-product">
                        <!-- الصور -->
                        <div class="col-xl-6">
                            <div class="single-carousel owl-carousel owl-loaded owl-drag">
                                <!-- الصورة الرئيسية -->
                                <div class="single-inner bg-light rounded">
                                    <img src="<?php echo esc_url($main_image_url); ?>" class="img-fluid rounded" alt="<?php echo esc_attr($product->get_name()); ?>">
                                </div>

                                <!-- صور المعرض -->
                                <?php foreach ($images as $img_id) :
                                    $img_url = wp_get_attachment_url($img_id); ?>
                                    <div class="single-inner bg-light rounded">
                                        <img src="<?php echo esc_url($img_url); ?>" class="img-fluid rounded" alt="<?php echo esc_attr($product->get_name()); ?>">
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- بيانات المنتج -->
                        <div class="col-xl-6">
                            <h4 class="fw-bold mb-3"><?php echo $product->get_name(); ?></h4>
                            <p class="mb-3">Category: <?php echo wc_get_product_category_list($product->get_id()); ?></p>
                            <h5 class="fw-bold mb-3"><?php echo wc_price($product->get_price()); ?></h5>

                            <div class="d-flex mb-4">
                                <?php
                                $average = $product->get_average_rating();
                                for ($i = 1; $i <= 5; $i++) {
                                    echo '<i class="fa fa-star' . ($i <= $average ? ' text-secondary' : '') . '"></i>';
                                }
                                ?>
                            </div>

                            <div class="mb-3">
                                <div class="btn btn-primary d-inline-block rounded text-white py-1 px-4 me-2">
                                    <i class="fab fa-facebook-f me-1"></i> Share
                                </div>
                                <div class="btn btn-secondary d-inline-block rounded text-white py-1 px-4 ms-2">
                                    <i class="fab fa-twitter ms-1"></i> Share
                                </div>
                            </div>

                            <div class="d-flex flex-column mb-3">
                                <small>Product SKU: <?php echo $product->get_sku() ?: 'N/A'; ?></small>
                                <small>Available: <strong class="text-primary"><?php echo $product->get_stock_quantity(); ?> items in stock</strong></small>
                            </div>

                            <p class="mb-4"><?php echo $product->get_description(); ?></p>

                            <!-- Quantity + Add to cart -->
                            <div class="input-group quantity mb-5" style="width: 100px;">
                                <div class="input-group-btn">
                                    <button class="btn btn-sm btn-minus rounded-circle bg-light border">
                                        <i class="fa fa-minus"></i>
                                    </button>
                                </div>
                                <input type="text" class="form-control form-control-sm text-center border-0" value="1">
                                <div class="input-group-btn">
                                    <button class="btn btn-sm btn-plus rounded-circle bg-light border">
                                        <i class="fa fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                            <a href="<?php echo esc_url($product->add_to_cart_url()); ?>" class="btn btn-primary border border-secondary rounded-pill px-4 py-2 mb-4 text-primary">
                                <i class="fa fa-shopping-bag me-2 text-white"></i> Add to cart
                            </a>
                        </div>

                        <!-- Tabs -->
                        <div class="col-lg-12">
                            <nav>
                                <div class="nav nav-tabs mb-3">
                                    <button class="nav-link active border-white border-bottom-0" type="button" role="tab" data-bs-toggle="tab" data-bs-target="#nav-about">Description</button>
                                    <button class="nav-link border-white border-bottom-0" type="button" role="tab" data-bs-toggle="tab" data-bs-target="#nav-reviews">Reviews</button>
                                </div>
                            </nav>
                            <div class="tab-content mb-5">
                                <div class="tab-pane active" id="nav-about">
                                    <?php echo $product->get_description(); ?>
                                </div>
                                <div class="tab-pane" id="nav-reviews">
                                    <?php
                                    $comments = get_comments(array(
                                        'post_id' => $post->ID,
                                        'status' => 'approve'
                                    ));
                                    if ($comments) {
                                        foreach ($comments as $comment) { ?>
                                            <div class="d-flex mb-3">
                                                <img src="<?php echo get_avatar_url($comment->user_id); ?>" class="img-fluid rounded-circle p-3" style="width:100px; height:100px;" alt="">
                                                <div>
                                                    <p class="mb-2" style="font-size: 14px;"><?php echo get_comment_date('F j, Y', $comment); ?></p>
                                                    <div class="d-flex justify-content-between">
                                                        <h5><?php echo esc_html($comment->comment_author); ?></h5>
                                                    </div>
                                                    <p><?php echo esc_html($comment->comment_content); ?></p>
                                                </div>
                                            </div>
                                    <?php }
                                    } else {
                                        echo '<p>No reviews yet.</p>';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>

                        <!-- Review form -->
                        <div class="col-lg-12">
                            <?php comment_form(); ?>
                        </div>
                    </div>
                </div>

            <?php endif; ?>

            <!--  -->
        </div>
    </div>
</div>
<!-- Single Products End -->

<!-- Related Product Start -->
<div class="container-fluid py-5 last-two-DB">
    <div class="container">
        <div class="row g-4">
            <?php
            // getting last two product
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
<!-- Related Product End -->



<?php get_template_part('template-parts/footer'); ?>