<?php
/**
 * Pied de page : logo, coordonnées et mention des soins (Réglages du site), menu « Pied de page »
 * (un seul niveau), mention de bas de page et menu « Liens légaux ».
 */
$contact   = todo_acf_contact();
$copyright = str_replace( '{year}', date_i18n( 'Y' ), (string) todo_acf_option( 'copyright', '© ' . todo_acf_option( 'logo_name', 'Laurie Giordano' ) . '.' ) );
?>
<footer class="site-footer">
	<div class="container">
		<div class="site-footer__top">
			<div class="site-footer__brand">
				<?php todo_acf_logo( 'footer' ); ?>
				<address class="site-footer__address">
					<?php echo esc_html( trim( $contact['street'] . ', ' . $contact['city'], ', ' ) ); ?><br>
					<?php echo todo_acf_tel( $contact['phone'], '' ); ?>
				</address>
				<?php if ( $contact['notice'] ) : ?>
					<p><?php echo esc_html( $contact['notice'] ); ?></p>
				<?php endif; ?>
			</div>
			<?php if ( has_nav_menu( 'footer' ) ) : ?>
				<nav aria-label="<?php esc_attr_e( 'Plan du site', 'todo-acf' ); ?>">
					<?php wp_nav_menu( [ 'theme_location' => 'footer', 'menu_class' => 'site-footer__links', 'container' => false, 'depth' => 1, 'fallback_cb' => false ] ); ?>
				</nav>
			<?php endif; ?>
		</div>
		<div class="site-footer__bottom">
			<p><?php echo esc_html( $copyright ); ?></p>
			<?php if ( has_nav_menu( 'legal' ) ) : ?>
				<nav aria-label="<?php esc_attr_e( 'Informations légales', 'todo-acf' ); ?>">
					<?php wp_nav_menu( [ 'theme_location' => 'legal', 'menu_class' => 'site-footer__legal', 'container' => false, 'depth' => 1, 'fallback_cb' => false ] ); ?>
				</nav>
			<?php endif; ?>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
