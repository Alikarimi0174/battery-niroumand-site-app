<?php
/**
 * Dashboard Panel (Customer Orders + Capability-Gated WP/WooCommerce Management)
 *
 * @package niroumand-battery
 */
if (!defined('ABSPATH')) {
    exit;
}

$woo_active   = class_exists('WooCommerce');
$is_manager   = current_user_can('manage_woocommerce') || current_user_can('manage_options');
$is_logged_in = is_user_logged_in();
$branches     = niroumand_get_branches();
$account_url  = $woo_active ? wc_get_page_permalink('myaccount') : wp_login_url(get_permalink());
$shop_url     = $woo_active ? wc_get_page_permalink('shop') : home_url('/');
$admin_url    = admin_url();
?>
<section class="pb-section">
    <div class="pb-section-header">
        <div>
            <h1 class="pb-section-title" style="font-size:1.6rem;">داشبورد باتری نیرومند</h1>
            <p style="margin:4px 0 0; color:var(--pb-muted); font-size:0.92rem;">
                <?php echo $is_manager ? 'پنل مدیریت فروشگاه ووکامرس، موجودی سری L3 و دسترسی سریع به پیشخوان وردپرس.' : 'پیگیری سفارش‌ها، دسترسی به حساب کاربری و نشانی شعب شرکت باتری نیرومند.'; ?>
            </p>
        </div>
        <div style="display:flex; gap:8px; flex-wrap:wrap;">
            <a href="<?php echo esc_url($shop_url); ?>" class="pb-pill-btn">فروشگاه</a>
            <?php if ($is_manager) : ?>
                <a href="<?php echo esc_url($admin_url); ?>" class="pb-pill-btn phosphor">ورود به مدیریت وردپرس</a>
            <?php else : ?>
                <a href="<?php echo esc_url($account_url); ?>" class="pb-pill-btn phosphor">
                    <?php echo $is_logged_in ? 'حساب کاربری من' : 'ورود / ثبت‌نام'; ?>
                </a>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($is_manager && $woo_active) :
        $product_count = wp_count_posts('product');
        $published_prd = isset($product_count->publish) ? (int) $product_count->publish : 0;
        $processing    = count(wc_get_orders(array('status' => 'processing', 'return' => 'ids', 'limit' => 200)));
        $completed     = count(wc_get_orders(array('status' => 'completed', 'return' => 'ids', 'limit' => 200)));
        $recent_orders = wc_get_orders(array('limit' => 10, 'orderby' => 'date', 'order' => 'DESC'));
        $low_stock     = 0;
        $l3_products   = wc_get_products(array('limit' => 20, 'status' => 'publish'));
        foreach ($l3_products as $p) {
            if ($p->managing_stock() && $p->get_stock_quantity() !== null && (int) $p->get_stock_quantity() <= 5) {
                $low_stock++;
            }
        }
        ?>
        <div class="pb-stats-grid">
            <div class="pb-card">
                <div style="color:var(--pb-muted); font-size:0.86rem;">محصولات منتشرشده</div>
                <div class="pb-stat-value"><?php echo esc_html(niroumand_fa_digits($published_prd)); ?></div>
            </div>
            <div class="pb-card">
                <div style="color:var(--pb-muted); font-size:0.86rem;">سفارش در حال پردازش</div>
                <div class="pb-stat-value"><?php echo esc_html(niroumand_fa_digits($processing)); ?></div>
            </div>
            <div class="pb-card">
                <div style="color:var(--pb-muted); font-size:0.86rem;">سفارش تکمیل‌شده</div>
                <div class="pb-stat-value"><?php echo esc_html(niroumand_fa_digits($completed)); ?></div>
            </div>
            <div class="pb-card">
                <div style="color:var(--pb-muted); font-size:0.86rem;">کالای کم‌موجود (≤ ۵)</div>
                <div class="pb-stat-value"><?php echo esc_html(niroumand_fa_digits($low_stock)); ?></div>
            </div>
        </div>

        <div class="pb-card" style="margin-bottom:18px;">
            <div class="pb-section-header">
                <h2 class="pb-section-title">دسترسی سریع مدیریت وردپرس و ووکامرس</h2>
            </div>
            <div class="pb-quick-grid">
                <a href="<?php echo esc_url(admin_url('admin.php?page=niroumand-setup')); ?>" class="pb-quick-card">
                    <span class="pb-quick-icon" aria-hidden="true">⚙</span>
                    <span>
                        <span class="pb-quick-title" style="display:block;">راه‌اندازی باتری نیرومند</span>
                        <span class="pb-quick-sub">بارگذاری یک‌کلیکه سری L3</span>
                    </span>
                </a>
                <a href="<?php echo esc_url(admin_url('edit.php?post_type=product')); ?>" class="pb-quick-card">
                    <span class="pb-quick-icon" aria-hidden="true">⚡</span>
                    <span>
                        <span class="pb-quick-title" style="display:block;">مدیریت محصولات و قیمت‌ها</span>
                        <span class="pb-quick-sub">افزودن و ویرایش کالاهای ووکامرس</span>
                    </span>
                </a>
                <a href="<?php echo esc_url(admin_url('edit.php?post_type=shop_order')); ?>" class="pb-quick-card">
                    <span class="pb-quick-icon" aria-hidden="true">▤</span>
                    <span>
                        <span class="pb-quick-title" style="display:block;">مدیریت سفارش‌ها</span>
                        <span class="pb-quick-sub">تایید، بسته‌بندی و ارسال</span>
                    </span>
                </a>
            </div>
        </div>

        <div class="pb-card" style="overflow-x:auto;">
            <h2 class="pb-section-title" style="margin-bottom:10px;">آخرین سفارش‌های ثبت‌شده در ووکامرس</h2>
            <?php if (!empty($recent_orders)) : ?>
                <table class="pb-table">
                    <thead>
                        <tr>
                            <th>شماره</th>
                            <th>مشتری</th>
                            <th>وضعیت</th>
                            <th>مبلغ کل</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_orders as $order) : ?>
                            <tr>
                                <td class="pb-mono">#<?php echo esc_html(niroumand_fa_digits($order->get_order_number())); ?></td>
                                <td><?php echo esc_html(trim($order->get_formatted_billing_full_name()) ?: 'مشتری'); ?></td>
                                <td><span class="pb-tag"><?php echo esc_html(wc_get_order_status_name($order->get_status())); ?></span></td>
                                <td class="pb-mono"><?php echo wp_kses_post($order->get_formatted_order_total()); ?></td>
                                <td><a class="pb-pill-btn" style="min-height:36px; padding:4px 12px;" href="<?php echo esc_url($order->get_edit_order_url()); ?>">ویرایش</a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else : ?>
                <p style="color:var(--pb-muted); margin:0;">هنوز سفارشی در ووکامرس ثبت نشده است.</p>
            <?php endif; ?>
        </div>

    <?php elseif ($is_logged_in && $woo_active) :
        $customer_orders = wc_get_orders(array(
            'customer_id' => get_current_user_id(),
            'limit'       => 10,
            'orderby'     => 'date',
            'order'       => 'DESC',
        ));
        ?>
        <div class="pb-card" style="overflow-x:auto; margin-bottom:18px;">
            <h2 class="pb-section-title" style="margin-bottom:10px;">سفارش‌های من</h2>
            <?php if (!empty($customer_orders)) : ?>
                <table class="pb-table">
                    <thead>
                        <tr>
                            <th>شماره سفارش</th>
                            <th>تاریخ</th>
                            <th>وضعیت</th>
                            <th>مبلغ</th>
                            <th>جزئیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($customer_orders as $order) : ?>
                            <tr>
                                <td class="pb-mono">#<?php echo esc_html(niroumand_fa_digits($order->get_order_number())); ?></td>
                                <td><?php echo esc_html(wc_format_datetime($order->get_date_created())); ?></td>
                                <td><span class="pb-tag"><?php echo esc_html(wc_get_order_status_name($order->get_status())); ?></span></td>
                                <td class="pb-mono"><?php echo wp_kses_post($order->get_formatted_order_total()); ?></td>
                                <td><a class="pb-pill-btn" style="min-height:36px; padding:4px 12px;" href="<?php echo esc_url($order->get_view_order_url()); ?>">مشاهده</a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else : ?>
                <p style="color:var(--pb-muted); margin:0;">شما هنوز سفارشی ثبت نکرده‌اید. <a href="<?php echo esc_url($shop_url); ?>" style="color:var(--pb-accent-text); font-weight:700;">مشاهده محصولات سری L3</a></p>
            <?php endif; ?>
        </div>

    <?php else : ?>
        <div class="pb-card" style="margin-bottom:18px;">
            <h2 class="pb-section-title" style="margin-bottom:8px;">ورود به حساب کاربری یا پیشخوان مدیریت</h2>
            <p style="color:var(--pb-muted); margin:0 0 14px;">
                برای مشاهده سفارش‌های خود، مدیریت سبد خرید یا ورود مدیر فروشگاه به پیشخوان وردپرس وارد شوید.
            </p>
            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <a href="<?php echo esc_url($account_url); ?>" class="pb-pill-btn phosphor">ورود مشتریان / حساب ووکامرس</a>
                <a href="<?php echo esc_url(wp_login_url(admin_url())); ?>" class="pb-pill-btn">ورود مدیر وردپرس</a>
            </div>
        </div>
    <?php endif; ?>

    <div class="pb-footer-grid" style="margin-top:18px; grid-template-columns:repeat(2, 1fr);">
        <?php foreach ($branches as $branch) : ?>
            <div class="pb-card">
                <h3 style="margin-bottom:6px; font-size:1.05rem;"><?php echo esc_html($branch['title']); ?></h3>
                <p style="margin:0; color:var(--pb-muted); font-size:0.9rem;"><?php echo esc_html($branch['address']); ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>
