<?php
/**
 * Instalador de la propuesta: crea las páginas en Elementor (contenedores Flexbox editables),
 * menús, rutas, ajustes de lectura, kit global de Elementor (colores y fuentes de marca)
 * e importa logos e imágenes desde cootransmosquera.com.
 *
 * Se ejecuta una sola vez. Para reconstruir las páginas: /wp-admin/?cm_reinstalar=1 (administrador).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CM_INSTALL_VERSION', '1.1.0' );

add_action( 'init', 'cm_maybe_install', 50 );
function cm_maybe_install() {
	if ( ! is_admin() || wp_doing_cron() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
		return;
	}
	if ( ! current_user_can( 'manage_options' ) || ! class_exists( '\Elementor\Plugin' ) ) {
		return;
	}
	$forzar = isset( $_GET['cm_reinstalar'] );
	$previa = get_option( 'cm_instalado' );
	if ( $previa && version_compare( $previa, CM_INSTALL_VERSION, '<' ) ) {
		$forzar = true; // actualización del tema: regenera las páginas generadas
	}
	if ( ! $forzar && CM_INSTALL_VERSION === get_option( 'cm_instalado' ) ) {
		return;
	}
	if ( get_transient( 'cm_lock_instalador' ) ) {
		return;
	}
	set_transient( 'cm_lock_instalador', 1, 5 * MINUTE_IN_SECONDS );
	$timeout = function () { return 25; };
	add_filter( 'http_request_timeout', $timeout );
	try {
		cm_install( $forzar );
	} catch ( \Throwable $e ) {
		update_option( 'cm_install_log', get_option( 'cm_install_log', '' ) . "\nError: " . $e->getMessage(), false );
	}
	remove_filter( 'http_request_timeout', $timeout );
	delete_transient( 'cm_lock_instalador' );
}

/* ================== Constructores de elementos Elementor ================== */

function cm_e_id() {
	static $n = 0;
	$n++;
	return substr( md5( 'cm' . $n . wp_rand() ), 0, 7 );
}

function cm_c( $cls, $children, $o = array() ) {
	$s = array(
		'content_width'  => 'full',
		'flex_direction' => isset( $o['dir'] ) ? $o['dir'] : 'column',
		'css_classes'    => $cls,
	);
	if ( ! empty( $o['tag'] ) ) {
		$s['html_tag'] = $o['tag'];
	}
	if ( ! empty( $o['id'] ) ) {
		$s['_element_id'] = $o['id'];
	}
	return array(
		'id'       => cm_e_id(),
		'elType'   => 'container',
		'isInner'  => ! empty( $o['inner'] ),
		'settings' => $s,
		'elements' => cm_mark_inner( array_values( array_filter( $children ) ) ),
	);
}
function cm_mark_inner( $els ) {
	foreach ( $els as &$e ) {
		if ( 'container' === $e['elType'] ) {
			$e['isInner'] = true;
		}
	}
	return $els;
}
function cm_w( $type, $settings ) {
	return array( 'id' => cm_e_id(), 'elType' => 'widget', 'widgetType' => $type, 'isInner' => false, 'settings' => $settings, 'elements' => array() );
}
function cm_h( $text, $tag = 'h2', $cls = '' ) {
	return cm_w( 'heading', array( 'title' => $text, 'header_size' => $tag, '_css_classes' => $cls ) );
}
function cm_t( $html, $cls = '' ) {
	return cm_w( 'text-editor', array( 'editor' => $html, '_css_classes' => $cls ) );
}
function cm_fa( $icon ) {
	$lib = 0 === strpos( $icon, 'fab ' ) ? 'fa-brands' : ( 0 === strpos( $icon, 'far ' ) ? 'fa-regular' : 'fa-solid' );
	return array( 'value' => $icon, 'library' => $lib );
}
function cm_url( $u ) {
	if ( 'wa' === $u ) {
		return cm_wa_link();
	}
	if ( 'play' === $u ) {
		return cm_datos()['app_android'];
	}
	return 0 === strpos( $u, 'http' ) ? $u : home_url( $u );
}
function cm_b( $text, $url, $variant = 'primary', $icon = '' ) {
	$href = cm_url( $url );
	$ext  = 0 !== strpos( $href, home_url() );
	$s    = array(
		'text'         => $text,
		'link'         => array( 'url' => $href, 'is_external' => $ext ? 'on' : '', 'nofollow' => '' ),
		'_css_classes' => 'cm-b cm-b--' . $variant,
	);
	if ( 'wa' === $url && ! $icon ) {
		$icon = 'fab fa-whatsapp';
	}
	if ( $icon ) {
		$s['selected_icon'] = cm_fa( $icon );
		$s['icon_align']    = 'left';
	}
	return cm_w( 'button', $s );
}
function cm_img( $key, $cls = '', $size = 'large' ) {
	$imgs = get_option( 'cm_imgs', array() );
	if ( empty( $imgs[ $key ] ) ) {
		return null;
	}
	$id = (int) $imgs[ $key ];
	return cm_w( 'image', array(
		'image'        => array( 'url' => wp_get_attachment_image_url( $id, 'full' ), 'id' => $id, 'source' => 'library', 'alt' => get_post_meta( $id, '_wp_attachment_image_alt', true ) ),
		'image_size'   => $size,
		'_css_classes' => $cls,
	) );
}
function cm_ib( $icon, $title, $desc, $cls, $url = '' ) {
	$s = array(
		'selected_icon'    => cm_fa( $icon ),
		'title_text'       => $title,
		'description_text' => $desc,
		'title_size'       => 'h3',
		'position'         => 'top',
		'_css_classes'     => $cls,
	);
	if ( $url ) {
		$href      = cm_url( $url );
		$s['link'] = array( 'url' => $href, 'is_external' => 0 !== strpos( $href, home_url() ) ? 'on' : '', 'nofollow' => '' );
	}
	return cm_w( 'icon-box', $s );
}
function cm_sc( $code, $cls = '' ) {
	return cm_w( 'shortcode', array( 'shortcode' => $code, '_css_classes' => $cls ) );
}

