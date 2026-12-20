<?php
/**
 * Niroumand Battery WordPress & WooCommerce Theme Functions
 *
 * @package niroumand-battery
 */

if (!defined('ABSPATH')) {
    exit;
}

define('NIROUMAND_THEME_VERSION', '1.0.0');

/**
 * Convert Latin digits to Persian digits.
 */
function niroumand_fa_digits($str) {
    $en = array('0', '1', '2', '3', '4', '5', '6', '7', '8', '9');
    $fa = array('۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹');
    return str_replace($en, $fa, (string) $str);
}

/**
 * Branch addresses for Powerful Battery Co.
 */
function niroumand_get_branches() {
    return array(
        array(
            'title'   => 'شعبه مرکزی گنبد (شرکت باتری نیرومند)',
            'city'    => 'گنبد کاووس',
            'address' => 'گنبد – محور گنبد به آزادشهر، بلوار شهید اسودی، روبروی اداره راه و ترابری، سمت راست، شرکت باتری نیرومند',
        ),
        array(
            'title'   => 'شعبه کلاله (شرکت باتری نیرومند)',
            'city'    => 'کلاله',
            'address' => 'کلاله: میدان بسیج، خیابان شعرای یکم',
        ),
    );
}

/**
 * Canonical L3 series catalog seed for Powerful Battery Co.
 */
function niroumand_get_l3_catalog() {
    return array(
        array(
            'sku'       => 'NB-L3-50',
            'ah'        => 50,
            'name'      => 'باتری ۵۰ آمپر L3 شرکت باتری نیرومند',
            'price'     => 58500000,
            'sale'      => 55575000,
            'discount'  => 5,
            'stock'     => 14,
            'cca'       => 460,
            'warranty'  => 18,
            'slug'      => 'l3-50ah',
            'cat_label' => '۵۰ آمپر',
            'desc'      => 'باتری سیلد کلسیمی سری L3 شرکت باتری نیرومند با ظرفیت ۵۰ آمپر ساعت، مناسب خودروهای شهری کم‌مصرف با استارت مطمئن.',
        ),
        array(
            'sku'       => 'NB-L3-55',
            'ah'        => 55,
            'name'      => 'باتری ۵۵ آمپر L3 شرکت باتری نیرومند',
            'price'     => 64900000,
            'sale'      => 61006000,
            'discount'  => 6,
            'stock'     => 16,
            'cca'       => 500,
            'warranty'  => 18,
            'slug'      => 'l3-55ah',
            'cat_label' => '۵۵ آمپر',
            'desc'      => 'باتری ۵۵ آمپر سری L3 شرکت باتری نیرومند با صفحات پرچگالی مقاوم در برابر گرمای تابستان و شارژپذیری سریع دینام.',
        ),
        array(
            'sku'       => 'NB-L3-60',
            'ah'        => 60,
            'name'      => 'باتری ۶۰ آمپر L3 شرکت باتری نیرومند',
            'price'     => 73200000,
            'sale'      => 67344000,
            'discount'  => 8,
            'stock'     => 20,
            'cca'       => 550,
            'warranty'  => 18,
            'slug'      => 'l3-60ah',
            'cat_label' => '۶۰ آمپر',
            'desc'      => 'پرفروش‌ترین باتری ۶۰ آمپر سری L3 شرکت باتری نیرومند، انتخاب ایده‌آل برای پژو ۴۰۵، پارس، سمند، تندر ۹۰ و خودروهای هم‌رده.',
        ),
        array(
            'sku'       => 'NB-L3-66',
            'ah'        => 66,
            'name'      => 'باتری ۶۶ آمپر L3 شرکت باتری نیرومند',
            'price'     => 84500000,
            'sale'      => 76050000,
            'discount'  => 10,
            'stock'     => 12,
            'cca'       => 620,
            'warranty'  => 24,
            'slug'      => 'l3-66ah',
            'cat_label' => '۶۶ آمپر',
            'desc'      => 'باتری ۶۶ آمپر پرقدرت سری L3 شرکت باتری نیرومند با ۲۴ ماه گارانتی، مناسب دنا پلاس، سورن توربو، شاهین و خودروهای مجهز به آپشن برقی.',
        ),
        array(
            'sku'       => 'NB-L3-70',
            'ah'        => 70,
            'name'      => 'باتری ۷۰ آمپر L3 شرکت باتری نیرومند',
            'price'     => 92000000,
            'sale'      => 84640000,
            'discount'  => 8,
            'stock'     => 5,
            'cca'       => 660,
            'warranty'  => 24,
            'slug'      => 'l3-70ah',
            'cat_label' => '۷۰ آمپر',
            'desc'      => 'باتری ۷۰ آمپر سری L3 شرکت باتری نیرومند با توان استارت سنگین و پایداری ولتاژ عالی برای کراس‌اوورها و خودروهای با سیستم صوتی تقویت‌شده.',
        ),
        array(
            'sku'       => 'NB-L3-74',
            'ah'        => 74,
            'name'      => 'باتری ۷۴ آمپر L3 شرکت باتری نیرومند',
            'price'     => 99500000,
            'sale'      => 87560000,
            'discount'  => 12,
            'stock'     => 9,
            'cca'       => 710,
            'warranty'  => 24,
            'slug'      => 'l3-74ah',
            'cat_label' => '۷۴ آمپر',
            'desc'      => 'قوی‌ترین مدل سری L3 شرکت باتری نیرومند با ظرفیت ۷۴ آمپر ساعت و قدرت استارت ۷۱۰ CCA برای خودروهای توربو، شاسی‌بلند و کاربری سنگین.',
        ),
    );
}

