<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title><?php bloginfo('name'); ?></title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="<?php bloginfo('description'); ?>" name="description">

    <!-- css files -->
    <?php wp_head(); ?>
</head>

<body>

    <!-- Spinner Start -->
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->


    <!-- Top bar Start -->
    <div class="container-fluid px-5 d-none border-bottom d-lg-block">
        <div class="row gx-0 align-items-center">

            <!-- the left part -->
            <div class="col-lg-4 text-center text-lg-start mb-lg-0">
                <div class="d-inline-flex align-items-center" style="height: 45px;">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'top_left',
                        'container'      => false,
                        'items_wrap'     => '%3$s', // يطبع <li> فقط
                        'menu_class'     => 'list-inline m-0',
                    ));
                    ?>
                </div>
            </div>

            <!-- center part -->
            <div class="col-lg-4 text-center d-flex align-items-center justify-content-center">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'top_center',
                    'container'      => false,
                    'items_wrap'     => '%3$s',
                    'menu_class'     => 'list-inline m-0',
                ));
                ?>
            </div>

            <!-- the right part -->
            <div class="col-lg-4 text-center text-lg-end">
                <div class="d-inline-flex align-items-center d-flex" style="height: 45px;">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'top_right',
                        'container'      => false,
                        'menu_class'     => '',
                        'walker'         => new Bootstrap_Dropdown_Walker(),
                    ));
                    ?>
                </div>
            </div>


        </div>
    </div>


    <div class="container-fluid px-5 py-4 d-none d-lg-block">
        <div class="row gx-0 align-items-center text-center">
            <!--  -->
            <div class="col-md-4 col-lg-3 text-center text-lg-start">
                <div class="d-inline-flex align-items-center">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="navbar-brand p-0">
                        <?php
                        if (has_custom_logo()) {
                            // Logo
                            the_custom_logo();
                        } else { ?>
                            <!-- name plus logo -->
                            <h1 class="display-5 text-primary m-0">
                                <i class="fas fa-shopping-bag text-secondary me-2"></i>
                                <?php bloginfo('name'); ?>
                            </h1>
                        <?php } ?>
                    </a>
                </div>
            </div>
            <!--  -->

            <!-- <?php echo do_shortcode('[ivory-search id="252" title="Custom Search Form"]'); ?> -->

            <div class="col-md-4 col-lg-6 text-center">
                <div class="position-relative ps-4">
                    <form role="search" method="get" action="<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>" class="d-flex border rounded-pill">

                        <!-- حقل البحث -->
                        <input class="form-control border-0 rounded-pill w-100 py-3"
                            type="text"
                            name="s"
                            placeholder="Search Looking For?"
                            value="<?php echo get_search_query(); ?>" />

                        <!-- قائمة الفئات -->
                        <select class="form-select text-dark border-0 border-start rounded-0 p-3" name="product_cat" style="width: 200px;">
                            <option value="">All Category</option>
                            <?php
                            $terms = get_terms(array(
                                'taxonomy' => 'product_cat',
                                'hide_empty' => true,
                            ));
                            if (!empty($terms) && !is_wp_error($terms)) {
                                foreach ($terms as $term) {
                                    echo '<option value="' . esc_attr($term->slug) . '">' . esc_html($term->name) . '</option>';
                                }
                            }
                            ?>
                        </select>

                        <!-- زر البحث -->
                        <button type="submit" class="btn btn-primary rounded-pill py-3 px-5" style="border: 0;">
                            <i class="fas fa-search"></i>
                        </button>

                    </form>
                </div>
            </div>

            <!--  -->
            <div class="col-md-4 col-lg-3 text-center text-lg-end">
                <div class="d-inline-flex align-items-center">
                    <a href="#" class="text-muted d-flex align-items-center justify-content-center me-3"><span
                            class="rounded-circle btn-md-square border"><i class="fas fa-random"></i></i></a>
                    <a href="#" class="text-muted d-flex align-items-center justify-content-center me-3"><span
                            class="rounded-circle btn-md-square border"><i class="fas fa-heart"></i></a>
                    <!--  -->
                    <a href="<?php echo esc_url(wc_get_cart_url()); ?>" class="text-muted d-flex align-items-center justify-content-center">
                        <span class="rounded-circle btn-md-square border">
                            <i class="fas fa-shopping-cart"></i>
                        </span>
                        <span class="text-dark ms-2">
                            <?php echo WC()->cart->get_cart_subtotal(); ?>
                        </span>
                    </a>
                    <!--  -->
                </div>
            </div>
            <!--  -->
        </div>
    </div>
    <!-- Top bar End -->

    <div class="container-fluid nav-bar p-0">
        <div class="row gx-0 bg-primary px-5 align-items-center">

            <!-- the left part -->
            <div class="col-lg-3 d-none d-lg-block">
                <nav class="navbar navbar-light position-relative" style="width: 250px;">
                    <button class="navbar-toggler border-0 fs-4 w-100 px-0 text-start collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#allCat">
                        <h4 class="m-0"><i class="fa fa-bars me-2"></i>All Categories</h4>
                    </button>
                    <div class="navbar-collapse rounded-bottom collapse" id="allCat">
                        <div class="navbar-nav ms-auto py-0">
                            <?php
                            wp_nav_menu(array(
                                'theme_location' => 'nav_left',
                                'container'      => false,
                                'items_wrap'     => '<ul class="list-unstyled categories-bars">%3$s</ul>',
                                'walker'         => new Categories_Walker(),
                            ));
                            ?>
                        </div>
                    </div>
                </nav>
            </div>

            <!-- the right part -->
            <div class="col-12 col-lg-9">
                <nav class="navbar navbar-expand-lg navbar-light bg-primary">
                    <a href="" class="navbar-brand d-block d-lg-none">
                        <h1 class="display-5 text-secondary m-0"><i class="fas fa-shopping-bag text-white me-2"></i>Electro</h1>
                    </a>
                    <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                        <span class="fa fa-bars fa-1x"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarCollapse">
                        <div class="navbar-nav ms-auto py-0">
                            <?php
                            wp_nav_menu(array(
                                'theme_location' => 'nav_right',
                                'container'      => false,
                                'items_wrap'     => '%3$s',
                                'walker'         => new Bootstrap_Walker(),
                            ));
                            ?>
                        </div>
                        <a href="" class="btn btn-secondary rounded-pill py-2 px-4 px-lg-3 mb-3 mb-md-3 mb-lg-0"><i class="fa fa-mobile-alt me-2"></i> +20 01155 170028</a>
                    </div>
                </nav>
            </div>


        </div>
    </div>

<script>
    
// @@@@@@@@@@@@@@@@@@@@@@@

</script>