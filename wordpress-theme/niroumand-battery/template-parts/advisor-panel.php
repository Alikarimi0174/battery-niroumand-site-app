<?php
/**
 * Quick Advisor Panel — two clean square boxes side by side:
 *  1) Battery amperage calculator (compact)
 *  2) Interactive L3 consultation chat
 *
 * @package niroumand-battery
 */
if (!defined('ABSPATH')) {
    exit;
}
?>
<section class="pb-section pb-advisor-page">
    <div class="pb-section-header pb-advisor-head">
        <div>
            <span class="isp-kicker">مشاوره آنلاین سری L3</span>
            <h1 class="pb-section-title" style="font-size:1.6rem;">مشاوره سریع باتری نیرومند</h1>
            <p class="pb-advisor-sub">آمپر مناسب خودروی خود را با محاسبه‌گر پیدا کنید یا در باکس گفتگو سوال بپرسید.</p>
        </div>
    </div>

    <div class="pb-advisor-grid">
        <div class="pb-advisor-cell">
            <?php get_template_part('template-parts/calculator', null, array('compact' => true)); ?>
        </div>

        <div class="pb-advisor-cell">
            <div class="pb-card pb-advisor-chat" data-pb-advisor>
                <div class="pb-advisor-chat-head">
                    <h2 class="pb-section-title">گفتگوی مشاوره سریع</h2>
                    <span class="pb-section-meta">پاسخ‌دهی فوری L3</span>
                </div>

                <div class="pb-chat-box" data-adv-log aria-live="polite">
                    <div class="pb-chat-msg bot">
                        سلام! مدل خودروی خود را بنویسید تا آمپر مناسب سری L3 (۵۰ تا ۷۴ آمپر)، قیمت و گارانتی را اعلام کنم.
                    </div>
                </div>

                <div class="pb-toggle-chips pb-advisor-chips" aria-label="سوالات پرتکرار">
                    <button type="button" class="pb-opt-chip" data-adv-prompt="برای پژو ۲۰۶ و ۲۰۷ چه آمپری مناسب است؟">پژو ۲۰۶ / ۲۰۷</button>
                    <button type="button" class="pb-opt-chip" data-adv-prompt="قیمت و گارانتی باتری‌های سری L3 چقدر است؟">قیمت و گارانتی L3</button>
                    <button type="button" class="pb-opt-chip" data-adv-prompt="آدرس شعب گنبد و کلاله کجاست؟">نشانی شعب</button>
                </div>

                <form class="pb-chat-form" data-adv-form>
                    <input type="text"
                           class="pb-input"
                           placeholder="مدل خودرو یا سوال خود را بنویسید..."
                           aria-label="پیام به مشاور سریع"
                           data-adv-input>
                    <button type="submit" class="pb-pill-btn phosphor">ارسال</button>
                </form>
            </div>
        </div>
    </div>
</section>
