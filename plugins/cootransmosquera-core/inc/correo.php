<?php
/**
 * Correos de los formularios con diseño de marca (HTML compatible con Gmail, Outlook y celulares).
 * Encabezado, cuerpo y pie se editan en Cootransmosquera → Formularios.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Reemplaza {variables} en un texto. */
function cm_reemplazar( $txt, $vars ) {
	$map = array();
	foreach ( $vars as $k => $v ) {
		$map[ '{' . $k . '}' ] = (string) $v;
	}
	return strtr( (string) $txt, $map );
}

function cm_correo_vars( $tipo, $radicado, $d ) {
	$tipos = cm_form_tipos();
	return array(
		'radicado'   => $radicado,
		'nombre'     => isset( $d['nombre'] ) ? $d['nombre'] : '',
		'formulario' => isset( $tipos[ $tipo ] ) ? $tipos[ $tipo ]['titulo'] : $tipo,
		'fecha'      => wp_date( 'j \d\e F \d\e Y, g:i a' ),
		'empresa'    => cm_opt( 'nombre' ),
		'whatsapp'   => cm_opt( 'cel1' ),
		'telefono'   => cm_opt( 'tel1' ),
		'correo'     => cm_opt( 'email' ),
		'clase'      => ! empty( $d['clase'] ) ? strtolower( $d['clase'] ) : 'solicitud',
		'cargo'      => ! empty( $d['cargo'] ) ? $d['cargo'] : 'tu interés',
		'servicio'   => ! empty( $d['asunto'] ) ? strtolower( $d['asunto'] ) : 'transporte especial',
	);
}

function cm_txt_html( $txt ) {
	$out = '';
	foreach ( preg_split( "/\n\s*\n/", trim( (string) $txt ) ) as $p ) {
		if ( '' !== trim( $p ) ) {
			$out .= '<p style="margin:0 0 16px;font-family:Montserrat,Arial,Helvetica,sans-serif;font-size:15px;line-height:24px;color:#2E2E2E;">' . nl2br( esc_html( trim( $p ) ) ) . '</p>';
		}
	}
	return $out;
}

/**
 * Plantilla de correo.
 * @param array $a titulo, cuerpo (texto), radicado, campos (array), boton (array texto,url), etiqueta.
 */
