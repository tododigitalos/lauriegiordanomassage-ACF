<?php
/**
 * ACF Pro : dépendance, stockage JSON versionné, page d'options.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_notices', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		echo '<div class="notice notice-error"><p>' . esc_html__( 'Le thème Laurie Giordano by Todo Digital requiert ACF Pro (Flexible Content, Options Page).', 'todo-acf' ) . '</p></div>';
	}
} );

// Groupes créés dans l'UI ACF (CPT, taxonomies, champs projet) → JSON dans le thème, donc dans Git.
add_filter( 'acf/settings/save_json', fn() => get_stylesheet_directory() . '/acf-json' );
add_filter( 'acf/settings/load_json', function ( array $paths ) {
	$paths[] = TODO_ACF_DIR . '/acf-json';
	if ( is_child_theme() ) {
		$paths[] = get_stylesheet_directory() . '/acf-json';
	}
	return array_unique( $paths );
} );

// Page d'options "Réglages du site" (coordonnées, réseaux, textes globaux…).
add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_options_page' ) ) {
		return;
	}
	acf_add_options_page( [
		'page_title' => __( 'Réglages du site', 'todo-acf' ),
		'menu_title' => __( 'Réglages du site', 'todo-acf' ),
		'menu_slug'  => 'site-settings',
		'capability' => 'manage_options',
		'position'   => 61,
		'icon_url'   => 'dashicons-admin-generic',
		'autoload'   => true,
	] );
} );

// Les champs ACF restent lisibles par Rank Math pour l'analyse SEO (addon ACF de Rank Math).
add_filter( 'acf/settings/show_admin', fn() => current_user_can( 'manage_options' ) );

// Champs de la page d'options : logo typographique, coordonnées, bouton du header, pied de page.
add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	$f = fn( string $name, string $label, string $type = 'text', array $extra = [] ) => array_merge( [ 'key' => 'field_todo_' . $name, 'name' => $name, 'label' => $label, 'type' => $type ], $extra );
	acf_add_local_field_group( [
		'key'      => 'group_todo_site_settings',
		'title'    => __( 'Coordonnées, en-tête et pied de page', 'todo-acf' ),
		'fields'   => [
			$f( 'tab_identity', __( 'Identité', 'todo-acf' ), 'tab' ),
			$f( 'logo_name', __( 'Nom (logo)', 'todo-acf' ), 'text', [ 'placeholder' => 'Laurie Giordano', 'wrapper' => [ 'width' => '50' ], 'instructions' => __( 'Logo typographique, utilisé si aucun logo image n’est défini dans Apparence › Personnaliser.', 'todo-acf' ) ] ),
			$f( 'logo_tagline', __( 'Mention sous le nom', 'todo-acf' ), 'text', [ 'placeholder' => 'Praticienne en massage bien-être', 'wrapper' => [ 'width' => '50' ] ] ),
			$f( 'tab_contact', __( 'Coordonnées', 'todo-acf' ), 'tab' ),
			$f( 'phone', __( 'Téléphone', 'todo-acf' ), 'text', [ 'placeholder' => '06 63 59 61 82', 'wrapper' => [ 'width' => '50' ] ] ),
			$f( 'email', __( 'E-mail', 'todo-acf' ), 'email', [ 'placeholder' => 'lauriegiordanomassage@gmail.com', 'wrapper' => [ 'width' => '50' ] ] ),
			$f( 'street', __( 'Adresse', 'todo-acf' ), 'text', [ 'placeholder' => '22 rue Pierre Dupont', 'wrapper' => [ 'width' => '40' ] ] ),
			$f( 'city', __( 'Code postal et ville', 'todo-acf' ), 'text', [ 'placeholder' => '44100 Nantes', 'wrapper' => [ 'width' => '30' ] ] ),
			$f( 'district', __( 'Quartier', 'todo-acf' ), 'text', [ 'placeholder' => 'Chantenay', 'wrapper' => [ 'width' => '30' ] ] ),
			$f( 'lat', __( 'Latitude (carte)', 'todo-acf' ), 'number', [ 'placeholder' => '47.20253', 'step' => 'any', 'wrapper' => [ 'width' => '50' ], 'instructions' => __( 'Position du repère sur la carte. Clic droit sur le lieu dans OpenStreetMap ou Google Maps pour copier les coordonnées.', 'todo-acf' ) ] ),
			$f( 'lng', __( 'Longitude (carte)', 'todo-acf' ), 'number', [ 'placeholder' => '-1.591194', 'step' => 'any', 'wrapper' => [ 'width' => '50' ] ] ),
			$f( 'carto_key', __( 'Clé API CARTO (carte)', 'todo-acf' ), 'text', [ 'instructions' => __( 'Clé gratuite à demander sur carto.com/basemaps/apikey. Avec la clé : fond CARTO, comme l’ancien site ; sans clé : fond Esri. Restreindre la clé au domaine du site dans le tableau de bord CARTO.', 'todo-acf' ) ] ),
			$f( 'notice', __( 'Mention légale des soins', 'todo-acf' ), 'text', [ 'placeholder' => 'Massages à caractère non thérapeutique et non sexuel.', 'instructions' => __( 'Affichée dans le pied de page.', 'todo-acf' ) ] ),
			$f( 'tab_layout', __( 'En-tête et pied de page', 'todo-acf' ), 'tab' ),
			$f( 'header_cta', __( 'Bouton du header', 'todo-acf' ), 'link', [ 'return_format' => 'array', 'instructions' => __( 'Par défaut : « Prendre rendez-vous » vers la page « contact ».', 'todo-acf' ) ] ),
			$f( 'copyright', __( 'Mention de bas de page', 'todo-acf' ), 'text', [ 'placeholder' => '© {year} Laurie Giordano', 'instructions' => __( '{year} est remplacé par l’année en cours.', 'todo-acf' ) ] ),
		],
		'location' => [ [ [ 'param' => 'options_page', 'operator' => '==', 'value' => 'site-settings' ] ] ],
	] );
} );

/**
 * Valeur d'option ACF avec repli.
 */
function todo_acf_option( string $name, $default = '' ) {
	$value = function_exists( 'get_field' ) ? get_field( $name, 'option' ) : null;
	return ( null === $value || '' === $value || false === $value ) ? $default : $value;
}
