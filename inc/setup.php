<?php
/**
 * Supports du thème, menus, tailles d'images, assets front.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'todo-acf', TODO_ACF_DIR . '/languages' );

	add_theme_support( 'title-tag' );                 // <title> géré par WP / Rank Math, pas en dur.
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', [ 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ] );
	add_theme_support( 'custom-logo', [ 'flex-width' => true, 'flex-height' => true ] );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'automatic-feed-links' );

	register_nav_menus( [
		'primary' => __( 'Navigation principale', 'todo-acf' ),
		'footer'  => __( 'Pied de page', 'todo-acf' ),
		'legal'   => __( 'Liens légaux (bas de page)', 'todo-acf' ),
	] );

	// Tailles à ajuster par projet selon la maquette.
	add_image_size( 'hero', 1200, 900, true );      // visuel du hero, 4:3
	add_image_size( 'card', 1080, 720, true );      // cartes soins, 3:2
	add_image_size( 'portrait', 900, 1125, true );  // portraits et images de section, 4:5
} );

/**
 * Assets front : tokens (variables CSS) + base + les CSS/JS des seuls blocs
 * utilisés sur la page courante (voir inc/blocks.php).
 */
add_action( 'wp_enqueue_scripts', function () {
	$ver = fn( string $rel ) => (string) filemtime( TODO_ACF_DIR . $rel );

	wp_enqueue_style( 'todo-acf-tokens', TODO_ACF_URI . '/assets/css/tokens.css', [], $ver( '/assets/css/tokens.css' ) );
	wp_enqueue_style( 'todo-acf-base', TODO_ACF_URI . '/assets/css/base.css', [ 'todo-acf-tokens' ], $ver( '/assets/css/base.css' ) );

	if ( is_child_theme() && file_exists( get_stylesheet_directory() . '/assets/css/child.css' ) ) {
		wp_enqueue_style( 'todo-acf-child', get_stylesheet_directory_uri() . '/assets/css/child.css', [ 'todo-acf-base' ], (string) filemtime( get_stylesheet_directory() . '/assets/css/child.css' ) );
	}

	wp_enqueue_style( 'todo-acf-layout', TODO_ACF_URI . '/assets/css/layout.css', [ 'todo-acf-base' ], $ver( '/assets/css/layout.css' ) );

	wp_enqueue_script( 'todo-acf-main', TODO_ACF_URI . '/assets/js/main.js', [], $ver( '/assets/js/main.js' ), [ 'strategy' => 'defer', 'in_footer' => true ] );
} );

/**
 * Menu : aria-current="page" sur l'élément courant (WP l'ajoute déjà sur <a>
 * depuis 5.3 ; on retire les classes inutiles pour alléger le HTML).
 */
add_filter( 'nav_menu_css_class', function ( array $classes, $item ) {
	$keep = array_filter( $classes, fn( $c ) => in_array( $c, [ 'menu-item', 'menu-item-has-children', 'current-menu-item', 'current-menu-ancestor' ], true ) );
	// Page parente de la page courante (ex. « Our Offer » sur une sous-page offre) : entrée mise en avant.
	if ( array_intersect( [ 'current-page-ancestor', 'current-page-parent' ], $classes ) && ! in_array( 'current-menu-ancestor', $keep, true ) ) {
		$keep[] = 'current-menu-ancestor';
	}
	return array_values( $keep );
}, 10, 2 );
add_filter( 'nav_menu_link_attributes', function ( array $atts, $item ) {
	if ( empty( $atts['aria-current'] ) && ( ! empty( $item->current_item_ancestor ) || ! empty( $item->current_item_parent ) || array_intersect( [ 'current-page-ancestor', 'current-page-parent' ], (array) $item->classes ) ) ) {
		$atts['aria-current'] = 'true'; // rubrique de la page courante (RGAA 12.2 : repère de position)
	}
	return $atts;
}, 10, 2 );
add_filter( 'nav_menu_item_id', '__return_empty_string' );

/**
 * Préchargement des polices auto-hébergées utilisées au-dessus de la ligne de flottaison.
 */
add_action( 'wp_head', function () {
	foreach ( [ 'newsreader-latin-300-normal', 'mulish-latin-400-normal' ] as $font ) {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( TODO_ACF_URI . '/assets/fonts/' . $font . '.woff2' ) );
	}
}, 2 );
