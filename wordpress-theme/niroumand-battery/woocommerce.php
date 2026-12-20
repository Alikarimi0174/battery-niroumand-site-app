<?php
/**
 * WooCommerce Wrapper Template (Single Product, Cart, Checkout, Account)
 *
 * @package niroumand-battery
 */
get_header();
?>
<section class="pb-section">
    <div class="pb-card woocommerce">
        <?php woocommerce_content(); ?>
    </div>
</section>
<?php
get_footer();
