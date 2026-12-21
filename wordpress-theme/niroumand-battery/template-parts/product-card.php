<?php
/**
 * Shared Product Card — iShop-inspired premium white card
 *
 * Expects $args['product'] (WC_Product) OR $args['seed'] (array from niroumand_get_l3_catalog()).
 * Optional $args['show_stock'] (bool) adds a stock availability meter (used in Amazing Offers).
 *
 * @package niroumand-battery
 */
if (!defined('ABSPATH')) {
    exit;
}

$wc_product = isset($args['product']) && $args['product'] instanceof WC_Product ? $args['product'] : null;
$seed       = isset($args['seed']) && is_array($args['seed']) ? $args['seed'] : null;
$show_stock = !empty($args['show_stock']);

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
    $in_stock    = $wc_product->is_in_stock();
    $price_html  = niroumand_get_product_price_html($wc_product);
    $can_buy     = $wc_product->is_purchasable() && $in_stock;
    $add_url     = $can_buy ? $wc_product->add_to_cart_url() : $permalink;
    $add_label   = $can_buy ? 'خرید' : ($in_stock ? 'مشاهده' : 'ناموجود');
    $add_aria    = $can_buy ? sprintf('افزودن %s به سبد خرید', $title) : sprintf('مشاهده جزئیات %s', $title);
    $stock_qty   = $wc_product->get_stock_quantity();
    $stock_qty   = (null !== $stock_qty) ? (int) $stock_qty : null;
    $desc_text   = $wc_product->get_short_description();
    if ($desc_text === '') {
        $desc_text = $wc_product->get_description();
    }
    $desc_text   = wp_strip_all_tags(strip_shortcodes((string) $desc_text));
    $is_featured = $wc_product->get_featured();
    $rating      = (float) $wc_product->get_average_rating();
    $reviews     = (int) $wc_product->get_review_count();
    $image       = niroumand_get_product_image($wc_product, $ah, $title);
    $spec_brand  = trim((string) get_post_meta($pid, '_nb_brand', true));
    $spec_type   = trim((string) get_post_meta($pid, '_nb_battery_type', true));
    $spec_tech   = trim((string) get_post_meta($pid, '_nb_technology', true));
    $spec_pol    = trim((string) get_post_meta($pid, '_nb_polarity', true));
    $spec_dim    = trim((string) get_post_meta($pid, '_nb_dimensions', true));
    $spec_clim   = trim((string) get_post_meta($pid, '_nb_climate', true));
    $spec_volt   = trim((string) get_post_meta($pid, '_nb_voltage', true));
    $spec_sku    = (string) $wc_product->get_sku();
    $price_text  = niroumand_price_text((float) $wc_product->get_price()) . ' ریال';
} elseif ($seed) {
    $pid        = 0;
    $title      = $seed['name'];
    $permalink  = class_exists('WooCommerce') ? wc_get_page_permalink('shop') : home_url('/');
    $ah         = (int) $seed['ah'];
    $cca        = (int) $seed['cca'];
    $warranty   = (int) $seed['warranty'];
    $discount   = (int) $seed['discount'];
    $in_stock   = ((int) $seed['stock']) > 0;
    $can_buy    = false;
    $price_html = niroumand_format_price_html((float) $seed['price'], (float) $seed['sale']);
    $add_url    = $permalink;
    $add_label  = 'مشاهده';
    $add_aria   = 'مشاهده محصولات در فروشگاه';
    $stock_qty  = (int) $seed['stock'];
    $desc_text  = isset($seed['desc']) ? (string) $seed['desc'] : '';
    $is_featured = false;
    $rating     = 0.0;
    $reviews    = 0;
    $image      = niroumand_get_product_image(null, $ah, $title);
    $spec_brand = 'باتری نیرومند';
    $spec_type  = 'سیلد کلسیمی';
    $spec_tech  = 'سیلد کلسیمی (L3)';
    $spec_pol   = '';
    $spec_dim   = '';
    $spec_clim  = '';
    $spec_volt  = '۱۲ ولت';
    $spec_sku   = (string) $seed['sku'];
    $price_text = niroumand_price_text((float) $seed['sale']) . ' ریال';
} else {
    return;
}

