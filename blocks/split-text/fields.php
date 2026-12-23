<?php
/**
 * Bloc Texte en deux colonnes — surtitre et titre à gauche, texte riche à droite (L'approche, Le mouvement d'abord…).
 */
return [
	'label'       => __( 'Texte en deux colonnes', 'todo-acf' ),
	'description' => __( 'Surtitre et titre à gauche, paragraphes à droite. Image et boutons en option.', 'todo-acf' ),
	'fields'      => [
		[ 'name' => 'eyebrow', 'label' => __( 'Surtitre', 'todo-acf' ), 'type' => 'text', 'wrapper' => [ 'width' => '40' ] ],
		[ 'name' => 'title', 'label' => __( 'Titre', 'todo-acf' ), 'type' => 'textarea', 'rows' => 2, 'new_lines' => '', 'required' => 1, 'instructions' => todo_acf_accent_help(), 'wrapper' => [ 'width' => '60' ] ],
		[ 'name' => 'content', 'label' => __( 'Texte', 'todo-acf' ), 'type' => 'wysiwyg', 'required' => 1 ],
		[ 'name' => 'image', 'label' => __( 'Image sous le titre (optionnelle)', 'todo-acf' ), 'type' => 'image', 'instructions' => __( 'Format 4:5 (portrait), 900 × 1125 px conseillé.', 'todo-acf' ) ],
		todo_acf_buttons_field( 2, 'outline' ),
		[ 'name' => 'layout', 'label' => __( 'Mise en page', 'todo-acf' ), 'type' => 'button_group', 'choices' => [ 'split' => __( 'Deux colonnes', 'todo-acf' ), 'stacked' => __( 'Une colonne', 'todo-acf' ) ], 'default_value' => 'split' ],
	],
];
