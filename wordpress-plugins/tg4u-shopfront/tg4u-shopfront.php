<?php
/**
 * Plugin Name: Too Graphic 4U Shopfront
 * Description: Product-led homepage and accessible WooCommerce shopping controls.
 * Version: 1.0.4
 */
defined( 'ABSPATH' ) || exit;

function tg4u_shopfront_enabled() {
	return 'toographic4u-wp-theme' === get_template() && function_exists( 'wc_get_products' );
}

add_filter( 'template_include', static function ( $template ) {
	return is_front_page() && tg4u_shopfront_enabled() ? __DIR__ . '/home.php' : $template;
}, 99 );

add_action( 'wp_enqueue_scripts', static function () {
	if ( tg4u_shopfront_enabled() ) {
		wp_enqueue_style( 'tg4u-shopping', plugins_url( 'shopping.css', __FILE__ ), array(), '1.0.4' );
	}
}, 100 );

function tg4u_available_cards( $args ) {
	$products = wc_get_products( array_merge( array( 'status' => 'publish', 'orderby' => 'date', 'order' => 'DESC', 'limit' => 30 ), $args ) );
	return array_values( array_filter( $products, static function ( $product ) {
		return $product->is_visible() && $product->is_in_stock() && $product->is_purchasable();
	} ) );
}

function tg4u_shopfront_policy_links() {
	$pages = array( 'shipping-policy' => 'Shipping', 'returns-refunds' => 'Returns', 'contact' => 'Ask a question' );
	foreach ( $pages as $slug => $label ) {
		$page = get_page_by_path( $slug );
		if ( $page && 'publish' === $page->post_status ) {
			printf( '<a href="%s">%s</a> ', esc_url( get_permalink( $page ) ), esc_html( $label ) );
		}
	}
}

add_action( 'woocommerce_after_add_to_cart_form', static function () {
	if ( tg4u_shopfront_enabled() ) {
		echo '<nav class="tg-help" aria-label="Order information">';
		tg4u_shopfront_policy_links();
		echo '</nav>';
	}
} );

add_filter( 'woocommerce_product_add_to_cart_text', static function ( $label, $product ) {
	if ( tg4u_shopfront_enabled() && $product->is_type( 'variable' ) && $product->is_in_stock() && $product->is_purchasable() ) {
		return 'Choose size';
	}
	return $label;
}, 10, 2 );

add_action( 'woocommerce_before_shop_loop', static function () {
	if ( ! tg4u_shopfront_enabled() || ! is_shop() ) {
		return;
	}
	$terms = get_terms( array( 'taxonomy' => 'product_cat', 'slug' => array( 'funny-t-shirts', 'baby-tees', 'hoodies', 'crewnecks', 'christmas' ), 'hide_empty' => true ) );
	if ( is_wp_error( $terms ) || ! $terms ) {
		return;
	}
	echo '<nav class="tg-help tg-categories" aria-label="Shop by category">';
	foreach ( $terms as $term ) {
		$url = get_term_link( $term );
		if ( ! is_wp_error( $url ) ) {
			printf( '<a href="%s">%s</a>', esc_url( $url ), esc_html( $term->name ) );
		}
	}
	echo '</nav>';
}, 12 );

add_action( 'wp_footer', static function () {
	if ( ! tg4u_shopfront_enabled() ) {
		return;
	}
	?>
	<script>
	if (window.matchMedia('(max-width:680px)').matches) {
		const bubble = document.querySelector('[data-clip-message]');
		const toggle = document.querySelector('.clip-mascot');
		if (bubble && toggle) {
			bubble.hidden = true;
			toggle.setAttribute('aria-expanded', 'false');
		}
	}
	</script>
	<?php
}, 25 );
