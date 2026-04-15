<?php
/**
 * Theme setup for Mindfulness com Leticia.
 *
 * @package mindfulness-com-leticia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mcl_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'mindfulness-com-leticia' ),
		)
	);
}
add_action( 'after_setup_theme', 'mcl_theme_setup' );

function mcl_enqueue_assets() {
	wp_enqueue_style(
		'mcl-google-fonts',
		'https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'mcl-theme-style',
		get_stylesheet_uri(),
		array( 'mcl-google-fonts' ),
		wp_get_theme()->get( 'Version' )
	);

	wp_enqueue_script(
		'mcl-theme-script',
		get_template_directory_uri() . '/assets/js/theme.js',
		array(),
		wp_get_theme()->get( 'Version' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'mcl_enqueue_assets' );

function mcl_render_primary_menu() {
	if ( has_nav_menu( 'primary' ) ) {
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'nav',
				'fallback_cb'    => false,
			)
		);
		return;
	}
	?>
	<nav class="nav" aria-label="<?php esc_attr_e( 'Primary', 'mindfulness-com-leticia' ); ?>">
		<a href="#beneficios"><?php esc_html_e( 'Beneficios', 'mindfulness-com-leticia' ); ?></a>
		<a href="#aulas"><?php esc_html_e( 'Aulas', 'mindfulness-com-leticia' ); ?></a>
		<a href="#depoimentos"><?php esc_html_e( 'Depoimentos', 'mindfulness-com-leticia' ); ?></a>
		<a href="#professora"><?php esc_html_e( 'Professora', 'mindfulness-com-leticia' ); ?></a>
		<a href="#inscricao"><?php esc_html_e( 'Inscricao', 'mindfulness-com-leticia' ); ?></a>
	</nav>
	<?php
}
