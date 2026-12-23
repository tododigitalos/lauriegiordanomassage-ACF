<?php
/** @var array $fields @var int $index @var string $slug */
$level = 0 === $index ? 1 : 2;
$image = ! empty( $fields['image'] );
$phone = ! empty( $fields['show_phone'] ) ? todo_acf_tel( todo_acf_contact()['phone'] ) : '';
$attrs = todo_acf_section_attrs( $slug, $fields, $index );
$attrs = str_replace( 'class="', 'class="' . ( $image ? 'hero--media ' : 'hero--text ' ), $attrs );
$btns  = '';
foreach ( (array) ( $fields['buttons'] ?? [] ) as $row ) {
	$btns .= todo_acf_button( $row['link'] ?? null, $row['style'] ?? 'accent' );
}
?>
<section <?php echo $attrs; ?>>
	<div class="container hero__inner">
		<div class="hero__content">
			<?php if ( ! empty( $fields['eyebrow'] ) ) : ?>
				<p class="eyebrow"><?php echo esc_html( $fields['eyebrow'] ); ?></p>
			<?php endif; ?>
			<?php echo todo_acf_heading( todo_acf_accent( $fields['title'] ?? '' ), $level, 'display-xl hero__title' ); ?>
			<?php if ( ! empty( $fields['lead'] ) || ! empty( $fields['text'] ) || ! empty( $fields['content'] ) ) : ?>
				<div class="hero__text">
					<?php if ( ! empty( $fields['lead'] ) ) : ?>
						<p class="lead"><?php echo esc_html( $fields['lead'] ); ?></p>
					<?php endif; ?>
					<?php if ( ! empty( $fields['text'] ) ) : ?>
						<p class="text-muted"><?php echo wp_kses( $fields['text'], [ 'br' => [] ] ); ?></p>
					<?php endif; ?>
					<?php if ( ! empty( $fields['content'] ) ) : ?>
						<div class="prose hero__prose"><?php echo todo_acf_rich( $fields['content'] ); ?></div>
					<?php endif; ?>
				</div>
			<?php endif; ?>
			<?php if ( $btns || $phone ) : ?>
				<div class="actions hero__actions">
					<?php echo $btns . $phone; ?>
				</div>
			<?php endif; ?>
			<?php if ( ! empty( $fields['note'] ) ) : ?>
				<p class="hero__note"><?php echo esc_html( $fields['note'] ); ?></p>
			<?php endif; ?>
		</div>
		<?php if ( $image ) : ?>
			<div class="hero__media"<?php echo ! empty( $fields['image_height'] ) ? ' style="--hero-img-h:' . (int) $fields['image_height'] . 'px"' : ''; ?>>
				<?php echo todo_acf_image( $fields['image'], 'large', [ 'loading' => 0 === $index ? 'eager' : 'lazy', 'fetchpriority' => 0 === $index ? 'high' : 'auto', 'sizes' => '(min-width: 75em) 471px, (min-width: 56em) 40vw, 100vw' ] ); ?>
			</div>
		<?php endif; ?>
	</div>
</section>
