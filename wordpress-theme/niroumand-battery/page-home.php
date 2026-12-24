<?php
/**
 * Template Name: صفحه اصلی (فروشگاه آنلاین)
 *
 * Homepage Template (v2.9.0) — moved from front-page.php in v2.8.0 so `/` can
 * serve the splash screen while the homepage stays available at `/home/`.
 * iShop-inspired phosphor-green/white identity for Niroumand Battery.
 *
 * Section order (structure first, animations layered on top):
 *  1) Amazing Offers (above the slider — v2.9.0)
 *  2) Vehicle battery finder with residence/delivery location (right) +
 *     vertical rectangular hero slider on the left side (v2.9.0)
 *  3) Quick battery categories (L3 circles) + service features strip
 *  4) Premium product grid (iShop white cards)
 *  5) Promotional discount banners (1 large blue + 2 compact green/phosphor)
 *  6) Why drivers choose Niroumand (deep-blue service box, v2.5.0)
 *  7) Battery amperage calculator (existing component, with delivery location)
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

<!-- 1) Amazing Offers (above the slider — v2.9.0) -->
<?php
get_template_part('template-parts/home/amazing-offers', null, array(
    'products' => $offer_products,
    'seeds'    => empty($offer_products) ? $seed_offer : array(),
));
?>

<!-- 2) Vehicle battery finder + residence/delivery location (right) & vertical slider on the left (v2.9.0) -->
<?php
$finder_cars = niroumand_get_car_profiles();
$finder_brands = array_values(array_unique(array_column($finder_cars, 'brand')));
$finder_provinces = niroumand_get_ir_provinces();
$finder_cities = array('گنبد کاووس', 'کلاله', 'گرگان', 'تهران', 'کرج', 'مشهد', 'اصفهان', 'شیراز', 'تبریز', 'اهواز', 'قم', 'رشت', 'ساری', 'بجنورد', 'بیرجند', 'زاهدان', 'کرمان', 'بندرعباس', 'ارومیه', 'اراک', 'کرمانشاه', 'زنجان', 'سنندج', 'همدان', 'یزد', 'قزوین');
?>
<section class="isp-section nb-home-stage" aria-labelledby="nb-home-finder-title">
    <div class="pb-container">
        <div class="nb-home-stage-grid">
            <div class="nb-home-stage-hero">
                <?php get_template_part('template-parts/home/hero-slider'); ?>
            </div>

            <div class="nb-home-stage-main">
                <div class="pb-card nb-home-finder-card">
                    <div class="nb-home-finder-text">
                        <span class="isp-kicker">انتخاب باتری بر اساس خودرو</span>
                        <h2 id="nb-home-finder-title">باتری مناسب خودروی شما چیست؟</h2>
                        <p>ابتدا سازنده و مدل خودرو را انتخاب کنید؛ سپس استان و شهر محل سکونت خود را وارد کنید تا باتری سازگار برای تحویل در همان منطقه هماهنگ شود. ظرفیت پایهٔ تأییدشده و محصول سازگار در صفحه انتخاب خودرو نمایش داده می‌شود.</p>
                    </div>

                    <form id="nbHomeFinder" class="nb-home-finder-form" novalidate>
                        <fieldset class="nb-home-finder-fieldset">
                            <legend><span class="nb-home-finder-step">۱</span> خودروی شما</legend>
                            <div class="nb-home-finder-grid">
                                <div>
                                    <label for="nbHomeBrand">سازنده خودرو</label>
                                    <select id="nbHomeBrand" data-home-brand>
                                        <option value="">انتخاب سازنده…</option>
                                        <?php foreach ($finder_brands as $brand) : ?>
                                            <option value="<?php echo esc_attr($brand); ?>"><?php echo esc_html($brand); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div>
                                    <label for="nbHomeModel">مدل خودرو</label>
                                    <select id="nbHomeModel" data-home-model>
                                        <option value="">انتخاب مدل…</option>
                                        <?php foreach ($finder_cars as $car) : ?>
                                            <option value="<?php echo esc_attr($car['id']); ?>" data-brand="<?php echo esc_attr($car['brand']); ?>" hidden disabled><?php echo esc_html($car['model']); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </fieldset>

                        <fieldset class="nb-home-finder-fieldset nb-home-finder-fieldset--delivery">
                            <legend><span class="nb-home-finder-step">۲</span> محل سکونت و تحویل باتری</legend>
                            <div class="nb-home-finder-grid">
                                <div>
                                    <label for="nbHomeProvince">استان محل سکونت / تحویل</label>
                                    <select id="nbHomeProvince" data-home-province autocomplete="address-level1">
                                        <option value="">انتخاب استان…</option>
                                        <?php foreach ($finder_provinces as $province) : ?>
                                            <option value="<?php echo esc_attr($province); ?>"><?php echo esc_html($province); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div>
                                    <label for="nbHomeCity">شهر محل سکونت / تحویل</label>
                                    <input type="text" id="nbHomeCity" data-home-city placeholder="نام شهر" autocomplete="address-level2" list="nbIrCities">
                                </div>
                            </div>
                            <datalist id="nbIrCities">
                                <?php foreach ($finder_cities as $city) : ?>
                                    <option value="<?php echo esc_attr($city); ?>"></option>
                                <?php endforeach; ?>
                            </datalist>
                        </fieldset>

                        <div class="nb-home-finder-actions">
                            <button type="submit" class="pb-pill-btn phosphor pb-spring">مشاهده باتری سازگار</button>
                            <p class="nb-home-finder-delivery" data-home-delivery aria-live="polite"></p>
                        </div>
                        <p class="nb-home-finder-hint" data-home-hint aria-live="polite"></p>
                    </form>

                    <ul class="nb-home-finder-points" aria-label="نکات انتخاب باتری و تحویل">
                        <li>ظرفیت پایهٔ تأییدشده برای خودروی شما، مبنای پیشنهاد باتری است.</li>
                        <li>استان و شهر محل سکونت فقط برای هماهنگی تحویل باتری استفاده می‌شود.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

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
                    <span>۱۲ ماه گارانتی شرکت باتری نیرومند</span>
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

<!-- 6) Why drivers choose Niroumand (replaces best-sellers carousel, v2.5.0) -->
<?php get_template_part('template-parts/home/why-choose'); ?>

<!-- 6.5) Batteries by vehicle origin + brand (v2.4.0) -->
<?php
$iranian_brands = array('سایپا', 'ایران‌خودرو', 'زامیاد');
$foreign_brands = array('رنو', 'کرمان موتور', 'مدیران خودرو', 'بهمن موتور');
$finder_cars_all = niroumand_get_car_profiles();
$iranian_cars = array_values(array_filter($finder_cars_all, function ($c) use ($iranian_brands) { return in_array($c['brand'], $iranian_brands, true); }));
$foreign_cars = array_values(array_filter($finder_cars_all, function ($c) use ($foreign_brands) { return in_array($c['brand'], $foreign_brands, true); }));
?>
<section class="isp-section nb-home-vehicles" aria-labelledby="nb-home-vehicles-title">
    <div class="pb-container">
        <?php
        get_template_part('template-parts/home/section-header', null, array(
            'kicker' => 'انتخاب بر اساس خودرو',
            'title' => 'باتری مناسب خودروهای داخلی و خارجی',
            'subtitle' => 'مدل خودرو را انتخاب کنید تا ظرفیت پایهٔ تأییدشده و محصول سازگار نمایش داده شود.',
            'link_url' => home_url('/battery-finder/'),
            'link_label' => 'انتخاب باتری بر اساس خودرو',
            'heading_id' => 'nb-home-vehicles-title',
        ));
        ?>
        <div class="nb-vehicle-groups" data-reveal-group>
            <div class="pb-card nb-vehicle-group">
                <h3>خودروهای داخلی</h3>
                <ul>
                    <?php foreach ($iranian_cars as $car) : ?>
                        <li><a href="<?php echo esc_url(home_url('/battery-finder/?car=' . $car['id'])); ?>"><?php echo esc_html($car['brand'] . ' — ' . $car['model']); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="pb-card nb-vehicle-group">
                <h3>خودروهای خارجی</h3>
                <ul>
                    <?php foreach ($foreign_cars as $car) : ?>
                        <li><a href="<?php echo esc_url(home_url('/battery-finder/?car=' . $car['id'])); ?>"><?php echo esc_html($car['brand'] . ' — ' . $car['model']); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="pb-card nb-vehicle-group nb-brand-band">
                <h3>برند باتری نیرومند</h3>
                <p>سری L3 سیلد کلسیمی در ظرفیت‌های ۵۰ تا ۷۴ آمپر با گارانتی رسمی ۱۲ ماه.</p>
                <a href="<?php echo esc_url(home_url('/brands/')); ?>" class="pb-pill-btn phosphor pb-spring">مشاهده برندها و محصولات</a>
            </div>
        </div>
    </div>
</section>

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

<!-- 9) Latest articles + selected FAQ (v2.4.0) -->
<?php
$latest_posts = get_posts(array('post_type' => 'post', 'posts_per_page' => 3, 'post_status' => 'publish', 'ignore_sticky_posts' => true));
if (!empty($latest_posts)) :
    ?>
    <section class="isp-section nb-home-articles" aria-labelledby="nb-home-articles-title">
        <div class="pb-container">
            <?php
            get_template_part('template-parts/home/section-header', null, array(
                'kicker' => 'مجله باتری نیرومند',
                'title' => 'آموزش و راهنمای خرید باتری',
                'link_url' => home_url('/blog/'),
                'link_label' => 'مشاهده همه مقالات',
                'heading_id' => 'nb-home-articles-title',
            ));
            ?>
            <div class="isp-product-grid isp-product-grid--archive" data-reveal-group>
                <?php foreach ($latest_posts as $lp) : ?>
                    <article class="pb-card isp-article-card">
                        <span class="isp-kicker">مقاله آموزشی</span>
                        <h3 class="isp-article-title"><a href="<?php echo esc_url(get_permalink($lp)); ?>"><?php echo esc_html(get_the_title($lp)); ?></a></h3>
                        <div class="isp-article-excerpt"><?php echo esc_html(wp_trim_words(get_the_excerpt($lp), 22, '…')); ?></div>
                        <a class="isp-article-more" href="<?php echo esc_url(get_permalink($lp)); ?>"><span>ادامه مطلب</span></a>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<section class="isp-section nb-home-faq" aria-labelledby="nb-home-faq-title">
    <div class="pb-container">
        <?php
        get_template_part('template-parts/home/section-header', null, array(
            'kicker' => 'پرسش‌های پرتکرار',
            'title' => 'سوالات متداول خریداران',
            'link_url' => home_url('/faq/'),
            'link_label' => 'مشاهده همه سوالات',
            'heading_id' => 'nb-home-faq-title',
        ));
        ?>
        <div class="pb-card nb-faq-group" data-reveal>
            <details class="nb-faq-item">
                <summary>چطور باتری سازگار با خودرویم را انتخاب کنم؟</summary>
                <p>از بخش انتخاب باتری بر اساس خودرو، سازنده و مدل را انتخاب کنید تا ظرفیت پایهٔ تأییدشده نمایش داده شود؛ سپس محصول سازگار را در فروشگاه ببینید.</p>
            </details>
            <details class="nb-faq-item">
                <summary>مدت گارانتی محصولات چقدر است؟</summary>
                <p>مدت گارانتی هر محصول در صفحه همان محصول و جدول صفحه گارانتی درج شده است؛ محصولات فعلی سری L3 دارای ۱۲ ماه گارانتی رسمی هستند.</p>
            </details>
            <details class="nb-faq-item">
                <summary>وضعیت سفارش را چطور پیگیری کنم؟</summary>
                <p>در داشبورد سفارش‌ها، مراحل ثبت، پردازش، ارسال و تحویل هر سفارش نمایش داده می‌شود.</p>
            </details>
        </div>
    </div>
</section>

<?php
get_footer();
