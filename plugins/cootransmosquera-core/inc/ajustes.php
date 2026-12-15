<?php
/**
 * Panel "Cootransmosquera" en el escritorio: toda la información del sitio
 * (contacto, horarios, textos de portada, cifras, servicios, nosotros, empleo e integraciones)
 * se edita aquí, sin tocar el diseño. Las páginas la leen automáticamente.
 *
 * Se hizo sin ACF a propósito: las "páginas de opciones" de ACF solo existen en ACF PRO (de pago);
 * esta versión nativa es más liviana y no depende de ningún plugin.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function cm_ajustes_defaults() {
	return array(
		// Empresa y contacto
		'nombre'        => 'Cootransmosquera Ltda.',
		'nit'           => '800.236.577-3',
		'fundacion'     => '1994-05-26',
		'direccion'     => 'Carrera 1 # 5 - 13',
		'ciudad'        => 'Mosquera',
		'depto'         => 'Cundinamarca',
		'tel1'          => '601 827 8188',
		'tel2'          => '601 827 8230',
		'cel1'          => '312 395 1037',
		'cel2'          => '300 215 2000',
		'whatsapp'      => '573123951037',
		'wa_mensaje'    => 'Hola Cootransmosquera, quiero pedir un servicio.',
		'email'         => 'gerencia@cootransmosquera.com',
		'horario_dias'  => 'Lunes, miércoles y viernes',
		'horario_horas' => '8:00 a. m. – 5:00 p. m.',
		'horario_nota'  => 'Almuerzo 12:00 – 1:00 p. m.',
		'operacion'     => 'El servicio de chanas, microbuses y taxis opera todos los días, incluidos fines de semana y festivos.',
		'pie_texto'     => 'Cooperativa de transporte público de pasajeros de Mosquera, Cundinamarca. Más de 30 años moviendo a nuestra gente con seguridad, puntualidad y calidad humana.',
		'app_android'   => 'https://play.google.com/store/apps/details?id=com.cootransmosquera.mosquera',
		'app_ios'       => '',
		'facebook'      => 'https://www.facebook.com/cootransmosqueraltda',
		'instagram'     => 'https://www.instagram.com/cootransmosqueraltda/',
		'linkedin'      => 'https://www.linkedin.com/in/cootransmosquera-ltda-a41268258/',
		'youtube'       => 'https://www.youtube.com/@Cootransmosquera',
		// Portada
		'hero_eyebrow'   => 'Transporte público · Mosquera, Cundinamarca',
		'hero_titulo'    => 'Movemos a Mosquera',
		'hero_resaltado' => 'desde 1994',
		'hero_texto'     => 'Tu comodidad es nuestra prioridad. Chanas, microbuses y taxi especial con conductores capacitados, todos los días del año, incluidos domingos y festivos.',
		'hero_boton1'    => 'Pedir servicio por WhatsApp',
		'hero_boton2'    => 'Consultar rutas',
		'hero_checks'    => "Vigilado por la Supertransporte\n150 conductores\nMás de 30 años de servicio",
		'hero_imagen'    => 0,
		// Cifras
		'cifra1_n' => '+30',    'cifra1_t' => 'Años de servicio', 'cifra1_d' => 'Moviendo a Mosquera desde el 26 de mayo de 1994.',
		'cifra2_n' => '150',    'cifra2_t' => 'Conductores',      'cifra2_d' => 'Capacitados y comprometidos con la seguridad vial.',
		'cifra3_n' => '130',    'cifra3_t' => 'Vehículos',        'cifra3_d' => '25 chanas · 75 microbuses · 30 taxis.',
		'cifra4_n' => '+5.000', 'cifra4_t' => 'Usuarios',         'cifra4_d' => 'Confían en nosotros para moverse cada día.',
		// Servicios
		'srv_chanas_titulo'  => 'Chanas',
		'srv_chanas_tag'     => '9 pasajeros',
		'srv_chanas_texto'   => 'Ágiles por las calles de Mosquera. Rutas circulares hacia barrios y veredas, todos los días.',
		'srv_chanas_boton'   => 'Ver rutas de chanas',
		'srv_chanas_enlace'  => '/rutas/?tipo=chanas',
		'srv_chanas_imagen'  => 0,
		'srv_micro_titulo'   => 'Microbuses',
		'srv_micro_tag'      => '19 pasajeros',
		'srv_micro_texto'    => 'Más espacio para más pasajeros. Rutas desde 7 Trojes hacia Porvenir Río, El Rubí, Planadas y Ciudadela Los Soles.',
		'srv_micro_boton'    => 'Ver rutas de microbuses',
		'srv_micro_enlace'   => '/rutas/?tipo=microbuses',
		'srv_micro_imagen'   => 0,
		'srv_taxi_titulo'    => 'Taxi especial',
		'srv_taxi_tag'       => '4 pasajeros',
		'srv_taxi_texto'     => 'Tu viaje, puerta a puerta, en el casco urbano y hacia municipios aledaños con planilla de viaje ocasional.',
		'srv_taxi_boton'     => 'Pedir un taxi',
		'srv_taxi_enlace'    => 'whatsapp',
		'srv_taxi_imagen'    => 0,
		// Nosotros
		'historia_titulo' => 'Nacimos el 26 de mayo de 1994',
		'historia_texto'  => "Cootransmosquera Ltda. nació con un propósito claro: ofrecer a Mosquera un transporte público de calidad, seguro y comprometido con su comunidad.\n\nHoy prestamos servicio de taxi especial individual, transporte escolar y transporte colectivo urbano en chanas y microbuses. Detrás de cada recorrido hay conductores, asociados y familias que trabajan para que llegues bien a tu destino.",
		'historia_imagen' => 0,
		'mision'          => 'Ofrecer soluciones de transporte confiables y eficientes que contribuyan al desarrollo sostenible de nuestras comunidades, con un compromiso firme con la seguridad, la responsabilidad social y el cuidado del medio ambiente.',
		'vision'          => 'Ser reconocidos como líderes del sector por nuestra excelencia operativa, la innovación y la satisfacción de nuestros usuarios, creciendo de manera responsable y sostenible.',
		'valores'         => "Responsabilidad | Cumplimos lo que prometemos a usuarios, conductores y asociados.\nEquidad | Damos a cada persona un trato justo y las mismas oportunidades.\nIgualdad | Servimos a todos sin distinción, con el mismo cuidado.\nRespeto | Valoramos a cada pasajero, compañero y vecino.\nCompromiso | Trabajamos cada día por la seguridad y la calidad del servicio.\nHonestidad | Actuamos con rectitud en cada decisión.\nTransparencia | Rendimos cuentas con claridad a nuestros asociados y usuarios.\nLealtad | Somos fieles a la cooperativa y a la comunidad que nos vio nacer.",
		// Empleo
		'empleo_requisitos' => "Licencia de conducción vigente de la categoría que exige el vehículo\nExperiencia y buen conocimiento de Mosquera\nCompromiso con la seguridad vial y el buen trato\nDocumentación personal al día",
		'empleo_beneficios' => "Capacitación en seguridad vial\nActividades de bienestar para ti y tu familia\nEl respaldo de una cooperativa sólida",
		// Formularios: anti-spam
		'captcha_tipo'      => 'ninguno',
		'recaptcha_site'    => '',
		'recaptcha_secret'  => '',
		'recaptcha_umbral'  => '0.5',
		'turnstile_site'    => '',
		'turnstile_secret'  => '',
		// Formularios: correo (común)
		'correo_remitente_nombre' => 'Cootransmosquera Ltda.',
		'correo_remitente_email'  => '',
		'correo_logo'             => 0,
		'correo_encabezado'       => 'Transporte público de Mosquera desde 1994',
		'correo_firma'            => "Cordialmente,\nEquipo de Atención al Usuario\nCootransmosquera Ltda.",
		'correo_pie'              => "Carrera 1 # 5 - 13, Mosquera (Cundinamarca)\nTel. 601 827 8188 · WhatsApp 312 395 1037 · gerencia@cootransmosquera.com\nVigilado por la Superintendencia de Transporte · NIT 800.236.577-3",
		'correo_legal'            => 'Recibiste este correo porque enviaste una solicitud en el sitio web de Cootransmosquera Ltda. Tratamos tus datos conforme a nuestra Política de Tratamiento de Datos Personales (Ley 1581 de 2012). Si no fuiste tú, ignora este mensaje.',
		'correo_copia_datos'      => 1,
		// Formularios: por tipo
		'frm_contacto_sheets'      => 1,
		'frm_contacto_sheets_url'  => '',
		'frm_contacto_destino'        => '',
		'frm_contacto_boton'          => 'Enviar mensaje',
		'frm_contacto_exito'          => '¡Recibido! Tu número de radicado es {radicado}. Te responderemos lo antes posible.',
		'frm_contacto_asunto_admin'   => '[{radicado}] Nuevo mensaje de contacto · {nombre}',
		'frm_contacto_titulo_admin'   => 'Nuevo mensaje de {nombre}',
		'frm_contacto_confirmar'      => 1,
		'frm_contacto_asunto_usuario' => 'Recibimos tu mensaje · Radicado {radicado}',
		'frm_contacto_titulo_usuario' => '¡Hola, {nombre}! Recibimos tu mensaje',
		'frm_contacto_cuerpo_usuario' => "Gracias por escribirnos. Tu mensaje quedó registrado con el radicado {radicado} y nuestro equipo te responderá lo antes posible, normalmente el siguiente día hábil.\n\nSi necesitas un servicio de inmediato, escríbenos por WhatsApp al {whatsapp}.",
		'frm_pqrsf_sheets'      => 1,
		'frm_pqrsf_sheets_url'  => '',
		'frm_pqrsf_destino'           => '',
		'frm_pqrsf_boton'             => 'Radicar mi solicitud',
		'frm_pqrsf_exito'             => '¡Recibido! Tu número de radicado es {radicado}. Guárdalo: te responderemos en un plazo máximo de 15 días hábiles.',
		'frm_pqrsf_asunto_admin'      => '[{radicado}] Nueva PQRSF · {nombre}',
		'frm_pqrsf_titulo_admin'      => 'Nueva PQRSF de {nombre}',
		'frm_pqrsf_confirmar'         => 1,
		'frm_pqrsf_asunto_usuario'    => 'Tu solicitud quedó radicada · {radicado}',
		'frm_pqrsf_titulo_usuario'    => 'Tu solicitud quedó radicada',
		'frm_pqrsf_cuerpo_usuario'    => "Hola, {nombre}. Recibimos tu {clase} con el número de radicado {radicado}.\n\nLa revisaremos con atención y te daremos respuesta en un plazo máximo de 15 días hábiles, de acuerdo con la Ley 1755 de 2015. Guarda este número: te servirá para consultar el estado de tu solicitud.\n\nGracias por ayudarnos a mejorar.",
		'frm_empleo_sheets'      => 1,
		'frm_empleo_sheets_url'  => '',
		'frm_empleo_destino'          => '',
		'frm_empleo_boton'            => 'Enviar mi postulación',
		'frm_empleo_exito'            => '¡Gracias por postularte! Tu radicado es {radicado}. Si tu perfil se ajusta, te contactaremos.',
		'frm_empleo_asunto_admin'     => '[{radicado}] Nueva postulación · {cargo} · {nombre}',
		'frm_empleo_titulo_admin'     => 'Nueva postulación: {cargo}',
		'frm_empleo_confirmar'        => 1,
		'frm_empleo_asunto_usuario'   => 'Recibimos tu postulación · {radicado}',
		'frm_empleo_titulo_usuario'   => '¡Gracias por postularte, {nombre}!',
		'frm_empleo_cuerpo_usuario'   => "Gracias por tu interés en hacer parte de la familia Cootransmosquera. Recibimos tu postulación para {cargo} con el radicado {radicado}.\n\nRevisaremos tu perfil y, si se ajusta a nuestras convocatorias, te contactaremos al número que nos dejaste.",
		'frm_cotizacion_sheets'      => 1,
		'frm_cotizacion_sheets_url'  => '',
		'frm_cotizacion_destino'          => '',
		'frm_cotizacion_boton'            => 'Solicitar cotización',
		'frm_cotizacion_exito'            => '¡Recibido! Tu radicado es {radicado}. Pronto te enviaremos tu cotización.',
		'frm_cotizacion_asunto_admin'     => '[{radicado}] Nueva cotización · {servicio} · {nombre}',
		'frm_cotizacion_titulo_admin'     => 'Nueva solicitud de cotización',
		'frm_cotizacion_confirmar'        => 1,
		'frm_cotizacion_asunto_usuario'   => 'Recibimos tu solicitud de cotización · {radicado}',
		'frm_cotizacion_titulo_usuario'   => 'Estamos preparando tu cotización',
		'frm_cotizacion_cuerpo_usuario'   => "Hola, {nombre}. Gracias por pensar en nosotros para tu servicio de {servicio}. Con el radicado {radicado} nuestro equipo revisará los detalles y te enviará una cotización a la medida.\n\nSi el servicio es para una fecha cercana, escríbenos por WhatsApp al {whatsapp} y lo agilizamos.",
		// Integraciones
		'sheets_url'           => '',
		'sheets_secret'        => '',
		'google_activo'        => 0,
		'google_client_id'     => '',
		'google_client_secret' => '',
		'google_dominio'       => '',
	);
}

function cm_ajustes() {
	static $cache = null;
	if ( null === $cache ) {
		$guardado = get_option( 'cm_ajustes', array() );
		$cache    = array_merge( cm_ajustes_defaults(), is_array( $guardado ) ? $guardado : array() );
	}
	return $cache;
}
function cm_opt( $k ) {
	$a = cm_ajustes();
	return isset( $a[ $k ] ) ? $a[ $k ] : '';
}
function cm_lineas( $k ) {
	return array_values( array_filter( array_map( 'trim', explode( "\n", (string) cm_opt( $k ) ) ) ) );
}
/** Imagen configurada o, si está vacía, la importada por el instalador. */
function cm_img_id( $opt, $fallback ) {
	$id = (int) cm_opt( $opt );
	if ( $id && get_post( $id ) ) {
		return $id;
	}
	$imgs = get_option( 'cm_imgs', array() );
	return isset( $imgs[ $fallback ] ) ? (int) $imgs[ $fallback ] : 0;
}

