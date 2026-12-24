<?php
/**
 * Niroumand Battery WordPress & WooCommerce Theme Functions
 *
 * @package niroumand-battery
 */

if (!defined('ABSPATH')) {
    exit;
}

define('NIROUMAND_THEME_VERSION', '2.9.0');

/**
 * Convert Latin digits to Persian digits.
 */
function niroumand_fa_digits($str) {
    $en = array('0', '1', '2', '3', '4', '5', '6', '7', '8', '9');
    $fa = array('۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹');
    return str_replace($en, $fa, (string) $str);
}

/**
 * Convert Persian/Arabic-Indic digits to Latin digits (for matching/search).
 */
function niroumand_en_digits($str) {
    $fa = array('۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹', '٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩');
    $en = array('0', '1', '2', '3', '4', '5', '6', '7', '8', '9', '0', '1', '2', '3', '4', '5', '6', '7', '8', '9');
    return str_replace($fa, $en, (string) $str);
}

/**
 * Format a Rial amount as clean Persian text with thousand separators.
 */
function niroumand_price_text($amount) {
    return niroumand_fa_digits(number_format((float) $amount)) . ' ریال';
}

/**
 * Build clean price HTML (no screen-reader duplicate text).
 */
function niroumand_format_price_html($regular_price, $sale_price = 0) {
    $regular = (float) $regular_price;
    $sale    = (float) $sale_price;
    if ($regular <= 0 && $sale <= 0) {
        return '<span class="pb-price-current">قیمت نامشخص</span>';
    }
    if ($sale > 0 && $sale < $regular) {
        return '<del>' . esc_html(niroumand_price_text($regular)) . '</del>'
            . '<span class="pb-price-current">' . esc_html(niroumand_price_text($sale)) . '</span>';
    }
    return '<span class="pb-price-current">' . esc_html(niroumand_price_text($regular > 0 ? $regular : $sale)) . '</span>';
}

/**
 * Clean price HTML for any WooCommerce product instance.
 */
function niroumand_get_product_price_html($product) {
    if (!$product || !is_object($product)) {
        return '';
    }
    if (method_exists($product, 'is_type') && ($product->is_type('variable') || $product->is_type('grouped'))) {
        $min = (float) $product->get_variation_price('min', true);
        $max = (float) $product->get_variation_price('max', true);
        if ($min > 0 && $max > $min) {
            return '<span class="pb-price-current">' . esc_html(niroumand_price_text($min) . ' تا ' . niroumand_price_text($max)) . '</span>';
        }
        if ($min > 0) {
            return niroumand_format_price_html($min, 0);
        }
        $current = (float) $product->get_price();
        return $current > 0 ? niroumand_format_price_html($current, 0) : '<span class="pb-price-current">قیمت نامشخص</span>';
    }
    $regular = (float) $product->get_regular_price();
    $sale    = (float) $product->get_sale_price();
    $current = (float) $product->get_price();
    if ($sale > 0 && $sale < $regular) {
        return niroumand_format_price_html($regular, $sale);
    }
    if ($current > 0) {
        return niroumand_format_price_html($current, 0);
    }
    if ($regular > 0) {
        return niroumand_format_price_html($regular, 0);
    }
    return '<span class="pb-price-current">قیمت نامشخص</span>';
}

/**
 * Convert a Gregorian date to Jalali (Shamsi): [year, month, day].
 */
function niroumand_gregorian_to_jalali($gy, $gm, $gd) {
    $gy   = (int) $gy;
    $gm   = (int) $gm;
    $gd   = (int) $gd;
    $g_d_m = array(0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334);
    $gy2  = ($gm > 2) ? ($gy + 1) : $gy;
    $days = 355666 + (365 * $gy) + intdiv($gy2 + 3, 4) - intdiv($gy2 + 99, 100) + intdiv($gy2 + 399, 400) + $gd + $g_d_m[$gm - 1];
    $jy   = -1595 + (33 * intdiv($days, 12053));
    $days %= 12053;
    $jy  += 4 * intdiv($days, 1461);
    $days %= 1461;
    if ($days > 365) {
        $jy  += intdiv($days - 1, 365);
        $days = ($days - 1) % 365;
    }
    if ($days < 186) {
        $jm = 1 + intdiv($days, 31);
        $jd = 1 + ($days % 31);
    } else {
        $jm = 7 + intdiv($days - 186, 30);
        $jd = 1 + (($days - 186) % 30);
    }
    return array($jy, $jm, $jd);
}

