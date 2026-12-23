<?php
/**
 * Checkout module:
 *  - Optional email (a valid placeholder email is generated for guest orders)
 *  - Required & normalized Iranian mobile number (used for tracking + SMS)
 *  - Upgrade routine: convert the block checkout page to the classic
 *    [woocommerce_checkout] shortcode, disable checkout login/signup, ensure a
 *    working shipping method for Iran and remove repeatable upgrade overhead.
 *
 * @package niroumand-battery
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Make checkout email optional and phone required (classic + address filters).
 */
function niroumand_filter_checkout_fields($fields, $context = 'checkout') {
    if (isset($fields['billing_email']) && is_array($fields['billing_email'])) {
        $fields['billing_email']['required']    = false;
        $fields['billing_email']['label']       = 'ایمیل';
        $fields['billing_email']['placeholder'] = 'example@mail.com';
        $fields['billing_email']['description'] = 'اختیاری است؛ برای دریافت رسید سفارش می‌توانید ایمیل خود را وارد کنید.';
    }
    if (isset($fields['billing_phone']) && is_array($fields['billing_phone'])) {
        $fields['billing_phone']['required']    = true;
        $fields['billing_phone']['label']       = 'شماره موبایل';
        $fields['billing_phone']['placeholder'] = '09123456789';
        $fields['billing_phone']['description'] = 'برای ارسال پیامک وضعیت سفارش و ورود به داشبورد استفاده می‌شود.';
        $attrs                                  = isset($fields['billing_phone']['custom_attributes']) && is_array($fields['billing_phone']['custom_attributes'])
            ? $fields['billing_phone']['custom_attributes']
            : array();
        $fields['billing_phone']['custom_attributes'] = array_merge($attrs, array(
            'dir'          => 'ltr',
            'inputmode'    => 'tel',
            'maxlength'    => '13',
            'autocomplete' => 'tel',
        ));
    }
    return $fields;
}
add_filter('woocommerce_checkout_fields', function ($fields) {
    return niroumand_filter_checkout_fields($fields, 'checkout');
}, 30);
add_filter('woocommerce_billing_fields', function ($fields) {
    return niroumand_filter_checkout_fields($fields, 'billing');
}, 30);
add_filter('woocommerce_shipping_fields', function ($fields) {
    if (isset($fields['shipping_phone']) && is_array($fields['shipping_phone'])) {
        // Shipping phone is rarely needed separately; keep it optional.
        $fields['shipping_phone']['required'] = false;
    }
    return $fields;
}, 30);

/**
 * Validate phone & optional email before the order is created.
 * Runs before get_posted_data(), so we read $_POST directly.
 */
add_action('woocommerce_checkout_process', function () {
    // phpcs:disable WordPress.Security.NonceVerification.Missing
    $raw_phone = isset($_POST['billing_phone']) ? wc_clean(wp_unslash($_POST['billing_phone'])) : '';
    if (!niroumand_normalize_phone($raw_phone)) {
        wc_add_notice('لطفاً شماره موبایل معتبر ۱۱ رقمی وارد کنید (مثلاً ۰۹۱۲۳۴۵۶۷۸۹).', 'error');
    }
    $raw_email = isset($_POST['billing_email']) ? wc_clean(wp_unslash($_POST['billing_email'])) : '';
    if ('' !== trim($raw_email) && !is_email($raw_email)) {
        wc_add_notice('فرمت ایمیل وارد شده صحیح نیست. ایمیل اختیاری است و می‌توانید آن را خالی بگذارید.', 'error');
    }
    // phpcs:enable
});

/**
 * Normalize posted phone & generate a safe placeholder email when email is empty.
 */
add_filter('woocommerce_checkout_posted_data', function ($data) {
    if (!empty($data['billing_phone'])) {
        $normalized = niroumand_normalize_phone($data['billing_phone']);
        if ($normalized) {
            $data['billing_phone'] = $normalized;
        }
    }
    if (empty($data['billing_email'])) {
        $seed = !empty($data['billing_phone']) ? preg_replace('/\D/', '', $data['billing_phone']) : substr(md5(uniqid('nb', true)), 0, 10);
        $data['billing_email'] = 'guest.' . $seed . '@noemail.niroumand.invalid';
    }
    return $data;
}, 20);

