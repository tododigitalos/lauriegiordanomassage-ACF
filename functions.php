<?php
/**
 * Todo ACF — point d'entrée du thème.
 *
 * Chaque fichier de /inc a une responsabilité unique. Un thème enfant
 * peut surcharger un bloc (dossier /blocks/<slug>) ou les tokens CSS.
 */

defined( 'ABSPATH' ) || exit;

define( 'TODO_ACF_VERSION', wp_get_theme( get_template() )->get( 'Version' ) );
define( 'TODO_ACF_DIR', get_template_directory() );
define( 'TODO_ACF_URI', get_template_directory_uri() );

foreach ( [ 'helpers', 'setup', 'security', 'performance', 'editor', 'acf', 'blocks', 'admin', 'seo', 'back-to-top', 'comments', 'duplicate', 'motion', 'map' ] as $file ) {
	require TODO_ACF_DIR . '/inc/' . $file . '.php';
}
