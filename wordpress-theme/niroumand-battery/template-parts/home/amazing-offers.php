<?php
/**
 * AmazingOffersSection — green campaign banner (right) + real countdown + horizontal product carousel (left).
 *
 * Args: products (WC_Product[]), seeds (array fallback)
 *
 * @package niroumand-battery
 */
if (!defined('ABSPATH')) {
    exit;
}

$products = isset($args['products']) && is_array($args['products']) ? $args['products'] : array();
$seeds    = isset($args['seeds']) && is_array($args['seeds']) ? $args['seeds'] : array();
if (empty($products) && empty($seeds)) {
    return;
}

$copy      = niroumand_get_offers_copy();
$deadline  = niroumand_get_offers_deadline();
$now       = time();
$remaining = max(0, $deadline - $now);
$expired   = ($remaining <= 0);
$shop_url  = class_exists('WooCommerce') ? wc_get_page_permalink('shop') : home_url('/');
?>
<section class="isp-section isp-amazing" id="amazing-offers" aria-labelledby="amazing-title">
    <div class="pb-container">
        <div class="isp-amazing-panel is-expired-<?php echo $expired ? 'yes' : 'no'; ?>" data-amazing data-reveal>
            <div class="isp-amazing-banner<?php echo $expired ? ' is-expired' : ''; ?>" data-amazing-banner>
                <span class="isp-amazing-kicker">
                    <svg viewBox="0 0 24 24" width="15" height="15" aria-hidden="true" focusable="false">
                        <path d="M13.5 2 5 13.2h5.2L9.6 22 19 10.3h-5.4z" fill="currentColor"/>
                    </svg>
                    <?php echo esc_html($copy['kicker']); ?>
                </span>
                <h2 id="amazing-title" class="isp-amazing-title"><?php echo esc_html($copy['title']); ?></h2>
                <p class="isp-amazing-sub"><?php echo esc_html($copy['subtitle']); ?></p>

                <?php
                get_template_part('template-parts/home/countdown', null, array(
                    'deadline'  => $deadline,
                    'now'       => $now,
                    'remaining' => $remaining,
                    'expired'   => $expired,
                ));
                ?>

                <a class="isp-amazing-cta" href="<?php echo esc_url($shop_url); ?>">
                    <span><?php echo esc_html($copy['cta_label']); ?></span>
                    <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true" focusable="false">
                        <path d="M19 12H5m6-6-6 6 6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
                <span class="isp-amazing-deco is-one" aria-hidden="true"></span>
                <span class="isp-amazing-deco is-two" aria-hidden="true"></span>
            </div>

            <div class="isp-amazing-body">
                <div class="isp-amazing-head">
                    <div class="isp-amazing-head-text">
                        <span class="isp-kicker">فرصت‌های محدود</span>
                        <h3>تخفیف‌های ویژه این هفته</h3>
                    </div>
                    <div class="isp-carousel-nav" role="group" aria-label="پیمایش پیشنهادهای شگفت‌انگیز">
                        <button type="button" class="isp-nav-btn" data-carousel-prev="amazing-track" aria-controls="amazing-track" aria-label="پیشنهاد قبلی">
                            <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false">
                                <path d="M9 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                        <button type="button" class="isp-nav-btn" data-carousel-next="amazing-track" aria-controls="amazing-track" aria-label="پیشنهاد بعدی">
                            <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false">
                                <path d="M15 6l-6 6 6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="isp-carousel isp-carousel--amazing" data-carousel>
                    <div class="isp-carousel-track" id="amazing-track" data-carousel-track>
                        <?php
                        if (!empty($products)) {
                            foreach ($products as $wc_prod) {
                                get_template_part('template-parts/product-card', null, array(
                                    'product'    => $wc_prod,
                                    'show_stock' => true,
                                ));
                            }
                        } else {
                            foreach ($seeds as $seed_item) {
                                get_template_part('template-parts/product-card', null, array(
                                    'seed'       => $seed_item,
                                    'show_stock' => true,
                                ));
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