/* Patrones de sección */
function cm_section( $mod, $children, $o = array() ) {
	return cm_c( trim( 'cm-sec ' . $mod ), array( cm_c( 'cm-wrap', $children ) ), array_merge( array( 'tag' => 'section' ), $o ) );
}
function cm_head( $eyebrow, $title, $lead = '', $mod = '' ) {
	return cm_c( trim( 'cm-head ' . $mod ), array(
		cm_h( $eyebrow, 'p', 'cm-eyebrow' ),
		cm_h( $title, 'h2', 'cm-h2' ),
		$lead ? cm_t( '<p>' . $lead . '</p>', 'cm-lead' ) : null,
	) );
}
function cm_pagehero( $eyebrow, $h1, $lead, $buttons = array() ) {
	return cm_c( 'cm-pagehero cm-on-dark', array(
		cm_c( 'cm-wrap', array(
			cm_c( 'cm-stack cm-stack--lg cm-head', array(
				cm_h( $eyebrow, 'p', 'cm-eyebrow' ),
				cm_h( $h1, 'h1', 'cm-h1' ),
				cm_t( '<p>' . $lead . '</p>', 'cm-lead' ),
				$buttons ? cm_c( 'cm-row', $buttons ) : null,
			) ),
		) ),
	), array( 'tag' => 'section' ) );
}
function cm_stat( $n, $label, $txt, $dark = false ) {
	return cm_c( 'cm-stat' . ( $dark ? ' cm-stat--dark' : '' ), array(
		cm_h( $n, 'p', 'cm-stat__n' ),
		cm_h( $label, 'h3', 'cm-stat__l' ),
		cm_t( '<p>' . $txt . '</p>' ),
	) );
}
function cm_stats_block( $dark = true ) {
	return cm_c( 'cm-grid cm-grid--4', array(
		cm_stat( '+30', 'Años de servicio', 'Moviendo a Mosquera desde el 26 de mayo de 1994.', $dark ),
		cm_stat( '150', 'Conductores', 'Capacitados y comprometidos con la seguridad vial.', $dark ),
		cm_stat( '130', 'Vehículos', '25 chanas · 75 microbuses · 30 taxis.', $dark ),
		cm_stat( '+5.000', 'Usuarios', 'Confían en nosotros para moverse cada día.', $dark ),
	) );
}
function cm_checks( $items, $dark = false ) {
	return '<ul class="cm-checks' . ( $dark ? ' cm-checks--dark' : '' ) . '"><li>' . implode( '</li><li>', $items ) . '</li></ul>';
}

/* ================== Contenido de las páginas ================== */

