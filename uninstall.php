<?php
/**
 * Uninstall handler for the Custom Product Plugin.
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

$custom_posts = get_posts(
	array(
		'post_type'      => 'custom-product',
		'posts_per_page'  => -1,
		'fields'          => 'ids',
		'post_status'    => 'any',
	)
);

foreach ( $custom_posts as $post_id ) {
	wp_delete_post( $post_id, true );
}

delete_option( 'cpp_settings_option' );
