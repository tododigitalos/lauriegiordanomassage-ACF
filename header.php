<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Aller au contenu', 'todo-acf' ); ?></a>
<header class="site-header">
	<div class="container site-header__inner">
		<?php todo_acf_logo( 'header' ); ?>
		<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-nav">
			<span class="menu-toggle__bar" aria-hidden="true"></span>
			<span class="menu-toggle__label"><?php esc_html_e( 'Menu', 'todo-acf' ); ?></span>
		</button>
		<div class="site-nav" id="site-nav">
			<nav aria-label="<?php esc_attr_e( 'Navigation principale', 'todo-acf' ); ?>">
				<?php
				wp_nav_menu( [
					'theme_location' => 'primary',
					'menu_id'        => 'primary-menu',
					'menu_class'     => 'site-nav__list',
					'container'      => false,
					'fallback_cb'    => false,
					'depth'          => 1,
				] );
				?>
			</nav>
			<?php
			$cta = todo_acf_option( 'header_cta', [] );
			if ( empty( $cta['url'] ) ) {
				$contact = get_page_by_path( 'contact' );
				$cta     = $contact ? [ 'url' => get_permalink( $contact ), 'title' => __( 'Prendre rendez-vous', 'todo-acf' ), 'target' => '' ] : [];
			}
			echo todo_acf_button( $cta, 'accent' );
			?>
		</div>
	</div>
</header>
