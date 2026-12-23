<?php
/**
 * Homepage content data & Customizer settings (kept separate from presentation).
 *
 * @package niroumand-battery
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Theme image base URL for product renders.
 */
function niroumand_products_image_base() {
    return get_template_directory_uri() . '/assets/images/products/';
}

/**
 * Resolve the best product image data for the given WooCommerce product / capacity.
 *
 * @return array{url:string,alt:string,gallery:string[]}
 */
function niroumand_get_product_image($wc_product, $ah = 0, $title = '') {
    $base = niroumand_products_image_base();
    $pid  = ($wc_product instanceof WC_Product) ? $wc_product->get_id() : 0;
    $alt  = $title !== '' ? $title : (($wc_product instanceof WC_Product) ? $wc_product->get_name() : 'باتری نیرومند');

    if ($wc_product instanceof WC_Product && has_post_thumbnail($pid)) {
        $url = get_the_post_thumbnail_url($pid, 'woocommerce_thumbnail');
        if ($url) {
            $gallery = array($url);
            $gallery_ids = $wc_product->get_gallery_image_ids();
            if (!empty($gallery_ids)) {
                foreach (array_slice($gallery_ids, 0, 4) as $gid) {
                    $gurl = wp_get_attachment_image_url($gid, 'woocommerce_thumbnail');
                    if ($gurl) {
                        $gallery[] = $gurl;
                    }
                }
            }
            return array(
                'url'     => $url,
                'alt'     => $alt,
                'gallery' => array_values(array_unique($gallery)),
            );
        }
    }

    $known = array(50, 55, 60, 66, 70, 74);
    $file  = in_array((int) $ah, $known, true) ? 'l3-' . (int) $ah . '.svg' : 'l3-generic.svg';
    return array(
        'url'     => $base . $file,
        'alt'     => $alt,
        'gallery' => array($base . $file),
    );
}

/**
 * Published WooCommerce products ordered by L3 capacity (ascending).
 *
 * @return WC_Product[]
 */
function niroumand_get_home_products($limit = 12) {
    if (!class_exists('WooCommerce')) {
        return array();
    }
    $products = wc_get_products(array(
        'status'  => 'publish',
        'limit'   => $limit > 0 ? $limit : -1,
        'orderby' => 'menu_order',
        'order'   => 'ASC',
    ));
    if (empty($products)) {
        return array();
    }
    usort($products, function ($a, $b) {
        $a_ah = (int) get_post_meta($a->get_id(), '_nb_capacity_ah', true);
        $b_ah = (int) get_post_meta($b->get_id(), '_nb_capacity_ah', true);
        if ($a_ah > 0 && $b_ah > 0 && $a_ah !== $b_ah) {
            return $a_ah <=> $b_ah;
        }
        if ($a_ah > 0 && $b_ah <= 0) {
            return -1;
        }
        if ($a_ah <= 0 && $b_ah > 0) {
            return 1;
        }
        $a_order = (int) $a->get_menu_order();
        $b_order = (int) $b->get_menu_order();
        if ($a_order !== $b_order) {
            return $a_order <=> $b_order;
        }
        return $a->get_id() <=> $b->get_id();
    });
    return $products;
}

/**
 * Products for the "Amazing Offers" carousel: on-sale items first, highest discount first.
 *
 * @return WC_Product[]
 */
function niroumand_get_offer_products($products) {
    $list = is_array($products) ? $products : array();
    usort($list, function ($a, $b) {
        $sa = $a->is_on_sale() ? 1 : 0;
        $sb = $b->is_on_sale() ? 1 : 0;
        if ($sa !== $sb) {
            return $sb <=> $sa;
        }
        $da = (int) get_post_meta($a->get_id(), '_nb_discount_percent', true);
        $db = (int) get_post_meta($b->get_id(), '_nb_discount_percent', true);
        if ($da !== $db) {
            return $db <=> $da;
        }
        return (int) get_post_meta($a->get_id(), '_nb_capacity_ah', true) <=> (int) get_post_meta($b->get_id(), '_nb_capacity_ah', true);
    });
    return $list;
}

/**
 * Hero slider slides. Each slide carries its own background, image, copy and CTA.
 * Filterable via `niroumand_hero_slides`.
 */
