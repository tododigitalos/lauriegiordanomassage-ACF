<?php
/**
 * Bloc Tarifs — titre et conditions à gauche, grille durée / prix à droite, bouton.
 */
return [
	'label'       => __( 'Tarifs', 'todo-acf' ),
	'description' => __( 'Titre et conditions de paiement, puis une ligne par durée avec son prix.', 'todo-acf' ),
	'fields'      => [
		[ 'name' => 'eyebrow', 'label' => __( 'Surtitre', 'todo-acf' ), 'type' => 'text', 'wrapper' => [ 'width' => '40' ] ],
		[ 'name' => 'title', 'label' => __( 'Titre', 'todo-acf' ), 'type' => 'textarea', 'rows' => 2, 'new_lines' => '', 'required' => 1, 'instructions' => todo_acf_accent_help(), 'wrapper' => [ 'width' => '60' ] ],
		[ 'name' => 'text', 'label' => __( 'Conditions', 'todo-acf' ), 'type' => 'textarea', 'rows' => 2, 'new_lines' => '' ],
		[
			'name'         => 'rows',
			'label'        => __( 'Tarifs', 'todo-acf' ),
			'type'         => 'repeater',
			'min'          => 1,
			'max'          => 8,
			'layout'       => 'table',
			'button_label' => __( 'Ajouter un tarif', 'todo-acf' ),
			'sub_fields'   => [
				[ 'name' => 'label', 'label' => __( 'Durée ou prestation', 'todo-acf' ), 'type' => 'text', 'required' => 1, 'placeholder' => '1 heure' ],
				[ 'name' => 'price', 'label' => __( 'Prix', 'todo-acf' ), 'type' => 'text', 'required' => 1, 'placeholder' => '70 €' ],
			],
		],
		todo_acf_buttons_field( 2, 'accent' ),
	],
];
