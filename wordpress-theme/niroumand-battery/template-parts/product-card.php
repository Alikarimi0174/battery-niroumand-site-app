<?php
/**
 * Shared Product Card (WooCommerce Product or L3 Seed Array)
 *
 * Expects $args['product'] (WC_Product) OR $args['seed'] (array from niroumand_get_l3_catalog()).
 *
 * @package niroumand-battery
 */
if (!defined('ABSPATH')) {
    exit;
}

$wc_product = isset($args['product']) && $args['product'] instanceof WC_Product ? $args['product'] : null;
$seed       = isset($args['seed']) && is_array($args['seed']) ? $args['seed'] : null;

if ($wc_product) {
    $pid        = $wc_product->get_id();
    $title      = $wc_product->get_name();
    $permalink  = get_permalink($pid);
    $ah         = (int) get_post_meta($pid, '_nb_capacity_ah', true);
    $cca        = (int) get_post_meta($pid, '_nb_cca', true);
    $warranty   = (int) get_post_meta($pid, '_nb_warranty_months', true);
    $discount   = (int) get_post_meta($pid, '_nb_discount_percent', true);
    $reg_price  = (float) $wc_product->get_regular_price();
    $sale_price = (float) $wc_product->get_sale_price();
    if ($discount <= 0 && $reg_price > 0 && $sale_price > 0 && $sale_price < $reg_price) {
        $discount = (int) round((($reg_price - $sale_price) / $reg_price) * 100);
    }
    $in_stock   = $wc_product->is_in_stock();
    $price_html = $wc_product->get_price_html();
    $add_url    = $wc_product->is_purchasable() && $in_stock ? $wc_product->add_to_cart_url() : $permalink;
    $add_label  = $in_stock ? 'افزودن به سبد' : 'مشاهده جزئیات';
    $thumb_url  = get_the_post_thumbnail_url($pid, 'medium');
} elseif ($seed) {
    $pid        = 0;
    $title      = $seed['name'];
    $permalink  = class_exists('WooCommerce') ? wc_get_page_permalink('shop') : home_url('/');
    $ah         = (int) $seed['ah'];
    $cca        = (int) $seed['cca'];
    $warranty   = (int) $seed['warranty'];
    $discount   = (int) $seed['discount'];
    $in_stock   = ((int) $seed['stock']) > 0;
    $price_html = '<del>' . esc_html(niroumand_fa_digits(number_format((float) $seed['price']))) . ' ریال</del>'
        . '<span>' . esc_html(niroumand_fa_digits(number_format((float) $seed['sale']))) . ' ریال</span>';
    $add_url    = $permalink;
    $add_label  = 'مشاهده در فروشگاه';
    $thumb_url  = '';
} else {
    return;
}

if ($ah <= 0 && preg_match('/(\d{2})/', $title, $m)) {
    $ah = (int) $m[1];
}
?>
<article class="pb-product-card">
    <div>
        <div class="pb-product-top">
            <?php if (!empty($thumb_url)) : ?>
                <div class="pb-ah-badge" style="padding:0; overflow:hidden;">
                    <img src="<?php echo esc_url($thumb_url); ?>" alt="<?php echo esc_attr($title); ?>" style="width:100%; height:100%; object-fit:cover;">
                </div>
            <?php else : ?>
                <div class="pb-ah-badge" aria-label="ظرفیت <?php echo esc_attr($ah); ?> آمپر">
                    <strong><?php echo esc_html(niroumand_fa_digits($ah > 0 ? $ah : 'L3')); ?></strong>
                    <span>Ah</span>
                </div>
            <?php endif; ?>

            <div style="min-width:0; flex:1;">
                <div class="pb-product-tags">
                    <span class="pb-tag">سری L3</span>
                    <?php if ($discount > 0) : ?>
                        <span class="pb-tag discount"><?php echo esc_html(niroumand_fa_digits($discount)); ?>٪ تخفیف</span>
                    <?php endif; ?>
                    <span class="pb-tag"><?php echo $in_stock ? 'موجود' : 'ناموجود'; ?></span>
                </div>
                <h3 class="pb-product-title">
                    <a href="<?php echo esc_url($permalink); ?>"><?php echo esc_html($title); ?></a>
                </h3>
            </div>
        </div>

        <div class="pb-specs-row" style="margin-top:12px;">
            <?php if ($ah > 0) : ?>
                <span class="pb-spec-chip">ظرفیت: <?php echo esc_html(niroumand_fa_digits($ah)); ?>Ah</span>
            <?php endif; ?>
            <?php if ($cca > 0) : ?>
                <span class="pb-spec-chip">CCA: <?php echo esc_html(niroumand_fa_digits($cca)); ?></span>
            <?php endif; ?>
            <?php if ($warranty > 0) : ?>
                <span class="pb-spec-chip">گارانتی: <?php echo esc_html(niroumand_fa_digits($warranty)); ?> ماه</span>
            <?php endif; ?>
        </div>
    </div>

    <div class="pb-product-footer">
        <div class="pb-price">
            <?php
            echo wp_kses(
                $price_html,
                array(
                    'del'  => array('aria-hidden' => array()),
                    'ins'  => array(),
                    'span' => array('class' => array()),
                    'bdi'  => array(),
                )
            );
            ?>
        </div>
        <a href="<?php echo esc_url($add_url); ?>"
           class="pb-pill-btn phosphor <?php echo ($wc_product && $wc_product->is_purchasable() && $in_stock) ? 'add_to_cart_button ajax_add_to_cart' : ''; ?>"
           <?php if ($wc_product && $wc_product->is_purchasable() && $in_stock) : ?>
               data-product_id="<?php echo esc_attr($pid); ?>"
               data-quantity="1"
           <?php endif; ?>
           style="padding:7px 14px; min-height:40px; font-size:0.84rem; white-space:nowrap;">
            <?php echo esc_html($add_label); ?>
        </a>
    </div>
</article>