function niroumand_get_hero_slides() {
    $img          = niroumand_products_image_base();
    $shop_url     = class_exists('WooCommerce') ? wc_get_page_permalink('shop') : home_url('/');
    $advisor_page = get_page_by_path('quick-advisor');
    $advisor_url  = $advisor_page ? get_permalink($advisor_page) : home_url('/quick-advisor/');
    $offers_url   = niroumand_home_url() . '#amazing-offers';

    $slides = array(
        array(
            'id'        => 'l3-power',
            'label'     => 'باتری نیرومند • سری L3',
            'title'     => 'قدرت مطمئن برای هر استارت',
            'desc'      => 'باتری‌های سیلد کلسیمی سری L3 با ظرفیت ۵۰ تا ۷۴ آمپر، گارانتی رسمی ۱۲ تا ۱۸ ماه و سازگاری کامل با خودروهای ایرانی و وارداتی.',
            'cta_label' => 'خرید باتری سری L3',
            'cta_url'   => $shop_url,
            'image'     => $img . 'l3-66.svg',
            'image_alt' => 'باتری ۶۶ آمپر سری L3 باتری نیرومند',
            'bg'        => '#0A8518',
            'bg_deep'   => '#043D0C',
            'glow'      => 'rgba(57, 255, 20, 0.42)',
            'ink'       => '#FFFFFF',
        ),
        array(
            'id'        => 'l3-offers',
            'label'     => 'پیشنهاد شگفت‌انگیز هفته',
            'title'     => 'تا ۱۲٪ تخفیف روی مدل‌های منتخب',
            'desc'      => 'قوی‌ترین باتری‌های سری L3 نیرومند با قیمت ویژه و موجودی محدود؛ همین حالا مدل مناسب خودروی خود را انتخاب کنید.',
            'cta_label' => 'مشاهده پیشنهادها',
            'cta_url'   => $offers_url,
            'image'     => $img . 'l3-74.svg',
            'image_alt' => 'باتری ۷۴ آمپر سری L3 باتری نیرومند',
            'bg'        => '#0E58B9',
            'bg_deep'   => '#0A4392',
            'ink'       => '#FFFFFF',
        ),
        array(
            'id'        => 'l3-advisor',
            'label'     => 'مشاوره تخصصی رایگان',
            'title'     => 'نمی‌دانید کدام آمپر مناسب خودروی شماست؟',
            'desc'      => 'مدل خودروی خود را انتخاب کنید تا محاسبه‌گر هوشمند نیرومند، دقیق‌ترین ظرفیت باتری سری L3 را در چند ثانیه پیشنهاد دهد.',
            'cta_label' => 'تشخیص آمپر مناسب خودرو',
            'cta_url'   => $advisor_url,
            'image'     => $img . 'l3-50.svg',
            'image_alt' => 'باتری ۵۰ آمپر سری L3 باتری نیرومند',
            'bg'        => '#3A3346',
            'bg_deep'   => '#241F2E',
            'ink'       => '#FFFFFF',
        ),
        array(
            'id'        => 'l3-warranty',
            'label'     => 'گارانتی رسمی تا ۱۸ ماه',
            'title'     => 'اعتماد، قدرت، حرکت با باتری نیرومند',
            'desc'      => 'عرضه مستقیم از شرکت باتری نیرومند با تاریخ تولید به‌روز، تست دینام رایگان و پشتیبانی شعب رسمی گنبد و کلاله.',
            'cta_label' => 'آشنایی با محصولات نیرومند',
            'cta_url'   => $shop_url,
            'image'     => $img . 'l3-60.svg',
            'image_alt' => 'باتری ۶۰ آمپر سری L3 باتری نیرومند',
            'bg'        => '#064F11',
            'bg_deep'   => '#021E06',
            'glow'      => 'rgba(57, 255, 20, 0.34)',
            'ink'       => '#FFFFFF',
        ),
    );

    return apply_filters('niroumand_hero_slides', $slides);
}

/**
 * Promotional discount banners (one large + two compact).
 * Filterable via `niroumand_promo_banners`.
 */
