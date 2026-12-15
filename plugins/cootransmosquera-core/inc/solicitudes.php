<?php
/**
 * Visor de solicitudes (solo lectura para el rol de consulta).
 * Lista con filtros, detalle, exportación a Excel (CSV) y, para administradores, cambio de estado y borrado.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function cm_estados() {
	return array( 'Recibida', 'En trámite', 'Respondida', 'Cerrada' );
}

add_action( 'admin_menu', function () {
	$nuevas = (int) get_option( 'cm_solicitudes_nuevas', 0 );
	$burbuja = $nuevas && current_user_can( 'cm_gestionar_solicitudes' ) ? ' <span class="awaiting-mod">' . $nuevas . '</span>' : '';
	add_menu_page( 'Solicitudes', 'Solicitudes' . $burbuja, 'cm_ver_solicitudes', 'cm-solicitudes', 'cm_solicitudes_pagina', 'dashicons-email-alt', 4 );
} );

/* Contador de nuevas (se reinicia cuando un administrador abre el visor). */
add_action( 'wp_insert_post', function ( $id, $post, $update ) {
	if ( ! $update && 'cm_solicitud' === $post->post_type ) {
		update_option( 'cm_solicitudes_nuevas', (int) get_option( 'cm_solicitudes_nuevas', 0 ) + 1, false );
	}
}, 10, 3 );

function cm_solicitudes_query( $args_extra = array() ) {
	$tipo   = isset( $_GET['tipo'] ) ? sanitize_key( $_GET['tipo'] ) : '';
	$estado = isset( $_GET['estado'] ) ? sanitize_text_field( wp_unslash( $_GET['estado'] ) ) : '';
	$s      = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';
	$desde  = isset( $_GET['desde'] ) ? sanitize_text_field( wp_unslash( $_GET['desde'] ) ) : '';
	$hasta  = isset( $_GET['hasta'] ) ? sanitize_text_field( wp_unslash( $_GET['hasta'] ) ) : '';
	$args = array(
		'post_type'      => 'cm_solicitud',
		'post_status'    => array( 'private', 'publish' ),
		'posts_per_page' => 25,
		'paged'          => isset( $_GET['paged'] ) ? max( 1, absint( $_GET['paged'] ) ) : 1,
		'orderby'        => 'date',
		'order'          => 'DESC',
		's'              => $s,
		'meta_query'     => array(),
	);
	if ( $tipo ) {
		$args['meta_query'][] = array( 'key' => '_cm_tipo', 'value' => $tipo );
	}
	if ( $estado ) {
		$args['meta_query'][] = array( 'key' => '_cm_estado', 'value' => $estado );
	}
	if ( $desde || $hasta ) {
		$args['date_query'] = array( array( 'after' => $desde ? $desde : '2000-01-01', 'before' => $hasta ? $hasta . ' 23:59:59' : 'now', 'inclusive' => true ) );
	}
	return new WP_Query( array_merge( $args, $args_extra ) );
}

