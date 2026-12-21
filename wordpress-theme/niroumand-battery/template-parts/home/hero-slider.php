<?php
/**
 * HeroSlider — full-width iShop-style hero slider (RTL, swipe, autoplay, loop).
 *
 * @package niroumand-battery
 */

if (!defined('ABSPATH')) {
    exit;
}

$slides = isset($args['slides']) && is_array($args['slides']) ? $args['slides'] : niroumand_get_hero_slides();
if (empty($slides)) {
    return;
}
$slides  = array_values($slides);
$total   = count($slides);
$total_fa = niroumand_fa_digits($total);
?>
<section class="isp-hero" aria-label="پیشنهادهای ویژه باتری نیرومند">
    <div class="pb-container">
        <div class="isp-hero-shell" data-hero data-hero-interval="6500" role="region" aria-roledescription="carousel" aria-label="اسلایدر پیشنهادهای ویژه باتری نیرومند">
            <div class="isp-hero-viewport">
                <div class="isp-hero-track" data-hero-track>
                    <?php foreach ($slides as $index => $slide) :
                        $is_first = ($index === 0);
                        $bg       = !empty($slide['bg']) ? $slide['bg'] : '#0A8518';
                        $deep     = !empty($slide['bg_deep']) ? $slide['bg_deep'] : '#043D0C';
                        $glow     = !empty($slide['glow']) ? $slide['glow'] : 'rgba(255, 255, 255, 0.2)';
                        $ink      = !empty($slide['ink']) ? $slide['ink'] : '#FFFFFF';
                        $style    = sprintf('--slide-bg:%s;--slide-deep:%s;--slide-glow:%s;--slide-ink:%s;', $bg, $deep, $glow, $ink);
                        $label    = sprintf('اسلاید %s از %s', niroumand_fa_digits($index + 1), $total_fa);
                        ?>
                        <article class="isp-hero-slide<?php echo $is_first ? ' is-active' : ''; ?>"
                                 data-hero-slide
                                 data-slide-index="<?php echo esc_attr($index); ?>"
                                 style="<?php echo esc_attr($style); ?>"
                                 role="group"
                                 aria-roledescription="slide"
                                 aria-label="<?php echo esc_attr($label); ?>"
                                 <?php echo $is_first ? '' : 'aria-hidden="true"'; ?>>
                            <div class="isp-hero-content">
                                <span class="isp-hero-label"><?php echo esc_html($slide['label']); ?></span>
                                <h2 class="isp-hero-title"><?php echo esc_html($slide['title']); ?></h2>
                                <p class="isp-hero-desc"><?php echo esc_html($slide['desc']); ?></p>
                                <div class="isp-hero-cta-row">
                                    <a class="isp-hero-cta" href="<?php echo esc_url($slide['cta_url']); ?>" <?php echo $is_first ? '' : 'tabindex="-1"'; ?>>
                                        <span><?php echo esc_html($slide['cta_label']); ?></span>
                                        <svg viewBox="0 0 24 24" width="17" height="17" aria-hidden="true" focusable="false">
                                            <path d="M19 12H5m6-6-6 6 6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                            <div class="isp-hero-visual" aria-hidden="true">
                                <span class="isp-hero-ring"></span>
                                <span class="isp-hero-ring is-two"></span>
                                <img src="<?php echo esc_url($slide['image']); ?>"
                                     alt="<?php echo esc_attr(isset($slide['image_alt']) ? $slide['image_alt'] : ''); ?>"
                                     width="600" height="600"
                                     draggable="false"
                                     <?php echo $is_first ? 'fetchpriority="high"' : 'loading="lazy"'; ?>
                                     decoding="async">
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="isp-hero-controls">
                <button type="button" class="isp-hero-arrow is-prev" data-hero-prev aria-label="اسلاید قبلی">
                    <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false">
                        <path d="M9 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                <button type="button" class="isp-hero-arrow is-next" data-hero-next aria-label="اسلاید بعدی">
                    <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false">
                        <path d="M15 6l-6 6 6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>

            <div class="isp-hero-bar">
                <div class="isp-hero-dots" role="group" aria-label="انتخاب اسلاید">
                    <?php foreach ($slides as $index => $slide) : ?>
                        <button type="button"
                                class="isp-hero-dot<?php echo $index === 0 ? ' is-active' : ''; ?>"
                                data-hero-dot="<?php echo esc_attr($index); ?>"
                                aria-label="<?php echo esc_attr(sprintf('نمایش اسلاید %s: %s', niroumand_fa_digits($index + 1), $slide['title'])); ?>"
                                aria-current="<?php echo $index === 0 ? 'true' : 'false'; ?>"></button>
                    <?php endforeach; ?>
                </div>
                <button type="button" class="isp-hero-pause" data-hero-pause aria-label="توقف پخش خودکار" aria-pressed="false">
                    <svg class="is-pause" viewBox="0 0 24 24" width="14" height="14" aria-hidden="true" focusable="false">
                        <path d="M8 5v14M16 5v14" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"/>
                    </svg>
                    <svg class="is-play" viewBox="0 0 24 24" width="14" height="14" aria-hidden="true" focusable="false">
                        <path d="M8 5.5v13l11-6.5z" fill="currentColor"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</section>
