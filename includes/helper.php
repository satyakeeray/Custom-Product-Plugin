<?php
/**
 * Helper functions for rendering custom product data.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get the product subtitle for a given post.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function cpp_get_product_subtitle( $post_id = 0 ) {
	$post_id = absint( $post_id ? $post_id : get_the_ID() );
	if ( ! $post_id ) {
		return '';
	}

	if ( function_exists( 'get_field' ) ) {
		$value = get_field( 'product_subtitle', $post_id );
		return sanitize_text_field( (string) $value );
	}

	return sanitize_text_field( (string) get_post_meta( $post_id, 'product_subtitle', true ) );
}

/**
 * Get the product description for a given post.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function cpp_get_product_description( $post_id = 0 ) {
	$post_id = absint( $post_id ? $post_id : get_the_ID() );
	if ( ! $post_id ) {
		return '';
	}

	if ( function_exists( 'get_field' ) ) {
		$value = get_field( 'product_short_description', $post_id );
		return wp_kses_post( (string) $value );
	}

	return wp_kses_post( (string) get_post_meta( $post_id, 'product_short_description', true ) );
}

/**
 * Get a product thumbnail HTML for a given post.
 *
 * @param int $post_id Post ID.
 * @param string|array $size Thumbnail size.
 * @return string
 */
function cpp_get_product_thumbnail( $post_id = 0, $size = 'medium' ) {
	$post_id = absint( $post_id ? $post_id : get_the_ID() );
	if ( ! $post_id || ! has_post_thumbnail( $post_id ) ) {
		return '';
	}

	return get_the_post_thumbnail( $post_id, $size, array( 'class' => 'cpp-product-thumbnail', 'loading' => 'lazy' ) );
}

/**
 * Get the product permalink.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function cpp_get_product_link( $post_id = 0 ) {
	$post_id = absint( $post_id ? $post_id : get_the_ID() );
	if ( ! $post_id ) {
		return '';
	}

	return esc_url( get_permalink( $post_id ) );
}
