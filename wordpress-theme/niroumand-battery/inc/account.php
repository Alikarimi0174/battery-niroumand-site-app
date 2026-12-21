<?php
/**
 * Customer account module:
 *  - Mobile OTP login (AJAX), guest order tracking and order-to-user linking
 *  - Dashboard orders count + badge fragment
 *  - Persian order statuses & order progress steps
 *  - Disabling WooCommerce "my-account" and wp-admin/wp-login for customers
 *
 * @package niroumand-battery
 */

if (!defined('ABSPATH')) {
    exit;
}

/* ==========================================================================
 * Phone helpers & dashboard URL
 * ========================================================================== */

/**
 * Normalize an Iranian mobile number to 09XXXXXXXXX (English digits) or return ''.
 */
function niroumand_normalize_phone($raw) {
    $raw = niroumand_en_digits((string) $raw);
    $raw = trim($raw);
    if ('' === $raw) {
        return '';
    }

    $has_plus = (strpos($raw, '+') === 0);
    $digits   = preg_replace('/\D+/', '', $raw);

    if ($has_plus && strpos($digits, '98') === 0) {
        $digits = '0' . substr($digits, 2);
    } elseif (strpos($digits, '0098') === 0) {
        $digits = '0' . substr($digits, 4);
    } elseif (strlen($digits) === 12 && strpos($digits, '98') === 0) {
        $digits = '0' . substr($digits, 2);
    } elseif (strlen($digits) === 10 && strpos($digits, '9') === 0) {
        $digits = '0' . $digits;
    }

    return preg_match('/^09\d{9}$/', $digits) ? $digits : '';
}

/**
 * Dashboard page URL.
 */
function niroumand_dashboard_url() {
    static $url = null;
    if (null === $url) {
        $page = get_page_by_path('dashboard');
        $url  = $page ? get_permalink($page) : home_url('/dashboard/');
    }
    return $url;
}

/**
 * Phone of the current visitor (logged-in user profile or guest session).
 */
function niroumand_current_phone() {
    if (is_user_logged_in()) {
        $phone = get_user_meta(get_current_user_id(), 'nb_phone', true);
        if (!$phone) {
            $phone = get_user_meta(get_current_user_id(), 'billing_phone', true);
        }
        $normalized = niroumand_normalize_phone($phone);
        if ($normalized) {
            return $normalized;
        }
    }
    if (function_exists('WC') && WC()->session) {
        $session_phone = niroumand_normalize_phone(WC()->session->get('nb_phone'));
        if ($session_phone) {
            return $session_phone;
        }
    }
    return '';
}

/* ==========================================================================
 * Order statuses (Persian labels) & progress steps
 * ========================================================================== */

/**
 * Persian label for a WooCommerce order status.
 */
function niroumand_order_status_label($status) {
    $status = preg_replace('/^wc-/', '', (string) $status);
    $labels = array(
        'pending'        => 'در انتظار پرداخت',
        'processing'     => 'در حال پردازش',
        'on-hold'        => 'در انتظار تایید',
        'completed'      => 'تکمیل و تحویل شده',
        'cancelled'      => 'لغو شده',
        'refunded'       => 'بازپرداخت شده',
        'failed'         => 'ناموفق',
        'checkout-draft' => 'پیش‌نویس',
    );
    if (isset($labels[$status])) {
        return $labels[$status];
    }
    if (function_exists('wc_get_order_status_name')) {
        $name = wc_get_order_status_name($status);
        if ($name && $name !== $status) {
            return $name;
        }
    }
    return 'در حال بررسی';
}

/**
 * CSS modifier for an order status badge.
 */
function niroumand_order_status_class($status) {
    $status = preg_replace('/^wc-/', '', (string) $status);
    $map    = array(
        'pending'        => 'pending',
        'on-hold'        => 'hold',
        'processing'     => 'processing',
        'completed'      => 'completed',
        'cancelled'      => 'cancelled',
        'refunded'       => 'refunded',
        'failed'         => 'failed',
        'checkout-draft' => 'pending',
    );
    return isset($map[$status]) ? $map[$status] : 'pending';
}

/**
 * Order progress steps for the dashboard stepper.
 *
 * @return array<int, array{label:string, state:string}> state: done|active|pending|failed
 */
