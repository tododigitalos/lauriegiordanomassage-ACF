<?php
/**
 * Page composée de sections ACF. Le titre h1 est rendu par le thème sauf si
 * la première section déclare fournir son propre h1 (ex. bloc hero).
 */
get_header();
the_post();
$sections = todo_acf_get_sections();
$first    = $sections[0]['acf_fc_layout'] ?? null;
$block_h1 = $first && ! empty( todo_acf_blocks()[ $first ]['config']['provides_h1'] );
?>
<main id="main" class="site-main" tabindex="-1">
	<?php if ( ! $block_h1 ) : ?>
		<div class="container"><h1 class="page-title"><?php the_title(); ?></h1></div>
	<?php endif; ?>

	<?php
	if ( $sections ) {
		todo_acf_render_sections( $sections );
	} elseif ( get_the_content() ) {
		echo '<div class="container prose">';
		the_content();
		echo '</div>';
	}
	?>
</main>
<?php get_footer();
