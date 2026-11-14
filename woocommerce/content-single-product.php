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
	<?php // Under hero: links + Google rating bar 
	?>

	<?php // Section "Caractéristiques produit" (3 icons) 
	?>

	<?php // Section accordion (Impressions / Galerie en ligne / Accessoires / Livraison / Installation) + button 
	?>

	<?php // Section photo gallery (oval images) 
	?>

	<?php // Section "Comment ça marche ?" (image + 4 steps + button) 
	?>

	<?php // Section "Ils nous font confiance" (logos) 
	?>

	<?php // Section "Pour quel événement réserver" (5 icons) 
	?>

	<?php // Section "Ils ont choisi notre photobooth" (reviews) 
	?>

	<?php // Section FAQ 
	?>

	<?php // Section "Une question avant de réserver ?" (form + image) 
	?>

	<?php
	/**
	 * Hook: woocommerce_after_single_product_summary.
	 *
	 * @hooked woocommerce_output_related_products - 20
	 */
	do_action('woocommerce_after_single_product_summary');
	?>
</div>

<?php do_action('woocommerce_after_single_product'); ?>