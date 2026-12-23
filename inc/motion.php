<?php
/**
 * Animations d'apparition au défilement : GSAP + ScrollTrigger (assets/vendor/), assets/js/motion.js, assets/css/motion.css.
 *
 * - Réglage par section dans le back-office : « Animation » Animée / Sans animation (champ commun).
 * - Rien n'est masqué sans JS ni pour les visiteurs qui demandent à réduire les animations (RGAA 13.8).
 */

defined( 'ABSPATH' ) || exit;

/**
 * Classe js-motion posée dès le <head> (avant le premier rendu) pour éviter un flash du contenu.
 * Filet de sécurité : si GSAP ou motion.js n'ont pas démarré après 3 s, la classe est retirée et tout s'affiche.
 */
add_action( 'wp_head', function () {
	if ( is_admin() ) {
		return;
	}
	echo "<script data-no-optimize=\"1\" data-no-defer=\"1\">(function(h){if(!window.matchMedia||matchMedia('(prefers-reduced-motion: reduce)').matches)return;h.classList.add('js-motion');setTimeout(function(){if(!window.TodoMotion)h.classList.remove('js-motion')},3000)})(document.documentElement);</script>\n";
}, 1 );

add_action( 'wp_enqueue_scripts', function () {
	$ver = fn( string $rel ) => (string) filemtime( TODO_ACF_DIR . $rel );
	wp_enqueue_style( 'todo-acf-motion', TODO_ACF_URI . '/assets/css/motion.css', [ 'todo-acf-layout' ], $ver( '/assets/css/motion.css' ) );
	$args = [ 'strategy' => 'defer', 'in_footer' => true ];
	// GSAP 3 + ScrollTrigger auto-hébergés (licence standard gratuite : https://gsap.com/standard-license).
	wp_enqueue_script( 'todo-acf-gsap', TODO_ACF_URI . '/assets/vendor/gsap.min.js', [], '3.15.1', $args );
	wp_enqueue_script( 'todo-acf-scrolltrigger', TODO_ACF_URI . '/assets/vendor/ScrollTrigger.min.js', [ 'todo-acf-gsap' ], '3.15.1', $args );
	wp_enqueue_script( 'todo-acf-motion', TODO_ACF_URI . '/assets/js/motion.js', [ 'todo-acf-gsap', 'todo-acf-scrolltrigger' ], $ver( '/assets/js/motion.js' ), $args );
}, 15 );

/**
 * Champ commun « Animation » sur chaque section.
 */
add_filter( 'todo_acf_common_fields', function ( array $fields ): array {
	$fields[] = [
		'name'          => 'motion',
		'label'         => __( 'Animation', 'todo-acf' ),
		'type'          => 'button_group',
		'choices'       => [ 'auto' => __( 'Animée', 'todo-acf' ), 'off' => __( 'Sans animation', 'todo-acf' ) ],
		'default_value' => 'auto',
		'instructions'  => __( 'Apparition progressive des contenus au défilement. Toujours désactivée pour les visiteurs qui ont demandé à réduire les animations.', 'todo-acf' ),
	];
	return $fields;
} );