function cm_paginas() {
	$wa = 'wa';
	$p  = array();

	/* ---------- INICIO ---------- */
	$p['inicio'] = array(
		'titulo' => 'Inicio',
		'desc'   => 'Cootransmosquera Ltda.: transporte público en Mosquera, Cundinamarca, desde 1994. Chanas, microbuses y taxi especial todos los días. Pide tu servicio por WhatsApp.',
		'data'   => array(
			cm_c( 'cm-hero cm-on-dark', array( cm_c( 'cm-wrap', array( cm_sc( '[cm_hero]' ) ) ) ), array( 'tag' => 'section' ) ),

			cm_c( 'cm-quick', array(
				cm_c( 'cm-wrap cm-grid cm-grid--3', array(
					cm_ib( 'fab fa-whatsapp', 'Pedir un taxi', 'Escríbenos por WhatsApp y te enviamos un taxi puerta a puerta.', 'cm-qcard', $wa ),
					cm_ib( 'fas fa-route', 'Consultar mi ruta', 'Chanas y microbuses hacia barrios y veredas de Mosquera.', 'cm-qcard', '/rutas/' ),
					cm_ib( 'fas fa-mobile-alt', 'Descargar la app', 'Pide tu taxi desde el celular con nuestra app gratuita.', 'cm-qcard', 'play' ),
				) ),
			) ),

			cm_section( '', array(
				cm_head( 'Nuestros servicios', 'Un vehículo para cada viaje', 'Elige cómo quieres moverte: en ruta circular por tu barrio o puerta a puerta.' ),
				cm_sc( '[cm_servicios]' ),
			) ),

			cm_section( 'cm-sec--black cm-sec--tight cm-on-dark', array( cm_sc( '[cm_cifras]' ) ) ),

			cm_section( 'cm-sec--cream', array(
				cm_c( 'cm-head cm-head--row', array(
					cm_c( 'cm-stack', array(
						cm_h( 'Rutas', 'p', 'cm-eyebrow' ),
						cm_h( 'Encuentra tu ruta', 'h2', 'cm-h2' ),
						cm_t( '<p>Chanas y microbuses operan de forma circular todos los días, incluidos sábados, domingos y festivos. Filtra por tipo de vehículo o busca tu barrio.</p>', 'cm-lead' ),
					) ),
					cm_b( 'Ver todas las rutas', '/rutas/', 'ghost' ),
				) ),
				cm_sc( '[cm_rutas]' ),
			) ),

			cm_section( '', array(
				cm_head( 'Lo que nos mueve', 'Así queremos que viajes', 'Cuatro compromisos que cuidamos en cada recorrido.', 'cm-head--center' ),
				cm_c( 'cm-grid cm-grid--4', array(
					cm_ib( 'fas fa-clock', 'Puntualidad', 'Rutas circulares y frecuencias constantes para que llegues a tiempo.', 'cm-feature' ),
					cm_ib( 'fas fa-shield-alt', 'Seguridad', 'Conductores capacitados y operación vigilada por la Superintendencia de Transporte.', 'cm-feature' ),
					cm_ib( 'fas fa-couch', 'Confort', 'Un viaje tranquilo y cómodo, desde la chana hasta el taxi.', 'cm-feature' ),
					cm_ib( 'fas fa-hand-holding-heart', 'Calidad humana', 'Trato amable y respetuoso: somos vecinos que mueven a sus vecinos.', 'cm-feature' ),
				) ),
			) ),

			cm_section( 'cm-sec--green cm-on-dark', array(
				cm_c( 'cm-grid cm-grid--2', array(
					cm_c( 'cm-stack cm-stack--lg', array(
						cm_h( 'App Cootransmosquera', 'p', 'cm-eyebrow' ),
						cm_h( 'Tu taxi, a un toque', 'h2', 'cm-h2' ),
						cm_t( '<p>Descarga gratis nuestra app y pide tu taxi especial sin llamadas ni esperas.</p><ol class="cm-steps"><li><div><strong>Descarga la app</strong>Gratis en Google Play y App Store.</div></li><li><div><strong>Regístrate</strong>Solo necesitas tus datos básicos.</div></li><li><div><strong>Pide tu taxi</strong>Y viaja puerta a puerta con conductores de confianza.</div></li></ol>' ),
					) ),
					cm_c( 'cm-appcard', array( cm_img( 'app', '', 'full' ), cm_t( '<p>Disponible en Google Play y App Store. Escanea el código QR con tu celular.</p>' ) ) ),
				) ),
			) ),

			cm_section( 'cm-sec--tight', array(
				cm_c( 'cm-band', array(
					cm_c( 'cm-stack', array(
						cm_h( '¿Transporte escolar o para tu empresa?', 'h2', 'cm-h2' ),
						cm_t( '<p>Cuéntanos cuántos pasajeros, el origen y el destino, y te enviamos una cotización a la medida.</p>' ),
					) ),
					cm_b( 'Solicitar cotización', '/servicios/#cotizar', 'dark', 'fas fa-arrow-right' ),
				) ),
			) ),

			cm_c( 'cm-plain cm-sec--cream', array( cm_sc( '[cm_noticias]' ) ) ),

			cm_section( '', array(
				cm_c( 'cm-grid cm-grid--2 cm-card cm-card--black cm-on-dark', array(
					cm_c( 'cm-stack cm-stack--lg', array(
						cm_h( 'Trabaja con nosotros', 'p', 'cm-eyebrow' ),
						cm_h( 'Únete a la familia Cootransmosquera', 'h2', 'cm-h2' ),
						cm_t( '<p>Buscamos conductores responsables y comprometidos con el buen servicio. Si tienes experiencia y licencia vigente, queremos conocerte.</p>' ),
						cm_c( 'cm-row', array( cm_b( 'Ver convocatorias y postularme', '/trabaja-con-nosotros/', 'primary', 'fas fa-arrow-right' ) ) ),
					) ),
					cm_t( cm_checks( array( 'Conductores de taxi, chana y microbús', 'Capacitación en seguridad vial', 'Actividades de bienestar para conductores y sus familias', 'El respaldo de una cooperativa con más de 30 años' ) ) ),
				) ),
			) ),
		),
	);

	/* ---------- RUTAS ---------- */
	$p['rutas'] = array(
		'titulo' => 'Rutas',
		'desc'   => 'Rutas de chanas y microbuses de Cootransmosquera en Mosquera, Cundinamarca: Los Puentes, Parcelas, Montanel, 7 Trojes, El Rubí, Planadas y más. Servicio todos los días.',
		'data'   => array(
			cm_pagehero( 'Rutas', 'Conoce nuestras <span>rutas</span>', 'Chanas y microbuses en rutas circulares todos los días —incluidos sábados, domingos y festivos— y taxi especial puerta a puerta.', array( cm_b( 'Preguntar por una ruta', $wa, 'primary' ) ) ),
			cm_section( 'cm-sec--cream', array( cm_sc( '[cm_rutas]' ) ) ),
			cm_section( '', array(
				cm_head( 'Capacidad por servicio', 'Elige el vehículo que necesitas', '', 'cm-head--center' ),
				cm_c( 'cm-grid cm-grid--3', array(
					cm_stat( '9', 'Chanas', 'Pasajeros por vehículo. Rutas circulares a barrios y veredas.' ),
					cm_stat( '19', 'Microbuses', 'Pasajeros por vehículo. Rutas desde 7 Trojes.' ),
					cm_stat( '4', 'Taxi especial', 'Pasajeros por vehículo. Casco urbano y municipios aledaños.' ),
				) ),
			) ),
			cm_section( 'cm-sec--tight', array(
				cm_c( 'cm-band', array(
					cm_c( 'cm-stack', array(
						cm_h( '¿No encuentras tu barrio?', 'h2', 'cm-h2' ),
						cm_t( '<p>Escríbenos y te decimos qué ruta te sirve y dónde puedes abordarla.</p>' ),
					) ),
					cm_b( 'Preguntar por WhatsApp', $wa, 'dark' ),
				) ),
			) ),
		),
	);

	/* ---------- SERVICIOS ---------- */
	$p['servicios'] = array(
		'titulo' => 'Servicios',
		'desc'   => 'Servicios de Cootransmosquera: chanas, microbuses, taxi especial individual y transporte especial escolar y empresarial en Mosquera, Cundinamarca.',
		'data'   => array(
			cm_pagehero( 'Servicios', 'Transporte seguro <span>para cada viaje</span>', 'Transporte público colectivo, taxi especial individual y servicio especial para colegios y empresas.', array( cm_b( 'Pedir servicio por WhatsApp', $wa, 'primary' ), cm_b( 'Cotizar servicio especial', '/servicios/#cotizar', 'ghost-light' ) ) ),
			cm_section( '', array(
				cm_c( 'cm-rows', array(
					cm_svc_row( 'chanas', '9 pasajeros · Ruta circular', 'Chanas', 'Ágiles por las calles de Mosquera. Nuestras chanas recorren de forma circular los barrios y veredas del municipio, todos los días, incluidos fines de semana y festivos.', array( 'Todos los días', 'Barrios y veredas', 'Conductores capacitados' ), cm_b( 'Ver rutas de chanas', '/rutas/?tipo=chanas', 'green', 'fas fa-route' ), false ),
					cm_svc_row( 'micro', '19 pasajeros · Ruta circular', 'Microbuses', 'Más espacio para más pasajeros. Los microbuses conectan 7 Trojes con Porvenir Río, El Rubí, Planadas y Charquito – Ciudadela Los Soles.', array( 'Todos los días', 'Mayor capacidad', 'Rutas desde 7 Trojes' ), cm_b( 'Ver rutas de microbuses', '/rutas/?tipo=microbuses', 'green', 'fas fa-route' ), true ),
					cm_svc_row( 'taxi', '4 pasajeros · Puerta a puerta', 'Taxi especial individual', 'Servicio personalizado, rápido y seguro en el casco urbano de Mosquera y hacia municipios aledaños con planilla de viaje ocasional. Pídelo por WhatsApp o desde nuestra app.', array( 'Todos los días', 'Puerta a puerta', 'Pídelo por app o WhatsApp' ), cm_c( 'cm-row', array( cm_b( 'Pedir taxi', $wa, 'green' ), cm_b( 'Descargar la app', 'play', 'ghost', 'fab fa-google-play' ) ) ), false ),
				) ),
			) ),
			cm_section( 'cm-sec--cream', array(
				cm_c( 'cm-grid cm-grid--2 cm-top', array(
					cm_c( 'cm-stack cm-stack--lg', array(
						cm_h( 'Servicio especial', 'p', 'cm-eyebrow' ),
						cm_h( 'Transporte escolar y empresarial', 'h2', 'cm-h2' ),
						cm_t( '<p>Movemos estudiantes, colaboradores y grupos con la experiencia de más de 30 años y conductores capacitados. Cuéntanos qué necesitas y te enviamos una propuesta.</p>', 'cm-lead' ),
						cm_t( cm_checks( array( 'Transporte escolar', 'Rutas para empresas', 'Viajes ocasionales y eventos', 'Respuesta rápida por WhatsApp o correo' ), true ) ),
					) ),
					cm_sc( '[cm_form tipo="cotizacion"]' ),
				) ),
			), array( 'id' => 'cotizar' ) ),
		),
	);

	/* ---------- NOSOTROS ---------- */
	$p['nosotros'] = array(
		'titulo' => 'Nosotros',
		'desc'   => 'Cootransmosquera Ltda., cooperativa de transporte de Mosquera fundada el 26 de mayo de 1994. Historia, misión, visión y valores.',
		'data'   => array(
			cm_pagehero( 'Nosotros', 'Más de 30 años <span>moviendo a Mosquera</span>', 'Somos una cooperativa de transporte público de pasajeros vigilada por la Superintendencia de Transporte.' ),
			cm_section( '', array( cm_sc( '[cm_historia]' ) ) ),
			cm_section( 'cm-sec--black cm-sec--tight cm-on-dark', array( cm_sc( '[cm_cifras]' ) ) ),
			cm_section( 'cm-sec--cream', array( cm_sc( '[cm_mision_vision]' ) ) ),
			cm_section( '', array(
				cm_head( 'Valores corporativos', 'En lo que creemos', '', 'cm-head--center' ),
				cm_sc( '[cm_valores]' ),
			) ),
			cm_section( 'cm-sec--tight', array(
				cm_c( 'cm-band', array(
					cm_c( 'cm-stack', array(
						cm_h( '¿Quieres ser parte de la familia?', 'h2', 'cm-h2' ),
						cm_t( '<p>Conoce nuestras convocatorias para conductores y personal administrativo.</p>' ),
					) ),
					cm_b( 'Trabaja con nosotros', '/trabaja-con-nosotros/', 'dark', 'fas fa-arrow-right' ),
				) ),
			) ),
		),
	);

	/* ---------- APP MÓVIL ---------- */
	$p['app-movil'] = array(
		'titulo' => 'App móvil',
		'desc'   => 'Descarga gratis la app de Cootransmosquera y pide tu taxi especial en Mosquera desde el celular.',
		'data'   => array(
			cm_pagehero( 'App móvil', 'Pide tu taxi <span>desde el celular</span>', 'La app gratuita de Cootransmosquera, para Android y iPhone, te conecta con un taxi especial en pocos toques.', array( cm_b( 'Descargar en Google Play', 'play', 'primary', 'fab fa-google-play' ) ) ),
			cm_section( '', array(
				cm_c( 'cm-grid cm-grid--2', array(
					cm_c( 'cm-appcard cm-appcard--light cm-on-dark', array( cm_img( 'app', '', 'full' ), cm_t( '<p>Escanea el código QR con la cámara de tu celular.</p>' ) ) ),
					cm_c( 'cm-stack cm-stack--lg', array(
						cm_h( 'Así de fácil', 'p', 'cm-eyebrow' ),
						cm_h( 'Tres pasos y vas en camino', 'h2', 'cm-h2' ),
						cm_t( '<ol class="cm-steps"><li><div><strong>Descarga la app</strong>Búscala como «Cootransmosquera» en Google Play o App Store.</div></li><li><div><strong>Regístrate</strong>Crea tu cuenta con tus datos básicos.</div></li><li><div><strong>Pide tu taxi</strong>Y viaja puerta a puerta con conductores de confianza.</div></li></ol>' ),
						cm_sc( '[cm_app_badge]' ),
						cm_t( '<p><strong>¿Prefieres escribirnos?</strong> También puedes pedir tu taxi por WhatsApp.</p>' ),
						cm_c( 'cm-row', array( cm_b( 'Pedir por WhatsApp', $wa, 'green' ) ) ),
					) ),
				) ),
			) ),
		),
	);

	/* ---------- CONTACTO ---------- */
	$p['contactanos'] = array(
		'titulo' => 'Contacto',
		'desc'   => 'Contacta a Cootransmosquera: WhatsApp 312 395 1037, teléfono 601 827 8188, gerencia@cootransmosquera.com. Oficina en Carrera 1 # 5-13, Mosquera.',
		'data'   => array(
			cm_pagehero( 'Contacto', 'Estamos para <span>ayudarte</span>', 'Escríbenos, llámanos o visítanos en nuestra oficina de Mosquera.' ),
			cm_section( 'cm-sec--cream', array(
				cm_c( 'cm-grid cm-grid--2 cm-top', array(
					cm_c( 'cm-stack cm-stack--lg', array(
						cm_h( 'Canales de atención', 'p', 'cm-eyebrow' ),
						cm_h( 'Hablemos', 'h2', 'cm-h2' ),
						cm_sc( '[cm_contacto]' ),
						cm_sc( '[cm_redes]' ),
					) ),
					cm_c( 'cm-stack cm-stack--lg', array(
						cm_h( 'Escríbenos', 'p', 'cm-eyebrow' ),
						cm_sc( '[cm_form tipo="contacto"]' ),
					) ),
				) ),
			) ),
			cm_c( 'cm-map-sec', array(
				cm_w( 'google_maps', array(
					'address'      => 'Carrera 1 # 5-13, Mosquera, Cundinamarca, Colombia',
					'zoom'         => array( 'unit' => 'px', 'size' => 16, 'sizes' => array() ),
					'height'       => array( 'unit' => 'px', 'size' => 420, 'sizes' => array() ),
					'_css_classes' => 'cm-map',
				) ),
			) ),
		),
	);

	/* ---------- PQRSF ---------- */
	$p['pqrs'] = array(
		'titulo' => 'PQRSF',
		'desc'   => 'Radica en línea tus peticiones, quejas, reclamos, sugerencias y felicitaciones a Cootransmosquera y recibe un número de radicado.',
		'data'   => array(
			cm_pagehero( 'PQRSF', 'Tu opinión <span>nos mueve</span>', 'Peticiones, quejas, reclamos, sugerencias y felicitaciones. Radica tu solicitud y recibe un número para hacerle seguimiento.' ),
			cm_section( 'cm-sec--cream', array(
				cm_c( 'cm-grid cm-grid--2 cm-top', array(
					cm_c( 'cm-stack cm-stack--lg', array(
						cm_h( 'Cómo funciona', 'p', 'cm-eyebrow' ),
						cm_h( 'Tres pasos, con respuesta garantizada', 'h2', 'cm-h2' ),
						cm_t( '<ol class="cm-steps"><li><div><strong>Radica tu solicitud</strong>En este formulario, en nuestra oficina o al correo gerencia@cootransmosquera.com.</div></li><li><div><strong>Recibe tu número de radicado</strong>Lo verás en pantalla al instante y, si dejas tu correo, también te llegará allí.</div></li><li><div><strong>Te respondemos</strong>Por regla general, en un plazo máximo de 15 días hábiles (Ley 1755 de 2015).</div></li></ol>' ),
						cm_t( '<p><strong>Para tu queja, ten a mano:</strong> fecha y hora, ruta o número del vehículo y una descripción de lo ocurrido. Así podemos actuar más rápido.</p>' ),
					) ),
					cm_sc( '[cm_form tipo="pqrsf"]' ),
				) ),
			) ),
		),
	);

	/* ---------- TRABAJA CON NOSOTROS ---------- */
	$p['trabaja-con-nosotros'] = array(
		'titulo' => 'Trabaja con nosotros',
		'desc'   => 'Convocatorias de empleo en Cootransmosquera: conductores de taxi, chana y microbús en Mosquera, Cundinamarca. Postúlate en línea.',
		'data'   => array(
			cm_pagehero( 'Trabaja con nosotros', 'Únete a la <span>familia Cootransmosquera</span>', 'Buscamos personas responsables que quieran crecer con una cooperativa con más de 30 años de historia.' ),
			cm_section( 'cm-sec--cream', array(
				cm_c( 'cm-grid cm-grid--2 cm-top', array(
					cm_c( 'cm-stack cm-stack--lg', array(
						cm_h( 'Perfil', 'p', 'cm-eyebrow' ),
						cm_h( 'Lo que buscamos', 'h2', 'cm-h2' ),
						cm_sc( '[cm_lista campo="empleo_requisitos"]' ),
						cm_h( 'Lo que te ofrecemos', 'h3', 'cm-h3' ),
						cm_sc( '[cm_lista campo="empleo_beneficios"]' ),
					) ),
					cm_sc( '[cm_form tipo="empleo"]' ),
				) ),
			) ),
		),
	);

	return $p;
}

