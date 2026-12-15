<?php
/**
 * Protección anti-spam de los formularios: Google reCAPTCHA (v2 casilla o v3 invisible)
 * o Cloudflare Turnstile. Se configura en Cootransmosquera → Formularios.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Proveedor activo, solo si tiene sus dos claves. */
function cm_captcha_activo() {
	$t = cm_opt( 'captcha_tipo' );
	if ( in_array( $t, array( 'recaptcha_v2', 'recaptcha_v3' ), true ) && cm_opt( 'recaptcha_site' ) && cm_opt( 'recaptcha_secret' ) ) {
		return $t;
	}
	if ( 'turnstile' === $t && cm_opt( 'turnstile_site' ) && cm_opt( 'turnstile_secret' ) ) {
		return $t;
	}
	return '';
}

/** HTML del captcha dentro del formulario (y carga del script del proveedor). */
function cm_captcha_html() {
	$t = cm_captcha_activo();
	if ( ! $t ) {
		return '';
	}
	if ( 'recaptcha_v2' === $t ) {
		wp_enqueue_script( 'cm-recaptcha', 'https://www.google.com/recaptcha/api.js?hl=es-419', array(), null, array( 'strategy' => 'async', 'in_footer' => true ) );
		return '<div class="cm-field cm-field--full cm-captcha"><div class="g-recaptcha" data-sitekey="' . esc_attr( cm_opt( 'recaptcha_site' ) ) . '"></div></div>';
	}
	if ( 'recaptcha_v3' === $t ) {
		$site = cm_opt( 'recaptcha_site' );
		wp_enqueue_script( 'cm-recaptcha', 'https://www.google.com/recaptcha/api.js?render=' . rawurlencode( $site ) . '&hl=es-419', array(), null, array( 'in_footer' => true ) );
		wp_add_inline_script( 'cm-recaptcha', '(function(){document.querySelectorAll("form.cm-form").forEach(function(f){f.addEventListener("submit",function(e){if(f.dataset.cmOk){return;}e.preventDefault();grecaptcha.ready(function(){grecaptcha.execute(' . wp_json_encode( $site ) . ',{action:"cm_form"}).then(function(tk){f.querySelector("[name=g-recaptcha-response]").value=tk;f.dataset.cmOk=1;f.submit();});});});});})();' );
		return '<input type="hidden" name="g-recaptcha-response" value=""><p class="cm-field cm-field--full cm-captcha-legal">Este sitio está protegido por reCAPTCHA de Google. Aplican su <a href="https://policies.google.com/privacy" target="_blank" rel="noopener">Política de privacidad</a> y sus <a href="https://policies.google.com/terms" target="_blank" rel="noopener">Condiciones</a>.</p>';
	}
	wp_enqueue_script( 'cm-turnstile', 'https://challenges.cloudflare.com/turnstile/v0/api.js', array(), null, array( 'strategy' => 'async', 'in_footer' => true ) );
	return '<div class="cm-field cm-field--full cm-captcha"><div class="cf-turnstile" data-sitekey="' . esc_attr( cm_opt( 'turnstile_site' ) ) . '" data-language="es" data-theme="light" data-size="flexible"></div></div>';
}

/**
 * Verifica la respuesta del captcha con el proveedor.
 * @return bool
 */
function cm_captcha_verificar() {
	$t = cm_captcha_activo();
	if ( ! $t ) {
		return true;
	}
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	if ( 'turnstile' === $t ) {
		$token = isset( $_POST['cf-turnstile-response'] ) ? sanitize_text_field( wp_unslash( $_POST['cf-turnstile-response'] ) ) : '';
		$url   = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';
		$body  = array( 'secret' => cm_opt( 'turnstile_secret' ), 'response' => $token, 'remoteip' => $ip );
	} else {
		$token = isset( $_POST['g-recaptcha-response'] ) ? sanitize_text_field( wp_unslash( $_POST['g-recaptcha-response'] ) ) : '';
		$url   = 'https://www.google.com/recaptcha/api/siteverify';
		$body  = array( 'secret' => cm_opt( 'recaptcha_secret' ), 'response' => $token, 'remoteip' => $ip );
	}
	if ( '' === $token ) {
		return false;
	}
	$r = wp_remote_post( $url, array( 'timeout' => 10, 'body' => $body ) );
	if ( is_wp_error( $r ) ) {
		// Si el proveedor no responde no bloqueamos al usuario: quedan el nonce, el campo trampa y el límite por IP.
		return true;
	}
	$j = json_decode( wp_remote_retrieve_body( $r ), true );
	if ( empty( $j['success'] ) ) {
		return false;
	}
	if ( 'recaptcha_v3' === $t ) {
		$umbral = (float) cm_opt( 'recaptcha_umbral' );
		$umbral = $umbral > 0 && $umbral <= 1 ? $umbral : 0.5;
		if ( ( isset( $j['score'] ) && (float) $j['score'] < $umbral ) || ( isset( $j['action'] ) && 'cm_form' !== $j['action'] ) ) {
			return false;
		}
	}
	return true;
}
