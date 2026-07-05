<?php
/**
 * Settings API registration for the plugin settings page.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the plugin settings.
 *
 * @return void
 */
function cpp_register_settings() {
	register_setting( 'cpp_settings_group', 'cpp_settings_option', array( 'type' => 'array', 'sanitize_callback' => 'cpp_sanitize_settings_option' ) );
	add_settings_section( 'cpp_general_section', __( 'General', 'custom-product-plugin' ), 'cpp_settings_section_callback', 'cpp_settings_page' );
	add_settings_field( 'cpp_future_placeholder', __( 'Future Settings Placeholder', 'custom-product-plugin' ), 'cpp_future_placeholder_callback', 'cpp_settings_page', 'cpp_general_section' );
}

/**
 * Sanitize the settings option.
 *
 * @param array $value Raw settings value.
 * @return array
 */
function cpp_sanitize_settings_option( $value ) {
	if ( ! is_array( $value ) ) {
		return array();
	}

	$sanitized = array();
	$sanitized['future_placeholder'] = sanitize_text_field( wp_unslash( $value['future_placeholder'] ?? '' ) );
	return $sanitized;
}

/**
 * Render the settings section description.
 *
 * @return void
 */
function cpp_settings_section_callback() {
	echo '<p>' . esc_html__( 'This section will be expanded with future plugin settings.', 'custom-product-plugin' ) . '</p>';
}

/**
 * Render the future settings placeholder field.
 *
 * @return void
 */
function cpp_future_placeholder_callback() {
	$options = get_option( 'cpp_settings_option', array() );
	$value = isset( $options['future_placeholder'] ) ? sanitize_text_field( $options['future_placeholder'] ) : '';
	echo '<input type="text" class="regular-text" name="cpp_settings_option[future_placeholder]" value="' . esc_attr( $value ) . '" />';
}