/**
 * Car profiles mapped to L3 capacities (shared with calculator.js).
 */
function niroumand_get_car_profiles() {
    return array(
        array('id' => 'pride', 'brand' => 'سایپا', 'model' => 'پراید ۱۱۱ / ۱۳۱ / ۱۳۲ / صبا', 'baseAh' => 50, 'polarity' => 'موافق (راست)', 'note' => 'قالب استاندارد، گزینه اقتصادی با استارت مطمئن'),
        array('id' => 'tiba', 'brand' => 'سایپا', 'model' => 'تیبا / تیبا ۲ / ساینا / کوییک', 'baseAh' => 50, 'polarity' => 'موافق (راست)', 'note' => 'برای استفاده شهری ۵۰ آمپر و با آپشن ۵۵ آمپر پیشنهاد می‌شود'),
        array('id' => 'peugeot_206', 'brand' => 'ایران‌خودرو', 'model' => 'پژو ۲۰۶ / ۲۰۷ / رانا', 'baseAh' => 55, 'polarity' => 'موافق (راست)', 'note' => 'برای مدل‌های فول‌آپشن یا سیستم صوتی، ۶۰ آمپر توصیه می‌شود'),
        array('id' => 'l90', 'brand' => 'رنو', 'model' => 'تندر ۹۰ / ساندرو / پارس تندر', 'baseAh' => 60, 'polarity' => 'مخالف (چپ)', 'note' => 'تناسب کامل با دینام و فضای جای باتری'),
        array('id' => 'peugeot_405', 'brand' => 'ایران‌خودرو', 'model' => 'پژو ۴۰۵ / پارس / سمند', 'baseAh' => 66, 'polarity' => 'موافق (راست)', 'note' => 'برای موتور XU7 و TU5 در شهرهای گرم یا سرد بسیار پایدار است'),
        array('id' => 'dena', 'brand' => 'ایران‌خودرو', 'model' => 'دنا / دنا پلاس / سورن توربو', 'baseAh' => 66, 'polarity' => 'موافق (راست)', 'note' => 'برای نسخه توربو و اتوماتیک، ۶۶ یا ۷۰ آمپر ایده‌آل است'),
        array('id' => 'shahin', 'brand' => 'سایپا', 'model' => 'شاهین G / اتوماتیک', 'baseAh' => 66, 'polarity' => 'موافق (راست)', 'note' => 'سازگار با مصرف برق تجهیزات الکترونیکی شاهین'),
        array('id' => 'tara', 'brand' => 'ایران‌خودرو', 'model' => 'تارا دستی / اتوماتیک', 'baseAh' => 66, 'polarity' => 'موافق (راست)', 'note' => 'ظرفیت مطمئن برای سیستم‌های کمکی و آپشن‌های کارخانه'),
        array('id' => 'jack_s5', 'brand' => 'کرمان موتور', 'model' => 'جک S5 / KMC T8 / هایما S7', 'baseAh' => 70, 'polarity' => 'موافق (راست)', 'note' => 'توان استارت بالا برای پیشرانه‌های توربوشارژ'),
        array('id' => 'tiggo', 'brand' => 'مدیران خودرو', 'model' => 'فونیکس تیگو ۷ / تیگو ۸ / آریزو ۶', 'baseAh' => 70, 'polarity' => 'موافق (راست)', 'note' => 'پشتیبانی مناسب از سنسورها و سیستم‌های الکترونیک'),
        array('id' => 'mazda3', 'brand' => 'بهمن موتور', 'model' => 'مزدا ۳ / بسترن B30 / فیدلیتی', 'baseAh' => 66, 'polarity' => 'مخالف (چپ)', 'note' => 'مناسب با جای باتری و آمپراژ استاندارد'),
        array('id' => 'nissan_pickup', 'brand' => 'زامیاد', 'model' => 'وانت نیسان / آریسان ۲', 'baseAh' => 74, 'polarity' => 'موافق (راست)', 'note' => 'حداکثر توان استارت ۷۱۰ CCA برای کاربری سنگین و باربری'),
    );
}

