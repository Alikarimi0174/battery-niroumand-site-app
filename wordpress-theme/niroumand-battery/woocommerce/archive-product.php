<?php
/**
 * WooCommerce Product Archive / Shop Page
 * Embeds the Car Battery Amperage Calculator + L3 Category Filter Chips + Product Grid.
 *
 * @package niroumand-battery
 */
defined('ABSPATH') || exit;

get_header('shop');

$shop_url     = class_exists('WooCommerce') ? wc_get_page_permalink('shop') : home_url('/');
$catalog_seed = niroumand_get_l3_catalog();
$current_term = is_tax('product_cat') ? get_queried_object() : null;
$current_slug = ($current_term && isset($current_term->slug)) ? $current_term->slug : '';
?>
<section class="pb-section">
    <div class="pb-section-header">
        <div>
            <h1 class="pb-section-title" style="font-size:1.6rem;">
                <?php woocommerce_page_title(); ?>
            </h1>
            <p style="margin:4px 0 0; color:var(--pb-muted); font-size:0.9rem;">
                فروشگاه رسمی ووکامرس شرکت باتری نیرومند — سری <span class="pb-mono">L3</span> (۵۰، ۵۵، ۶۰، ۶۶، ۷۰ و ۷۴ آمپر)
            </p>
        </div>
    </div>

    <?php get_template_part('template-parts/calculator'); ?>

    <div class="pb-chips-row" style="margin-bottom:18px;" aria-label="فیلتر سریع ظرفیت آمپر L3">
        <a href="<?php echo esc_url($shop_url); ?>" class="pb-cat-chip <?php echo empty($current_slug) ? 'active' : ''; ?>">
            <span>همه سری L3</span>
        </a>
        <?php foreach ($catalog_seed as $item) :
            $term_url = $shop_url;
            $term     = get_term_by('slug', $item['slug'], 'product_cat');
            if ($term && !is_wp_error($term)) {
                $link = get_term_link($term);
                if (!is_wp_error($link)) {
                    $term_url = $link;
                }
            }
            ?>
            <a href="<?php echo esc_url($term_url); ?>" class="pb-cat-chip <?php echo ($current_slug === $item['slug']) ? 'active' : ''; ?>">
                <span><?php echo esc_html($item['cat_label']); ?></span>
                <span class="pb-cat-count pb-mono">L3</span>
            </a>
        <?php endforeach; ?>
    </div>

    <?php
    if (woocommerce_product_loop()) {
        do_action('woocommerce_before_shop_loop');
        echo '<div class="pb-woo-grid">';
        if (wc_get_loop_prop('total')) {
            while (have_posts()) {
                the_post();
                do_action('woocommerce_shop_loop');
                wc_get_template_part('content', 'product');
            }
        }
        echo '</div>';
        do_action('woocommerce_after_shop_loop');
    } else {
        ?>
        <div class="pb-card" style="margin-bottom:16px;">
            <p style="margin:0; color:var(--pb-muted);">
                محصولی در این دسته‌بندی ثبت نشده است.
                <?php if (current_user_can('manage_options')) : ?>
                    <a href="<?php echo esc_url(admin_url('admin.php?page=niroumand-setup')); ?>" style="color:var(--pb-accent-text); font-weight:700;">
                        از این بخش محصولات سری L3 را با یک کلیک ایجاد کنید.
                    </a>
                <?php endif; ?>
            </p>
        </div>
        <div class="pb-woo-grid">
            <?php
            foreach ($catalog_seed as $seed_item) {
                get_template_part('template-parts/product-card', null, array('seed' => $seed_item));
            }
            ?>
        </div>
        <?php
    }
    ?>
</section>
<?php
get_footer('shop');
