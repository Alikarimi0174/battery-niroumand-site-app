<?php
/**
 * SEO basics (v2.4.0) — meta description / canonical / Open Graph when no
 * SEO plugin is active, Organization+WebSite+ breadcrumbs JSON-LD, and a
 * visible breadcrumb helper. WooCommerce already outputs Product schema,
 * so it is intentionally not duplicated here.
 *
 * @package niroumand-battery
 */
if (!defined('ABSPATH')) {
    exit;
}

function niroumand_seo_plugin_active() {
    return defined('WPSEO_VERSION') || class_exists('RankMath') || class_exists('SEOPress') || defined('RANKMATH_VERSION');
}

function niroumand_seo_description() {
    if (is_front_page()) {
        return 'فروشگاه آنلاین باتری خودروی باتری نیرومند؛ خرید باتری سری L3 (۵۰ تا ۷۴ آمپر) با گارانتی رسمی ۱۲ تا ۱۸ ماه، انتخاب باتری بر اساس خودرو و پیگیری سفارش در داشبورد.';
    }
    if (is_singular()) {
        $ex = has_excerpt() ? wp_strip_all_tags(get_the_excerpt()) : wp_strip_all_tags(get_the_content());
        $ex = trim(preg_replace('/\s+/u', ' ', $ex));
        if (mb_strlen($ex, 'UTF-8') > 160) {
            $ex = rtrim(mb_substr($ex, 0, 157, 'UTF-8')) . '…';
        }
        if ($ex !== '') {
            return $ex;
        }
    }
    if (function_exists('is_shop') && is_shop()) {
        return 'خرید باتری خودرو سری L3 شرکت باتری نیرومند (۵۰ تا ۷۴ آمپر) با گارانتی رسمی ۱۲ تا ۱۸ ماه، فیلتر ظرفیت و خودرو و ارسال به سراسر ایران.';
    }
    if (is_search()) {
        return 'نتایج جستجو در فروشگاه باتری نیرومند؛ باتری‌های سری L3 سیلد کلسیمی با گارانتی رسمی.';
    }
    $title = wp_strip_all_tags(get_the_archive_title());
    return $title !== '' ? $title . ' — فروشگاه باتری نیرومند' : get_bloginfo('description');
}

add_action('wp_head', function () {
    if (niroumand_seo_plugin_active()) {
        return;
    }
    $desc = niroumand_seo_description();
    $title = wp_get_document_title();
    $url = home_url(add_query_arg(array(), '', $GLOBALS['wp']->request ? '/' . $GLOBALS['wp']->request . '/' : '/'));
    if (is_front_page()) {
        $url = home_url('/');
    }
    echo '<meta name="description" content="' . esc_attr($desc) . '">' . "\n";
    if (is_front_page() || (function_exists('is_shop') && is_shop())) {
        echo '<link rel="canonical" href="' . esc_url($url) . '">' . "\n";
    }
    echo '<meta property="og:type" content="' . (is_singular('product') ? 'product' : 'website') . '">' . "\n";
    echo '<meta property="og:title" content="' . esc_attr($title) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr($desc) . '">' . "\n";
    echo '<meta property="og:url" content="' . esc_url($url) . '">' . "\n";
    echo '<meta property="og:site_name" content="' . esc_attr(get_bloginfo('name')) . '">' . "\n";
    echo '<meta name="twitter:card" content="summary">' . "\n";
    echo '<meta name="twitter:title" content="' . esc_attr($title) . '">' . "\n";
    echo '<meta name="twitter:description" content="' . esc_attr($desc) . '">' . "\n";
}, 5);

/**
 * Breadcrumb trail: list of array(label, url|null).
 */
function niroumand_get_breadcrumb_trail() {
    $trail = array(array('خانه', home_url('/')));
    if (is_front_page()) {
        return array(array('خانه', null));
    }
    if (function_exists('is_shop') && is_shop()) {
        $trail[] = array('فروشگاه', null);
        return $trail;
    }
    if (is_singular('product')) {
        $shop = class_exists('WooCommerce') ? wc_get_page_permalink('shop') : home_url('/shop/');
        $trail[] = array('فروشگاه', $shop);
        $cats = get_the_terms(get_the_ID(), 'product_cat');
        if ($cats && !is_wp_error($cats)) {
            $trail[] = array($cats[0]->name, get_term_link($cats[0]));
        }
        $trail[] = array(get_the_title(), null);
        return $trail;
    }
    if (is_tax('product_cat')) {
        $shop = class_exists('WooCommerce') ? wc_get_page_permalink('shop') : home_url('/shop/');
        $trail[] = array('فروشگاه', $shop);
        $trail[] = array(single_term_title('', false), null);
        return $trail;
    }
    if (is_singular('post')) {
        $blog = get_post_type_archive_link('post');
        if ($blog) $trail[] = array('مجله باتری نیرومند', $blog);
        $trail[] = array(get_the_title(), null);
        return $trail;
    }
    if (is_home()) {
        $trail[] = array('مجله باتری نیرومند', null);
        return $trail;
    }
    if (is_page()) {
        $trail[] = array(get_the_title(), null);
        return $trail;
    }
    if (is_search()) {
        $trail[] = array('جستجو', null);
        return $trail;
    }
    return $trail;
}

function niroumand_render_breadcrumbs() {
    $trail = niroumand_get_breadcrumb_trail();
    if (count($trail) < 2) {
        return;
    }
    echo '<nav class="nb-breadcrumbs" aria-label="مسیر صفحه"><ol>';
    foreach ($trail as $i => $item) {
        list($label, $url) = $item;
        $last = ($i === count($trail) - 1);
        echo '<li>';
        if (!$last && $url) {
            echo '<a href="' . esc_url($url) . '">' . esc_html($label) . '</a>';
        } else {
            echo '<span aria-current="page">' . esc_html($label) . '</span>';
        }
        if (!$last) echo '<span class="nb-bc-sep" aria-hidden="true">/</span>';
        echo '</li>';
    }
    echo '</ol></nav>';
}

add_action('wp_head', function () {
    $trail = niroumand_get_breadcrumb_trail();
    $items = array();
    foreach ($trail as $i => $item) {
        $entry = array('@type' => 'ListItem', 'position' => $i + 1, 'name' => $item[0]);
        if (!empty($item[1])) $entry['item'] = $item[1];
        $items[] = $entry;
    }
    $graph = array(
        array(
            '@type' => 'Organization',
            'name' => 'شرکت باتری نیرومند',
            'url' => home_url('/'),
            'slogan' => 'اعتماد، قدرت، حرکت',
        ),
        array(
            '@type' => 'WebSite',
            'name' => get_bloginfo('name'),
            'url' => home_url('/'),
            'inLanguage' => 'fa-IR',
        ),
        array(
            '@type' => 'BreadcrumbList',
            'itemListElement' => $items,
        ),
    );
    echo '<script type="application/ld+json">' . wp_json_encode(array('@context' => 'https://schema.org', '@graph' => $graph), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
}, 6);
