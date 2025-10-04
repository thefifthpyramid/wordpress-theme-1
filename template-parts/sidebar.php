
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
