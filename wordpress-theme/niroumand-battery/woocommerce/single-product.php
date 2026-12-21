<?php
/**
 * Single Product Template (Theme Override)
 *
 * Keeps the product page inside the theme's main container (no nested <main>)
 * and applies the theme card styling around WooCommerce single-product hooks.
 *
 * @package niroumand-battery
 */

defined('ABSPATH') || exit;

get_header('shop');

remove_action('woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10);
remove_action('woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10);
?>

<section class="pb-section single-product-section">
    <div class="pb-card woocommerce single-product-wrap">
        <?php do_action('woocommerce_before_main_content'); ?>

        <?php while (have_posts()) : ?>
            <?php the_post(); ?>
            <?php wc_get_template_part('content', 'single-product'); ?>
        <?php endwhile; ?>

        <?php do_action('woocommerce_after_main_content'); ?>
    </div>
</section>

<?php
get_footer('shop');
