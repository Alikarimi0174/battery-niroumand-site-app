<?php
/**
 * PromotionalBanner — single clickable rounded discount banner.
 *
 * Args: banner (array), size ('large'|'small')
 *
 * @package niroumand-battery
 */
if (!defined('ABSPATH')) {
    exit;
}

$b = isset($args['banner']) && is_array($args['banner']) ? $args['banner'] : array();
if (empty($b['title'])) {
    return;
}
$size  = isset($args['size']) ? (string) $args['size'] : 'small';
$tone  = !empty($b['tone']) ? $b['tone'] : 'green';
$bg    = !empty($b['bg']) ? $b['bg'] : '#0A8518';
$deep  = !empty($b['bg_deep']) ? $b['bg_deep'] : '#043D0C';
$style = sprintf('--promo-bg:%s;--promo-deep:%s;', $bg, $deep);
?>
<a class="isp-promo isp-promo--<?php echo esc_attr($size); ?> isp-promo--<?php echo esc_attr($tone); ?>"
   href="<?php echo esc_url(isset($b['cta_url']) ? $b['cta_url'] : '#'); ?>"
   style="<?php echo esc_attr($style); ?>"
   data-reveal>
    <span class="isp-promo-content">
        <?php if (!empty($b['kicker'])) : ?>
            <span class="isp-promo-kicker"><?php echo esc_html($b['kicker']); ?></span>
        <?php endif; ?>
        <span class="isp-promo-title"><?php echo esc_html($b['title']); ?></span>
        <?php if (!empty($b['desc'])) : ?>
            <span class="isp-promo-desc"><?php echo esc_html($b['desc']); ?></span>
        <?php endif; ?>
        <span class="isp-promo-bottom">
            <?php if (!empty($b['badge'])) : ?>
                <span class="isp-promo-badge"><?php echo esc_html($b['badge']); ?></span>
            <?php endif; ?>
            <span class="isp-promo-cta">
                <span><?php echo esc_html(isset($b['cta_label']) ? $b['cta_label'] : 'مشاهده'); ?></span>
                <svg viewBox="0 0 24 24" width="15" height="15" aria-hidden="true" focusable="false">
                    <path d="M19 12H5m6-6-6 6 6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
        </span>
    </span>
    <span class="isp-promo-visual" aria-hidden="true">
        <span class="isp-promo-glow"></span>
        <img src="<?php echo esc_url(isset($b['image']) ? $b['image'] : ''); ?>"
             alt=""
             width="600" height="600"
             loading="lazy" decoding="async">
    </span>
</a>