/**
 * Current Jalali (Shamsi) year for footer copyright.
 */
function niroumand_jalali_year($time = null) {
    $time = $time ? (int) $time : time();
    list($jy) = niroumand_gregorian_to_jalali((int) date('Y', $time), (int) date('n', $time), (int) date('j', $time));
    return $jy;
}

/**
 * Format a date/time as a Persian Jalali date (e.g. ۲۹ آذر ۱۴۰۵).
 */
function niroumand_jalali_date($datetime = null) {
    if (is_object($datetime) && method_exists($datetime, 'getTimestamp')) {
        $ts = (int) $datetime->getTimestamp();
    } elseif (is_numeric($datetime)) {
        $ts = (int) $datetime;
    } else {
        $ts = $datetime ? strtotime((string) $datetime) : time();
    }
    if (!$ts) {
        $ts = time();
    }
    $gy = (int) wp_date('Y', $ts);
    $gm = (int) wp_date('n', $ts);
    $gd = (int) wp_date('j', $ts);
    list($jy, $jm, $jd) = niroumand_gregorian_to_jalali($gy, $gm, $gd);
    $months = array('فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد', 'شهریور', 'مهر', 'آبان', 'آذر', 'دی', 'بهمن', 'اسفند');
    $month  = isset($months[$jm - 1]) ? $months[$jm - 1] : '';
    return niroumand_fa_digits($jd) . ' ' . $month . ' ' . niroumand_fa_digits($jy);
}

/**
 * Homepage content data, product image resolver, Customizer settings and PWA endpoints.
 */
require_once get_template_directory() . '/inc/contact-config.php';
require_once get_template_directory() . '/inc/splash.php';
require_once get_template_directory() . '/inc/home-data.php';
require_once get_template_directory() . '/inc/pwa.php';
require_once get_template_directory() . '/inc/account.php';
require_once get_template_directory() . '/inc/checkout.php';
require_once get_template_directory() . '/inc/sms.php';
require_once get_template_directory() . '/inc/catalog.php';
require_once get_template_directory() . '/inc/seo.php';
require_once get_template_directory() . '/inc/blog-seed.php';

/**
 * HPOS-aware WooCommerce orders admin URL.
 */
function niroumand_get_orders_admin_url() {
    if (class_exists('\Automattic\WooCommerce\Utilities\OrderUtil')
        && \Automattic\WooCommerce\Utilities\OrderUtil::custom_orders_table_usage_is_enabled()) {
        return admin_url('admin.php?page=wc-orders');
    }
    if (function_exists('wc_get_page_id') && get_option('woocommerce_custom_orders_table_enabled') === 'yes') {
        return admin_url('admin.php?page=wc-orders');
    }
    return admin_url('edit.php?post_type=shop_order');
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
            'warranty'  => 12,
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
            'warranty'  => 12,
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
            'warranty'  => 12,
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
            'warranty'  => 12,
            'slug'      => 'l3-66ah',
            'cat_label' => '۶۶ آمپر',
            'desc'      => 'باتری ۶۶ آمپر پرقدرت سری L3 شرکت باتری نیرومند با ۱۲ ماه گارانتی، مناسب دنا پلاس، سورن توربو، شاهین و خودروهای مجهز به آپشن برقی.',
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
            'warranty'  => 12,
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
            'warranty'  => 12,
            'slug'      => 'l3-74ah',
            'cat_label' => '۷۴ آمپر',
            'desc'      => 'قوی‌ترین مدل سری L3 شرکت باتری نیرومند با ظرفیت ۷۴ آمپر ساعت و قدرت استارت ۷۱۰ CCA برای خودروهای توربو، شاسی‌بلند و کاربری سنگین.',
        ),
    );
}

