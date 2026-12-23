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

/**
 * Rank Math : données structurées adaptées à un cabinet de massage.
 * - les pages ne sont pas des articles : pas de schéma Article ni d'auteur (il divulguait l'identifiant
 *   de connexion de l'administrateur) ;
 * - l'entité du site devient un HealthAndBeautyBusiness avec adresse, position, téléphone et tarifs,
 *   à partir des Réglages du site.
 */
add_filter( 'rank_math/json_ld', function ( $data ) {
	if ( ! is_array( $data ) ) {
		return $data;
	}
	foreach ( $data as $key => $entity ) {
		$type = (array) ( $entity['@type'] ?? [] );
		if ( in_array( 'Article', $type, true ) || in_array( 'BlogPosting', $type, true ) ) {
			unset( $data[ $key ] );
			continue;
		}
		// Personne auteur ajoutée par Rank Math (ne pas toucher à l'entité Personne/Organisation du site).
		if ( in_array( 'Person', $type, true ) && ! in_array( 'Organization', $type, true ) ) {
			unset( $data[ $key ] );
		}
	}
	$c    = todo_acf_contact();
	$name = (string) todo_acf_option( 'logo_name', 'Laurie Giordano' );
	$biz  = [
		'@type'       => 'HealthAndBeautyBusiness',
		'@id'         => home_url( '/#business' ),
		'name'        => $name,
		'description' => (string) todo_acf_option( 'logo_tagline', 'Praticienne en massage bien-être' ) . ' à Nantes',
		'url'         => home_url( '/' ),
		'telephone'   => $c['phone'] ? '+33' . substr( preg_replace( '/\D/', '', $c['phone'] ), 1 ) : null,
		'email'       => $c['email'] ?: null,
		'priceRange'  => '70 € – 100 €',
		'address'     => [
			'@type'           => 'PostalAddress',
			'streetAddress'   => $c['street'],
			'postalCode'      => trim( (string) preg_replace( '/\D.*$/', '', $c['city'] ) ),
			'addressLocality' => trim( (string) preg_replace( '/^\d+\s*/', '', $c['city'] ) ),
			'addressCountry'  => 'FR',
		],
		'geo'         => [ '@type' => 'GeoCoordinates', 'latitude' => $c['lat'], 'longitude' => $c['lng'] ],
		'areaServed'  => 'Nantes',
	];
	if ( has_custom_logo() ) {
		$biz['logo'] = wp_get_attachment_image_url( (int) get_theme_mod( 'custom_logo' ), 'full' );
	}
	$data['todo_business'] = array_filter( $biz );
	return $data;
}, 99 );

// Couleur de l'interface du navigateur mobile (barre d'adresse) : fond du header.
add_action( 'wp_head', function () {
	echo '<meta name="theme-color" content="#f6f4ee">' . "\n";
}, 3 );