function niroumand_order_steps($order) {
    $status = preg_replace('/^wc-/', '', $order->get_status());
    $labels = array('ثبت سفارش', 'تایید و پردازش', 'آماده‌سازی و ارسال', 'تحویل به مشتری');

    if ('completed' === $status) {
        $states = array('done', 'done', 'done', 'done');
    } elseif ('processing' === $status) {
        $states = array('done', 'done', 'active', 'pending');
    } elseif (in_array($status, array('pending', 'on-hold', 'checkout-draft'), true)) {
        $states = array('done', 'active', 'pending', 'pending');
        if ('pending' === $status || 'checkout-draft' === $status) {
            $labels[1] = 'در انتظار پرداخت';
        }
    } elseif (in_array($status, array('cancelled', 'failed', 'refunded'), true)) {
        $states = array('done', 'failed', 'pending', 'pending');
    } else {
        $states = array('done', 'active', 'pending', 'pending');
    }

    $steps = array();
    foreach ($labels as $i => $label) {
        $steps[] = array('label' => $label, 'state' => $states[$i]);
    }
    return $steps;
}

/* ==========================================================================
 * Customer lookup / creation / linking
 * ========================================================================== */

/**
 * Find a customer user by phone (nb_phone meta or nb_<phone> login).
 */
function niroumand_find_user_by_phone($phone) {
    $phone = niroumand_normalize_phone($phone);
    if (!$phone) {
        return null;
    }
    $users = get_users(array(
        'meta_key'   => 'nb_phone',
        'meta_value' => $phone,
        'number'     => 1,
        'fields'     => 'all',
    ));
    if (!empty($users)) {
        return $users[0];
    }
    $user = get_user_by('login', 'nb_' . $phone);
    return $user ? $user : null;
}

/**
 * Whether a user is a privileged store user (admin / shop manager / editor).
 */
function niroumand_is_privileged_user($user = null) {
    if (null === $user) {
        return current_user_can('edit_posts') || current_user_can('manage_options') || current_user_can('manage_woocommerce');
    }
    $uid = is_object($user) ? (int) $user->ID : (int) $user;
    return user_can($uid, 'edit_posts') || user_can($uid, 'manage_options') || user_can($uid, 'manage_woocommerce');
}

/**
 * Find or create a customer account for an OTP-verified phone number.
 *
 * @return int|WP_Error User ID.
 */
function niroumand_get_or_create_customer_by_phone($phone) {
    $phone = niroumand_normalize_phone($phone);
    if (!$phone) {
        return new WP_Error('nb_phone_invalid', 'شماره موبایل نامعتبر است.');
    }

    $user = niroumand_find_user_by_phone($phone);
    if ($user) {
        if (niroumand_is_privileged_user($user)) {
            return new WP_Error('nb_phone_privileged', 'این شماره متعلق به حساب مدیریتی است؛ ورود مشتری با آن فعال نیست.');
        }
        update_user_meta($user->ID, 'nb_phone', $phone);
        return (int) $user->ID;
    }

    $username = 'nb_' . $phone;
    $email    = 'nb.' . $phone . '@customers.niroumand.invalid';
    $suffix   = 1;
    while (email_exists($email) || username_exists($username)) {
        $username = 'nb_' . $phone . '_' . $suffix;
        $email    = 'nb.' . $phone . '.' . $suffix . '@customers.niroumand.invalid';
        $suffix++;
        if ($suffix > 20) {
            return new WP_Error('nb_user_conflict', 'ایجاد حساب کاربری ممکن نشد؛ لطفاً با پشتیبانی تماس بگیرید.');
        }
    }

    $role = wp_roles()->is_role('customer') ? 'customer' : 'subscriber';
    $uid  = wp_insert_user(array(
        'user_login'   => $username,
        'user_pass'    => wp_generate_password(32, true, true),
        'user_email'   => $email,
        'display_name' => 'مشتری ' . niroumand_fa_digits($phone),
        'role'         => $role,
    ));

    if (is_wp_error($uid)) {
        return $uid;
    }

    update_user_meta($uid, 'nb_phone', $phone);
    update_user_meta($uid, 'billing_phone', $phone);
    return (int) $uid;
}

/**
 * Find orders whose billing phone (or _nb_phone meta) matches the normalized phone.
 */
function niroumand_find_orders_by_phone($phone, $limit = 50) {
    $phone = niroumand_normalize_phone($phone);
    if (!$phone || !function_exists('wc_get_orders')) {
        return array();
    }

    $orders = wc_get_orders(array(
        'limit'   => 300,
        'orderby' => 'date',
        'order'   => 'DESC',
        'type'    => 'shop_order',
        'status'  => array('pending', 'processing', 'on-hold', 'completed', 'cancelled', 'refunded', 'failed'),
    ));

    $matched = array();
    foreach ($orders as $order) {
        $billing = niroumand_normalize_phone($order->get_billing_phone());
        $meta    = niroumand_normalize_phone($order->get_meta('_nb_phone'));
        if ($billing === $phone || $meta === $phone) {
            $matched[] = $order;
            if (count($matched) >= $limit) {
                break;
            }
        }
    }
    return $matched;
}

