<?php
/**
 * Helpers de rendu. Tous échappent leur sortie : un template de bloc
 * ne doit jamais faire echo d'une valeur brute venant d'ACF.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Image ACF (retour = ID) en <img> responsive, lazy, avec alt depuis la médiathèque.
 * $decorative = true force alt="" (image décorative, RGAA 1.2).
 */
function todo_acf_image( $image_id, string $size = 'large', array $attr = [], bool $decorative = false ): string {
	$image_id = is_array( $image_id ) ? ( $image_id['ID'] ?? 0 ) : (int) $image_id;
	if ( ! $image_id ) {
		return '';
	}
	if ( $decorative ) {
		$attr['alt'] = '';
	}
	if ( 'eager' === ( $attr['loading'] ?? '' ) ) {
		// Image au-dessus de la ligne de flottaison (LCP) : exclue du lazy-load de LiteSpeed, qui sinon la charge en différé.
		$attr['data-no-lazy'] = '1';
		$attr['class']        = trim( ( $attr['class'] ?? '' ) . ' skip-lazy' );
		$attr['decoding']     = 'sync';
	}
	return wp_get_attachment_image( $image_id, $size, false, $attr );
}

/**
 * Lien ACF (champ link) en <a>. Les liens externes ouvrant une nouvelle fenêtre
 * reçoivent rel="noopener" et une mention lisible par les lecteurs d'écran (RGAA 13.2).
 */
function todo_acf_link( $link, string $class = '', string $fallback_label = '' ): string {
	if ( empty( $link['url'] ) ) {
		return '';
	}
	$label  = $link['title'] ?: $fallback_label;
	$blank  = ! empty( $link['target'] ) && '_blank' === $link['target'];
	$attrs  = ' href="' . esc_url( $link['url'] ) . '"';
	$attrs .= $class ? ' class="' . esc_attr( $class ) . '"' : '';
	$sr     = '';
	if ( $blank ) {
		$attrs .= ' target="_blank" rel="noopener"';
		$sr     = ' <span class="sr-only">' . esc_html__( '(nouvelle fenêtre)', 'todo-acf' ) . '</span>';
	}
	return '<a' . $attrs . '>' . esc_html( $label ) . $sr . '</a>';
}

/**
 * Titre de section. $level est un entier 1-6 ; on ne descend jamais sous h2
 * sauf si le bloc est explicitement autorisé à porter le h1.
 */
function todo_acf_heading( string $text, int $level = 2, string $class = '' ): string {
	if ( '' === trim( wp_strip_all_tags( $text ) ) ) {
		return '';
	}
	$level = max( 1, min( 6, $level ) );
	$tag   = 'h' . $level;
	$class = $class ? ' class="' . esc_attr( $class ) . '"' : '';
	return "<$tag$class>" . wp_kses( $text, [ 'br' => [], 'em' => [], 'strong' => [] ] ) . "</$tag>";
}

/**
 * Texte riche issu d'un champ wysiwyg (déjà filtré par ACF, on applique wp_kses_post).
 */
function todo_acf_rich( $html ): string {
	return $html ? wp_kses_post( $html ) : '';
}

/**
 * Logo du site : toujours un lien vers l'accueil. Logo du Customizer s'il existe,
 * sinon logo typographique (nom + mention, réglables dans « Réglages du site »).
 * $context : "header" ou "footer" (classe de dimensionnement).
 */
function todo_acf_logo( string $context = 'header' ): void {
	$home    = esc_url( home_url( '/' ) );
	$name    = (string) todo_acf_option( 'logo_name', 'Laurie Giordano' );
	$tagline = (string) todo_acf_option( 'logo_tagline', 'Praticienne en massage bien-être' );
	$label   = sprintf( /* translators: nom du site */ __( '%s — accueil', 'todo-acf' ), $name );
	$class   = 'site-logo site-logo--' . sanitize_html_class( $context );
	if ( has_custom_logo() ) {
		$eager = 'header' === $context ? [ 'loading' => 'eager', 'data-no-lazy' => '1', 'class' => 'site-logo__img skip-lazy' ] : [ 'loading' => 'lazy' ];
		$img   = wp_get_attachment_image( get_theme_mod( 'custom_logo' ), 'full', false, array_merge( [ 'alt' => $label, 'class' => 'site-logo__img' ], $eager ) );
		echo '<a class="' . esc_attr( $class ) . '" href="' . $home . '" rel="home">' . $img . '</a>';
		return;
	}
	echo '<a class="' . esc_attr( $class ) . '" href="' . $home . '" rel="home" aria-label="' . esc_attr( $label ) . '">';
	echo '<span class="site-logo__name">' . esc_html( $name ) . '</span>';
	if ( $tagline ) {
		echo '<span class="site-logo__tagline">' . esc_html( $tagline ) . '</span>';
	}
	echo '</a>';
}