function cm_solicitudes_pagina() {
	if ( ! current_user_can( 'cm_ver_solicitudes' ) ) {
		return;
	}
	if ( current_user_can( 'cm_gestionar_solicitudes' ) ) {
		update_option( 'cm_solicitudes_nuevas', 0, false );
	}
	if ( isset( $_GET['ver'] ) ) {
		cm_solicitud_detalle( absint( $_GET['ver'] ) );
		return;
	}
	$tipos = cm_form_tipos();
	$q     = cm_solicitudes_query();
	$base  = admin_url( 'admin.php?page=cm-solicitudes' );
	$f     = array(
		'tipo'   => isset( $_GET['tipo'] ) ? sanitize_key( $_GET['tipo'] ) : '',
		'estado' => isset( $_GET['estado'] ) ? sanitize_text_field( wp_unslash( $_GET['estado'] ) ) : '',
		's'      => isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '',
		'desde'  => isset( $_GET['desde'] ) ? sanitize_text_field( wp_unslash( $_GET['desde'] ) ) : '',
		'hasta'  => isset( $_GET['hasta'] ) ? sanitize_text_field( wp_unslash( $_GET['hasta'] ) ) : '',
	);
	$csv = wp_nonce_url( add_query_arg( array_filter( $f ), admin_url( 'admin-post.php?action=cm_exportar' ) ), 'cm_exportar' );
	?>
	<div class="wrap cm-admin">
		<header class="cm-admin__head">
			<div><h1>Solicitudes</h1><p>Mensajes, PQRSF, postulaciones y cotizaciones recibidas desde el sitio web.</p></div>
			<a class="button button-primary cm-admin__ver" href="<?php echo esc_url( $csv ); ?>">Descargar en Excel (CSV)</a>
		</header>
		<?php if ( isset( $_GET['cm_borrada'] ) ) : ?><div class="notice notice-success is-dismissible"><p>Solicitud eliminada.</p></div><?php endif; ?>
		<ul class="cm-resumen">
			<li><a href="<?php echo esc_url( $base ); ?>" class="<?php echo $f['tipo'] ? '' : 'is-active'; ?>">Todas</a></li>
			<?php foreach ( $tipos as $k => $t ) : ?>
				<li><a href="<?php echo esc_url( add_query_arg( 'tipo', $k, $base ) ); ?>" class="<?php echo $f['tipo'] === $k ? 'is-active' : ''; ?>"><?php echo esc_html( $t['titulo'] ); ?></a></li>
			<?php endforeach; ?>
		</ul>
		<form class="cm-filtros" method="get">
			<input type="hidden" name="page" value="cm-solicitudes">
			<?php if ( $f['tipo'] ) : ?><input type="hidden" name="tipo" value="<?php echo esc_attr( $f['tipo'] ); ?>"><?php endif; ?>
			<label>Buscar<input type="search" name="s" value="<?php echo esc_attr( $f['s'] ); ?>" placeholder="Radicado, nombre, texto…"></label>
			<label>Estado<select name="estado"><option value="">Todos</option><?php foreach ( cm_estados() as $e ) { echo '<option ' . selected( $f['estado'], $e, false ) . '>' . esc_html( $e ) . '</option>'; } ?></select></label>
			<label>Desde<input type="date" name="desde" value="<?php echo esc_attr( $f['desde'] ); ?>"></label>
			<label>Hasta<input type="date" name="hasta" value="<?php echo esc_attr( $f['hasta'] ); ?>"></label>
			<button class="button">Filtrar</button>
			<?php if ( array_filter( $f ) ) : ?><a class="button-link" href="<?php echo esc_url( $base ); ?>">Limpiar filtros</a><?php endif; ?>
		</form>

		<table class="widefat striped cm-tabla">
			<thead><tr><th>Radicado</th><th>Tipo</th><th>Nombre</th><th>Contacto</th><th>Fecha</th><th>Estado</th><th></th></tr></thead>
			<tbody>
			<?php if ( ! $q->have_posts() ) : ?>
				<tr><td colspan="7" class="cm-vacio">No hay solicitudes con estos filtros.</td></tr>
			<?php endif; ?>
			<?php while ( $q->have_posts() ) : $q->the_post();
				$id    = get_the_ID();
				$tipo  = get_post_meta( $id, '_cm_tipo', true );
				$datos = (array) get_post_meta( $id, '_cm_datos', true );
				$est   = get_post_meta( $id, '_cm_estado', true ) ? get_post_meta( $id, '_cm_estado', true ) : 'Recibida';
				$ver   = add_query_arg( 'ver', $id, $base );
				?>
				<tr>
					<td><a class="cm-rad" href="<?php echo esc_url( $ver ); ?>"><?php echo esc_html( get_post_meta( $id, '_cm_radicado', true ) ); ?></a></td>
					<td><span class="cm-pill cm-pill--<?php echo esc_attr( $tipo ); ?>"><?php echo esc_html( isset( $tipos[ $tipo ] ) ? $tipos[ $tipo ]['titulo'] : $tipo ); ?></span><?php echo ! empty( $datos['Tipo de solicitud'] ) ? '<small>' . esc_html( $datos['Tipo de solicitud'] ) . '</small>' : ''; ?></td>
					<td><?php echo esc_html( isset( $datos['Nombre'] ) ? $datos['Nombre'] : '' ); ?></td>
					<td><?php echo esc_html( isset( $datos['Teléfono'] ) ? $datos['Teléfono'] : '' ); ?><br><small><?php echo esc_html( isset( $datos['Correo'] ) ? $datos['Correo'] : '' ); ?></small></td>
					<td><?php echo esc_html( get_the_date( 'Y-m-d H:i' ) ); ?></td>
					<td><span class="cm-estado cm-estado--<?php echo esc_attr( sanitize_title( $est ) ); ?>"><?php echo esc_html( $est ); ?></span></td>
					<td><a class="button button-small" href="<?php echo esc_url( $ver ); ?>">Ver</a></td>
				</tr>
			<?php endwhile; wp_reset_postdata(); ?>
			</tbody>
		</table>
		<?php
		if ( $q->max_num_pages > 1 ) {
			echo '<div class="tablenav"><div class="tablenav-pages">' . paginate_links( array( 'base' => add_query_arg( 'paged', '%#%' ), 'format' => '', 'current' => max( 1, $q->get( 'paged' ) ), 'total' => $q->max_num_pages ) ) . '</div></div>'; // phpcs:ignore
		}
		echo '<p class="cm-total">' . esc_html( $q->found_posts ) . ' solicitud(es).</p></div>';
}

