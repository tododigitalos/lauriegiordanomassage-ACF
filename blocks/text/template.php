<?php /** @var array $fields @var int $index @var string $slug */ ?>
<section <?php echo todo_acf_section_attrs( $slug, $fields, $index ); ?>>
	<div class="container text__inner text__inner--<?php echo esc_attr( $fields['width'] ?? 'narrow' ); ?>">
		<?php echo todo_acf_heading( $fields['title'] ?? '', 2, 'text__title' ); ?>
		<div class="prose"><?php echo todo_acf_rich( $fields['content'] ?? '' ); ?></div>
	</div>
</section>
