<?php
/**
 * Plugin Name: Too Graphic 4U Campaign Funnel
 * Description: Private daily counts of qualifying Gingerbread House cart actions. Uses the store's existing Woo cart and sends no analytics off site.
 * Version: 1.0.0
 * Requires Plugins: woocommerce
 * WC requires at least: 11.3
 * Author: Too Graphic 4U
 */

defined( 'ABSPATH' ) || exit;

final class TG4U_Campaign_Funnel {
	const PRODUCT = 459;
	const SESSION_FIELD = 'tg4u_459_campaign';
	const PREFIX = 'tg4u_funnel_v1_';
	const SOURCES = array( 'profile' => 'Instagram profile', 'story' => 'Shopping Story', 'qa' => 'Internal test' );

	public static function register() {
		add_action( 'woocommerce_add_to_cart', array( __CLASS__, 'added' ), 20, 2 );
		add_action( 'woocommerce_cart_item_removed', array( __CLASS__, 'removed' ), 20, 2 );
		add_action( 'woocommerce_cart_emptied', array( __CLASS__, 'clear' ) );
		add_action( 'template_redirect', array( __CLASS__, 'checkout' ), 20 );
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'rest_api_init', array( __CLASS__, 'report_route' ) );
	}

	private static function permitted() {
		if ( is_user_logged_in() || '1' === ( $_SERVER['HTTP_DNT'] ?? '' ) || '1' === ( $_SERVER['HTTP_SEC_GPC'] ?? '' ) ) {
			return false;
		}
		if ( function_exists( 'wp_has_consent' ) && ! wp_has_consent( 'statistics' ) ) {
			return false;
		}
		return class_exists( 'Automattic\WooCommerce\Utilities\FeaturesUtil' )
			&& \Automattic\WooCommerce\Utilities\FeaturesUtil::feature_is_enabled( 'order_attribution' )
			&& wc_string_to_bool( apply_filters( 'wc_order_attribution_allow_tracking', true ) );
	}

	// Only inspect the allowlisted campaign fields in the referring product form. Never store the URL.
	private static function source_from_form() {
		$ref = wp_parse_url( wp_unslash( $_SERVER['HTTP_REFERER'] ?? '' ) );
		$form = wp_parse_url( get_permalink( self::PRODUCT ) );
		if ( ! is_array( $ref ) || ! is_array( $form ) || empty( $ref['host'] ) || empty( $form['host'] ) ||
			strtolower( $ref['host'] ) !== strtolower( $form['host'] ) || ( $ref['scheme'] ?? '' ) !== ( $form['scheme'] ?? '' ) ||
			( $ref['port'] ?? null ) !== ( $form['port'] ?? null ) || ( $ref['path'] ?? '' ) !== ( $form['path'] ?? '' ) ) {
			return '';
		}
		wp_parse_str( $ref['query'] ?? '', $params );
		if ( 'internal_qa' === ( $params['utm_source'] ?? '' ) && 'test' === ( $params['utm_medium'] ?? '' ) &&
			'tg4u_qa' === ( $params['utm_campaign'] ?? '' ) && 'qa-firstsale-459' === ( $params['utm_content'] ?? '' ) ) {
			return 'qa';
		}
		if ( 'instagram' !== ( $params['utm_source'] ?? '' ) || 'organic_social' !== ( $params['utm_medium'] ?? '' ) || 'away_messages' !== ( $params['utm_campaign'] ?? '' ) ) {
			return '';
		}
		$content = $params['utm_content'] ?? '';
		if ( 'ig-profile-gingerbread-house' === $content ) {
			return 'profile';
		}
		return 'ig-stack-31-upstairs-story' === $content ? 'story' : '';
	}

	private static function count_event( $source, $event ) {
		global $wpdb;
		$key = self::PREFIX . current_datetime()->format( 'Ymd' ) . '_' . $source . '_' . $event;
		// Use a non-autoloaded integer per day, channel and event. Concurrent increments are atomic.
		$result = $wpdb->query( $wpdb->prepare(
			"INSERT INTO {$wpdb->options} (option_name, option_value, autoload) VALUES (%s, '1', 'no')
			ON DUPLICATE KEY UPDATE option_value = CAST(option_value AS UNSIGNED) + 1",
			$key
		) );
		if ( false !== $result && 'qa' === $source && 'add' === $event && ! headers_sent() ) {
			header( 'X-TG4U-Funnel-QA: ' . $event . '-recorded' );
		}
		return false !== $result;
	}

	private static function session() {
		return function_exists( 'WC' ) ? WC()->session : null;
	}

	public static function added( $cart_item_key, $product_id ) {
		if ( self::PRODUCT !== (int) $product_id || 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || ! self::session() ) {
			return;
		}
		if ( ! self::permitted() ) {
			self::clear();
			return;
		}
		$source = self::source_from_form();
		if ( '' !== $source && self::count_event( $source, 'add' ) ) {
			if ( $source . ':entered' !== self::session()->get( self::SESSION_FIELD ) ) {
				self::session()->set( self::SESSION_FIELD, $source );
			}
		}
	}

	private static function contains_product( $cart ) {
		foreach ( $cart->get_cart() as $item ) {
			if ( self::PRODUCT === (int) $item['product_id'] && (int) $item['quantity'] > 0 ) {
				return true;
			}
		}
		return false;
	}

	public static function clear() {
		if ( self::session() && self::session()->get( self::SESSION_FIELD ) ) {
			self::session()->__unset( self::SESSION_FIELD );
		}
	}

	public static function removed( $cart_item_key, $cart ) {
		if ( self::session() && self::session()->get( self::SESSION_FIELD ) && ! self::contains_product( $cart ) ) {
			self::clear();
		}
	}

	public static function checkout() {
		if ( ! function_exists( 'is_checkout' ) || ! is_checkout() || is_wc_endpoint_url() || 'GET' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || ! self::session() ) {
			return;
		}
		$source = self::session()->get( self::SESSION_FIELD );
		if ( ! is_string( $source ) || '' === $source ) {
			return;
		}
		if ( ! self::permitted() || ! WC()->cart || ! self::contains_product( WC()->cart ) ) {
			self::clear();
			return;
		}
		if ( ! isset( self::SOURCES[ $source ] ) ) {
			return;
		}
		$purpose = strtolower( (string) ( $_SERVER['HTTP_SEC_PURPOSE'] ?? $_SERVER['HTTP_PURPOSE'] ?? '' ) );
		if ( false !== strpos( $purpose, 'prefetch' ) || false !== strpos( $purpose, 'prerender' ) ) {
			return;
		}
		self::record_first_entry( $source, self::session() );
	}

	// An atomic counter and an existing cart flag must settle together. Never join another component's transaction.
	private static function record_first_entry( $source, $session ) {
		global $wpdb;
		if ( ! method_exists( $session, 'get_session_data_from_storage' ) || ! method_exists( $session, 'save_data' )
			|| '0' !== (string) $wpdb->get_var( 'SELECT @@session.in_transaction' ) ) {
			return;
		}
		// Short-lived database lock; no new customer key is stored. Different carts do not block one another.
		$lock = 'tg4u459_' . substr( hash_hmac( 'sha256', $wpdb->options . ':' . $session->get_customer_id(), wp_salt() ), 0, 40 );
		if ( '1' !== (string) $wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s, 0)', $lock ) ) ) {
			return;
		}
		$pending = false;
		$marked = false;
		try {
			$stored = $session->get_session_data_from_storage();
			if ( $source !== ( $stored[ self::SESSION_FIELD ] ?? null ) || false === $wpdb->query( 'START TRANSACTION' ) ) {
				return;
			}
			$pending = true;
			if ( ! self::count_event( $source, 'checkout' ) ) {
				return;
			}
			$session->set( self::SESSION_FIELD, $source . ':entered' );
			$marked = true;
			$session->save_data();
			$stored = $session->get_session_data_from_storage();
			if ( $source . ':entered' !== ( $stored[ self::SESSION_FIELD ] ?? null ) || false === $wpdb->query( 'COMMIT' ) ) {
				return;
			}
			$pending = false;
			if ( 'qa' === $source && ! headers_sent() ) {
				header( 'X-TG4U-Funnel-QA: checkout-recorded' );
			}
		} catch ( Throwable $error ) {
			// Measurement must not interrupt the shopper's checkout.
		} finally {
			if ( $pending ) {
				$wpdb->query( 'ROLLBACK' );
				if ( $marked ) {
					$session->set( self::SESSION_FIELD, $source );
				}
			}
			$wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) );
		}
	}

	private static function totals() {
		global $wpdb;
		$today = current_datetime();
		$days = array();
		for ( $i = 0; $i < 30; $i++ ) {
			$days[] = $today->modify( "-$i days" )->format( 'Ymd' );
		}
		$rows = $wpdb->get_results( $wpdb->prepare(
			"SELECT option_name, option_value FROM {$wpdb->options} WHERE option_name LIKE %s AND option_name >= %s",
			$wpdb->esc_like( self::PREFIX ) . '%', self::PREFIX . end( $days )
		), ARRAY_A );
		if ( null === $rows || $wpdb->last_error ) {
			return new WP_Error( 'funnel_unavailable', 'Campaign totals could not be read.', array( 'status' => 503 ) );
		}
		$counts = array_column( $rows, 'option_value', 'option_name' );
		$result = array();
		foreach ( $days as $day ) {
			foreach ( self::SOURCES as $source => $label ) {
				$key = self::PREFIX . $day . '_' . $source . '_';
				if ( ! isset( $counts[ $key . 'add' ] ) && ! isset( $counts[ $key . 'checkout' ] ) ) {
					continue;
				}
				$result[] = array( 'day' => substr( $day, 0, 4 ) . '-' . substr( $day, 4, 2 ) . '-' . substr( $day, 6, 2 ), 'source' => $source,
					'adds' => (int) ( $counts[ $key . 'add' ] ?? 0 ), 'first_checkout_visits' => (int) ( $counts[ $key . 'checkout' ] ?? 0 ) );
			}
		}
		return $result;
	}

	public static function report_route() {
		register_rest_route( 'tg4u/v1', '/campaign-funnel', array(
			'methods' => 'GET',
			'permission_callback' => static function () { return current_user_can( 'manage_woocommerce' ); },
			'callback' => static function () { return self::totals(); },
		) );
	}

	public static function menu() {
		add_submenu_page( 'woocommerce', 'Campaign funnel', 'Campaign funnel', 'manage_woocommerce', 'tg4u-campaign-funnel', array( __CLASS__, 'report' ) );
	}

	public static function report() {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			return;
		}
		echo '<div class="wrap"><h1>Gingerbread House campaign funnel</h1><p>Woo product 459 · Last 30 days · Store timezone. Counts start at installation.</p>';
		echo '<p>A cart add is a successful add from a recognized tagged product page. A first checkout visit counts when a cart containing the tee first opens checkout after a qualifying add. Refreshes do not count again. Switching between qualifying campaigns or removing the tee and starting again opens a new measurement window. Repeated successful adds count separately. Missing referrers, staff traffic and privacy opt-outs are excluded. Internal tests appear separately. Use Jetpack for tagged product views and WooCommerce for paid orders.</p>';
		$data = self::totals();
		if ( is_wp_error( $data ) ) {
			echo '<p>' . esc_html( $data->get_error_message() ) . '</p></div>';
			return;
		}
		if ( ! $data ) {
			echo '<p>No qualifying events recorded.</p></div>';
			return;
		}
		echo '<table class="widefat striped"><thead><tr><th>Date</th><th>Source</th><th>Cart adds</th><th>First checkout visits</th></tr></thead><tbody>';
		foreach ( $data as $row ) {
			echo '<tr><td>' . esc_html( $row['day'] ) . '</td><td>' . esc_html( self::SOURCES[ $row['source'] ] ) . '</td><td>' . esc_html( $row['adds'] ) . '</td><td>' . esc_html( $row['first_checkout_visits'] ) . '</td></tr>';
		}
		echo '</tbody></table></div>';
	}
}

TG4U_Campaign_Funnel::register();
