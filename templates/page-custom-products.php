<?php
/**
 * Template for displaying a curated list of custom products.
 *
 * Template Name: Custom Products
 */

defined( 'ABSPATH' ) || exit;

get_header();


?>

<main id="main" class="site-main cpp-custom-products-page" role="main">
	<div class="cpp-product-grid">
		<?php if ( function_exists( 'cpp_render_custom_products_page_content' ) ) { cpp_render_custom_products_page_content(); } ?>
	</div>
</main>

<?php
get_footer();
