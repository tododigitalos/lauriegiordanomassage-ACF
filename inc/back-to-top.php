<?php
/**
 * Bouton flottant « Back to top » (composant Figma « Layout/BackToTop », node 477:4930) :
 * rond corail 54 px, chevron, ombre portée. Visible après un écran de défilement (assets/js/main.js).
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_footer', function () {
	printf(
		'<button type="button" class="back-to-top" aria-label="%1$s" title="%1$s" hidden>%2$s</button>' . "\n",
		esc_attr__( 'Retour en haut de page', 'todo-acf' ),
		todo_acf_svg( 'chevron-up', 'back-to-top__icon' )
	);
}, 6 );