/**
 * Pagination accessible (RGAA : nav nommée, page courante annoncée).
 */
function todo_acf_pagination(): void {
	$links = paginate_links( [
		'type'      => 'array',
		'prev_text' => __( 'Page précédente', 'todo-acf' ),
		'next_text' => __( 'Page suivante', 'todo-acf' ),
	] );
	if ( ! $links ) {
		return;
	}
	echo '<nav class="pagination" aria-label="' . esc_attr__( 'Pagination', 'todo-acf' ) . '"><ul>';
	foreach ( $links as $link ) {
		$link = str_replace( 'page-numbers current', 'page-numbers current" aria-current="page', $link );
		echo '<li>' . wp_kses_post( $link ) . '</li>';
	}
	echo '</ul></nav>';
}

/**
 * Attributs id/classe communs à une section de bloc.
 */
function todo_acf_section_attrs( string $slug, array $fields, int $index ): string {
	$classes = [ 'block', 'block--' . $slug ];
	if ( ! empty( $fields['theme'] ) ) {
		$classes[] = 'block--theme-' . sanitize_html_class( $fields['theme'] );
	}
	if ( $index > 0 && ! empty( $fields['overlap'] ) ) {
		$classes[] = 'is-overlap'; // glisse par-dessus la section précédente
	}
	if ( ! empty( $fields['_pinned'] ) ) {
		$classes[] = 'is-pinned';  // reste en place pendant que la suivante la recouvre
	}
	$id     = ! empty( $fields['anchor'] ) ? sanitize_title( $fields['anchor'] ) : $slug . '-' . ( $index + 1 );
	$motion = 'off' === ( $fields['motion'] ?? '' ) ? ' data-motion="off"' : ''; // réglage « Sans animation » (inc/motion.php)
	$size   = (int) ( $fields['title_size'] ?? 0 );
	$style  = $size >= 24 && $size <= 96 ? ' style="--title-size:' . $size . 'px"' : ''; // taille du titre de section (champ commun)
	return 'id="' . esc_attr( $id ) . '" class="' . esc_attr( implode( ' ', $classes ) ) . '"' . $motion . $style;
}

/**
 * SVG du thème (assets/img/<nom>.svg) inséré en ligne, décoratif (aria-hidden).
 * Les fichiers sont ceux du thème, jamais des uploads : pas d'assainissement nécessaire.
 */
function todo_acf_svg( string $name, string $class = '' ): string {
	static $cache = [];
	if ( ! isset( $cache[ $name ] ) ) {
		$file           = TODO_ACF_DIR . '/assets/img/' . sanitize_file_name( $name ) . '.svg';
		$cache[ $name ] = file_exists( $file ) ? trim( (string) file_get_contents( $file ) ) : '';
	}
	if ( '' === $cache[ $name ] ) {
		return '';
	}
	$attrs = ' aria-hidden="true" focusable="false"' . ( $class ? ' class="' . esc_attr( $class ) . '"' : '' );
	return (string) preg_replace( '/^<svg\b/', '<svg' . $attrs, $cache[ $name ], 1 );
}

/**
 * Titre « display » : *mot* → mot mis en avant (couleur d'accent), retours à la ligne → <br>.
 * Retourne du HTML sûr (texte échappé), à passer à todo_acf_heading().
 */
function todo_acf_accent( string $text ): string {
	$html = esc_html( trim( $text ) );
	$html = (string) preg_replace( '/\*(.+?)\*/s', '<em>$1</em>', $html );
	return nl2br( $html, false );
}

/**
 * Bouton ou lien fléché à partir d'un champ ACF link.
 * $style : accent | light | outline | link. $context : texte lu après le libellé
 * par les lecteurs d'écran quand plusieurs liens ont le même intitulé (RGAA 6.1).
 */
