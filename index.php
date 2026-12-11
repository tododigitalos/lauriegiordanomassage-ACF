<?php
/**
 * Gabarit de secours (archives, recherche, index du blog).
 */
get_header(); ?>
<main id="main" class="site-main container" tabindex="-1">
	<?php if ( have_posts() ) : ?>
		<h1 class="page-title"><?php echo esc_html( wp_get_document_title() ); ?></h1>
		<div class="post-list">
			<?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/card', get_post_type() ); endwhile; ?>
		</div>
		<?php todo_acf_pagination(); ?>
	<?php else : ?>
		<h1 class="page-title"><?php esc_html_e( 'Aucun contenu', 'todo-acf' ); ?></h1>
	<?php endif; ?>
</main>
<?php get_footer();
