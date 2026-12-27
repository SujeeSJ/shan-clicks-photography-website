<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
	define( 'DISALLOW_FILE_EDIT', true );
}
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'xmlrpc_methods', '__return_empty_array' );
add_filter( 'the_generator', '__return_empty_string' );
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'rsd_link' );
add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );

/* Do not reveal account names. */
add_filter( 'rest_endpoints', function ( $e ) {
	if ( ! is_user_logged_in() ) {
		foreach ( array_keys( $e ) as $route ) {
			if ( 0 === strpos( $route, '/wp/v2/users' ) ) {
				unset( $e[ $route ] );
			}
		}
	}
	return $e;
} );
add_action( 'template_redirect', function () {
	if ( is_author() || ( isset( $_GET['author'] ) && ! is_user_logged_in() ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
}, 1 );
add_filter( 'login_errors', function () {
	return 'The name or password is not right, or there were too many tries. Wait 15 minutes, or use "Lost your password?".';
} );

add_action( 'send_headers', function () {
	if ( ! headers_sent() ) {
		header( 'X-Content-Type-Options: nosniff' );
		header( 'X-Frame-Options: SAMEORIGIN' );
		header( 'Referrer-Policy: strict-origin-when-cross-origin' );
		header( 'Permissions-Policy: camera=(), microphone=(), geolocation=()' );
	}
} );

/* Five wrong passwords for one name from one address: wait 15 minutes. */
function sc_login_key( $user ) {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	return 'sc_login_' . substr( wp_hash( $ip . strtolower( $user ) ), 0, 20 );
}
add_filter( 'authenticate', function ( $user, $name ) {
	if ( $name && (int) get_transient( sc_login_key( $name ) ) >= 5 ) {
		return new WP_Error( 'sc_locked', 'Too many tries.' );
	}
	return $user;
}, 100, 2 );
add_action( 'wp_login_failed', function ( $name, $error = null ) {
	if ( $error && 'sc_locked' === $error->get_error_code() ) {
		return;
	}
	$k = sc_login_key( $name );
	set_transient( $k, (int) get_transient( $k ) + 1, 15 * MINUTE_IN_SECONDS );
}, 10, 2 );
add_action( 'wp_login', function ( $name ) {
	delete_transient( sc_login_key( $name ) );
} );