/** Resolución recomendada para cada imagen del panel, según cómo se muestra en el diseño. */
function cm_img_resolucion( $k ) {
	if ( 'hero_imagen' === $k ) {
		return 'Recomendado: 1200 × 780 px · PNG con fondo transparente · máx. 500 KB';
	}
	if ( 0 === strpos( $k, 'srv_' ) ) {
		return 'Recomendado: 1440 × 960 px (horizontal 3:2) · JPG o WebP · máx. 300 KB';
	}
	if ( 'historia_imagen' === $k ) {
		return 'Recomendado: 1600 × 1200 px (horizontal 4:3) · JPG o WebP · máx. 400 KB';
	}
	if ( 'correo_logo' === $k ) {
		return 'Recomendado: 400 × 120 px · PNG transparente, versión blanca del logo · máx. 50 KB';
	}
	return 'Recomendado: 1600 px de ancho · JPG o WebP';
}

/* ---------- Estructura del panel ---------- */
function cm_ajustes_tabs() {
	return array(
		'empresa' => array( 'Empresa y contacto', array(
			array( 'h', 'Datos legales' ),
			array( 'nombre', 'Nombre de la empresa', 'text' ),
			array( 'nit', 'NIT', 'text' ),
			array( 'fundacion', 'Fecha de fundación', 'date' ),
			array( 'h', 'Ubicación y teléfonos' ),
			array( 'direccion', 'Dirección', 'text' ),
			array( 'ciudad', 'Municipio', 'text' ),
			array( 'depto', 'Departamento', 'text' ),
			array( 'tel1', 'Teléfono fijo principal', 'text' ),
			array( 'tel2', 'Teléfono fijo 2', 'text' ),
			array( 'cel1', 'Celular / WhatsApp (como se muestra)', 'text' ),
			array( 'cel2', 'Celular 2', 'text' ),
			array( 'email', 'Correo (recibe los formularios)', 'email' ),
			array( 'h', 'WhatsApp' ),
			array( 'whatsapp', 'Número de WhatsApp con indicativo, solo dígitos', 'text', 'Ejemplo: 573123951037' ),
			array( 'wa_mensaje', 'Mensaje que aparece escrito al abrir WhatsApp', 'text' ),
			array( 'h', 'Horario de atención en oficina' ),
			array( 'horario_dias', 'Días', 'text' ),
			array( 'horario_horas', 'Horas', 'text' ),
			array( 'horario_nota', 'Nota (almuerzo, festivos…)', 'text' ),
			array( 'operacion', 'Texto sobre la operación del servicio (pie de página)', 'textarea' ),
			array( 'pie_texto', 'Presentación de la empresa (pie de página)', 'textarea' ),
			array( 'h', 'App y redes sociales' ),
			array( 'app_android', 'Enlace de la app en Google Play', 'url' ),
			array( 'app_ios', 'Enlace de la app en App Store', 'url', 'Si lo dejas vacío no se muestra el botón de App Store.' ),
			array( 'facebook', 'Facebook', 'url' ),
			array( 'instagram', 'Instagram', 'url' ),
			array( 'linkedin', 'LinkedIn', 'url' ),
			array( 'youtube', 'YouTube', 'url' ),
		) ),
		'portada' => array( 'Portada', array(
			array( 'h', 'Encabezado principal' ),
			array( 'hero_eyebrow', 'Antetítulo', 'text' ),
			array( 'hero_titulo', 'Título', 'text' ),
			array( 'hero_resaltado', 'Parte del título en amarillo', 'text' ),
			array( 'hero_texto', 'Texto', 'textarea' ),
			array( 'hero_boton1', 'Botón principal (abre WhatsApp)', 'text' ),
			array( 'hero_boton2', 'Botón secundario (abre Rutas)', 'text' ),
			array( 'hero_checks', 'Puntos de confianza (uno por línea)', 'lines' ),
			array( 'hero_imagen', 'Imagen (vehículo con fondo transparente)', 'image' ),
			array( 'h', 'Cifras (portada y Nosotros)' ),
			array( 'cifra1_n', 'Cifra 1 · número', 'text' ), array( 'cifra1_t', 'Cifra 1 · título', 'text' ), array( 'cifra1_d', 'Cifra 1 · detalle', 'text' ),
			array( 'cifra2_n', 'Cifra 2 · número', 'text' ), array( 'cifra2_t', 'Cifra 2 · título', 'text' ), array( 'cifra2_d', 'Cifra 2 · detalle', 'text' ),
			array( 'cifra3_n', 'Cifra 3 · número', 'text' ), array( 'cifra3_t', 'Cifra 3 · título', 'text' ), array( 'cifra3_d', 'Cifra 3 · detalle', 'text' ),
			array( 'cifra4_n', 'Cifra 4 · número', 'text' ), array( 'cifra4_t', 'Cifra 4 · título', 'text' ), array( 'cifra4_d', 'Cifra 4 · detalle', 'text' ),
		) ),
		'servicios' => array( 'Servicios', array(
			array( 'p', 'Estas tres tarjetas aparecen en la portada. En el enlace puedes usar una dirección del sitio (ej.: /rutas/) o escribir <code>whatsapp</code>.' ),
			array( 'h', 'Chanas' ),
			array( 'srv_chanas_titulo', 'Título', 'text' ), array( 'srv_chanas_tag', 'Etiqueta', 'text' ), array( 'srv_chanas_texto', 'Descripción', 'textarea' ),
			array( 'srv_chanas_boton', 'Texto del botón', 'text' ), array( 'srv_chanas_enlace', 'Enlace del botón', 'text' ), array( 'srv_chanas_imagen', 'Foto', 'image' ),
			array( 'h', 'Microbuses' ),
			array( 'srv_micro_titulo', 'Título', 'text' ), array( 'srv_micro_tag', 'Etiqueta', 'text' ), array( 'srv_micro_texto', 'Descripción', 'textarea' ),
			array( 'srv_micro_boton', 'Texto del botón', 'text' ), array( 'srv_micro_enlace', 'Enlace del botón', 'text' ), array( 'srv_micro_imagen', 'Foto', 'image' ),
			array( 'h', 'Taxi especial' ),
			array( 'srv_taxi_titulo', 'Título', 'text' ), array( 'srv_taxi_tag', 'Etiqueta', 'text' ), array( 'srv_taxi_texto', 'Descripción', 'textarea' ),
			array( 'srv_taxi_boton', 'Texto del botón', 'text' ), array( 'srv_taxi_enlace', 'Enlace del botón', 'text' ), array( 'srv_taxi_imagen', 'Foto', 'image' ),
		) ),
		'nosotros' => array( 'Nosotros', array(
			array( 'historia_titulo', 'Título de la historia', 'text' ),
			array( 'historia_texto', 'Historia (deja una línea en blanco entre párrafos)', 'textarea' ),
			array( 'historia_imagen', 'Foto de la historia', 'image' ),
			array( 'mision', 'Misión', 'textarea' ),
			array( 'vision', 'Visión', 'textarea' ),
			array( 'valores', 'Valores: uno por línea, con el formato «Valor | descripción»', 'lines' ),
		) ),
		'empleo' => array( 'Trabaja con nosotros', array(
			array( 'empleo_requisitos', 'Lo que buscamos (uno por línea)', 'lines' ),
			array( 'empleo_beneficios', 'Lo que ofrecemos (uno por línea)', 'lines' ),
		) ),
		'formularios' => array( 'Formularios', cm_tab_formularios() ),
		'integraciones' => array( 'Integraciones', array() ),
	);
}

