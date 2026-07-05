<?php
/**
 * Template loading and theme override support.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Add the custom products page template to the theme page templates list.
 *
 * @param array $templates Existing theme templates.
 * @return array
 */
function cpp_add_custom_products_page_template( $templates ) {
	$templates['templates/page-custom-products.php'] = __( 'Custom Products', 'custom-product-plugin' );
	return $templates;
}

/**
 * Load a custom page template for the custom products page.
 *
 * @param string $template Current template path.
 * @return string
 */
function cpp_load_custom_products_template( $template ) {
	if ( ! is_page() ) {
		return $template;
	}

	$page_id = get_queried_object_id();
	$page_template = get_page_template_slug( $page_id );
	if ( 'templates/page-custom-products.php' !== $page_template ) {
		return $template;
	}

	$theme_template = locate_template( 'custom-product-plugin/page-custom-products.php' );
	if ( $theme_template ) {
		return $theme_template;
	}

	$plugin_template = CPP_PLUGIN_DIR . 'templates/page-custom-products.php';
	if ( file_exists( $plugin_template ) ) {
		return $plugin_template;
	}

	return $template;
}
