<?php
/**
 * Inicio de sesión con Google (OAuth 2.0 / OpenID Connect) para wp-login.php.
 * Seguridad: solo entra quien ya tenga usuario en WordPress con ese correo verificado de Google.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function cm_google_activo() {
	return (int) cm_opt( 'google_activo' ) && cm_opt( 'google_client_id' ) && cm_opt( 'google_client_secret' );
}

function cm_google_redirect_uri() {
	return add_query_arg( 'action', 'cm_google', wp_login_url() );
}

function cm_google_boton_html() {
	if ( ! cm_google_activo() ) {
		return '';
	}
	$redirect = isset( $_REQUEST['redirect_to'] ) ? esc_url_raw( wp_unslash( $_REQUEST['redirect_to'] ) ) : '';
	$url      = add_query_arg( array( 'action' => 'cm_google' ), wp_login_url( $redirect ) );
	return '<a class="cm-google" href="' . esc_url( $url ) . '"><svg viewBox="0 0 48 48" aria-hidden="true"><path fill="#FFC107" d="M43.6 20.1H42V20H24v8h11.3C33.7 32.7 29.2 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.8 1.2 7.9 3.1l5.7-5.7C34 6.1 29.3 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20 20-8.9 20-20c0-1.3-.1-2.6-.4-3.9z"/><path fill="#FF3D00" d="m6.3 14.7 6.6 4.8C14.7 15.1 19 12 24 12c3.1 0 5.8 1.2 7.9 3.1l5.7-5.7C34 6.1 29.3 4 24 4 16.3 4 9.7 8.3 6.3 14.7z"/><path fill="#4CAF50" d="M24 44c5.2 0 9.9-2 13.4-5.2l-6.2-5.2C29.2 35.1 26.7 36 24 36c-5.2 0-9.6-3.3-11.3-7.9l-6.5 5C9.5 39.6 16.2 44 24 44z"/><path fill="#1976D2" d="M43.6 20.1H42V20H24v8h11.3c-.8 2.2-2.2 4.2-4.1 5.6l6.2 5.2C37 39.2 44 34 44 24c0-1.3-.1-2.6-.4-3.9z"/></svg><span>Continuar con Google</span></a>';
}

/* Botón por defecto si no está activo el diseño de login del tema. */
add_filter( 'login_message', function ( $msg ) {
	if ( defined( 'CM_LOGIN_THEME_UI' ) || ! cm_google_activo() ) {
		return $msg;
	}
	$action = isset( $_REQUEST['action'] ) ? sanitize_key( $_REQUEST['action'] ) : 'login';
	if ( ! in_array( $action, array( 'login', '' ), true ) ) {
		return $msg;
	}
	$btn = '<div style="margin:0 0 16px;text-align:center;">' . cm_google_boton_html() . '</div>';
	return $btn . $msg;
}, 20 );

function cm_google_error( $codigo ) {
	wp_safe_redirect( add_query_arg( 'cm_google_error', $codigo, wp_login_url() ) );
	exit;
}

add_filter( 'wp_login_errors', function ( $errors ) {
	if ( empty( $_GET['cm_google_error'] ) ) {
		return $errors;
	}
	$m = array(
		'estado'      => 'La sesión con Google expiró. Inténtalo de nuevo.',
		'token'       => 'Google no confirmó tu identidad. Inténtalo de nuevo.',
		'correo'      => 'Tu correo de Google no está verificado.',
		'dominio'     => 'Solo se permiten cuentas del dominio autorizado.',
		'sin_usuario' => 'Tu cuenta de Google no tiene un usuario en este sitio. Pide a un administrador que te cree uno con ese mismo correo.',
		'cancelado'   => 'Cancelaste el acceso con Google.',
		'inactivo'    => 'El acceso con Google no está activado.',
	);
	$c = sanitize_key( $_GET['cm_google_error'] );
	$errors->add( 'cm_google', isset( $m[ $c ] ) ? $m[ $c ] : 'No fue posible ingresar con Google.' );
	return $errors;
} );

