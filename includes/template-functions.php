<?php
/**
 * Template rendering helpers for the custom products display.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get product IDs dynamically from the current page context or a provided list.
 *
 * @param array<int>|int|string $product_ids Product IDs to display.
 * @return array<int>
 */
function cpp_get_dynamic_product_ids( $product_ids = array() ) {
	return array_filter( array_map( 'absint', cpp_get_displayed_product_ids() ) );
}

/**
 * Render the custom products page template content.
 *
 * @param array<int>|int|string $product_ids Product IDs to display.
 * @return void
 */
function cpp_render_product_section( $product_id ) {
	$product_id = absint( $product_id );
	if ( ! $product_id ) {
		return;
	}

	$product = get_post( $product_id );
	if ( ! $product || 'custom-product' !== $product->post_type ) {
		return;
	}

	$GLOBALS['post'] = $product;
	setup_postdata( $product );
	include CPP_PLUGIN_DIR . 'templates/partials/product-card.php';
	wp_reset_postdata();
}

/**
 * Render the custom products grid using the shared product section template.
 *
 * @param array<int>|int|string $product_ids Product IDs to display.
 * @return void
 */
function cpp_render_products_grid( $product_ids = array() ) {
	$product_ids = cpp_get_dynamic_product_ids( $product_ids );
	if ( empty( $product_ids ) ) {
		return;
	}

	foreach ( $product_ids as $product_id ) {
		cpp_render_product_section( $product_id );
	}
}

/**
 * Render the custom products page content.
 * When Elementor is active and the page has content, render that content.
 * Otherwise fall back to the plugin's template-based rendering.
 *
 * @return void
 */
function cpp_render_custom_products_page_content() {
	if ( class_exists( '\Elementor\Plugin' ) ) {
		$content = apply_filters( 'the_content', get_the_content() );
		if ( ! empty( trim( wp_strip_all_tags( $content ) ) ) ) {
			echo $content;
			return;
		}
	}

	$product_ids = cpp_get_dynamic_product_ids();
	cpp_render_products_grid( $product_ids );
}
