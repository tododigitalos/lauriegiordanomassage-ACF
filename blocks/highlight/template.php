<?php
/** @var array $fields @var int $index @var string $slug */
$items  = array_values( array_filter( (array) ( $fields['box_items'] ?? [] ), fn( $r ) => '' !== trim( (string) ( $r['text'] ?? '' ) ) ) );
$values = (bool) array_filter( $items, fn( $r ) => '' !== trim( (string) ( $r['value'] ?? '' ) ) );
$box   = $items || ! empty( $fields['box_title'] );
?>
<section <?php echo todo_acf_section_attrs( $slug, $fields, $index ); ?>>
	<div class="container split split--even highlight__inner"<?php echo ! empty( $fields['box_width'] ) ? ' style="--box-w:' . (int) $fields['box_width'] . 'px"' : ''; ?>>
		<div class="highlight__main">
			<?php if ( ! empty( $fields['eyebrow'] ) ) : ?>
				<p class="eyebrow"><?php echo esc_html( $fields['eyebrow'] ); ?></p>
			<?php endif; ?>
			<?php echo todo_acf_heading( todo_acf_accent( $fields['title'] ?? '' ), 2, 'display highlight__title' ); ?>
			<?php if ( ! empty( $fields['content'] ) ) : ?>
				<div class="prose"><?php echo todo_acf_rich( $fields['content'] ); ?></div>
			<?php endif; ?>
			<?php echo todo_acf_buttons( $fields['buttons'] ?? [] ); ?>
		</div>
		<?php if ( $box ) : ?>
			<aside class="highlight__box"<?php echo ! empty( $fields['box_title'] ) ? ' aria-labelledby="' . esc_attr( $slug . '-' . ( $index + 1 ) . '-box' ) . '"' : ''; ?>>
				<?php if ( ! empty( $fields['box_title'] ) ) : ?>
					<h3 class="highlight__box-title" id="<?php echo esc_attr( $slug . '-' . ( $index + 1 ) . '-box' ); ?>"><?php echo esc_html( $fields['box_title'] ); ?></h3>
				<?php endif; ?>
				<?php if ( ! empty( $fields['box_text'] ) ) : ?>
					<p class="highlight__box-text"><?php echo esc_html( $fields['box_text'] ); ?></p>
				<?php endif; ?>
				<?php if ( $items && $values ) : ?>
					<dl class="value-list">
						<?php foreach ( $items as $item ) : ?>
							<div class="value-list__row"><dt><?php echo esc_html( $item['value'] ?? '' ); ?></dt><dd><?php echo esc_html( $item['text'] ); ?></dd></div>
						<?php endforeach; ?>
					</dl>
				<?php elseif ( $items ) : ?>
					<ul class="dot-list" role="list">
						<?php foreach ( $items as $item ) : ?>
							<li><?php echo esc_html( $item['text'] ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</aside>
		<?php endif; ?>
	</div>
</section>