add_action( 'login_form_cm_google', function () {
	if ( ! cm_google_activo() ) {
		cm_google_error( 'inactivo' );
	}
	if ( isset( $_GET['error'] ) ) {
		cm_google_error( 'cancelado' );
	}

	// Paso 1: enviar a Google.
	if ( empty( $_GET['code'] ) ) {
		$state = wp_generate_password( 32, false );
		set_transient( 'cm_gstate_' . $state, array(
			'to' => isset( $_GET['redirect_to'] ) ? esc_url_raw( wp_unslash( $_GET['redirect_to'] ) ) : '',
		), 10 * MINUTE_IN_SECONDS );
		setcookie( 'cm_gstate', $state, array( 'expires' => time() + 600, 'path' => COOKIEPATH ? COOKIEPATH : '/', 'secure' => is_ssl(), 'httponly' => true, 'samesite' => 'Lax' ) );
		$params = array(
			'client_id'     => cm_opt( 'google_client_id' ),
			'redirect_uri'  => cm_google_redirect_uri(),
			'response_type' => 'code',
			'scope'         => 'openid email profile',
			'state'         => $state,
			'prompt'        => 'select_account',
		);
		if ( cm_opt( 'google_dominio' ) ) {
			$params['hd'] = cm_opt( 'google_dominio' );
		}
		wp_redirect( 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query( $params, '', '&', PHP_QUERY_RFC3986 ) ); // phpcs:ignore
		exit;
	}

	// Paso 2: Google regresa con el código.
	$state  = isset( $_GET['state'] ) ? sanitize_text_field( wp_unslash( $_GET['state'] ) ) : '';
	$guard  = $state ? get_transient( 'cm_gstate_' . $state ) : false;
	$cookie = isset( $_COOKIE['cm_gstate'] ) ? sanitize_text_field( wp_unslash( $_COOKIE['cm_gstate'] ) ) : '';
	setcookie( 'cm_gstate', '', array( 'expires' => time() - 3600, 'path' => COOKIEPATH ? COOKIEPATH : '/', 'secure' => is_ssl(), 'httponly' => true, 'samesite' => 'Lax' ) );
	if ( ! is_array( $guard ) || ! $cookie || ! hash_equals( $state, $cookie ) ) {
		cm_google_error( 'estado' );
	}
	delete_transient( 'cm_gstate_' . $state );

	$resp = wp_remote_post( 'https://oauth2.googleapis.com/token', array(
		'timeout' => 15,
		'body'    => array(
			'code'          => sanitize_text_field( wp_unslash( $_GET['code'] ) ),
			'client_id'     => cm_opt( 'google_client_id' ),
			'client_secret' => cm_opt( 'google_client_secret' ),
			'redirect_uri'  => cm_google_redirect_uri(),
			'grant_type'    => 'authorization_code',
		),
	) );
	$tok = is_wp_error( $resp ) ? null : json_decode( wp_remote_retrieve_body( $resp ), true );
	if ( empty( $tok['id_token'] ) ) {
		cm_google_error( 'token' );
	}
	$info = wp_remote_get( 'https://oauth2.googleapis.com/tokeninfo?id_token=' . rawurlencode( $tok['id_token'] ), array( 'timeout' => 15 ) );
	$info = is_wp_error( $info ) ? null : json_decode( wp_remote_retrieve_body( $info ), true );
	if ( empty( $info['aud'] ) || cm_opt( 'google_client_id' ) !== $info['aud'] || ! in_array( $info['iss'], array( 'accounts.google.com', 'https://accounts.google.com' ), true ) ) {
		cm_google_error( 'token' );
	}
	if ( empty( $info['email'] ) || 'true' !== (string) $info['email_verified'] ) {
		cm_google_error( 'correo' );
	}
	$dom = strtolower( trim( cm_opt( 'google_dominio' ) ) );
	if ( $dom && ( empty( $info['hd'] ) || strtolower( $info['hd'] ) !== $dom ) ) {
		cm_google_error( 'dominio' );
	}
	$user = get_user_by( 'email', sanitize_email( $info['email'] ) );
	if ( ! $user ) {
		cm_google_error( 'sin_usuario' );
	}

	wp_set_current_user( $user->ID );
	wp_set_auth_cookie( $user->ID, true, is_ssl() );
	do_action( 'wp_login', $user->user_login, $user );
	$to = $guard['to'] ? $guard['to'] : admin_url();
	$to = apply_filters( 'login_redirect', $to, $guard['to'], $user );
	wp_safe_redirect( $to ? $to : admin_url() );
	exit;
} );
