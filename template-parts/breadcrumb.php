<div class="container-fluid page-header py-5">
    <h1 class="text-center text-white display-6 wow fadeInUp" data-wow-delay="0.1s">
        <?php
        if (is_singular('product')) {
            echo esc_html(get_the_title());
        } elseif (is_product_category()) {
            single_term_title();
        } elseif (is_search()) {
            echo 'Search results for: ' . esc_html(get_search_query());
        } elseif (is_page()) {
            echo esc_html(get_the_title());
        } else {
            echo esc_html(get_bloginfo('name'));
        }
        ?>
    </h1>

    <ol class="breadcrumb justify-content-center mb-0 wow fadeInUp" data-wow-delay="0.3s">
        <li class="breadcrumb-item"><a href="<?php echo home_url(); ?>">Home</a></li>

        <?php if (is_singular('product')) : ?>
            <li class="breadcrumb-item">
                <a href="<?php echo get_permalink(wc_get_page_id('shop')); ?>">Products</a>
            </li>
            <li class="breadcrumb-item active text-white"><?php echo esc_html(get_the_title()); ?></li>

        <?php elseif (is_product_category()) : ?>
            <li class="breadcrumb-item"><a href="<?php echo get_permalink(wc_get_page_id('shop')); ?>">Category</a></li>
            <li class="breadcrumb-item active text-white"><?php single_term_title(); ?></li>

        <?php elseif (is_search()) : ?>
            <li class="breadcrumb-item"><a href="#">Search</a></li>
            <li class="breadcrumb-item active text-white"><?php echo esc_html(get_search_query()); ?></li>

        <?php elseif (is_page()) : ?>
            <li class="breadcrumb-item active text-white"><?php echo esc_html(get_the_title()); ?></li>

        <?php else : ?>
            <li class="breadcrumb-item active text-white"><?php echo esc_html(get_bloginfo('name')); ?></li>
        <?php endif; ?>
    </ol>
</div>
