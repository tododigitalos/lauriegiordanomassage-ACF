<?php
/** @var array $fields @var int $index @var string $slug */
$items = array_values( array_filter( (array) ( $fields['items'] ?? [] ), fn( $i ) => ! empty( $i['title'] ) ) );
?>
<section <?php echo todo_acf_section_attrs( $slug, $fields, $index ); ?>>
	<div class="container">
		<div class="section-head">
			<?php if ( ! empty( $fields['eyebrow'] ) ) : ?>
				<p class="eyebrow"><?php echo esc_html( $fields['eyebrow'] ); ?></p>
			<?php endif; ?>
			<?php echo todo_acf_heading( todo_acf_accent( $fields['title'] ?? '' ), 2, 'display' ); ?>
			<?php if ( ! empty( $fields['intro'] ) ) : ?>
				<p class="lead-muted"><?php echo esc_html( $fields['intro'] ); ?></p>
			<?php endif; ?>
		</div>
		<?php if ( $items ) : ?>
			<ol class="steps__list" role="list">
				<?php foreach ( $items as $i => $item ) : ?>
					<li class="steps__item">
						<p class="num steps__num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></p>
						<h3 class="steps__title"><?php echo esc_html( $item['title'] ); ?></h3>
						<?php if ( ! empty( $item['text'] ) ) : ?>
							<p class="steps__text"><?php echo esc_html( $item['text'] ); ?></p>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ol>
		<?php endif; ?>
	</div>
</section>
