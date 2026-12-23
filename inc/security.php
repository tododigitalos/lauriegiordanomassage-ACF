<?php
/**
 * Durcissement WordPress côté thème. Complété côté serveur (headers HTTP,
 * permissions fichiers) et par SecuPress en fin de projet.
 */

defined( 'ABSPATH' ) || exit;

// Pas d'édition de fichiers depuis l'admin.
if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
	define( 'DISALLOW_FILE_EDIT', true );
}

// XML-RPC : surface d'attaque (brute force amplifié, pingbacks) inutile ici.
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'wp_headers', function ( array $headers ) {
	unset( $headers['X-Pingback'] );
	return $headers;
} );

// Ne pas divulguer la version de WordPress.
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );
add_filter( 'style_loader_src', 'todo_acf_strip_wp_version', 10, 1 );
add_filter( 'script_loader_src', 'todo_acf_strip_wp_version', 10, 1 );
function todo_acf_strip_wp_version( string $src ): string {
	global $wp_version;
	return str_contains( $src, 'ver=' . $wp_version ) ? remove_query_arg( 'ver', $src ) : $src;
}

// Énumération des utilisateurs : REST /users réservé aux connectés, archives auteur fermées.
add_filter( 'rest_endpoints', function ( array $endpoints ) {
	if ( ! is_user_logged_in() ) {
		unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
	}
	return $endpoints;
} );
add_action( 'template_redirect', function () {
	if ( is_author() || ( isset( $_GET['author'] ) && ! is_admin() ) ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
} );

// Message de connexion générique (ne pas dire si c'est l'identifiant ou le mot de passe).
add_filter( 'login_errors', fn() => __( 'Identifiant ou mot de passe incorrect.', 'todo-acf' ) );

// Liens de découverte inutiles.
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
remove_action( 'wp_head', 'rest_output_link_wp_head' );
remove_action( 'template_redirect', 'rest_output_link_header', 11 );

// En-têtes de sécurité minimaux (idéalement aussi posés au niveau serveur).
add_action( 'send_headers', function () {
	header_remove( 'X-Powered-By' ); // ne pas divulguer la version de PHP
	header( 'X-Content-Type-Options: nosniff' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=(), usb=()' );
	header( 'Cross-Origin-Opener-Policy: same-origin' );
	// CSP sans risque pour les scripts des extensions : interdit l'intégration du site ailleurs, les <object>,
	// le détournement de <base> et l'envoi de formulaires vers un autre domaine.
	header( "Content-Security-Policy: frame-ancestors 'self'; object-src 'none'; base-uri 'self'; form-action 'self'" );
	if ( is_ssl() ) {
		header( 'Strict-Transport-Security: max-age=31536000' ); // HTTPS imposé pendant un an
	}
} );
remove_action( 'template_redirect', 'wp_shortlink_header', 11 );

// oEmbed : la route REST divulgue le nom de l'auteur des pages.
add_filter( 'rest_endpoints', function ( array $endpoints ) {
	foreach ( array_keys( $endpoints ) as $route ) {
		if ( str_starts_with( $route, '/oembed/' ) ) {
			unset( $endpoints[ $route ] );
		}
	}
	return $endpoints;
} );

// Uploads : pas de SVG non assainis par défaut (à activer au cas par cas via un plugin dédié).
add_filter( 'upload_mimes', function ( array $mimes ) {
	unset( $mimes['svg'], $mimes['svgz'] );
	return $mimes;
} );
