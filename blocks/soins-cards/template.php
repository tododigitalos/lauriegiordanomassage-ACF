<?php
/** @var array $fields @var int $index @var string $slug */
$cards = array_values( array_filter( (array) ( $fields['cards'] ?? [] ), fn( $c ) => ! empty( $c['title'] ) ) );
?>
<section <?php echo todo_acf_section_attrs( $slug, $fields, $index ); ?>>
	<div class="container">
		<div class="section-head">
			<?php if ( ! empty( $fields['eyebrow'] ) ) : ?>
				<p class="eyebrow"><?php echo esc_html( $fields['eyebrow'] ); ?></p>
			<?php endif; ?>
			<?php echo todo_acf_heading( todo_acf_accent( $fields['title'] ?? '' ), 2, 'display' ); ?>
		</div>
		<?php if ( $cards ) : ?>
			<ul class="soins-cards__grid" role="list">
				<?php foreach ( $cards as $i => $card ) : ?>
					<li class="soin-card">
						<?php if ( ! empty( $card['image'] ) ) : ?>
							<div class="soin-card__media"><?php echo todo_acf_image( $card['image'], 'large', [ 'sizes' => '(min-width: 75em) 567px, (min-width: 48em) 48vw, 100vw' ] ); ?></div>
						<?php endif; ?>
						<div class="soin-card__body">
							<h3 class="soin-card__title"><span class="num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span> <?php echo esc_html( $card['title'] ); ?></h3>
							<?php if ( ! empty( $card['text'] ) ) : ?>
								<p class="soin-card__text"><?php echo esc_html( $card['text'] ); ?></p>
							<?php endif; ?>
							<?php if ( ! empty( $card['price'] ) ) : ?>
								<p class="soin-card__price"><?php echo esc_html( $card['price'] ); ?></p>
							<?php endif; ?>
							<?php if ( ! empty( $card['note'] ) ) : ?>
								<p class="soin-card__note"><?php echo esc_html( $card['note'] ); ?></p>
							<?php endif; ?>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<?php echo todo_acf_buttons( $fields['buttons'] ?? [], 'actions actions--center' ); ?>
	</div>
</section>