function niroumand_get_promo_banners() {
    $img          = niroumand_products_image_base();
    $shop_url     = class_exists('WooCommerce') ? wc_get_page_permalink('shop') : home_url('/');
    $advisor_page = get_page_by_path('quick-advisor');
    $advisor_url  = $advisor_page ? get_permalink($advisor_page) : home_url('/quick-advisor/');
    $offers_url   = niroumand_home_url() . '#amazing-offers';

    return apply_filters('niroumand_promo_banners', array(
        'large' => array(
            'id'        => 'promo-exceptional',
            'tone'      => 'blue',
            'kicker'    => 'پیشنهادهای محدود فروشگاه',
            'title'     => 'تخفیف‌های استثنایی روی باتری‌های سری L3',
            'desc'      => 'تا ۱۲٪ تخفیف ویژه روی مدل‌های منتخب ۵۰ تا ۷۴ آمپر؛ فرصت خرید باورنکردنی با گارانتی رسمی نیرومند.',
            'badge'     => 'تا ۱۲٪ تخفیف ویژه',
            'cta_label' => 'مشاهده تخفیف‌ها',
            'cta_url'   => $offers_url,
            'image'     => $img . 'l3-74.svg',
            'image_alt' => 'باتری ۷۴ آمپر سری L3 با تخفیف ویژه',
            'bg'        => '#0E58B9',
            'bg_deep'   => '#0A3F8C',
        ),
        'small' => array(
            array(
                'id'        => 'promo-new',
                'tone'      => 'green',
                'kicker'    => 'جدیدترین محصولات',
                'title'     => 'قدرت‌گرفته از فناوری سیلد کلسیمی',
                'desc'      => 'باتری‌های سری L3 با ۱۲ تا ۱۸ ماه گارانتی رسمی و قیمت ویژه.',
                'badge'     => 'قیمت ویژه',
                'cta_label' => 'مشاهده محصولات',
                'cta_url'   => $shop_url,
                'image'     => $img . 'l3-66.svg',
                'image_alt' => 'باتری ۶۶ آمپر سری L3 باتری نیرومند',
                'bg'        => '#0A8518',
                'bg_deep'   => '#043D0C',
            ),
            array(
                'id'        => 'promo-advisor',
                'tone'      => 'phosphor',
                'kicker'    => 'خرید هوشمند',
                'title'     => 'باتری مناسب خودروی خود را دقیق انتخاب کنید',
                'desc'      => 'با محاسبه‌گر آمپر نیرومند در چند ثانیه ظرفیت درست را پیدا کنید.',
                'badge'     => 'مشاوره رایگان',
                'cta_label' => 'شروع مشاوره سریع',
                'cta_url'   => $advisor_url,
                'image'     => $img . 'l3-55.svg',
                'image_alt' => 'باتری ۵۵ آمپر سری L3 باتری نیرومند',
                'bg'        => '#39FF14',
                'bg_deep'   => '#1DDA10',
            ),
        ),
    ));
}

/**
 * Convert a Jalali (Shamsi) date to Gregorian: [year, month, day].
 */
function niroumand_jalali_to_gregorian($jy, $jm, $jd) {
    $jy = (int) $jy; $jm = (int) $jm; $jd = (int) $jd;
    $jy += 1595;
    $days = -355668 + (365 * $jy) + (intdiv($jy, 33) * 8) + intdiv(($jy % 33) + 3, 4) + $jd + (($jm < 7) ? ($jm - 1) * 31 : (($jm - 7) * 30) + 186);
    $gy = 400 * intdiv($days, 146097);
    $days %= 146097;
    if ($days > 36524) {
        $gy += 100 * intdiv(--$days, 36524);
        $days %= 36524;
        if ($days >= 365) {
            $days++;
        }
    }
    $gy += 4 * intdiv($days, 1461);
    $days %= 1461;
    if ($days > 365) {
        $gy += intdiv($days - 1, 365);
        $days = ($days - 1) % 365;
    }
    $gd = $days + 1;
    $sal_a = array(0, 31, 29, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31);
    $gm = 0;
    for ($gm = 1; $gm <= 12; $gm++) {
        $limit = (($gy % 4 === 0 && $gy % 100 !== 0) || ($gy % 400 === 0)) ? $sal_a[$gm] : ($gm === 2 ? 28 : $sal_a[$gm]);
        if ($gd <= $limit) {
            break;
        }
        $gd -= $limit;
    }
    return array($gy, $gm, $gd);
}

/**
 * Effective Unix timestamp (UTC) when the Amazing Offers campaign ends.
 *
 * Source of truth (in order):
 *  1) Customizer setting `niroumand_offers_end` (YYYY-MM-DD HH:MM, Tehran time)
 *  2) Filter `niroumand_offers_deadline`
 *  3) Deterministic fallback: end of the current Jalali month (or next month when < 3 days remain)
 *
 * It never resets on page load; once the timestamp passes, the timer stops and the
 * "campaign ended" message is shown.
 */
