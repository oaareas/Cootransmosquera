<?php
/**
 * Envío de las solicitudes a Google Sheets mediante un Apps Script publicado como aplicación web.
 * Cada tipo de formulario va a su propia pestaña (PQRSF, Contacto, Empleo, Cotización).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Clave compartida con el Apps Script (se genera sola la primera vez). */
function cm_sheets_secret() {
	$a = get_option( 'cm_ajustes', array() );
	$a = is_array( $a ) ? $a : array();
	$s = isset( $a['sheets_secret'] ) ? $a['sheets_secret'] : '';
	if ( ! $s ) {
		$a['sheets_secret'] = wp_generate_password( 32, false );
		update_option( 'cm_ajustes', $a );
		$s = $a['sheets_secret'];
	}
	return $s;
}

/**
 * @return true|string true si Google confirmó, o el mensaje de error.
 */
/** URL de Apps Script para un formulario: la propia, o la general; vacía si el envío está apagado. */
function cm_sheets_url( $tipo ) {
	if ( isset( cm_form_tipos()[ $tipo ] ) ) {
		if ( ! (int) cm_opt( "frm_{$tipo}_sheets" ) ) {
			return '';
		}
		$propia = cm_opt( "frm_{$tipo}_sheets_url" );
		if ( $propia ) {
			return $propia;
		}
	}
	return cm_opt( 'sheets_url' );
}

function cm_sheets_enviar( $tipo, $radicado, $fecha, $campos, $url = null ) {
	$url = null === $url ? cm_sheets_url( $tipo ) : $url;
	if ( ! $url ) {
		return 'Integración no configurada';
	}
	$hojas = array( 'contacto' => 'Contacto', 'pqrsf' => 'PQRSF', 'empleo' => 'Trabaja con nosotros', 'cotizacion' => 'Cotizaciones', 'prueba' => 'Prueba' );
	$resp  = wp_remote_post( $url, array(
		'timeout'     => 12,
		'redirection' => 5,
		'headers'     => array( 'Content-Type' => 'application/json' ),
		'body'        => wp_json_encode( array(
			'secret'   => cm_sheets_secret(),
			'hoja'     => isset( $hojas[ $tipo ] ) ? $hojas[ $tipo ] : 'Solicitudes',
			'tipo'     => $tipo,
			'radicado' => $radicado,
			'fecha'    => $fecha,
			'campos'   => $campos,
		) ),
	) );
	if ( is_wp_error( $resp ) ) {
		return $resp->get_error_message();
	}
	$json = json_decode( wp_remote_retrieve_body( $resp ), true );
	if ( is_array( $json ) && ! empty( $json['ok'] ) ) {
		return true;
	}
	return is_array( $json ) && ! empty( $json['error'] ) ? $json['error'] : 'Respuesta inesperada de Google (código ' . wp_remote_retrieve_response_code( $resp ) . ')';
}

function cm_apps_script_codigo() {
	$secret = cm_sheets_secret();
	return <<<JS
// Cootransmosquera · recibe las solicitudes del sitio web y las guarda en esta hoja.
const CLAVE = '{$secret}';

function doPost(e) {
  const lock = LockService.getScriptLock();
  lock.waitLock(20000);
  try {
    const d = JSON.parse(e.postData.contents);
    if (d.secret !== CLAVE) return salida({ ok: false, error: 'Clave no válida' });
    const libro = SpreadsheetApp.getActiveSpreadsheet();
    let hoja = libro.getSheetByName(d.hoja);
    const base = ['Radicado', 'Fecha', 'Estado'];
    if (!hoja) {
      hoja = libro.insertSheet(d.hoja);
      hoja.appendRow(base);
      hoja.setFrozenRows(1);
    }
    let titulos = hoja.getRange(1, 1, 1, Math.max(1, hoja.getLastColumn())).getValues()[0].filter(String);
    Object.keys(d.campos).forEach(function (t) {
      if (titulos.indexOf(t) === -1) { titulos.push(t); hoja.getRange(1, titulos.length).setValue(t); }
    });
    hoja.getRange(1, 1, 1, titulos.length).setFontWeight('bold').setBackground('#006B2B').setFontColor('#FFFFFF');
    const fila = titulos.map(function (t) {
      if (t === 'Radicado') return d.radicado;
      if (t === 'Fecha') return d.fecha;
      if (t === 'Estado') return 'Recibida';
      return d.campos[t] || '';
    });
    hoja.appendRow(fila);
    return salida({ ok: true });
  } catch (err) {
    return salida({ ok: false, error: String(err) });
  } finally {
    lock.releaseLock();
  }
}

function salida(o) {
  return ContentService.createTextOutput(JSON.stringify(o)).setMimeType(ContentService.MimeType.JSON);
}
JS;
}

