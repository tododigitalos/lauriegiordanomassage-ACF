<?php
/**
 * Gutenberg est désactivé partout : les pages sont composées de sections ACF,
 * le contenu des articles reste en éditeur classique (TinyMCE).
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'use_block_editor_for_post_type', '__return_false', 100 );
add_filter( 'use_block_editor_for_post', '__return_false', 100 );
add_filter( 'use_widgets_block_editor', '__return_false' );
add_filter( 'gutenberg_use_widgets_block_editor', '__return_false' );

// Pas de patterns ni de scripts d'éditeur de blocs en admin.
remove_theme_support( 'core-block-patterns' );
add_action( 'admin_enqueue_scripts', function () {
	wp_dequeue_style( 'wp-block-library' );
} );

// TinyMCE : styles de contenu et formats limités à ce que le design system prévoit.
add_filter( 'tiny_mce_before_init', function ( array $init ) {
	$init['block_formats'] = 'Paragraphe=p;Titre 2=h2;Titre 3=h3;Titre 4=h4';
	$init['toolbar1']      = 'formatselect,bold,italic,bullist,numlist,link,unlink,blockquote,removeformat,undo,redo';
	$init['toolbar2']      = '';
	return $init;
} );
add_action( 'admin_init', function () {
	add_editor_style( 'assets/css/editor.css' );
} );
