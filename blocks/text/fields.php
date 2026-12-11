<?php
/**
 * Bloc Texte — titre optionnel + texte riche (TinyMCE limité).
 */
return [
	'label'       => __( 'Texte', 'todo-acf' ),
	'description' => __( 'Titre et paragraphe(s) de texte riche.', 'todo-acf' ),
	'fields'      => [
		[ 'name' => 'title', 'label' => __( 'Titre', 'todo-acf' ), 'type' => 'text' ],
		[ 'name' => 'content', 'label' => __( 'Texte', 'todo-acf' ), 'type' => 'wysiwyg', 'required' => 1 ],
		[
			'name'          => 'width',
			'label'         => __( 'Largeur', 'todo-acf' ),
			'type'          => 'button_group',
			'choices'       => [ 'narrow' => __( 'Lecture (70 car.)', 'todo-acf' ), 'wide' => __( 'Pleine largeur', 'todo-acf' ) ],
			'default_value' => 'narrow',
		],
	],
];
