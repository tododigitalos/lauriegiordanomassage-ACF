<?php
/** @var array $fields @var int $index @var string $slug */
$rows = array_values( array_filter( (array) ( $fields['rows'] ?? [] ), fn( $r ) => ! empty( $r['label'] ) && ! empty( $r['price'] ) ) );
?>
<section <?php echo todo_acf_section_attrs( $slug, $fields, $index ); ?>>
	<div class="container split split--even pricing__inner">
		<div>
			<?php if ( ! empty( $fields['eyebrow'] ) ) : ?>
				<p class="eyebrow"><?php echo esc_html( $fields['eyebrow'] ); ?></p>
			<?php endif; ?>
			<?php echo todo_acf_heading( todo_acf_accent( $fields['title'] ?? '' ), 2, 'display pricing__title' ); ?>
			<?php if ( ! empty( $fields['text'] ) ) : ?>
				<p class="text-muted"><?php echo esc_html( $fields['text'] ); ?></p>
			<?php endif; ?>
		</div>
		<div>
			<?php if ( $rows ) : ?>
				<dl class="pricing__list">
					<?php foreach ( $rows as $row ) : ?>
						<div class="pricing__row"><dt><?php echo esc_html( $row['label'] ); ?></dt><dd><?php echo esc_html( $row['price'] ); ?></dd></div>
					<?php endforeach; ?>
				</dl>
			<?php endif; ?>
			<?php echo todo_acf_buttons( $fields['buttons'] ?? [] ); ?>
		</div>
	</div>
</section>
