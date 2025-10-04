<form role="search" method="get" action="<?php echo home_url(); ?>" class="d-flex border rounded-pill">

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