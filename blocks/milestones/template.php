<?php
/** @var array $fields @var int $index @var string $slug */
$items = array_values( array_filter( (array) ( $fields['items'] ?? [] ), fn( $i ) => ! empty( $i['value'] ) && ! empty( $i['label'] ) ) );
?>
<section <?php echo todo_acf_section_attrs( $slug, $fields, $index ); ?>>
	<div class="container split">
		<?php echo todo_acf_heading( esc_html( $fields['title'] ?? '' ), 2, 'display milestones__title' ); ?>
		<?php if ( $items ) : ?>
			<dl class="milestones__list">
				<?php foreach ( $items as $item ) : ?>
					<div class="milestones__row">
						<dt><?php echo esc_html( $item['value'] ); ?></dt>
						<dd><?php echo esc_html( $item['label'] ); ?></dd>
					</div>
				<?php endforeach; ?>
			</dl>
		<?php endif; ?>
	</div>
</section>