/**
 * Link guest orders that match the verified phone to the customer account.
 */
function niroumand_link_orders_to_user($user_id, $phone) {
    $user_id = (int) $user_id;
    $phone   = niroumand_normalize_phone($phone);
    if (!$user_id || !$phone) {
        return;
    }
    update_user_meta($user_id, 'nb_phone', $phone);
    if (!get_user_meta($user_id, 'billing_phone', true)) {
        update_user_meta($user_id, 'billing_phone', $phone);
    }

    foreach (niroumand_find_orders_by_phone($phone, 100) as $order) {
        $changed = false;
        if (!$order->get_customer_id()) {
            $order->set_customer_id($user_id);
            $changed = true;
        }
        if ($order->get_meta('_nb_phone') !== $phone) {
            $order->update_meta_data('_nb_phone', $phone);
            $changed = true;
        }
        if ($changed) {
            $order->save();
        }
    }
}

/* ==========================================================================
 * Visitor order binding (after checkout) & dashboard queries
 * ========================================================================== */

/**
 * Bind a freshly placed order to the visitor's session and (if any) account.
 */
function niroumand_bind_order_to_visitor($order_id, $posted_data = array()) {
    $order = wc_get_order($order_id);
    if (!$order instanceof WC_Order) {
        return;
    }

    $phone = $order->get_billing_phone();
    if (!$phone && !empty($posted_data['billing_phone'])) {
        $phone = $posted_data['billing_phone'];
    }
    $phone = niroumand_normalize_phone($phone);
    if (!$phone) {
        return;
    }

    $changed = false;
    if ($order->get_meta('_nb_phone') !== $phone) {
        $order->update_meta_data('_nb_phone', $phone);
        $changed = true;
    }

    $user = niroumand_find_user_by_phone($phone);
    if ($user && !niroumand_is_privileged_user($user) && !$order->get_customer_id()) {
        $order->set_customer_id((int) $user->ID);
        $changed = true;
    }
    if ($changed) {
        $order->save();
    }

    if (function_exists('WC') && WC()->session) {
        WC()->session->set('nb_phone', $phone);
        $ids = WC()->session->get('nb_guest_orders');
        $ids = is_array($ids) ? array_map('intval', $ids) : array();
        if (!in_array((int) $order_id, $ids, true)) {
            $ids[] = (int) $order_id;
        }
        WC()->session->set('nb_guest_orders', array_slice($ids, -50));
    }
}
add_action('woocommerce_checkout_order_processed', 'niroumand_bind_order_to_visitor', 20, 1);
add_action('woocommerce_store_api_checkout_order_processed', function ($order) {
    if ($order instanceof WC_Order) {
        niroumand_bind_order_to_visitor($order->get_id());
    }
}, 20, 1);

/**
 * Orders visible on the dashboard for the current visitor (account + session phone).
 *
 * @return WC_Order[]
 */
function niroumand_get_dashboard_orders($limit = 20) {
    if (!function_exists('wc_get_orders')) {
        return array();
    }

    $by_id = array();

    if (is_user_logged_in()) {
        $user_orders = wc_get_orders(array(
            'customer' => get_current_user_id(),
            'limit'    => $limit,
            'orderby'  => 'date',
            'order'    => 'DESC',
        ));
        foreach ($user_orders as $order) {
            $by_id[$order->get_id()] = $order;
        }
    }

    $phone = niroumand_current_phone();
    if ($phone) {
        foreach (niroumand_find_orders_by_phone($phone, $limit) as $order) {
            $by_id[$order->get_id()] = $order;
        }
    }

    if (function_exists('WC') && WC()->session) {
        $ids = WC()->session->get('nb_guest_orders');
        if (is_array($ids)) {
            foreach ($ids as $oid) {
                $oid = (int) $oid;
                if ($oid && !isset($by_id[$oid])) {
                    $order = wc_get_order($oid);
                    if ($order) {
                        $by_id[$oid] = $order;
                    }
                }
            }
        }
    }

    uasort($by_id, function ($a, $b) {
        $ta = $a->get_date_created() ? $a->get_date_created()->getTimestamp() : 0;
        $tb = $b->get_date_created() ? $b->get_date_created()->getTimestamp() : 0;
        return $tb <=> $ta;
    });

    return array_slice(array_values($by_id), 0, $limit);
}