/* Prueba de conexión desde el panel. */
add_action( 'admin_post_cm_sheets_prueba', function () {
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'cm_sheets_prueba' ) ) {
		wp_die( 'Sin permiso.' );
	}
	// Sin «tipo»: prueba la conexión general. Con «tipo»: prueba la conexión de ese formulario.
	$tipo  = isset( $_POST['tipo'] ) && isset( cm_form_tipos()[ sanitize_key( $_POST['tipo'] ) ] ) ? sanitize_key( $_POST['tipo'] ) : '';
	$url   = $tipo ? cm_sheets_url( $tipo ) : cm_opt( 'sheets_url' );
	$volver = admin_url( 'admin.php?page=cm-ajustes&tab=' . ( $tipo ? 'formularios' : 'integraciones' ) );
	if ( ! $url ) {
		wp_safe_redirect( add_query_arg( array( 'cm_prueba' => 'error', 'cm_msg' => rawurlencode( $tipo ? 'Este formulario tiene el envío a Google Sheets desactivado o no hay ninguna URL configurada.' : 'No hay URL configurada.' ) ), $volver ) );
		exit;
	}
	$r = cm_sheets_enviar( 'prueba', 'PRUEBA-' . wp_date( 'His' ), wp_date( 'Y-m-d H:i' ), array( 'Nombre' => 'Prueba de conexión', 'Formulario' => $tipo ? cm_form_tipos()[ $tipo ]['titulo'] : 'Conexión general', 'Mensaje' => 'Si ves esta fila, la integración funciona. Puedes borrar la pestaña «Prueba».' ), $url );
	$q = true === $r ? array( 'cm_prueba' => 'ok' ) : array( 'cm_prueba' => 'error', 'cm_msg' => rawurlencode( $r ) );
	wp_safe_redirect( add_query_arg( $q, $volver ) );
	exit;
} );

