<?php
/**
 * Page 404 — même composition que le bloc « Introduction » sans image.
 */
get_header();
$contact = get_page_by_path( 'contact' );
?>
<main id="main" class="site-main" tabindex="-1">
	<section class="block block--hero hero--text block--theme-light" aria-labelledby="error-404-title">
		<div class="container hero__inner">
			<div class="hero__content">
				<p class="eyebrow"><?php esc_html_e( 'Erreur 404', 'todo-acf' ); ?></p>
				<h1 class="display hero__title" id="error-404-title"><?php echo wp_kses( __( 'Cette page est <em>introuvable</em>.', 'todo-acf' ), [ 'em' => [] ] ); ?></h1>
				<div class="hero__text"><p class="text-muted"><?php esc_html_e( 'La page demandée n’existe pas ou a été déplacée.', 'todo-acf' ); ?></p></div>
				<div class="actions hero__actions">
					<?php echo todo_acf_button( [ 'url' => home_url( '/' ), 'title' => __( 'Retour à l’accueil', 'todo-acf' ), 'target' => '' ], 'accent' ); ?>
					<?php if ( $contact ) : ?>
						<?php echo todo_acf_button( [ 'url' => get_permalink( $contact ), 'title' => __( 'Prendre rendez-vous', 'todo-acf' ), 'target' => '' ], 'outline' ); ?>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
