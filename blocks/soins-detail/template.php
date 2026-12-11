<?php
/** @var array $fields @var int $index @var string $slug */
$items = array_values( array_filter( (array) ( $fields['items'] ?? [] ), fn( $i ) => ! empty( $i['title'] ) ) );
?>
<section <?php echo todo_acf_section_attrs( $slug, $fields, $index ); ?>>
	<div class="container">
		<?php foreach ( $items as $i => $item ) : ?>
			<article class="soin-detail<?php echo ! empty( $item['image'] ) ? ' soin-detail--media' : ''; ?>">
				<div class="soin-detail__body">
					<h2 class="display soin-detail__title"><span class="num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span> <?php echo esc_html( $item['title'] ); ?></h2>
					<div class="prose"><?php echo todo_acf_rich( $item['content'] ?? '' ); ?></div>
				</div>
				<?php if ( ! empty( $item['image'] ) ) : ?>
					<div class="soin-detail__media"><?php echo todo_acf_image( $item['image'], 'portrait', [ 'sizes' => '(min-width: 56em) 40vw, 100vw' ] ); ?></div>
				<?php endif; ?>
			</article>
		<?php endforeach; ?>
		<?php if ( ! empty( $fields['note'] ) ) : ?>
			<p class="soins-detail__note"><?php echo esc_html( $fields['note'] ); ?></p>
		<?php endif; ?>
	</div>
</section>
