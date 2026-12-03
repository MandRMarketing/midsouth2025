<?php
/**
 * Plugin Name: MSFCU Edge Cache Purge
 * Description: Clears WP Engine page cache (Varnish) and the Advanced Network edge cache when
 *              site-wide content changes, so edits go live in ~1 minute instead of 10-20.
 *              WP Engine's own save_post purge only clears Varnish for the edited post's URLs;
 *              it never clears the edge, and ACF Options / menu saves clear nothing at all.
 * Version:     1.0.0
 */

defined( 'ABSPATH' ) || exit;

/** Queue a purge; it runs once at the end of the request no matter how many hooks fire. */
function msfcu_queue_purge( $full_varnish = false ) {
	static $hooked = false;
	$GLOBALS['msfcu_purge_full_varnish'] = ! empty( $GLOBALS['msfcu_purge_full_varnish'] ) || $full_varnish;
	if ( ! $hooked ) {
		$hooked = true;
		add_action( 'shutdown', 'msfcu_run_purge' );
	}
}

function msfcu_run_purge( $attempt = 0 ) {
	if ( ! class_exists( 'WpeCommon' ) || ( defined( 'WPE_DISABLE_CACHE_PURGING' ) && WPE_DISABLE_CACHE_PURGING ) ) {
		return;
	}
	// Origin first, so the edge refetches fresh HTML once it is cleared.
	if ( ! empty( $GLOBALS['msfcu_purge_full_varnish'] ) ) {
		WpeCommon::purge_varnish_cache( null, true ); // no post id = whole site
	}
	if ( ! method_exists( 'WpeCommon', 'clear_cdn_cache' ) ) {
		return;
	}

	// WP Engine allows one edge purge per install every 5 minutes and answers 429 otherwise;
	// clear_cdn_cache() does not report that, so read the status code ourselves.
	$status = null;
	$watch  = function ( $resp, $ctx, $class, $args, $url ) use ( &$status ) {
		if ( false !== strpos( $url, '/cdn/purge' ) ) {
			$status = is_wp_error( $resp ) ? 0 : (int) wp_remote_retrieve_response_code( $resp );
		}
	};
	add_action( 'http_api_debug', $watch, 10, 5 );
	WpeCommon::clear_cdn_cache();
	remove_action( 'http_api_debug', $watch, 10 );

	if ( ( null === $status || $status < 200 || $status >= 300 ) && $attempt < 3
		&& ! wp_next_scheduled( 'msfcu_retry_edge_purge' ) ) {
		wp_schedule_single_event( time() + 310, 'msfcu_retry_edge_purge', array( $attempt + 1 ) );
	}
}

// Retry a rejected edge purge once the rate-limit window has passed.
add_action( 'msfcu_retry_edge_purge', function ( $attempt ) {
	$GLOBALS['msfcu_purge_full_varnish'] = true;
	msfcu_run_purge( (int) $attempt );
} );

// ACF Options page (Emergency Message, footer, contact info, etc.): nothing purges this today.
add_action( 'acf/save_post', function ( $post_id ) {
	if ( ! is_numeric( $post_id ) ) { // 'options' or a custom options-page id
		msfcu_queue_purge( true );
	}
}, 20 );

// Published post/page edits: WP Engine already purges Varnish for that URL; add the edge.
add_action( 'save_post', function ( $post_id, $post ) {
	if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return;
	}
	if ( 'publish' !== $post->post_status || in_array( $post->post_type, array( 'attachment', 'nav_menu_item' ), true ) ) {
		return;
	}
	// Popups and other global CPTs show on every page, so purge the whole origin for them.
	msfcu_queue_purge( ! in_array( $post->post_type, array( 'post', 'page' ), true ) );
}, 20, 2 );

// Unpublishing / trashing also needs to disappear from the edge.
add_action( 'transition_post_status', function ( $new, $old, $post ) {
	if ( 'publish' === $old && 'publish' !== $new && ! wp_is_post_revision( $post ) ) {
		msfcu_queue_purge( true );
	}
}, 20, 3 );

// Header / footer menus appear on every page.
add_action( 'wp_update_nav_menu', function () {
	msfcu_queue_purge( true );
} );