/** Pestaña Integraciones del panel (Google Sheets e inicio de sesión con Google). */
function cm_integraciones_pagina() {
	$a = cm_ajustes();
	cm_sheets_secret();
	$codigo = cm_apps_script_codigo();
	if ( isset( $_GET['cm_prueba'] ) ) {
		if ( 'ok' === $_GET['cm_prueba'] ) {
			echo '<div class="notice notice-success"><p><strong>¡Conexión correcta!</strong> Revisa tu hoja de cálculo: debe aparecer la pestaña «Prueba».</p></div>';
		} else {
			echo '<div class="notice notice-error"><p><strong>No se pudo enviar:</strong> ' . esc_html( isset( $_GET['cm_msg'] ) ? rawurldecode( sanitize_text_field( wp_unslash( $_GET['cm_msg'] ) ) ) : '' ) . '</p></div>';
		}
	}
	?>
	<form method="post" action="options.php" class="cm-admin__form">
		<?php settings_fields( 'cm_ajustes_grupo' ); ?>
		<input type="hidden" name="_wp_http_referer" value="<?php echo esc_attr( admin_url( 'admin.php?page=cm-ajustes&tab=integraciones' ) ); ?>">

		<div class="cm-admin__card">
			<h2 class="cm-admin__h">Google Sheets · copia de cada solicitud</h2>
			<p class="cm-admin__p">Cada formulario enviado (contacto, PQRSF, empleo y cotización) se guarda aquí en WordPress y, además, como una fila en tu hoja de Google, en una pestaña por tipo.</p>
			<p class="cm-admin__p"><b>Conexión general:</b> la URL de esta página la usan todos los formularios. En <a href="<?php echo esc_url( admin_url( 'admin.php?page=cm-ajustes&tab=formularios' ) ); ?>">Formularios</a> puedes apagar el envío de alguno o mandarlo a <b>otra hoja de cálculo</b> (por ejemplo, las PQRSF a una hoja que compartas solo con el área encargada). Para otra hoja se usa el mismo código de abajo y se repiten los mismos pasos en esa hoja.</p>
			<ol class="cm-pasos">
				<li>Abre tu hoja de cálculo de Google y entra a <b>Extensiones → Apps Script</b>.</li>
				<li>Borra el contenido, pega el código de abajo y guarda (icono de disquete).</li>
				<li>Pulsa <b>Implementar → Nueva implementación</b>, tipo <b>Aplicación web</b>. En «Ejecutar como» elige <b>Yo</b> y en «Quién tiene acceso» elige <b>Cualquier usuario</b>. Autoriza los permisos.</li>
				<li>Copia la <b>URL de la aplicación web</b> (termina en <code>/exec</code>), pégala abajo y guarda.</li>
				<li>Pulsa <b>Enviar fila de prueba</b>.</li>
			</ol>
			<div class="cm-admin__field">
				<label for="cm-codigo">Código para Apps Script <button type="button" class="button button-small" data-cm-copy="#cm-codigo">Copiar código</button></label>
				<textarea id="cm-codigo" readonly rows="10" class="cm-code"><?php echo esc_textarea( $codigo ); ?></textarea>
				<p class="description">El código incluye una clave privada para que nadie más pueda escribir en tu hoja. No lo compartas.</p>
			</div>
			<div class="cm-admin__field">
				<label for="cm-sheets_url">URL de la aplicación web de Apps Script</label>
				<input id="cm-sheets_url" type="url" name="cm_ajustes[sheets_url]" value="<?php echo esc_attr( $a['sheets_url'] ); ?>" class="large-text" placeholder="https://script.google.com/macros/s/…/exec">
			</div>
		</div>

		<div class="cm-admin__card">
			<h2 class="cm-admin__h">Iniciar sesión con Google</h2>
			<p class="cm-admin__p">Muestra el botón «Continuar con Google» en la pantalla de acceso. Solo pueden entrar personas que <b>ya tengan un usuario</b> en este WordPress con el mismo correo de Google; nadie se registra solo.</p>
			<ol class="cm-pasos">
				<li>Entra a <a href="https://console.cloud.google.com/apis/credentials" target="_blank" rel="noopener">Google Cloud Console → Credenciales</a> (crea un proyecto si no tienes).</li>
				<li>Configura la <b>pantalla de consentimiento de OAuth</b> (tipo Externo, nombre «Cootransmosquera»).</li>
				<li>Crea un <b>ID de cliente de OAuth</b> de tipo <b>Aplicación web</b> y agrega este <b>URI de redireccionamiento autorizado</b>:<br><code class="cm-copiable"><?php echo esc_html( cm_google_redirect_uri() ); ?></code> <button type="button" class="button button-small" data-cm-copy-text="<?php echo esc_attr( cm_google_redirect_uri() ); ?>">Copiar</button></li>
				<li>Pega aquí el ID de cliente y el secreto, marca «Activar» y guarda.</li>
			</ol>
			<?php if ( preg_match( '/\.(local|test|localhost)(\/|$)/', wp_parse_url( home_url(), PHP_URL_HOST ) . '/' ) ) : ?>
				<p class="cm-aviso">Estás en un sitio local (<code><?php echo esc_html( wp_parse_url( home_url(), PHP_URL_HOST ) ); ?></code>). Google no acepta este dominio como URI de redireccionamiento, así que el botón funcionará cuando el sitio esté publicado en cootransmosquera.com. Cuando lo publiques, usa el URI que aparezca aquí en ese momento.</p>
			<?php endif; ?>
			<div class="cm-admin__field cm-admin__field--check">
				<input type="hidden" name="cm_ajustes[google_activo]" value="0">
				<label><input type="checkbox" name="cm_ajustes[google_activo]" value="1" <?php checked( 1, (int) $a['google_activo'] ); ?>> Activar «Continuar con Google» en la pantalla de acceso</label>
			</div>
			<div class="cm-admin__field">
				<label for="cm-gid">ID de cliente</label>
				<input id="cm-gid" type="text" name="cm_ajustes[google_client_id]" value="<?php echo esc_attr( $a['google_client_id'] ); ?>" class="large-text" placeholder="123456789-xxxx.apps.googleusercontent.com" autocomplete="off">
			</div>
			<div class="cm-admin__field">
				<label for="cm-gsecret">Secreto del cliente</label>
				<input id="cm-gsecret" type="password" name="cm_ajustes[google_client_secret]" value="" class="regular-text" autocomplete="new-password" placeholder="<?php echo $a['google_client_secret'] ? '•••••••• (guardado; déjalo vacío para conservarlo)' : ''; ?>">
			</div>
			<div class="cm-admin__field">
				<label for="cm-gdom">Restringir a un dominio de correo (opcional)</label>
				<input id="cm-gdom" type="text" name="cm_ajustes[google_dominio]" value="<?php echo esc_attr( $a['google_dominio'] ); ?>" class="regular-text" placeholder="cootransmosquera.com">
				<p class="description">Si lo llenas, solo se aceptan cuentas de ese dominio (Google Workspace).</p>
			</div>
		</div>
		<p class="cm-admin__save"><?php submit_button( 'Guardar integraciones', 'primary large', 'submit', false ); ?></p>
	</form>

	<?php if ( $a['sheets_url'] ) : ?>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="cm-admin__test">
		<input type="hidden" name="action" value="cm_sheets_prueba">
		<?php wp_nonce_field( 'cm_sheets_prueba' ); ?>
		<button class="button button-secondary">Enviar fila de prueba a Google Sheets</button>
	</form>
	<?php endif;
}