/**
 * Sync warranty months and related copy for previously seeded L3 products.
 * v2.9.0 — all L3 products now carry a unified 12-month official warranty.
 */
function niroumand_sync_catalog_warranty() {
    if (!function_exists('wc_get_product_id_by_sku')) {
        return;
    }
    $warranty_replacements = array(
        '۱۸ تا ۲۴ ماه' => '۱۲ ماه',
        '18 تا 24 ماه' => '12 ماه',
        '۱۲ تا ۱۸ ماه' => '۱۲ ماه',
        '12 تا 18 ماه' => '12 ماه',
        'تا ۱۸ ماه'    => '۱۲ ماه',
        'تا 18 ماه'    => '12 ماه',
        '۲۴ ماه'       => '۱۲ ماه',
        '24 ماه'       => '12 ماه',
        '۱۸ ماه'       => '۱۲ ماه',
        '18 ماه'       => '12 ماه',
    );
    foreach (niroumand_get_l3_catalog() as $item) {
        $pid = wc_get_product_id_by_sku($item['sku']);
        if (!$pid) {
            continue;
        }
        update_post_meta($pid, '_nb_warranty_months', (int) $item['warranty']);

        $post = get_post($pid);
        if (!$post) {
            continue;
        }

        $update = array();

        $short = (string) $post->post_excerpt;
        if ('' === $short || false !== strpos($short, 'قالب L3 شرکت باتری نیرومند')) {
            $new_short = 'قالب L3 شرکت باتری نیرومند • ' . niroumand_fa_digits($item['ah']) . ' آمپر • گارانتی ' . niroumand_fa_digits($item['warranty']) . ' ماه';
            if ($new_short !== $short) {
                $update['post_excerpt'] = $new_short;
            }
        } else {
            $new_short = strtr($short, $warranty_replacements);
            if ($new_short !== $short) {
                $update['post_excerpt'] = $new_short;
            }
        }

        $content = (string) $post->post_content;
        if ('' !== $content) {
            $new_content = strtr($content, $warranty_replacements);
            if ($new_content !== $content) {
                $update['post_content'] = $new_content;
            }
        }

        if (!empty($update)) {
            $update['ID'] = $pid;
            wp_update_post($update);
        }
    }
}

/**
 * Default car profiles mapped to L3 capacities (shared with calculator.js).
 * Editable from wp-admin > باتری نیرومند > بانک خودروها (option override).
 */