/**
 * Helper to fetch live WooCommerce URLs & product map keyed by Ah capacity.
 */
function niroumand_get_live_products_by_ah() {
    $map = array();
    if (!class_exists('WooCommerce')) {
        return $map;
    }
    foreach (niroumand_get_l3_catalog() as $item) {
        $pid = wc_get_product_id_by_sku($item['sku']);
        if ($pid) {
            $product = wc_get_product($pid);
            if ($product) {
                $map[$item['ah']] = array(
                    'id'         => $product->get_id(),
                    'name'       => $product->get_name(),
                    'price_html' => wp_strip_all_tags($product->get_price_html()),
                    'price_num'  => (float) $product->get_price(),
                    'url'        => get_permalink($product->get_id()),
                    'add_url'    => esc_url_raw($product->add_to_cart_url()),
                    'warranty'   => (int) get_post_meta($product->get_id(), '_nb_warranty_months', true) ?: $item['warranty'],
                    'cca'        => (int) get_post_meta($product->get_id(), '_nb_cca', true) ?: $item['cca'],
                    'stock'      => $product->is_in_stock() ? 'موجود' : 'ناموجود',
                );
            }
        }
    }
    return $map;
}

/**
 * Theme Setup
 */
function niroumand_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');

    register_nav_menus(array(
        'primary' => 'منوی اصلی سایت باتری نیرومند',
    ));
}
add_action('after_setup_theme', 'niroumand_theme_setup');

/**
 * Enqueue Styles & Scripts
 */
