<?php
/**
 * Interactive Battery Amperage Calculator by Car Model
 *
 * Used inside Shop (archive-product.php), Quick Advisor (advisor-panel.php),
 * and via [niroumand_calculator] shortcode.
 *
 * @package niroumand-battery
 */
if (!defined('ABSPATH')) {
    exit;
}

$cars     = niroumand_get_car_profiles();
$shop_url = class_exists('WooCommerce') ? wc_get_page_permalink('shop') : home_url('/');
$adv_page = get_page_by_path('quick-advisor');
$adv_url  = $adv_page ? get_permalink($adv_page) : home_url('/quick-advisor/');
?>
<section class="pb-calc-card" id="pb-battery-calculator" data-pb-calculator>
    <div class="pb-section-header" style="margin-bottom:8px;">
        <h2 class="pb-section-title">
            <span>محاسبه‌گر آمپر باتری بر اساس مدل خودرو</span>
        </h2>
        <span class="pb-section-meta">سری L3 (۵۰ تا ۷۴ Ah)</span>
    </div>
    <p style="margin:0 0 12px; color:var(--pb-muted); font-size:0.9rem;">
        مدل خودرو خود را انتخاب یا جستجو کنید تا آمپر پیشنهادی شرکت باتری نیرومند به همراه محصول مناسب ووکامرس نمایش داده شود.
    </p>

    <div class="pb-calc-controls">
        <div>
            <label for="pb-calc-search" style="display:block; font-size:0.84rem; font-weight:700; margin-bottom:6px;">
                جستجوی نام خودرو (مثلاً پژو ۲۰۶، دنا، شاهین، پراید)
            </label>
            <input type="search"
                   id="pb-calc-search"
                   class="pb-input"
                   placeholder="نام خودرو را وارد کنید..."
                   autocomplete="off"
                   data-calc-search>
        </div>
        <div>
            <label for="pb-calc-select" style="display:block; font-size:0.84rem; font-weight:700; margin-bottom:6px;">
                انتخاب مستقیم خودرو
            </label>
            <select id="pb-calc-select" class="pb-select" data-calc-select>
                <?php foreach ($cars as $car) : ?>
                    <option value="<?php echo esc_attr($car['id']); ?>">
                        <?php echo esc_html($car['brand'] . ' — ' . $car['model']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <div class="pb-toggle-chips" role="group" aria-label="شرایط مصرف برق خودرو">
        <button type="button" class="pb-opt-chip" data-calc-toggle="audio" aria-pressed="false">
            سیستم صوتی سنگین (+۵ آمپر)
        </button>
        <button type="button" class="pb-opt-chip" data-calc-toggle="options" aria-pressed="false">
            آپشن و مصرف برق بالا (+۵ آمپر)
        </button>
        <button type="button" class="pb-opt-chip" data-calc-toggle="cold" aria-pressed="false">
            آب‌و‌هوای سرد (+۴ آمپر)
        </button>
    </div>

    <div class="pb-calc-result" data-calc-result aria-live="polite">
        <div style="display:flex; align-items:center; gap:12px; flex:1; min-width:240px;">
            <div class="pb-ah-badge" style="width:66px; height:66px; font-size:1.15rem;">
                <strong data-calc-ah>۶۰</strong>
                <span>Ah L3</span>
            </div>
            <div>
                <div style="font-family:'Sahel',sans-serif; font-weight:900; font-size:1.05rem;" data-calc-title>
                    پیشنهاد برای خودروی انتخاب‌شده
                </div>
                <div style="font-size:0.86rem; color:var(--pb-muted);" data-calc-specs>
                    در حال محاسبه بهترین باتری سری L3...
                </div>
                <div style="font-size:0.82rem; color:var(--pb-muted); margin-top:2px;" data-calc-note></div>
            </div>
        </div>

        <div style="display:flex; flex-direction:column; align-items:flex-end; gap:8px;">
            <div class="pb-mono" style="font-weight:700; font-size:0.98rem;" data-calc-price>—</div>
            <div style="display:flex; flex-wrap:wrap; gap:8px;">
                <a href="<?php echo esc_url($shop_url); ?>" class="pb-pill-btn phosphor" data-calc-buy>
                    افزودن به سبد خرید
                </a>
                <a href="<?php echo esc_url($adv_url); ?>" class="pb-pill-btn" data-calc-ask>
                    پرسش از مشاور سریع
                </a>
            </div>
        </div>
    </div>
</section>
