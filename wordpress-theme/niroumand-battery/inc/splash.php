<?php
/**
 * Splash-screen flow helpers (v2.8.0).
 *
 * Routing model:
 *   /            → front-page.php        (splash screen, no auto-redirect)
 *   /home/       → page-home.php         (the existing shop homepage)
 *   /consult/    → page-consult.php      (call an advisor — phone from inc/contact-config.php)
 *   /warranty/   → page-warranty.php     (existing warranty page, untouched)
 *
 * The site keeps `show_on_front = page`; a dedicated `splash` page is assigned
 * as the static front page, which frees the old `home` page to be reached at
 * /home/ without changing any other page or WooCommerce setting.
 *
 * @package niroumand-battery
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Return the permalink of a published page by slug, with a safe fallback.
 *
 * @param string $slug     Page slug.
 * @param string $fallback Fallback URL when the page is missing.
 * @return string
 */
function niroumand_get_page_url_by_slug($slug, $fallback = '') {
    $page = get_page_by_path($slug);
    if ($page && $page->post_status === 'publish') {
        $url = get_permalink($page);
        if ($url) {
            return $url;
        }
    }
    return $fallback !== '' ? $fallback : home_url('/' . trim($slug, '/') . '/');
}

/**
 * URL of the existing shop homepage (used by the «فروش آنلاین» button and
 * every in-site "خانه" / brand / offers-anchor link so they don't land on the
 * splash screen again).
 *
 * @return string
 */
function niroumand_home_url() {
    return niroumand_get_page_url_by_slug('home', home_url('/home/'));
}

/**
 * URL of the consult page.
 *
 * @return string
 */
function niroumand_consult_url() {
    return niroumand_get_page_url_by_slug('consult', home_url('/consult/'));
}

/**
 * URL of the existing warranty page.
 *
 * @return string
 */
function niroumand_warranty_url() {
    return niroumand_get_page_url_by_slug('warranty', home_url('/warranty/'));
}

/**
 * Whether the current request is the shop homepage (/home/).
 * The front page (`/`) is the splash screen and returns false here.
 *
 * @return bool
 */
function niroumand_is_homepage() {
    if (is_front_page()) {
        return false;
    }
    return is_page('home') || is_page_template('page-home.php');
}

/**
 * One-time (idempotent) page setup for the splash flow, run on theme upgrade:
 *  1. assign page-home.php to the existing `home` page,
 *  2. make sure the `consult` page exists with page-consult.php,
 *  3. create/point the static front page at the `splash` page when the front
 *     page is still the old `home` page,
 *  4. update custom "خانه" menu links pointing at `/` so they open `/home/`.
 */
function niroumand_ensure_splash_flow() {
    // 1) The existing homepage page keeps rendering the old front-page layout.
    $home = get_page_by_path('home');
    if ($home) {
        update_post_meta($home->ID, '_wp_page_template', 'page-home.php');
    }

    // 2) Consult page (seeded earlier by niroumand_seed_info_pages on upgrades;
    //    this is a safety net for fresh installs or missing template meta).
    $consult = get_page_by_path('consult');
    if (!$consult) {
        $consult_id = wp_insert_post(array(
            'post_type'    => 'page',
            'post_status'  => 'publish',
            'post_title'   => 'تماس با مشاور',
            'post_name'    => 'consult',
            'post_content' => '<!-- تماس با مشاور -->',
        ));
        if ($consult_id && !is_wp_error($consult_id)) {
            update_post_meta($consult_id, '_wp_page_template', 'page-consult.php');
        }
    } elseif ('' === (string) get_post_meta($consult->ID, '_wp_page_template', true)) {
        update_post_meta($consult->ID, '_wp_page_template', 'page-consult.php');
    }

    // 3) Point the static front page at the splash page.
    $front_id = (int) get_option('page_on_front', 0);
    $front    = $front_id ? get_post($front_id) : null;
    if ('page' !== get_option('show_on_front') || !$front || 'home' === $front->post_name) {
        $splash = get_page_by_path('splash');
        if (!$splash) {
            $splash_id = wp_insert_post(array(
                'post_type'    => 'page',
                'post_status'  => 'publish',
                'post_title'   => 'اسپلش ورود',
                'post_name'    => 'splash',
                'post_content' => '',
            ));
        } else {
            $splash_id = (int) $splash->ID;
        }
        if ($splash_id && !is_wp_error($splash_id)) {
            update_option('show_on_front', 'page');
            update_option('page_on_front', (int) $splash_id);
            if ((int) get_option('page_for_posts', 0) === (int) $splash_id) {
                update_option('page_for_posts', 0);
            }
        }
    }

    // 4) Update custom menu links that pointed at the old `/` homepage.
    $root_norm = untrailingslashit(home_url('/'));
    $home_link = niroumand_home_url();
    $menus     = wp_get_nav_menus();
    if ($menus) {
        foreach ($menus as $menu) {
            $items = wp_get_nav_menu_items($menu->term_id);
            if (!$items) {
                continue;
            }
            foreach ($items as $item) {
                if ('custom' !== $item->type) {
                    continue;
                }
                if (untrailingslashit($item->url) === $root_norm) {
                    update_post_meta($item->ID, '_menu_item_url', esc_url_raw($home_link));
                }
            }
        }
    }

    flush_rewrite_rules(false);
}

/**
 * Clean document title for the splash screen (the splash page record is an
 * internal routing page, so its admin title should not leak into <title>).
 */
add_filter('document_title_parts', function ($parts) {
    if (is_front_page()) {
        $parts['title']   = 'باتری نیرومند | فروش آنلاین باتری خودرو';
        $parts['tagline'] = '';
        $parts['site']    = '';
    } elseif (niroumand_is_homepage()) {
        $parts['title']   = 'فروشگاه آنلاین باتری نیرومند';
        $parts['tagline'] = '';
        $parts['site']    = '';
    }
    return $parts;
});
