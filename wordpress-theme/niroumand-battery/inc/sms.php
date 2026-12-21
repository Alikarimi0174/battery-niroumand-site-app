<?php
/**
 * SMS module — OTP login SMS, order status notifications, admin settings & log.
 *
 * Supported providers: Kavenegar, SMS.ir, Melipayamak, FarazSMS (IPPanel).
 * When no API key is saved (or "simulation" is on) messages are only stored in
 * the admin-visible log, so the store never sends anything by accident.
 *
 * @package niroumand-battery
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Default SMS settings.
 */
function niroumand_sms_default_settings() {
    return array(
        'enabled'         => '1',
        'provider'        => 'kavenegar',
        'api_key'         => '',
        'username'        => '',
        'sender'          => '',
        'simulate'        => '1',
        'expose_dev_code' => '0',
        'order_template'  => 'باتری نیرومند | سفارش {order_id} ({name}) به وضعیت «{status}» به‌روزرسانی شد. مبلغ: {total} ریال. پیگیری سفارش: {dashboard_url}',
    );
}

/**
 * Saved SMS settings merged with defaults.
 */
function niroumand_sms_get_settings() {
    $saved = get_option('niroumand_sms_settings', array());
    return array_merge(niroumand_sms_default_settings(), is_array($saved) ? $saved : array());
}

/**
 * Whether messages are simulated (logged only, not actually delivered).
 */
function niroumand_sms_is_simulated($settings = null) {
    if (!is_array($settings)) {
        $settings = niroumand_sms_get_settings();
    }
    return ('1' === (string) $settings['simulate']) || ('' === trim((string) $settings['api_key']));
}

/**
 * Allowed providers.
 */
function niroumand_sms_providers() {
    return array(
        'kavenegar'  => 'کاوه‌نگار (Kavenegar)',
        'smsir'      => 'اس‌ام‌اس دات آی‌آر (SMS.ir)',
        'melipayamak'=> 'ملی‌پیامک (Melipayamak)',
        'farazsms'   => 'فراز اس‌ام‌اس / IPPanel',
    );
}

/**
 * Record a message in the admin-visible SMS log (last 60 entries).
 */
function niroumand_sms_log($phone, $message, $status, $context = 'general', $provider = '', $note = '') {
    $log = get_option('niroumand_sms_log', array());
    if (!is_array($log)) {
        $log = array();
    }
    $log[] = array(
        'time'     => time(),
        'phone'    => (string) $phone,
        'message'  => (string) $message,
        'status'   => (string) $status,
        'context'  => (string) $context,
        'provider' => (string) $provider,
        'note'     => (string) $note,
    );
    if (count($log) > 60) {
        $log = array_slice($log, -60);
    }
    update_option('niroumand_sms_log', $log, false);
}

/**
 * Send one SMS through the configured provider.
 *
 * @return array|WP_Error Array with ['success' => bool, 'simulated' => bool] on success, WP_Error on failure.
 */
function niroumand_sms_send($phone, $message, $context = 'general') {
    $phone   = niroumand_normalize_phone($phone);
    $message = trim((string) $message);

    if (!$phone) {
        return new WP_Error('nb_sms_phone', 'شماره موبایل نامعتبر است.');
    }
    if ('' === $message) {
        return new WP_Error('nb_sms_empty', 'متن پیامک خالی است.');
    }

    $settings = niroumand_sms_get_settings();
    if ('1' !== (string) $settings['enabled']) {
        niroumand_sms_log($phone, $message, 'disabled', $context, $settings['provider'], 'ارسال پیامک در تنظیمات غیرفعال است.');
        return new WP_Error('nb_sms_disabled', 'ارسال پیامک غیرفعال است.');
    }

    if (niroumand_sms_is_simulated($settings)) {
        niroumand_sms_log($phone, $message, 'simulated', $context, $settings['provider'], 'حالت آزمایشی/بدون کلید API — پیامک واقعی ارسال نشد.');
        return array('success' => true, 'simulated' => true);
    }

    // Allow custom integrations to short-circuit dispatch.
    $pre = apply_filters('niroumand_sms_pre_send', null, $phone, $message, $context, $settings);
    $result = (null !== $pre) ? $pre : niroumand_sms_dispatch($settings['provider'], $phone, $message, $settings);

    if (is_wp_error($result)) {
        niroumand_sms_log($phone, $message, 'failed', $context, $settings['provider'], $result->get_error_message());
        return $result;
    }

    $ok = !empty($result['success']);
    niroumand_sms_log(
        $phone,
        $message,
        $ok ? 'sent' : 'failed',
        $context,
        $settings['provider'],
        isset($result['note']) ? (string) $result['note'] : ''
    );
    return $result;
}

