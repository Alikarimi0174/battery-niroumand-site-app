<?php
/**
 * Why Choose Niroumand (v2.5.0) — replaces the homepage best-sellers carousel.
 * Layout/copy follow the business-provided reference box: headline, four
 * service cards and a workshop visual on a deep-blue band.
 *
 * @package niroumand-battery
 */
if (!defined('ABSPATH')) {
    exit;
}

$why_img = get_template_directory_uri() . '/assets/images/img_hero_efb.jpg';
/* Phone number comes from the single central config: inc/contact-config.php */
$consult_phone = niroumand_get_consult_phone();
$phone_display = $consult_phone['display'];
$phone_href    = 'tel:' . $consult_phone['tel'];
$cards = array(
    array(
        'title' => 'تست رایگان دینام و نصب تخصصی',
        'text' => 'بررسی دقیق سیستم شارژ پیش از تعویض باتری در شعب گنبد و کلاله.',
        'icon' => '<path d="M14.7 6.3a4.5 4.5 0 0 0-6 6L3 18l3 3 5.7-5.7a4.5 4.5 0 0 0 6-6L14 13l-3-3 3.7-3.7z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>',
    ),
    array(
        'title' => 'گارانتی معتبر و استعلام سریال',
        'text' => 'تضمین اصالت کالا و ثبت آنلاین وضعیت گارانتی محصولات تولیدی و عرضه شده.',
        'icon' => '<path d="M12 3l7 3v5c0 4.5-3 8.2-7 10-4-1.8-7-5.5-7-10V6l7-3z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M9 12l2 2 4-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
    ),
    array(
        'title' => 'مشاوره فنی رایگان پیش از خرید',
        'text' => 'راهنمای تخصصی انتخاب آمپراژ، قالب و قطب‌بندی با شماره ' . $phone_display . '.',
        'icon' => '<path d="M5 4h4l2 5-2.5 1.5a12 12 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>',
    ),
    array(
        'title' => 'تامین مستقیم از کارخانه ۱۴۰۲',
        'text' => 'تاریخ تولید به‌روز و ارسال سریع با ناوگان اختصاصی مجموعه نیرومند.',
        'icon' => '<path d="M3 7h11v9H3zM14 10h4l3 3v3h-7z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><circle cx="7" cy="18" r="1.8" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="17" cy="18" r="1.8" fill="none" stroke="currentColor" stroke-width="1.8"/>',
    ),
);
?>
<section class="nb-why-choose" aria-labelledby="nb-why-title">
    <div class="pb-container nb-why-inner">
        <div class="nb-why-content">
            <h2 id="nb-why-title" class="nb-why-title" data-reveal>چرا رانندگان و همکاران، باتری نیرومند را انتخاب می‌کنند؟</h2>
            <div class="nb-why-cards" data-reveal-group>
                <?php foreach ($cards as $card) : ?>
                    <article class="nb-why-card">
                        <span class="nb-why-ico" aria-hidden="true">
                            <svg viewBox="0 0 24 24" width="24" height="24" focusable="false"><?php echo $card['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></svg>
                        </span>
                        <h3><?php echo esc_html($card['title']); ?></h3>
                        <p>
                            <?php if (strpos($card['text'], $phone_display) !== false) : ?>
                                راهنمای تخصصی انتخاب آمپراژ، قالب و قطب‌بندی با شماره <a href="<?php echo esc_url($phone_href); ?>"><?php echo esc_html($phone_display); ?></a>.
                            <?php else : ?>
                                <?php echo esc_html($card['text']); ?>
                            <?php endif; ?>
                        </p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
        <figure class="nb-why-media" data-reveal>
            <img src="<?php echo esc_url($why_img); ?>" alt="باتری خودروی نیرومند در کنار خودرو" loading="lazy" decoding="async" width="900" height="700">
        </figure>
    </div>
</section>
