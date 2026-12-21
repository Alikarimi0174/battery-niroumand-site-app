<?php
/**
 * Template Name: پیشنهادهای ویژه
 * Special offers (v2.3.0) — only products with a real sale price are listed.
 *
 * @package niroumand-battery
 */
get_header();
$offer_products = array();
if (class_exists('WooCommerce')) {
    foreach (niroumand_get_l3_catalog() as $item) {
        $pid = wc_get_product_id_by_sku($item['sku']);
        $product = $pid ? wc_get_product($pid) : null;
        if ($product && $product->is_on_sale()) {
            $offer_products[] = $product;
        }
    }
}
?>
<section class="pb-section nb-offers-section">
    <?php niroumand_render_breadcrumbs(); ?>
    <header class="nb-page-head">
        <span class="isp-kicker">پیشنهادهای ویژه</span>
        <h1 class="pb-section-title">محصولات تخفیف‌دار</h1>
        <p>فقط محصولاتی که قیمت فروش واقعی (کمتر از قیمت عادی) دارند در این صفحه فهرست می‌شوند؛ درصد تخفیف از قیمت ثبت‌شده محصول محاسبه می‌شود.</p>
    </header>

    <?php if (!empty($offer_products)) : ?>
        <div class="pb-woo-grid">
            <?php foreach ($offer_products as $product) : ?>
                <?php get_template_part('template-parts/product-card', null, array('product' => $product)); ?>
            <?php endforeach; ?>
        </div>
    <?php else : ?>
        <div class="pb-card isp-empty-state">
            <h2>در حال حاضر پیشنهاد فعالی ثبت نشده است</h2>
            <p>به‌زودی پیشنهادهای ویژه در همین صفحه اعلام می‌شود. برای مشاهده همه محصولات به فروشگاه بروید.</p>
            <a href="<?php echo esc_url(home_url('/shop/')); ?>" class="pb-pill-btn phosphor pb-spring">مشاهده فروشگاه</a>
        </div>
    <?php endif; ?>
</section>
<?php
get_footer();