function cm_tab_formularios() {
	$vars = 'Variables disponibles: {radicado} {nombre} {formulario} {fecha} {empresa} {whatsapp} {telefono} {correo} {clase} {cargo} {servicio}';
	$f = array(
		array( 'h', 'Protección anti-spam' ),
		array( 'p', 'Elige un servicio para frenar robots en todos los formularios. Si faltan las claves, los formularios siguen funcionando con la protección básica (campo trampa y límite de envíos).' ),
		array( 'captcha_tipo', 'Servicio', 'select', '', array(
			'ninguno'      => 'Ninguno (solo protección básica)',
			'turnstile'    => 'Cloudflare Turnstile (recomendado: gratis y sin acertijos)',
			'recaptcha_v2' => 'Google reCAPTCHA v2 (casilla «No soy un robot»)',
			'recaptcha_v3' => 'Google reCAPTCHA v3 (invisible, por puntaje)',
		) ),
		array( 'turnstile_site', 'Turnstile · clave del sitio (Site Key)', 'text', 'Créala en dash.cloudflare.com → Turnstile. Para probar en el sitio local puedes usar la clave de prueba 1x00000000000000000000AA.' ),
		array( 'turnstile_secret', 'Turnstile · clave secreta (Secret Key)', 'secret', 'Clave de prueba: 1x0000000000000000000000000000000AA. Déjalo vacío para conservar la guardada.' ),
		array( 'recaptcha_site', 'reCAPTCHA · clave del sitio', 'text', 'Créala en google.com/recaptcha/admin con el mismo tipo (v2 casilla o v3) que elegiste arriba y agrega tu dominio.' ),
		array( 'recaptcha_secret', 'reCAPTCHA · clave secreta', 'secret', 'Déjalo vacío para conservar la guardada.' ),
		array( 'recaptcha_umbral', 'reCAPTCHA v3 · puntaje mínimo (0.1 a 0.9)', 'number', '0.5 es el valor recomendado por Google. Más alto = más estricto.' ),

		array( 'h', 'Correos · diseño común' ),
		array( 'p', 'Todos los correos usan la plantilla de marca: franja amarilla, encabezado verde con el logo, radicado destacado en negro y amarillo, y pie negro con la línea de carretera.' ),
		array( 'correo_remitente_nombre', 'Nombre del remitente', 'text' ),
		array( 'correo_remitente_email', 'Correo del remitente', 'email', 'Usa un correo de tu dominio (ej.: notificaciones@cootransmosquera.com) para que no llegue a spam. Vacío = el que use WordPress.' ),
		array( 'correo_logo', 'Logo del encabezado (versión para fondo verde)', 'image' ),
		array( 'correo_encabezado', 'Texto junto al logo', 'text' ),
		array( 'correo_firma', 'Firma (cuerpo, al final del mensaje)', 'textarea' ),
		array( 'correo_pie', 'Pie de página', 'textarea' ),
		array( 'correo_legal', 'Aviso legal (letra pequeña)', 'textarea' ),
		array( 'correo_copia_datos', 'Incluir en la confirmación una copia de los datos que envió la persona', 'check' ),
	);
	$nombres = array( 'contacto' => 'Contacto', 'pqrsf' => 'PQRSF', 'empleo' => 'Trabaja con nosotros', 'cotizacion' => 'Cotización de servicio especial' );
	foreach ( $nombres as $t => $n ) {
		$f[] = array( 'h', 'Formulario · ' . $n );
		$f[] = array( 'frm_' . $t . '_boton', 'Texto del botón de envío', 'text' );
		$f[] = array( 'frm_' . $t . '_exito', 'Mensaje en pantalla al enviar', 'textarea', $vars );
		$f[] = array( 'frm_' . $t . '_destino', 'Quién recibe el aviso (correos separados por coma)', 'emails', 'Vacío = ' . cm_opt( 'email' ) );
		$f[] = array( 'frm_' . $t . '_asunto_admin', 'Asunto del aviso interno', 'text' );
		$f[] = array( 'frm_' . $t . '_titulo_admin', 'Título del aviso interno', 'text' );
		$f[] = array( 'frm_' . $t . '_confirmar', 'Enviar confirmación a la persona (si dejó su correo)', 'check' );
		$f[] = array( 'frm_' . $t . '_asunto_usuario', 'Asunto de la confirmación', 'text' );
		$f[] = array( 'frm_' . $t . '_titulo_usuario', 'Título de la confirmación', 'text' );
		$f[] = array( 'frm_' . $t . '_cuerpo_usuario', 'Cuerpo de la confirmación (línea en blanco = nuevo párrafo)', 'textarea', $vars );
		$f[] = array( 'frm_' . $t . '_sheets', 'Enviar una copia a Google Sheets', 'check' );
		$f[] = array( 'frm_' . $t . '_sheets_url', 'Hoja propia: URL de Apps Script (opcional)', 'url', 'Vacío = usa la conexión general de Integraciones. Para enviar este formulario a otra hoja, pega en esa hoja el mismo código de Integraciones, impleméntalo y pega aquí su URL (termina en /exec).' );
		$f[] = array( 'preview', $t );
	}
	return $f;
}