function cm_email_html( $a ) {
	$a = wp_parse_args( $a, array( 'titulo' => '', 'cuerpo' => '', 'radicado' => '', 'campos' => array(), 'boton' => array(), 'etiqueta' => '', 'preheader' => '' ) );
	$logo_id = (int) cm_opt( 'correo_logo' );
	if ( ! $logo_id ) {
		$logo_id = (int) get_option( 'cm_logo_negativo' );
	}
	$logo   = $logo_id ? wp_get_attachment_image_url( $logo_id, 'medium' ) : '';
	$f      = 'font-family:Montserrat,Arial,Helvetica,sans-serif;';
	$ft     = "font-family:Oswald,'Arial Narrow',Arial,sans-serif;";
	$redes  = array();
	$nombres = array( 'facebook' => 'Facebook', 'instagram' => 'Instagram', 'linkedin' => 'LinkedIn', 'youtube' => 'YouTube' );
	foreach ( cm_datos()['redes'] as $k => $u ) {
		$redes[] = '<a href="' . esc_url( $u ) . '" style="color:#FEED00;text-decoration:none;font-weight:700;">' . esc_html( isset( $nombres[ $k ] ) ? $nombres[ $k ] : $k ) . '</a>';
	}
	ob_start();
	?>
<!doctype html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="color-scheme" content="light"><title><?php echo esc_html( wp_strip_all_tags( $a['titulo'] ) ); ?></title>
<!--[if !mso]><!--><link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Oswald:wght@600;700&display=swap" rel="stylesheet"><!--<![endif]-->
<style>@media (max-width:620px){.cm-w{width:100%!important}.cm-p{padding-left:22px!important;padding-right:22px!important}}</style></head>
<body style="margin:0;padding:0;background:#F7F6EF;">
<div style="display:none;max-height:0;overflow:hidden;opacity:0;"><?php echo esc_html( $a['preheader'] ); ?></div>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#F7F6EF;"><tr><td align="center" style="padding:28px 12px;">
<table role="presentation" class="cm-w" width="600" cellpadding="0" cellspacing="0" style="width:600px;max-width:600px;background:#FFFFFF;border-radius:18px;overflow:hidden;">
	<tr><td style="height:6px;background:#FEED00;font-size:0;line-height:0;">&nbsp;</td></tr>
	<tr><td class="cm-p" style="background:#006B2B;padding:26px 36px 24px;">
		<table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr>
			<td style="vertical-align:middle;"><?php if ( $logo ) : ?><img src="<?php echo esc_url( $logo ); ?>" alt="<?php echo esc_attr( cm_opt( 'nombre' ) ); ?>" height="46" style="height:46px;width:auto;display:block;border:0;"><?php else : ?><span style="<?php echo $ft; ?>font-size:24px;font-weight:700;color:#FFFFFF;letter-spacing:1px;">COOTRANS<span style="color:#FEED00;">MOSQUERA</span></span><?php endif; ?></td>
			<td align="right" style="vertical-align:middle;<?php echo $f; ?>font-size:12px;line-height:16px;color:#FFFFFF;"><?php echo esc_html( cm_opt( 'correo_encabezado' ) ); ?></td>
		</tr></table>
	</td></tr>
	<tr><td style="height:5px;font-size:0;line-height:0;background:#006B2B;border-top:5px dashed #FEED00;">&nbsp;</td></tr>
	<tr><td class="cm-p" style="padding:34px 36px 8px;">
		<?php if ( $a['etiqueta'] ) : ?><p style="margin:0 0 10px;<?php echo $f; ?>font-size:12px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:#009038;">&#9644; <?php echo esc_html( $a['etiqueta'] ); ?></p><?php endif; ?>
		<h1 style="margin:0 0 18px;<?php echo $ft; ?>font-size:30px;line-height:34px;font-weight:700;text-transform:uppercase;color:#000000;"><?php echo esc_html( $a['titulo'] ); ?></h1>
		<?php if ( $a['radicado'] ) : ?>
		<table role="presentation" cellpadding="0" cellspacing="0" style="margin:0 0 22px;"><tr>
			<td style="background:#000000;border-radius:10px;padding:12px 18px;<?php echo $f; ?>font-size:12px;color:#FFFFFF;letter-spacing:1px;text-transform:uppercase;">Radicado<br><span style="<?php echo $ft; ?>font-size:24px;line-height:30px;color:#FEED00;letter-spacing:1px;"><?php echo esc_html( $a['radicado'] ); ?></span></td>
		</tr></table>
		<?php endif; ?>
		<?php echo cm_txt_html( $a['cuerpo'] ); // phpcs:ignore ?>
	</td></tr>
	<?php if ( $a['campos'] ) : ?>
	<tr><td class="cm-p" style="padding:6px 36px 10px;">
		<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:separate;border-spacing:0;background:#F7F6EF;border-radius:12px;">
		<?php foreach ( $a['campos'] as $k => $v ) : ?>
			<tr>
				<td style="padding:11px 16px;border-bottom:1px solid #E7E5DA;<?php echo $f; ?>font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#006B2B;width:38%;vertical-align:top;"><?php echo esc_html( $k ); ?></td>
				<td style="padding:11px 16px;border-bottom:1px solid #E7E5DA;<?php echo $f; ?>font-size:14px;line-height:21px;color:#000000;vertical-align:top;"><?php echo nl2br( esc_html( $v ) ); ?></td>
			</tr>
		<?php endforeach; ?>
		</table>
	</td></tr>
	<?php endif; ?>
	<?php if ( ! empty( $a['boton']['url'] ) ) : ?>
	<tr><td class="cm-p" align="left" style="padding:18px 36px 6px;">
		<table role="presentation" cellpadding="0" cellspacing="0"><tr><td style="background:#FEED00;border-radius:999px;">
			<a href="<?php echo esc_url( $a['boton']['url'] ); ?>" style="display:inline-block;padding:15px 30px;<?php echo $f; ?>font-size:15px;font-weight:700;color:#000000;text-decoration:none;border-radius:999px;"><?php echo esc_html( $a['boton']['texto'] ); ?> &rarr;</a>
		</td></tr></table>
	</td></tr>
	<?php endif; ?>
	<tr><td class="cm-p" style="padding:22px 36px 32px;">
		<p style="margin:0;<?php echo $f; ?>font-size:14px;line-height:22px;color:#2E2E2E;"><?php echo nl2br( esc_html( cm_opt( 'correo_firma' ) ) ); ?></p>
	</td></tr>
	<tr><td style="height:6px;background:#000000;border-top:6px dashed #FEED00;font-size:0;line-height:0;">&nbsp;</td></tr>
	<tr><td class="cm-p" style="background:#000000;padding:22px 36px 26px;">
		<p style="margin:0 0 10px;<?php echo $f; ?>font-size:13px;line-height:20px;color:#FFFFFF;"><?php echo nl2br( esc_html( cm_opt( 'correo_pie' ) ) ); ?></p>
		<?php if ( $redes ) : ?><p style="margin:0 0 12px;<?php echo $f; ?>font-size:13px;line-height:20px;"><?php echo implode( ' &nbsp;·&nbsp; ', $redes ); // phpcs:ignore ?></p><?php endif; ?>
		<p style="margin:0;<?php echo $f; ?>font-size:11px;line-height:17px;color:#9A9A9A;"><?php echo nl2br( esc_html( cm_opt( 'correo_legal' ) ) ); ?></p>
	</td></tr>
</table>
</td></tr></table>
</body></html>
	<?php
	return ob_get_clean();
}

