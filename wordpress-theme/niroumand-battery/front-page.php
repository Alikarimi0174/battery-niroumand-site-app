<?php
/**
 * Front Page — Full-screen Splash Screen (v2.8.0).
 *
 * Shown on every entry to `/` with NO auto-redirect: visitors choose one of
 * three routes — «فروش آنلاین» (/home/), «تماس با مشاور» (/consult/) or
 * «ثبت گارانتی» (/warranty/). Standalone document (no site header/footer) so
 * the splash stays edge-to-edge; only assets/css/splash.css and
 * assets/js/splash.js are enqueued for this template (see functions.php).
 *
 * @package niroumand-battery
 */

if (!defined('ABSPATH')) {
    exit;
}

$home_url     = niroumand_home_url();
$consult_url  = niroumand_consult_url();
$warranty_url = niroumand_warranty_url();

$base_uri   = get_template_directory_uri();
$icon_uri   = $base_uri . '/assets/icons/';
$brand_icon = $icon_uri . 'icon-512.png';

$video_name   = 'Car_battery_replacement_animation_8a51092b.webm';
$video_url    = $base_uri . '/assets/video/' . $video_name;
$video_file   = get_template_directory() . '/assets/video/' . $video_name;
$video_exists = is_readable($video_file);
?><!DOCTYPE html>
<html <?php language_attributes(); ?> dir="rtl">
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#040906">
    <meta name="color-scheme" content="dark">
    <meta name="format-detection" content="telephone=no">
    <link rel="manifest" href="<?php echo esc_url(home_url('/manifest.webmanifest')); ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo esc_url($icon_uri . 'favicon-32.png'); ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo esc_url($icon_uri . 'apple-touch-icon.png'); ?>">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="باتری نیرومند">
    <?php wp_head(); ?>
</head>
<body <?php body_class('nb-splash-body'); ?>>
<?php wp_body_open(); ?>
<div class="nb-splash<?php echo $video_exists ? '' : ' is-fallback'; ?>" data-nb-splash>
    <div class="nb-splash__bg" aria-hidden="true"></div>

    <header class="nb-splash__brand">
        <span class="nb-splash__logo">
            <img src="<?php echo esc_url($brand_icon); ?>" alt="" width="48" height="48" decoding="async">
        </span>
        <span class="nb-splash__brand-text">
            <strong class="nb-splash__brand-name">باتری نیرومند</strong>
            <span class="nb-splash__brand-tag">اعتماد، قدرت، حرکت</span>
        </span>
    </header>

    <main class="nb-splash__main" id="nb-splash-main">
        <div class="nb-splash__stage" data-splash-stage>
            <div class="nb-splash__media<?php echo $video_exists ? '' : ' is-fallback'; ?>" data-splash-media>
                <div class="nb-splash__fallback" aria-hidden="true">
                    <svg viewBox="0 0 120 120" fill="none" focusable="false" aria-hidden="true">
                        <rect x="20" y="34" width="80" height="58" rx="13" stroke="currentColor" stroke-width="5"/>
                        <rect x="42" y="23" width="16" height="11" rx="3" fill="currentColor"/>
                        <rect x="62" y="23" width="16" height="11" rx="3" fill="currentColor"/>
                        <path d="M65 43 45 67h14l-4 17 20-25H60l5-16Z" fill="#39FF14"/>
                    </svg>
                    <span class="nb-splash__fallback-text">باتری نیرومند • سری L3</span>
                </div>

                <?php if ($video_exists) : ?>
                    <video
                        class="nb-splash__video"
                        data-splash-video
                        autoplay
                        muted
                        loop
                        playsinline
                        preload="auto"
                        aria-hidden="true"
                        tabindex="-1"
                        disablepictureinpicture
                    >
                        <source src="<?php echo esc_url($video_url); ?>" type="video/webm">
                    </video>
                <?php endif; ?>

                <div class="nb-splash__overlay" aria-hidden="true"></div>
                <span class="nb-splash__chip" aria-hidden="true">
                    <span class="nb-splash__chip-dot"></span>
                    سری L3 • گارانتی رسمی ۱۲ تا ۱۸ ماه
                </span>
            </div>
        </div>

        <nav class="nb-splash__actions" aria-label="انتخاب مسیر ورود به باتری نیرومند">
            <a class="nb-splash__btn nb-splash__btn--primary" href="<?php echo esc_url($home_url); ?>" aria-label="فروش آنلاین — ورود به فروشگاه اینترنتی باتری نیرومند">
                <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false">
                    <path d="M3.5 4.5h2.2l2.1 10.4h9.7l1.9-7.4H6" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="9.5" cy="19" r="1.5" fill="currentColor"/>
                    <circle cx="16.5" cy="19" r="1.5" fill="currentColor"/>
                </svg>
                <span class="nb-splash__btn-text">فروش آنلاین</span>
            </a>

            <a class="nb-splash__btn" href="<?php echo esc_url($consult_url); ?>" aria-label="تماس با مشاور — مشاهده شماره تماس مشاوره تخصصی">
                <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false">
                    <path d="M6.3 3.8h3l1.5 3.8-2 1.4a11.6 11.6 0 0 0 5.7 5.7l1.4-2 3.8 1.5v3a2 2 0 0 1-2.2 2A15.7 15.7 0 0 1 4.3 6a2 2 0 0 1 2-2.2Z" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round"/>
                    <path d="M14.5 4.2a6.3 6.3 0 0 1 5.3 5.3M14.2 7.6a2.9 2.9 0 0 1 2.2 2.2" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
                </svg>
                <span class="nb-splash__btn-text">تماس با مشاور</span>
            </a>

            <a class="nb-splash__btn" href="<?php echo esc_url($warranty_url); ?>" aria-label="ثبت گارانتی — ورود به صفحه گارانتی و پشتیبانی">
                <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false">
                    <path d="M12 3.2 19 6v5.2c0 4.5-2.9 8.2-7 9.9-4.1-1.7-7-5.4-7-9.9V6l7-2.8Z" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round"/>
                    <path d="m8.9 12 2.1 2.1 4.2-4.3" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span class="nb-splash__btn-text">ثبت گارانتی</span>
            </a>
        </nav>
    </main>

    <p class="nb-splash__footer">شرکت باتری نیرومند — فروش آنلاین، مشاوره تخصصی و پشتیبانی گارانتی</p>
</div>
<?php wp_footer(); ?>
</body>
</html>
