<?php
/**
 * ProductCarousel — section header (with arrows) + horizontal RTL scroll-snap carousel.
 *
 * Args: id, title, subtitle, kicker, link_url, link_label, heading_id, products (WC_Product[]), seeds (array), show_stock (bool)
 *
 * @package niroumand-battery
 */
if (!defined('ABSPATH')) {
    exit;
}

$products   = isset($args['products']) && is_array($args['products']) ? $args['products'] : array();
$seeds      = isset($args['seeds']) && is_array($args['seeds']) ? $args['seeds'] : array();
if (empty($products) && empty($seeds)) {
    return;
}
$carousel_id = isset($args['id']) ? sanitize_html_class((string) $args['id']) : 'products-carousel';
$heading_id  = isset($args['heading_id']) ? (string) $args['heading_id'] : $carousel_id . '-title';
$show_stock  = !empty($args['show_stock']);
$variant     = isset($args['variant']) ? sanitize_html_class((string) $args['variant']) : 'default';
?>
<section class="isp-section isp-carousel-section isp-carousel-section--<?php echo esc_attr($variant); ?>" aria-labelledby="<?php echo esc_attr($heading_id); ?>">
    <div class="pb-container">
        <?php
        get_template_part('template-parts/home/section-header', null, array(
            'title'      => isset($args['title']) ? $args['title'] : '',
            'subtitle'   => isset($args['subtitle']) ? $args['subtitle'] : '',
            'kicker'     => isset($args['kicker']) ? $args['kicker'] : '',
            'link_url'   => isset($args['link_url']) ? $args['link_url'] : '',
            'link_label' => isset($args['link_label']) ? $args['link_label'] : 'مشاهده همه',
            'nav_target' => $carousel_id,
            'heading_id' => $heading_id,
        ));
        ?>
        <div class="isp-carousel" data-carousel data-reveal>
            <div class="isp-carousel-track" id="<?php echo esc_attr($carousel_id); ?>" data-carousel-track>
                <?php
                if (!empty($products)) {
                    foreach ($products as $wc_prod) {
                        get_template_part('template-parts/product-card', null, array(
                            'product'    => $wc_prod,
                            'show_stock' => $show_stock,
                        ));
                    }
                } else {
                    foreach ($seeds as $seed_item) {
                        get_template_part('template-parts/product-card', null, array(
                            'seed'       => $seed_item,
                            'show_stock' => $show_stock,
                        ));
                    }
                }
                ?>
            </div>
        </div>
    </div>
</section>
