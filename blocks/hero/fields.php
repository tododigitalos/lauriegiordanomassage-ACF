<?php
/**
 * Bloc Introduction — première section d'une page : surtitre, grand titre (h1 en première position),
 * chapô, texte, boutons, téléphone, mention. Avec une image : texte à gauche, image à droite (accueil).
 * Sans image : introduction de page intérieure.
 */
return [
	'label'       => __( 'Introduction', 'todo-acf' ),
	'description' => __( 'Grand titre de la page, chapô, boutons et téléphone. Image à droite en option.', 'todo-acf' ),
	'provides_h1' => true,
	'fields'      => [
		[ 'name' => 'eyebrow', 'label' => __( 'Surtitre', 'todo-acf' ), 'type' => 'text', 'instructions' => __( 'Ex. Massage bien-être · Nantes — Chantenay', 'todo-acf' ) ],
		[ 'name' => 'title', 'label' => __( 'Titre', 'todo-acf' ), 'type' => 'textarea', 'rows' => 2, 'new_lines' => '', 'required' => 1, 'instructions' => todo_acf_accent_help() ],
		[ 'name' => 'lead', 'label' => __( 'Chapô (en gras)', 'todo-acf' ), 'type' => 'text' ],
		[ 'name' => 'text', 'label' => __( 'Texte', 'todo-acf' ), 'type' => 'textarea', 'rows' => 3, 'new_lines' => 'br' ],
		[ 'name' => 'content', 'label' => __( 'Texte enrichi (optionnel)', 'todo-acf' ), 'type' => 'wysiwyg', 'instructions' => __( 'Paragraphes et listes à puces sous le texte (ex. page Les soins).', 'todo-acf' ) ],
		todo_acf_buttons_field( 2, 'accent' ),
		[ 'name' => 'show_phone', 'label' => __( 'Afficher le téléphone à côté des boutons', 'todo-acf' ), 'type' => 'true_false', 'ui' => 1, 'instructions' => __( 'Numéro des Réglages du site.', 'todo-acf' ), 'wrapper' => [ 'width' => '50' ] ],
		[ 'name' => 'note', 'label' => __( 'Mention sous les boutons', 'todo-acf' ), 'type' => 'text', 'instructions' => __( 'Ex. Sur rendez-vous uniquement · par téléphone ou par email', 'todo-acf' ), 'wrapper' => [ 'width' => '50' ] ],
		[ 'name' => 'image_height', 'label' => __( 'Hauteur de l’image (px, grand écran)', 'todo-acf' ), 'type' => 'number', 'min' => 200, 'max' => 900, 'placeholder' => '419', 'wrapper' => [ 'width' => '30' ] ],
		[ 'name' => 'image', 'label' => __( 'Image (optionnelle)', 'todo-acf' ), 'type' => 'image', 'instructions' => __( 'Format proche du carré (9:8), 1200 × 1070 px conseillé. Texte alternatif à renseigner dans la médiathèque, ou laisser vide si l’image est décorative.', 'todo-acf' ) ],
	],
];