/** Formatea "Nombre <correo>" eliminando caracteres que rompan cabeceras MIME. */
function cm_correo_direccion( $nombre, $email ) {
	$email = sanitize_email( $email );
	if ( ! $email ) {
		return '';
	}
	$nombre = trim( preg_replace( '/\s+/', ' ', preg_replace( '/[\r\n<>",;:]+/', ' ', (string) $nombre ) ) );
	return $nombre ? $nombre . ' <' . $email . '>' : $email;
}

/** Envía un correo HTML con el remitente configurado. */
function cm_enviar_html( $para, $asunto, $html, $headers = array() ) {
	$nombre = cm_opt( 'correo_remitente_nombre' );
	$email  = cm_opt( 'correo_remitente_email' );
	$headers[] = 'Content-Type: text/html; charset=UTF-8';
	$from = cm_correo_direccion( $nombre ? $nombre : cm_opt( 'nombre' ), $email );
	if ( $from ) {
		$headers[] = 'From: ' . $from;
	}
	$f_name = function () use ( $nombre ) {
		return $nombre ? $nombre : cm_opt( 'nombre' );
	};
	add_filter( 'wp_mail_from_name', $f_name );
	$ok = wp_mail( $para, $asunto, $html, $headers );
	remove_filter( 'wp_mail_from_name', $f_name );
	return $ok;
}

/** Destinatarios internos del formulario (lista separada por comas) o el correo de la empresa. */
function cm_destinos( $tipo ) {
	$lista = array_filter( array_map( 'trim', explode( ',', (string) cm_opt( "frm_{$tipo}_destino" ) ) ), 'is_email' );
	return $lista ? $lista : array( cm_opt( 'email' ) );
}

