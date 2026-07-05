<?php
/**
 * Shared utility functions for the plugin.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get an array of product IDs used by the custom products page template.
 *
 * @return array<int>
 */
function cpp_get_displayed_product_ids() {
	return array( 40, 49, 18, 24 );
}
