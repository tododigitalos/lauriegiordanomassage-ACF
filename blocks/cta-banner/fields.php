<?php
/**
 * Bloc Bandeau d'appel — fond orange, titre et texte à gauche, bouton à droite, décor optionnel (Bon cadeau).
 */
return [
	'label'       => __( 'Bandeau d’appel', 'todo-acf' ),
	'description' => __( 'Bandeau orange : titre, texte et bouton, avec un décor en option (ex. Bon cadeau).', 'todo-acf' ),
	'fields'      => [
		[ 'name' => 'eyebrow', 'label' => __( 'Surtitre', 'todo-acf' ), 'type' => 'text', 'wrapper' => [ 'width' => '40' ] ],
		[ 'name' => 'title', 'label' => __( 'Titre', 'todo-acf' ), 'type' => 'textarea', 'rows' => 2, 'new_lines' => '', 'required' => 1, 'wrapper' => [ 'width' => '60' ] ],
		[ 'name' => 'text', 'label' => __( 'Texte', 'todo-acf' ), 'type' => 'textarea', 'rows' => 2, 'new_lines' => '' ],
		todo_acf_buttons_field( 2, 'light' ),
		[ 'name' => 'decor', 'label' => __( 'Décor (optionnel)', 'todo-acf' ), 'type' => 'image', 'instructions' => __( 'Illustration décorative en PNG ou SVG détouré, affichée en bas à droite (ex. empreintes). Elle n’est pas lue par les lecteurs d’écran.', 'todo-acf' ) ],
	],
];
