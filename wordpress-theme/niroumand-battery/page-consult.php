<?php
/**
 * Template Name: تماس با مشاور
 *
 * Consult page (v2.8.0) — /consult/
 * Shows the consult phone number from the single central config file
 * (inc/contact-config.php) as a large, high-contrast, click-to-call `tel:`
 * link with an optional «کپی شماره» action and a back button to the splash.
 *
 * @package niroumand-battery
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$phone    = niroumand_get_consult_phone();
$back_url = home_url('/');
?>
<section class="pb-section nb-consult-section" aria-labelledby="nb-consult-title">
    <?php niroumand_render_breadcrumbs(); ?>

    <div class="nb-consult">
        <a class="nb-back-link" href="<?php echo esc_url($back_url); ?>" aria-label="بازگشت به صفحه ورود">
            <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false">
                <path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span>بازگشت</span>
        </a>

        <header class="nb-page-head nb-consult-head">
            <span class="isp-kicker">مشاوره تخصصی رایگان</span>
            <h1 class="pb-section-title" id="nb-consult-title">تماس با مشاور</h1>
            <p>برای انتخاب آمپر مناسب خودرو، بررسی سازگاری باتری یا پرسش درباره گارانتی، با مشاوران باتری نیرومند تماس بگیرید.</p>
        </header>

        <div class="nb-consult-card">
            <p class="nb-consult-label">شماره تماس مشاوره</p>

            <a
                class="nb-consult-phone"
                href="tel:<?php echo esc_attr($phone['tel']); ?>"
                dir="ltr"
                aria-label="تماس با شماره <?php echo esc_attr($phone['display']); ?>"
            ><?php echo esc_html($phone['display']); ?></a>

            <div class="nb-consult-actions">
                <a class="nb-consult-call" href="tel:<?php echo esc_attr($phone['tel']); ?>" aria-label="تماس مستقیم با مشاور به شماره <?php echo esc_attr($phone['display']); ?>">
                    <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false">
                        <path d="M6.3 3.8h3l1.5 3.8-2 1.4a11.6 11.6 0 0 0 5.7 5.7l1.4-2 3.8 1.5v3a2 2 0 0 1-2.2 2A15.7 15.7 0 0 1 4.3 6a2 2 0 0 1 2-2.2Z" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round"/>
                    </svg>
                    <span>تماس مستقیم</span>
                </a>

                <button
                    type="button"
                    class="nb-consult-copy"
                    data-nb-copy-number="<?php echo esc_attr($phone['copy']); ?>"
                    aria-label="کپی شماره تماس مشاور"
                >
                    <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false">
                        <rect x="8.5" y="8.5" width="11" height="11" rx="2.4" fill="none" stroke="currentColor" stroke-width="1.9"/>
                        <path d="M15.5 8.5V6.9A2.4 2.4 0 0 0 13.1 4.5H6.9A2.4 2.4 0 0 0 4.5 6.9v6.2a2.4 2.4 0 0 0 2.4 2.4h1.6" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
                    </svg>
                    <span data-nb-copy-label>کپی شماره</span>
                </button>
            </div>

            <p class="nb-consult-status" data-nb-copy-status role="status" aria-live="polite"></p>

            <?php if (!empty($phone['placeholder'])) : ?>
                <p class="nb-consult-note">این شماره موقت است؛ لطفاً پیش از تماس، صحت آن را از طریق صفحه تماس با ما بررسی کنید.</p>
            <?php endif; ?>
        </div>

        <p class="nb-consult-hint">
            نیاز به راهنمایی بیشتر دارید؟
            <a href="<?php echo esc_url(home_url('/contact/')); ?>">ارسال پیام از صفحه تماس با ما</a>
        </p>

        <div class="nb-consult-foot">
            <a class="nb-back-link nb-back-link--ghost" href="<?php echo esc_url($back_url); ?>" aria-label="بازگشت به صفحه ورود">
                <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false">
                    <path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span>بازگشت به صفحه ورود</span>
            </a>
        </div>
    </div>
</section>
<?php
get_footer();
