<?php
/**
 * Theme Footer — iShop-inspired light footer with Gonbad & Kalaleh branches and PWA install action.
 *
 * @package niroumand-battery
 */
if (!defined('ABSPATH')) {
    exit;
}

$branches     = niroumand_get_branches();
$woo_active   = class_exists('WooCommerce');
$shop_url     = $woo_active ? wc_get_page_permalink('shop') : home_url('/');
$advisor_page = get_page_by_path('quick-advisor');
$advisor_url  = $advisor_page ? get_permalink($advisor_page) : home_url('/quick-advisor/');
$dash_page    = get_page_by_path('dashboard');
$dash_url     = $dash_page ? get_permalink($dash_page) : home_url('/dashboard/');
$logo_url     = get_template_directory_uri() . '/assets/images/img_brand_logo.png';
?>
</main>

<footer class="pb-footer isp-footer">
    <div class="pb-container">
        <div class="pb-footer-grid isp-footer-grid">
            <div class="isp-footer-col isp-footer-about">
                <a href="<?php echo esc_url(niroumand_home_url()); ?>" class="isp-footer-brand">
                    <span class="isp-brand-logo">
                        <img src="<?php echo esc_url($logo_url); ?>" alt="لوگوی شرکت باتری نیرومند" width="52" height="52" loading="lazy">
                    </span>
                    <span>
                        <strong>باتری نیرومند</strong>
                        <span>اعتماد، قدرت، حرکت</span>
                    </span>
                </a>
                <p>
                    فروش و نصب تخصصی باتری‌های سری <span class="pb-mono">L3</span> (۵۰، ۵۵، ۶۰، ۶۶، ۷۰ و ۷۴ آمپر) با گارانتی رسمی شرکت باتری نیرومند از طریق فروشگاه آنلاین ووکامرس.
                </p>
                <button type="button" class="isp-install-btn" data-pwa-install hidden>
                    <svg viewBox="0 0 24 24" width="17" height="17" aria-hidden="true" focusable="false">
                        <path d="M12 4v11m0 0 4-4m-4 4-4-4M5 19.5h14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span>نصب اپلیکیشن باتری نیرومند</span>
                </button>
            </div>

            <div class="isp-footer-col">
                <h4>نشانی شعب رسمی</h4>
                <?php foreach ($branches as $branch) : ?>
                    <p class="isp-footer-branch">
                        <strong><?php echo esc_html($branch['title']); ?>:</strong>
                        <?php echo esc_html($branch['address']); ?>
                    </p>
                <?php endforeach; ?>
            </div>

            <div class="isp-footer-col">
                <h4>دسترسی سریع</h4>
                <ul class="isp-footer-links">
                    <li><a href="<?php echo esc_url($shop_url); ?>">فروشگاه و محصولات L3</a></li>
                    <li><a href="<?php echo esc_url($advisor_url); ?>">مشاوره سریع و محاسبه‌گر آمپر</a></li>
                    <li><a href="<?php echo esc_url($dash_url); ?>">داشبورد سفارش‌ها و انبار</a></li>
                    <li><a href="<?php echo esc_url(niroumand_home_url() . '#amazing-offers'); ?>">پیشنهاد شگفت‌انگیز هفته</a></li>
                    <li><a href="<?php echo esc_url(home_url('/special-offers/')); ?>">پیشنهادهای ویژه</a></li>
                    <li><a href="<?php echo esc_url(home_url('/battery-finder/')); ?>">انتخاب باتری بر اساس خودرو</a></li>
                    <li><a href="<?php echo esc_url(home_url('/faq/')); ?>">سوالات متداول</a></li>
                    <li><a href="<?php echo esc_url(home_url('/warranty/')); ?>">گارانتی و پشتیبانی</a></li>
                    <li><a href="<?php echo esc_url(home_url('/brands/')); ?>">برندهای باتری</a></li>
                    <li><a href="<?php echo esc_url(home_url('/about/')); ?>">درباره ما</a></li>
                    <li><a href="<?php echo esc_url(home_url('/contact/')); ?>">تماس با ما</a></li>
                </ul>
            </div>

            <div class="isp-footer-col">
                <h4>خدمات مشتریان</h4>
                <ul class="isp-footer-badges">
                    <li>گارانتی رسمی ۱۲ تا ۱۸ ماه</li>
                    <li>ارسال سریع به سراسر ایران</li>
                    <li>تست دینام رایگان در شعب</li>
                    <li>پشتیبانی و مشاوره تخصصی</li>
                </ul>
            </div>
        </div>

        <div class="pb-footer-bottom">
            <span>© <?php echo esc_html(niroumand_fa_digits(niroumand_jalali_year())); ?> شرکت باتری نیرومند (<?php echo esc_html(wp_parse_url(home_url('/'), PHP_URL_HOST)); ?>) — تمامی حقوق محفوظ است.</span>
            <span class="pb-mono">POWERFUL BATTERY • WORDPRESS + WOOCOMMERCE</span>
        </div>
    </div>
</footer>

<!-- Product specs modal (v2.3.0) — populated from card data attributes -->
<div class="nb-specs-backdrop" id="nbSpecsBackdrop" hidden>
    <div class="nb-specs-modal" role="dialog" aria-modal="true" aria-labelledby="nbSpecsTitle" id="nbSpecsModal">
        <button type="button" class="nb-specs-close" id="nbSpecsClose" aria-label="بستن">
            <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg>
        </button>
        <h3 class="nb-specs-title" id="nbSpecsTitle"></h3>
        <p class="nb-specs-brand" id="nbSpecsBrand"></p>
        <div class="nb-specs-rows" id="nbSpecsRows"></div>
        <p class="nb-specs-price" id="nbSpecsPrice"></p>
        <div class="nb-specs-actions">
            <div class="nb-qty" aria-label="انتخاب تعداد">
                <button type="button" class="nb-qty-btn" id="nbQtyMinus" aria-label="کم کردن تعداد">−</button>
                <span class="nb-qty-val" id="nbQtyVal" aria-live="polite">۱</span>
                <button type="button" class="nb-qty-btn" id="nbQtyPlus" aria-label="اضافه کردن تعداد">+</button>
            </div>
            <a href="#" class="nb-specs-buy" id="nbSpecsBuy" rel="nofollow">افزودن به سبد خرید</a>
            <a href="#" class="nb-specs-view" id="nbSpecsView">مشاهده صفحه محصول</a>
            <a href="#" class="nb-specs-cart" id="nbSpecsCart">نمایش سبد خرید</a>
        </div>
    </div>
</div>

<?php wp_footer(); ?>
</body>
</html>