/**
 * Provider HTTP dispatch.
 */
function niroumand_sms_dispatch($provider, $phone, $message, $settings) {
    $api_key  = trim((string) $settings['api_key']);
    $sender   = trim((string) $settings['sender']);
    $username = trim((string) $settings['username']);
    $http     = null;

    if ('kavenegar' === $provider) {
        $url  = 'https://api.kavenegar.com/v1/' . rawurlencode($api_key) . '/sms/send.json';
        $body = array('receptor' => $phone, 'message' => $message);
        if ('' !== $sender) {
            $body['sender'] = $sender;
        }
        $http = wp_remote_post($url, array('timeout' => 15, 'body' => $body));
    } elseif ('smsir' === $provider) {
        $http = wp_remote_post('https://api.sms.ir/v1/send', array(
            'timeout' => 15,
            'headers' => array(
                'X-API-KEY'    => $api_key,
                'Content-Type' => 'application/json',
                'Accept'       => 'application/json',
            ),
            'body' => wp_json_encode(array(
                'lineNumber'  => $sender,
                'messageText' => $message,
                'mobiles'     => array($phone),
            )),
        ));
    } elseif ('melipayamak' === $provider) {
        $http = wp_remote_post('https://console.melipayamak.com/api/send/simple/' . rawurlencode($api_key), array(
            'timeout' => 15,
            'headers' => array('Content-Type' => 'application/json'),
            'body'    => wp_json_encode(array('from' => $sender, 'to' => $phone, 'text' => $message)),
        ));
    } elseif ('farazsms' === $provider) {
        $http = wp_remote_post('https://ippanel.com/api/select', array(
            'timeout' => 15,
            'headers' => array('Content-Type' => 'application/json'),
            'body'    => wp_json_encode(array(
                'op'      => 'send',
                'uname'   => $username,
                'pass'    => $api_key,
                'from'    => $sender,
                'message' => $message,
                'to'      => array($phone),
            )),
        ));
    } else {
        return new WP_Error('nb_sms_provider', 'ارائه‌دهنده پیامک انتخاب‌شده پشتیبانی نمی‌شود.');
    }

    if (is_wp_error($http)) {
        return new WP_Error('nb_sms_http', 'خطای ارتباط با سرویس پیامک: ' . $http->get_error_message());
    }

    $code = (int) wp_remote_retrieve_response_code($http);
    $raw  = (string) wp_remote_retrieve_body($http);
    $json = json_decode($raw, true);
    $ok   = ($code >= 200 && $code < 300);
    $note = 'HTTP ' . $code;

    if ('kavenegar' === $provider) {
        if (is_array($json) && isset($json['return']['status'])) {
            $ok = ((int) $json['return']['status'] === 200);
            $note .= ' / ' . (isset($json['return']['message']) ? $json['return']['message'] : '');
        } elseif ($ok) {
            $ok = false;
        }
    } elseif ('smsir' === $provider) {
        if (is_array($json) && array_key_exists('status', $json)) {
            $ok = ((int) $json['status'] === 1);
            $note .= ' / ' . (isset($json['message']) ? $json['message'] : '');
        }
    } elseif ('melipayamak' === $provider) {
        if (is_array($json) && isset($json['status'])) {
            $ok = ($json['status'] === 'OK' || is_numeric($json['status']));
            $note .= ' / ' . (string) $json['status'];
        }
    } elseif ('farazsms' === $provider) {
        if (is_array($json)) {
            if (isset($json['status']) && in_array(strtolower((string) $json['status']), array('error', 'failed', 'fail'), true)) {
                $ok = false;
            }
            if (isset($json['code']) && (int) $json['code'] !== 200 && (int) $json['code'] !== 0 && (int) $json['code'] !== 1) {
                $ok = false;
            }
            $note .= ' / ' . wp_json_encode($json);
        }
    }

    if (!$ok && '' === $note) {
        $note = 'HTTP ' . $code;
    }

    return array(
        'success' => $ok,
        'note'    => mb_substr($note, 0, 240),
        'http'    => $code,
    );
}

