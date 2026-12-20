<?php
/**
 * Theme Header - RTL Powerful Battery Navigation
 *
 * @package niroumand-battery
 */
if (!defined('ABSPATH')) {
    exit;
}

$shop_url     = class_exists('WooCommerce') ? wc_get_page_permalink('shop') : home_url('/');
$cart_url     = class_exists('WooCommerce') ? wc_get_cart_url() : home_url('/');
$cart_count   = (class_exists('WooCommerce') && WC()->cart) ? WC()->cart->get_cart_contents_count() : 0;
$advisor_page = get_page_by_path('quick-advisor');
$advisor_url  = $advisor_page ? get_permalink($advisor_page) : home_url('/quick-advisor/');
$dash_page    = get_page_by_path('dashboard');
$dash_url     = $dash_page ? get_permalink($dash_page) : home_url('/dashboard/');
$admin_url    = is_user_logged_in() ? admin_url() : wp_login_url(admin_url());
$admin_label  = is_user_logged_in() ? 'مدیریت وردپرس' : 'ورود مدیریت';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> dir="rtl" data-theme="dark">
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('pb_theme_mode');
                if (saved === 'light' || saved === 'dark') {
                    document.documentElement.setAttribute('data-theme', saved);
                }
            } catch (e) {}
        })();
    </script>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="pb-header">
    <div class="pb-container pb-header-inner">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="pb-brand">
            <span class="pb-logo-badge">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/img_brand_logo.png'); ?>" alt="لوگوی شرکت باتری نیرومند">
            </span>
            <span>
                <span class="pb-brand-title" style="display:block;">باتری نیرومند</span>
                <span class="pb-brand-slogan" style="display:block;">اعتماد، قدرت، حرکت</span>
            </span>
        </a>

        <nav class="pb-nav-wrap" id="pb-main-nav" aria-label="منوی اصلی سایت">
            <?php
            if (has_nav_menu('primary')) {
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'pb-nav',
                    'depth'          => 1,
                ));
            } else {
                ?>
                <ul class="pb-nav">
                    <li><a href="<?php echo esc_url(home_url('/')); ?>" class="<?php echo is_front_page() ? 'active' : ''; ?>">خانه</a></li>
                    <li><a href="<?php echo esc_url($shop_url); ?>" class="<?php echo (class_exists('WooCommerce') && is_shop()) ? 'active' : ''; ?>">فروشگاه</a></li>
                    <li><a href="<?php echo esc_url($advisor_url); ?>" class="<?php echo is_page('quick-advisor') ? 'active' : ''; ?>">مشاوره سریع</a></li>
                    <li><a href="<?php echo esc_url($dash_url); ?>" class="<?php echo is_page('dashboard') ? 'active' : ''; ?>">داشبورد</a></li>
                </ul>
                <?php
            }
            ?>
        </nav>

        <div class="pb-header-actions">
            <button type="button" class="pb-pill-btn" id="pb-theme-toggle" aria-label="تغییر تم سفید و مشکی">
                <span id="pb-theme-label">تم سفید</span>
            </button>

            <a href="<?php echo esc_url($cart_url); ?>" class="pb-pill-btn" aria-label="سبد خرید ووکامرس">
                <span>سبد خرید</span>
                <span class="pb-cart-badge" id="pb-cart-count"><?php echo esc_html(niroumand_fa_digits($cart_count)); ?></span>
            </a>

            <a href="<?php echo esc_url($admin_url); ?>" class="pb-pill-btn primary">
                <span><?php echo esc_html($admin_label); ?></span>
            </a>

            <button type="button" class="pb-pill-btn pb-mobile-toggle" id="pb-mobile-toggle" aria-expanded="false" aria-controls="pb-main-nav">
                منو
            </button>
        </div>
    </div>
</header>

<main class="pb-container">
