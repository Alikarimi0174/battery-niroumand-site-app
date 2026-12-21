<?php
/**
 * Customer Dashboard Panel:
 *  - Logged-in customers / guests (session phone) / OTP mobile login
 *  - Orders list with Persian status badge and 4-step progress tracker
 *  - Store manager overview (stats + latest orders) without WordPress admin shortcuts
 *
 * @package niroumand-battery
 */
if (!defined('ABSPATH')) {
    exit;
}

$woo_active    = class_exists('WooCommerce');
$is_logged_in  = is_user_logged_in();
$is_manager    = current_user_can('manage_woocommerce') || current_user_can('manage_options');
$shop_url      = $woo_active ? wc_get_page_permalink('shop') : home_url('/');
$dashboard_url = niroumand_dashboard_url();
$branches      = niroumand_get_branches();
$orders        = $woo_active ? niroumand_get_dashboard_orders(20) : array();
$order_count   = count($orders);
$current_phone = niroumand_current_phone();
$current_user  = wp_get_current_user();
$logout_url    = wp_nonce_url(add_query_arg('nb_logout', '1', $dashboard_url), 'nb_logout');

$flash = null;
if (isset($_GET['logged_out'])) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
    $flash = array('type' => 'info', 'text' => 'از حساب کاربری خارج شدید. هر زمان خواستید با شماره موبایل دوباره وارد شوید.');
} elseif (isset($_GET['login']) && 'success' === $_GET['login']) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
    $flash = array('type' => 'ok', 'text' => 'ورود با موفقیت انجام شد؛ سفارش‌های شما در این صفحه نمایش داده می‌شوند.');
}

