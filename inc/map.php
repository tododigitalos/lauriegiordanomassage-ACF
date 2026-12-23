<?php
/**
 * Carte du bloc « Coordonnées et carte » : Leaflet 1.9.4 auto-hébergé (assets/vendor/leaflet/),
 * chargé uniquement sur les pages qui contiennent le bloc. Les tuiles viennent de CARTO (light_all) si une clé API est réglée, d'Esri sinon :
 * seul appel externe de la page, sans cookie.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', function () {
	global $wp_scripts;
	if ( ! wp_script_is( 'block-contact', 'enqueued' ) ) {
		return;
	}
	wp_enqueue_style( 'leaflet', TODO_ACF_URI . '/assets/vendor/leaflet/leaflet.css', [], '1.9.4' );
	wp_register_script( 'leaflet', TODO_ACF_URI . '/assets/vendor/leaflet/leaflet.js', [], '1.9.4', [ 'strategy' => 'defer', 'in_footer' => true ] );
	if ( isset( $wp_scripts->registered['block-contact'] ) ) {
		$wp_scripts->registered['block-contact']->deps[] = 'leaflet';
	}
}, 21 );

// Connexion anticipée au serveur de tuiles.
add_filter( 'wp_resource_hints', function ( array $urls, string $relation ) {
	if ( 'preconnect' === $relation && wp_script_is( 'block-contact', 'enqueued' ) ) {
		$urls[] = [ 'href' => todo_acf_option( 'carto_key', '' ) ? 'https://basemaps.cartocdn.com' : 'https://server.arcgisonline.com', 'crossorigin' => 'anonymous' ];
	}
	return $urls;
}, 10, 2 );
