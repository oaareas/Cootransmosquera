<?php
/**
 * Cootransmosquera — tema hijo de Hello Elementor.
 * La lógica de negocio, CPTs, formularios e integraciones viven en el plugin «Cootransmosquera Core».
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CM_VERSION', '1.2.0' );
define( 'CM_DIR', get_stylesheet_directory() );
define( 'CM_URI', get_stylesheet_directory_uri() );

require CM_DIR . '/inc/setup.php';
require CM_DIR . '/inc/shortcodes.php';
require CM_DIR . '/inc/bloques.php';
require CM_DIR . '/inc/login.php';
require CM_DIR . '/inc/installer.php';

/* Aviso y respaldo seguro si el plugin Cootransmosquera Core aún no está activado. */
add_action( 'admin_notices', function () {
	if ( ! defined( 'CM_CORE_VERSION' ) && current_user_can( 'activate_plugins' ) ) {
		echo '<div class="notice notice-warning"><p><strong>Tema Cootransmosquera:</strong> activa el plugin <strong>Cootransmosquera Core</strong> en <a href="' . esc_url( admin_url( 'plugins.php' ) ) . '">Plugins</a> para habilitar rutas, formularios, solicitudes y ajustes del sitio.</p></div>';
	}
} );

/**
 * Se registra solo en frontend/login si el plugin no se cargó,
 * evitando colisiones cuando WordPress activa el plugin dentro de wp-admin.
 */
function cm_cargar_respaldos() {
	if ( defined( 'CM_CORE_VERSION' ) ) {
		return;
	}
	if ( ! function_exists( 'cm_opt' ) ) {
		function cm_opt( $k ) { return ''; }
	}
	if ( ! function_exists( 'cm_lineas' ) ) {
		function cm_lineas( $k ) { return array(); }
	}
	if ( ! function_exists( 'cm_img_id' ) ) {
		function cm_img_id( $opt, $fallback ) { return 0; }
	}
	if ( ! function_exists( 'cm_datos' ) ) {
		function cm_datos() {
			return array(
				'nombre' => get_bloginfo( 'name' ), 'nit' => '', 'fundacion' => '', 'direccion' => '',
				'ciudad' => '', 'depto' => '', 'tel1' => '', 'tel2' => '', 'cel1' => '', 'cel2' => '',
				'whatsapp' => '', 'email' => get_option( 'admin_email' ), 'horario' => '',
				'app_android' => '', 'app_ios' => '', 'redes' => array(),
			);
		}
	}
	if ( ! function_exists( 'cm_tel_link' ) ) {
		function cm_tel_link( $numero ) { return 'tel:' . preg_replace( '/\D/', '', (string) $numero ); }
	}
	if ( ! function_exists( 'cm_wa_link' ) ) {
		function cm_wa_link( $mensaje = '' ) { return '#'; }
	}
	if ( ! function_exists( 'cm_enlace' ) ) {
		function cm_enlace( $u ) { return home_url( '/' ); }
	}
	if ( ! function_exists( 'cm_icon' ) ) {
		function cm_icon( $name, $class = '' ) { return ''; }
	}
}
add_action( 'wp', 'cm_cargar_respaldos', 1 );
add_action( 'login_init', 'cm_cargar_respaldos', 1 );