function cm_svc( $img, $tag, $title, $desc, $cta, $url ) {
	return cm_c( 'cm-svc', array(
		cm_img( $img, 'cm-svc__img', 'cm-card' ),
		cm_c( 'cm-svc__body', array(
			cm_h( $tag, 'p', 'cm-tag' ),
			cm_h( $title, 'h3', 'cm-h3' ),
			cm_t( '<p>' . $desc . '</p>' ),
			cm_b( $cta, $url, 'green', 'wa' === $url ? '' : 'fas fa-arrow-right' ),
		) ),
	) );
}

function cm_svc_row( $img, $tag, $title, $desc, $specs, $cta, $reverse ) {
	return cm_c( 'cm-grid cm-grid--2 cm-svcrow' . ( $reverse ? ' cm-reverse' : '' ), array(
		cm_c( 'cm-rowimg', array( cm_img( $img, '', 'large' ) ) ),
		cm_c( 'cm-stack cm-stack--lg', array(
			cm_h( $tag, 'p', 'cm-tag' ),
			cm_h( $title, 'h2', 'cm-h2' ),
			cm_t( '<p>' . $desc . '</p><ul class="cm-specs"><li>' . implode( '</li><li>', $specs ) . '</li></ul>', 'cm-lead' ),
			$cta,
		) ),
	) );
}