function cm_solicitud_detalle( $id ) {
	$p = get_post( $id );
	if ( ! $p || 'cm_solicitud' !== $p->post_type ) {
		echo '<div class="wrap"><p>Solicitud no encontrada.</p></div>';
		return;
	}
	$tipos  = cm_form_tipos();
	$tipo   = get_post_meta( $id, '_cm_tipo', true );
	$datos  = get_post_meta( $id, '_cm_datos', true );
	$est    = get_post_meta( $id, '_cm_estado', true ) ? get_post_meta( $id, '_cm_estado', true ) : 'Recibida';
	$nota   = get_post_meta( $id, '_cm_nota', true );
	$sheets = get_post_meta( $id, '_cm_sheets', true );
	$base   = admin_url( 'admin.php?page=cm-solicitudes' );
	?>
	<div class="wrap cm-admin">
		<p><a href="<?php echo esc_url( $base ); ?>">← Volver a solicitudes</a></p>
		<?php if ( isset( $_GET['cm_guardado'] ) ) : ?><div class="notice notice-success is-dismissible"><p>Estado actualizado.</p></div><?php endif; ?>
		<header class="cm-admin__head">
			<div>
				<h1><?php echo esc_html( get_post_meta( $id, '_cm_radicado', true ) ); ?></h1>
				<p><?php echo esc_html( ( isset( $tipos[ $tipo ] ) ? $tipos[ $tipo ]['titulo'] : $tipo ) . ' · ' . get_the_date( 'j \d\e F \d\e Y, g:i a', $p ) ); ?></p>
			</div>
			<span class="cm-estado cm-estado--<?php echo esc_attr( sanitize_title( $est ) ); ?> cm-estado--lg"><?php echo esc_html( $est ); ?></span>
		</header>
		<div class="cm-detalle">
			<div class="cm-admin__card">
				<?php if ( is_array( $datos ) && $datos ) : ?>
					<dl class="cm-dl">
					<?php foreach ( $datos as $k => $v ) : ?>
						<dt><?php echo esc_html( $k ); ?></dt>
						<dd><?php echo 'Correo' === $k ? '<a href="mailto:' . esc_attr( $v ) . '">' . esc_html( $v ) . '</a>' : ( 'Teléfono' === $k ? '<a href="https://wa.me/57' . esc_attr( preg_replace( '/\D/', '', $v ) ) . '" target="_blank" rel="noopener">' . esc_html( $v ) . '</a>' : nl2br( esc_html( $v ) ) ); ?></dd>
					<?php endforeach; ?>
					</dl>
				<?php else : ?>
					<pre class="cm-pre"><?php echo esc_html( $p->post_content ); ?></pre>
				<?php endif; ?>
			</div>
			<aside class="cm-admin__card">
				<h2 class="cm-admin__h">Seguimiento</h2>
				<?php if ( current_user_can( 'cm_gestionar_solicitudes' ) ) : ?>
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
						<input type="hidden" name="action" value="cm_estado">
						<input type="hidden" name="id" value="<?php echo (int) $id; ?>">
						<?php wp_nonce_field( 'cm_estado_' . $id ); ?>
						<p><label>Estado<br><select name="estado"><?php foreach ( cm_estados() as $e ) { echo '<option ' . selected( $est, $e, false ) . '>' . esc_html( $e ) . '</option>'; } ?></select></label></p>
						<p><label>Nota interna<br><textarea name="nota" rows="4" class="widefat"><?php echo esc_textarea( $nota ); ?></textarea></label></p>
						<p><button class="button button-primary">Guardar seguimiento</button></p>
					</form>
					<hr>
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('¿Eliminar definitivamente esta solicitud? No se puede deshacer.');">
						<input type="hidden" name="action" value="cm_borrar_solicitud">
						<input type="hidden" name="id" value="<?php echo (int) $id; ?>">
						<?php wp_nonce_field( 'cm_borrar_' . $id ); ?>
						<button class="button-link-delete">Eliminar solicitud</button>
					</form>
				<?php else : ?>
					<p><?php echo $nota ? nl2br( esc_html( $nota ) ) : 'Sin notas.'; ?></p>
					<p class="description">Tu usuario es de solo consulta.</p>
				<?php endif; ?>
				<?php if ( $sheets ) : ?>
					<p class="cm-sheets-estado"><?php echo 'ok' === $sheets ? '✅ Copiada en Google Sheets' : '⚠️ No se copió en Google Sheets: ' . esc_html( $sheets ); ?></p>
				<?php endif; ?>
			</aside>
		</div>
	</div>
	<?php
}

