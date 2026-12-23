<?php
/** @var array $fields @var int $index @var string $slug */
$stacked = 'stacked' === ( $fields['layout'] ?? 'split' );
?>
<section <?php echo todo_acf_section_attrs( $slug, $fields, $index ); ?>>
	<div class="container <?php echo $stacked ? 'split-text--stacked' : 'split'; ?>">
		<div class="split-text__head">
			<?php if ( ! empty( $fields['eyebrow'] ) ) : ?>
				<p class="eyebrow"><?php echo esc_html( $fields['eyebrow'] ); ?></p>
			<?php endif; ?>
			<?php echo todo_acf_heading( todo_acf_accent( $fields['title'] ?? '' ), 2, 'display split-text__title' ); ?>
			<?php if ( ! empty( $fields['image'] ) ) : ?>
				<div class="split-text__media"><?php echo todo_acf_image( $fields['image'], 'large', [ 'sizes' => '(min-width: 75em) 452px, (min-width: 56em) 38vw, 100vw' ] ); ?></div>
			<?php endif; ?>
		</div>
		<div class="split-text__body">
			<div class="prose"><?php echo todo_acf_rich( $fields['content'] ?? '' ); ?></div>
			<?php echo todo_acf_buttons( $fields['buttons'] ?? [] ); ?>
		</div>
	</div>
</section>
