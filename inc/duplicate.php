<?php
/**
 * Dupliquer un contenu (page, article, type personnalisé) depuis la liste ou la barre d'admin.
 * La copie est créée en brouillon, avec ses taxonomies et toutes ses métadonnées (sections ACF
 * comprises), puis s'ouvre dans l'éditeur. Remplace une extension du type « Duplicate Post ».
 */

defined( 'ABSPATH' ) || exit;

const TODO_ACF_DUPLICATE_ACTION = 'todo_acf_duplicate';

/**
 * Lien de duplication d'un contenu, ou chaîne vide si l'utilisateur ne peut pas le dupliquer.
 */
function todo_acf_duplicate_url( WP_Post $post ): string {
	$type = get_post_type_object( $post->post_type );
	if ( ! $type || ! $type->show_ui || 'attachment' === $post->post_type || ! current_user_can( $type->cap->create_posts ) || ! current_user_can( 'edit_post', $post->ID ) ) {
		return '';
	}
	return wp_nonce_url( admin_url( 'admin.php?action=' . TODO_ACF_DUPLICATE_ACTION . '&post=' . $post->ID ), TODO_ACF_DUPLICATE_ACTION . '_' . $post->ID );
}

// Lien « Dupliquer » sous le titre, dans les listes de pages et de contenus.
$todo_acf_duplicate_row = function ( array $actions, WP_Post $post ): array {
	$url = todo_acf_duplicate_url( $post );
	if ( $url ) {
		$actions['todo_duplicate'] = '<a href="' . esc_url( $url ) . '" aria-label="' . esc_attr( sprintf( /* translators: titre du contenu */ __( 'Dupliquer « %s »', 'todo-acf' ), get_the_title( $post ) ) ) . '">' . esc_html__( 'Dupliquer', 'todo-acf' ) . '</a>';
	}
	return $actions;
};
add_filter( 'page_row_actions', $todo_acf_duplicate_row, 10, 2 );
add_filter( 'post_row_actions', $todo_acf_duplicate_row, 10, 2 );

// Lien « Dupliquer » dans la barre d'admin, sur l'écran d'édition et en front sur un contenu.
add_action( 'admin_bar_menu', function ( WP_Admin_Bar $bar ) {
	$post = null;
	if ( is_admin() ) {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( $screen && 'post' === $screen->base && ! empty( $_GET['post'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			$post = get_post( (int) $_GET['post'] ); // phpcs:ignore WordPress.Security.NonceVerification
		}
	} elseif ( is_singular() ) {
		$post = get_queried_object();
	}
	if ( $post instanceof WP_Post && ( $url = todo_acf_duplicate_url( $post ) ) ) {
		$bar->add_node( [ 'id' => 'todo-duplicate', 'title' => __( 'Dupliquer', 'todo-acf' ), 'href' => $url ] );
	}
}, 81 );

// Création de la copie.
add_action( 'admin_action_' . TODO_ACF_DUPLICATE_ACTION, function () {
	$id   = (int) ( $_GET['post'] ?? 0 );
	$post = $id ? get_post( $id ) : null;
	if ( ! $post ) {
		wp_die( esc_html__( 'Contenu introuvable.', 'todo-acf' ) );
	}
	check_admin_referer( TODO_ACF_DUPLICATE_ACTION . '_' . $id );
	if ( ! todo_acf_duplicate_url( $post ) ) {
		wp_die( esc_html__( 'Vous n’avez pas le droit de dupliquer ce contenu.', 'todo-acf' ), 403 );
	}

	$new_id = wp_insert_post( wp_slash( [
		'post_type'      => $post->post_type,
		'post_status'    => 'draft',
		'post_title'     => sprintf( /* translators: titre d'origine */ __( '%s (copie)', 'todo-acf' ), $post->post_title ),
		'post_content'   => $post->post_content,
		'post_excerpt'   => $post->post_excerpt,
		'post_parent'    => $post->post_parent,
		'menu_order'     => $post->menu_order,
		'post_password'  => $post->post_password,
		'comment_status' => 'closed',
		'ping_status'    => 'closed',
		'post_author'    => get_current_user_id(),
	] ), true );
	if ( is_wp_error( $new_id ) ) {
		wp_die( esc_html( $new_id->get_error_message() ) );
	}

	foreach ( get_object_taxonomies( $post->post_type ) as $taxonomy ) {
		$terms = wp_get_object_terms( $post->ID, $taxonomy, [ 'fields' => 'ids' ] );
		if ( ! is_wp_error( $terms ) && $terms ) {
			wp_set_object_terms( $new_id, $terms, $taxonomy );
		}
	}

	// Métadonnées : sections ACF, modèle de page, image à la une, champs SEO… sauf les verrous et l'historique d'édition.
	$skip = [ '_edit_lock', '_edit_last', '_wp_old_slug', '_wp_old_date', '_wp_trash_meta_status', '_wp_trash_meta_time' ];
	foreach ( get_post_meta( $post->ID ) as $key => $values ) {
		if ( in_array( $key, $skip, true ) ) {
			continue;
		}
		foreach ( $values as $value ) {
			add_post_meta( $new_id, $key, wp_slash( maybe_unserialize( $value ) ) );
		}
	}

	wp_safe_redirect( get_edit_post_link( $new_id, 'raw' ) );
	exit;
} );
