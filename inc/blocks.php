<?php
/**
 * Catalogue de blocs.
 *
 * Un bloc = un dossier /blocks/<slug>/ contenant :
 *   fields.php     → array : label, description, [provides_h1], fields (tableaux de champs ACF, sans clés)
 *   template.php   → rendu HTML ; reçoit $fields (array), $index (int), $slug (string)
 *   style.css      → CSS du bloc, chargé uniquement sur les pages qui l'utilisent (optionnel)
 *   script.js      → JS du bloc, idem (optionnel)
 *   thumbnail.svg|png|jpg|webp → aperçu dans la modale « Ajouter une section » (optionnel, voir inc/admin.php)
 *
 * Le thème enfant peut ajouter un bloc ou surcharger un bloc du parent (même slug).
 */

defined( 'ABSPATH' ) || exit;

/**
 * Découverte des blocs (parent puis enfant, l'enfant gagne). Mis en cache par requête.
 */
function todo_acf_blocks(): array {
	static $blocks = null;
	if ( null !== $blocks ) {
		return $blocks;
	}
	$blocks = [];
	$roots  = [ [ TODO_ACF_DIR, TODO_ACF_URI ] ];
	if ( is_child_theme() ) {
		$roots[] = [ get_stylesheet_directory(), get_stylesheet_directory_uri() ];
	}
	foreach ( $roots as [ $dir, $uri ] ) {
		foreach ( glob( $dir . '/blocks/*/fields.php' ) ?: [] as $file ) {
			$slug   = basename( dirname( $file ) );
			$config = include $file;
			if ( ! is_array( $config ) || empty( $config['label'] ) ) {
				continue;
			}
			$blocks[ $slug ] = [
				'slug'   => $slug,
				'dir'    => dirname( $file ),
				'uri'    => $uri . '/blocks/' . $slug,
				'config' => $config,
			];
		}
	}
	return apply_filters( 'todo_acf_blocks', $blocks );
}

/**
 * Ajoute récursivement les clés ACF (obligatoires pour les champs locaux) et des défauts raisonnables.
 */
function todo_acf_prepare_fields( array $fields, string $prefix ): array {
	$out = [];
	foreach ( $fields as $field ) {
		$name  = $field['name'] ?? '';
		$key   = $prefix . '_' . $name;
		$field = array_merge( [ 'key' => 'field_' . $key ], $field );

		if ( 'image' === $field['type'] ) {
			$field += [ 'return_format' => 'id', 'preview_size' => 'medium', 'library' => 'all' ];
		}
		if ( 'wysiwyg' === $field['type'] ) {
			$field += [ 'tabs' => 'visual', 'toolbar' => 'basic', 'media_upload' => 0 ];
		}
		if ( ! empty( $field['sub_fields'] ) ) {
			$field['sub_fields'] = todo_acf_prepare_fields( $field['sub_fields'], $key );
		}
		if ( ! empty( $field['layouts'] ) ) {
			foreach ( $field['layouts'] as $lk => $layout ) {
				$layout['key']            = 'layout_' . $key . '_' . ( $layout['name'] ?? $lk );
				$layout['sub_fields']     = todo_acf_prepare_fields( $layout['sub_fields'] ?? [], $key . '_' . ( $layout['name'] ?? $lk ) );
				$field['layouts'][ $lk ]  = $layout;
			}
		}
		$out[] = $field;
	}
	return $out;
}

/**
 * Champs communs ajoutés en fin de chaque bloc (ancre, variante de thème).
 */
function todo_acf_common_fields(): array {
	return apply_filters( 'todo_acf_common_fields', [
		[
			'name'         => 'theme',
			'label'        => __( 'Fond', 'todo-acf' ),
			'type'         => 'button_group',
			'choices'      => [ 'light' => __( 'Crème', 'todo-acf' ), 'sand' => __( 'Sable', 'todo-acf' ), 'accent' => __( 'Orange', 'todo-acf' ) ],
			'default_value'=> 'light',
			'wrapper'      => [ 'width' => '40' ],
		],
		[
			'name'         => 'title_size',
			'label'        => __( 'Taille du titre (px, optionnel)', 'todo-acf' ),
			'type'         => 'number',
			'min'          => 24,
			'max'          => 96,
			'instructions' => __( 'Taille sur grand écran ; elle diminue sur mobile. Vide : taille par défaut du bloc.', 'todo-acf' ),
			'wrapper'      => [ 'width' => '25' ],
		],
		[
			'name'         => 'anchor',
			'label'        => __( 'Ancre (id HTML, optionnel)', 'todo-acf' ),
			'type'         => 'text',
			'instructions' => __( 'Lettres, chiffres et tirets. Permet un lien direct vers la section.', 'todo-acf' ),
			'wrapper'      => [ 'width' => '35' ],
		],
		[
			'name'         => 'overlap',
			'label'        => __( 'Passer par-dessus la section précédente', 'todo-acf' ),
			'type'         => 'true_false',
			'ui'           => 1,
			'instructions' => __( 'Au défilement, la section précédente reste en place et celle-ci glisse par-dessus. Sans effet sur la première section.', 'todo-acf' ),
		],
	] );
}

/**
 * Enregistre le Flexible Content "Sections" avec un layout par bloc.
 */