/**
 * OTP message body.
 */
function niroumand_sms_otp_message($code, $ttl_seconds = 180) {
    $minutes = max(1, (int) round($ttl_seconds / 60));
    return 'کد ورود شما به باتری نیرومند: ' . $code . ' — اعتبار ' . niroumand_fa_digits($minutes) . ' دقیقه. این کد را در اختیار دیگران قرار ندهید.';
}

/**
 * Build the customer order-status SMS from the saved template.
 */
function niroumand_sms_order_message($order, $status_label) {
    $settings = niroumand_sms_get_settings();
    $template = trim((string) $settings['order_template']);
    if ('' === $template) {
        $template = niroumand_sms_default_settings()['order_template'];
    }

    $name = trim($order->get_billing_first_name() . ' ' . $order->get_billing_last_name());
    if ('' === $name) {
        $name = 'مشتری';
    }

    $replace = array(
        '{order_id}'      => niroumand_fa_digits($order->get_order_number()),
        '{name}'          => $name,
        '{status}'        => $status_label,
        '{total}'         => niroumand_fa_digits(number_format((float) $order->get_total())),
        '{site}'          => wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES),
        '{dashboard_url}' => niroumand_dashboard_url(),
    );

    return strtr($template, $replace);
}

/**
 * Send one status SMS per order/status combination (persisted in order meta).
 */
function niroumand_maybe_send_order_status_sms($order, $status = '') {
    if (!$order instanceof WC_Order) {
        return false;
    }
    $status = $status ? preg_replace('/^wc-/', '', (string) $status) : $order->get_status();
    if ('' === $status || 'checkout-draft' === $status) {
        return false;
    }

    $phone = niroumand_normalize_phone($order->get_billing_phone() ?: $order->get_meta('_nb_phone'));
    if (!$phone) {
        return false;
    }

    $sent = $order->get_meta('_nb_sms_statuses');
    $sent = is_array($sent) ? $sent : array();
    if (in_array($status, $sent, true)) {
        return false;
    }

    $result = niroumand_sms_send(
        $phone,
        niroumand_sms_order_message($order, niroumand_order_status_label($status)),
        'order_status:' . $status
    );

    if (!is_wp_error($result) && !empty($result['success'])) {
        $sent[] = $status;
        $order->update_meta_data('_nb_sms_statuses', array_values(array_unique($sent)));
        $order->save();
        return true;
    }
    return false;
}

/**
 * Notify the customer whenever an order status changes.
 */
add_action('woocommerce_order_status_changed', function ($order_id, $old_status, $new_status, $order) {
    if (!$order instanceof WC_Order) {
        $order = wc_get_order($order_id);
    }
    if ($order) {
        niroumand_maybe_send_order_status_sms($order, $new_status);
    }
}, 20, 4);

/**
 * Fallback notification for orders that never change status right after checkout.
 */
add_action('niroumand_sms_after_checkout_event', function ($order_id) {
    $order = wc_get_order($order_id);
    if ($order) {
        niroumand_maybe_send_order_status_sms($order, $order->get_status());
    }
});

add_action('woocommerce_checkout_order_processed', function ($order_id) {
    $order_id = (int) $order_id;
    if ($order_id && !wp_next_scheduled('niroumand_sms_after_checkout_event', array($order_id))) {
        wp_schedule_single_event(time() + 60, 'niroumand_sms_after_checkout_event', array($order_id));
    }
}, 40, 1);