/* ---------- Registro y guardado ---------- */
add_action( 'admin_init', function () {
	register_setting( 'cm_ajustes_grupo', 'cm_ajustes', array( 'sanitize_callback' => 'cm_ajustes_sanitizar' ) );
} );

/* Los editores también pueden cambiar la información (no el diseño). */
add_filter( 'option_page_capability_cm_ajustes_grupo', function () {
	return 'cm_editar_info';
} );

function cm_ajustes_sanitizar( $in ) {
	$actual = get_option( 'cm_ajustes', array() );
	$actual = is_array( $actual ) ? $actual : array();
	if ( ! is_array( $in ) ) {
		return $actual;
	}
	$tipos = array();
	foreach ( cm_ajustes_tabs() as $tab ) {
		foreach ( $tab[1] as $f ) {
			if ( isset( $f[2] ) ) {
				$tipos[ $f[0] ] = $f[2];
			}
		}
	}
	$is_form_save = isset( $_POST['option_page'] ) && 'cm_ajustes_grupo' === $_POST['option_page'];
	if ( ! $is_form_save || current_user_can( 'manage_options' ) ) {
		$tipos += array(
			'sheets_url' => 'url', 'google_activo' => 'check',
			'google_client_id' => 'text', 'google_client_secret' => 'secret', 'google_dominio' => 'text',
		);
	}
	if ( ! $is_form_save ) {
		$tipos['sheets_secret'] = 'text';
	}
	foreach ( $in as $k => $v ) {
		if ( ! isset( $tipos[ $k ] ) ) {
			continue;
		}
		$v = is_string( $v ) ? wp_unslash( $v ) : $v;
		switch ( $tipos[ $k ] ) {
			case 'url':
				$actual[ $k ] = esc_url_raw( trim( $v ) );
				break;
			case 'email':
				$actual[ $k ] = sanitize_email( $v );
				break;
			case 'textarea':
			case 'lines':
				$actual[ $k ] = sanitize_textarea_field( $v );
				break;
			case 'image':
			case 'check':
				$actual[ $k ] = absint( $v );
				break;
			case 'number':
				$n = (float) str_replace( ',', '.', $v );
				$actual[ $k ] = (string) min( 0.9, max( 0.1, $n ? $n : 0.5 ) );
				break;
			case 'emails':
				$actual[ $k ] = implode( ', ', array_filter( array_map( 'sanitize_email', explode( ',', $v ) ), 'is_email' ) );
				break;
			case 'select':
				$actual[ $k ] = sanitize_key( $v );
				break;
			case 'secret':
				if ( '' !== trim( $v ) ) { // vacío = conservar el actual
					$actual[ $k ] = sanitize_text_field( $v );
				}
				break;
			default:
				$actual[ $k ] = sanitize_text_field( $v );
		}
	}
	if ( isset( $actual['whatsapp'] ) ) {
		$actual['whatsapp'] = preg_replace( '/\D/', '', $actual['whatsapp'] );
	}
	return $actual;
}

