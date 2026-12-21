<?php
/**
 * Template Name: انتخاب باتری بر اساس خودرو
 * Battery finder wizard (v2.3.0) — province/city are delivery location only;
 * compatibility comes from the verified car profiles (base Ah). Unverified
 * vehicles show an expert-confirmation message instead of a guess.
 *
 * @package niroumand-battery
 */
get_header();
$provinces = niroumand_get_ir_provinces();
$cars = niroumand_get_car_profiles();
$brands = array_values(array_unique(array_column($cars, 'brand')));
$years = range(1404, 1385);
?>
<section class="pb-section nb-finder-section">
    <?php niroumand_render_breadcrumbs(); ?>
    <header class="nb-page-head">
        <span class="isp-kicker">انتخاب باتری مناسب خودرو</span>
        <h1 class="pb-section-title">باتری مناسب خودروی شما را پیدا کنید</h1>
        <p>استان و شهر، محل تحویل شماست و در سازگاری باتری اثری ندارد. پس از انتخاب خودرو، ظرفیت پایه تأییدشده و محصول سازگار نمایش داده می‌شود؛ برای تیپ‌ها و شرایط خاص، با پشتیبانی هماهنگ کنید.</p>
    </header>

    <form class="pb-card nb-finder" id="nbFinderForm" novalidate>
        <ol class="nb-finder-steps">
            <li class="nb-step">
                <label for="nbProvince">۱. استان محل تحویل</label>
                <select id="nbProvince" data-nb-finder="province">
                    <option value="">انتخاب استان…</option>
                    <?php foreach ($provinces as $province) : ?>
                        <option value="<?php echo esc_attr($province); ?>"><?php echo esc_html($province); ?></option>
                    <?php endforeach; ?>
                </select>
            </li>
            <li class="nb-step">
                <label for="nbCity">۲. شهر محل تحویل</label>
                <input type="text" id="nbCity" data-nb-finder="city" placeholder="نام شهر را وارد کنید" disabled>
            </li>
            <li class="nb-step">
                <label for="nbBrand">۳. سازنده خودرو</label>
                <select id="nbBrand" data-nb-finder="brand" disabled>
                    <option value="">انتخاب سازنده…</option>
                    <?php foreach ($brands as $brand) : ?>
                        <option value="<?php echo esc_attr($brand); ?>"><?php echo esc_html($brand); ?></option>
                    <?php endforeach; ?>
                </select>
            </li>
            <li class="nb-step">
                <label for="nbModel">۴. مدل خودرو</label>
                <select id="nbModel" data-nb-finder="model" disabled>
                    <option value="">ابتدا سازنده را انتخاب کنید…</option>
                </select>
            </li>
            <li class="nb-step">
                <label for="nbYear">۵. سال ساخت (اختیاری)</label>
                <select id="nbYear" data-nb-finder="year" disabled>
                    <option value="">انتخاب سال…</option>
                    <?php foreach ($years as $year) : ?>
                        <option value="<?php echo esc_attr($year); ?>"><?php echo esc_html(niroumand_fa_digits($year)); ?></option>
                    <?php endforeach; ?>
                </select>
            </li>
            <li class="nb-step">
                <label for="nbTrim">۶. تیپ یا موتور (اختیاری)</label>
                <input type="text" id="nbTrim" data-nb-finder="trim" placeholder="مثلاً توربو، اتوماتیک…" disabled>
            </li>
        </ol>
        <p class="nb-finder-msg" id="nbFinderMsg" aria-live="polite"></p>
    </form>

    <div class="pb-card nb-finder-result" id="nbFinderResult" hidden>
        <h2 id="nbFinderResultTitle">نتیجه انتخاب</h2>
        <p class="nb-finder-loc" id="nbFinderLoc"></p>
        <div id="nbFinderResultBody"></div>
        <p class="nb-finder-note">این نتیجه بر اساس ظرفیت پایه ثبت‌شده برای خودروی انتخاب‌شده است. در صورت تفاوت تیپ یا تغییرات خودرو نسبت به حالت استاندارد، پیش از خرید با پشتیبانی هماهنگ کنید.</p>
        <div class="nb-finder-actions">
            <a class="pb-pill-btn phosphor pb-spring" id="nbFinderShopLink" href="<?php echo esc_url(home_url('/shop/')); ?>">مشاهده در فروشگاه</a>
            <button type="button" class="pb-pill-btn pb-spring" id="nbFinderReset">ویرایش انتخاب‌ها</button>
        </div>
    </div>

    <div class="pb-card nb-finder-help">
        <h2>خودروی شما در فهرست نیست؟</h2>
        <p>اگر مدل خودروی شما در مراحل بالا وجود ندارد، حدس نمی‌زنیم؛ با پشتیبانی تماس بگیرید تا باتری مناسب با بررسی دقیق خودرو پیشنهاد شود.</p>
        <a href="<?php echo esc_url(home_url('/quick-advisor/')); ?>" class="isp-view-all">مشاوره سریع آمپر</a>
    </div>
</section>
<?php
get_footer();