/**
 * Number of orders shown as the dashboard badge.
 */
function niroumand_get_dashboard_order_count() {
    static $count = null;
    if (null === $count) {
        $count = count(niroumand_get_dashboard_orders(100));
    }
    return $count;
}

/**
 * HTML for the dashboard order-count badge (used in header, nav, mobile menu and fragments).
 */
function niroumand_get_dash_badge_html($extra_class = '') {
    $count  = niroumand_get_dashboard_order_count();
    $hidden = $count > 0 ? '' : ' hidden';
    $text   = $count > 99 ? '۹۹+' : niroumand_fa_digits($count);
    $class  = 'pb-dash-badge' . ($extra_class ? ' ' . $extra_class : '');
    return '<span class="' . esc_attr($class) . '" data-dash-count data-count="' . esc_attr($count) . '"' . $hidden . '>' . esc_html($text) . '</span>';
}

/* ==========================================================================
 * OTP login (AJAX)
 * ========================================================================== */

add_action('wp_ajax_nopriv_niroumand_send_otp', 'niroumand_ajax_send_otp');
add_action('wp_ajax_niroumand_send_otp', 'niroumand_ajax_send_otp');

function niroumand_ajax_send_otp() {
    check_ajax_referer('niroumand_otp', 'nonce');

    $raw   = isset($_POST['phone']) ? sanitize_text_field(wp_unslash($_POST['phone'])) : '';
    $phone = niroumand_normalize_phone($raw);
    if (!$phone) {
        wp_send_json_error(array('message' => 'شماره موبایل معتبر ۱۱ رقمی وارد کنید (مثلاً ۰۹۱۲۳۴۵۶۷۸۹).'), 400);
    }

    $hash     = md5($phone);
    $cooldown = get_transient('nb_otp_cd_' . $hash);
    if ($cooldown) {
        wp_send_json_error(array(
            'message' => 'کد قبلی به تازگی ارسال شده است؛ لطفاً ' . niroumand_fa_digits((int) $cooldown) . ' ثانیه دیگر دوباره تلاش کنید.',
        ), 429);
    }

    $ip     = isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : '0';
    $ip_key = 'nb_otp_ip_' . md5($ip);
    $count  = (int) get_transient($ip_key);
    if ($count >= 30) {
        wp_send_json_error(array('message' => 'تعداد درخواست‌ها بیش از حد مجاز است؛ لطفاً کمی بعد دوباره تلاش کنید.'), 429);
    }
    set_transient($ip_key, $count + 1, HOUR_IN_SECONDS);

    $code = (string) random_int(100000, 999999);
    $ttl  = 180;
    set_transient('nb_otp_cd_' . $hash, 60, 60);
    set_transient('nb_otp_' . $hash, array(
        'code'     => $code,
        'attempts' => 0,
        'phone'    => $phone,
    ), $ttl);

    $result = niroumand_sms_send($phone, niroumand_sms_otp_message($code, $ttl), 'login_otp');
    if (is_wp_error($result)) {
        delete_transient('nb_otp_' . $hash);
        delete_transient('nb_otp_cd_' . $hash);
        wp_send_json_error(array('message' => 'ارسال پیامک با خطا مواجه شد: ' . $result->get_error_message()), 500);
    }

    $settings = niroumand_sms_get_settings();
    $simulated = !empty($result['simulated']);
    $message   = 'کد تایید به شماره ' . niroumand_fa_digits($phone) . ' پیامک شد.';
    if ($simulated) {
        $message .= ' (حالت آزمایشی: پیامک واقعی ارسال نشد.)';
    }

    $payload = array(
        'message'   => $message,
        'expires'   => $ttl,
        'simulated' => $simulated,
    );
    if ($simulated && '1' === (string) $settings['expose_dev_code']) {
        $payload['dev_code'] = $code;
    }
    wp_send_json_success($payload);
}

add_action('wp_ajax_nopriv_niroumand_verify_otp', 'niroumand_ajax_verify_otp');
add_action('wp_ajax_niroumand_verify_otp', 'niroumand_ajax_verify_otp');

