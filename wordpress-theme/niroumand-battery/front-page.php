<?php
/**
 * Homepage Template — Exact Order Requested:
 * 1) Header Menus (get_header)
 * 2) Horizontal Scroll View of Products
 * 3) Quick Battery Categories (L3: 50, 55, 60, 66, 70, 74 Ah)
 * 4) Quick Access Grid
 * 5) Hero Banners & Official Notice Card
 *
 * @package niroumand-battery
 */
get_header();

$woo_active   = class_exists('WooCommerce');
$shop_url     = $woo_active ? wc_get_page_permalink('shop') : home_url('/');
$cart_url     = $woo_active ? wc_get_cart_url() : home_url('/');
$advisor_page = get_page_by_path('quick-advisor');
$advisor_url  = $advisor_page ? get_permalink($advisor_page) : home_url('/quick-advisor/');
$dash_page    = get_page_by_path('dashboard');
$dash_url     = $dash_page ? get_permalink($dash_page) : home_url('/dashboard/');
$admin_url    = is_user_logged_in() ? admin_url() : wp_login_url(admin_url());

$catalog_seed = niroumand_get_l3_catalog();
$live_products = $woo_active
    ? wc_get_products(array(
        'status'  => 'publish',
        'limit'   => 12,
        'orderby' => 'menu_order',
        'order'   => 'ASC',
    ))
    : array();
?>

<!-- 2) اسکرول ویوی محصولات (Horizontal Scroll View of Products) -->
<section class="pb-section" aria-label="محصولات باتری نیرومند">
    <div class="pb-section-header">
        <h1 class="pb-section-title">محصولات سری <span class="pb-mono">L3</span> باتری نیرومند</h1>
        <a href="<?php echo esc_url($shop_url); ?>" class="pb-section-meta">مشاهده همه ←</a>
    </div>

    <div class="pb-scroll-wrap">
        <div class="pb-products-scroll" data-products-scroll>
            <?php
            if (!empty($live_products)) {
                foreach ($live_products as $wc_prod) {
                    get_template_part('template-parts/product-card', null, array('product' => $wc_prod));
                }
            } else {
                foreach ($catalog_seed as $seed_item) {
                    get_template_part('template-parts/product-card', null, array('seed' => $seed_item));
                }
            }
            ?>
        </div>
    </div>
</section>

<!-- 3) دسته‌بندی سریع باتری‌ها (Quick L3 Battery Categories) -->
<section class="pb-section" aria-label="دسته‌بندی سریع باتری‌ها">
    <div class="pb-section-header">
        <h2 class="pb-section-title">دسته‌بندی سریع باتری‌ها</h2>
        <span class="pb-section-meta">۵۰ تا ۷۴ آمپر</span>
    </div>

    <div class="pb-chips-row">
        <a href="<?php echo esc_url($shop_url); ?>" class="pb-cat-chip active">
            <span>همه سری L3</span>
            <span class="pb-cat-count"><?php echo esc_html(niroumand_fa_digits(count($live_products) > 0 ? count($live_products) : count($catalog_seed))); ?></span>
        </a>
        <?php foreach ($catalog_seed as $item) :
            $cat_link = $shop_url;
            if ($woo_active) {
                $term = get_term_by('slug', $item['slug'], 'product_cat');
                if ($term && !is_wp_error($term)) {
                    $term_url = get_term_link($term);
                    if (!is_wp_error($term_url)) {
                        $cat_link = $term_url;
                    }
                }
            }
            ?>
            <a href="<?php echo esc_url($cat_link); ?>" class="pb-cat-chip">
                <span><?php echo esc_html($item['cat_label']); ?></span>
                <span class="pb-cat-count pb-mono">L3</span>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<!-- 4) دسترسی سریع (Quick Access Grid) -->