/** Envía la notificación interna y la confirmación al usuario. */
function cm_enviar_correos( $tipo, $radicado, $d, $datos ) {
	$vars = cm_correo_vars( $tipo, $radicado, $d );

	// 1) Aviso interno para la empresa.
	$html = cm_email_html( array(
		'etiqueta'  => 'Nueva solicitud · ' . $vars['formulario'],
		'titulo'    => cm_reemplazar( cm_opt( "frm_{$tipo}_titulo_admin" ), $vars ),
		'radicado'  => $radicado,
		'cuerpo'    => 'Llegó una nueva solicitud desde el sitio web el ' . $vars['fecha'] . '.' . ( ! empty( $d['email'] ) ? ' Puedes responder directamente a este correo.' : '' ),
		'campos'    => $datos,
		'boton'     => array( 'texto' => 'Ver en el escritorio', 'url' => admin_url( 'admin.php?page=cm-solicitudes' ) ),
		'preheader' => $vars['formulario'] . ' de ' . $vars['nombre'],
	) );
	$h = array();
	$reply_usuario = ! empty( $d['email'] ) ? cm_correo_direccion( $d['nombre'], $d['email'] ) : '';
	if ( $reply_usuario ) {
		$h[] = 'Reply-To: ' . $reply_usuario;
	}
	cm_enviar_html( cm_destinos( $tipo ), cm_reemplazar( cm_opt( "frm_{$tipo}_asunto_admin" ), $vars ), $html, $h );

	// 2) Confirmación para quien escribió.
	if ( ! empty( $d['email'] ) && (int) cm_opt( "frm_{$tipo}_confirmar" ) ) {
		$html = cm_email_html( array(
			'etiqueta'  => $vars['formulario'],
			'titulo'    => cm_reemplazar( cm_opt( "frm_{$tipo}_titulo_usuario" ), $vars ),
			'radicado'  => $radicado,
			'cuerpo'    => cm_reemplazar( cm_opt( "frm_{$tipo}_cuerpo_usuario" ), $vars ),
			'campos'    => (int) cm_opt( 'correo_copia_datos' ) ? $datos : array(),
			'boton'     => array( 'texto' => 'Escríbenos por WhatsApp', 'url' => cm_wa_link( 'Hola, tengo una consulta sobre el radicado ' . $radicado . '.' ) ),
			'preheader' => 'Tu número de radicado es ' . $radicado,
		) );
		$reply_empresa = cm_correo_direccion( cm_opt( 'nombre' ), cm_opt( 'email' ) );
		cm_enviar_html( $d['email'], cm_reemplazar( cm_opt( "frm_{$tipo}_asunto_usuario" ), $vars ), $html, $reply_empresa ? array( 'Reply-To: ' . $reply_empresa ) : array() );
	}
}

/* Datos de ejemplo para vista previa y prueba. */
function cm_correo_ejemplo( $tipo ) {
	$d = array( 'nombre' => 'María Pérez', 'email' => 'maria@ejemplo.com', 'telefono' => '310 000 0000', 'clase' => 'Queja', 'cargo' => 'Conductor de microbús', 'asunto' => 'Transporte escolar', 'mensaje' => 'Este es un mensaje de ejemplo para ver cómo se ve el correo.' );
	$datos = array( 'Nombre' => $d['nombre'], 'Teléfono' => $d['telefono'], 'Correo' => $d['email'] );
	if ( 'pqrsf' === $tipo ) {
		$datos['Tipo de solicitud'] = 'Queja';
	} elseif ( 'empleo' === $tipo ) {
		$datos['Cargo de interés'] = $d['cargo'];
	} elseif ( 'cotizacion' === $tipo ) {
		$datos['Asunto'] = $d['asunto'];
		$datos['Pasajeros'] = '30';
	}
	$datos['Mensaje'] = $d['mensaje'];
	$pref = cm_form_tipos()[ $tipo ]['prefijo'];
	return array( $d, $datos, $pref . '-' . wp_date( 'Y' ) . '-0001' );
}