/** Texto plano de respaldo para post_content (buscador interno y extractos). */
function cm_plain( $els ) {
	$out = '';
	foreach ( $els as $e ) {
		$s = $e['settings'];
		if ( isset( $s['title'] ) ) {
			$out .= '<p>' . wp_strip_all_tags( $s['title'] ) . '</p>';
		}
		if ( isset( $s['editor'] ) ) {
			$out .= $s['editor'];
		}
		if ( isset( $s['title_text'] ) ) {
			$out .= '<p>' . $s['title_text'] . ': ' . $s['description_text'] . '</p>';
		}
		if ( ! empty( $e['elements'] ) ) {
			$out .= cm_plain( $e['elements'] );
		}
	}
	return $out;
}

/* ================== Instalación ================== */

function cm_sideload( $url, $alt ) {
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$existing = get_posts( array( 'post_type' => 'attachment', 'meta_key' => '_cm_origen', 'meta_value' => $url, 'posts_per_page' => 1, 'fields' => 'ids' ) );
	if ( $existing ) {
		return (int) $existing[0];
	}
	$id = media_sideload_image( $url, 0, $alt, 'id' );
	if ( is_wp_error( $id ) ) {
		update_option( 'cm_install_log', get_option( 'cm_install_log', '' ) . "\nNo se pudo importar $url: " . $id->get_error_message(), false );
		return 0;
	}
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	update_post_meta( $id, '_cm_origen', $url );
	return (int) $id;
}