/* ---------- Página del panel ---------- */
add_action( 'admin_menu', function () {
	add_menu_page( 'Información del sitio', 'Cootransmosquera', 'cm_editar_info', 'cm-ajustes', 'cm_ajustes_pagina', 'data:image/svg+xml;base64,' . base64_encode( '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#a7aaad" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 6v6M16 6v6M2 12h19.6M18 18h3s.5-1.7.8-2.8c.1-.4.2-.8.2-1.2 0-.4-.1-.8-.2-1.2l-1.4-5C20.1 6.8 19.1 6 18 6H4a2 2 0 0 0-2 2v10h3"/><circle cx="7" cy="18" r="2"/><path d="M9 18h5"/><circle cx="16" cy="18" r="2"/></svg>' ), 3 );
} );

add_action( 'admin_enqueue_scripts', function ( $hook ) {
	wp_enqueue_style( 'cm-admin', CM_CORE_URI . 'assets/css/admin.css', array(), filemtime( CM_CORE_DIR . 'assets/css/admin.css' ) );
	if ( false !== strpos( $hook, 'cm-ajustes' ) ) {
		wp_enqueue_media();
		wp_enqueue_script( 'cm-admin', CM_CORE_URI . 'assets/js/admin.js', array( 'jquery' ), filemtime( CM_CORE_DIR . 'assets/js/admin.js' ), true );
	}
} );

