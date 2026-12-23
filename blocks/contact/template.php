<?php
/** @var array $fields @var int $index @var string $slug */
$c       = todo_acf_contact();
$map     = ! empty( $fields['show_map'] ) && $c['lat'] && $c['lng'];
$address = trim( $c['street'] . ', ' . $c['city'], ', ' );
?>
<section <?php echo todo_acf_section_attrs( $slug, $fields, $index ); ?>>
	<div class="container split split--even contact__inner">
		<div class="contact__main">
			<?php if ( ! empty( $fields['eyebrow'] ) ) : ?>
				<p class="eyebrow"><?php echo esc_html( $fields['eyebrow'] ); ?></p>
			<?php endif; ?>
			<?php echo todo_acf_heading( todo_acf_accent( $fields['title'] ?? '' ), 0 === $index ? 1 : 2, 'display contact__title' ); ?>
			<?php if ( ! empty( $fields['text'] ) ) : ?>
				<p class="text-muted contact__text"><?php echo esc_html( $fields['text'] ); ?></p>
			<?php endif; ?>
			<dl class="contact__list">
				<?php if ( $c['phone'] ) : ?>
					<div class="contact__row"><dt><?php esc_html_e( 'Téléphone', 'todo-acf' ); ?></dt><dd><?php echo todo_acf_tel( $c['phone'], '' ); ?></dd></div>
				<?php endif; ?>
				<?php if ( $c['email'] ) : ?>
					<div class="contact__row"><dt><?php esc_html_e( 'E-mail', 'todo-acf' ); ?></dt><dd><a href="mailto:<?php echo esc_attr( antispambot( $c['email'] ) ); ?>"><?php echo esc_html( antispambot( $c['email'] ) ); ?></a></dd></div>
				<?php endif; ?>
				<?php if ( $address ) : ?>
					<div class="contact__row"><dt><?php esc_html_e( 'Adresse', 'todo-acf' ); ?></dt><dd><?php echo esc_html( $c['street'] ); ?><br><?php echo esc_html( trim( $c['city'] . ( $c['district'] ? ' — ' . $c['district'] : '' ) ) ); ?></dd></div>
				<?php endif; ?>
			</dl>
			<?php if ( ! empty( $fields['note'] ) ) : ?>
				<p class="contact__note"><?php echo todo_acf_accent( $fields['note'] ); ?></p>
			<?php endif; ?>
		</div>
		<?php if ( $map ) : ?>
			<div class="contact__map">
				<div class="contact__map-canvas" data-map data-lat="<?php echo esc_attr( (string) $c['lat'] ); ?>" data-lng="<?php echo esc_attr( (string) $c['lng'] ); ?>" data-label="<?php echo esc_attr( $address ); ?>"<?php $key = trim( (string) todo_acf_option( 'carto_key', '' ) ); echo $key ? ' data-carto-key="' . esc_attr( $key ) . '"' : ''; ?> aria-hidden="true"></div>
			</div>
		<?php endif; ?>
	</div>
</section>
