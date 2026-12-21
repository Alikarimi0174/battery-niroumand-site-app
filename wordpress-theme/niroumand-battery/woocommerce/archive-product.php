<?php
/**
 * WooCommerce Product Archive / Shop Page (v2.3.0)
 * Filter sidebar (vehicle, capacity, type, brand, price) + sorting + product grid.
 * Search results keep the dedicated heading + grid.
 *
 * @package niroumand-battery
 */
defined('ABSPATH') || exit;

get_header('shop');

$shop_url     = class_exists('WooCommerce') ? wc_get_page_permalink('shop') : home_url('/');
$catalog_seed = niroumand_get_l3_catalog();
$current_term = is_tax('product_cat') ? get_queried_object() : null;
$current_slug = ($current_term && isset($current_term->slug)) ? $current_term->slug : '';
$is_search    = is_search();
$is_shop      = is_shop();
$archive_title = $is_shop ? 'فروشگاه باتری نیرومند' : wp_strip_all_tags(woocommerce_page_title(false));
if ($is_search) {
    $archive_title = 'نتایج جستجو برای «' . get_search_query(false) . '»';
}
$filters = niroumand_shop_filter_params();
$has_filters = !empty($filters['ah']) || $filters['type'] || $filters['brand'] || $filters['car'] || $filters['min'] > 0 || $filters['max'] > 0;
$cars = niroumand_get_car_profiles();
$brands = array('باتری نیرومند');
$sorts = array(
    ''             => 'مرتبط‌ترین',
    'price_low'    => 'ارزان‌ترین',
    'price_high'   => 'گران‌ترین',
    'bestselling'  => 'پرفروش‌ترین',
    'newest'       => 'جدیدترین',
);