/* ==========================================================================
 * Admin settings page (submenu under "باتری نیرومند")
 * ========================================================================== */

add_action('admin_menu', function () {
    add_submenu_page(
        'niroumand-setup',
        'تنظیمات پیامک و ورود مشتری',
        'پیامک و ورود مشتری',
        'manage_options',
        'niroumand-sms',
        'niroumand_render_sms_admin_page'
    );
}, 11);

/**
 * Save settings.
 */
add_action('admin_post_niroumand_save_sms_settings', function () {
    if (!current_user_can('manage_options')) {
        wp_die(esc_html__('دسترسی غیرمجاز.', 'niroumand-battery'));
    }
    check_admin_referer('niroumand_sms_save', 'niroumand_sms_nonce');

    $old       = niroumand_sms_get_settings();
    $providers = niroumand_sms_providers();

    $provider = isset($_POST['provider']) ? sanitize_key(wp_unslash($_POST['provider'])) : 'kavenegar';
    if (!isset($providers[$provider])) {
        $provider = 'kavenegar';
    }

    $api_key = isset($_POST['api_key']) ? trim(sanitize_text_field(wp_unslash($_POST['api_key']))) : '';
    if ('' === $api_key) {
        $api_key = !empty($_POST['clear_api_key']) ? '' : (string) $old['api_key'];
    }

    $template = isset($_POST['order_template']) ? sanitize_textarea_field(wp_unslash($_POST['order_template'])) : '';
    if ('' === trim($template)) {
        $template = niroumand_sms_default_settings()['order_template'];
    }

    $new = array(
        'enabled'         => isset($_POST['enabled']) ? '1' : '0',
        'provider'        => $provider,
        'api_key'         => $api_key,
        'username'        => isset($_POST['username']) ? sanitize_text_field(wp_unslash($_POST['username'])) : '',
        'sender'          => isset($_POST['sender']) ? sanitize_text_field(wp_unslash($_POST['sender'])) : '',
        'simulate'        => isset($_POST['simulate']) ? '1' : '0',
        'expose_dev_code' => isset($_POST['expose_dev_code']) ? '1' : '0',
        'order_template'  => $template,
    );

    update_option('niroumand_sms_settings', $new, false);
    wp_safe_redirect(add_query_arg(array('page' => 'niroumand-sms', 'updated' => '1'), admin_url('admin.php')));
    exit;
});

/**
 * Send a test SMS from the settings page.
 */
add_action('admin_post_niroumand_sms_test', function () {
    if (!current_user_can('manage_options')) {
        wp_die(esc_html__('دسترسی غیرمجاز.', 'niroumand-battery'));
    }
    check_admin_referer('niroumand_sms_test', 'niroumand_sms_test_nonce');

    $phone = isset($_POST['test_phone']) ? sanitize_text_field(wp_unslash($_POST['test_phone'])) : '';
    $result = niroumand_sms_send($phone, 'پیامک آزمایشی باتری نیرومند — اتصال سرویس پیامک برقرار است.', 'test');

    if (is_wp_error($result)) {
        set_transient('nb_sms_test_msg_' . get_current_user_id(), 'ناموفق: ' . $result->get_error_message(), 60);
    } elseif (!empty($result['simulated'])) {
        set_transient('nb_sms_test_msg_' . get_current_user_id(), 'حالت آزمایشی فعال است؛ پیامک در گزارش زیر ثبت شد و ارسال واقعی انجام نشد.', 60);
    } else {
        set_transient('nb_sms_test_msg_' . get_current_user_id(), 'پیامک آزمایشی با موفقیت به سرویس تحویل داده شد.', 60);
    }

    wp_safe_redirect(add_query_arg(array('page' => 'niroumand-sms', 'tested' => '1'), admin_url('admin.php')));
    exit;
});

/**
 * Render the SMS settings page.
 */
