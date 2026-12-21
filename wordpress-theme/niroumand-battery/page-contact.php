<?php
/**
 * Template Name: تماس با ما
 * Contact page (v2.3.0) — branch info from theme data + validated form
 * (admin_post handler in inc/catalog.php).
 *
 * @package niroumand-battery
 */
get_header();
$branches = niroumand_get_branches();
$result = isset($_GET['contact_result']) ? sanitize_text_field(wp_unslash($_GET['contact_result'])) : '';
?>
<section class="pb-section nb-contact-section">
    <?php niroumand_render_breadcrumbs(); ?>
    <header class="nb-page-head">
        <span class="isp-kicker">تماس با ما</span>
        <h1 class="pb-section-title">تماس با پشتیبانی باتری نیرومند</h1>
        <p>برای پرسش درباره خرید، سازگاری باتری با خودرو و خدمات پس از فروش، پیام بگذارید یا به شعب رسمی مراجعه کنید.</p>
    </header>

    <?php if ($result === 'sent') : ?>
        <p class="nb-note nb-note--ok">پیام شما با موفقیت ارسال شد. همکاران ما پس از بررسی پاسخ می‌دهند.</p>
    <?php elseif ($result === 'error') : ?>
        <p class="nb-note nb-note--error">ارسال پیام ناموفق بود. لطفاً فیلدها (به‌ویژه شماره تماس) را بررسی و دوباره تلاش کنید.</p>
    <?php endif; ?>

    <div class="nb-contact-grid">
        <div class="pb-card">
            <h2>شعب رسمی</h2>
            <ul class="nb-info-list">
                <?php foreach ($branches as $branch) : ?>
                    <li><strong><?php echo esc_html($branch['title']); ?>:</strong> <?php echo esc_html($branch['address']); ?></li>
                <?php endforeach; ?>
            </ul>
            <h2>پشتیبانی</h2>
            <p>برای پیگیری سفارش، داشبورد سفارش‌ها را ببینید یا از همین فرم پیام بگذارید.</p>
            <p><a href="<?php echo esc_url(home_url('/dashboard/')); ?>" class="isp-view-all">داشبورد سفارش‌ها</a></p>
        </div>

        <form class="pb-card nb-contact-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <input type="hidden" name="action" value="nb_contact_form">
            <?php wp_nonce_field('nb_contact_form', 'nb_contact_nonce'); ?>
            <input type="hidden" name="nb_return" value="<?php echo esc_url(home_url('/contact/')); ?>">
            <label for="nbName">نام کامل</label>
            <input type="text" id="nbName" name="nb_name" required autocomplete="name">
            <label for="nbPhone">شماره تماس</label>
            <input type="tel" id="nbPhone" name="nb_phone" required dir="ltr" placeholder="09xxxxxxxxx" autocomplete="tel">
            <label for="nbMessage">پیام شما</label>
            <textarea id="nbMessage" name="nb_message" required rows="5"></textarea>
            <button type="submit" class="pb-pill-btn phosphor pb-spring">ارسال پیام</button>
        </form>
    </div>
</section>
<?php
get_footer();