if ($ah <= 0) {
    $normalized_title = niroumand_en_digits($title);
    if (preg_match('/(\d{2,3})/', $normalized_title, $m)) {
        $ah = (int) $m[1];
        if (empty($image)) {
            $image = niroumand_get_product_image($wc_product, $ah, $title);
        }
    }
}

/* Trim the short description for the compact card. */
$desc_text = trim(preg_replace('/\s+/u', ' ', $desc_text));
if (mb_strlen($desc_text, 'UTF-8') > 74) {
    $desc_text = rtrim(mb_substr($desc_text, 0, 72, 'UTF-8'), " \x2C\x60\xD8\x8C") . '…';
}

$sub_parts = array('سری L3');
if ($ah > 0) {
    $sub_parts[] = niroumand_fa_digits($ah) . ' آمپر ساعت';
}
if ($cca > 0) {
    $sub_parts[] = 'CCA ' . niroumand_fa_digits($cca);
}
$subtitle = implode(' • ', $sub_parts);

$gallery = isset($image['gallery']) && is_array($image['gallery']) ? $image['gallery'] : array($image['url']);
$gallery = array_slice(array_values(array_filter($gallery)), 0, 4);
$has_multi = count($gallery) > 1;
$dots_count = 4;

$low_stock = ($in_stock && null !== $stock_qty && $stock_qty > 0 && $stock_qty <= 5);
if ($show_stock && $in_stock && null !== $stock_qty && $stock_qty > 0) {
    $stock_max = max(20, $stock_qty);
    $stock_pct = max(8, min(100, (int) round(($stock_qty / $stock_max) * 100)));
}
?>
<article class="pb-product-card isp-card" data-card data-product-id="<?php echo esc_attr($pid); ?>" data-reveal
         data-title="<?php echo esc_attr($title); ?>"
         data-permalink="<?php echo esc_url($permalink); ?>"
         data-ah="<?php echo esc_attr($ah); ?>"
         data-cca="<?php echo esc_attr($cca > 0 ? $cca : ''); ?>"
         data-warranty="<?php echo esc_attr($warranty > 0 ? $warranty : ''); ?>"
         data-brand="<?php echo esc_attr($spec_brand); ?>"
         data-btype="<?php echo esc_attr($spec_type); ?>"
         data-tech="<?php echo esc_attr($spec_tech); ?>"
         data-polarity="<?php echo esc_attr($spec_pol); ?>"
         data-dimensions="<?php echo esc_attr($spec_dim); ?>"
         data-climate="<?php echo esc_attr($spec_clim); ?>"
         data-voltage="<?php echo esc_attr($spec_volt); ?>"
         data-sku="<?php echo esc_attr($spec_sku); ?>"
         data-price-text="<?php echo esc_attr($price_text); ?>"
         data-can-buy="<?php echo $can_buy ? '1' : '0'; ?>"
         data-add-url="<?php echo esc_url($add_url); ?>"
         style="--card-delay:0ms">
    <div class="isp-card-media">
        <a class="isp-card-thumb" href="<?php echo esc_url($permalink); ?>" aria-label="<?php echo esc_attr($title); ?>" tabindex="-1">
            <img src="<?php echo esc_url($image['url']); ?>"
                 alt="<?php echo esc_attr($image['alt']); ?>"
                 width="600" height="600"
                 loading="lazy" decoding="async"
                 data-card-img>
        </a>

        <div class="isp-card-badges">
            <?php if ($discount > 0) : ?>
                <span class="isp-badge isp-badge--sale"><?php echo esc_html(niroumand_fa_digits($discount) . '٪ تخفیف'); ?></span>
            <?php endif; ?>
            <?php if ($low_stock) : ?>
                <span class="isp-badge isp-badge--stock">موجودی محدود</span>
            <?php elseif ($is_featured && $discount <= 0) : ?>
                <span class="isp-badge isp-badge--stock">ویژه</span>
            <?php endif; ?>
        </div>

        <button type="button" class="isp-wish" data-wishlist="<?php echo esc_attr($pid); ?>" aria-pressed="false"
                aria-label="<?php echo esc_attr('افزودن ' . $title . ' به علاقه‌مندی‌ها'); ?>">
            <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false">
                <path d="M12 20.6c-.3 0-.6-.1-.8-.3C7.1 16.9 3.6 13.8 3.6 9.7 3.6 6.9 5.8 4.6 8.5 4.6c1.4 0 2.7.6 3.5 1.7.8-1.1 2.1-1.7 3.5-1.7 2.7 0 4.9 2.3 4.9 5.1 0 4.1-3.5 7.2-7.6 10.6-.2.2-.5.3-.8.3z" fill="currentColor"/>
            </svg>
        </button>

        <?php if ($has_multi) : ?>
            <div class="isp-card-dots" role="group" aria-label="تصاویر محصول">
                <?php for ($i = 0; $i < $dots_count; $i++) :
                    if ($i < count($gallery)) : ?>
                        <button type="button" class="<?php echo $i === 0 ? 'is-active' : ''; ?>" data-gallery-dot="<?php echo esc_attr($i); ?>" data-gallery-src="<?php echo esc_url($gallery[$i]); ?>" aria-label="<?php echo esc_attr('نمایش تصویر ' . niroumand_fa_digits($i + 1)); ?>" aria-pressed="<?php echo $i === 0 ? 'true' : 'false'; ?>"></button>
                    <?php else : ?>
                        <span class="is-empty"></span>
                    <?php endif;
                endfor; ?>
            </div>
        <?php else : ?>
            <div class="isp-card-dots" aria-hidden="true">
                <?php for ($i = 0; $i < $dots_count; $i++) : ?>
                    <span class="<?php echo $i === 0 ? 'is-active' : ''; ?>"></span>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="isp-card-body">
        <h3 class="isp-card-title">
            <a href="<?php echo esc_url($permalink); ?>"><?php echo esc_html($title); ?></a>
        </h3>
        <p class="isp-card-sub"><?php echo esc_html($subtitle); ?></p>
        <?php if ($desc_text !== '') : ?>
            <p class="isp-card-desc"><?php echo esc_html($desc_text); ?></p>
        <?php endif; ?>

        <?php if ($reviews > 0) : ?>
            <div class="isp-card-rating" aria-label="<?php echo esc_attr('امتیاز ' . niroumand_fa_digits($rating) . ' از ۵'); ?>">
                <span class="isp-stars" aria-hidden="true">★</span>
                <span><?php echo esc_html(niroumand_fa_digits(number_format($rating, 1)) . ' (' . niroumand_fa_digits($reviews) . ' نظر)'); ?></span>
            </div>
        <?php endif; ?>

        <?php if (!empty($stock_pct)) : ?>
            <div class="isp-stock-meter">
                <div class="isp-stock-bar" aria-hidden="true"><span style="width:<?php echo esc_attr($stock_pct); ?>%"></span></div>
                <span class="isp-stock-text"><?php echo esc_html('فقط ' . niroumand_fa_digits($stock_qty) . ' عدد در انبار'); ?></span>
            </div>
        <?php endif; ?>

        <button type="button" class="isp-specs-link" data-specs-open aria-haspopup="dialog">
            مشاهده مشخصات فنی
            <svg viewBox="0 0 24 24" width="14" height="14" aria-hidden="true" focusable="false"><path d="M12 5v14M5 12h14" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg>
        </button>

        <div class="isp-card-footer">
            <div class="isp-card-price">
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
               class="isp-buy-btn <?php echo $can_buy ? 'add_to_cart_button ajax_add_to_cart product_type_simple' : 'is-static'; ?>"
               aria-label="<?php echo esc_attr($add_aria); ?>"
               <?php if ($can_buy) : ?>
                   data-product_id="<?php echo esc_attr($pid); ?>"
                   data-quantity="1"
                   rel="nofollow"
               <?php endif; ?>>
                <span class="isp-buy-label" data-buy-label><?php echo esc_html($add_label); ?></span>
                <span class="isp-buy-ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="13" height="13" focusable="false">
                        <path d="M7 17 17 7M9 7h8v8" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
            </a>
        </div>
    </div>
</article>