if ($is_manager) {
    $subtitle = 'پنل مدیریت سفارش‌های فروشگاه و سفارش‌های شخصی شما.';
} elseif ($is_logged_in) {
    $subtitle = 'وضعیت و مراحل سفارش‌های خود را از اینجا پیگیری کنید.';
} elseif ($order_count > 0) {
    $subtitle = 'سفارش‌های ثبت‌شده در این مرورگر نمایش داده می‌شوند؛ برای پیگیری همیشگی با شماره موبایل وارد شوید.';
} else {
    $subtitle = 'برای مشاهده وضعیت سفارش‌ها با شماره موبایل وارد شوید یا خرید خود را از فروشگاه شروع کنید.';
}
?>
<section class="pb-section pb-dash">
    <div class="pb-section-header pb-dash-head">
        <div>
            <h1 class="pb-section-title" style="font-size:1.6rem;">داشبورد باتری نیرومند</h1>
            <p class="pb-dash-sub"><?php echo esc_html($subtitle); ?></p>
        </div>
        <div class="pb-dash-actions">
            <a href="<?php echo esc_url($shop_url); ?>" class="pb-pill-btn">فروشگاه</a>
            <?php if ($is_logged_in) : ?>
                <a href="<?php echo esc_url($logout_url); ?>" class="pb-pill-btn pb-pill-btn--ghost">خروج از حساب</a>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($flash) : ?>
        <div class="pb-alert is-<?php echo esc_attr($flash['type']); ?>" role="status"><?php echo esc_html($flash['text']); ?></div>
    <?php endif; ?>

    <div class="pb-card pb-dash-orders">
        <div class="pb-section-header" style="margin-bottom:12px;">
            <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                <h2 class="pb-section-title" style="font-size:1.2rem; margin:0;">سفارش‌های من</h2>
                <?php if ($order_count > 0) : ?>
                    <span class="pb-count-chip"><?php echo esc_html(niroumand_fa_digits($order_count)); ?> سفارش</span>
                <?php endif; ?>
            </div>
            <?php if ($is_logged_in && $current_phone) : ?>
                <span class="pb-section-meta pb-mono" dir="ltr"><?php echo esc_html(niroumand_fa_digits($current_phone)); ?></span>
            <?php endif; ?>
        </div>

        <?php if (!empty($orders)) : ?>
            <div class="pb-order-list">
                <?php foreach ($orders as $order) :
                    $status        = preg_replace('/^wc-/', '', $order->get_status());
                    $status_label  = niroumand_order_status_label($status);
                    $status_class  = niroumand_order_status_class($status);
                    $steps         = niroumand_order_steps($order);
                    $is_cancelled  = in_array($status, array('cancelled', 'failed', 'refunded'), true);
                    $created       = $order->get_date_created();
                    $date_text     = $created ? niroumand_jalali_date($created) . ' — ' . niroumand_fa_digits(wp_date('H:i', $created->getTimestamp())) : '';
                    $items         = $order->get_items();
                    $item_names    = array();
                    foreach ($items as $item) {
                        $item_names[] = $item->get_name() . ' × ' . niroumand_fa_digits($item->get_quantity());
                    }
                    ?>
                    <article class="pb-order-card" data-order-id="<?php echo esc_attr($order->get_id()); ?>" data-order-status="<?php echo esc_attr($status); ?>">
                        <header class="pb-order-head">
                            <div class="pb-order-id-wrap">
                                <span class="pb-order-id">سفارش #<?php echo esc_html(niroumand_fa_digits($order->get_order_number())); ?></span>
                                <span class="pb-order-date"><?php echo esc_html($date_text); ?></span>
                            </div>
                            <span class="pb-status-badge is-<?php echo esc_attr($status_class); ?>">
                                <span class="pb-status-dot" aria-hidden="true"></span>
                                <?php echo esc_html($status_label); ?>
                            </span>
                        </header>

                        <div class="pb-order-summary">
                            <div class="pb-order-items">
                                <?php echo esc_html(implode('، ', $item_names)); ?>
                            </div>
                            <div class="pb-order-total">
                                <span>مبلغ کل</span>
                                <strong class="pb-mono"><?php echo wp_kses_post($order->get_formatted_order_total()); ?></strong>
                            </div>
                        </div>

                        <ol class="pb-steps" aria-label="مراحل سفارش">
                            <?php foreach ($steps as $i => $step) : ?>
                                <li class="pb-step is-<?php echo esc_attr($step['state']); ?>">
                                    <span class="pb-step-dot" aria-hidden="true">
                                        <?php if ('done' === $step['state']) : ?>
                                            <svg viewBox="0 0 24 24" width="13" height="13" focusable="false"><path d="m5 12.5 4.5 4.5L19 7.5" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        <?php elseif ('failed' === $step['state']) : ?>
                                            <svg viewBox="0 0 24 24" width="12" height="12" focusable="false"><path d="M6 6l12 12M18 6 6 18" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                                        <?php else : ?>
                                            <?php echo esc_html(niroumand_fa_digits($i + 1)); ?>
                                        <?php endif; ?>
                                    </span>
                                    <span class="pb-step-label"><?php echo esc_html($step['label']); ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ol>

                        <?php if ($is_cancelled) : ?>
                            <p class="pb-order-note">وضعیت این سفارش «<?php echo esc_html($status_label); ?>» است. در صورت نیاز با پشتیبانی شرکت باتری نیرومند تماس بگیرید.</p>
                        <?php endif; ?>

                        <?php if ($is_manager && method_exists($order, 'get_edit_order_url')) : ?>
                            <div class="pb-order-foot">
                                <a class="pb-order-link" href="<?php echo esc_url($order->get_edit_order_url()); ?>">مشاهده و ویرایش در مدیریت سفارش‌ها</a>
                            </div>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <div class="pb-empty-orders">
                <span class="pb-empty-ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="28" height="28" focusable="false">
                        <path d="M6 3.5h12a1.5 1.5 0 0 1 1.5 1.5v15l-3-2-3 2-3-2-3 2-1.5-1V5A1.5 1.5 0 0 1 6 3.5Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                        <path d="M8.5 8.5h7M8.5 12h5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                </span>
                <div>
                    <strong>هنوز سفارشی ثبت نکرده‌اید</strong>
                    <p>پس از ثبت سفارش، کد سفارش، وضعیت و مراحل پیشرفت آن در همین بخش نمایش داده می‌شود.</p>
                </div>
                <a href="<?php echo esc_url($shop_url); ?>" class="pb-pill-btn phosphor">مشاهده محصولات سری L3</a>
            </div>
        <?php endif; ?>
    </div>

    <?php if (!$is_logged_in) : ?>
        <div class="pb-card pb-otp-card" id="pb-login" data-otp-root>
            <div class="pb-otp-intro">
                <span class="pb-otp-ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="24" height="24" focusable="false">
                        <rect x="6.5" y="2.5" width="11" height="19" rx="2.6" fill="none" stroke="currentColor" stroke-width="1.8"/>
                        <path d="M10 18.5h4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                        <path d="M9.5 9.5a2.5 2.5 0 1 1 3.6 2.2c-.7.4-1.1.8-1.1 1.6" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                    </svg>
                </span>
                <div>
                    <h2 class="pb-section-title" style="font-size:1.18rem; margin:0 0 4px;">ورود و پیگیری سفارش با شماره موبایل</h2>
                    <p class="pb-otp-lead">شماره موبایل خود را وارد کنید تا کد تایید یک‌بارمصرف پیامک شود. نیازی به حساب ووکامرس یا ورود به وردپرس نیست؛ همه سفارش‌های این شماره در داشبورد نمایش داده می‌شوند.</p>
                </div>
            </div>

            <form class="pb-otp-form" data-otp-form novalidate>
                <div class="pb-otp-step" data-otp-step="phone">
                    <label for="pb-otp-phone">شماره موبایل</label>
                    <div class="pb-otp-row">
                        <input id="pb-otp-phone" class="pb-input" type="tel" name="phone" inputmode="numeric" autocomplete="tel" placeholder="09123456789" dir="ltr" maxlength="13" required>
                        <button type="submit" class="pb-pill-btn phosphor" data-otp-send-btn>دریافت کد ورود</button>
                    </div>
                </div>

                <div class="pb-otp-step" data-otp-step="code" hidden>
                    <label for="pb-otp-code">کد تایید ۶ رقمی</label>
                    <div class="pb-otp-row">
                        <input id="pb-otp-code" class="pb-input pb-otp-code-input" type="text" name="code" inputmode="numeric" autocomplete="one-time-code" placeholder="------" dir="ltr" maxlength="6">
                        <button type="submit" class="pb-pill-btn phosphor" data-otp-verify-btn>تایید و ورود</button>
                    </div>
                    <div class="pb-otp-meta">
                        <span class="pb-otp-timer" data-otp-timer></span>
                        <button type="button" class="pb-link-btn" data-otp-resend hidden>ارسال دوباره کد</button>
                        <button type="button" class="pb-link-btn" data-otp-change>تغییر شماره موبایل</button>
                    </div>
                </div>

                <p class="pb-otp-msg" data-otp-msg role="status" aria-live="polite"></p>
                <p class="pb-otp-dev" data-otp-dev hidden></p>
            </form>
        </div>
    <?php endif; ?>

    <?php if ($is_manager && $woo_active) :
        $product_count = wp_count_posts('product');
        $published_prd = isset($product_count->publish) ? (int) $product_count->publish : 0;
        $processing    = count(wc_get_orders(array('status' => 'processing', 'return' => 'ids', 'limit' => 300)));
        $completed     = count(wc_get_orders(array('status' => 'completed', 'return' => 'ids', 'limit' => 300)));
        $recent_orders = wc_get_orders(array('limit' => 10, 'orderby' => 'date', 'order' => 'DESC'));
        $low_stock     = 0;
        $l3_products   = wc_get_products(array('limit' => 30, 'status' => 'publish'));
        foreach ($l3_products as $p) {
            if ($p->managing_stock() && $p->get_stock_quantity() !== null && (int) $p->get_stock_quantity() <= 5) {
                $low_stock++;
            }
        }
        ?>
        <div class="pb-dash-admin">
            <div class="pb-dash-admin-head">
                <h2 class="pb-section-title" style="font-size:1.25rem; margin:0;">مدیریت سفارش‌های فروشگاه</h2>
                <span class="pb-tag">ویژه مدیر فروشگاه</span>
            </div>

            <div class="pb-stats-grid">
                <div class="pb-card">
                    <div class="pb-stat-label">محصولات منتشرشده</div>
                    <div class="pb-stat-value"><?php echo esc_html(niroumand_fa_digits($published_prd)); ?></div>
                </div>
                <div class="pb-card">
                    <div class="pb-stat-label">سفارش در حال پردازش</div>
                    <div class="pb-stat-value"><?php echo esc_html(niroumand_fa_digits($processing)); ?></div>
                </div>
                <div class="pb-card">
                    <div class="pb-stat-label">سفارش تکمیل‌شده</div>
                    <div class="pb-stat-value"><?php echo esc_html(niroumand_fa_digits($completed)); ?></div>
                </div>
                <div class="pb-card">
                    <div class="pb-stat-label">کالای کم‌موجود (≤ ۵)</div>
                    <div class="pb-stat-value"><?php echo esc_html(niroumand_fa_digits($low_stock)); ?></div>
                </div>
            </div>

            <div class="pb-card" style="overflow-x:auto;">
                <h3 class="pb-section-title" style="font-size:1.1rem; margin-bottom:10px;">آخرین سفارش‌های ثبت‌شده</h3>
                <?php if (!empty($recent_orders)) : ?>
                    <table class="pb-table">
                        <thead>
                            <tr>
                                <th>شماره</th>
                                <th>مشتری</th>
                                <th>موبایل</th>
                                <th>وضعیت</th>
                                <th>مبلغ کل</th>
                                <th>عملیات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_orders as $recent_order) :
                                $r_status = preg_replace('/^wc-/', '', $recent_order->get_status());
                                $r_phone  = niroumand_normalize_phone($recent_order->get_billing_phone() ?: $recent_order->get_meta('_nb_phone'));
                                ?>
                                <tr>
                                    <td class="pb-mono">#<?php echo esc_html(niroumand_fa_digits($recent_order->get_order_number())); ?></td>
                                    <td><?php echo esc_html(trim($recent_order->get_formatted_billing_full_name()) ?: 'مشتری'); ?></td>
                                    <td class="pb-mono" dir="ltr"><?php echo esc_html($r_phone ? niroumand_fa_digits($r_phone) : '—'); ?></td>
                                    <td><span class="pb-status-badge is-<?php echo esc_attr(niroumand_order_status_class($r_status)); ?>"><span class="pb-status-dot" aria-hidden="true"></span><?php echo esc_html(niroumand_order_status_label($r_status)); ?></span></td>
                                    <td class="pb-mono"><?php echo wp_kses_post($recent_order->get_formatted_order_total()); ?></td>
                                    <td><a class="pb-pill-btn" style="min-height:36px; padding:4px 12px;" href="<?php echo esc_url($recent_order->get_edit_order_url()); ?>">مشاهده</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else : ?>
                    <p style="color:var(--pb-muted); margin:0;">هنوز سفارشی در فروشگاه ثبت نشده است.</p>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="pb-dash-branches">
        <?php foreach ($branches as $branch) : ?>
            <div class="pb-card">
                <h3 style="margin-bottom:6px; font-size:1.02rem;"><?php echo esc_html($branch['title']); ?></h3>
                <p style="margin:0; color:var(--pb-muted); font-size:0.88rem; line-height:1.9;"><?php echo esc_html($branch['address']); ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>
