<?php
/**
 * Bloc Cartes soins — titre de section puis cartes : image, numéro, nom du soin, texte, prix, mention.
 */
return [
	'label'       => __( 'Cartes soins', 'todo-acf' ),
	'description' => __( 'Titre puis cartes numérotées : image, nom du soin, texte, prix et mention. Bouton en dessous.', 'todo-acf' ),
	'fields'      => [
		[ 'name' => 'eyebrow', 'label' => __( 'Surtitre', 'todo-acf' ), 'type' => 'text', 'wrapper' => [ 'width' => '40' ] ],
		[ 'name' => 'title', 'label' => __( 'Titre', 'todo-acf' ), 'type' => 'textarea', 'rows' => 2, 'new_lines' => '', 'required' => 1, 'instructions' => todo_acf_accent_help(), 'wrapper' => [ 'width' => '60' ] ],
		[
			'name'         => 'cards',
			'label'        => __( 'Soins', 'todo-acf' ),
			'type'         => 'repeater',
			'min'          => 1,
			'max'          => 4,
			'layout'       => 'block',
			'collapsed'    => 'field_soins-cards_cards_title',
			'button_label' => __( 'Ajouter un soin', 'todo-acf' ),
			'sub_fields'   => [
				[ 'name' => 'image', 'label' => __( 'Image', 'todo-acf' ), 'type' => 'image', 'instructions' => __( 'Format 4:3, 1080 × 810 px conseillé.', 'todo-acf' ), 'wrapper' => [ 'width' => '30' ] ],
				[ 'name' => 'title', 'label' => __( 'Nom du soin', 'todo-acf' ), 'type' => 'text', 'required' => 1, 'wrapper' => [ 'width' => '70' ] ],
				[ 'name' => 'text', 'label' => __( 'Texte', 'todo-acf' ), 'type' => 'textarea', 'rows' => 2, 'new_lines' => '', 'wrapper' => [ 'width' => '70' ] ],
				[ 'name' => 'price', 'label' => __( 'Prix', 'todo-acf' ), 'type' => 'text', 'placeholder' => 'à partir de 70 €', 'wrapper' => [ 'width' => '30' ] ],
				[ 'name' => 'note', 'label' => __( 'Mention', 'todo-acf' ), 'type' => 'text', 'placeholder' => 'Massages à caractère non thérapeutique et non sexuel.', 'wrapper' => [ 'width' => '70' ] ],
			],
		],
		todo_acf_buttons_field( 1, 'outline' ),
	],
];
