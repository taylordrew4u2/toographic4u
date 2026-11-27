<?php
/** Too Graphic 4U theme setup. */

if ( ! defined( 'ABSPATH' ) ) { exit; }

function tg4u_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
	register_nav_menus( array( 'primary' => __( 'Primary menu', 'toographic4u' ) ) );
}
add_action( 'after_setup_theme', 'tg4u_theme_setup' );

function tg4u_enqueue_assets() {
	$theme_version = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'tg4u-style', get_stylesheet_uri(), array(), $theme_version );
	wp_enqueue_script( 'tg4u-site', get_template_directory_uri() . '/assets/site.js', array(), $theme_version, true );
}
add_action( 'wp_enqueue_scripts', 'tg4u_enqueue_assets' );

function tg4u_home_meta() {
	if ( ! is_front_page() ) { return; }
	$description = get_option( 'blogdescription' );
	if ( ! $description ) {
		$description = 'Funny T-shirts and cute graphic tees with Y2K nostalgia and the deadpan mood of a 2004 away message. Shop baby tees, hoodies, and crewnecks from Too Graphic 4U.';
	}
	$site_name = get_bloginfo( 'name' );
	echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
	echo '<meta property="og:type" content="website">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $site_name . ' — Funny T-Shirts & Cute Graphic Tees' ) . '">' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( $description ) . '">' . "\n";
	$schema = array(
		'@context' => 'https://schema.org',
		'@type' => 'OnlineStore',
		'name' => $site_name,
		'url' => home_url( '/' ),
		'currenciesAccepted' => get_woocommerce_currency(),
		'description' => $description,
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'tg4u_home_meta', 2 );

function tg4u_product_filter_key( $product_id ) {
	$terms = get_the_terms( $product_id, 'product_cat' );
	if ( is_array( $terms ) ) {
		$slugs = wp_list_pluck( $terms, 'slug' );
		foreach ( array( 'baby-tee', 'baby-tees', 'fitted-baby-tees' ) as $slug ) {
			if ( in_array( $slug, $slugs, true ) ) { return 'baby-tee'; }
		}
		foreach ( array( 'hoodie', 'hoodies' ) as $slug ) {
			if ( in_array( $slug, $slugs, true ) ) { return 'hoodie'; }
		}
		foreach ( array( 'crewneck', 'crewnecks', 'sweatshirts' ) as $slug ) {
			if ( in_array( $slug, $slugs, true ) ) { return 'crewneck'; }
		}
	}
	return 'tee';
}

function tg4u_cart_count_fragment( $fragments ) {
	if ( function_exists( 'WC' ) && WC()->cart ) {
		$fragments['span.bag-count'] = '<span class="bag-count" aria-live="polite">' . esc_html( WC()->cart->get_cart_contents_count() ) . '</span>';
	}
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'tg4u_cart_count_fragment' );