add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	$layouts = [];
	foreach ( todo_acf_blocks() as $slug => $block ) {
		$c      = $block['config'];
		$layout = [
			'key'        => 'layout_' . $slug,
			'name'       => $slug,
			'label'      => $c['label'],
			'display'    => 'block',
			'sub_fields' => todo_acf_prepare_fields( array_merge( $c['fields'] ?? [], todo_acf_common_fields() ), $slug ),
		];
		$layouts[ $slug ] = $layout;
	}

	acf_add_local_field_group( [
		'key'            => 'group_todo_sections',
		'title'          => __( 'Sections de la page', 'todo-acf' ),
		'fields'         => [
			[
				'key'          => 'field_todo_sections',
				'name'         => 'sections',
				'label'        => '',
				'type'         => 'flexible_content',
				'button_label' => __( 'Ajouter une section', 'todo-acf' ),
				'layouts'      => $layouts,
				// Le choix d'une section passe par la modale avec aperçus du thème (inc/admin.php).
			],
		],
		'location'       => apply_filters( 'todo_acf_sections_locations', [
			[ [ 'param' => 'post_type', 'operator' => '==', 'value' => 'page' ] ],
		] ),
		'position'       => 'normal',
		'style'          => 'seamless',
		'show_in_rest'   => 1, // Lecture/écriture des sections via l'API REST (champ "acf").
		'hide_on_screen' => apply_filters( 'todo_acf_sections_hide_on_screen', [ 'the_content' ] ),
		'menu_order'     => 0,
	] );
} );

/**
 * Brouillons : ACF lit par défaut les champs de la dernière révision de la page, même hors prévisualisation
 * (révision souvent vide si la page a été remplie par l'API). Hors prévisualisation explicite (?preview),
 * on lit les champs de la page elle-même.
 */
add_filter( 'acf/validate_post_id', function ( $post_id, $original ) {
	if ( ! is_admin() && empty( $_GET['preview'] ) && is_numeric( $original ) && (int) $original > 0 && wp_is_post_revision( (int) $post_id ) === (int) $original ) {
		return (int) $original;
	}
	return $post_id;
}, 99, 2 );

/**
 * Sections du contenu courant (ou d'un post donné).
 */
function todo_acf_get_sections( $post_id = null ): array {
	if ( ! function_exists( 'get_field' ) ) {
		return [];
	}
	$rows = get_field( 'sections', $post_id ?: get_the_ID() );
	return is_array( $rows ) ? array_values( $rows ) : [];
}

/**
 * Rend la liste de sections : chaque layout appelle le template.php de son bloc.
 */
function todo_acf_render_sections( ?array $sections = null, $post_id = null ): void {
	$sections = $sections ?? todo_acf_get_sections( $post_id );
	$blocks   = todo_acf_blocks();
	$sections = array_values( $sections );
	foreach ( $sections as $index => $fields ) {
		$slug = $fields['acf_fc_layout'] ?? '';
		// Section épinglée si la suivante est réglée pour passer par-dessus.
		$fields['_pinned'] = ! empty( $sections[ $index + 1 ]['overlap'] ) && ! empty( $blocks[ $sections[ $index + 1 ]['acf_fc_layout'] ?? '' ] );
		if ( empty( $blocks[ $slug ] ) ) {
			continue;
		}
		$template = $blocks[ $slug ]['dir'] . '/template.php';
		if ( file_exists( $template ) ) {
			include $template; // $fields, $index, $slug visibles dans le template.
		}
	}
}

/**
 * Charge dans le <head> uniquement les CSS/JS des blocs présents sur la page.
 */
add_action( 'wp_enqueue_scripts', function () {
	if ( is_404() ) { // 404.php reprend la composition du bloc « Introduction »
		$block = todo_acf_blocks()['hero'] ?? null;
		if ( $block && file_exists( $block['dir'] . '/style.css' ) ) {
			wp_enqueue_style( 'block-hero', $block['uri'] . '/style.css', [ 'todo-acf-base' ], (string) filemtime( $block['dir'] . '/style.css' ) );
		}
		return;
	}
	if ( ! is_singular() ) {
		return;
	}
	$used = array_unique( array_column( todo_acf_get_sections(), 'acf_fc_layout' ) );
	$used = apply_filters( 'todo_acf_used_blocks', $used );
	foreach ( todo_acf_blocks() as $slug => $block ) {
		if ( ! in_array( $slug, $used, true ) ) {
			continue;
		}
		if ( file_exists( $block['dir'] . '/style.css' ) ) {
			wp_enqueue_style( 'block-' . $slug, $block['uri'] . '/style.css', [ 'todo-acf-base' ], (string) filemtime( $block['dir'] . '/style.css' ) );
		}
		if ( file_exists( $block['dir'] . '/script.js' ) ) {
			wp_enqueue_script( 'block-' . $slug, $block['uri'] . '/script.js', [], (string) filemtime( $block['dir'] . '/script.js' ), [ 'strategy' => 'defer', 'in_footer' => true ] );
		}
	}
}, 20 );

/**
 * Classe "has-hero" sur <body> quand la page commence par un bloc porteur du h1 :
 * le header fixe se superpose alors au visuel au lieu de pousser le contenu.
 */
add_filter( 'body_class', function ( array $classes ) {
	if ( is_404() ) {
		$classes[] = 'has-hero'; // 404 : visuel plein cadre sous le header (404.php)
	}
	if ( is_singular() ) {
		$first = todo_acf_get_sections()[0]['acf_fc_layout'] ?? null;
		if ( $first && ! empty( todo_acf_blocks()[ $first ]['config']['provides_h1'] ) ) {
			$classes[] = 'has-hero';
		}
	}
	return $classes;
} );
