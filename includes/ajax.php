<?php
/**
 * AJAX handlers for future enhancements.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return a simple list of custom products via AJAX.
 *
 * @return void
 */
function cpp_ajax_get_products() {
	check_ajax_referer( 'cpp_ajax_nonce', 'nonce' );

	$args = array(
		'post_type'      => 'custom-product',
		'posts_per_page' => 6,
		'no_found_rows'  => true,
		'orderby'        => 'date',
		'order'          => 'DESC',
	);

	$query = new WP_Query( $args );
	$products = array();

	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			$products[] = array(
				'id'    => get_the_ID(),
				'title' => get_the_title(),
				'link'  => get_permalink(),
			);
		}
		wp_reset_postdata();
	}

	wp_send_json_success( $products );
}