function cm_install( $forzar = false ) {
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 600 ); // phpcs:ignore
	}
	update_option( 'cm_install_log', 'Inicio: ' . current_time( 'mysql' ), false );

	/* 1. Ajustes generales */
	update_option( 'blogname', 'Cootransmosquera Ltda.' );
	update_option( 'blogdescription', 'Transporte público de pasajeros en Mosquera desde 1994' );
	update_option( 'timezone_string', 'America/Bogota' );
	update_option( 'date_format', 'j \d\e F \d\e Y' );
	update_option( 'default_comment_status', 'closed' );
	global $wp_rewrite;
	$wp_rewrite->set_permalink_structure( '/%postname%/' );

	/* 2. Imágenes desde el sitio actual */
	$base = 'https://cootransmosquera.com/wp-content/uploads/';
	$fuentes = array(
		'logo'     => array( 'Cootransmosquera_horizontal_color.png', 'Cootransmosquera Ltda.' ),
		'logo_neg' => array( 'Cootransmosquera_horizontal_negativo.png', 'Cootransmosquera Ltda.' ),
		'simbolo'  => array( 'Cootransmosquera_simbolo_color.png', 'Símbolo de Cootransmosquera' ),
		'chanas'   => array( 'servicio-chanas.jpg', 'Chana de Cootransmosquera en Mosquera' ),
		'micro'    => array( 'servicio-microbuses-cootransmosquera.jpg', 'Microbús de Cootransmosquera' ),
		'taxi'     => array( 'servicio-taxis-cootransmosquera.jpg', 'Taxi de Cootransmosquera' ),
		'bus'      => array( '2023/09/Bus-Cootransmosquera-2.png', 'Microbús de Cootransmosquera' ),
		'app'      => array( '2023/09/Descarga-App-Cootransmosquera.png', 'App de Cootransmosquera para pedir taxi' ),
		'cun'      => array( 'Corporacion-Unificada-Nacional-de-Educacion-Superior.jpg', 'Logo de la CUN, entidad en convenio' ),
		'super'    => array( '2023/09/Super-Transporte.png', 'Vigilado por la Superintendencia de Transporte' ),
		'og'       => array( 'og-cootransmosquera.png', 'Cootransmosquera Ltda.' ),
		'icono'    => array( 'android-chrome-512x512-1-300x300.png', 'Icono de Cootransmosquera' ),
	);
	$imgs = get_option( 'cm_imgs', array() );
	foreach ( $fuentes as $k => $f ) {
		if ( empty( $imgs[ $k ] ) || ! get_post( $imgs[ $k ] ) ) {
			$imgs[ $k ] = cm_sideload( $base . $f[0], $f[1] );
		}
	}
	update_option( 'cm_imgs', $imgs, false );
	if ( $imgs['logo'] ) {
		set_theme_mod( 'custom_logo', $imgs['logo'] );
	}
	update_option( 'cm_logo_negativo', $imgs['logo_neg'] );
	update_option( 'cm_img_supertransporte', $imgs['super'] );
	update_option( 'cm_img_cun', $imgs['cun'] );
	if ( $imgs['og'] ) {
		update_option( 'cm_og_image', wp_get_attachment_image_url( $imgs['og'], 'full' ) );
	}
	if ( $imgs['icono'] ) {
		update_option( 'site_icon', $imgs['icono'] );
	}

	/* 3. Tipos de servicio y rutas */
	$tipos = array( 'chanas' => 'Chanas', 'microbuses' => 'Microbuses', 'taxi' => 'Taxi especial' );
	foreach ( $tipos as $slug => $name ) {
		if ( ! term_exists( $slug, 'cm_servicio' ) ) {
			wp_insert_term( $name, 'cm_servicio', array( 'slug' => $slug ) );
		}
	}
	$circular = 'Circular, todos los días (incluye domingos y festivos)';
	$rutas = array(
		array( 'Ciudadela Novaterra – Villamaría', 'chanas', 9, $circular ),
		array( 'Mosquera – Los Puentes', 'chanas', 9, $circular ),
		array( 'Mosquera – Parcelas', 'chanas', 9, $circular ),
		array( 'Mosquera – Montanel', 'chanas', 9, $circular ),
		array( '7 Trojes – Porvenir Río', 'microbuses', 19, $circular ),
		array( '7 Trojes – El Rubí', 'microbuses', 19, $circular ),
		array( '7 Trojes – Planadas', 'microbuses', 19, $circular ),
		array( '7 Trojes – Charquito Ciudadela Los Soles', 'microbuses', 19, $circular ),
		array( 'Casco urbano de Mosquera', 'taxi', 4, 'Todos los días, puerta a puerta' ),
		array( 'Municipios aledaños', 'taxi', 4, 'Con planilla de viaje ocasional' ),
	);
	foreach ( $rutas as $i => $r ) {
		$ex = get_posts( array( 'post_type' => 'cm_ruta', 'title' => $r[0], 'post_status' => 'any', 'fields' => 'ids', 'posts_per_page' => 1 ) );
		if ( $ex ) {
			continue;
		}
		$id = wp_insert_post( array( 'post_type' => 'cm_ruta', 'post_status' => 'publish', 'post_title' => $r[0], 'menu_order' => $i ) );
		if ( $id && ! is_wp_error( $id ) ) {
			wp_set_object_terms( $id, $r[1], 'cm_servicio' );
			update_post_meta( $id, '_cm_capacidad', $r[2] );
			update_post_meta( $id, '_cm_frecuencia', $r[3] );
		}
	}

	/* 4. Contenido de ejemplo de WordPress fuera */
	foreach ( array( get_post( 1 ), get_page_by_path( 'pagina-ejemplo' ), get_page_by_path( 'sample-page' ) ) as $demo ) {
		if ( $demo && in_array( $demo->post_name, array( 'hola-mundo', 'hello-world', 'pagina-ejemplo', 'sample-page' ), true ) ) {
			wp_trash_post( $demo->ID );
		}
	}

	/* 5. Páginas Elementor */
	$ids = array();
	foreach ( cm_paginas() as $slug => $pg ) {
		$ids[ $slug ] = cm_upsert_page( $slug, $pg['titulo'], $pg['data'], $pg['desc'], $forzar );
	}
	$ids['blog'] = cm_upsert_simple( 'blog', 'Noticias', '' );
	$pend = '<p><strong>Contenido pendiente:</strong> copia aquí el texto vigente de esta política, tal como está publicado en cootransmosquera.com.</p>';
	$ids['politica-de-privacidad'] = cm_upsert_simple( 'politica-de-privacidad', 'Política de privacidad', $pend );
	$ids['politica-tratamiento-datos-personales'] = cm_upsert_simple( 'politica-tratamiento-datos-personales', 'Política de tratamiento de datos personales', $pend );
	$ids['declaracion-de-accesibilidad'] = cm_upsert_simple( 'declaracion-de-accesibilidad', 'Declaración de accesibilidad', cm_contenido_accesibilidad() );
	update_option( 'wp_page_for_privacy_policy', $ids['politica-de-privacidad'] );

	/* 6. Lectura */
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $ids['inicio'] );
	update_option( 'page_for_posts', $ids['blog'] );

	/* 7. Menús */
	$locs = get_theme_mod( 'nav_menu_locations', array() );
	$locs['cm-principal'] = cm_menu( 'Principal', array( 'rutas', 'servicios', 'app-movil', 'nosotros', 'contactanos' ), $ids );
	$locs['cm-empresa']   = cm_menu( 'Pie · Nuestra empresa', array( 'nosotros', 'servicios', 'rutas', 'trabaja-con-nosotros', 'pqrs', 'blog' ), $ids );
	$locs['cm-legal']     = cm_menu( 'Pie · Legal', array( 'politica-de-privacidad', 'politica-tratamiento-datos-personales', 'declaracion-de-accesibilidad' ), $ids );
	set_theme_mod( 'nav_menu_locations', $locs );

	/* 8. Elementor: kit global con la marca */
	update_option( 'elementor_disable_color_schemes', 'yes' );
	update_option( 'elementor_disable_typography_schemes', 'yes' );
	update_option( 'elementor_google_font', '0' );
	update_option( 'elementor_experiment-e_font_icon_svg', 'active' );
	update_option( 'elementor_unfiltered_files_upload', '' );
	$kit = (int) get_option( 'elementor_active_kit' );
	if ( $kit ) {
		$ks = get_post_meta( $kit, '_elementor_page_settings', true );
		$ks = is_array( $ks ) ? $ks : array();
		$ks['system_colors'] = array(
			array( '_id' => 'primary', 'title' => 'Verde Cootrans', 'color' => '#009038' ),
			array( '_id' => 'secondary', 'title' => 'Verde profundo', 'color' => '#006B2B' ),
			array( '_id' => 'text', 'title' => 'Carbón (texto)', 'color' => '#2E2E2E' ),
			array( '_id' => 'accent', 'title' => 'Amarillo Cootrans', 'color' => '#FEED00' ),
		);
		$ks['custom_colors'] = array(
			array( '_id' => 'cmnegro', 'title' => 'Negro', 'color' => '#000000' ),
			array( '_id' => 'cmcrema', 'title' => 'Crema', 'color' => '#F7F6EF' ),
			array( '_id' => 'cmblanco', 'title' => 'Blanco', 'color' => '#FFFFFF' ),
		);
		$ks['system_typography'] = array(
			array( '_id' => 'primary', 'title' => 'Títulos (Oswald)', 'typography_typography' => 'custom', 'typography_font_family' => 'Oswald', 'typography_font_weight' => '700' ),
			array( '_id' => 'secondary', 'title' => 'Subtítulos (Oswald)', 'typography_typography' => 'custom', 'typography_font_family' => 'Oswald', 'typography_font_weight' => '600' ),
			array( '_id' => 'text', 'title' => 'Texto (Montserrat)', 'typography_typography' => 'custom', 'typography_font_family' => 'Montserrat', 'typography_font_weight' => '400' ),
			array( '_id' => 'accent', 'title' => 'Botones (Montserrat)', 'typography_typography' => 'custom', 'typography_font_family' => 'Montserrat', 'typography_font_weight' => '700' ),
		);
		$ks['container_width'] = array( 'unit' => 'px', 'size' => 1200, 'sizes' => array() );
		$ks['site_name']        = 'Cootransmosquera Ltda.';
		update_post_meta( $kit, '_elementor_page_settings', $ks );
	}
	if ( isset( \Elementor\Plugin::$instance->files_manager ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}

	flush_rewrite_rules( false );
	update_option( 'cm_instalado', CM_INSTALL_VERSION );
	update_option( 'cm_accesibilidad_instalada', '1' );
	update_option( 'cm_install_log', get_option( 'cm_install_log' ) . "\nFin: " . current_time( 'mysql' ), false );
}

