<?php
/**
 * Shared partial template for a single product section.
 */

defined( 'ABSPATH' ) || exit;

$product_id = absint( get_the_ID() );
$section_id = 'cpp-product-section-' . $product_id;
$section_class = 'cpp-product-section cpp-product-section--product cpp-product-section--' . $product_id;
?>
<section class="<?php echo esc_attr( $section_class ); ?>" id="<?php echo esc_attr( $section_id ); ?>" data-product-id="<?php echo esc_attr( $product_id ); ?>">
	<article class="cpp-product-card cpp-product-card--stacked">
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="cpp-product-image">
				<?php echo cpp_get_product_thumbnail( get_the_ID(), 'medium' ); ?>
			</div>
		<?php endif; ?>
		<div class="cpp-product-content">
			<h2 class="cpp-product-title"><a href="<?php echo esc_url( cpp_get_product_link( get_the_ID() ) ); ?>"><?php the_title(); ?></a></h2>
			<p class="cpp-product-subtitle"><?php echo esc_html( cpp_get_product_subtitle( get_the_ID() ) ); ?></p>
			<p class="cpp-product-description"><?php echo wp_kses_post( cpp_get_product_description( get_the_ID() ) ); ?></p>
		</div>
	</article>
</section>