function niroumand_get_default_car_profiles() {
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
 * Active car profiles: admin-edited option wins over the coded defaults.
 */
function niroumand_get_car_profiles() {
    $saved = get_option('niroumand_car_profiles', null);
    if (is_array($saved) && !empty($saved)) {
        $clean = niroumand_sanitize_car_profiles($saved);
        if (!empty($clean)) {
            return $clean;
        }
    }
    return niroumand_get_default_car_profiles();
}

/**
 * Validate/normalize a car-profile list coming from the admin editor.
 */
function niroumand_sanitize_car_profiles($list) {
    $out = array();
    if (!is_array($list)) {
        return $out;
    }
    foreach ($list as $row) {
        if (!is_array($row)) {
            continue;
        }
        $id = isset($row['id']) ? sanitize_title($row['id']) : '';
        $brand = isset($row['brand']) ? sanitize_text_field($row['brand']) : '';
        $model = isset($row['model']) ? sanitize_text_field($row['model']) : '';
        $ah = isset($row['baseAh']) ? absint($row['baseAh']) : 0;
        if ($id === '' || $brand === '' || $model === '' || $ah < 20 || $ah > 200) {
            continue;
        }
        $out[] = array(
            'id' => $id,
            'brand' => $brand,
            'model' => $model,
            'baseAh' => $ah,
            'polarity' => isset($row['polarity']) ? sanitize_text_field($row['polarity']) : '',
            'note' => isset($row['note']) ? sanitize_text_field($row['note']) : '',
        );
    }
    return $out;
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
                $regular = (float) $product->get_regular_price();
                $sale    = (float) $product->get_sale_price();
                $current = (float) $product->get_price();
                $on_sale = ($sale > 0 && $sale < $regular);
                $in_stock = $product->is_in_stock();
                $purchasable = $in_stock && $product->is_purchasable();
                $map[$item['ah']] = array(
                    'id'                 => $product->get_id(),
                    'name'               => $product->get_name(),
                    'price_text'         => $on_sale ? niroumand_price_text($sale) : niroumand_price_text($current > 0 ? $current : $regular),
                    'regular_price_text' => ($on_sale && $regular > 0) ? niroumand_price_text($regular) : '',
                    'price_html'         => $on_sale ? niroumand_price_text($sale) : niroumand_price_text($current > 0 ? $current : $regular),
                    'price_num'          => $on_sale ? $sale : $current,
                    'on_sale'            => $on_sale,
                    'url'                => get_permalink($product->get_id()),
                    'add_url'            => $purchasable ? esc_url_raw($product->add_to_cart_url()) : '',
                    'purchasable'        => $purchasable,
                    'in_stock'           => $in_stock,
                    'warranty'           => (int) get_post_meta($product->get_id(), '_nb_warranty_months', true) ?: $item['warranty'],
                    'cca'                => (int) get_post_meta($product->get_id(), '_nb_cca', true) ?: $item['cca'],
                    'stock'              => $in_stock ? 'موجود' : 'ناموجود',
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
 * Declare WooCommerce HPOS (Custom Order Tables) compatibility.
 */
add_action('before_woocommerce_init', function () {
    if (class_exists('\Automattic\WooCommerce\Utilities\FeaturesUtil')) {
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility('custom_order_tables', __FILE__, true);
    }
});

/**
 * Consistent Persian Rial prices across WooCommerce (cart, checkout, orders, etc.).
 */
add_filter('woocommerce_currency_symbol', function ($symbol, $currency) {
    if ($currency === 'IRR') {
        return 'ریال';
    }
    return $symbol;
}, 10, 2);

add_filter('woocommerce_price_format', function ($format, $currency_pos) {
    if (function_exists('get_woocommerce_currency') && get_woocommerce_currency() === 'IRR') {
        if ($currency_pos === 'left') {
            return '%1$s %2$s';
        }
        if ($currency_pos === 'right') {
            return '%2$s %1$s';
        }
    }
    return $format;
}, 10, 2);

add_filter('wc_price', function ($formatted_price) {
    return niroumand_fa_digits($formatted_price);
}, 10, 1);

/**
 * Persian digits for stock quantities and product tab counts (e.g. "۱۴ عدد در انبار").
 */
add_filter('woocommerce_format_stock_quantity', function ($quantity) {
    return niroumand_fa_digits($quantity);
}, 10, 1);

add_filter('woocommerce_product_tabs', function ($tabs) {
    if (is_array($tabs)) {
        foreach ($tabs as $key => $tab) {
            if (isset($tab['title'])) {
                $tabs[$key]['title'] = niroumand_fa_digits($tab['title']);
            }
        }
    }
    return $tabs;
}, 20);

/**
 * Clean Persian province names for Iran in checkout / address forms.
 */
add_filter('woocommerce_states', function ($states) {
    if (isset($states['IR']) && is_array($states['IR'])) {
        $ir = array(
            'KHZ' => 'خوزستان', 'THR' => 'تهران', 'ILM' => 'ایلام', 'BHR' => 'بوشهر', 'ADL' => 'اردبیل',
            'ESF' => 'اصفهان', 'YZD' => 'یزد', 'KRH' => 'کرمانشاه', 'KRN' => 'کرمان', 'HDN' => 'همدان',
            'GZN' => 'قزوین', 'ZJN' => 'زنجان', 'LRS' => 'لرستان', 'ABZ' => 'البرز', 'EAZ' => 'آذربایجان شرقی',
            'WAZ' => 'آذربایجان غربی', 'CHB' => 'چهارمحال و بختیاری', 'SKH' => 'خراسان جنوبی', 'RKH' => 'خراسان رضوی',
            'NKH' => 'خراسان شمالی', 'SMN' => 'سمنان', 'FRS' => 'فارس', 'QHM' => 'قم', 'KRD' => 'کردستان',
            'KBD' => 'کهگیلویه و بویراحمد', 'GLS' => 'گلستان', 'GIL' => 'گیلان', 'MZN' => 'مازندران', 'MKZ' => 'مرکزی',
            'HRZ' => 'هرمزگان', 'SBN' => 'سیستان و بلوچستان',
        );
        foreach ($ir as $code => $label) {
            if (isset($states['IR'][$code])) {
                $states['IR'][$code] = $label;
            }
        }
    }
    return $states;
}, 20);

/**
 * Replace WooCommerce default white placeholder with a theme-styled SVG placeholder.
 */
add_filter('woocommerce_placeholder_img_src', function () {
    return get_template_directory_uri() . '/assets/images/product-placeholder.svg';
});

/**
 * Use the theme product grid wrapper for all WooCommerce product loops (related products, shortcodes, etc.).
 * The theme's content-product.php outputs <article class="pb-product-card"> directly.
 */
add_filter('woocommerce_product_loop_start', function () {
    return '<div class="pb-woo-grid">';
}, 20);

add_filter('woocommerce_product_loop_end', function () {
    return '</div>';
}, 20);

/**
 * Enqueue Styles & Scripts
 */
function niroumand_enqueue_assets() {
    /* Splash screen at `/` (v2.8.0): standalone stylesheet + behaviour only. */
    if (is_front_page()) {
        wp_enqueue_style(
            'niroumand-splash',
            get_template_directory_uri() . '/assets/css/splash.css',
            array(),
            NIROUMAND_THEME_VERSION
        );
        wp_enqueue_script(
            'niroumand-splash',
            get_template_directory_uri() . '/assets/js/splash.js',
            array(),
            NIROUMAND_THEME_VERSION,
            true
        );
        return;
    }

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

    if (is_page_template('page-consult.php')) {
        wp_enqueue_script(
            'niroumand-consult',
            get_template_directory_uri() . '/assets/js/consult.js',
            array(),
            NIROUMAND_THEME_VERSION,
            true
        );
    }

    if (class_exists('WooCommerce') && is_page_template('page-battery-finder.php')) {
        wp_enqueue_script(
            'niroumand-finder',
            get_template_directory_uri() . '/assets/js/finder.js',
            array(),
            NIROUMAND_THEME_VERSION,
            true
        );
        wp_localize_script('niroumand-finder', 'niroumandFinder', array(
            'cars'     => niroumand_get_car_profiles(),
            'liveByAh' => niroumand_get_live_products_by_ah(),
            'shopUrl'  => esc_url_raw(wc_get_page_permalink('shop')),
        ));
    }

    if (class_exists('WooCommerce')) {
        wp_enqueue_script('wc-add-to-cart');
        wp_enqueue_script('wc-cart-fragments');
    }

    $is_order_received = function_exists('is_wc_endpoint_url') && is_wc_endpoint_url('order-received');
    $theme_cart_count  = (class_exists('WooCommerce') && WC()->cart) ? WC()->cart->get_cart_contents_count() : 0;

    wp_localize_script('niroumand-theme', 'niroumandTheme', array(
        'homeUrl'          => esc_url_raw(home_url('/')),
        'shopUrl'          => class_exists('WooCommerce') ? esc_url_raw(wc_get_page_permalink('shop')) : esc_url_raw(home_url('/')),
        'cartUrl'          => class_exists('WooCommerce') ? esc_url_raw(wc_get_cart_url()) : esc_url_raw(home_url('/')),
        'dashboardUrl'     => esc_url_raw(niroumand_dashboard_url()),
        'ajaxUrl'          => esc_url_raw(admin_url('admin-ajax.php')),
        'otpNonce'         => wp_create_nonce('niroumand_otp'),
        'isFront'          => niroumand_is_homepage(),
        'isOrderReceived'  => $is_order_received,
        'isLoggedIn'       => is_user_logged_in(),
        'dashCount'        => niroumand_get_dashboard_order_count(),
        'cartCount'        => $theme_cart_count,
        'themeVer'         => NIROUMAND_THEME_VERSION,
    ));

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
 * Keep the splash screen (`/`) lightweight: drop WooCommerce storefront CSS
 * that is not used by the standalone splash markup.
 */
function niroumand_dequeue_splash_assets() {
    if (!is_front_page()) {
        return;
    }
    $handles = array(
        'woocommerce-general', 'woocommerce-general-rtl',
        'woocommerce-layout', 'woocommerce-layout-rtl',
        'woocommerce-smallscreen', 'woocommerce-smallscreen-rtl',
        'wc-blocks-style', 'wc-blocks-style-rtl',
    );
    foreach ($handles as $handle) {
        wp_dequeue_style($handle);
    }
}
add_action('wp_enqueue_scripts', 'niroumand_dequeue_splash_assets', 100);

/**
 * Live WooCommerce Cart Count Fragment
 */
function niroumand_cart_count_fragment($fragments) {
    $count = (class_exists('WooCommerce') && WC()->cart) ? WC()->cart->get_cart_contents_count() : 0;
    ob_start();
    ?>
    <span class="pb-cart-badge" id="pb-cart-count"><?php echo esc_html(niroumand_fa_digits($count)); ?></span>
    <?php
    $fragments['#pb-cart-count']   = ob_get_clean();
    $fragments['.pb-dash-badge']   = niroumand_get_dash_badge_html();
    return $fragments;
}
add_filter('woocommerce_add_to_cart_fragments', 'niroumand_cart_count_fragment');

/**
 * Dashboard page ID helper + primary-nav dashboard item filters (badge & mobile order).
 */
function niroumand_dashboard_page_id() {
    static $id = null;
    if (null === $id) {
        $page = get_page_by_path('dashboard');
        $id   = $page ? (int) $page->ID : 0;
    }
    return $id;
}

function niroumand_is_dashboard_menu_item($item) {
    if (!is_object($item)) {
        return false;
    }
    $dash_id = niroumand_dashboard_page_id();
    if ($dash_id && isset($item->object, $item->object_id) && 'page' === $item->object && (int) $item->object_id === $dash_id) {
        return true;
    }
    if (!empty($item->url) && untrailingslashit($item->url) === untrailingslashit(niroumand_dashboard_url())) {
        return true;
    }
    return false;
}

add_filter('nav_menu_css_class', function ($classes, $item, $args, $depth) {
    if (isset($args->theme_location) && 'primary' === $args->theme_location && niroumand_is_dashboard_menu_item($item)) {
        $classes[] = 'nb-dash-item';
    }
    return $classes;
}, 10, 4);

add_filter('nav_menu_link_attributes', function ($atts, $item, $args, $depth) {
    if (isset($args->theme_location) && 'primary' === $args->theme_location && niroumand_is_dashboard_menu_item($item)) {
        $atts['class'] = trim((isset($atts['class']) ? $atts['class'] : '') . ' nb-dash-link');
    }
    return $atts;
}, 10, 4);

add_filter('nav_menu_item_title', function ($title, $item, $args, $depth) {
    if (isset($args->theme_location) && 'primary' === $args->theme_location && niroumand_is_dashboard_menu_item($item)) {
        return $title . niroumand_get_dash_badge_html('pb-dash-badge--nav');
    }
    return $title;
}, 10, 4);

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
                <a class="button" href="<?php echo esc_url(niroumand_get_orders_admin_url()); ?>">مدیریت سفارش‌ها</a>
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
        ));
        if (!is_wp_error($advisor_id)) {
            $pages_created++;
        }
    } else {
        $advisor_id = $advisor->ID;
    }
    if (!empty($advisor_id) && !is_wp_error($advisor_id)) {
        update_post_meta($advisor_id, '_wp_page_template', 'page-quick-advisor.php');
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
        ));
        if (!is_wp_error($dashboard_id)) {
            $pages_created++;
        }
    } else {
        $dashboard_id = $dashboard->ID;
    }
    if (!empty($dashboard_id) && !is_wp_error($dashboard_id)) {
        update_post_meta($dashboard_id, '_wp_page_template', 'page-dashboard.php');
    }

    // 3. Seed WooCommerce settings, Categories & L3 Products
    $products_created = 0;
    if (class_exists('WooCommerce')) {
        // Store currency & disable "Coming Soon" mode so the shop is publicly visible.
        update_option('woocommerce_coming_soon', 'no');
        update_option('woocommerce_store_pages_only', 'no');
        update_option('woocommerce_currency', 'IRR');
        update_option('woocommerce_price_num_decimals', '0');
        update_option('woocommerce_currency_pos', 'right');
        update_option('woocommerce_price_thousand_sep', ',');
        update_option('woocommerce_price_decimal_sep', '.');
        update_option('woocommerce_default_country', 'IR');
        // Iranian store: only allow billing/shipping to Iran so checkout country/state lists stay clean and localized.
        update_option('woocommerce_allowed_countries', 'specific');
        update_option('woocommerce_specific_allowed_countries', array('IR'));

        // Checkout preferences (v2.1.0): classic checkout, optional email handled in inc/checkout.php, phone required,
        // no WooCommerce account / WP login links for customers, working Iran shipping method.
        niroumand_convert_checkout_to_classic();
        update_option('woocommerce_enable_checkout_login_reminder', 'no');
        update_option('woocommerce_enable_signup_and_login_from_checkout', 'no');
        update_option('woocommerce_enable_myaccount_registration', 'no');
        update_option('woocommerce_enable_guest_checkout', 'yes');
        update_option('woocommerce_checkout_phone_field', 'required');
        niroumand_ensure_iran_shipping_zone();

        // Localize default English WooCommerce page titles if they were created before the fa_IR language pack.
        $wc_pages = array(
            'shop'      => array('Shop', 'فروشگاه'),
            'cart'      => array('Cart', 'سبد خرید'),
            'checkout'  => array('Checkout', 'تسویه‌حساب'),
            'myaccount' => array('My account', 'حساب کاربری من'),
        );
        foreach ($wc_pages as $page_key => $titles) {
            $page_id = wc_get_page_id($page_key);
            if ($page_id > 0) {
                $page_post = get_post($page_id);
                if ($page_post && strtolower(trim($page_post->post_title)) === strtolower($titles[0])) {
                    wp_update_post(array(
                        'ID'         => $page_id,
                        'post_title' => $titles[1],
                    ));
                }
            }
        }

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
                $product->set_menu_order((int) $item['ah']);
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
            } else {
                // Keep canonical capacity ordering and ensure theme meta exists on previously seeded products.
                wp_update_post(array(
                    'ID'         => $existing_id,
                    'menu_order' => (int) $item['ah'],
                ));
                if ('' === get_post_meta($existing_id, '_nb_capacity_ah', true)) {
                    update_post_meta($existing_id, '_nb_capacity_ah', $item['ah']);
                }
                if ('' === get_post_meta($existing_id, '_nb_cca', true)) {
                    update_post_meta($existing_id, '_nb_cca', $item['cca']);
                }
                if ('' === get_post_meta($existing_id, '_nb_warranty_months', true)) {
                    update_post_meta($existing_id, '_nb_warranty_months', $item['warranty']);
                }
                if ('' === get_post_meta($existing_id, '_nb_discount_percent', true)) {
                    update_post_meta($existing_id, '_nb_discount_percent', $item['discount']);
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
        }
    } else {
        $menu_id = (int) $menu_obj->term_id;
    }

    // 5. Always make sure the theme's primary menu location is connected.
    if (!empty($menu_id) && !is_wp_error($menu_id)) {
        $locations = get_theme_mod('nav_menu_locations');
        if (!is_array($locations)) {
            $locations = array();
        }
        if (empty($locations['primary']) || (int) $locations['primary'] !== (int) $menu_id) {
            $locations['primary'] = (int) $menu_id;
            set_theme_mod('nav_menu_locations', $locations);
        }
    }

    return sprintf(
        'راه‌اندازی انجام شد: %s برگه و %s محصول جدید سری L3 شرکت باتری نیرومند ایجاد شد؛ تنظیمات ووکامرس (واحد پول ریال و غیرفعال‌سازی حالت «به‌زودی») اعمال و منوی اصلی متصل شد.',
        niroumand_fa_digits($pages_created),
        niroumand_fa_digits($products_created)
    );
}
