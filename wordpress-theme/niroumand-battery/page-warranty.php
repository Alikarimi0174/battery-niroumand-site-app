<?php
/**
 * Template Name: گارانتی و پشتیبانی
 * Warranty page (v2.3.0) — per-product warranty from verified meta + conditions.
 * Code inquiry never fabricates a lookup result: it directs to support.
 *
 * @package niroumand-battery
 */
get_header();
$products = array();
if (class_exists('WooCommerce')) {
    foreach (niroumand_get_l3_catalog() as $item) {
        $pid = wc_get_product_id_by_sku($item['sku']);
        if ($pid) {
            $products[] = array(
                'name' => get_the_title($pid),
                'url' => get_permalink($pid),
                'ah' => (int) get_post_meta($pid, '_nb_capacity_ah', true) ?: $item['ah'],
                'warranty' => (int) get_post_meta($pid, '_nb_warranty_months', true) ?: $item['warranty'],
            );
        }
    }
}
$code = isset($_GET['nb_warranty_code']) ? sanitize_text_field(wp_unslash($_GET['nb_warranty_code'])) : '';
?>
<section class="pb-section nb-warranty-section">
    <?php niroumand_render_breadcrumbs(); ?>
    <header class="nb-page-head">
        <span class="isp-kicker">پشتیبانی و خدمات</span>
        <h1 class="pb-section-title">گارانتی و پشتیبانی</h1>
        <p>برای دریافت خدمات گارانتی، همراه داشتن کارت گارانتی محصول الزامی است. مدت گارانتی هر محصول در جدول زیر از مشخصات همان محصول خوانده می‌شود.</p>
    </header>

    <div class="pb-card">
        <h2>مدت گارانتی محصولات</h2>
        <?php if (!empty($products)) : ?>
            <table class="nb-specs-table">
                <thead><tr><th>محصول</th><th>ظرفیت</th><th>مدت گارانتی</th></tr></thead>
                <tbody>
                <?php foreach ($products as $p) : ?>
                    <tr>
                        <td><a href="<?php echo esc_url($p['url']); ?>"><?php echo esc_html($p['name']); ?></a></td>
                        <td><?php echo esc_html(niroumand_fa_digits($p['ah']) . ' آمپر'); ?></td>
                        <td><?php echo esc_html(niroumand_fa_digits($p['warranty']) . ' ماه'); ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php else : ?>
            <p>فهرست محصولات فعلی در فروشگاه در دسترس است؛ مدت گارانتی هر محصول در صفحه همان محصول درج شده است.</p>
        <?php endif; ?>
    </div>

    <div class="pb-card">
        <h2>شرایط کلی گارانتی</h2>
        <ul class="nb-info-list">
            <li>ملاک نهایی شرایط گارانتی، متن درج‌شده در کارت گارانتی همراه هر محصول است.</li>
            <li>برای مراجعه خدماتی، کارت گارانتی و خود باتری را همراه داشته باشید.</li>
            <li>دستکاری، نصب نادرست یا خسارت ناشی از حادثه و عوامل خارج از شرایط کارت گارانتی، خارج از پوشش است.</li>
            <li>برای بررسی وضعیت باتری خود، پیش از مراجعه با پشتیبانی هماهنگ کنید.</li>
        </ul>
    </div>

    <div class="pb-card">
        <h2>استعلام گارانتی</h2>
        <p>کد گارانتی روی کارت محصول را وارد کنید تا راهنمای پیگیری نمایش داده شود. نتیجه استعلام نهایی توسط پشتیبانی و بر اساس کارت گارانتی شما تأیید می‌شود.</p>
        <form method="get" action="<?php echo esc_url(home_url('/warranty/')); ?>" class="nb-warranty-form">
            <label for="nbWarrantyCode">کد گارانتی</label>
            <input type="text" id="nbWarrantyCode" name="nb_warranty_code" dir="ltr" value="<?php echo esc_attr($code); ?>" placeholder="XXXX-XXXX">
            <button type="submit" class="pb-pill-btn phosphor pb-spring">استعلام</button>
        </form>
        <?php if ($code !== '') : ?>
            <p class="nb-note nb-note--ok">کد «<?php echo esc_html($code); ?>» دریافت شد. برای استعلام نهایی، کارت گارانتی را همراه داشته باشید و با پشتیبانی تماس بگیرید؛ نتیجه قطعی پس از بررسی کارت اعلام می‌شود.</p>
        <?php endif; ?>
        <p><a href="<?php echo esc_url(home_url('/contact/')); ?>" class="isp-view-all">تماس با پشتیبانی</a></p>
    </div>
</section>
<?php
get_footer();