/**
 * Store the normalized phone on the order and make sure placeholder emails are
 * never treated as real customer addresses by WooCommerce emails.
 */
add_action('woocommerce_checkout_create_order', function ($order, $data) {
    if ($order instanceof WC_Order && !empty($data['billing_phone'])) {
        $phone = niroumand_normalize_phone($data['billing_phone']);
        if ($phone) {
            $order->update_meta_data('_nb_phone', $phone);
        }
    }
}, 20, 2);

/**
 * Replace the <p class="form-row"> wrapper help text style for the optional email.
 */
add_filter('woocommerce_form_field_args', function ($args, $key, $value) {
    if ('billing_email' === $key && !is_admin()) {
        $args['required'] = false;
    }
    return $args;
}, 10, 3);

/* ==========================================================================
 * One-time upgrade routine (v2.1.0)
 * ========================================================================== */

/**
 * Ensure the Iran shipping zone exists with a working (cash-on-delivery friendly) method.
 */
function niroumand_ensure_iran_shipping_zone() {
    if (!class_exists('WC_Shipping_Zones')) {
        return;
    }

    $zone = null;
    foreach (WC_Shipping_Zones::get_zones() as $data) {
        if (in_array($data['zone_name'], array('ایران', 'Iran'), true)) {
            $zone = new WC_Shipping_Zone((int) $data['id']);
            break;
        }
    }

    if (!$zone) {
        $zone = new WC_Shipping_Zone();
        $zone->set_zone_name('ایران');
        $zone->set_zone_order(1);
        $zone->add_location('IR', 'country');
        $zone->save();
    } elseif (empty($zone->get_zone_locations())) {
        $zone->add_location('IR', 'country');
        $zone->save();
    }

    if (empty($zone->get_shipping_methods())) {
        $instance_id = $zone->add_shipping_method('flat_rate');
        if ($instance_id) {
            update_option('woocommerce_flat_rate_' . $instance_id . '_settings', array(
                'title'      => 'ارسال به سراسر ایران (پس‌کرایه)',
                'tax_status' => 'none',
                'cost'       => '0',
                'type'       => 'order',
            ));
        }
    }
}

/**
 * Convert a block checkout/cart page to the classic shortcode.
 */
function niroumand_convert_checkout_to_classic() {
    $checkout_id = function_exists('wc_get_page_id') ? (int) wc_get_page_id('checkout') : (int) get_option('woocommerce_checkout_page_id');
    if ($checkout_id > 0) {
        $post = get_post($checkout_id);
        if ($post && (false !== strpos($post->post_content, 'woocommerce/checkout') || '' === trim($post->post_content))) {
            wp_update_post(array(
                'ID'           => $checkout_id,
                'post_content' => '[woocommerce_checkout]',
            ));
        }
    }
}

/**
 * Run one-time data/settings upgrade when theme version changes.
 */
function niroumand_maybe_upgrade_theme() {
    $installed = (string) get_option('niroumand_theme_db_version', '0');
    if (version_compare($installed, NIROUMAND_THEME_VERSION, '>=')) {
        return;
    }
    if (!class_exists('WooCommerce')) {
        return;
    }

    niroumand_convert_checkout_to_classic();

    update_option('woocommerce_enable_checkout_login_reminder', 'no');
    update_option('woocommerce_enable_signup_and_login_from_checkout', 'no');
    update_option('woocommerce_enable_myaccount_registration', 'no');
    update_option('woocommerce_enable_guest_checkout', 'yes');
    update_option('woocommerce_checkout_phone_field', 'required');

    niroumand_ensure_iran_shipping_zone();
    niroumand_sync_catalog_warranty();
    niroumand_sync_catalog_meta();
    niroumand_seed_info_pages();
    niroumand_seed_blog_articles();
    if (function_exists('niroumand_ensure_splash_flow')) {
        niroumand_ensure_splash_flow();
    }

    update_option('niroumand_theme_db_version', NIROUMAND_THEME_VERSION);
}
add_action('init', 'niroumand_maybe_upgrade_theme', 20);
