<?php
/**
 * Bloc Citation — phrase mise en avant, centrée, en italique.
 */
return [
	'label'       => __( 'Citation', 'todo-acf' ),
	'description' => __( 'Phrase mise en avant, centrée, en grand italique.', 'todo-acf' ),
	'fields'      => [
		[ 'name' => 'quote', 'label' => __( 'Citation', 'todo-acf' ), 'type' => 'textarea', 'rows' => 3, 'new_lines' => '', 'required' => 1, 'instructions' => __( 'Sans guillemets : ils sont ajoutés automatiquement.', 'todo-acf' ) ],
		[ 'name' => 'author', 'label' => __( 'Auteur (optionnel)', 'todo-acf' ), 'type' => 'text' ],
	],
];
