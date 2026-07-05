<?php
/**
 * Elementor widget for displaying a single custom product.
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Elementor\Widget_Base' ) ) {
	return;
}

class CPP_Elementor_Custom_Product_Widget extends \Elementor\Widget_Base {
	/**
	 * Get widget name.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'cpp_custom_product';
	}

	/**
	 * Get widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Custom Product', 'custom-product-plugin' );
	}

	/**
	 * Get widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-products';
	}

	/**
	 * Get widget categories.
	 *
	 * @return array<string>
	 */
	public function get_categories() {
		return array( 'general' );
	}

	/**
	 * Register widget controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->start_controls_section(
			'content_section',
			array(
				'label' => __( 'Content', 'custom-product-plugin' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'selected_product_ids',
			array(
				'label'       => __( 'Select Custom Products', 'custom-product-plugin' ),
				'type'        => \Elementor\Controls_Manager::SELECT2,
				'multiple'    => true,
				'default'     => array(),
				'options'     => $this->get_product_options(),
				'description' => __( 'Choose one or more custom products to display on this page.', 'custom-product-plugin' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Prepare product options for the select control.
	 *
	 * @return array<int|string>
	 */
	private function get_product_options() {
		$options = array( '' => __( 'Select a product', 'custom-product-plugin' ) );

		$products = get_posts(
			array(
				'post_type'      => 'custom-product',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'orderby'        => 'title',
				'order'          => 'ASC',
				'fields'         => 'ids',
			)
		);

		foreach ( $products as $product_id ) {
			$product_title = get_the_title( $product_id );
			$options[ $product_id ] = $product_title ? $product_title : sprintf( __( 'Custom Product #%d', 'custom-product-plugin' ), $product_id );
		}

		return $options;
	}

	/**
	 * Render widget output on the frontend.
	 *
	 * @return void
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();
		$product_ids = array_filter( array_map( 'absint', (array) ( $settings['selected_product_ids'] ?? array() ) ) );

		if ( empty( $product_ids ) ) {
			echo '<p>' . esc_html__( 'Please select one or more custom products.', 'custom-product-plugin' ) . '</p>';
			return;
		}

		echo '<div class="cpp-elementor-product-widget">';

		foreach ( $product_ids as $product_id ) {
			cpp_render_product_section( $product_id );
		}

		echo '</div>';
	}
}
