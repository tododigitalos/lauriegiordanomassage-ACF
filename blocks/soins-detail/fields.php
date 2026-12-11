<?php
/**
 * Bloc Soins détaillés — un soin par ligne : numéro, nom, description longue, image en alternance gauche/droite.
 */
return [
	'label'       => __( 'Soins détaillés', 'todo-acf' ),
	'description' => __( 'Description complète de chaque soin, numérotée, avec une image en alternance.', 'todo-acf' ),
	'fields'      => [
		[
			'name'         => 'items',
			'label'        => __( 'Soins', 'todo-acf' ),
			'type'         => 'repeater',
			'min'          => 1,
			'max'          => 6,
			'layout'       => 'block',
			'collapsed'    => 'field_soins-detail_items_title',
			'button_label' => __( 'Ajouter un soin', 'todo-acf' ),
			'sub_fields'   => [
				[ 'name' => 'title', 'label' => __( 'Nom du soin', 'todo-acf' ), 'type' => 'text', 'required' => 1, 'wrapper' => [ 'width' => '70' ] ],
				[ 'name' => 'image', 'label' => __( 'Image (optionnelle)', 'todo-acf' ), 'type' => 'image', 'instructions' => __( 'Format 4:5, 900 × 1125 px.', 'todo-acf' ), 'wrapper' => [ 'width' => '30' ] ],
				[ 'name' => 'content', 'label' => __( 'Description', 'todo-acf' ), 'type' => 'wysiwyg', 'required' => 1 ],
			],
		],
		[ 'name' => 'note', 'label' => __( 'Mention finale (optionnelle)', 'todo-acf' ), 'type' => 'textarea', 'rows' => 2, 'new_lines' => '', 'instructions' => __( 'Ex. Durant tout le soin, votre intimité est préservée…', 'todo-acf' ) ],
	],
];
