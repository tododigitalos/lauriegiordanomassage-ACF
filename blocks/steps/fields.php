<?php
/**
 * Bloc Étapes numérotées — titre de section, texte d'introduction, colonnes numérotées sous un filet
 * (Le déroulé d'une séance, Mes besoins pour intervenir).
 */
return [
	'label'       => __( 'Étapes numérotées', 'todo-acf' ),
	'description' => __( 'Titre, introduction, puis 2 à 4 colonnes numérotées (titre et texte).', 'todo-acf' ),
	'fields'      => [
		[ 'name' => 'eyebrow', 'label' => __( 'Surtitre', 'todo-acf' ), 'type' => 'text', 'wrapper' => [ 'width' => '40' ] ],
		[ 'name' => 'title', 'label' => __( 'Titre', 'todo-acf' ), 'type' => 'textarea', 'rows' => 2, 'new_lines' => '', 'required' => 1, 'instructions' => todo_acf_accent_help(), 'wrapper' => [ 'width' => '60' ] ],
		[ 'name' => 'intro', 'label' => __( 'Introduction (optionnelle)', 'todo-acf' ), 'type' => 'textarea', 'rows' => 2, 'new_lines' => '' ],
		[
			'name'         => 'items',
			'label'        => __( 'Étapes', 'todo-acf' ),
			'type'         => 'repeater',
			'min'          => 1,
			'max'          => 4,
			'layout'       => 'table',
			'button_label' => __( 'Ajouter une étape', 'todo-acf' ),
			'sub_fields'   => [
				[ 'name' => 'title', 'label' => __( 'Titre', 'todo-acf' ), 'type' => 'text', 'required' => 1 ],
				[ 'name' => 'text', 'label' => __( 'Texte', 'todo-acf' ), 'type' => 'textarea', 'rows' => 3, 'new_lines' => '' ],
			],
		],
	],
];