function cm_ajustes_pagina() {
	if ( ! current_user_can( 'cm_editar_info' ) ) {
		return;
	}
	$tabs = cm_ajustes_tabs();
	$tab  = isset( $_GET['tab'] ) && isset( $tabs[ sanitize_key( $_GET['tab'] ) ] ) ? sanitize_key( $_GET['tab'] ) : 'empresa';
	if ( 'integraciones' === $tab && ! current_user_can( 'manage_options' ) ) {
		$tab = 'empresa';
	}
	$a = cm_ajustes();
	?>
	<div class="wrap cm-admin">
		<header class="cm-admin__head">
			<div>
				<h1>Información del sitio</h1>
				<p>Cambia aquí datos y textos de la web. El diseño no se modifica: las páginas toman esta información automáticamente.</p>
			</div>
			<a class="button cm-admin__ver" href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener">Ver sitio ↗</a>
		</header>
		<?php settings_errors();
		if ( 'formularios' === $tab && isset( $_GET['cm_prueba'] ) ) {
			echo 'ok' === $_GET['cm_prueba']
				? '<div class="notice notice-success is-dismissible"><p><strong>¡Conexión correcta!</strong> Revisa la hoja de ese formulario: debe aparecer la pestaña «Prueba».</p></div>'
				: '<div class="notice notice-error is-dismissible"><p><strong>No se pudo enviar a Google Sheets:</strong> ' . esc_html( isset( $_GET['cm_msg'] ) ? rawurldecode( sanitize_text_field( wp_unslash( $_GET['cm_msg'] ) ) ) : '' ) . '</p></div>';
		}
		if ( isset( $_GET['cm_correo'] ) ) {
			$para = isset( $_GET['para'] ) ? sanitize_email( rawurldecode( wp_unslash( $_GET['para'] ) ) ) : '';
			echo 'ok' === $_GET['cm_correo']
				? '<div class="notice notice-success is-dismissible"><p>Correo de prueba enviado a <b>' . esc_html( $para ) . '</b>. En el sitio local lo verás en Mailpit (aplicación Local → pestaña Tools).</p></div>'
				: '<div class="notice notice-error is-dismissible"><p>WordPress no pudo enviar el correo de prueba. Revisa la configuración de correo del servidor (recomendado: plugin WP Mail SMTP con el correo de tu dominio).</p></div>';
		} ?>
		<nav class="nav-tab-wrapper cm-admin__tabs">
			<?php foreach ( $tabs as $k => $t ) :
				if ( 'integraciones' === $k && ! current_user_can( 'manage_options' ) ) {
					continue;
				} ?>
				<a class="nav-tab <?php echo $k === $tab ? 'nav-tab-active' : ''; ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=cm-ajustes&tab=' . $k ) ); ?>"><?php echo esc_html( $t[0] ); ?></a>
			<?php endforeach; ?>
		</nav>

		<?php if ( 'integraciones' === $tab ) {
			cm_integraciones_pagina();
			echo '</div>';
			return;
		} ?>

		<form method="post" action="options.php" class="cm-admin__form">
			<?php settings_fields( 'cm_ajustes_grupo' ); ?>
			<input type="hidden" name="_wp_http_referer" value="<?php echo esc_attr( admin_url( 'admin.php?page=cm-ajustes&tab=' . $tab ) ); ?>">
			<div class="cm-admin__card">
			<?php foreach ( $tabs[ $tab ][1] as $f ) {
				cm_ajustes_campo( $f, $a );
			} ?>
			</div>
			<p class="cm-admin__save"><?php submit_button( 'Guardar cambios', 'primary large', 'submit', false ); ?></p>
		</form>
		<?php if ( 'formularios' === $tab ) :
			foreach ( array_keys( cm_form_tipos() ) as $t ) : ?>
				<form id="cm-prueba-<?php echo esc_attr( $t ); ?>" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" hidden>
					<input type="hidden" name="action" value="cm_correo_prueba"><input type="hidden" name="tipo" value="<?php echo esc_attr( $t ); ?>">
					<?php wp_nonce_field( 'cm_correo_prueba' ); ?>
				</form>
				<form id="cm-sheets-<?php echo esc_attr( $t ); ?>" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" hidden>
					<input type="hidden" name="action" value="cm_sheets_prueba"><input type="hidden" name="tipo" value="<?php echo esc_attr( $t ); ?>">
					<?php wp_nonce_field( 'cm_sheets_prueba' ); ?>
				</form>
			<?php endforeach;
		endif; ?>
	</div>
	<?php
}

