<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main">Skip to content</a>
<div class="announcement"><span>WELCOME TO MY WEBSITE!</span><b>✦</b><strong>PLEASE DO NOT ASK IF I AM OKAY</strong><b>✦</b><span>NEW STUFF SOON</span></div>
<header class="site-header">
	<a class="wordmark" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Too Graphic 4U home">TOO GRAPHIC <span>4U</span><i>®</i></a>
	<button class="menu-toggle" aria-expanded="false" aria-controls="primary-nav" aria-label="Open menu"><span></span><span></span></button>
	<nav id="primary-nav" class="primary-nav" aria-label="Main navigation">
		<a href="<?php echo esc_url( home_url( '/#shop' ) ); ?>">Shop</a>
		<a href="<?php echo esc_url( home_url( '/#about' ) ); ?>">Our vibe</a>
		<a href="<?php echo esc_url( home_url( '/#faq' ) ); ?>">FAQ</a>
	</nav>
	<a class="bag-button" href="<?php echo esc_url( function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' ) ); ?>" aria-label="Shopping bag, <?php echo esc_attr( function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_cart_contents_count() : 0 ); ?> items">Bag <span class="bag-count" aria-live="polite"><?php echo esc_html( function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_cart_contents_count() : 0 ); ?></span></a>
</header>
