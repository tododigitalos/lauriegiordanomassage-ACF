<?php
/**
 * Commentaires désactivés partout : front, admin, barre d'admin, API REST, pings et trackbacks.
 * Remplace une extension du type « Disable Comments ».
 */

defined( 'ABSPATH' ) || exit;

// Plus de support des commentaires ni des trackbacks sur aucun type de contenu.
add_action( 'init', function () {
	foreach ( get_post_types() as $type ) {
		if ( post_type_supports( $type, 'comments' ) ) {
			remove_post_type_support( $type, 'comments' );
			remove_post_type_support( $type, 'trackbacks' );
		}
	}
}, 100 );

// Fermés et masqués, y compris pour les contenus existants.
add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );
add_filter( 'comments_array', '__return_empty_array', 10 );
add_filter( 'get_comments_number', '__return_zero' );
add_filter( 'feed_links_show_comments_feed', '__return_false' );

// Pas de ping XML-RPC ni d'en-tête X-Pingback.
add_filter( 'xmlrpc_methods', function ( array $methods ) {
	unset( $methods['pingback.ping'], $methods['pingback.extensions.getPingbacks'] );
	return $methods;
} );
add_filter( 'wp_headers', function ( array $headers ) {
	unset( $headers['X-Pingback'] );
	return $headers;
} );

// API REST : création de commentaire refusée, routes de commentaires retirées.
add_filter( 'rest_endpoints', function ( array $endpoints ) {
	foreach ( array_keys( $endpoints ) as $route ) {
		if ( str_starts_with( $route, '/wp/v2/comments' ) ) {
			unset( $endpoints[ $route ] );
		}
	}
	return $endpoints;
} );
add_filter( 'rest_allow_anonymous_comments', '__return_false' );

// Admin : menu, page, réglages de discussion, widget du tableau de bord.
add_action( 'admin_menu', function () {
	remove_menu_page( 'edit-comments.php' );
	remove_submenu_page( 'options-general.php', 'options-discussion.php' );
} );
add_action( 'admin_init', function () {
	global $pagenow;
	if ( in_array( $pagenow, [ 'edit-comments.php', 'comment.php', 'options-discussion.php' ], true ) ) {
		wp_safe_redirect( admin_url() );
		exit;
	}
	remove_meta_box( 'dashboard_recent_comments', 'dashboard', 'normal' );
} );
add_action( 'admin_bar_menu', function ( WP_Admin_Bar $bar ) {
	$bar->remove_node( 'comments' );
}, 999 );

// Front : pas de script de réponse aux commentaires.
add_action( 'wp_enqueue_scripts', function () {
	wp_dequeue_script( 'comment-reply' );
}, 100 );
