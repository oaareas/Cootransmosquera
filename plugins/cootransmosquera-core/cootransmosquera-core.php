<?php
/**
 * Plugin Name:       Cootransmosquera Core
 * Plugin URI:        https://cootransmosquera.com/
 * Description:       Funcionalidad central de Cootransmosquera Ltda.: panel de información institucional, rutas (cm_ruta), formularios y visor de solicitudes (PQRSF, contacto, empleo, cotizaciones), correos HTML, Google Sheets, anti-spam, roles, Google OAuth y SEO estructurado.
 * Version:           1.2.0
 * Requires at least: 6.4
 * Requires PHP:      7.4
 * Author:            Cootransmosquera Ltda.
 * Author URI:        https://cootransmosquera.com/
 * Text Domain:       cootrans
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CM_CORE_VERSION', '1.2.0' );
define( 'CM_CORE_FILE', __FILE__ );
define( 'CM_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'CM_CORE_URI', plugin_dir_url( __FILE__ ) );

/**
 * Datos de la empresa: se editan en el escritorio (menú Cootransmosquera) y se usan en
 * cabecera, pie, schema, formularios y bloques.
 */
function cm_datos() {
	$a     = cm_ajustes();
	$redes = array();
	foreach ( array( 'facebook', 'instagram', 'linkedin', 'youtube' ) as $r ) {
		if ( ! empty( $a[ $r ] ) ) {
			$redes[ $r ] = $a[ $r ];
		}
	}
	return array(
		'nombre'      => $a['nombre'],
		'nit'         => $a['nit'],
		'fundacion'   => $a['fundacion'],
		'direccion'   => $a['direccion'],
		'ciudad'      => $a['ciudad'],
		'depto'       => $a['depto'],
		'tel1'        => $a['tel1'],
		'tel2'        => $a['tel2'],
		'cel1'        => $a['cel1'],
		'cel2'        => $a['cel2'],
		'whatsapp'    => $a['whatsapp'],
		'email'       => $a['email'],
		'horario'     => trim( $a['horario_dias'] . ' · ' . $a['horario_horas'] . ( $a['horario_nota'] ? ' (' . $a['horario_nota'] . ')' : '' ) ),
		'app_android' => $a['app_android'],
		'app_ios'     => $a['app_ios'],
		'redes'       => $redes,
	);
}

function cm_tel_link( $numero ) {
	$d = preg_replace( '/\D/', '', (string) $numero );
	return 'tel:+57' . $d;
}

function cm_wa_link( $mensaje = '' ) {
	if ( '' === $mensaje ) {
		$mensaje = cm_opt( 'wa_mensaje' );
	}
	return 'https://wa.me/' . cm_datos()['whatsapp'] . '?text=' . rawurlencode( $mensaje );
}

/** Convierte un enlace configurado en el panel ("whatsapp", "/rutas/" o URL completa) en URL. */
function cm_enlace( $u ) {
	$u = trim( (string) $u );
	if ( '' === $u || 'whatsapp' === strtolower( $u ) ) {
		return cm_wa_link();
	}
	return 0 === strpos( $u, 'http' ) ? $u : home_url( $u );
}

require_once CM_CORE_DIR . 'inc/ajustes.php';
require_once CM_CORE_DIR . 'inc/roles.php';
require_once CM_CORE_DIR . 'inc/icons.php';
require_once CM_CORE_DIR . 'inc/rutas.php';
require_once CM_CORE_DIR . 'inc/forms.php';
require_once CM_CORE_DIR . 'inc/seo.php';
require_once CM_CORE_DIR . 'inc/sheets.php';
require_once CM_CORE_DIR . 'inc/captcha.php';
require_once CM_CORE_DIR . 'inc/correo.php';
require_once CM_CORE_DIR . 'inc/solicitudes.php';
require_once CM_CORE_DIR . 'inc/login-oauth.php';

register_activation_hook( __FILE__, function () {
	delete_option( 'cm_roles_version' );
	cm_registrar_roles();
	cm_registrar_rutas();
	cm_registrar_solicitudes();
	flush_rewrite_rules();
} );

register_deactivation_hook( __FILE__, function () {
	flush_rewrite_rules();
} );

/* Evita banners promocionales y sugerencias de plugins de terceros en el escritorio. */
add_filter( 'elementor/core/admin/notices', '__return_empty_array', 99 );
add_action( 'admin_notices', function () {
	if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->admin ) ) {
		$notices = \Elementor\Plugin::$instance->admin->get_component( 'admin-notices' );
		if ( $notices ) {
			remove_action( 'admin_notices', array( $notices, 'admin_notices' ), 20 );
		}
	}
}, 1 );
add_action( 'admin_enqueue_scripts', function () {
	wp_dequeue_script( 'media-hints' );
}, 99 );
