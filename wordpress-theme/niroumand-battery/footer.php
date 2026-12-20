<?php
/**
 * Theme Footer with Gonbad & Kalaleh Branches
 *
 * @package niroumand-battery
 */
if (!defined('ABSPATH')) {
    exit;
}

$branches     = niroumand_get_branches();
$shop_url     = class_exists('WooCommerce') ? wc_get_page_permalink('shop') : home_url('/');
$advisor_page = get_page_by_path('quick-advisor');
$advisor_url  = $advisor_page ? get_permalink($advisor_page) : home_url('/quick-advisor/');
$dash_page    = get_page_by_path('dashboard');
$dash_url     = $dash_page ? get_permalink($dash_page) : home_url('/dashboard/');
?>
</main>

<footer class="pb-footer">
    <div class="pb-container">
        <div class="pb-footer-grid">
            <div class="pb-card">
                <h3 style="margin-bottom:8px;">شرکت باتری نیرومند</h3>
                <p style="color:var(--pb-accent-text); font-family:'Sahel',sans-serif; font-weight:900; font-size:1.1rem; margin:0 0 8px;">اعتماد، قدرت، حرکت</p>
                <p style="color:var(--pb-muted); margin:0; font-size:0.9rem;">
                    فروش و نصب تخصصی باتری‌های سری <span class="pb-mono">L3</span> (۵۰، ۵۵، ۶۰، ۶۶، ۷۰ و ۷۴ آمپر) بر پایه سیستم فروشگاه ووکامرس.
                </p>
            </div>

            <div class="pb-card">
                <h4 style="margin-bottom:10px;">نشانی شعب رسمی</h4>
                <?php foreach ($branches as $branch) : ?>
                    <p style="margin:0 0 10px; font-size:0.88rem; color:var(--pb-muted);">
                        <strong style="color:var(--pb-text);"><?php echo esc_html($branch['title']); ?>:</strong><br>
                        <?php echo esc_html($branch['address']); ?>
                    </p>
                <?php endforeach; ?>
            </div>

            <div class="pb-card">
                <h4 style="margin-bottom:10px;">دسترسی سریع</h4>
                <ul style="list-style:none; padding:0; margin:0; display:flex; flex-direction:column; gap:8px; font-size:0.9rem;">
                    <li><a href="<?php echo esc_url($shop_url); ?>">فروشگاه و محصولات L3</a></li>
                    <li><a href="<?php echo esc_url($advisor_url); ?>">مشاوره سریع و محاسبه‌گر آمپر</a></li>
                    <li><a href="<?php echo esc_url($dash_url); ?>">داشبورد سفارش‌ها و انبار</a></li>
                    <li><a href="<?php echo esc_url(admin_url()); ?>">ورود به مدیریت وردپرس</a></li>
                </ul>
            </div>
        </div>

        <div class="pb-footer-bottom">
            <span>© <?php echo esc_html(niroumand_fa_digits(date('Y'))); ?> شرکت باتری نیرومند (www.niroumand.ir) — تمامی حقوق محفوظ است.</span>
            <span class="pb-mono">POWERFUL BATTERY • WORDPRESS + WOOCOMMERCE</span>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