remove_action('woocommerce_before_shop_loop', 'woocommerce_result_count', 20);
remove_action('woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30);
?>
<section class="pb-section pb-shop-section<?php echo $is_search ? ' is-search' : ''; ?>">
    <?php niroumand_render_breadcrumbs(); ?>
    <div class="pb-section-header">
        <div>
            <h1 class="pb-section-title" style="font-size:1.6rem;">
                <?php echo esc_html($archive_title); ?>
            </h1>
            <p style="margin:4px 0 0; color:var(--pb-muted); font-size:0.9rem;">
                <?php if ($is_search) : ?>
                    <?php echo esc_html('جستجوی محصولات سری L3 باتری نیرومند — برای مشاهده همه محصولات می‌توانید به فروشگاه بروید.'); ?>
                <?php else : ?>
                    فروشگاه رسمی ووکامرس شرکت باتری نیرومند — سری <span class="pb-mono">L3</span> (۵۰، ۵۵، ۶۰، ۶۶، ۷۰ و ۷۴ آمپر)
                <?php endif; ?>
            </p>
        </div>
        <?php if ($is_search) : ?>
            <a href="<?php echo esc_url($shop_url); ?>" class="isp-view-all">مشاهده همه محصولات فروشگاه</a>
        <?php endif; ?>
    </div>

    <?php if (!$is_search) : ?>
        <?php get_template_part('template-parts/calculator'); ?>

        <div class="nb-shop-layout">
            <aside class="nb-filters" id="nbFilters" aria-label="فیلتر محصولات">
                <div class="nb-filters-head">
                    <h2>فیلتر محصولات</h2>
                    <?php if ($has_filters) : ?>
                        <a href="<?php echo esc_url($shop_url); ?>" class="nb-filters-clear">حذف همه فیلترها</a>
                    <?php endif; ?>
                </div>
                <form method="get" action="<?php echo esc_url($shop_url); ?>" class="nb-filters-form">
                    <fieldset>
                        <legend>خودرو (ظرفیت پیشنهادی پایه)</legend>
                        <select name="nb_car" data-finder-select>
                            <option value="">همه خودروها</option>
                            <?php foreach ($cars as $car) : ?>
                                <option value="<?php echo esc_attr($car['id']); ?>" <?php selected($filters['car'], $car['id']); ?>>
                                    <?php echo esc_html($car['brand'] . ' — ' . $car['model']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </fieldset>

                    <fieldset>
                        <legend>ظرفیت باتری (آمپر)</legend>
                        <?php foreach ($catalog_seed as $item) : ?>
                            <label class="nb-check">
                                <input type="checkbox" name="nb_ah[]" value="<?php echo esc_attr($item['ah']); ?>" <?php checked(in_array((int) $item['ah'], $filters['ah'], true)); ?>>
                                <span><?php echo esc_html($item['ah']); ?> آمپر</span>
                            </label>
                        <?php endforeach; ?>
                    </fieldset>

                    <fieldset>
                        <legend>نوع باتری</legend>
                        <?php foreach (array('all' => 'همه', 'سیلد' => 'سیلد', 'اتمی' => 'اتمی', 'غیرسیلد' => 'غیرسیلد') as $val => $label) : ?>
                            <label class="nb-check">
                                <input type="radio" name="nb_type" value="<?php echo esc_attr($val); ?>" <?php checked($filters['type'] === $val || ($val === 'all' && $filters['type'] === '')); ?>>
                                <span><?php echo esc_html($label); ?></span>
                            </label>
                        <?php endforeach; ?>
                    </fieldset>

                    <fieldset>
                        <legend>برند</legend>
                        <select name="nb_brand">
                            <option value="all">همه برندها</option>
                            <?php foreach ($brands as $brand) : ?>
                                <option value="<?php echo esc_attr($brand); ?>" <?php selected($filters['brand'], $brand); ?>><?php echo esc_html($brand); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </fieldset>

                    <fieldset>
                        <legend>بازه قیمت (ریال)</legend>
                        <div class="nb-price-row">
                            <input type="number" name="nb_min" min="0" step="1000" dir="ltr" placeholder="از" value="<?php echo $filters['min'] > 0 ? esc_attr($filters['min']) : ''; ?>" aria-label="حداقل قیمت">
                            <span>تا</span>
                            <input type="number" name="nb_max" min="0" step="1000" dir="ltr" placeholder="تا" value="<?php echo $filters['max'] > 0 ? esc_attr($filters['max']) : ''; ?>" aria-label="حداکثر قیمت">
                        </div>
                    </fieldset>

                    <fieldset>
                        <legend>مرتب‌سازی</legend>
                        <select name="nb_sort">
                            <?php foreach ($sorts as $val => $label) : ?>
                                <option value="<?php echo esc_attr($val); ?>" <?php selected($filters['sort'], $val); ?>><?php echo esc_html($label); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </fieldset>

                    <button type="submit" class="nb-apply-btn pb-spring">اعمال فیلترها</button>
                    <?php if ($has_filters) : ?>
                        <a href="<?php echo esc_url($shop_url); ?>" class="nb-clear-btn">حذف همه فیلترها</a>
                    <?php endif; ?>
                </form>
            </aside>

            <div class="nb-shop-main">
                <button type="button" class="nb-filter-toggle pb-spring" data-filter-toggle aria-expanded="false" aria-controls="nbFilters">فیلترها و مرتب‌سازی</button>
                <?php if ($has_filters && wc_get_loop_prop('total')) : ?>
                    <p class="nb-result-note"><?php echo esc_html(niroumand_fa_digits(wc_get_loop_prop('total')) . ' محصول با فیلترهای انتخاب‌شده یافت شد.'); ?> <a href="<?php echo esc_url($shop_url); ?>">مشاهده همه</a></p>
                <?php endif; ?>
    <?php endif; ?>

    <?php
    if (woocommerce_product_loop()) {
        do_action('woocommerce_before_shop_loop');
        if ($is_search) {
            echo '<div class="pb-shop-toolbar">';
            woocommerce_result_count();
            woocommerce_catalog_ordering();
            echo '</div>';
        }
        echo '<div class="pb-woo-grid' . ($is_search ? ' pb-woo-grid--search' : '') . '">';
        if (wc_get_loop_prop('total')) {
            while (have_posts()) {
                the_post();
                do_action('woocommerce_shop_loop');
                wc_get_template_part('content', 'product');
            }
        }
        echo '</div>';
        do_action('woocommerce_after_shop_loop');
    } elseif ($is_search) {
        ?>
        <div class="pb-card isp-empty-state pb-shop-empty">
            <h2 class="pb-section-title">محصولی با این عبارت پیدا نشد</h2>
            <p>عبارت دیگری را جستجو کنید یا از میان محصولات سری L3 فروشگاه انتخاب کنید. برای مشاوره سریع هم می‌توانید به صفحه <a href="<?php echo esc_url(home_url('/quick-advisor/')); ?>">مشاوره سریع</a> بروید.</p>
            <a href="<?php echo esc_url($shop_url); ?>" class="pb-pill-btn phosphor pb-spring">مشاهده فروشگاه</a>
        </div>
        <?php
    } else {
        ?>
        <div class="pb-card" style="margin-bottom:16px;">
            <p style="margin:0; color:var(--pb-muted);">
                محصولی با فیلترهای انتخاب‌شده یافت نشد. <a href="<?php echo esc_url($shop_url); ?>" style="color:var(--pb-accent-text); font-weight:700;">حذف همه فیلترها</a>
                <?php if (current_user_can('manage_options')) : ?>
                    <a href="<?php echo esc_url(admin_url('admin.php?page=niroumand-setup')); ?>" style="color:var(--pb-accent-text); font-weight:700;">
                        از این بخش محصولات سری L3 را با یک کلیک ایجاد کنید.
                    </a>
                <?php endif; ?>
            </p>
        </div>
        <?php if (!$has_filters) : ?>
        <div class="pb-woo-grid">
            <?php
            foreach ($catalog_seed as $seed_item) {
                get_template_part('template-parts/product-card', null, array('seed' => $seed_item));
            }
            ?>
        </div>
        <?php endif; ?>
        <?php
    }
    ?>

    <?php if (!$is_search) : ?>
            </div>
        </div>
    <?php endif; ?>
</section>
<?php
get_footer('shop');