/** Crea la página de Declaración de accesibilidad en sitios ya instalados sin tocar las demás páginas. */
add_action( 'admin_init', 'cm_maybe_ensure_accesibilidad' );
function cm_maybe_ensure_accesibilidad() {
	if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) || '1' === get_option( 'cm_accesibilidad_instalada' ) ) {
		return;
	}
	$page_id = cm_upsert_simple( 'declaracion-de-accesibilidad', 'Declaración de accesibilidad', cm_contenido_accesibilidad() );
	if ( $page_id && ! is_wp_error( $page_id ) ) {
		update_post_meta( $page_id, '_cm_desc', 'Declaración de accesibilidad web de Cootransmosquera Ltda.: compromiso con WCAG 2.1 AA, navegación por teclado y canales de atención.' );
		$locs = get_theme_mod( 'nav_menu_locations', array() );
		$mid  = ! empty( $locs['cm-legal'] ) ? (int) $locs['cm-legal'] : 0;
		if ( ! $mid ) {
			$menu = wp_get_nav_menu_object( 'Pie · Legal' );
			$mid  = $menu ? (int) $menu->term_id : 0;
		}
		if ( $mid ) {
			$items  = wp_get_nav_menu_items( $mid );
			$existe = false;
			foreach ( (array) $items as $it ) {
				if ( (int) $it->object_id === (int) $page_id ) {
					$existe = true;
					break;
				}
			}
			if ( ! $existe ) {
				wp_update_nav_menu_item( $mid, 0, array(
					'menu-item-object-id' => $page_id,
					'menu-item-object'    => 'page',
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
				) );
			}
		}
	}
	update_option( 'cm_accesibilidad_instalada', '1' );
}