function niroumand_enqueue_assets() {
    wp_enqueue_style(
        'niroumand-style',
        get_stylesheet_uri(),
        array(),
        NIROUMAND_THEME_VERSION
    );

    wp_enqueue_script(
        'niroumand-theme',
        get_template_directory_uri() . '/assets/js/theme.js',
        array(),
        NIROUMAND_THEME_VERSION,
        true
    );

    wp_enqueue_script(
        'niroumand-calculator',
        get_template_directory_uri() . '/assets/js/calculator.js',
        array(),
        NIROUMAND_THEME_VERSION,
        true
    );

    $shop_url    = class_exists('WooCommerce') ? wc_get_page_permalink('shop') : home_url('/');
    $cart_url    = class_exists('WooCommerce') ? wc_get_cart_url() : home_url('/');
    $advisor_pg  = get_page_by_path('quick-advisor');
    $advisor_url = $advisor_pg ? get_permalink($advisor_pg) : home_url('/quick-advisor/');

    wp_localize_script('niroumand-calculator', 'niroumandData', array(
        'cars'        => niroumand_get_car_profiles(),
        'catalog'     => niroumand_get_l3_catalog(),
        'liveByAh'    => niroumand_get_live_products_by_ah(),
        'shopUrl'     => esc_url_raw($shop_url),
        'cartUrl'     => esc_url_raw($cart_url),
        'advisorUrl'  => esc_url_raw($advisor_url),
        'wooActive'   => class_exists('WooCommerce'),
        'branches'    => niroumand_get_branches(),
    ));
}
add_action('wp_enqueue_scripts', 'niroumand_enqueue_assets');

/**
 * Live WooCommerce Cart Count Fragment
 */
function niroumand_cart_count_fragment($fragments) {
    $count = (class_exists('WooCommerce') && WC()->cart) ? WC()->cart->get_cart_contents_count() : 0;
    ob_start();
    ?>
    <span class="pb-cart-badge" id="pb-cart-count"><?php echo esc_html(niroumand_fa_digits($count)); ?></span>
    <?php
    $fragments['#pb-cart-count'] = ob_get_clean();
    return $fragments;
}
add_filter('woocommerce_add_to_cart_fragments', 'niroumand_cart_count_fragment');

/**
 * Shortcodes: [niroumand_calculator], [niroumand_advisor], [niroumand_dashboard]
 */
add_shortcode('niroumand_calculator', function () {
    ob_start();
    get_template_part('template-parts/calculator');
    return ob_get_clean();
});

add_shortcode('niroumand_advisor', function () {
    ob_start();
    get_template_part('template-parts/advisor-panel');
    return ob_get_clean();
});

add_shortcode('niroumand_dashboard', function () {
    ob_start();
    get_template_part('template-parts/dashboard-panel');
    return ob_get_clean();
});

/**
 * WordPress Admin Page: One-Click Seeder for WooCommerce Products, Pages & Menus
 */
function niroumand_register_admin_menu() {
    add_menu_page(
        'مدیریت باتری نیرومند',
        'باتری نیرومند',
        'manage_options',
        'niroumand-setup',
        'niroumand_render_admin_page',
        'dashicons-superhero-alt',
        56
    );
}
add_action('admin_menu', 'niroumand_register_admin_menu');

