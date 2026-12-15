<?php
/**
 * Roles y permisos propios.
 * - cm_editar_info: editar la información del sitio (administradores y editores).
 * - cm_ver_solicitudes: consultar las solicitudes de los formularios.
 * - Rol "Consulta de solicitudes": solo puede entrar a ver solicitudes; nada más.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CM_ROLES_VERSION', '1' );

function cm_registrar_roles() {
	if ( CM_ROLES_VERSION === get_option( 'cm_roles_version' ) ) {
		return;
	}
	remove_role( 'cm_consulta' );
	add_role( 'cm_consulta', 'Consulta de solicitudes', array(
		'read'               => true,
		'cm_ver_solicitudes' => true,
	) );
	foreach ( array( 'administrator' => array( 'cm_editar_info', 'cm_ver_solicitudes', 'cm_gestionar_solicitudes' ), 'editor' => array( 'cm_editar_info', 'cm_ver_solicitudes' ) ) as $rol => $caps ) {
		$r = get_role( $rol );
		if ( $r ) {
			foreach ( $caps as $c ) {
				$r->add_cap( $c );
			}
		}
	}
	update_option( 'cm_roles_version', CM_ROLES_VERSION );
}
add_action( 'init', 'cm_registrar_roles', 5 );

function cm_es_consulta( $user = null ) {
	$user = $user ? $user : wp_get_current_user();
	return $user && $user->exists() && user_can( $user, 'cm_ver_solicitudes' ) && ! user_can( $user, 'edit_posts' );
}

/* Al iniciar sesión, el rol de consulta va directo a Solicitudes. */
add_filter( 'login_redirect', function ( $to, $requested, $user ) {
	if ( $user instanceof WP_User && cm_es_consulta( $user ) ) {
		return admin_url( 'admin.php?page=cm-solicitudes' );
	}
	return $to;
}, 10, 3 );

/* Escritorio limpio para el rol de consulta: solo Solicitudes y su perfil. */
add_action( 'admin_menu', function () {
	if ( ! cm_es_consulta() ) {
		return;
	}
	global $menu;
	foreach ( (array) $menu as $item ) {
		if ( isset( $item[2] ) && ! in_array( $item[2], array( 'cm-solicitudes', 'profile.php' ), true ) ) {
			remove_menu_page( $item[2] );
		}
	}
}, 999 );

add_action( 'admin_init', function () {
	if ( ! cm_es_consulta() || wp_doing_ajax() ) {
		return;
	}
	global $pagenow;
	$permitidas = array( 'admin.php', 'profile.php', 'admin-post.php' );
	if ( ! in_array( $pagenow, $permitidas, true ) || ( 'admin.php' === $pagenow && ( ! isset( $_GET['page'] ) || 'cm-solicitudes' !== $_GET['page'] ) ) ) {
		wp_safe_redirect( admin_url( 'admin.php?page=cm-solicitudes' ) );
		exit;
	}
} );

add_action( 'admin_bar_menu', function ( $bar ) {
	if ( cm_es_consulta() ) {
		foreach ( array( 'wp-logo', 'comments', 'new-content', 'updates', 'site-name' ) as $n ) {
			$bar->remove_node( $n );
		}
	}
}, 999 );
