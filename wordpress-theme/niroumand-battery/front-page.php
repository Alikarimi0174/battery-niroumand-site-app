<?php
/**
 * Homepage Template — iShop-inspired phosphor-green/white identity for Niroumand Battery.
 *
 * Section order (structure first, animations layered on top):
 *  1) Hero Slider
 *  2) Quick battery categories (L3 circles) + service features strip
 *  3) Amazing Offers (green campaign banner + real countdown + product carousel)
 *  4) Premium product grid (iShop white cards)
 *  5) Promotional discount banners (1 large blue + 2 compact green/phosphor)
 *  6) Best-sellers product carousel with section header + arrows
 *  7) Battery amperage calculator (existing component)
 *  8) Quick access + official notice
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

$catalog_seed  = niroumand_get_l3_catalog();
$live_products = niroumand_get_home_products(12);
$offer_products = niroumand_get_offer_products($live_products);
$carousel_products = array_reverse($live_products);
$seed_offer = array_values(array_filter($catalog_seed, function ($item) {
    return !empty($item['discount']) && (int) $item['discount'] > 0;
}));
$seed_carousel = array_reverse($catalog_seed);

$products_by_ah = array();
foreach ($live_products as $p) {
    $p_ah = (int) get_post_meta($p->get_id(), '_nb_capacity_ah', true);
    if ($p_ah > 0) {
        $products_by_ah[$p_ah] = $p;
    }
}
$total_products = count($live_products) > 0 ? count($live_products) : count($catalog_seed);
$img_base = niroumand_products_image_base();
?>

<!-- 1) Hero Slider -->
<?php get_template_part('template-parts/home/hero-slider'); ?>

<!-- 2) Quick battery categories + features -->
<section class="isp-section isp-cats" aria-labelledby="isp-cats-title">
    <div class="pb-container">
        <?php
        get_template_part('template-parts/home/section-header', null, array(
            'kicker'     => 'دسته‌بندی سریع',
            'title'      => 'دسته‌بندی‌های محبوب باتری',
            'subtitle'   => 'سری کامل L3 شرکت باتری نیرومند از ۵۰ تا ۷۴ آمپر؛ مدل مناسب خودروی خود را انتخاب کنید.',
            'link_url'   => $shop_url,
            'link_label' => 'مشاهده همه محصولات',
            'heading_id' => 'isp-cats-title',
        ));
        ?>

        <div class="isp-cat-circles" data-reveal>
            <a class="isp-cat-circle" href="<?php echo esc_url($shop_url); ?>">
                <span class="isp-cat-circle-img is-all" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="34" height="34" focusable="false">
                        <rect x="3.5" y="3.5" width="7" height="7" rx="2" fill="currentColor"/>
                        <rect x="13.5" y="3.5" width="7" height="7" rx="2" fill="currentColor" opacity=".55"/>
                        <rect x="3.5" y="13.5" width="7" height="7" rx="2" fill="currentColor" opacity=".55"/>
                        <rect x="13.5" y="13.5" width="7" height="7" rx="2" fill="currentColor"/>
                    </svg>
                </span>
                <span class="isp-cat-circle-label">همه محصولات</span>
                <span class="isp-cat-circle-meta"><?php echo esc_html(niroumand_fa_digits($total_products) . ' مدل باتری'); ?></span>
            </a>

            <?php foreach ($catalog_seed as $item) :
                $ah       = (int) $item['ah'];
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
                $meta_text = 'سری L3';
                if (isset($products_by_ah[$ah]) && $products_by_ah[$ah] instanceof WC_Product) {
                    $live_p = $products_by_ah[$ah];
                    $qty    = $live_p->get_stock_quantity();
                    if ($live_p->is_in_stock()) {
                        $meta_text = (null !== $qty && $qty > 0)
                            ? niroumand_fa_digits($qty) . ' عدد موجود'
                            : 'موجود در انبار';
                    } else {
                        $meta_text = 'ناموجود';
                    }
                }
                ?>
                <a class="isp-cat-circle" href="<?php echo esc_url($cat_link); ?>">
                    <span class="isp-cat-circle-img" aria-hidden="true">
                        <img src="<?php echo esc_url($img_base . 'l3-' . $ah . '.svg'); ?>" alt="" width="600" height="600" loading="lazy" decoding="async">
                    </span>
                    <span class="isp-cat-circle-label"><?php echo esc_html($item['cat_label']); ?></span>
                    <span class="isp-cat-circle-meta"><?php echo esc_html($meta_text); ?></span>
                </a>
            <?php endforeach; ?>
        </div>

        <ul class="isp-features" aria-label="مزایای خرید از باتری نیرومند">
            <li class="isp-feature">
                <span class="isp-feature-ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="22" height="22" focusable="false">
                        <path d="M12 3 5 6v5.5c0 4.3 2.9 7.6 7 9.5 4.1-1.9 7-5.2 7-9.5V6l-7-3Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                        <path d="m9 12 2.2 2.2L15.2 10" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span class="isp-feature-text">
                    <strong>ضمانت اصالت و گارانتی رسمی</strong>
                    <span>۱۲ تا ۱۸ ماه گارانتی شرکت باتری نیرومند</span>
                </span>
            </li>
            <li class="isp-feature">
                <span class="isp-feature-ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="22" height="22" focusable="false">
                        <path d="M3 6.5h10.5v9.5H3zM13.5 9.5H17l3 3V16h-6.5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                        <circle cx="7" cy="17.5" r="1.8" fill="none" stroke="currentColor" stroke-width="1.8"/>
                        <circle cx="16.5" cy="17.5" r="1.8" fill="none" stroke="currentColor" stroke-width="1.8"/>
                    </svg>
                </span>
                <span class="isp-feature-text">
                    <strong>ارسال سریع به سراسر ایران</strong>
                    <span>تحویل مطمئن با بسته‌بندی ایمن و تست سلامت</span>
                </span>
            </li>
            <li class="isp-feature">
                <span class="isp-feature-ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="22" height="22" focusable="false">
                        <path d="M5 13v-1a7 7 0 0 1 14 0v1" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                        <rect x="3.5" y="12.5" width="4" height="6" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/>
                        <rect x="16.5" y="12.5" width="4" height="6" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/>
                        <path d="M18.5 18.5c0 1.6-1.6 2.5-4.5 2.5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                </span>
                <span class="isp-feature-text">
                    <strong>مشاوره تخصصی رایگان</strong>
                    <span>انتخاب آمپر دقیق باتری متناسب با خودروی شما</span>
                </span>
            </li>
            <li class="isp-feature">
                <span class="isp-feature-ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="22" height="22" focusable="false">
                        <rect x="3" y="6" width="18" height="12" rx="3" fill="none" stroke="currentColor" stroke-width="1.8"/>
                        <path d="M3 10h18" fill="none" stroke="currentColor" stroke-width="1.8"/>
                        <path d="M7 14.5h3.5" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
                    </svg>
                </span>
                <span class="isp-feature-text">
                    <strong>پرداخت امن و مطمئن</strong>
                    <span>خرید آنلاین از فروشگاه رسمی ووکامرس نیرومند</span>
                </span>
            </li>
        </ul>
    </div>
</section>

<!-- 3) Amazing Offers -->
<?php
get_template_part('template-parts/home/amazing-offers', null, array(
    'products' => $offer_products,
    'seeds'    => empty($offer_products) ? $seed_offer : array(),
));
?>

<!-- 4) Premium product grid -->
<section class="isp-section isp-products" id="products" aria-labelledby="isp-products-title">
    <div class="pb-container">
        <?php
        get_template_part('template-parts/home/section-header', null, array(
            'kicker'     => 'فروشگاه نیرومند',
            'title'      => 'محصولات منتخب سری L3',
            'subtitle'   => 'باتری‌های سیلد کلسیمی با کیفیت کارخانه‌ای، قیمت شفاف و گارانتی رسمی؛ مناسب برای خودروهای ایرانی و وارداتی.',
            'link_url'   => $shop_url,
            'link_label' => 'مشاهده همه محصولات',
            'heading_id' => 'isp-products-title',
        ));
        ?>
        <div class="isp-product-grid" data-reveal-group>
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

<!-- 5) Promotional discount banners -->
<?php get_template_part('template-parts/home/promo-grid'); ?>

<!-- 6) Best sellers carousel with section header + arrows -->
<?php
get_template_part('template-parts/home/product-carousel', null, array(
    'id'         => 'best-sellers-track',
    'heading_id' => 'isp-bestsellers-title',
    'variant'    => 'soft',
    'kicker'     => 'پرفروش‌ترین‌های سری L3',
    'title'      => 'منتخب مشتریان باتری نیرومند',
    'subtitle'   => 'مدل‌هایی که بیشترین اعتماد مشتریان را جلب کرده‌اند؛ با کشیدن یا لمس کاروسل، همه محصولات را ببینید.',
    'link_url'   => $shop_url,
    'link_label' => 'مشاهده فروشگاه',
    'products'   => $carousel_products,
    'seeds'      => empty($carousel_products) ? $seed_carousel : array(),
));
?>

<!-- 7) Battery amperage calculator -->
<section class="isp-section isp-calculator-band" aria-label="محاسبه‌گر آمپر باتری">
    <div class="pb-container">
        <?php get_template_part('template-parts/calculator'); ?>
    </div>
</section>

<!-- 8) Quick access + official notice -->
<section class="isp-section isp-quick" aria-labelledby="isp-quick-title">
    <div class="pb-container">
        <?php
        get_template_part('template-parts/home/section-header', null, array(
            'kicker'     => 'دسترسی آسان',
            'title'      => 'دسترسی سریع',
            'heading_id' => 'isp-quick-title',
        ));
        ?>
        <div class="isp-quick-grid" data-reveal-group>
            <a href="<?php echo esc_url($advisor_url); ?>" class="isp-quick-card">
                <span class="isp-quick-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="24" height="24" focusable="false">
                        <path d="M4 5.5h16v11H9l-4 3v-3H4z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                        <path d="M8.5 9.5h7M8.5 12.5h4.5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                </span>
                <span class="isp-quick-text">
                    <strong class="isp-quick-title">مشاوره سریع</strong>
                    <span class="isp-quick-sub">انتخاب هوشمند آمپر باتری</span>
                </span>
            </a>

            <a href="#pb-battery-calculator" class="isp-quick-card">
                <span class="isp-quick-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="24" height="24" focusable="false">
                        <rect x="5" y="3" width="14" height="18" rx="3" fill="none" stroke="currentColor" stroke-width="1.8"/>
                        <path d="M8.5 7.5h7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                        <path d="M8.5 12h.01M12 12h.01M15.5 12h.01M8.5 16.5h.01M12 16.5h.01M15.5 16.5h.01" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                    </svg>
                </span>
                <span class="isp-quick-text">
                    <strong class="isp-quick-title">محاسبه‌گر آمپر خودرو</strong>
                    <span class="isp-quick-sub">یافتن باتری بر اساس مدل خودرو</span>
                </span>
            </a>

            <a href="<?php echo esc_url($cart_url); ?>" class="isp-quick-card">
                <span class="isp-quick-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="24" height="24" focusable="false">
                        <path d="M3 4h2.2l2.2 10.5h9.8L19.5 7H6.2" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="9" cy="19" r="1.5" fill="currentColor"/>
                        <circle cx="16.5" cy="19" r="1.5" fill="currentColor"/>
                    </svg>
                </span>
                <span class="isp-quick-text">
                    <strong class="isp-quick-title">سبد خرید</strong>
                    <span class="isp-quick-sub">تسویه حساب و ثبت سفارش</span>
                </span>
            </a>

            <a href="<?php echo esc_url($dash_url); ?>" class="isp-quick-card">
                <span class="isp-quick-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="24" height="24" focusable="false">
                        <rect x="3.5" y="3.5" width="7.5" height="8.5" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/>
                        <rect x="13" y="3.5" width="7.5" height="5" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/>
                        <rect x="13" y="10.5" width="7.5" height="10" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/>
                        <rect x="3.5" y="14" width="7.5" height="6.5" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/>
                    </svg>
                </span>
                <span class="isp-quick-text">
                    <strong class="isp-quick-title">داشبورد <?php echo niroumand_get_dash_badge_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></strong>
                    <span class="isp-quick-sub">پیگیری سفارش و وضعیت ارسال</span>
                </span>
            </a>
        </div>

        <div class="isp-notice" data-reveal>
            <span class="isp-notice-ico" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="22" height="22" focusable="false">
                    <circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.8"/>
                    <path d="M12 10.5V17M12 7.2v.2" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                </svg>
            </span>
            <div class="isp-notice-body">
                <strong>اطلاعیه رسمی شرکت باتری نیرومند</strong>
                <p>
                    تمامی سفارش‌های آنلاین در <bdi dir="ltr"><?php echo esc_html(wp_parse_url(home_url('/'), PHP_URL_HOST)); ?></bdi> با گارانتی کامل، تاریخ تولید به‌روز و تست دینام رایگان در شعب گنبد و کلاله تحویل می‌گردند.
                </p>
            </div>
        </div>
    </div>
</section>

<?php
get_footer();
