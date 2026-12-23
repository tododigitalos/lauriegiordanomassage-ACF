<?php
/** @var array $fields @var int $index @var string $slug */
$fields['theme'] = 'accent'; // toujours sur fond orange
?>
<section <?php echo todo_acf_section_attrs( $slug, $fields, $index ); ?>>
	<div class="container cta-banner__inner<?php echo 'large' === ( $fields['button_size'] ?? '' ) ? ' cta-banner--btn-large' : ''; ?><?php echo 'top' === ( $fields['button_align'] ?? '' ) ? ' cta-banner--btn-top' : ''; ?>">
		<div class="cta-banner__text">
			<?php if ( ! empty( $fields['eyebrow'] ) ) : ?>
				<p class="eyebrow"><?php echo esc_html( $fields['eyebrow'] ); ?></p>
			<?php endif; ?>
			<?php echo todo_acf_heading( todo_acf_accent( $fields['title'] ?? '' ), 2, 'display cta-banner__title' ); ?>
			<?php if ( ! empty( $fields['text'] ) ) : ?>
				<p class="cta-banner__lead"><?php echo esc_html( $fields['text'] ); ?></p>
			<?php endif; ?>
		</div>
		<?php echo todo_acf_buttons( $fields['buttons'] ?? [], 'actions cta-banner__actions' ); ?>
	</div>
	<?php if ( ! empty( $fields['decor'] ) ) : ?>
		<div class="cta-banner__decor"><?php echo todo_acf_image( $fields['decor'], 'medium_large', [ 'sizes' => '(min-width: 56em) 320px, 160px' ], true ); ?></div>
	<?php endif; ?>
</section>
