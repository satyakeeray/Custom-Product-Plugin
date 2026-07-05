<?php
/**
 * Dependency checks and admin notices for Advanced Custom Fields.
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'is_plugin_active' ) ) {
	require_once ABSPATH . 'wp-admin/includes/plugin.php';
}

/**
 * Determine whether the ACF dependency is active.
 *
 * @return bool
 */
function cpp_is_acf_ready() {
	if ( defined( 'ACF_VERSION' ) ) {
		return true;
	}

	if ( function_exists( 'acf' ) || class_exists( 'ACF' ) ) {
		return true;
	}

	if ( is_plugin_active( 'advanced-custom-fields-pro/acf.php' ) || is_plugin_active( 'advanced-custom-fields/acf.php' ) ) {
		return true;
	}

	return false;
}

/**
 * Get a human-readable dependency status.
 *
 * @return string
 */
function cpp_get_dependency_status() {
	return cpp_is_acf_ready() ? __( 'Active', 'custom-product-plugin' ) : __( 'Inactive', 'custom-product-plugin' );
}

/**
 * Render the dependency notice when ACF is not active.
 *
 * @return void
 */
function cpp_render_acf_dependency_notice() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$user_id = get_current_user_id();
	if ( get_user_meta( $user_id, 'cpp_dismiss_acf_notice', true ) ) {
		return;
	}

	$dismiss_url = wp_nonce_url( add_query_arg( 'cpp_dismiss_acf_notice', '1' ), 'cpp_dismiss_acf_notice' );
	printf(
		'<div class="notice notice-warning is-dismissible"><p>%s</p><p><a href="%s">%s</a></p></div>',
		esc_html__( 'Custom Product Plugin requires the Advanced Custom Fields (ACF) plugin to be active before the custom product post type, fields, templates, and admin screens can be used.', 'custom-product-plugin' ),
		esc_url( $dismiss_url ),
		esc_html__( 'Dismiss this notice', 'custom-product-plugin' )
	);
}

/**
 * Dismiss the dependency notice for the current user.
 *
 * @return void
 */
function cpp_handle_acf_notice_dismiss() {
	if ( ! isset( $_GET['cpp_dismiss_acf_notice'] ) ) {
		return;
	}

	if ( ! check_admin_referer( 'cpp_dismiss_acf_notice' ) ) {
		return;
	}

	$user_id = get_current_user_id();
	if ( $user_id ) {
		update_user_meta( $user_id, 'cpp_dismiss_acf_notice', 1 );
	}
}
