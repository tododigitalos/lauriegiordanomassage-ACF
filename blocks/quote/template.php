<?php /** @var array $fields @var int $index @var string $slug */ ?>
<section <?php echo todo_acf_section_attrs( $slug, $fields, $index ); ?>>
	<div class="container">
		<figure class="quote__figure">
			<blockquote class="quote__text" data-m="up"><p>« <?php echo esc_html( trim( (string) ( $fields['quote'] ?? '' ), " «»\"\t\n" ) ); ?> »</p></blockquote>
			<?php if ( ! empty( $fields['author'] ) ) : ?>
				<figcaption class="quote__author"><?php echo esc_html( $fields['author'] ); ?></figcaption>
			<?php endif; ?>
		</figure>
	</div>
</section>
