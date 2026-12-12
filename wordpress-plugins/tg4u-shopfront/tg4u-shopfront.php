<?php
/**
 * Plugin Name: Too Graphic 4U Shopfront
 * Description: Product-led homepage and accessible WooCommerce shopping controls.
 * Version: 1.0.6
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
		wp_enqueue_style( 'tg4u-shopping', plugins_url( 'shopping.css', __FILE__ ), array(), '1.0.6' );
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

/** Preferred listing first, followed by interchangeable supplier listings. */
function tg4u_equivalent_listings() {
    return array( array( 297, 501 ), array( 399, 425 ), array( 410, 440 ),
        array( 406, 358, 432 ), array( 485, 391 ), array( 451, 374 ) );
}

add_action( 'pre_get_posts', static function ( $query ) {
    if ( ! tg4u_shopfront_enabled() || is_admin() || ! $query->is_main_query() ||
        $query->is_feed() || $query->is_singular() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
        return;
    }
    $is_search = $query->is_search();
    $is_tax = $query->is_tax( get_object_taxonomies( 'product' ) );
    if ( ! $is_search && ! $is_tax && ! $query->is_post_type_archive( 'product' ) ) {
        return;
    }
    $term = $is_tax ? $query->get_queried_object() : null;
    if ( $is_tax && ! ( $term instanceof WP_Term ) ) {
        return;
    }
    $excluded = wp_parse_id_list( $query->get( 'post__not_in' ) );
    $included = wp_parse_id_list( $query->get( 'post__in' ) );
    $duplicates = array();
    foreach ( tg4u_equivalent_listings() as $family ) {
        $representative = null;
        foreach ( $family as $id ) {
            if ( in_array( $id, $excluded, true ) || ( $included && ! in_array( $id, $included, true ) ) ) {
                continue;
            }
            $product = wc_get_product( $id );
            if ( ! $product || 'publish' !== $product->get_status() || ! $product->is_in_stock() ||
                ! $product->is_purchasable() || ! in_array( $product->get_catalog_visibility(),
                    array( 'visible', $is_search ? 'search' : 'catalog' ), true ) ) {
                continue;
            }
            if ( $term ) {
                $match = false;
                $terms = get_the_terms( $id, $term->taxonomy );
                if ( ! $terms || is_wp_error( $terms ) ) { continue; }
                foreach ( $terms as $assigned ) {
                    if ( $term->term_id === $assigned->term_id || term_is_ancestor_of( $term, $assigned, $term->taxonomy ) ) {
                        $match = true;
                        break;
                    }
                }
                if ( ! $match ) { continue; }
            }
            $representative = $id;
            break;
        }
        if ( $representative ) {
            $duplicates = array_merge( $duplicates, array_diff( $family, array( $representative ) ) );
        }
    }
    if ( $included ) {
        // WordPress gives post__in precedence over post__not_in. An empty post__in matches all posts.
        $query->set( 'post__in', array_values( array_diff( $included, $duplicates ) ) ?: array( 0 ) );
    } else {
        $query->set( 'post__not_in', array_values( array_unique( array_merge( $excluded, $duplicates ) ) ) );
    }
}, 99 );

/* When a hoodie repeats its featured back view, show its verified zipper front there. */
add_filter( 'woocommerce_product_get_gallery_image_ids', static function ( $gallery, $product ) {
	if ( ! is_product() || ! is_array( $gallery ) || ! $product instanceof WC_Product ) {
		return $gallery;
	}
	$production_views = array(
		25  => array( 618, 617 ),
		32  => array( 616, 615 ),
		39  => array( 614, 613 ),
		46  => array( 610, 609 ),
		219 => array( 622, 621 ),
	);
	$id = $product->get_id();
	if ( ! isset( $production_views[ $id ] ) ) {
		return $gallery;
	}
	list( $back, $front ) = $production_views[ $id ];
	$ids = array_map( 'intval', $gallery );
	if ( (int) $product->get_image_id() !== $back || ! in_array( $back, $ids, true ) || ! wp_attachment_is_image( $front ) ) {
		return $gallery;
	}
	$ids = array_diff( $ids, array( $back ) );
	if ( ! in_array( $front, $ids, true ) ) {
		array_unshift( $ids, $front );
	}
	return array_values( $ids );
}, 10, 2 );
