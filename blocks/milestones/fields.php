<?php
/**
 * Bloc Repères — liste de dates ou chiffres et leur libellé (parcours).
 */
return [
	'label'       => __( 'Repères', 'todo-acf' ),
	'description' => __( 'Titre et liste de repères : une valeur (date, durée) et son libellé.', 'todo-acf' ),
	'fields'      => [
		[ 'name' => 'title', 'label' => __( 'Titre', 'todo-acf' ), 'type' => 'text', 'default_value' => 'Repères', 'required' => 1 ],
		[
			'name'         => 'items',
			'label'        => __( 'Repères', 'todo-acf' ),
			'type'         => 'repeater',
			'min'          => 1,
			'max'          => 12,
			'layout'       => 'table',
			'button_label' => __( 'Ajouter un repère', 'todo-acf' ),
			'sub_fields'   => [
				[ 'name' => 'value', 'label' => __( 'Valeur', 'todo-acf' ), 'type' => 'text', 'required' => 1, 'placeholder' => '2012', 'wrapper' => [ 'width' => '25' ] ],
				[ 'name' => 'label', 'label' => __( 'Libellé', 'todo-acf' ), 'type' => 'text', 'required' => 1, 'wrapper' => [ 'width' => '75' ] ],
			],
		],
	],
];
