<?php
/**
 * Plugin Name: Custom Product Plugin
 * Plugin URI: https://example.com/custom-product-plugin
 * Description: Registers custom products with ACF-powered metadata, templates, admin settings, and frontend rendering with Elementor widget support.
 * Version: 1.0.0
 * Author: Satyakee Ray
 * Author URI: https://www.linkedin.com/in/satyakeeray/
 * Text Domain: custom-product-plugin
 * Domain Path: /languages
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'CPP_PLUGIN_FILE' ) ) {
	define( 'CPP_PLUGIN_FILE', __FILE__ );
}
if ( ! defined( 'CPP_PLUGIN_DIR' ) ) {
	define( 'CPP_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
}
if ( ! defined( 'CPP_PLUGIN_URL' ) ) {
	define( 'CPP_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
}
if ( ! defined( 'CPP_VERSION' ) ) {
	define( 'CPP_VERSION', '1.0.0' );
}

require_once CPP_PLUGIN_DIR . 'includes/dependency.php';
require_once CPP_PLUGIN_DIR . 'includes/helper.php';
require_once CPP_PLUGIN_DIR . 'includes/functions.php';
require_once CPP_PLUGIN_DIR . 'includes/post-type.php';
require_once CPP_PLUGIN_DIR . 'includes/acf-fields.php';
require_once CPP_PLUGIN_DIR . 'includes/template-loader.php';
require_once CPP_PLUGIN_DIR . 'includes/template-functions.php';
require_once CPP_PLUGIN_DIR . 'includes/frontend.php';
require_once CPP_PLUGIN_DIR . 'includes/admin.php';
require_once CPP_PLUGIN_DIR . 'includes/enqueue.php';
require_once CPP_PLUGIN_DIR . 'includes/ajax.php';
require_once CPP_PLUGIN_DIR . 'includes/settings.php';

/**
 * Bootstrap the plugin once WordPress has loaded all plugins.
 *
 * @return void
 */
function cpp_bootstrap() {
	load_plugin_textdomain( 'custom-product-plugin', false, dirname( plugin_basename( CPP_PLUGIN_FILE ) ) . '/languages' );

	add_action( 'elementor/widgets/register', 'cpp_register_elementor_widget' );

	if ( ! cpp_is_acf_ready() ) {
		add_action( 'admin_notices', 'cpp_render_acf_dependency_notice' );
		add_action( 'admin_init', 'cpp_handle_acf_notice_dismiss' );
		return;
	}

	add_action( 'init', 'cpp_register_post_type' );
	add_action( 'admin_init', 'cpp_register_custom_product_admin_columns' );
	add_action( 'acf/init', 'cpp_register_acf_fields' );
	add_action( 'template_redirect', 'cpp_redirect_custom_product_single' );
	//add_action( 'admin_menu', 'cpp_register_admin_menu' );
	//add_action( 'admin_init', 'cpp_register_settings' );
	//add_action( 'admin_enqueue_scripts', 'cpp_enqueue_admin_assets' );
	add_action( 'wp_enqueue_scripts', 'cpp_enqueue_frontend_assets' );
	add_action( 'wp_ajax_cpp_get_products', 'cpp_ajax_get_products' );
	add_action( 'wp_ajax_nopriv_cpp_get_products', 'cpp_ajax_get_products' );
	add_filter( 'theme_page_templates', 'cpp_add_custom_products_page_template' );
	add_filter( 'template_include', 'cpp_load_custom_products_template' );
}

function cpp_register_elementor_widget( $widgets_manager ) {
	if ( ! class_exists( '\Elementor\Widget_Base' ) ) {
		return;
	}

	if ( ! class_exists( 'CPP_Elementor_Custom_Product_Widget' ) ) {
		require_once CPP_PLUGIN_DIR . 'includes/elementor-widget.php';
	}

	if ( ! class_exists( 'CPP_Elementor_Custom_Product_Widget' ) ) {
		return;
	}

	$widgets_manager->register( new CPP_Elementor_Custom_Product_Widget() );
}

add_action( 'plugins_loaded', 'cpp_bootstrap' );