function niroumand_render_admin_page() {
    if (!current_user_can('manage_options')) {
        wp_die(esc_html__('دسترسی غیرمجاز.', 'niroumand-battery'));
    }

    $notice = '';
    if (isset($_POST['niroumand_seed_action']) && check_admin_referer('niroumand_seed_nonce_action', 'niroumand_seed_nonce')) {
        $notice = niroumand_run_one_click_seed();
    }
    ?>
    <div class="wrap" dir="rtl" style="font-family: Tahoma, sans-serif; max-width: 860px;">
        <h1>مدیریت و راه‌اندازی سریع سایت شرکت باتری نیرومند</h1>
        <p>این بخش برای بارگذاری خودکار محصولات سری L3 (۵۰، ۵۵، ۶۰، ۶۶، ۷۰ و ۷۴ آمپر)، دسته‌بندی‌ها، صفحات «مشاوره سریع» و «داشبورد» و منوی اصلی سایت طراحی شده است.</p>

        <?php if (!empty($notice)) : ?>
            <div class="notice notice-success is-dismissible"><p><?php echo esc_html($notice); ?></p></div>
        <?php endif; ?>

        <?php if (!class_exists('WooCommerce')) : ?>
            <div class="notice notice-warning"><p><strong>توجه:</strong> افزونه <strong>WooCommerce</strong> هنوز فعال نیست. لطفاً ابتدا از بخش افزونه‌ها، ووکامرس را نصب و فعال کنید تا محصولات و سبد خرید ساخته شوند.</p></div>
        <?php endif; ?>

        <div class="card" style="max-width: 100%; padding: 20px; margin-top: 16px;">
            <h2>راه‌اندازی یک‌کلیکه (ووکامرس + صفحات + منو)</h2>
            <p>با زدن دکمه زیر، ۶ محصول اصلی شرکت باتری نیرومند (L3: 50, 55, 60, 66, 70, 74 Ah)، دسته‌بندی‌های سریع، برگه‌های اختصاصی و منوی اصلی ساخته یا به‌روزرسانی می‌شوند.</p>
            <form method="post">
                <?php wp_nonce_field('niroumand_seed_nonce_action', 'niroumand_seed_nonce'); ?>
                <button type="submit" name="niroumand_seed_action" value="1" class="button button-primary button-hero">
                    ساخت و همگام‌سازی محصولات، صفحات و منو
                </button>
            </form>
        </div>

        <div class="card" style="max-width: 100%; padding: 20px; margin-top: 16px;">
            <h2>نشانی شعب ثبت‌شده</h2>
            <ul>
                <?php foreach (niroumand_get_branches() as $b) : ?>
                    <li><strong><?php echo esc_html($b['title']); ?>:</strong> <?php echo esc_html($b['address']); ?></li>
                <?php endforeach; ?>
            </ul>
            <p style="margin-top: 12px;">
                <a class="button" href="<?php echo esc_url(admin_url('edit.php?post_type=product')); ?>">مدیریت محصولات ووکامرس</a>
                <a class="button" href="<?php echo esc_url(admin_url('edit.php?post_type=shop_order')); ?>">مدیریت سفارش‌ها</a>
                <a class="button" href="<?php echo esc_url(home_url('/')); ?>" target="_blank" rel="noopener">مشاهده سایت</a>
            </p>
        </div>
    </div>
    <?php
}

