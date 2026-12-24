<?php
/**
 * Interactive Battery Amperage Calculator by Car Model
 *
 * Used via [niroumand_calculator] (full card) and inside Quick Advisor
 * (compact square box). Pass ['compact' => true] through get_template_part().
 *
 * @package niroumand-battery
 */
if (!defined('ABSPATH')) {
    exit;
}

$compact  = !empty($args['compact']);
$cars     = niroumand_get_car_profiles();
$shop_url = class_exists('WooCommerce') ? wc_get_page_permalink('shop') : home_url('/');
$adv_page = get_page_by_path('quick-advisor');
$adv_url  = $adv_page ? get_permalink($adv_page) : home_url('/quick-advisor/');
$calc_uid = function_exists('wp_unique_id') ? wp_unique_id('pb-calc-') : 'pb-calc';
$provinces = function_exists('niroumand_get_ir_provinces') ? niroumand_get_ir_provinces() : array();
$calc_cities = array('گنبد کاووس', 'کلاله', 'گرگان', 'تهران', 'کرج', 'مشهد', 'اصفهان', 'شیراز', 'تبریز', 'اهواز', 'قم', 'رشت', 'ساری', 'بجنورد', 'بیرجند', 'زاهدان', 'کرمان', 'بندرعباس', 'ارومیه', 'اراک', 'کرمانشاه', 'زنجان', 'سنندج', 'همدان', 'یزد', 'قزوین');
?>
<section class="pb-calc-card<?php echo $compact ? ' pb-calc-card--compact' : ''; ?>" id="pb-battery-calculator" data-pb-calculator>
    <div class="pb-section-header pb-calc-head">
        <h2 class="pb-section-title">
            <span>محاسبه‌گر آمپر باتری</span>
        </h2>
        <span class="pb-section-meta">سری L3 (۵۰ تا ۷۴ Ah)</span>
    </div>

    <?php if (!$compact) : ?>
        <p style="margin:0 0 12px; color:var(--pb-muted); font-size:0.9rem;">
            مدل خودرو خود را انتخاب یا جستجو کنید تا آمپر پیشنهادی شرکت باتری نیرومند به همراه محصول مناسب ووکامرس نمایش داده شود.
        </p>
    <?php endif; ?>

    <div class="pb-calc-controls">
        <div>
            <label for="pb-calc-search" class="pb-calc-label<?php echo $compact ? ' screen-reader-text' : ''; ?>"<?php echo $compact ? '' : ' style="display:block; font-size:0.84rem; font-weight:700; margin-bottom:6px;"'; ?>>
                جستجوی نام خودرو (مثلاً پژو ۲۰۶، دنا، شاهین، پراید)
            </label>
            <input type="search"
                   id="pb-calc-search"
                   class="pb-input"
                   placeholder="جستجوی نام خودرو (پژو ۲۰۶، دنا…)"
                   aria-label="جستجوی نام خودرو"
                   autocomplete="off"
                   data-calc-search>
            <div class="pb-search-hint" data-calc-search-hint aria-live="polite" hidden></div>
        </div>
        <div>
            <label for="pb-calc-select" class="pb-calc-label<?php echo $compact ? ' screen-reader-text' : ''; ?>"<?php echo $compact ? '' : ' style="display:block; font-size:0.84rem; font-weight:700; margin-bottom:6px;"'; ?>>
                انتخاب مستقیم خودرو
            </label>
            <select id="pb-calc-select" class="pb-select" aria-label="انتخاب مدل خودرو" data-calc-select>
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
            <?php echo $compact ? 'سیستم صوتی (+۵)' : 'سیستم صوتی سنگین (+۵ آمپر)'; ?>
        </button>
        <button type="button" class="pb-opt-chip" data-calc-toggle="options" aria-pressed="false">
            <?php echo $compact ? 'آپشن برقی (+۵)' : 'آپشن و مصرف برق بالا (+۵ آمپر)'; ?>
        </button>
        <button type="button" class="pb-opt-chip" data-calc-toggle="cold" aria-pressed="false">
            <?php echo $compact ? 'هوای سرد (+۴)' : 'آب‌و‌هوای سرد (+۴ آمپر)'; ?>
        </button>
    </div>

    <?php if (!$compact) : ?>
        <div class="pb-calc-delivery" data-calc-delivery>
            <div class="pb-calc-delivery-head">
                <strong class="pb-calc-delivery-title">محل سکونت و تحویل باتری</strong>
                <span class="pb-calc-delivery-sub">استان و شهر محل سکونت خود را انتخاب کنید تا باتری برای تحویل در همان منطقه هماهنگ شود.</span>
            </div>
            <div class="pb-calc-delivery-grid">
                <div>
                    <label for="<?php echo esc_attr($calc_uid); ?>-province">استان محل سکونت / تحویل</label>
                    <select id="<?php echo esc_attr($calc_uid); ?>-province" class="pb-select" data-calc-province autocomplete="address-level1">
                        <option value="">انتخاب استان…</option>
                        <?php foreach ($provinces as $province) : ?>
                            <option value="<?php echo esc_attr($province); ?>"><?php echo esc_html($province); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="<?php echo esc_attr($calc_uid); ?>-city">شهر محل سکونت / تحویل</label>
                    <input type="text" id="<?php echo esc_attr($calc_uid); ?>-city" class="pb-input" placeholder="نام شهر" autocomplete="address-level2" list="<?php echo esc_attr($calc_uid); ?>-cities" data-calc-city>
                </div>
            </div>
            <datalist id="<?php echo esc_attr($calc_uid); ?>-cities">
                <?php foreach ($calc_cities as $city) : ?>
                    <option value="<?php echo esc_attr($city); ?>"></option>
                <?php endforeach; ?>
            </datalist>
            <p class="pb-calc-delivery-note" data-calc-delivery-note aria-live="polite">برای نمایش محل تحویل، استان و شهر محل سکونت را انتخاب کنید.</p>
        </div>
    <?php endif; ?>

    <div class="pb-calc-result" data-calc-result aria-live="polite">
        <div class="pb-calc-result-main">
            <div class="pb-ah-badge<?php echo $compact ? '' : ' pb-ah-badge--lg'; ?>">
                <strong data-calc-ah>۶۰</strong>
                <span>Ah L3</span>
            </div>
            <div class="pb-calc-result-text">
                <div class="pb-calc-result-title" data-calc-title>
                    پیشنهاد برای خودروی انتخاب‌شده
                </div>
                <div class="pb-calc-result-specs" data-calc-specs>
                    در حال محاسبه بهترین باتری سری L3...
                </div>
                <div class="pb-calc-result-note" data-calc-note></div>
            </div>
        </div>

        <div class="pb-calc-result-side">
            <div class="pb-calc-price pb-mono" data-calc-price>—</div>
            <div class="pb-calc-actions">
                <a href="<?php echo esc_url($shop_url); ?>" class="pb-pill-btn phosphor" data-calc-buy>
                    افزودن به سبد خرید
                </a>
                <?php if (!$compact) : ?>
                    <a href="<?php echo esc_url($adv_url); ?>" class="pb-pill-btn" data-calc-ask>
                        پرسش از مشاور سریع
                    </a>
                <?php else : ?>
                    <a href="<?php echo esc_url($adv_url); ?>" class="pb-pill-btn" data-calc-ask hidden tabindex="-1" aria-hidden="true">پرسش از مشاور سریع</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
