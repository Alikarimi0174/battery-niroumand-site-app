<?php
/**
 * Single Product Template (Theme Override)
 *
 * Keeps the product page inside the theme's main container (no nested <main>)
 * and applies the theme card styling around WooCommerce single-product hooks.
 *
 * @package niroumand-battery
 */

defined('ABSPATH') || exit;

get_header('shop');

remove_action('woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10);
remove_action('woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10);
?>

<section class="pb-section single-product-section">
    <?php niroumand_render_breadcrumbs(); ?>
    <div class="pb-card woocommerce single-product-wrap">
        <?php do_action('woocommerce_before_main_content'); ?>

        <?php while (have_posts()) : ?>
            <?php the_post(); ?>
            <?php wc_get_template_part('content', 'single-product'); ?>

            <?php
            $specs = niroumand_get_product_specs(get_the_ID());
            $ah = (int) get_post_meta(get_the_ID(), '_nb_capacity_ah', true);
            $compatible = array();
            foreach (niroumand_get_car_profiles() as $profile) {
                if ((int) $profile['baseAh'] === $ah) {
                    $compatible[] = $profile;
                }
            }
            ?>
            <div class="nb-single-extra">
                <?php if (!empty($specs)) : ?>
                    <section class="nb-specs-table-wrap" aria-labelledby="nbSpecsTableTitle">
                        <h2 id="nbSpecsTableTitle">مشخصات فنی</h2>
                        <table class="nb-specs-table">
                            <tbody>
                            <?php foreach ($specs as $label => $value) : ?>
                                <tr><th scope="row"><?php echo esc_html($label); ?></th><td><?php echo esc_html($value); ?></td></tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </section>
                <?php endif; ?>

                <?php if (!empty($compatible)) : ?>
                    <section class="nb-compat-wrap" aria-labelledby="nbCompatTitle">
                        <h2 id="nbCompatTitle">خودروهای سازگار (ظرفیت پایه)</h2>
                        <ul class="nb-compat-list">
                            <?php foreach ($compatible as $profile) : ?>
                                <li><strong><?php echo esc_html($profile['brand'] . ' — ' . $profile['model']); ?></strong><span><?php echo esc_html($profile['note']); ?></span></li>
                            <?php endforeach; ?>
                        </ul>
                        <p class="nb-compat-note">سازگاری بر اساس ظرفیت پایه خودرو تأیید شده است؛ برای تیپ، سال ساخت و شرایط خاص خودرو، پیش از خرید با پشتیبانی هماهنگ کنید.</p>
                    </section>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>

        <?php do_action('woocommerce_after_main_content'); ?>
    </div>
</section>

<?php
get_footer('shop');
