<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'after_setup_theme', function () {
	register_nav_menus( array(
		'cm-principal' => 'Menú principal (cabecera)',
		'cm-empresa'   => 'Pie: Nuestra empresa',
		'cm-legal'     => 'Pie: Legal',
	) );
	add_theme_support( 'custom-logo', array( 'height' => 120, 'width' => 400, 'flex-height' => true, 'flex-width' => true ) );
	add_image_size( 'cm-card', 720, 480, true );
}, 20 );

/* Estilos y scripts: fuentes de marca (Oswald + Montserrat), CSS del sistema y JS diferido. */
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'cm-fonts', 'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Oswald:wght@500;600;700&display=swap', array(), null );
	$css = CM_DIR . '/assets/css/main.css';
	wp_enqueue_style( 'cm-main', CM_URI . '/assets/css/main.css', array(), file_exists( $css ) ? filemtime( $css ) : CM_VERSION );
	$js = CM_DIR . '/assets/js/main.js';
	wp_enqueue_script( 'cm-main', CM_URI . '/assets/js/main.js', array(), file_exists( $js ) ? filemtime( $js ) : CM_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
}, 20 );

add_action( 'wp_head', function () {
	echo '<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
	echo '<meta name="theme-color" content="#006B2B">' . "\n";
}, 1 );

/* Rendimiento: fuera emojis y embeds que no se usan. */
add_action( 'init', function () {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_head', 'wp_oembed_add_host_js' );
} );

add_filter( 'body_class', function ( $c ) {
	$c[] = 'cm-site';
	return $c;
} );

/* Hello Elementor: usamos nuestra propia cabecera/pie y el enlace "Saltar al contenido" en español. */
add_filter( 'hello_elementor_enable_skip_link', '__return_false' );
add_filter( 'hello_elementor_header_footer', '__return_false' ); // no cargar el CSS de cabecera/pie de Hello
add_filter( 'hello_elementor_page_title', function ( $show ) {
	return is_front_page() ? false : $show;
} );

/* Menú por defecto si aún no se ha asignado uno. */
function cm_menu_fallback() {
	$items = array(
		'Rutas'     => '/rutas/',
		'Servicios' => '/servicios/',
		'App móvil' => '/app-movil/',
		'Nosotros'  => '/nosotros/',
		'Contacto'  => '/contactanos/',
	);
	echo '<ul class="cm-nav__list">';
	foreach ( $items as $t => $u ) {
		echo '<li class="menu-item"><a href="' . esc_url( home_url( $u ) ) . '">' . esc_html( $t ) . '</a></li>';
	}
	echo '</ul>';
}

function cm_logo( $variante = 'color' ) {
	$id = 'negativo' === $variante ? (int) get_option( 'cm_logo_negativo' ) : (int) get_theme_mod( 'custom_logo' );
	$nombre = get_bloginfo( 'name' );
	if ( $id ) {
		return wp_get_attachment_image( $id, 'full', false, array(
			'class'    => 'cm-logo__img',
			'alt'      => $nombre,
			'loading'  => 'negativo' === $variante ? 'lazy' : 'eager',
			'decoding' => 'async',
		) );
	}
	return '<span class="cm-logo__text">COOTRANS<b>MOSQUERA</b></span>';
}
