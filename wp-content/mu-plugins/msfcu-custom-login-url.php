<?php
/**
 * Plugin Name: MSFCU Custom Login URL
 * Description: Moves the WordPress login (and lost-password form) from /wp-login.php to a custom URL.
 *              /wp-login.php, /wp-register.php and wp-admin for logged-out visitors return the site's 404,
 *              so bots can no longer reach the login or password-reset forms at the default addresses.
 * Version:     1.0.0
 *
 * Login URL:     home_url( MANDR_LOGIN_SLUG ), e.g. https://www.midsouthfcu.org/msfcu-staff-login/
 * Change it:     define( 'MANDR_LOGIN_SLUG', 'something-else' ); in wp-config.php (letters, digits, dashes, 4+ chars).
 * Emergency off: define( 'MANDR_LOGIN_SLUG', '' ); in wp-config.php, or delete this file.
 * WP-CLI and cron are never affected.
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'MANDR_LOGIN_SLUG' ) ) {
	define( 'MANDR_LOGIN_SLUG', 'msfcu-staff-login' );
}

/** The configured slug, or '' when the feature is off or the value is unusable. */
function msfcu_login_slug() {
	$slug = trim( (string) MANDR_LOGIN_SLUG, '/' );
	return preg_match( '/^[a-z0-9-]{4,}$/i', $slug ) ? $slug : '';
}

if ( '' === msfcu_login_slug() || ( defined( 'WP_CLI' ) && WP_CLI ) || wp_doing_cron() ) {
	return;
}

/** The public login URL. */
function msfcu_login_url( $scheme = null ) {
	return trailingslashit( home_url( msfcu_login_slug(), $scheme ) );
}

/**
 * What this request is: 'login' (the custom slug), 'blocked' (a default login address) or ''.
 * Paths are compared relative to the site's home path, case-insensitively.
 */
function msfcu_login_request_type() {
	static $type = null;
	if ( null !== $type ) {
		return $type;
	}
	$path = rawurldecode( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? $_SERVER['REQUEST_URI'] : '', PHP_URL_PATH ) );
	$home = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );
	if ( '' !== $home && '/' !== $home && 0 === stripos( $path, $home ) ) {
		$path = substr( $path, strlen( $home ) );
	}
	$path = trim( $path, '/' );

	if ( 0 === strcasecmp( $path, msfcu_login_slug() ) ) {
		$type = 'login';
	} elseif ( preg_match( '#(^|/)wp-(login|register)\.php$#i', $path ) ) {
		$type = 'blocked';
	} else {
		$type = '';
	}
	return $type;
}

/** Rewrite any URL that points at wp-login.php to the custom login URL, keeping its query string. */
function msfcu_login_rewrite_url( $url ) {
	if ( ! is_string( $url ) || false === stripos( $url, 'wp-login.php' ) ) {
		return $url;
	}
	$parts = explode( '?', $url, 2 );
	if ( 0 !== strcasecmp( substr( $parts[0], -12 ), 'wp-login.php' ) ) {
		return $url;
	}
	$scheme = wp_parse_url( $parts[0], PHP_URL_SCHEME );
	$new    = msfcu_login_url( $scheme ? $scheme : null );
	return isset( $parts[1] ) ? $new . '?' . $parts[1] : $new;
}

// Every login, logout, lost-password and reset link WordPress builds (pages, admin, emails) goes through these.
add_filter( 'site_url', 'msfcu_login_rewrite_url', 100 );
add_filter( 'network_site_url', 'msfcu_login_rewrite_url', 100 );
add_filter( 'wp_redirect', 'msfcu_login_rewrite_url', 100 );

// Core redirects /login, /admin and /dashboard to the login page, which would reveal the new URL.
remove_action( 'template_redirect', 'wp_redirect_admin_locations', 1000 );

/** Send the theme's 404 page and stop. */
function msfcu_login_not_found() {
	global $wp_query;
	status_header( 404 );
	nocache_headers();
	if ( $wp_query instanceof WP_Query ) {
		$wp_query->set_404();
	}
	$template = get_404_template();
	if ( $template ) {
		include $template;
	} else {
		echo '<!DOCTYPE html><title>Page not found</title><h1>Page not found</h1>';
	}
	exit;
}

// Logged-out visitors to wp-admin get a 404 instead of a redirect to the login page.
// admin-ajax.php and admin-post.php stay open: front-end forms and scripts use them.
add_action(
	'init',
	function () {
		global $pagenow;
		if ( is_admin() && ! wp_doing_ajax() && 'admin-post.php' !== $pagenow && ! is_user_logged_in() ) {
			msfcu_login_not_found();
		}
	},
	1
);

add_action(
	'wp_loaded',
	function () {
		$type = msfcu_login_request_type();

		if ( 'blocked' === $type ) {
			msfcu_login_not_found();
		}

		if ( 'login' === $type ) {
			// wp-login.php expects to run in the global scope: declare the globals its functions read.
			global $pagenow, $error, $interim_login, $action, $user_login;
			$pagenow = 'wp-login.php';
			require_once ABSPATH . 'wp-login.php';
			exit;
		}
	},
	1
);