function niroumand_run_one_click_seed() {
    $pages_created = 0;

    // 1. Ensure Quick Advisor page
    $advisor = get_page_by_path('quick-advisor');
    if (!$advisor) {
        $advisor_id = wp_insert_post(array(
            'post_title'   => 'مشاوره سریع',
            'post_name'    => 'quick-advisor',
            'post_status'  => 'publish',
            'post_type'    => 'page',
            'post_content' => '[niroumand_advisor]',
            'page_template'=> 'page-quick-advisor.php',
        ));
        if (!is_wp_error($advisor_id)) {
            $pages_created++;
        }
    } else {
        $advisor_id = $advisor->ID;
    }

    // 2. Ensure Dashboard page
    $dashboard = get_page_by_path('dashboard');
    if (!$dashboard) {
        $dashboard_id = wp_insert_post(array(
            'post_title'   => 'داشبورد',
            'post_name'    => 'dashboard',
            'post_status'  => 'publish',
            'post_type'    => 'page',
            'post_content' => '[niroumand_dashboard]',
            'page_template'=> 'page-dashboard.php',
        ));
        if (!is_wp_error($dashboard_id)) {
            $pages_created++;
        }
    } else {
        $dashboard_id = $dashboard->ID;
    }

    // 3. Seed WooCommerce Categories & L3 Products
    $products_created = 0;
    if (class_exists('WooCommerce')) {
        $parent_term = term_exists('l3-series', 'product_cat');
        if (!$parent_term) {
            $parent_term = wp_insert_term('سری L3', 'product_cat', array('slug' => 'l3-series'));
        }
        $parent_id = is_array($parent_term) ? (int) $parent_term['term_id'] : 0;

        foreach (niroumand_get_l3_catalog() as $item) {
            $cat = term_exists($item['slug'], 'product_cat');
            if (!$cat) {
                $cat = wp_insert_term($item['cat_label'], 'product_cat', array(
                    'slug'   => $item['slug'],
                    'parent' => $parent_id,
                ));
            }
            $cat_id = is_array($cat) ? (int) $cat['term_id'] : 0;

            $existing_id = wc_get_product_id_by_sku($item['sku']);
            if (!$existing_id) {
                $product = new WC_Product_Simple();
                $product->set_name($item['name']);
                $product->set_sku($item['sku']);
                $product->set_regular_price((string) $item['price']);
                $product->set_sale_price((string) $item['sale']);
                $product->set_description($item['desc']);
                $product->set_short_description('قالب L3 شرکت باتری نیرومند • ' . niroumand_fa_digits($item['ah']) . ' آمپر • گارانتی ' . niroumand_fa_digits($item['warranty']) . ' ماه');
                $product->set_manage_stock(true);
                $product->set_stock_quantity($item['stock']);
                $product->set_stock_status($item['stock'] > 0 ? 'instock' : 'outofstock');
                $product->set_status('publish');
                $cat_ids = array_filter(array($parent_id, $cat_id));
                if (!empty($cat_ids)) {
                    $product->set_category_ids($cat_ids);
                }
                $pid = $product->save();
                if ($pid) {
                    update_post_meta($pid, '_nb_capacity_ah', $item['ah']);
                    update_post_meta($pid, '_nb_cca', $item['cca']);
                    update_post_meta($pid, '_nb_warranty_months', $item['warranty']);
                    update_post_meta($pid, '_nb_discount_percent', $item['discount']);
                    $products_created++;
                }
            }
        }
    }

    // 4. Create Primary Menu if missing
    $menu_name = 'منوی اصلی باتری نیرومند';
    $menu_obj  = wp_get_nav_menu_object($menu_name);
    if (!$menu_obj) {
        $menu_id = wp_create_nav_menu($menu_name);
        if (!is_wp_error($menu_id)) {
            $shop_url = class_exists('WooCommerce') ? wc_get_page_permalink('shop') : home_url('/shop/');
            wp_update_nav_menu_item($menu_id, 0, array('menu-item-title' => 'خانه', 'menu-item-url' => home_url('/'), 'menu-item-status' => 'publish'));
            wp_update_nav_menu_item($menu_id, 0, array('menu-item-title' => 'فروشگاه', 'menu-item-url' => $shop_url, 'menu-item-status' => 'publish'));
            if (!empty($advisor_id) && !is_wp_error($advisor_id)) {
                wp_update_nav_menu_item($menu_id, 0, array('menu-item-title' => 'مشاوره سریع', 'menu-item-object-id' => $advisor_id, 'menu-item-object' => 'page', 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish'));
            }
            if (!empty($dashboard_id) && !is_wp_error($dashboard_id)) {
                wp_update_nav_menu_item($menu_id, 0, array('menu-item-title' => 'داشبورد', 'menu-item-object-id' => $dashboard_id, 'menu-item-object' => 'page', 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish'));
            }
            $locations = get_theme_mod('nav_menu_locations');
            if (!is_array($locations)) {
                $locations = array();
            }
            $locations['primary'] = $menu_id;
            set_theme_mod('nav_menu_locations', $locations);
        }
    }

    return sprintf(
        'راه‌اندازی انجام شد: %s برگه و %s محصول جدید سری L3 شرکت باتری نیرومند ایجاد و منوی اصلی متصل شد.',
        niroumand_fa_digits($pages_created),
        niroumand_fa_digits($products_created)
    );
}
