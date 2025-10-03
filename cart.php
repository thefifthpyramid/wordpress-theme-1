<?php
/* Template Name: Cart page */
defined('ABSPATH') || exit;
?>

<?php get_template_part('template-parts/header'); ?>
<!-- Navbar & Hero End -->


<!-- Single Page Header start -->
<div class="container-fluid page-header py-5">
    <h1 class="text-center text-white display-6 wow fadeInUp" data-wow-delay="0.1s">Cart Page</h1>
    <ol class="breadcrumb justify-content-center mb-0 wow fadeInUp" data-wow-delay="0.3s">
        <li class="breadcrumb-item"><a href="#">Home</a></li>
        <li class="breadcrumb-item"><a href="#">Pages</a></li>
        <li class="breadcrumb-item active text-white">Cart Page</li>
    </ol>
</div>
<!-- Single Page Header End -->

<!-- Cart Page Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="row">
            <!--  -->
            <div class="col-lg-8">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">Name</th>
                                <th scope="col">Model</th>
                                <th scope="col">Price</th>
                                <th scope="col">Quantity</th>
                                <th scope="col">Total</th>
                                <th scope="col">Handle</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (WC()->cart->get_cart_contents_count() > 0) :
                                foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) :
                                    $product = $cart_item['data'];
                                    $product_id = $cart_item['product_id'];
                                    $quantity = $cart_item['quantity'];
                                    $price = $product->get_price();
                                    $subtotal = $price * $quantity;
                            ?>
                                    <tr data-cart-item="<?php echo esc_attr($cart_item_key); ?>">
                                        <th scope="row">
                                            <p class="mb-0 py-4"><?php echo $product->get_name(); ?></p>
                                        </th>
                                        <td>
                                            <p class="mb-0 py-4"><?php echo $product->get_sku(); ?></p>
                                        </td>
                                        <td>
                                            <p class="mb-0 py-4"><?php echo wc_price($price); ?></p>
                                        </td>
                                        <td>
                                            <div class="input-group quantity py-4" style="width: 100px;">
                                                <button class="btn btn-sm btn-minus rounded-circle bg-light border qty-btn" data-action="minus" data-cart-item="<?php echo esc_attr($cart_item_key); ?>">
                                                    <i class="fa fa-minus"></i>
                                                </button>
                                                <input type="text" class="form-control form-control-sm text-center border-0 cart-qty-input" value="<?php echo $quantity; ?>" readonly data-cart-item="<?php echo esc_attr($cart_item_key); ?>">
                                                <button class="btn btn-sm btn-plus rounded-circle bg-light border qty-btn" data-action="plus" data-cart-item="<?php echo esc_attr($cart_item_key); ?>">
                                                    <i class="fa fa-plus"></i>
                                                </button>
                                            </div>
                                        </td>
                                        <td>
                                            <p class="mb-0 py-4 cart-subtotal" data-cart-item="<?php echo esc_attr($cart_item_key); ?>"><?php echo wc_price($subtotal); ?></p>
                                        </td>
                                        <td class="py-4">
                                            <button class="btn btn-md rounded-circle bg-light border remove-cart-item" data-cart-item="<?php echo esc_attr($cart_item_key); ?>">
                                                <i class="fa fa-times text-danger"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach;
                            else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4">Your cart is empty.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="mt-5 col-lg-4">
                    <form action="<?php echo esc_url(wc_get_cart_url()); ?>" method="post">
                    <input type="text" name="coupon_code" class="border-0 border-bottom rounded me-5 py-3 mb-4" placeholder="Coupon Code">
                    <button class="btn btn-primary rounded-pill px-4 py-3" type="submit" name="apply_coupon">Apply Coupon</button>
                    </form>
                </div>
            </div>
            <!--  -->
            <div class="col-sm-8 col-md-7 col-lg-6 col-xl-4">
                <div class="bg-light rounded">
                    <div class="p-4">
                        <h1 class="display-6 mb-4">Cart <span class="fw-normal">Total</span></h1>
                        <div class="d-flex justify-content-between mb-4">
                            <h5 class="mb-0 me-4">Subtotal:</h5>
                            <p class="mb-0" id="cart-subtotal"><?php echo WC()->cart->get_cart_subtotal(); ?></p>
                        </div>
                        <div class="d-flex justify-content-between">
                            <h5 class="mb-0 me-4">Shipping</h5>
                            <div>
                                <?php $shipping_total = WC()->cart->get_shipping_total(); ?>
                                <p class="mb-0">Flat rate: <?php echo wc_price($shipping_total); ?></p>
                            </div>
                        </div>
                        <p class="mb-0 text-end">Shipping to <?php echo WC()->customer->get_shipping_country(); ?>.</p>
                    </div>
                    <div class="py-4 mb-4 border-top border-bottom d-flex justify-content-between">
                        <h5 class="mb-0 ps-4 me-4">Total</h5>
                        <p class="mb-0 pe-4" id="cart-total"><?php echo WC()->cart->get_total('edit'); ?></p>
                    </div>
                    <a href="<?php echo esc_url(wc_get_checkout_url()); ?>" class="btn btn-primary rounded-pill px-4 py-3 text-uppercase mb-4 ms-4">Proceed Checkout</a>
                </div>
            </div>
            <!--  -->
            
        </div><!-- End row -->
        
            

    </div>
</div>

<!-- Cart Page End -->

<!-- Bestseller Products Start -->
<?php echo do_shortcode('[bestseller_products]'); ?>
<!-- Bestseller Products End -->

<?php get_template_part('template-parts/footer'); ?>