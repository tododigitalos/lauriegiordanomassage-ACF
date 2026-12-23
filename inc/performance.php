<?php
/**
 * Allègement du front : rien de ce que le thème n'utilise pas n'est chargé.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', function () {
	if ( is_admin() ) {
		return;
	}
	// Aucun bloc Gutenberg en front : on retire ses feuilles de style.
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'classic-theme-styles' );
	wp_dequeue_style( 'global-styles' );
	wp_dequeue_style( 'core-block-supports' );

	// jQuery : le thème est en JS natif. Les plugins qui en dépendent le ré-enregistrent eux-mêmes.
	if ( ! is_user_logged_in() ) {
		wp_dequeue_script( 'jquery' );
		wp_deregister_script( 'jquery' );
		wp_dequeue_style( 'dashicons' );
	}
}, 100 );

// Emojis : script + CSS inline inutiles.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'admin_print_styles', 'print_emoji_styles' );
add_filter( 'emoji_svg_url', '__return_false' );

// oEmbed sortant (le site n'est pas un fournisseur d'embeds) + script wp-embed.
remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
remove_action( 'wp_head', 'wp_oembed_add_host_js' );
add_filter( 'embed_oembed_discover', '__return_false' );

// Pas de global styles SVG inline ni de duotone.
remove_action( 'wp_body_open', 'wp_global_styles_render_svg_filters' );
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );

// Heartbeat : seulement sur l'écran d'édition.
add_action( 'init', function () {
	if ( ! is_admin() ) {
		wp_deregister_script( 'heartbeat' );
	}
} );

// Images : lazy-loading natif sauf la première grande image (LCP), pas de srcset géant.
add_filter( 'wp_lazy_loading_enabled', '__return_true' );
add_filter( 'big_image_size_threshold', function ( $threshold, $size ) {
	// Visuels panoramiques (hero avec cadrage du sujet) : pas de réduction à 2560 px, sinon la hauteur devient trop faible.
	return ( ! empty( $size[1] ) && $size[0] / $size[1] >= 2.5 && $size[0] <= 5000 ) ? false : 2560;
}, 10, 2 );

// Révisions limitées (DB plus légère).
if ( ! defined( 'WP_POST_REVISIONS' ) ) {
	define( 'WP_POST_REVISIONS', 10 );
}

// LiteSpeed Cache : les scripts du thème restent en « defer » natif, sans le retard jusqu'à la première interaction
// (sinon les animations démarrent au premier défilement et le contenu clignote). Idem pour le script d'en-tête.
add_filter( 'script_loader_tag', function ( string $tag, string $handle ): string {
	if ( str_starts_with( $handle, 'todo-acf' ) || str_starts_with( $handle, 'block-' ) || 'leaflet' === $handle ) {
		$tag = str_replace( '<script ', '<script data-no-optimize="1" data-no-defer="1" ', $tag );
	}
	return $tag;
}, 10, 2 );

// Pas de blog : flux RSS inutiles (liens retirés, URL /feed/ redirigées vers l'accueil).
remove_action( 'wp_head', 'feed_links', 2 );
add_action( 'template_redirect', function () {
	if ( is_feed() ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
}, 1 );