add_action( 'admin_post_cm_estado', function () {
	$id = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0;
	if ( ! current_user_can( 'cm_gestionar_solicitudes' ) || ! check_admin_referer( 'cm_estado_' . $id ) ) {
		wp_die( 'Sin permiso.' );
	}
	$e = isset( $_POST['estado'] ) ? sanitize_text_field( wp_unslash( $_POST['estado'] ) ) : '';
	if ( in_array( $e, cm_estados(), true ) ) {
		update_post_meta( $id, '_cm_estado', $e );
	}
	update_post_meta( $id, '_cm_nota', isset( $_POST['nota'] ) ? sanitize_textarea_field( wp_unslash( $_POST['nota'] ) ) : '' );
	wp_safe_redirect( admin_url( 'admin.php?page=cm-solicitudes&ver=' . $id . '&cm_guardado=1' ) );
	exit;
} );

add_action( 'admin_post_cm_borrar_solicitud', function () {
	$id = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0;
	if ( ! current_user_can( 'cm_gestionar_solicitudes' ) || ! check_admin_referer( 'cm_borrar_' . $id ) ) {
		wp_die( 'Sin permiso.' );
	}
	if ( 'cm_solicitud' === get_post_type( $id ) ) {
		wp_delete_post( $id, true );
	}
	wp_safe_redirect( admin_url( 'admin.php?page=cm-solicitudes&cm_borrada=1' ) );
	exit;
} );

/* Exportar a CSV (se abre en Excel con tildes correctas). */
add_action( 'admin_post_cm_exportar', function () {
	if ( ! current_user_can( 'cm_ver_solicitudes' ) || ! check_admin_referer( 'cm_exportar' ) ) {
		wp_die( 'Sin permiso.' );
	}
	$q     = cm_solicitudes_query( array( 'posts_per_page' => -1, 'paged' => 1 ) );
	$tipos = cm_form_tipos();
	$filas = array();
	$cols  = array( 'Radicado', 'Formulario', 'Fecha', 'Estado' );
	foreach ( $q->posts as $p ) {
		$datos = (array) get_post_meta( $p->ID, '_cm_datos', true );
		$tipo  = get_post_meta( $p->ID, '_cm_tipo', true );
		$fila  = array(
			'Radicado'   => get_post_meta( $p->ID, '_cm_radicado', true ),
			'Formulario' => isset( $tipos[ $tipo ] ) ? $tipos[ $tipo ]['titulo'] : $tipo,
			'Fecha'      => get_the_date( 'Y-m-d H:i', $p ),
			'Estado'     => get_post_meta( $p->ID, '_cm_estado', true ) ? get_post_meta( $p->ID, '_cm_estado', true ) : 'Recibida',
		);
		foreach ( $datos as $k => $v ) {
			$fila[ $k ] = $v;
			if ( ! in_array( $k, $cols, true ) ) {
				$cols[] = $k;
			}
		}
		$filas[] = $fila;
	}
	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=solicitudes-cootransmosquera-' . wp_date( 'Y-m-d' ) . '.csv' );
	$out = fopen( 'php://output', 'w' );
	fwrite( $out, "\xEF\xBB\xBF" );
	fputcsv( $out, $cols, ';' );
	foreach ( $filas as $f ) {
		$linea = array();
		foreach ( $cols as $c ) {
			$v = isset( $f[ $c ] ) ? (string) $f[ $c ] : '';
			if ( preg_match( '/^[=+\-@]/', $v ) ) { // evita fórmulas inyectadas en Excel
				$v = "'" . $v;
			}
			$linea[] = $v;
		}
		fputcsv( $out, $linea, ';' );
	}
	fclose( $out );
	exit;
} );