/* Vista previa en el navegador. */
add_action( 'admin_post_cm_correo_vista', function () {
	if ( ! current_user_can( 'cm_editar_info' ) ) {
		wp_die( 'Sin permiso.' );
	}
	$tipo = isset( $_GET['tipo'] ) && isset( cm_form_tipos()[ sanitize_key( $_GET['tipo'] ) ] ) ? sanitize_key( $_GET['tipo'] ) : 'contacto';
	$para = isset( $_GET['para'] ) && 'admin' === $_GET['para'] ? 'admin' : 'usuario';
	list( $d, $datos, $rad ) = cm_correo_ejemplo( $tipo );
	$vars = cm_correo_vars( $tipo, $rad, $d );
	if ( 'admin' === $para ) {
		$args = array( 'etiqueta' => 'Nueva solicitud · ' . $vars['formulario'], 'titulo' => cm_reemplazar( cm_opt( "frm_{$tipo}_titulo_admin" ), $vars ), 'radicado' => $rad, 'cuerpo' => 'Llegó una nueva solicitud desde el sitio web el ' . $vars['fecha'] . '. Puedes responder directamente a este correo.', 'campos' => $datos, 'boton' => array( 'texto' => 'Ver en el escritorio', 'url' => admin_url( 'admin.php?page=cm-solicitudes' ) ) );
		$asunto = cm_reemplazar( cm_opt( "frm_{$tipo}_asunto_admin" ), $vars );
	} else {
		$args = array( 'etiqueta' => $vars['formulario'], 'titulo' => cm_reemplazar( cm_opt( "frm_{$tipo}_titulo_usuario" ), $vars ), 'radicado' => $rad, 'cuerpo' => cm_reemplazar( cm_opt( "frm_{$tipo}_cuerpo_usuario" ), $vars ), 'campos' => (int) cm_opt( 'correo_copia_datos' ) ? $datos : array(), 'boton' => array( 'texto' => 'Escríbenos por WhatsApp', 'url' => cm_wa_link() ) );
		$asunto = cm_reemplazar( cm_opt( "frm_{$tipo}_asunto_usuario" ), $vars );
	}
	$html = cm_email_html( $args );
	// Barra superior con el asunto, solo en la vista previa.
	$barra = '<div style="font-family:Arial,sans-serif;background:#1d2327;color:#fff;padding:10px 16px;font-size:13px;position:sticky;top:0;z-index:2">Vista previa · <b>Asunto:</b> ' . esc_html( $asunto ) . '</div>';
	echo str_replace( '<body style="margin:0;padding:0;background:#F7F6EF;">', '<body style="margin:0;padding:0;background:#F7F6EF;">' . $barra, $html ); // phpcs:ignore
	exit;
} );

/* Correo de prueba al usuario que lo pide. */
add_action( 'admin_post_cm_correo_prueba', function () {
	if ( ! current_user_can( 'cm_editar_info' ) || ! check_admin_referer( 'cm_correo_prueba' ) ) {
		wp_die( 'Sin permiso.' );
	}
	$tipo = isset( $_POST['tipo'] ) && isset( cm_form_tipos()[ sanitize_key( $_POST['tipo'] ) ] ) ? sanitize_key( $_POST['tipo'] ) : 'contacto';
	list( $d, $datos, $rad ) = cm_correo_ejemplo( $tipo );
	$yo   = wp_get_current_user()->user_email;
	$vars = cm_correo_vars( $tipo, $rad, $d );
	$html = cm_email_html( array( 'etiqueta' => $vars['formulario'], 'titulo' => cm_reemplazar( cm_opt( "frm_{$tipo}_titulo_usuario" ), $vars ), 'radicado' => $rad, 'cuerpo' => cm_reemplazar( cm_opt( "frm_{$tipo}_cuerpo_usuario" ), $vars ), 'campos' => (int) cm_opt( 'correo_copia_datos' ) ? $datos : array(), 'boton' => array( 'texto' => 'Escríbenos por WhatsApp', 'url' => cm_wa_link() ) ) );
	$ok   = cm_enviar_html( $yo, '[Prueba] ' . cm_reemplazar( cm_opt( "frm_{$tipo}_asunto_usuario" ), $vars ), $html );
	wp_safe_redirect( add_query_arg( array( 'cm_correo' => $ok ? 'ok' : 'error', 'para' => rawurlencode( $yo ) ), admin_url( 'admin.php?page=cm-ajustes&tab=formularios' ) ) );
	exit;
} );
