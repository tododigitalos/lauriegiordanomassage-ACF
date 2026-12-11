<?php
/**
 * SEO : le thème produit un HTML propre et laisse les métas à Rank Math.
 * Ici : structure, flux, données structurées minimales si aucun plugin SEO.
 */

defined( 'ABSPATH' ) || exit;

// Flux de commentaires et flux par page inutiles ; on garde le flux principal des articles.
remove_action( 'wp_head', 'feed_links_extra', 3 );

// Désactiver les pages d'archives sans intérêt SEO (date) → 404 plutôt que contenu dupliqué.
add_action( 'template_redirect', function () {
	if ( is_date() ) {
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
	}
} );

// Fichiers médias : pas de page "attachment" indexable, redirection vers le parent ou le fichier.
add_action( 'template_redirect', function () {
	if ( is_attachment() ) {
		$post = get_queried_object();
		wp_safe_redirect( $post->post_parent ? get_permalink( $post->post_parent ) : wp_get_attachment_url( $post->ID ), 301 );
		exit;
	}
} );

// Un seul h1 par page : les titres des widgets/menus restent en div/strong, jamais en hN.
add_filter( 'widget_title', fn( $title ) => $title );

// Données structurées de base si aucun plugin SEO n'est actif.
add_action( 'wp_head', function () {
	if ( defined( 'RANK_MATH_VERSION' ) || defined( 'WPSEO_VERSION' ) ) {
		return;
	}
	$schema = [
		'@context' => 'https://schema.org',
		'@type'    => 'WebSite',
		'name'     => get_bloginfo( 'name' ),
		'url'      => home_url( '/' ),
	];
	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}, 5 );