function todo_acf_button( $link, string $style = 'accent', string $context = '' ): string {
	if ( empty( $link['url'] ) ) {
		return '';
	}
	$style = in_array( $style, [ 'accent', 'light', 'outline', 'link' ], true ) ? $style : 'accent';
	$class = 'link' === $style ? 'link-arrow' : 'btn btn--' . $style;
	$blank = ! empty( $link['target'] ) && '_blank' === $link['target'];
	$out   = '<a class="' . esc_attr( $class ) . '" href="' . esc_url( $link['url'] ) . '"' . ( $blank ? ' target="_blank" rel="noopener"' : '' ) . '>';
	$out  .= '<span class="btn__label">' . esc_html( $link['title'] ?: __( 'En savoir plus', 'todo-acf' ) ) . '</span>';
	if ( $context ) {
		$out .= '<span class="sr-only"> — ' . esc_html( $context ) . '</span>';
	}
	if ( $blank ) {
		$out .= '<span class="sr-only"> ' . esc_html__( '(nouvelle fenêtre)', 'todo-acf' ) . '</span>';
	}
	return $out . todo_acf_svg( 'arrow', 'btn__icon' ) . '</a>';
}

/**
 * Liste de boutons (sous-champs link + style) issue d'un répéteur ACF.
 */
function todo_acf_buttons( $rows, string $class = 'actions' ): string {
	if ( empty( $rows ) || ! is_array( $rows ) ) {
		return '';
	}
	$html = '';
	foreach ( $rows as $row ) {
		$html .= todo_acf_button( $row['link'] ?? null, $row['style'] ?? 'accent' );
	}
	return $html ? '<div class="' . esc_attr( $class ) . '">' . $html . '</div>' : '';
}

/**
 * Définition ACF réutilisable d'un répéteur de boutons (pour les fields.php des blocs).
 */
function todo_acf_buttons_field( int $max = 2, string $default = 'accent', string $name = 'buttons' ): array {
	return [
		'name'         => $name,
		'label'        => __( 'Boutons', 'todo-acf' ),
		'type'         => 'repeater',
		'min'          => 0,
		'max'          => $max,
		'layout'       => 'table',
		'button_label' => __( 'Ajouter un bouton', 'todo-acf' ),
		'sub_fields'   => [
			[ 'name' => 'link', 'label' => __( 'Lien', 'todo-acf' ), 'type' => 'link', 'return_format' => 'array', 'required' => 1 ],
			[
				'name'          => 'style',
				'label'         => __( 'Style', 'todo-acf' ),
				'type'          => 'select',
				'choices'       => [ 'accent' => __( 'Orange', 'todo-acf' ), 'light' => __( 'Crème', 'todo-acf' ), 'outline' => __( 'Contour', 'todo-acf' ), 'link' => __( 'Lien souligné', 'todo-acf' ) ],
				'default_value' => $default,
			],
		],
	];
}

/**
 * Instruction commune aux champs titre acceptant la mise en avant.
 */
function todo_acf_accent_help(): string {
	return __( 'Entourer un mot d’astérisques pour le mettre en italique orange : *sensations*. Un retour à la ligne force un saut de ligne.', 'todo-acf' );
}

/**
 * Lien téléphone (tel:) à partir d'un numéro affiché « 06 63 59 61 82 ».
 */
function todo_acf_tel( string $number, string $class = 'tel-link' ): string {
	$number = trim( $number );
	if ( '' === $number ) {
		return '';
	}
	$tel = preg_replace( '/[^\d+]/', '', $number );
	if ( str_starts_with( $tel, '0' ) ) {
		$tel = '+33' . substr( $tel, 1 );
	}
	return '<a class="' . esc_attr( $class ) . '" href="tel:' . esc_attr( $tel ) . '">' . esc_html( $number ) . '</a>';
}

/**
 * Coordonnées du cabinet (page « Réglages du site »), avec les valeurs du site actuel en repli.
 */
function todo_acf_contact(): array {
	return [
		'phone'    => (string) todo_acf_option( 'phone', '06 63 59 61 82' ),
		'email'    => (string) todo_acf_option( 'email', 'lauriegiordanomassage@gmail.com' ),
		'street'   => (string) todo_acf_option( 'street', '22 rue Pierre Dupont' ),
		'city'     => (string) todo_acf_option( 'city', '44100 Nantes' ),
		'district' => (string) todo_acf_option( 'district', 'Chantenay' ),
		'notice'   => (string) todo_acf_option( 'notice', 'Massages à caractère non thérapeutique et non sexuel.' ),
		'lat'      => (float) todo_acf_option( 'lat', 47.20253 ),
		'lng'      => (float) todo_acf_option( 'lng', -1.591194 ),
	];
}
