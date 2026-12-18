<?php

/**
 * Single Product title
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/title.php.
 *
 * @see        https://woocommerce.com/document/template-structure/
 * @package    WooCommerce\Templates
 * @version    1.6.4
 */

if (! defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

$single_product_title = get_field('single_product_title', get_the_ID());
if ($single_product_title) {
	echo '<h1 id="section-intro-title" class="product_title entry-title">' . strip_tags($single_product_title, '<strong>') . '</h1>';
} else {
	the_title('<h1 id="section-intro-title" class="product_title entry-title">', '</h1>');
}
