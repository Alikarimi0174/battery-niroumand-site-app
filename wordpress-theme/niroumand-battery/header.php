<?php
/**
 * Theme Header — iShop-inspired RTL header for Niroumand Battery
 *
 * @package niroumand-battery
 */
if (!defined('ABSPATH')) {
    exit;
}

$woo_active   = class_exists('WooCommerce');
$shop_url     = $woo_active ? wc_get_page_permalink('shop') : home_url('/');
$cart_url     = $woo_active ? wc_get_cart_url() : home_url('/');
$cart_count   = ($woo_active && WC()->cart) ? WC()->cart->get_cart_contents_count() : 0;
$advisor_page = get_page_by_path('quick-advisor');
$advisor_url  = $advisor_page ? get_permalink($advisor_page) : home_url('/quick-advisor/');
$dash_url     = niroumand_dashboard_url();
$logo_url     = get_template_directory_uri() . '/assets/images/img_brand_logo.png';
$icon_base    = get_template_directory_uri() . '/assets/icons/';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> data-theme="light">
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0A8518">
    <meta name="format-detection" content="telephone=no">
    <link rel="manifest" href="<?php echo esc_url(home_url('/manifest.webmanifest')); ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo esc_url($icon_base . 'favicon-32.png'); ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo esc_url($icon_base . 'apple-touch-icon.png'); ?>">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="باتری نیرومند">
    <script>
        (function () {
            document.documentElement.classList.add('js');
            /* Light (white) theme is the default. Dark mode is only applied after an explicit user switch. */
            try {
                localStorage.removeItem('pb_theme_mode');
                var saved = localStorage.getItem('pb_theme_mode_v2');
                if (saved === 'dark') {
                    document.documentElement.setAttribute('data-theme', 'dark');
                } else {
                    document.documentElement.setAttribute('data-theme', 'light');
                }
            } catch (e) {}
        })();
    </script>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="isp-header" id="isp-header">
    <div class="isp-header-top">
        <div class="pb-container isp-header-top-inner">
            <a href="<?php echo esc_url(niroumand_home_url()); ?>" class="isp-brand" aria-label="صفحه اصلی باتری نیرومند">
                <span class="isp-brand-logo">
                    <img src="<?php echo esc_url($logo_url); ?>" alt="لوگوی شرکت باتری نیرومند" width="52" height="52">
                </span>
                <span class="isp-brand-text">
                    <span class="isp-brand-title">باتری نیرومند</span>
                    <span class="isp-brand-slogan">اعتماد، قدرت، حرکت</span>
                </span>
            </a>

            <form role="search" method="get" class="isp-search" action="<?php echo esc_url(home_url('/')); ?>">
                <label class="screen-reader-text" for="isp-search-input">جستجو در محصولات</label>
                <input id="isp-search-input" type="search" name="s" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="جستجوی باتری، آمپر یا مدل خودرو…" autocomplete="off">
                <?php if ($woo_active) : ?>
                    <input type="hidden" name="post_type" value="product">
                <?php endif; ?>
                <button type="submit" aria-label="جستجو">
                    <svg viewBox="0 0 24 24" width="19" height="19" aria-hidden="true" focusable="false">
                        <circle cx="11" cy="11" r="6.5" fill="none" stroke="currentColor" stroke-width="2"/>
                        <path d="m16 16 4.3 4.3" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </button>
            </form>

            <div class="isp-header-actions">
                <a href="<?php echo esc_url($dash_url); ?>" class="isp-head-btn is-dash" aria-label="داشبورد سفارش‌ها">
                    <svg viewBox="0 0 24 24" width="21" height="21" aria-hidden="true" focusable="false">
                        <rect x="3.5" y="3.5" width="8" height="8" rx="2.2" fill="none" stroke="currentColor" stroke-width="1.8"/>
                        <rect x="12.5" y="3.5" width="8" height="8" rx="2.2" fill="none" stroke="currentColor" stroke-width="1.8"/>
                        <rect x="3.5" y="12.5" width="8" height="8" rx="2.2" fill="none" stroke="currentColor" stroke-width="1.8"/>
                        <rect x="12.5" y="12.5" width="8" height="8" rx="2.2" fill="none" stroke="currentColor" stroke-width="1.8"/>
                    </svg>
                    <?php echo niroumand_get_dash_badge_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    <span class="isp-head-btn-label">داشبورد</span>
                </a>

                <a href="<?php echo esc_url($cart_url); ?>" class="isp-head-btn is-cart" aria-label="سبد خرید">
                    <svg viewBox="0 0 24 24" width="21" height="21" aria-hidden="true" focusable="false">
                        <path d="M3 4h2.2l2.2 10.5h9.8L19.5 7H6.2" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="9" cy="19" r="1.5" fill="currentColor"/>
                        <circle cx="16.5" cy="19" r="1.5" fill="currentColor"/>
                    </svg>
                    <span class="pb-cart-badge" id="pb-cart-count"><?php echo esc_html(niroumand_fa_digits($cart_count)); ?></span>
                    <span class="isp-head-btn-label">سبد خرید</span>
                </a>

                <button type="button" class="isp-head-btn is-theme" data-theme-toggle aria-label="تغییر تم روشن و تیره" title="تغییر تم">
                    <svg class="isp-ico-moon" viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false">
                        <path d="M20 14.5A8.5 8.5 0 0 1 9.5 4 8.5 8.5 0 1 0 20 14.5Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                    </svg>
                    <svg class="isp-ico-sun" viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false">
                        <circle cx="12" cy="12" r="4.2" fill="none" stroke="currentColor" stroke-width="1.8"/>
                        <path d="M12 2.5v2.4M12 19.1v2.4M2.5 12h2.4M19.1 12h2.4M5.3 5.3l1.7 1.7M17 17l1.7 1.7M18.7 5.3 17 7M7 17l-1.7 1.7" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                </button>

                <button type="button" class="isp-head-btn is-menu" id="pb-mobile-toggle" aria-expanded="false" aria-controls="pb-main-nav" aria-label="باز و بسته کردن منو">
                    <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false">
                        <path d="M4 7h16M4 12h16M4 17h16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <nav class="isp-header-nav" id="pb-main-nav" aria-label="منوی اصلی سایت">
        <div class="pb-container isp-header-nav-inner">
            <a href="<?php echo esc_url($dash_url); ?>" class="isp-mobile-dash">
                <svg viewBox="0 0 24 24" width="19" height="19" aria-hidden="true" focusable="false">
                    <rect x="3.5" y="3.5" width="8" height="8" rx="2.2" fill="none" stroke="currentColor" stroke-width="1.8"/>
                    <rect x="12.5" y="3.5" width="8" height="8" rx="2.2" fill="none" stroke="currentColor" stroke-width="1.8"/>
                    <rect x="3.5" y="12.5" width="8" height="8" rx="2.2" fill="none" stroke="currentColor" stroke-width="1.8"/>
                    <rect x="12.5" y="12.5" width="8" height="8" rx="2.2" fill="none" stroke="currentColor" stroke-width="1.8"/>
                </svg>
                <span>داشبورد</span>
                <?php echo niroumand_get_dash_badge_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            </a>

            <a href="<?php echo esc_url($shop_url); ?>" class="isp-cat-btn">
                <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false">
                    <rect x="4" y="4" width="6.5" height="6.5" rx="1.6" fill="currentColor"/>
                    <rect x="13.5" y="4" width="6.5" height="6.5" rx="1.6" fill="currentColor"/>
                    <rect x="4" y="13.5" width="6.5" height="6.5" rx="1.6" fill="currentColor"/>
                    <rect x="13.5" y="13.5" width="6.5" height="6.5" rx="1.6" fill="currentColor"/>
                </svg>
                <span>دسته‌بندی محصولات</span>
            </a>

            <?php
            if (has_nav_menu('primary')) {
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'isp-nav',
                    'depth'          => 1,
                ));
            } else {
                ?>
                <ul class="isp-nav">
                    <li class="<?php echo niroumand_is_homepage() ? 'current-menu-item' : ''; ?>"><a href="<?php echo esc_url(niroumand_home_url()); ?>">خانه</a></li>
                    <li class="<?php echo ($woo_active && is_shop()) ? 'current-menu-item' : ''; ?>"><a href="<?php echo esc_url($shop_url); ?>">فروشگاه</a></li>
                    <li class="<?php echo is_page('quick-advisor') ? 'current-menu-item' : ''; ?>"><a href="<?php echo esc_url($advisor_url); ?>">مشاوره سریع</a></li>
                    <li class="<?php echo is_page('battery-finder') ? 'current-menu-item' : ''; ?>"><a href="<?php echo esc_url(home_url('/battery-finder/')); ?>">انتخاب باتری خودرو</a></li>
                    <li class="<?php echo is_page('special-offers') ? 'current-menu-item' : ''; ?>"><a href="<?php echo esc_url(home_url('/special-offers/')); ?>">پیشنهاد ویژه</a></li>
                    <li class="<?php echo is_page('faq') ? 'current-menu-item' : ''; ?>"><a href="<?php echo esc_url(home_url('/faq/')); ?>">سوالات متداول</a></li>
                    <li class="nb-dash-item <?php echo is_page('dashboard') ? 'current-menu-item' : ''; ?>"><a href="<?php echo esc_url($dash_url); ?>">داشبورد<?php echo niroumand_get_dash_badge_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></li>
                </ul>
                <?php
            }
            ?>

            <a href="#pb-battery-calculator" class="isp-nav-calc">
                <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true" focusable="false">
                    <path d="M13.5 2 5 13.2h5.2L9.6 22 19 10.3h-5.4z" fill="currentColor"/>
                </svg>
                <span>محاسبه‌گر آمپر رایگان</span>
            </a>

            <div class="isp-mobile-extra">
                <a href="<?php echo esc_url($advisor_url); ?>">مشاوره سریع</a>
                <a href="#pb-battery-calculator">محاسبه‌گر آمپر</a>
            </div>
        </div>
    </nav>
</header>

<main class="<?php echo niroumand_is_homepage() ? 'isp-main' : 'pb-container'; ?>" id="pb-main-content">
