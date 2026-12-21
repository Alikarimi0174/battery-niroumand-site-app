<?php
/**
 * Fallback Index Template — search results, blog & archives.
 *
 * Renders WooCommerce products with the shared premium product card and other
 * posts as clean white article cards, under a consistent section heading.
 *
 * @package niroumand-battery
 */
get_header();

$is_search   = is_search();
$is_archive  = is_archive();
$is_blog     = is_home();
$heading     = 'آخرین مطالب باتری نیرومند';
$kicker      = 'مجله و اخبار';
$description = '';

if ($is_search) {
    $kicker      = 'نتایج جستجو';
    $heading     = 'نتایج جستجو برای «' . get_search_query(false) . '»';
    $description = 'محصولات، صفحات و مطالب مرتبط با جستجوی شما در فروشگاه باتری نیرومند.';
} elseif ($is_archive) {
    $kicker      = 'آرشیو مطالب';
    $heading     = wp_strip_all_tags(get_the_archive_title());
    $description = wp_strip_all_tags(get_the_archive_description());
} elseif ($is_blog) {
    $posts_page  = (int) get_option('page_for_posts');
    if ($posts_page) {
        $heading = get_the_title($posts_page);
    }
}
?>
<section class="pb-section isp-blog-section">
    <header class="isp-section-head isp-section-head--blog">
        <div class="isp-section-head-text">
            <span class="isp-kicker"><?php echo esc_html($kicker); ?></span>
            <h1 class="pb-section-title"><?php echo esc_html($heading); ?></h1>
            <?php if ($description !== '') : ?>
                <p class="isp-section-sub"><?php echo esc_html($description); ?></p>
            <?php endif; ?>
        </div>
    </header>

    <?php if (have_posts()) : ?>
        <div class="isp-product-grid isp-product-grid--archive">
            <?php
            while (have_posts()) :
                the_post();
                $post_type = get_post_type();
                if ($post_type === 'product' && function_exists('wc_get_product')) {
                    $wc_product = wc_get_product(get_the_ID());
                    if ($wc_product instanceof WC_Product) {
                        get_template_part('template-parts/product-card', null, array('product' => $wc_product));
                        continue;
                    }
                }
                ?>
                <article <?php post_class('pb-card isp-article-card'); ?>>
                    <span class="isp-kicker"><?php echo esc_html(get_post_type_object($post_type)->labels->singular_name ?? 'مطلب'); ?></span>
                    <h2 class="isp-article-title">
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h2>
                    <div class="isp-article-excerpt">
                        <?php the_excerpt(); ?>
                    </div>
                    <a class="isp-article-more" href="<?php the_permalink(); ?>">
                        <span>ادامه مطلب</span>
                        <svg viewBox="0 0 24 24" width="15" height="15" aria-hidden="true" focusable="false">
                            <path d="M19 12H5m6-6-6 6 6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                </article>
                <?php
            endwhile;
            ?>
        </div>
        <div class="isp-pagination">
            <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => 'قبلی', 'next_text' => 'بعدی')); ?>
        </div>
    <?php else : ?>
        <div class="pb-card isp-empty-state">
            <h2 class="pb-section-title">موردی یافت نشد</h2>
            <p>محتوای درخواستی در دسترس نیست. عبارت دیگری را جستجو کنید یا به <a href="<?php echo esc_url(home_url('/')); ?>">صفحه اصلی</a> بازگردید.</p>
        </div>
    <?php endif; ?>
</section>
<?php
get_footer();
