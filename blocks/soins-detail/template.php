<?php
/** @var array $fields @var int $index @var string $slug */
$items = array_values( array_filter( (array) ( $fields['items'] ?? [] ), fn( $i ) => ! empty( $i['title'] ) ) );
$start = max( 1, (int) ( $fields['start'] ?? 1 ) );
$side  = in_array( $fields['image_position'] ?? '', [ 'left', 'right' ], true ) ? $fields['image_position'] : 'alternate';
?>
<section <?php echo todo_acf_section_attrs( $slug, $fields, $index ); ?>>
	<div class="container">
		<?php foreach ( $items as $i => $item ) : ?>
			<?php $left = 'left' === $side || ( 'alternate' === $side && 1 === $i % 2 ); ?>
			<article class="soin-detail<?php echo ! empty( $item['image'] ) ? ' soin-detail--media' . ( $left ? ' soin-detail--image-left' : '' ) : ''; ?>">
				<div class="soin-detail__body">
					<h2 class="display soin-detail__title"><span class="num"><?php echo esc_html( sprintf( '%02d', $start + $i ) ); ?></span> <?php echo esc_html( $item['title'] ); ?></h2>
					<div class="prose"><?php echo todo_acf_rich( $item['content'] ?? '' ); ?></div>
				</div>
				<?php if ( ! empty( $item['image'] ) ) : ?>
					<div class="soin-detail__media"><?php echo todo_acf_image( $item['image'], 'large', [ 'sizes' => '(min-width: 75em) 471px, (min-width: 56em) 40vw, 100vw' ] ); ?></div>
				<?php endif; ?>
			</article>
		<?php endforeach; ?>
		<?php if ( ! empty( $fields['note'] ) ) : ?>
			<p class="soins-detail__note"><?php echo esc_html( $fields['note'] ); ?></p>
		<?php endif; ?>
	</div>
</section>
