<?php
/**
 * Formularios propios (contacto, PQRSF, empleo, cotización) sin plugins:
 * - Cada envío queda guardado en el escritorio (Solicitudes) con número de radicado.
 * - Se notifica por correo a la empresa y se confirma al usuario si dejó su correo.
 * - Autorización de tratamiento de datos (Ley 1581 de 2012), nonce y campo trampa anti-spam.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function cm_registrar_solicitudes() {
	register_post_type( 'cm_solicitud', array(
		'labels'          => array(
			'name'          => 'Solicitudes',
			'singular_name' => 'Solicitud',
			'all_items'     => 'Todas las solicitudes',
			'edit_item'     => 'Ver solicitud',
		),
		'public'          => false,
		'show_ui'         => false, // se consultan en el visor propio (menú Solicitudes)
		'supports'        => array( 'title', 'editor', 'custom-fields' ),
		'capability_type' => 'post',
		'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap'    => true,
	) );
}
add_action( 'init', 'cm_registrar_solicitudes' );

function cm_form_tipos() {
	return array(
		'contacto'   => array( 'prefijo' => 'CON', 'titulo' => 'Contacto' ),
		'pqrsf'      => array( 'prefijo' => 'PQRSF', 'titulo' => 'PQRSF' ),
		'empleo'     => array( 'prefijo' => 'EMP', 'titulo' => 'Trabaja con nosotros' ),
		'cotizacion' => array( 'prefijo' => 'COT', 'titulo' => 'Cotización servicio especial' ),
	);
}

add_action( 'admin_post_nopriv_cm_form', 'cm_form_procesar' );
add_action( 'admin_post_cm_form', 'cm_form_procesar' );

function cm_siguiente_radicado( $tipo ) {
	global $wpdb;
	$opt = 'cm_consecutivo_' . $tipo;
	if ( false === get_option( $opt, false ) ) {
		add_option( $opt, 0, '', 'no' );
	}
	$wpdb->query( $wpdb->prepare(
		"UPDATE {$wpdb->options} SET option_value = LAST_INSERT_ID(CAST(option_value AS UNSIGNED) + 1) WHERE option_name = %s",
		$opt
	) );
	$consecutivo = (int) $wpdb->get_var( 'SELECT LAST_INSERT_ID()' );
	wp_cache_delete( $opt, 'options' );
	if ( isset( wp_load_alloptions()[ $opt ] ) ) {
		wp_cache_delete( 'alloptions', 'options' );
	}
	if ( $consecutivo <= 0 ) {
		$consecutivo = (int) get_option( $opt, 0 ) + 1;
		update_option( $opt, $consecutivo, false );
	}
	return $consecutivo;
}

function cm_form_procesar() {
	$volver = isset( $_POST['_cm_volver'] ) ? esc_url_raw( wp_unslash( $_POST['_cm_volver'] ) ) : home_url( '/' );
	$volver = wp_validate_redirect( $volver, home_url( '/' ) );
	$tipo   = isset( $_POST['cm_tipo'] ) ? sanitize_key( $_POST['cm_tipo'] ) : '';
	$tipos  = cm_form_tipos();

	$falla = function ( $codigo ) use ( $volver ) {
		wp_safe_redirect( add_query_arg( 'cm_error', $codigo, $volver ) . '#cm-form' );
		exit;
	};

	if ( ! isset( $tipos[ $tipo ] ) || ! isset( $_POST['_cm_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['_cm_nonce'] ), 'cm_form_' . $tipo ) ) {
		$falla( 'sesion' );
	}
	if ( ! empty( $_POST['cm_web'] ) ) { // campo trampa
		wp_safe_redirect( $volver );
		exit;
	}

	$campos = array( 'nombre', 'documento', 'telefono', 'email', 'asunto', 'clase', 'cargo', 'mensaje', 'fecha', 'pasajeros', 'origen', 'destino' );
	$d = array();
	foreach ( $campos as $c ) {
		$v = isset( $_POST[ 'cm_' . $c ] ) ? wp_unslash( $_POST[ 'cm_' . $c ] ) : '';
		$d[ $c ] = 'mensaje' === $c ? sanitize_textarea_field( $v ) : sanitize_text_field( $v );
	}
	if ( '' === $d['nombre'] || '' === $d['telefono'] || ( 'empleo' !== $tipo && 'cotizacion' !== $tipo && '' === $d['mensaje'] ) ) {
		$falla( 'campos' );
	}
	if ( '' !== $d['email'] && ! is_email( $d['email'] ) ) {
		$falla( 'email' );
	}
	if ( empty( $_POST['cm_autoriza'] ) ) {
		$falla( 'autoriza' );
	}
	if ( ! cm_captcha_verificar() ) {
		$falla( 'captcha' );
	}

	// Límite simple: 5 envíos por IP cada 10 minutos.
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '0';
	$key = 'cm_rl_' . md5( $ip );
	$n   = (int) get_transient( $key );
	if ( $n >= 5 ) {
		$falla( 'limite' );
	}
	set_transient( $key, $n + 1, 10 * MINUTE_IN_SECONDS );

	$consecutivo = cm_siguiente_radicado( $tipo );
	$radicado = sprintf( '%s-%s-%04d', $tipos[ $tipo ]['prefijo'], wp_date( 'Y' ), $consecutivo );

	$etiquetas = array(
		'nombre' => 'Nombre', 'documento' => 'Documento', 'telefono' => 'Teléfono', 'email' => 'Correo',
		'clase' => 'Tipo de solicitud', 'asunto' => 'Asunto', 'cargo' => 'Cargo de interés', 'fecha' => 'Fecha del servicio',
		'pasajeros' => 'Pasajeros', 'origen' => 'Origen', 'destino' => 'Destino', 'mensaje' => 'Mensaje',
	);
	$cuerpo = "Radicado: $radicado\nFormulario: {$tipos[$tipo]['titulo']}\nFecha: " . wp_date( 'Y-m-d H:i' ) . "\n\n";
	foreach ( $etiquetas as $k => $l ) {
		if ( '' !== $d[ $k ] ) {
			$cuerpo .= "$l: {$d[$k]}\n";
		}
	}
	$cuerpo .= "\nAutorizó el tratamiento de datos personales: Sí";

	$post_id = wp_insert_post( array(
		'post_type'    => 'cm_solicitud',
		'post_status'  => 'private',
		'post_title'   => $radicado . ' · ' . $tipos[ $tipo ]['titulo'] . ' · ' . $d['nombre'],
		'post_content' => $cuerpo,
	) );
	$datos = array();
	foreach ( $etiquetas as $k => $l ) {
		if ( '' !== $d[ $k ] ) {
			$datos[ $l ] = $d[ $k ];
		}
	}
	$datos['Autorizó tratamiento de datos'] = 'Sí';
	if ( $post_id ) {
		update_post_meta( $post_id, '_cm_radicado', $radicado );
		update_post_meta( $post_id, '_cm_tipo', $tipo );
		update_post_meta( $post_id, '_cm_estado', 'Recibida' );
		update_post_meta( $post_id, '_cm_datos', $datos );
		if ( cm_sheets_url( $tipo ) ) {
			$r = cm_sheets_enviar( $tipo, $radicado, wp_date( 'Y-m-d H:i' ), $datos );
			update_post_meta( $post_id, '_cm_sheets', true === $r ? 'ok' : $r );
		}
	}

	cm_enviar_correos( $tipo, $radicado, $d, $datos );

	// El mensaje de éxito se arma con los datos de este envío (sin exponer datos personales en la URL).
	set_transient( 'cm_exito_' . md5( $radicado ), cm_reemplazar( cm_opt( "frm_{$tipo}_exito" ), cm_correo_vars( $tipo, $radicado, $d ) ), 10 * MINUTE_IN_SECONDS );

	wp_safe_redirect( add_query_arg( 'cm_ok', rawurlencode( $radicado ), remove_query_arg( 'cm_error', $volver ) ) . '#cm-form' );
	exit;
}

/** [cm_form tipo="contacto|pqrsf|empleo|cotizacion"] */
add_shortcode( 'cm_form', function ( $atts ) {
	$a    = shortcode_atts( array( 'tipo' => 'contacto' ), $atts );
	$tipo = sanitize_key( $a['tipo'] );
	if ( ! isset( cm_form_tipos()[ $tipo ] ) ) {
		return '';
	}
	$errores = array(
		'sesion'   => 'La sesión del formulario expiró. Recarga la página e inténtalo de nuevo.',
		'campos'   => 'Completa los campos obligatorios (*).',
		'email'    => 'El correo electrónico no parece válido.',
		'autoriza' => 'Debes autorizar el tratamiento de tus datos personales para poder enviarnos tu solicitud.',
		'limite'   => 'Recibimos varios envíos desde tu conexión. Espera unos minutos o escríbenos por WhatsApp.',
		'captcha'  => 'No pudimos confirmar que no eres un robot. Completa la verificación e inténtalo de nuevo.',
	);
	$volver = is_singular() ? get_permalink() : remove_query_arg( array( 'cm_ok', 'cm_error' ), home_url( add_query_arg( array() ) ) );
	$politica = home_url( '/politica-tratamiento-datos-personales/' );

	ob_start();
	echo '<div class="cm-form-wrap" id="cm-form">';
	if ( isset( $_GET['cm_ok'] ) ) {
		$rad = sanitize_text_field( wp_unslash( $_GET['cm_ok'] ) );
		$txt = get_transient( 'cm_exito_' . md5( $rad ) );
		if ( false === $txt ) {
			$txt = cm_reemplazar( cm_opt( "frm_{$tipo}_exito" ), array( 'radicado' => $rad ) );
		}
		$txt = preg_replace( '/\{[a-z]+\}/', '', $txt );
		$html = str_replace( esc_html( $rad ), '<b>' . esc_html( $rad ) . '</b>', esc_html( $txt ) );
		echo '<div class="cm-alert cm-alert--ok" role="status">' . cm_icon( 'check' ) . '<div>' . $html . '</div></div>'; // phpcs:ignore
	} elseif ( isset( $_GET['cm_error'] ) ) {
		$e = sanitize_key( $_GET['cm_error'] );
		echo '<div class="cm-alert cm-alert--error" role="alert">' . esc_html( isset( $errores[ $e ] ) ? $errores[ $e ] : 'No pudimos enviar tu solicitud.' ) . '</div>';
	}
	?>
	<form class="cm-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate>
		<input type="hidden" name="action" value="cm_form">
		<input type="hidden" name="cm_tipo" value="<?php echo esc_attr( $tipo ); ?>">
		<input type="hidden" name="_cm_volver" value="<?php echo esc_url( $volver ); ?>">
		<?php wp_nonce_field( 'cm_form_' . $tipo, '_cm_nonce', false ); ?>
		<div class="cm-hp" aria-hidden="true"><label>No llenar <input type="text" name="cm_web" tabindex="-1" autocomplete="off"></label></div>

		<?php if ( 'pqrsf' === $tipo ) : ?>
			<div class="cm-field cm-field--full"><span class="cm-label">Tipo de solicitud *</span>
				<div class="cm-chips">
					<?php foreach ( array( 'Petición', 'Queja', 'Reclamo', 'Sugerencia', 'Felicitación' ) as $i => $op ) : ?>
						<label class="cm-chip"><input type="radio" name="cm_clase" value="<?php echo esc_attr( $op ); ?>" <?php checked( 0, $i ); ?>><span><?php echo esc_html( $op ); ?></span></label>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>

		<div class="cm-field"><label for="cm_nombre-<?php echo esc_attr( $tipo ); ?>">Nombre completo *</label><input id="cm_nombre-<?php echo esc_attr( $tipo ); ?>" name="cm_nombre" type="text" autocomplete="name" required></div>
		<?php if ( in_array( $tipo, array( 'pqrsf', 'empleo' ), true ) ) : ?>
			<div class="cm-field"><label for="cm_documento-<?php echo esc_attr( $tipo ); ?>">Documento de identidad</label><input id="cm_documento-<?php echo esc_attr( $tipo ); ?>" name="cm_documento" type="text" inputmode="numeric"></div>
		<?php endif; ?>
		<div class="cm-field"><label for="cm_telefono-<?php echo esc_attr( $tipo ); ?>">Celular *</label><input id="cm_telefono-<?php echo esc_attr( $tipo ); ?>" name="cm_telefono" type="tel" autocomplete="tel" inputmode="tel" required></div>
		<div class="cm-field"><label for="cm_email-<?php echo esc_attr( $tipo ); ?>">Correo electrónico<?php echo 'pqrsf' === $tipo ? ' (para enviarte la respuesta)' : ''; ?></label><input id="cm_email-<?php echo esc_attr( $tipo ); ?>" name="cm_email" type="email" autocomplete="email"></div>

		<?php if ( 'empleo' === $tipo ) : ?>
			<div class="cm-field"><label for="cm_cargo-<?php echo esc_attr( $tipo ); ?>">Cargo de interés *</label>
				<select id="cm_cargo-<?php echo esc_attr( $tipo ); ?>" name="cm_cargo" required>
					<option>Conductor de taxi</option><option>Conductor de chana</option><option>Conductor de microbús</option><option>Propietario que desea afiliar su vehículo</option><option>Área administrativa</option>
				</select></div>
		<?php endif; ?>

		<?php if ( 'cotizacion' === $tipo ) : ?>
			<div class="cm-field"><label for="cm_asunto-<?php echo esc_attr( $tipo ); ?>">Tipo de servicio</label>
				<select id="cm_asunto-<?php echo esc_attr( $tipo ); ?>" name="cm_asunto"><option>Transporte escolar</option><option>Transporte para empresa</option><option>Viaje ocasional / evento</option><option>Otro</option></select></div>
			<div class="cm-field"><label for="cm_pasajeros-<?php echo esc_attr( $tipo ); ?>">Número de pasajeros</label><input id="cm_pasajeros-<?php echo esc_attr( $tipo ); ?>" name="cm_pasajeros" type="number" min="1" inputmode="numeric"></div>
			<div class="cm-field"><label for="cm_origen-<?php echo esc_attr( $tipo ); ?>">Origen</label><input id="cm_origen-<?php echo esc_attr( $tipo ); ?>" name="cm_origen" type="text"></div>
			<div class="cm-field"><label for="cm_destino-<?php echo esc_attr( $tipo ); ?>">Destino</label><input id="cm_destino-<?php echo esc_attr( $tipo ); ?>" name="cm_destino" type="text"></div>
			<div class="cm-field"><label for="cm_fecha-<?php echo esc_attr( $tipo ); ?>">Fecha estimada</label><input id="cm_fecha-<?php echo esc_attr( $tipo ); ?>" name="cm_fecha" type="date"></div>
		<?php endif; ?>

		<?php if ( 'contacto' === $tipo ) : ?>
			<div class="cm-field"><label for="cm_asunto-<?php echo esc_attr( $tipo ); ?>">Asunto</label>
				<select id="cm_asunto-<?php echo esc_attr( $tipo ); ?>" name="cm_asunto"><option>Información general</option><option>Rutas y horarios</option><option>Objetos olvidados</option><option>Convenios</option><option>Otro</option></select></div>
		<?php endif; ?>

		<div class="cm-field cm-field--full"><label for="cm_mensaje-<?php echo esc_attr( $tipo ); ?>"><?php echo 'empleo' === $tipo ? 'Cuéntanos tu experiencia (licencia, años conduciendo, tipo de vehículo)' : ( 'cotizacion' === $tipo ? 'Detalles del servicio' : 'Mensaje *' ); ?></label>
			<textarea id="cm_mensaje-<?php echo esc_attr( $tipo ); ?>" name="cm_mensaje" rows="5" <?php echo in_array( $tipo, array( 'contacto', 'pqrsf' ), true ) ? 'required' : ''; ?>></textarea></div>

		<div class="cm-field cm-field--full cm-check">
			<label><input type="checkbox" name="cm_autoriza" value="1" required> <span>Autorizo a Cootransmosquera Ltda. el tratamiento de mis datos personales según su <a href="<?php echo esc_url( $politica ); ?>" target="_blank" rel="noopener">política de tratamiento de datos</a> (Ley 1581 de 2012). *</span></label>
		</div>
		<?php echo cm_captcha_html(); // phpcs:ignore ?>
		<div class="cm-field cm-field--full cm-form__actions">
			<button type="submit" class="cm-btn cm-btn--primary"><?php echo esc_html( cm_opt( "frm_{$tipo}_boton" ) ); ?> <?php echo cm_icon( 'arrow' ); ?></button>
			<a class="cm-btn cm-btn--ghost" href="<?php echo esc_url( cm_wa_link() ); ?>" target="_blank" rel="noopener"><?php echo cm_icon( 'whatsapp' ); ?> Prefiero WhatsApp</a>
		</div>
	</form>
	</div>
	<?php
	return ob_get_clean();
} );
