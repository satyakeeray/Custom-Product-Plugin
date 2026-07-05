<?php
/**
 * Register ACF fields for custom products.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register sample ACF fields for the custom-product post type.
 *
 * @return void
 */
function cpp_register_acf_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'                   => 'group_custom_product_fields',
			'title'                 => __( 'Custom Product Details', 'custom-product-plugin' ),
			'fields'                => array(
				array(
					'key'               => 'field_product_subtitle',
					'label'             => __( 'Product Subtitle', 'custom-product-plugin' ),
					'name'              => 'product_subtitle',
					'type'              => 'text',
					'instructions'      => __( 'Enter a short subtitle.', 'custom-product-plugin' ),
					'required'          => 0,
					'default_value'     => '',
				),
				array(
					'key'               => 'field_product_short_description',
					'label'             => __( 'Product Short Description', 'custom-product-plugin' ),
					'name'              => 'product_short_description',
					'type'              => 'textarea',
					'instructions'      => __( 'Enter a short description.', 'custom-product-plugin' ),
					'required'          => 0,
					'default_value'     => '',
				),
			),
			'location'              => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'custom-product',
					),
				),
			),
			'menu_order'            => 0,
			'position'              => 'normal',
			'style'                 => 'default',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
			'hide_on_screen'        => array(),
			'active'                => true,
			'description'           => '',
		)
	);
}