function cm_ajustes_campo( $f, $a ) {
	if ( 'h' === $f[0] ) {
		echo '<h2 class="cm-admin__h">' . esc_html( $f[1] ) . '</h2>';
		return;
	}
	if ( 'preview' === $f[0] ) {
		$t = $f[1];
		echo '<div class="cm-admin__preview"><span>Ver cómo se ve:</span>'
			. '<a class="button" target="_blank" rel="noopener" href="' . esc_url( admin_url( 'admin-post.php?action=cm_correo_vista&para=usuario&tipo=' . $t ) ) . '">Correo de confirmación ↗</a>'
			. '<a class="button" target="_blank" rel="noopener" href="' . esc_url( admin_url( 'admin-post.php?action=cm_correo_vista&para=admin&tipo=' . $t ) ) . '">Aviso interno ↗</a>'
			. '<button type="submit" class="button button-link" form="cm-prueba-' . esc_attr( $t ) . '">Enviarme un correo de prueba</button>'
			. ( current_user_can( 'manage_options' ) ? '<button type="submit" class="button button-link" form="cm-sheets-' . esc_attr( $t ) . '">Probar envío a Google Sheets</button>' : '' )
			. '<small>Guarda los cambios antes de ver la vista previa.</small></div>';
		return;
	}
	if ( 'p' === $f[0] ) {
		echo '<p class="cm-admin__p">' . wp_kses( $f[1], array( 'code' => array() ) ) . '</p>';
		return;
	}
	list( $k, $label, $type ) = $f;
	$help = isset( $f[3] ) ? $f[3] : '';
	$v    = isset( $a[ $k ] ) ? $a[ $k ] : '';
	$name = 'cm_ajustes[' . $k . ']';
	echo '<div class="cm-admin__field cm-admin__field--' . esc_attr( $type ) . '"><label for="cm-' . esc_attr( $k ) . '">' . esc_html( $label ) . '</label>';
	switch ( $type ) {
		case 'check':
			echo '<div><input type="hidden" name="' . esc_attr( $name ) . '" value="0"><label class="cm-switch"><input id="cm-' . esc_attr( $k ) . '" type="checkbox" name="' . esc_attr( $name ) . '" value="1" ' . checked( 1, (int) $v, false ) . '><span></span> ' . ( (int) $v ? 'Activado' : 'Desactivado' ) . '</label></div>';
			break;
		case 'select':
			echo '<select id="cm-' . esc_attr( $k ) . '" name="' . esc_attr( $name ) . '">';
			foreach ( (array) $f[4] as $ok => $ol ) {
				echo '<option value="' . esc_attr( $ok ) . '" ' . selected( $v, $ok, false ) . '>' . esc_html( $ol ) . '</option>';
			}
			echo '</select>';
			break;
		case 'secret':
			echo '<input id="cm-' . esc_attr( $k ) . '" type="password" name="' . esc_attr( $name ) . '" value="" class="regular-text" autocomplete="new-password" placeholder="' . ( $v ? '•••••••• guardada' : '' ) . '">';
			break;
		case 'number':
			echo '<input id="cm-' . esc_attr( $k ) . '" type="number" step="0.1" min="0.1" max="0.9" name="' . esc_attr( $name ) . '" value="' . esc_attr( $v ) . '" class="small-text">';
			break;
		case 'emails':
			echo '<input id="cm-' . esc_attr( $k ) . '" type="text" name="' . esc_attr( $name ) . '" value="' . esc_attr( $v ) . '" class="regular-text" placeholder="' . esc_attr( cm_opt( 'email' ) ) . '">';
			break;
		case 'textarea':
		case 'lines':
			echo '<textarea id="cm-' . esc_attr( $k ) . '" name="' . esc_attr( $name ) . '" rows="' . ( 'lines' === $type ? 6 : 4 ) . '">' . esc_textarea( $v ) . '</textarea>';
			break;
		case 'image':
			$src = $v ? wp_get_attachment_image_url( (int) $v, 'medium' ) : '';
			$res = cm_img_resolucion( $k );
			echo '<div class="cm-media" data-cm-media data-res="' . esc_attr( $res ) . '">';
			echo '<input type="hidden" id="cm-' . esc_attr( $k ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $v ) . '">';
			echo '<div class="cm-media__prev">' . ( $src ? '<img src="' . esc_url( $src ) . '" alt="">' : '<span>Usando la imagen predeterminada<br><em>(' . esc_html( $res ) . ')</em></span>' ) . '</div>';
			echo '<div class="cm-media__acc"><button type="button" class="button" data-cm-media-pick>Elegir imagen</button> <button type="button" class="button-link-delete" data-cm-media-clear>Quitar</button>';
			echo '<p class="cm-media__res">(' . esc_html( $res ) . ')</p></div></div>';
			break;
		default:
			echo '<input id="cm-' . esc_attr( $k ) . '" type="' . esc_attr( $type ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $v ) . '" class="regular-text">';
	}
	if ( $help ) {
		echo '<p class="description">' . esc_html( $help ) . '</p>';
	}
	echo '</div>';
}
