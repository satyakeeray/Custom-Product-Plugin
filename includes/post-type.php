<?php
/**
 * Custom post type registration and list table enhancements.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the custom product post type.
 *
 * @return void
 */
function cpp_register_post_type() {
	$labels = array(
		'name'                  => _x( 'Custom Products', 'Post type general name', 'custom-product-plugin' ),
		'singular_name'         => _x( 'Custom Product', 'Post type singular name', 'custom-product-plugin' ),
		'menu_name'             => __( 'Custom Products', 'custom-product-plugin' ),
		'name_admin_bar'        => __( 'Custom Product', 'custom-product-plugin' ),
		'add_new'               => __( 'Add New', 'custom-product-plugin' ),
		'add_new_item'          => __( 'Add New Custom Product', 'custom-product-plugin' ),
		'new_item'              => __( 'New Custom Product', 'custom-product-plugin' ),
		'edit_item'             => __( 'Edit Custom Product', 'custom-product-plugin' ),
		'view_item'             => __( 'View Custom Product', 'custom-product-plugin' ),
		'all_items'             => __( 'All Custom Products', 'custom-product-plugin' ),
		'search_items'          => __( 'Search Custom Products', 'custom-product-plugin' ),
		'not_found'             => __( 'No custom products found.', 'custom-product-plugin' ),
		'not_found_in_trash'    => __( 'No custom products found in trash.', 'custom-product-plugin' ),
	);

	$args = array(
		'labels'             => $labels,
		'public'             => false,
		'publicly_queryable' => false,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'show_in_rest'       => true,
		'query_var'          => false,
		'rewrite'            => array( 'slug' => 'custom-product', 'with_front' => false ),
		'capability_type'    => 'post',
		'has_archive'        => false,
		'hierarchical'       => false,
		'menu_position'      => 25,
		'menu_icon'          => 'dashicons-cart',
		'supports'           => array( 'title', 'editor', 'thumbnail' ),
		'exclude_from_search'=> true,
	);

	register_post_type( 'custom-product', $args );
}

/**
 * Register the custom product list table enhancements.
 *
 * @return void
 */
function cpp_register_custom_product_admin_columns() {
	add_filter( 'manage_edit-custom-product_columns', 'cpp_manage_custom_product_columns' );
	add_action( 'manage_custom-product_posts_custom_column', 'cpp_render_custom_product_column_content', 10, 2 );
	add_action( 'pre_get_posts', 'cpp_sort_custom_product_admin_columns' );
}

/**
 * Add custom columns to the custom product list table.
 *
 * @param array $columns Existing columns.
 * @return array
 */
function cpp_manage_custom_product_columns( $columns ) {
	$new_columns = array();

	foreach ( $columns as $key => $value ) {
		$new_columns[ $key ] = $value;

		if ( 'title' === $key ) {
			$new_columns['thumbnail'] = __( 'Thumbnail', 'custom-product-plugin' );
		}
	}

	return $new_columns;
}

/**
 * Render the content for custom list table columns.
 *
 * @param string $column Column slug.
 * @param int    $post_id Post ID.
 * @return void
 */
function cpp_render_custom_product_column_content( $column, $post_id ) {
	$post_id = absint( $post_id );

	switch ( $column ) {
		case 'thumbnail':
			$thumbnail = cpp_get_product_thumbnail( $post_id, array( 80, 80 ) );
			if ( $thumbnail ) {
				echo '<a href="' . esc_url( get_edit_post_link( $post_id ) ) . '">' . $thumbnail . '</a>';
			}
			break;
	}
}

/**
 * Sort custom product admin columns by meta values where applicable.
 *
 * @param WP_Query $query The current query object.
 * @return void
 */
function cpp_sort_custom_product_admin_columns( $query ) {
	if ( ! is_admin() || ! $query->is_main_query() ) {
		return;
	}

	if ( 'custom-product' !== $query->get( 'post_type' ) ) {
		return;
	}

	$orderby = $query->get( 'orderby' );
	if ( 'subtitle' === $orderby ) {
		$query->set( 'meta_key', 'product_subtitle' );
		$query->set( 'orderby', 'meta_value' );
	}
}
