<?php
/**
 * Asset enqueueing for admin and frontend views.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Enqueue frontend assets when needed.
 *
 * @return void
 */
function cpp_enqueue_frontend_assets() {
	if ( is_admin() ) {
		return;
	}

	wp_enqueue_style(
		'cpp-frontend',
		CPP_PLUGIN_URL . 'assets/css/frontend.css',
		array(),
		filemtime( CPP_PLUGIN_DIR . 'assets/css/frontend.css' )
	);

	wp_enqueue_script(
		'cpp-frontend',
		CPP_PLUGIN_URL . 'assets/js/frontend.js',
		array( 'jquery' ),
		filemtime( CPP_PLUGIN_DIR . 'assets/js/frontend.js' ),
		true
	);

	wp_localize_script(
		'cpp-frontend',
		'cppFrontendData',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'cpp_ajax_nonce' ),
		)
	);
}

/**
 * Enqueue admin assets only on relevant screens.
 *
 * @param string $hook_suffix Current admin page slug.
 * @return void
 */
function cpp_enqueue_admin_assets( $hook_suffix ) {
	$screen = get_current_screen();
	$allowed_hooks = array( 'toplevel_page_custom-product-plugin', 'custom-product-plugin_page_custom-product-plugin-settings' );
	if ( ! $screen || ( 'custom-product' !== $screen->post_type && ! in_array( $hook_suffix, $allowed_hooks, true ) ) ) {
		return;
	}

	wp_enqueue_style(
		'cpp-admin',
		CPP_PLUGIN_URL . 'assets/css/admin.css',
		array(),
		filemtime( CPP_PLUGIN_DIR . 'assets/css/admin.css' )
	);

	wp_enqueue_script(
		'cpp-admin',
		CPP_PLUGIN_URL . 'assets/js/admin.js',
		array( 'jquery' ),
		filemtime( CPP_PLUGIN_DIR . 'assets/js/admin.js' ),
		true
	);
}
