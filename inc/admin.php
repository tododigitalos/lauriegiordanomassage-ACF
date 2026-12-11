<?php
/**
 * Backoffice : modale de choix des sections avec aperçu de chaque bloc.
 *
 * Remplace la petite liste déroulante d'ACF (« Ajouter une section ») par une
 * modale en grille : vignette, nom et description de chaque bloc, recherche.
 * Aucune dépendance à ACF Extended.
 *
 * Vignette d'un bloc : blocks/<slug>/thumbnail.(webp|png|jpg|svg), ≈ 600 × 400.
 * Sans vignette, la modale affiche un cadre barré avec le nom du bloc.
 */

defined( 'ABSPATH' ) || exit;

/**
 * URL de la vignette d'un bloc (cache-busting par date de fichier), ou chaîne vide.
 */
function todo_acf_block_thumbnail( array $block ): string {
	foreach ( [ 'webp', 'png', 'jpg', 'svg' ] as $ext ) {
		$file = $block['dir'] . '/thumbnail.' . $ext;
		if ( file_exists( $file ) ) {
			return $block['uri'] . '/thumbnail.' . $ext . '?ver=' . filemtime( $file );
		}
	}
	return '';
}

add_action( 'admin_enqueue_scripts', function ( string $hook ) {
	if ( ! in_array( $hook, [ 'post.php', 'post-new.php' ], true ) || ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	$blocks = [];
	foreach ( todo_acf_blocks() as $slug => $block ) {
		$blocks[ $slug ] = [
			'label'       => (string) $block['config']['label'],
			'description' => (string) ( $block['config']['description'] ?? '' ),
			'thumbnail'   => todo_acf_block_thumbnail( $block ),
		];
	}

	$ver = fn( string $rel ) => (string) filemtime( TODO_ACF_DIR . $rel );
	wp_enqueue_style( 'todo-acf-sections-modal', TODO_ACF_URI . '/assets/admin/sections-modal.css', [], $ver( '/assets/admin/sections-modal.css' ) );
	wp_enqueue_script( 'todo-acf-sections-modal', TODO_ACF_URI . '/assets/admin/sections-modal.js', [ 'acf-input' ], $ver( '/assets/admin/sections-modal.js' ), [ 'in_footer' => true ] );

	wp_localize_script( 'todo-acf-sections-modal', 'todoAcfSectionsModal', apply_filters( 'todo_acf_sections_modal', [
		'fieldKeys' => [ 'field_todo_sections' ],
		// Autres Flexible Content présentés en vignettes : clé du champ => [ blocks, i18n ].
		'catalogs'  => [],
		'blocks'    => $blocks,
		'i18n'      => [
			'title'       => __( 'Ajouter une section', 'todo-acf' ),
			'search'      => __( 'Rechercher une section', 'todo-acf' ),
			'close'       => __( 'Fermer', 'todo-acf' ),
			'empty'       => __( 'Aucune section ne correspond.', 'todo-acf' ),
			'unavailable' => __( 'Nombre maximum atteint', 'todo-acf' ),
		],
	] ) );
} );