<section class="pb-section" aria-label="دسترسی سریع">
    <div class="pb-section-header">
        <h2 class="pb-section-title">دسترسی سریع</h2>
    </div>

    <div class="pb-quick-grid">
        <a href="<?php echo esc_url($shop_url); ?>" class="pb-quick-card">
            <span class="pb-quick-icon" aria-hidden="true">⚡</span>
            <span>
                <span class="pb-quick-title" style="display:block;">فروشگاه ووکامرس</span>
                <span class="pb-quick-sub">قیمت‌گذاری و خرید آنلاین L3</span>
            </span>
        </a>

        <a href="<?php echo esc_url($advisor_url); ?>" class="pb-quick-card">
            <span class="pb-quick-icon" aria-hidden="true">✦</span>
            <span>
                <span class="pb-quick-title" style="display:block;">مشاوره سریع</span>
                <span class="pb-quick-sub">انتخاب هوشمند آمپر باتری</span>
            </span>
        </a>

        <a href="<?php echo esc_url($shop_url . '#pb-battery-calculator'); ?>" class="pb-quick-card">
            <span class="pb-quick-icon" aria-hidden="true">◈</span>
            <span>
                <span class="pb-quick-title" style="display:block;">محاسبه‌گر آمپر خودرو</span>
                <span class="pb-quick-sub">یافتن باتری بر اساس مدل خودرو</span>
            </span>
        </a>

        <a href="<?php echo esc_url($cart_url); ?>" class="pb-quick-card">
            <span class="pb-quick-icon" aria-hidden="true">⊞</span>
            <span>
                <span class="pb-quick-title" style="display:block;">سبد خرید</span>
                <span class="pb-quick-sub">تسویه حساب و ثبت سفارش</span>
            </span>
        </a>

        <a href="<?php echo esc_url($dash_url); ?>" class="pb-quick-card">
            <span class="pb-quick-icon" aria-hidden="true">▤</span>
            <span>
                <span class="pb-quick-title" style="display:block;">داشبورد</span>
                <span class="pb-quick-sub">پیگیری سفارش و موجودی انبار</span>
            </span>
        </a>

        <a href="<?php echo esc_url($admin_url); ?>" class="pb-quick-card">
            <span class="pb-quick-icon" aria-hidden="true">⚙</span>
            <span>
                <span class="pb-quick-title" style="display:block;">مدیریت وردپرس</span>
                <span class="pb-quick-sub">ورود مستقیم به پیشخوان WP-Admin</span>
            </span>
        </a>
    </div>
</section>

<!-- 5) Hero Banners & Official Notice -->
<section class="pb-section" aria-label="معرفی محصولات و اطلاعیه رسمی">
    <div class="pb-hero-grid">
        <div class="pb-hero-card">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/img_hero_efb.jpg'); ?>" alt="باتری‌های سری L3 شرکت باتری نیرومند">
            <div class="pb-hero-overlay">
                <span class="pb-hero-pill">باتری نیرومند • سری L3</span>
                <h3>اعتماد، قدرت، حرکت</h3>
                <p style="margin:0 0 12px; font-size:0.9rem; color:#E3EAE4;">
                    عرضه مستقیم باتری‌های ۵۰، ۵۵، ۶۰، ۶۶، ۷۰ و ۷۴ آمپر با گارانتی معتبر شرکت باتری نیرومند.
                </p>
                <a href="<?php echo esc_url($shop_url); ?>" class="pb-pill-btn phosphor">مشاهده و سفارش</a>
            </div>
        </div>

        <div class="pb-hero-card">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/img_hero_solar.jpg'); ?>" alt="محاسبه‌گر آمپر و مشاوره سریع باتری نیرومند">
            <div class="pb-hero-overlay">
                <span class="pb-hero-pill">مشاوره سریع</span>
                <h3>نمی‌دانید کدام آمپر مناسب است؟</h3>
                <p style="margin:0 0 12px; font-size:0.9rem; color:#E3EAE4;">
                    مدل خودروی خود را وارد کنید تا دقیق‌ترین باتری سری L3 پیشنهاد شود.
                </p>
                <a href="<?php echo esc_url($advisor_url); ?>" class="pb-pill-btn phosphor">اجرای محاسبه‌گر</a>
            </div>
        </div>
    </div>

    <div class="pb-notice-card" style="margin-top:16px;">
        <h4>اطلاعیه رسمی شرکت باتری نیرومند</h4>
        <p style="margin:0; font-size:0.9rem;">
            تمامی سفارش‌های آنلاین در <strong style="color:#FFFFFF;">www.niroumand.ir</strong> با گارانتی کامل، تاریخ تولید به‌روز و تست دینام رایگان در شعب گنبد و کلاله تحویل می‌گردند.
        </p>
    </div>
</section>

<?php
get_footer();
