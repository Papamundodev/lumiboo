<?php

/**
 * The template for displaying product content in the single-product.php template
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.6.0
 */

defined('ABSPATH') || exit;

global $product;

$product_id = $product->get_id();

/**
 * Hook: woocommerce_before_single_product.
 *
 * @hooked woocommerce_output_all_notices - 10
 */
do_action('woocommerce_before_single_product');

if (post_password_required()) {
	echo get_the_password_form(); // WPCS: XSS ok.
	return;
}
?>
<div id="product-<?php the_ID(); ?>" <?php wc_product_class('', $product); ?>>

	<?php // Hero (colored band): open the hero wrapper here, close it after .summary 
	?>

	<div class="hero-container">

		<?php // Hero left: product image → woocommerce/single-product/product-image.php 
		?>

		<div class="hero-wrapper">

			<?php
			/**
			 * Hook: woocommerce_before_single_product_summary.
			 *
			 * @hooked woocommerce_show_product_sale_flash - 10
			 * @hooked woocommerce_show_product_images - 20
			 */
			do_action('woocommerce_before_single_product_summary');
			?>

			<?php // Hero right: title → title.php, intro → Woocommerce::renderBookingIntro(), booking form → single-product/add-to-cart/booking.php 
			?>
			<div class="summary entry-summary">

				<?php
				/**
				 * Hook: woocommerce_single_product_summary.
				 *
				 * @hooked woocommerce_template_single_title - 5
				 * @hooked Woocommerce::renderBookingIntro - 6
				 * @hooked woocommerce_template_single_rating - 10
				 * @hooked woocommerce_template_single_add_to_cart - 30
				 * @hooked woocommerce_template_single_sharing - 50
				 * @hooked WC_Structured_Data::generate_product_data() - 60
				 */
				do_action('woocommerce_single_product_summary');
				?>
			</div>
		</div>
	</div>
	<?php get_template_part('partials/product/reassurance', null, ['section_reassurance' => get_field('section_reassurance', $product_id) ?: []]); ?>

	<?php get_template_part('partials/product/features', null, ['section_features' => get_field('section_features', $product_id) ?: []]); ?>

	<?php get_template_part('partials/section/accordion', null, ['section_accordion' => get_field('section_accordion', $product_id) ?: []]); ?>

	<?php get_template_part('partials/section/gallery', null, ['section_gallery' => get_field('section_gallery', $product_id) ?: []]); ?>

	<?php get_template_part('partials/product/how', null, ['section_how' => get_field('section_how', $product_id) ?: []]); ?>

	<?php get_template_part('partials/section/banner', null, ['section_banner' => get_field('section_banner', $product_id) ?: []]); ?>

	<?php get_template_part('partials/product/events', null, ['section_events' => get_field('section_events', $product_id) ?: []]); ?>

	<?php get_template_part('partials/section/reviews', null, ['section_reviews' => get_field('section_reviews', $product_id) ?: []]); ?>

	<?php
	remove_action('woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20);
	/**
	 * Hook: woocommerce_after_single_product_summary.
	 */
	do_action('woocommerce_after_single_product_summary');
	?>
</div>

<?php do_action('woocommerce_after_single_product'); ?>