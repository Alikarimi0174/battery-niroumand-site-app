<?php
/**
 * SectionHeader — consistent Persian section title block with optional carousel nav + "view all" link.
 *
 * Args: title, subtitle, kicker, link_url, link_label, nav_target, heading_id
 *
 * @package niroumand-battery
 */
if (!defined('ABSPATH')) {
    exit;
}

$title       = isset($args['title']) ? (string) $args['title'] : '';
if ($title === '') {
    return;
}
$subtitle    = isset($args['subtitle']) ? (string) $args['subtitle'] : '';
$kicker      = isset($args['kicker']) ? (string) $args['kicker'] : '';
$link_url    = isset($args['link_url']) ? (string) $args['link_url'] : '';
$link_label  = isset($args['link_label']) ? (string) $args['link_label'] : 'مشاهده همه';
$nav_target  = isset($args['nav_target']) ? (string) $args['nav_target'] : '';
$heading_id  = isset($args['heading_id']) ? (string) $args['heading_id'] : '';
?>
<div class="isp-section-head" data-reveal>
    <div class="isp-section-head-text">
        <?php if ($kicker !== '') : ?>
            <span class="isp-kicker"><?php echo esc_html($kicker); ?></span>
        <?php endif; ?>
        <h2 class="isp-section-title"<?php echo $heading_id !== '' ? ' id="' . esc_attr($heading_id) . '"' : ''; ?>>
            <span class="isp-section-title-bar" aria-hidden="true"></span>
            <?php echo esc_html($title); ?>
        </h2>
        <?php if ($subtitle !== '') : ?>
            <p class="isp-section-sub"><?php echo esc_html($subtitle); ?></p>
        <?php endif; ?>
    </div>

    <?php if (($link_url !== '' && $link_url !== '#') || $nav_target !== '') : ?>
        <div class="isp-section-head-actions">
            <?php if ($link_url !== '' && $link_url !== '#') : ?>
                <a class="isp-view-all" href="<?php echo esc_url($link_url); ?>">
                    <span><?php echo esc_html($link_label); ?></span>
                    <svg viewBox="0 0 24 24" width="15" height="15" aria-hidden="true" focusable="false">
                        <path d="M19 12H5m6-6-6 6 6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
            <?php endif; ?>
            <?php if ($nav_target !== '') : ?>
                <div class="isp-carousel-nav" role="group" aria-label="پیمایش محصولات">
                    <button type="button" class="isp-nav-btn" data-carousel-prev="<?php echo esc_attr($nav_target); ?>" aria-controls="<?php echo esc_attr($nav_target); ?>" aria-label="موارد قبلی">
                        <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false">
                            <path d="M9 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                    <button type="button" class="isp-nav-btn" data-carousel-next="<?php echo esc_attr($nav_target); ?>" aria-controls="<?php echo esc_attr($nav_target); ?>" aria-label="موارد بعدی">
                        <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false">
                            <path d="M15 6l-6 6 6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
