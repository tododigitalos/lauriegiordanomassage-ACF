<?php
/**
 * Bloc Texte et encadré — texte et boutons à gauche, encadré à droite avec une liste à puces
 * (Massage en entreprise, Les bienfaits observés).
 */
return [
	'label'       => __( 'Texte et encadré', 'todo-acf' ),
	'description' => __( 'Titre, texte et bouton à gauche ; encadré avec liste à puces à droite.', 'todo-acf' ),
	'fields'      => [
		[ 'name' => 'eyebrow', 'label' => __( 'Surtitre', 'todo-acf' ), 'type' => 'text', 'wrapper' => [ 'width' => '40' ] ],
		[ 'name' => 'title', 'label' => __( 'Titre', 'todo-acf' ), 'type' => 'textarea', 'rows' => 2, 'new_lines' => '', 'required' => 1, 'instructions' => todo_acf_accent_help(), 'wrapper' => [ 'width' => '60' ] ],
		[ 'name' => 'content', 'label' => __( 'Texte', 'todo-acf' ), 'type' => 'wysiwyg' ],
		todo_acf_buttons_field( 2, 'outline' ),
		[ 'name' => 'box_width', 'label' => __( 'Encadré : largeur (px, grand écran)', 'todo-acf' ), 'type' => 'number', 'min' => 300, 'max' => 700, 'placeholder' => '473', 'wrapper' => [ 'width' => '30' ] ],
		[ 'name' => 'box_title', 'label' => __( 'Encadré : titre', 'todo-acf' ), 'type' => 'text', 'placeholder' => 'Les bienfaits observés', 'wrapper' => [ 'width' => '50' ] ],
		[ 'name' => 'box_text', 'label' => __( 'Encadré : texte (optionnel)', 'todo-acf' ), 'type' => 'text', 'wrapper' => [ 'width' => '50' ] ],
		[
			'name'         => 'box_items',
			'label'        => __( 'Encadré : liste', 'todo-acf' ),
			'type'         => 'repeater',
			'min'          => 0,
			'max'          => 10,
			'layout'       => 'table',
			'button_label' => __( 'Ajouter un élément', 'todo-acf' ),
			'sub_fields'   => [
				[ 'name' => 'value', 'label' => __( 'Repère (optionnel)', 'todo-acf' ), 'type' => 'text', 'placeholder' => '2012', 'wrapper' => [ 'width' => '25' ], 'instructions' => __( 'Date ou durée affichée en italique devant l’élément (ex. Repères). Laisser vide pour une puce.', 'todo-acf' ) ],
				[ 'name' => 'text', 'label' => __( 'Élément', 'todo-acf' ), 'type' => 'text', 'required' => 1 ],
			],
		],
	],
];