function niroumand_render_sms_admin_page() {
    if (!current_user_can('manage_options')) {
        wp_die(esc_html__('دسترسی غیرمجاز.', 'niroumand-battery'));
    }
    $settings  = niroumand_sms_get_settings();
    $providers = niroumand_sms_providers();
    $simulated = niroumand_sms_is_simulated($settings);
    $test_msg  = get_transient('nb_sms_test_msg_' . get_current_user_id());
    if ($test_msg) {
        delete_transient('nb_sms_test_msg_' . get_current_user_id());
    }
    $log = get_option('niroumand_sms_log', array());
    $log = is_array($log) ? array_reverse($log) : array();
    $status_labels = array(
        'sent'      => 'ارسال شد',
        'simulated' => 'شبیه‌سازی/ثبت در گزارش',
        'failed'    => 'ناموفق',
        'disabled'  => 'غیرفعال',
    );
    ?>
    <div class="wrap" dir="rtl" style="max-width: 980px;">
        <h1>تنظیمات پیامک و ورود مشتری</h1>
        <p>این بخش برای ارسال کد ورود یک‌بارمصرف (OTP) و پیامک‌های وضعیت سفارش استفاده می‌شود. تا زمانی که کلید API معتبر وارد نشود یا گزینه «حالت آزمایشی» فعال باشد، پیامک‌ها فقط در گزارش پایین ثبت می‌شوند.</p>

        <?php if ($simulated) : ?>
            <div class="notice notice-warning"><p><strong>حالت فعلی: آزمایشی / بدون ارسال واقعی.</strong> برای فعال‌سازی ارسال واقعی، کلید API ارائه‌دهنده را وارد کرده و تیک «حالت آزمایشی» را بردارید.</p></div>
        <?php else : ?>
            <div class="notice notice-success"><p><strong>ارسال واقعی پیامک فعال است.</strong> ارائه‌دهنده: <?php echo esc_html($providers[$settings['provider']] ?? $settings['provider']); ?></p></div>
        <?php endif; ?>

        <?php if (!empty($_GET['updated'])) : ?>
            <div class="notice notice-success is-dismissible"><p>تنظیمات پیامک ذخیره شد.</p></div>
        <?php endif; ?>
        <?php if ($test_msg) : ?>
            <div class="notice notice-info is-dismissible"><p><?php echo esc_html($test_msg); ?></p></div>
        <?php endif; ?>

        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" style="margin-top:16px;">
            <input type="hidden" name="action" value="niroumand_save_sms_settings">
            <?php wp_nonce_field('niroumand_sms_save', 'niroumand_sms_nonce'); ?>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row">وضعیت ماژول پیامک</th>
                    <td><label><input type="checkbox" name="enabled" value="1" <?php checked($settings['enabled'], '1'); ?>> فعال باشد (OTP ورود و پیامک وضعیت سفارش)</label></td>
                </tr>
                <tr>
                    <th scope="row"><label for="nb-sms-provider">ارائه‌دهنده پیامک</label></th>
                    <td>
                        <select id="nb-sms-provider" name="provider">
                            <?php foreach ($providers as $key => $label) : ?>
                                <option value="<?php echo esc_attr($key); ?>" <?php selected($settings['provider'], $key); ?>><?php echo esc_html($label); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <p class="description">آدرس سرویس‌ها: کاوه‌نگار <code>api.kavenegar.com</code>، SMS.ir <code>api.sms.ir</code>، ملی‌پیامک <code>console.melipayamak.com</code>، فراز اس‌ام‌اس <code>ippanel.com</code>.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="nb-sms-api-key">کلید API / رمز سرویس</label></th>
                    <td>
                        <input id="nb-sms-api-key" type="password" name="api_key" value="" autocomplete="new-password" class="regular-text" placeholder="<?php echo $settings['api_key'] !== '' ? 'ذخیره شده — برای تغییر مقدار جدید وارد کنید' : 'کلید API را وارد کنید'; ?>">
                        <?php if ($settings['api_key'] !== '') : ?>
                            <label style="display:block;margin-top:6px;"><input type="checkbox" name="clear_api_key" value="1"> حذف کلید ذخیره‌شده</label>
                        <?php endif; ?>
                        <p class="description">برای کاوه‌نگار کلید API، برای SMS.ir کلید X-API-KEY، برای ملی‌پیامک کلید API و برای فراز اس‌ام‌اس رمز عبور پنل را وارد کنید.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="nb-sms-username">نام کاربری (فقط فراز اس‌ام‌اس)</label></th>
                    <td><input id="nb-sms-username" type="text" name="username" value="<?php echo esc_attr($settings['username']); ?>" class="regular-text" autocomplete="off"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="nb-sms-sender">شماره خط ارسال</label></th>
                    <td>
                        <input id="nb-sms-sender" type="text" name="sender" value="<?php echo esc_attr($settings['sender']); ?>" class="regular-text" dir="ltr" placeholder="مثلاً 3000xxxx یا 1000xxxx">
                        <p class="description">در کاوه‌نگار اختیاری است؛ در SMS.ir و ملی‌پیامک و فراز اس‌ام‌اس شماره خط ارسال است.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">حالت آزمایشی</th>
                    <td>
                        <label><input type="checkbox" name="simulate" value="1" <?php checked($settings['simulate'], '1'); ?>> فعال (پیامک‌ها فقط در گزارش ثبت شوند و ارسال واقعی انجام نشود)</label>
                    </td>
                </tr>
                <tr>
                    <th scope="row">نمایش کد تایید در پاسخ (فقط محیط آزمایشی)</th>
                    <td>
                        <label><input type="checkbox" name="expose_dev_code" value="1" <?php checked($settings['expose_dev_code'], '1'); ?>> کد OTP در پاسخ درخواست مرورگر برگردانده شود — <strong>در سایت اصلی این گزینه را فعال نکنید.</strong></label>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="nb-sms-order-template">قالب پیامک وضعیت سفارش</label></th>
                    <td>
                        <textarea id="nb-sms-order-template" name="order_template" rows="3" class="large-text"><?php echo esc_textarea($settings['order_template']); ?></textarea>
                        <p class="description">متغیرها: <code>{order_id}</code> شماره سفارش، <code>{name}</code> نام مشتری، <code>{status}</code> وضعیت فارسی سفارش، <code>{total}</code> مبلغ کل (ریال)، <code>{site}</code> نام سایت، <code>{dashboard_url}</code> نشانی داشبورد.</p>
                    </td>
                </tr>
            </table>
            <p><button type="submit" class="button button-primary button-hero">ذخیره تنظیمات پیامک</button></p>
        </form>

        <hr>

        <h2>ارسال پیامک آزمایشی</h2>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
            <input type="hidden" name="action" value="niroumand_sms_test">
            <?php wp_nonce_field('niroumand_sms_test', 'niroumand_sms_test_nonce'); ?>
            <input type="tel" name="test_phone" class="regular-text" dir="ltr" placeholder="09123456789" required>
            <button type="submit" class="button">ارسال پیامک آزمایشی</button>
        </form>

        <h2 style="margin-top:26px;">گزارش آخرین پیامک‌ها</h2>
        <?php if (empty($log)) : ?>
            <p>هنوز پیامکی ارسال یا ثبت نشده است.</p>
        <?php else : ?>
            <table class="widefat striped" style="max-width:100%;">
                <thead>
                    <tr>
                        <th>زمان</th>
                        <th>گیرنده</th>
                        <th>عنوان</th>
                        <th>وضعیت</th>
                        <th>متن پیامک</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (array_slice($log, 0, 20) as $entry) : ?>
                        <tr>
                            <td><?php echo esc_html(wp_date('Y/m/d H:i', (int) $entry['time'])); ?></td>
                            <td dir="ltr"><?php echo esc_html($entry['phone']); ?></td>
                            <td><?php echo esc_html($entry['context']); ?></td>
                            <td><?php echo esc_html($status_labels[$entry['status']] ?? $entry['status']); ?></td>
                            <td style="max-width:420px;"><?php echo esc_html($entry['message']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
    <?php
}
