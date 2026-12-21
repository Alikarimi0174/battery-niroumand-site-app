<?php
/**
 * Single Post Template — blog article layout (v2.3.0)
 *
 * @package niroumand-battery
 */
get_header();
?>
<section class="pb-section nb-article-section">
    <?php
    while (have_posts()) :
        the_post();
        $cats = get_the_category();
        ?>
        <article <?php post_class('pb-card nb-article'); ?>>
            <?php if (!empty($cats)) : ?>
                <span class="isp-kicker"><?php echo esc_html($cats[0]->name); ?></span>
            <?php endif; ?>
            <h1 class="nb-article-title"><?php the_title(); ?></h1>
            <p class="nb-article-meta">
                <?php echo esc_html(function_exists('niroumand_jalali_date') ? niroumand_jalali_date(get_the_date('Y-m-d')) : get_the_date()); ?>
                • <?php echo esc_html(get_the_author()); ?>
            </p>
            <?php if (has_post_thumbnail()) : ?>
                <figure class="nb-article-cover"><?php the_post_thumbnail('large', array('loading' => 'lazy')); ?></figure>
            <?php endif; ?>
            <div class="pb-page-content nb-article-content">
                <?php the_content(); ?>
            </div>
            <?php
            $tags = get_the_tags();
            if ($tags) :
                ?>
                <p class="nb-article-tags">
                    <?php foreach ($tags as $tag) : ?>
                        <a href="<?php echo esc_url(get_tag_link($tag)); ?>">#<?php echo esc_html($tag->name); ?></a>
                    <?php endforeach; ?>
                </p>
            <?php endif; ?>
        </article>

        <?php
        $related = get_posts(array(
            'post_type' => 'product',
            'posts_per_page' => 4,
            'post_status' => 'publish',
            'ignore_sticky_posts' => true,
        ));
        if (!empty($related)) :
            ?>
            <div class="nb-article-related">
                <h2>محصولات مرتبط سری L3</h2>
                <div class="pb-woo-grid">
                    <?php foreach ($related as $rel) : ?>
                        <?php get_template_part('template-parts/product-card', null, array('product' => wc_get_product($rel->ID))); ?>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    <?php endwhile; ?>
</section>
<?php
get_footer();
