<?php
/**
 * Fallback Index Template
 *
 * @package niroumand-battery
 */
get_header();
?>
<section class="pb-section">
    <?php if (have_posts()) : ?>
        <div class="pb-woo-grid">
            <?php
            while (have_posts()) :
                the_post();
                ?>
                <article <?php post_class('pb-card'); ?>>
                    <h2 style="font-size:1.15rem; margin-bottom:8px;">
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h2>
                    <div style="color:var(--pb-muted); font-size:0.9rem;">
                        <?php the_excerpt(); ?>
                    </div>
                </article>
                <?php
            endwhile;
            ?>
        </div>
        <div style="margin-top:20px;">
            <?php the_posts_pagination(); ?>
        </div>
    <?php else : ?>
        <div class="pb-card">
            <h1 class="pb-section-title">موردی یافت نشد</h1>
            <p style="color:var(--pb-muted);">محتوای درخواستی در دسترس نیست. لطفاً به <a href="<?php echo esc_url(home_url('/')); ?>" style="color:var(--pb-accent-text); font-weight:700;">صفحه اصلی</a> بازگردید.</p>
        </div>
    <?php endif; ?>
</section>
<?php
get_footer();