function niroumand_ajax_verify_otp() {
    check_ajax_referer('niroumand_otp', 'nonce');

    $phone = isset($_POST['phone']) ? niroumand_normalize_phone(sanitize_text_field(wp_unslash($_POST['phone']))) : '';
    $code  = isset($_POST['code']) ? preg_replace('/\D/', '', niroumand_en_digits(sanitize_text_field(wp_unslash($_POST['code'])))) : '';

    if (!$phone || strlen($code) !== 6) {
        wp_send_json_error(array('message' => 'شماره موبایل یا کد تایید معتبر نیست.'), 400);
    }

    $hash   = md5($phone);
    $record = get_transient('nb_otp_' . $hash);
    if (!is_array($record) || empty($record['code'])) {
        wp_send_json_error(array('message' => 'کد تایید منقضی شده است؛ لطفاً دوباره کد بگیرید.'), 400);
    }
    if ((int) $record['attempts'] >= 5) {
        delete_transient('nb_otp_' . $hash);
        wp_send_json_error(array('message' => 'تعداد تلاش‌های ناموفق بیش از حد مجاز است؛ لطفاً کد جدید دریافت کنید.'), 429);
    }
    if (!hash_equals((string) $record['code'], $code)) {
        $record['attempts'] = (int) $record['attempts'] + 1;
        set_transient('nb_otp_' . $hash, $record, 180);
        wp_send_json_error(array('message' => 'کد تایید وارد شده صحیح نیست. دوباره بررسی کنید.'), 400);
    }

    delete_transient('nb_otp_' . $hash);
    delete_transient('nb_otp_cd_' . $hash);

    $user_id = niroumand_get_or_create_customer_by_phone($phone);
    if (is_wp_error($user_id)) {
        wp_send_json_error(array('message' => $user_id->get_error_message()), 403);
    }

    niroumand_link_orders_to_user($user_id, $phone);

    $user = get_user_by('id', $user_id);
    if (!$user) {
        wp_send_json_error(array('message' => 'حساب کاربری یافت نشد.'), 500);
    }

    wp_set_current_user($user_id);
    wp_set_auth_cookie($user_id, true, is_ssl());
    do_action('wp_login', $user->user_login, $user);

    if (function_exists('WC') && WC()->session) {
        WC()->session->set('nb_phone', $phone);
    }

    wp_send_json_success(array(
        'message'   => 'ورود موفق بود؛ در حال انتقال به داشبورد...',
        'redirect'  => add_query_arg('login', 'success', niroumand_dashboard_url()),
        'dashCount' => niroumand_get_dashboard_order_count(),
    ));
}

/* ==========================================================================
 * Logout (theme endpoint — wp-login.php is disabled for customers)
 * ========================================================================== */

add_action('template_redirect', 'niroumand_handle_customer_logout', 1);
function niroumand_handle_customer_logout() {
    if (!isset($_GET['nb_logout']) || '1' !== (string) $_GET['nb_logout']) {
        return;
    }
    $nonce = isset($_GET['_wpnonce']) ? sanitize_text_field(wp_unslash($_GET['_wpnonce'])) : '';
    if (!wp_verify_nonce($nonce, 'nb_logout')) {
        wp_safe_redirect(niroumand_dashboard_url());
        exit;
    }
    if (is_user_logged_in()) {
        wp_logout();
    }
    if (function_exists('WC') && WC()->session) {
        WC()->session->set('nb_phone', null);
        WC()->session->set('nb_guest_orders', null);
    }
    wp_safe_redirect(add_query_arg('logged_out', '1', niroumand_dashboard_url()));
    exit;
}

/* ==========================================================================
 * Disable WooCommerce "my-account" and wp-admin / wp-login for customers
 * ========================================================================== */

add_action('template_redirect', 'niroumand_redirect_account_page_to_dashboard', 5);
function niroumand_redirect_account_page_to_dashboard() {
    if (is_admin()) {
        return;
    }
    $account_id = (int) get_option('woocommerce_myaccount_page_id');
    $is_account = ($account_id && is_page($account_id))
        || is_page('my-account')
        || (function_exists('is_account_page') && is_account_page());
    if ($is_account && !is_page('dashboard')) {
        wp_safe_redirect(niroumand_dashboard_url(), 302);
        exit;
    }
}

add_action('admin_init', function () {
    if (wp_doing_ajax() || (defined('DOING_AJAX') && DOING_AJAX)) {
        return;
    }
    if (!is_user_logged_in() || niroumand_is_privileged_user()) {
        return;
    }
    wp_safe_redirect(niroumand_dashboard_url(), 302);
    exit;
}, 1);

add_action('login_init', function () {
    if (is_user_logged_in() && !niroumand_is_privileged_user()) {
        wp_safe_redirect(niroumand_dashboard_url(), 302);
        exit;
    }
});

add_filter('show_admin_bar', function ($show) {
    if (is_user_logged_in() && !niroumand_is_privileged_user()) {
        return false;
    }
    return $show;
});
