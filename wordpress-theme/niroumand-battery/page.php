<?php
/**
 * Standard Page Template
 *
 * @package niroumand-battery
 */
get_header();
?>
<section class="pb-section">
    <?php
    if (have_posts()) :
        while (have_posts()) :
            the_post();
            ?>
            <article <?php post_class('pb-card'); ?>>
                <h1 class="pb-section-title" style="font-size:1.55rem; margin-bottom:14px;"><?php the_title(); ?></h1>
                <div class="pb-page-content">
                    <?php the_content(); ?>
                </div>
            </article>
            <?php
        endwhile;
    endif;
    ?>
</section>
<?php
get_footer();
