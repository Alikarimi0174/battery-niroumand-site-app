<?php
/**
 * WooCommerce Loop Product Card Override
 *
 * @package niroumand-battery
 */
defined('ABSPATH') || exit;

global $product;

if (empty($product) || !$product->is_visible()) {
    return;
}

get_template_part('template-parts/product-card', null, array('product' => $product));
