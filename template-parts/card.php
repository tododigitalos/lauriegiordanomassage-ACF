<?php
/**
 * Carte générique de listing (articles, CPT). Surcharger via card-<post_type>.php.
 */
?>
<article class="card" <?php post_class(); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php the_post_thumbnail( 'medium_large', [ 'alt' => '' ] ); ?></a>
	<?php endif; ?>
	<h2 class="card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
	<?php if ( has_excerpt() ) : ?><p class="card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
</article>