function niroumand_get_offers_deadline() {
    $tz  = wp_timezone();
    $raw = trim((string) get_theme_mod('niroumand_offers_end', ''));
    $ts  = 0;

    if ($raw !== '') {
        $formats = array('Y-m-d H:i:s', 'Y-m-d H:i', 'Y-m-d');
        foreach ($formats as $format) {
            $dt = DateTimeImmutable::createFromFormat('!' . $format, $raw, $tz);
            if ($dt instanceof DateTimeImmutable) {
                if ($format === 'Y-m-d') {
                    $dt = $dt->setTime(23, 59, 59);
                }
                $ts = $dt->getTimestamp();
                break;
            }
        }
    }

    if ($ts <= 0) {
        $now = new DateTimeImmutable('now', $tz);
        list($jy, $jm) = niroumand_gregorian_to_jalali((int) $now->format('Y'), (int) $now->format('n'), (int) $now->format('j'));
        $month_end_ts = function ($jy_v, $jm_v) use ($tz) {
            $days = ($jm_v <= 6) ? 31 : (($jm_v <= 11) ? 30 : 29);
            list($gy, $gm, $gd) = niroumand_jalali_to_gregorian($jy_v, $jm_v, $days);
            $dt = new DateTimeImmutable(sprintf('%04d-%02d-%02d 23:59:59', $gy, $gm, $gd), $tz);
            return $dt->getTimestamp();
        };
        $candidate = $month_end_ts($jy, $jm);
        if (($candidate - $now->getTimestamp()) < 3 * DAY_IN_SECONDS) {
            $next_month = $jm + 1;
            $next_year  = $jy;
            if ($next_month > 12) {
                $next_month = 1;
                $next_year++;
            }
            $candidate = $month_end_ts($next_year, $next_month);
        }
        $ts = $candidate;
    }

    return (int) apply_filters('niroumand_offers_deadline', $ts);
}

/**
 * Copy for the Amazing Offers banner (Customizer-editable).
 */
function niroumand_get_offers_copy() {
    return array(
        'kicker'    => 'فرصت محدود',
        'title'     => (string) get_theme_mod('niroumand_offers_title', 'پیشنهاد شگفت‌انگیز'),
        'subtitle'  => (string) get_theme_mod('niroumand_offers_subtitle', 'تخفیف‌های ویژه روی باتری‌های منتخب سری L3 تا پایان کمپین'),
        'cta_label' => 'مشاهده همه محصولات',
    );
}

/**
 * Customizer: homepage & offers settings.
 */
add_action('customize_register', function ($wp_customize) {
    $wp_customize->add_section('niroumand_home', array(
        'title'       => 'صفحه اصلی باتری نیرومند',
        'description' => 'تنظیمات بخش پیشنهاد شگفت‌انگیز و تایمر کمپین. تایمر به تاریخ پایان زیر متصل است و پس از پایان، پیام اتمام کمپین نمایش داده می‌شود.',
        'priority'    => 30,
    ));

    $wp_customize->add_setting('niroumand_offers_title', array(
        'default'           => 'پیشنهاد شگفت‌انگیز',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('niroumand_offers_title', array(
        'label'   => 'عنوان بخش پیشنهاد شگفت‌انگیز',
        'section' => 'niroumand_home',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('niroumand_offers_subtitle', array(
        'default'           => 'تخفیف‌های ویژه روی باتری‌های منتخب سری L3 تا پایان کمپین',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('niroumand_offers_subtitle', array(
        'label'   => 'زیرعنوان بخش پیشنهاد شگفت‌انگیز',
        'section' => 'niroumand_home',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('niroumand_offers_end', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('niroumand_offers_end', array(
        'label'       => 'تاریخ و ساعت پایان کمپین (به وقت تهران)',
        'description' => 'قالب: 2027-01-20 23:59 — خالی بگذارید تا به‌صورت خودکار پایان ماه جاری شمسی (یا ماه بعد) محاسبه شود. پس از این زمان تایمر متوقف و پیام پایان کمپین نمایش داده می‌شود.',
        'section'     => 'niroumand_home',
        'type'        => 'text',
    ));
});
