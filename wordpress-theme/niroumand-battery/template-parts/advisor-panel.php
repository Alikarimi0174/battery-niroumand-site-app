<?php
/**
 * Quick Advisor Panel (Embeds Calculator + Interactive L3 Consultation Chat)
 *
 * @package niroumand-battery
 */
if (!defined('ABSPATH')) {
    exit;
}

$branches = niroumand_get_branches();
$shop_url = class_exists('WooCommerce') ? wc_get_page_permalink('shop') : home_url('/');
?>
<section class="pb-section">
    <div class="pb-section-header">
        <div>
            <h1 class="pb-section-title" style="font-size:1.6rem;">مشاوره سریع باتری نیرومند</h1>
            <p style="margin:4px 0 0; color:var(--pb-muted); font-size:0.92rem;">
                راهنمای انتخاب آمپر مناسب سری <span class="pb-mono">L3</span> (۵۰، ۵۵، ۶۰، ۶۶، ۷۰ و ۷۴ آمپر)، مقایسه CCA، گارانتی و نشانی شعب گنبد و کلاله.
            </p>
        </div>
        <a href="<?php echo esc_url($shop_url); ?>" class="pb-pill-btn">رفتن به فروشگاه</a>
    </div>

    <?php get_template_part('template-parts/calculator'); ?>

    <div class="pb-card" data-pb-advisor>
        <div class="pb-section-header" style="margin-bottom:10px;">
            <h2 class="pb-section-title">گفتگوی مشاوره سریع</h2>
            <span class="pb-section-meta">پاسخ‌دهی فوری L3</span>
        </div>

        <div class="pb-toggle-chips" aria-label="سوالات پرتکرار">
            <button type="button" class="pb-opt-chip" data-adv-prompt="برای پژو ۲۰۶ و ۲۰۷ چه آمپری مناسب است؟">باتری پژو ۲۰۶ / ۲۰۷</button>
            <button type="button" class="pb-opt-chip" data-adv-prompt="برای دنا پلاس و شاهین چه باتری L3 پیشنهاد می‌دهید؟">باتری دنا پلاس / شاهین</button>
            <button type="button" class="pb-opt-chip" data-adv-prompt="قیمت و گارانتی باتری‌های سری L3 چقدر است؟">لیست L3 و گارانتی</button>
            <button type="button" class="pb-opt-chip" data-adv-prompt="آدرس شعب گنبد و کلاله کجاست؟">نشانی شعب گنبد و کلاله</button>
        </div>

        <div class="pb-chat-box" data-adv-log aria-live="polite">
            <div class="pb-chat-msg bot">
                سلام! به مشاوره سریع <strong>شرکت باتری نیرومند</strong> خوش آمدید. مدل خودروی خود یا سوال درباره سری L3 (۵۰ تا ۷۴ آمپر) و نشانی شعب را بنویسید.
            </div>
        </div>

        <form class="pb-chat-form" data-adv-form>
            <input type="text"
                   class="pb-input"
                   placeholder="مدل خودرو یا سوال خود را بنویسید..."
                   aria-label="پیام به مشاور سریع"
                   data-adv-input>
            <button type="submit" class="pb-pill-btn phosphor" style="min-width:110px;">ارسال</button>
        </form>
    </div>

    <div class="pb-footer-grid" style="margin-top:16px; grid-template-columns:repeat(2, 1fr);">
        <?php foreach ($branches as $branch) : ?>
            <div class="pb-card">
                <h3 style="margin-bottom:6px; font-size:1.05rem;"><?php echo esc_html($branch['title']); ?></h3>
                <p style="margin:0; color:var(--pb-muted); font-size:0.9rem;"><?php echo esc_html($branch['address']); ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>
