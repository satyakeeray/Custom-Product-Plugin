<?php
/**
 * Frontend behavior for custom products.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Redirect single custom product URLs to a 404 page.
 *
 * @return void
 */
function cpp_redirect_custom_product_single() {
	if ( is_singular( 'custom-product' ) ) {
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
		nocache_headers();
	}
}
