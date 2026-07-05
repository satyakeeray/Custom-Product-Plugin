<?php
/**
 * Admin screen helpers and menu registration.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the plugin admin menu.
 *
 * @return void
 */
function cpp_register_admin_menu() {
	add_menu_page(
		__( 'Custom Products', 'custom-product-plugin' ),
		__( 'Custom Products', 'custom-product-plugin' ),
		'manage_options',
		'custom-product-plugin',
		'cpp_render_settings_page',
		'dashicons-cart',
		25
	);

	add_submenu_page(
		'custom-product-plugin',
		__( 'Settings', 'custom-product-plugin' ),
		__( 'Settings', 'custom-product-plugin' ),
		'manage_options',
		'custom-product-plugin-settings',
		'cpp_render_settings_page'
	);
}

/**
 * Render the plugin settings page.
 *
 * @return void
 */
function cpp_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to access this page.', 'custom-product-plugin' ) );
	}

	$dependency_status = cpp_get_dependency_status();
	$version           = CPP_VERSION;
	?>
	<div class="wrap">
		<h1><?php echo esc_html__( 'Custom Products', 'custom-product-plugin' ); ?></h1>
		<p><?php echo esc_html__( 'Settings and information for the Custom Product Plugin.', 'custom-product-plugin' ); ?></p>
		<table class="form-table" role="presentation">
			<tbody>
				<tr>
					<th scope="row"><?php echo esc_html__( 'Plugin Information', 'custom-product-plugin' ); ?></th>
					<td><?php echo esc_html__( 'Custom Product Plugin', 'custom-product-plugin' ); ?></td>
				</tr>
				<tr>
					<th scope="row"><?php echo esc_html__( 'Version', 'custom-product-plugin' ); ?></th>
					<td><?php echo esc_html( $version ); ?></td>
				</tr>
				<tr>
					<th scope="row"><?php echo esc_html__( 'Dependency Status', 'custom-product-plugin' ); ?></th>
					<td><?php echo esc_html( $dependency_status ); ?></td>
				</tr>
				<tr>
					<th scope="row"><?php echo esc_html__( 'Future Settings Placeholder', 'custom-product-plugin' ); ?></th>
					<td><?php echo esc_html__( 'More settings will be added in future releases.', 'custom-product-plugin' ); ?></td>
				</tr>
			</tbody>
		</table>

		<form method="post" action="options.php">
			<?php
			settings_fields( 'cpp_settings_group' );
			do_settings_sections( 'cpp_settings_page' );
			submit_button();
			?>
		</form>
	</div>
	<?php
}