function cm_contenido_accesibilidad() {
	$pqrs = esc_url( home_url( '/pqrs/' ) );
	return <<<HTML
<p>En <strong>[cm_dato campo="nombre"]</strong> trabajamos para garantizar que nuestro sitio web sea accesible para todas las personas, independientemente de sus capacidades físicas, sensoriales o tecnológicas.</p>

<h2>Compromiso y estándar de referencia</h2>
<p>Este sitio web ha sido desarrollado tomando como referencia las pautas de accesibilidad para el contenido web <strong>WCAG 2.1 nivel AA</strong> y los lineamientos colombianos aplicables a la accesibilidad digital.</p>

<h2>Medidas implementadas</h2>
<ul>
	<li><strong>Navegación por teclado:</strong> acceso directo mediante enlace <em>«Saltar al contenido»</em>, menú navegable sin ratón y foco visible de alto contraste en enlaces, botones y formularios.</li>
	<li><strong>Estructura semántica y lectores de pantalla:</strong> uso ordenado de encabezados, etiquetas descriptivas en campos de formulario, roles ARIA en alertas y mensajes de estado.</li>
	<li><strong>Contraste y legibilidad:</strong> combinación tipográfica legible y contraste adecuado entre texto y fondo en botones, formularios y letreros de rutas.</li>
	<li><strong>Diseño adaptable y movimiento reducido:</strong> adaptación a teléfonos, tabletas y computadores, respetando la preferencia del sistema para reducir animaciones (<code>prefers-reduced-motion</code>).</li>
</ul>

<h2>¿Encontraste alguna barrera de accesibilidad?</h2>
<p>Si tienes dificultades para acceder a algún contenido, consultar una ruta o radicar una solicitud, puedes comunicarte con nosotros a través de los siguientes canales:</p>
<ul>
	<li><strong>Formulario en línea (PQRSF):</strong> <a href="{$pqrs}">Radicar solicitud en línea</a></li>
	<li><strong>Correo electrónico:</strong> [cm_dato campo="email"]</li>
	<li><strong>Teléfono fijo:</strong> [cm_dato campo="tel1"] · <strong>Celular / WhatsApp:</strong> [cm_dato campo="cel1"]</li>
	<li><strong>Atención presencial:</strong> [cm_dato campo="direccion"], [cm_dato campo="ciudad"] ([cm_dato campo="horario_dias"], [cm_dato campo="horario_horas"])</li>
</ul>

<p><em>Última actualización: diciembre de 2026.</em></p>
HTML;
}

function cm_upsert_page( $slug, $title, $data, $desc, $forzar ) {
	$page = get_page_by_path( $slug );
	$arr  = array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => $title,
		'post_name'    => $slug,
		'post_content' => cm_plain( $data ),
	);
	if ( $page ) {
		if ( ! $forzar && get_post_meta( $page->ID, '_cm_gen', true ) ) {
			return $page->ID; // ya generada: respeta ediciones posteriores
		}
		$arr['ID'] = $page->ID;
		$id = wp_update_post( $arr );
	} else {
		$id = wp_insert_post( $arr );
	}
	update_post_meta( $id, '_elementor_edit_mode', 'builder' );
	update_post_meta( $id, '_elementor_template_type', 'wp-page' );
	update_post_meta( $id, '_elementor_version', defined( 'ELEMENTOR_VERSION' ) ? ELEMENTOR_VERSION : '3.0.0' );
	update_post_meta( $id, '_wp_page_template', 'elementor_header_footer' );
	update_post_meta( $id, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
	update_post_meta( $id, '_elementor_page_settings', array( 'hide_title' => 'yes' ) );
	update_post_meta( $id, '_cm_desc', $desc );
	update_post_meta( $id, '_cm_gen', 1 );
	delete_post_meta( $id, '_elementor_css' );
	return $id;
}

function cm_upsert_simple( $slug, $title, $content ) {
	$page = get_page_by_path( $slug );
	if ( $page ) {
		return $page->ID;
	}
	return wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $title, 'post_name' => $slug, 'post_content' => $content ) );
}

function cm_menu( $name, $slugs, $ids ) {
	$menu = wp_get_nav_menu_object( $name );
	if ( $menu ) {
		wp_delete_nav_menu( $menu->term_id );
	}
	$mid = wp_create_nav_menu( $name );
	foreach ( $slugs as $i => $s ) {
		if ( empty( $ids[ $s ] ) ) {
			continue;
		}
		wp_update_nav_menu_item( $mid, 0, array(
			'menu-item-object-id' => $ids[ $s ],
			'menu-item-object'    => 'page',
			'menu-item-type'      => 'post_type',
			'menu-item-status'    => 'publish',
			'menu-item-position'  => $i + 1,
		) );
	}
	return $mid;
}
