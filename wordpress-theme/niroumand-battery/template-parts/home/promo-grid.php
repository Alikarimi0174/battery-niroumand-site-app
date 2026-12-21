<?php
/**
 * DiscountCampaignGrid — one large blue promotional banner + two compact green/phosphor banners.
 *
 * @package niroumand-battery
 */
if (!defined('ABSPATH')) {
    exit;
}

$banners = niroumand_get_promo_banners();
if (empty($banners['large'])) {
    return;
}
$smalls = isset($banners['small']) && is_array($banners['small']) ? $banners['small'] : array();
?>
<section class="isp-section isp-promos" aria-label="تخفیف‌ها و پیشنهادهای ویژه باتری نیرومند">
    <div class="pb-container">
        <div class="isp-promo-grid">
            <?php
            get_template_part('template-parts/home/promo-banner', null, array(
                'banner' => $banners['large'],
                'size'   => 'large',
            ));
            ?>
            <?php if (!empty($smalls)) : ?>
                <div class="isp-promo-stack">
                    <?php foreach ($smalls as $small_banner) : ?>
                        <?php
                        get_template_part('template-parts/home/promo-banner', null, array(
                            'banner' => $small_banner,
                            'size'   => 'small',
                        ));
                        ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
