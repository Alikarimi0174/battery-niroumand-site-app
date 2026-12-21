<?php
/**
 * Template Name: درباره ما
 * About page (v2.3.0) — revised from the existing business content on
 * 123battery.ir (same company). No invented dates/numbers added.
 *
 * @package niroumand-battery
 */
get_header();
$branches = niroumand_get_branches();
?>
<section class="pb-section nb-about-section">
    <?php niroumand_render_breadcrumbs(); ?>
    <header class="nb-page-head">
        <span class="isp-kicker">درباره باتری نیرومند</span>
        <h1 class="pb-section-title">درباره ما</h1>
    </header>

    <div class="pb-card nb-about-card">
        <h2>مجموعه باتری نیرومند</h2>
        <p>مجموعه بازرگانی نیرومند از سال ۱۳۵۹ در زمینه فروش باتری خودرو و خدمات فنی پس از فروش فعالیت کرده و پس از آن وارد عرصه مشارکت در تولید و برندینگ محصولات باتری شده است. این مجموعه در سال‌های ۹۵ و ۹۶ عنوان برند برتر صبا باتری را کسب کرده است.</p>
        <p>فروشگاه آنلاین باتری نیرومند، محصولات سری L3 (سیلد کلسیمی، ۵۰ تا ۷۴ آمپرساعت) را با قیمت شفاف، گارانتی رسمی و امکان پیگیری سفارش در داشبورد ارائه می‌کند. انتخاب آمپر مناسب خودرو با محاسبه‌گر آمپر و راهنمای انتخاب باتری بر اساس خودرو انجام می‌شود تا پیش از خرید، سازگاری محصول با خودروی شما بررسی شود.</p>
        <h2>رویکرد ما به خدمات مشتریان</h2>
        <ul class="nb-info-list">
            <li>مشخصات فنی فقط از داده تأییدشده محصول نمایش داده می‌شود.</li>
            <li>وضعیت و مراحل هر سفارش در داشبورد قابل پیگیری است.</li>
            <li>برای دریافت خدمات گارانتی، کارت گارانتی محصول لازم است.</li>
            <li>در صورت نبود مدل خودرو در فهرست سازگاری، به جای حدس، راهنمایی تخصصی پشتیبانی ارائه می‌شود.</li>
        </ul>
    </div>

    <div class="pb-card">
        <h2>شعب رسمی</h2>
        <ul class="nb-info-list">
            <?php foreach ($branches as $branch) : ?>
                <li><strong><?php echo esc_html($branch['title']); ?>:</strong> <?php echo esc_html($branch['address']); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>
<?php
get_footer();
