<?php
/**
 * PWA endpoints: /manifest.webmanifest and /sw.js served from the theme directory.
 *
 * @package niroumand-battery
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register rewrite rules & query var for the PWA endpoints.
 */
add_action('init', function () {
    add_rewrite_rule('^manifest\.webmanifest$', 'index.php?nb_pwa=manifest', 'top');
    add_rewrite_rule('^sw\.js$', 'index.php?nb_pwa=sw', 'top');
});

add_filter('query_vars', function ($vars) {
    $vars[] = 'nb_pwa';
    return $vars;
});

/**
 * Flush rewrite rules once whenever the theme version changes.
 */
add_action('init', function () {
    if (get_option('niroumand_rewrite_version') !== NIROUMAND_THEME_VERSION) {
        flush_rewrite_rules(false);
        update_option('niroumand_rewrite_version', NIROUMAND_THEME_VERSION);
    }
}, 99);

/**
 * Build the web app manifest.
 */
function niroumand_get_manifest_array() {
    $base = untrailingslashit(get_template_directory_uri());
    $home = untrailingslashit(home_url('/'));
    $home_page = untrailingslashit(function_exists('niroumand_home_url') ? niroumand_home_url() : home_url('/home/'));

    return array(
        'id'               => $home . '/',
        'name'             => 'باتری نیرومند | فروشگاه رسمی باتری خودرو',
        'short_name'       => 'باتری نیرومند',
        'description'      => 'فروشگاه آنلاین باتری‌های سری L3 شرکت باتری نیرومند؛ خرید باتری خودرو با گارانتی رسمی، مشاوره سریع و محاسبه‌گر آمپر.',
        'lang'             => 'fa-IR',
        'dir'              => 'rtl',
        'start_url'        => $home . '/?source=pwa',
        'scope'            => $home . '/',
        'display'          => 'standalone',
        'display_override' => array('standalone', 'minimal-ui', 'browser'),
        'orientation'      => 'any',
        'theme_color'      => '#0A8518',
        'background_color' => '#FBFCFC',
        'categories'       => array('shopping', 'business'),
        'icons'            => array(
            array(
                'src'     => $base . '/assets/icons/icon-192.png',
                'sizes'   => '192x192',
                'type'    => 'image/png',
                'purpose' => 'any',
            ),
            array(
                'src'     => $base . '/assets/icons/icon-512.png',
                'sizes'   => '512x512',
                'type'    => 'image/png',
                'purpose' => 'any',
            ),
            array(
                'src'     => $base . '/assets/icons/icon-512-maskable.png',
                'sizes'   => '512x512',
                'type'    => 'image/png',
                'purpose' => 'maskable',
            ),
        ),
        'shortcuts'        => array(
            array(
                'name'       => 'فروشگاه باتری‌ها',
                'short_name' => 'فروشگاه',
                'url'        => $home . '/shop/?source=pwa',
            ),
            array(
                'name'       => 'پیشنهاد شگفت‌انگیز',
                'short_name' => 'تخفیف‌ها',
                'url'        => $home_page . '/#amazing-offers',
            ),
            array(
                'name'       => 'سبد خرید',
                'short_name' => 'سبد خرید',
                'url'        => $home . '/cart/?source=pwa',
            ),
        ),
    );
}

/**
 * Serve /manifest.webmanifest and /sw.js.
 */
add_action('template_redirect', function () {
    $pwa = get_query_var('nb_pwa');
    if (!$pwa) {
        return;
    }

    if ($pwa === 'manifest') {
        status_header(200);
        nocache_headers();
        header('Content-Type: application/manifest+json; charset=utf-8');
        header('Cache-Control: public, max-age=3600');
        echo wp_json_encode(niroumand_get_manifest_array(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
        exit;
    }

    if ($pwa === 'sw') {
        $file = get_template_directory() . '/pwa/sw.js';
        if (!is_readable($file)) {
            status_header(404);
            exit;
        }
        status_header(200);
        header('Content-Type: application/javascript; charset=utf-8');
        header('Service-Worker-Allowed: /');
        header('Cache-Control: no-cache, no-store, must-revalidate');
        header('X-Content-Type-Options: nosniff');
        readfile($file);
        exit;
    }
}, 1);
