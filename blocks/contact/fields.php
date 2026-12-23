<?php
/**
 * Bloc Coordonnées et carte — titre et texte, tableau téléphone / e-mail / adresse (Réglages du site),
 * carte OpenStreetMap avec repère. Carte chargée seulement si le bloc est sur la page.
 */
return [
	'label'       => __( 'Coordonnées et carte', 'todo-acf' ),
	'description' => __( 'Titre, téléphone, e-mail et adresse (Réglages du site), carte avec repère.', 'todo-acf' ),
	'provides_h1' => true, // en première position (page Contact), son titre est le h1
	'fields'      => [
		[ 'name' => 'eyebrow', 'label' => __( 'Surtitre', 'todo-acf' ), 'type' => 'text', 'wrapper' => [ 'width' => '40' ] ],
		[ 'name' => 'title', 'label' => __( 'Titre', 'todo-acf' ), 'type' => 'textarea', 'rows' => 2, 'new_lines' => '', 'instructions' => __( 'En première section de la page, ce titre devient le titre principal (h1).', 'todo-acf' ), 'wrapper' => [ 'width' => '60' ] ],
		[ 'name' => 'text', 'label' => __( 'Texte', 'todo-acf' ), 'type' => 'textarea', 'rows' => 2, 'new_lines' => '' ],
		[ 'name' => 'note', 'label' => __( 'Mention sous les coordonnées (optionnelle)', 'todo-acf' ), 'type' => 'textarea', 'rows' => 2, 'new_lines' => '', 'instructions' => __( 'Ex. *Bon cadeau* — un massage à offrir… (les mots entre astérisques passent en italique)', 'todo-acf' ) ],
		[ 'name' => 'show_map', 'label' => __( 'Afficher la carte', 'todo-acf' ), 'type' => 'true_false', 'ui' => 1, 'default_value' => 1, 'instructions' => __( 'Position du repère : latitude et longitude des Réglages du site.', 'todo-acf' ) ],
	],
];
