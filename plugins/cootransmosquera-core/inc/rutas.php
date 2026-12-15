<?php
/**
 * Rutas como contenido administrable: tipo de contenido "Ruta" + taxonomía "Tipo de servicio".
 * Cada ruta tiene su propia URL (adiós a los enlaces "#") y campos de horario, tarifa y recorrido.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function cm_registrar_rutas() {
	register_post_type( 'cm_ruta', array(
		'labels'       => array(
			'name'          => 'Rutas',
			'singular_name' => 'Ruta',
			'add_new_item'  => 'Añadir ruta',
			'edit_item'     => 'Editar ruta',
			'all_items'     => 'Todas las rutas',
			'menu_name'     => 'Rutas',
		),
		'public'       => true,
		'has_archive'  => false,
		'rewrite'      => array( 'slug' => 'ruta', 'with_front' => false ),
		'menu_icon'    => 'dashicons-location-alt',
		'menu_position'=> 21,
		'supports'     => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
		'show_in_rest' => true,
	) );

	register_taxonomy( 'cm_servicio', 'cm_ruta', array(
		'labels'            => array(
			'name'          => 'Tipos de servicio',
			'singular_name' => 'Tipo de servicio',
		),
		'hierarchical'      => true,
		'public'            => true,
		'show_admin_column' => true,
		'show_in_rest'      => true,
		'rewrite'           => array( 'slug' => 'servicio' ),
	) );
}
add_action( 'init', 'cm_registrar_rutas' );

function cm_ruta_campos() {
	return array(
		'_cm_capacidad'  => array( 'Capacidad (pasajeros)', 'number' ),
		'_cm_frecuencia' => array( 'Frecuencia / operación', 'text' ),
		'_cm_horario'    => array( 'Horario (ej.: 4:30 a. m. – 10:00 p. m.)', 'text' ),
		'_cm_tarifa'     => array( 'Tarifa (ej.: $2.800)', 'text' ),
		'_cm_recorrido'  => array( 'Recorrido / paradas principales (una por línea)', 'textarea' ),
	);
}

add_action( 'add_meta_boxes', function () {
	add_meta_box( 'cm_ruta_datos', 'Datos de la ruta', function ( $post ) {
		wp_nonce_field( 'cm_ruta_guardar', 'cm_ruta_nonce' );
		echo '<p style="color:#555">Lo que dejes vacío se muestra en la web como «Consúltalo por WhatsApp».</p><table class="form-table">';
		foreach ( cm_ruta_campos() as $k => $c ) {
			$v = get_post_meta( $post->ID, $k, true );
			echo '<tr><th><label for="' . esc_attr( $k ) . '">' . esc_html( $c[0] ) . '</label></th><td>';
			if ( 'textarea' === $c[1] ) {
				echo '<textarea class="large-text" rows="5" id="' . esc_attr( $k ) . '" name="' . esc_attr( $k ) . '">' . esc_textarea( $v ) . '</textarea>';
			} else {
				echo '<input class="regular-text" type="' . esc_attr( $c[1] ) . '" id="' . esc_attr( $k ) . '" name="' . esc_attr( $k ) . '" value="' . esc_attr( $v ) . '">';
			}
			echo '</td></tr>';
		}
		echo '</table>';
	}, 'cm_ruta', 'normal', 'high' );
} );

add_action( 'save_post_cm_ruta', function ( $post_id ) {
	if ( ! isset( $_POST['cm_ruta_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['cm_ruta_nonce'] ), 'cm_ruta_guardar' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( cm_ruta_campos() as $k => $c ) {
		if ( isset( $_POST[ $k ] ) ) {
			$v = 'textarea' === $c[1] ? sanitize_textarea_field( wp_unslash( $_POST[ $k ] ) ) : sanitize_text_field( wp_unslash( $_POST[ $k ] ) );
			update_post_meta( $post_id, $k, $v );
		}
	}
} );

/** Divide "Mosquera – Los Puentes" en origen y destino para el letrero. */
function cm_ruta_partes( $titulo ) {
	$p = preg_split( '/\s+[–-]\s+/u', $titulo, 2 );
	return array( trim( $p[0] ), isset( $p[1] ) ? trim( $p[1] ) : '' );
}

function cm_ruta_tipo( $post_id ) {
	$t = get_the_terms( $post_id, 'cm_servicio' );
	return ( $t && ! is_wp_error( $t ) ) ? $t[0] : null;
}

function cm_ruta_icono( $slug ) {
	$map = array( 'chanas' => 'van', 'microbuses' => 'bus', 'taxi' => 'car' );
	return cm_icon( isset( $map[ $slug ] ) ? $map[ $slug ] : 'route' );
}

/** Tarjeta-letrero de una ruta (usada en listados y en "otras rutas"). */
function cm_ruta_card( $post ) {
	$tipo = cm_ruta_tipo( $post->ID );
	$slug = $tipo ? $tipo->slug : '';
	list( $a, $b ) = cm_ruta_partes( get_the_title( $post ) );
	$cap = get_post_meta( $post->ID, '_cm_capacidad', true );
	$fre = get_post_meta( $post->ID, '_cm_frecuencia', true );
	ob_start();
	?>
	<article class="cm-ruta" data-tipo="<?php echo esc_attr( $slug ); ?>" data-texto="<?php echo esc_attr( strtolower( remove_accents( get_the_title( $post ) ) ) ); ?>">
		<a class="cm-ruta__link" href="<?php echo esc_url( get_permalink( $post ) ); ?>">
			<div class="cm-ruta__letrero">
				<span class="cm-ruta__tipo"><?php echo cm_ruta_icono( $slug ); ?><?php echo esc_html( $tipo ? $tipo->name : 'Ruta' ); ?></span>
				<h3 class="cm-ruta__nombre"><?php echo esc_html( $a ); ?><?php if ( $b ) : ?> <span class="cm-ruta__flecha" aria-hidden="true">→</span> <span class="screen-reader-text">hacia</span> <?php echo esc_html( $b ); ?><?php endif; ?></h3>
			</div>
			<ul class="cm-ruta__meta">
				<?php if ( $cap ) : ?><li><?php echo cm_icon( 'users' ); ?><?php echo esc_html( $cap ); ?> pasajeros</li><?php endif; ?>
				<?php if ( $fre ) : ?><li><?php echo cm_icon( 'clock' ); ?><?php echo esc_html( $fre ); ?></li><?php endif; ?>
			</ul>
			<span class="cm-ruta__cta">Ver detalle de la ruta <?php echo cm_icon( 'arrow' ); ?></span>
		</a>
	</article>
	<?php
	return ob_get_clean();
}
