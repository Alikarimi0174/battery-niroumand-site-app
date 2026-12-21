<?php
/**
 * Template Name: برندهای باتری
 * Brands directory (v2.3.0) — lists brands actually present in the catalog.
 *
 * @package niroumand-battery
 */
get_header();
$products = array();
if (class_exists('WooCommerce')) {
    foreach (niroumand_get_l3_catalog() as $item) {
        $pid = wc_get_product_id_by_sku($item['sku']);
        if ($pid && wc_get_product($pid)) {
            $products[] = wc_get_product($pid);
        }
    }
}
$shop_url = class_exists('WooCommerce') ? wc_get_page_permalink('shop') : home_url('/shop/');
$logo_url = get_template_directory_uri() . '/assets/images/img_brand_logo.png';
?>
<section class="pb-section nb-brands-section">
    <?php niroumand_render_breadcrumbs(); ?>
    <header class="nb-page-head">
        <span class="isp-kicker">باتری نیرومند</span>
        <h1 class="pb-section-title">برندهای باتری فروشگاه</h1>
        <p>محصولات فعلی فروشگاه از برند باتری نیرومند (سری L3 سیلد کلسیمی) هستند. برندهای آینده پس از افزوده‌شدن به کاتالوگ، در همین صفحه فهرست می‌شوند.</p>
    </header>

    <div class="pb-card nb-brand-card">
        <div class="nb-brand-head">
            <img src="<?php echo esc_url($logo_url); ?>" alt="لوگوی باتری نیرومند" width="72" height="72" loading="lazy">
            <div>
                <h2>باتری نیرومند — سری L3</h2>
                <p>باتری‌های سیلد کلسیمی سری L3 با ظرفیت‌های ۵۰ تا ۷۴ آمپرساعت و گارانتی رسمی ۱۲ تا ۱۸ ماه (مدت دقیق هر مدل در صفحه محصول).</p>
                <p class="nb-brand-count"><?php echo esc_html(niroumand_fa_digits(count($products)) . ' محصول فعال'); ?></p>
                <a href="<?php echo esc_url($shop_url); ?>" class="pb-pill-btn phosphor pb-spring">مشاهده محصولات برند</a>
            </div>
        </div>
    </div>

    <?php if (!empty($products)) : ?>
        <div class="pb-woo-grid">
            <?php foreach ($products as $product) : ?>
                <?php get_template_part('template-parts/product-card', null, array('product' => $product)); ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<?php
get_footer();
