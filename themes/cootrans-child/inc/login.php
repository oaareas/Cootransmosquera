<?php
/**
 * Diseño de la pantalla de acceso (wp-login.php) con la marca de Cootransmosquera.
 * La lógica de Google OAuth 2.0 vive en el plugin Cootransmosquera Core.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CM_LOGIN_THEME_UI', true );

add_action( 'login_enqueue_scripts', function () {
	wp_enqueue_style( 'cm-fonts', 'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Oswald:wght@500;600;700&display=swap', array(), null );
	wp_enqueue_style( 'cm-login', CM_URI . '/assets/css/login.css', array( 'login' ), filemtime( CM_DIR . '/assets/css/login.css' ) );
	$foto = cm_img_id( 'hero_imagen', 'bus' );
	$logo = (int) get_theme_mod( 'custom_logo' );
	$css  = '';
	if ( $foto ) {
		$css .= '.cm-login-brand__bus{background-image:url(' . esc_url( wp_get_attachment_image_url( $foto, 'large' ) ) . ')}';
	}
	if ( $logo ) {
		$css .= '.login h1 a{background-image:url(' . esc_url( wp_get_attachment_image_url( $logo, 'medium' ) ) . ')!important}';
	}
	wp_add_inline_style( 'cm-login', $css );
} );

add_filter( 'login_headerurl', function () {
	return home_url( '/' );
} );
add_filter( 'login_headertext', function () {
	return get_bloginfo( 'name' );
} );
add_filter( 'login_body_class', function ( $c ) {
	$c[] = 'cm-login';
	return $c;
} );

/* Panel de marca a la izquierda. */
add_action( 'login_header', function () {
	$neg = (int) get_option( 'cm_logo_negativo' );
	?>
	<aside class="cm-login-brand" aria-hidden="true">
		<div class="cm-login-brand__top">
			<?php echo $neg ? wp_get_attachment_image( $neg, 'medium', false, array( 'class' => 'cm-login-brand__logo', 'alt' => '' ) ) : '<span class="cm-login-brand__name">COOTRANSMOSQUERA</span>'; ?>
		</div>
		<div class="cm-login-brand__mid">
			<p class="cm-login-brand__eyebrow">Panel administrativo</p>
			<p class="cm-login-brand__title">Movemos a Mosquera <span>desde 1994</span></p>
			<ul class="cm-login-brand__list">
				<li>Actualiza rutas, horarios y tarifas</li>
				<li>Consulta PQRSF y solicitudes</li>
				<li>Edita la información del sitio</li>
			</ul>
		</div>
		<div class="cm-login-brand__bus"></div>
		<div class="cm-login-brand__road"></div>
	</aside>
	<?php
} );

/* Botón de Google y textos sobre el formulario. */
add_filter( 'login_message', function ( $msg ) {
	$action = isset( $_REQUEST['action'] ) ? sanitize_key( $_REQUEST['action'] ) : 'login';
	if ( ! in_array( $action, array( 'login', '' ), true ) ) {
		return $msg;
	}
	$html = '<div class="cm-login-intro"><h2>¡Hola de nuevo!</h2><p>Ingresa para administrar el sitio de Cootransmosquera.</p></div>';
	if ( function_exists( 'cm_google_activo' ) && cm_google_activo() && function_exists( 'cm_google_boton_html' ) ) {
		$html .= cm_google_boton_html();
		$html .= '<p class="cm-login-sep"><span>o con tu usuario</span></p>';
	}
	return $html . $msg;
}, 10 );

add_filter( 'gettext', function ( $t, $orig, $dom ) {
	if ( 'default' === $dom && 'Log In' === $orig && did_action( 'login_init' ) ) {
		return 'Ingresar';
	}
	return $t;
}, 10, 3 );

/* Ocultar selector de idioma y enlace de política de privacidad en la pantalla de acceso. */
add_filter( 'login_display_language_dropdown', '__return_false' );
add_filter( 'the_privacy_policy_link', function ( $link ) {
	return did_action( 'login_init' ) ? '' : $link;
} );
