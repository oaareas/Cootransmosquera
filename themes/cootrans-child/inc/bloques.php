<?php
/**
 * Bloques dinámicos: el diseño vive en el tema y el contenido sale del panel
 * «Cootransmosquera → Información del sitio». En Elementor se usan con el widget Shortcode.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function cm_checks_html( $items, $dark = false ) {
	if ( ! $items ) {
		return '';
	}
	return '<ul class="cm-checks' . ( $dark ? ' cm-checks--dark' : '' ) . '"><li>' . implode( '</li><li>', array_map( 'esc_html', $items ) ) . '</li></ul>';
}

function cm_parrafos( $txt ) {
	$ps = preg_split( "/\n\s*\n/", trim( (string) $txt ) );
	return '<p>' . implode( '</p><p>', array_map( function ( $p ) {
		return nl2br( esc_html( trim( $p ) ) );
	}, $ps ) ) . '</p>';
}

/** [cm_hero] — encabezado de la portada. */
add_shortcode( 'cm_hero', function () {
	$img = cm_img_id( 'hero_imagen', 'bus' );
	ob_start();
	?>
	<div class="cm-hero-b">
		<div class="cm-hero-b__txt">
			<p class="cm-eyebrow cm-eyebrow--yellow"><?php echo esc_html( cm_opt( 'hero_eyebrow' ) ); ?></p>
			<h1 class="cm-hero-b__h1"><?php echo esc_html( cm_opt( 'hero_titulo' ) ); ?> <span><?php echo esc_html( cm_opt( 'hero_resaltado' ) ); ?></span></h1>
			<p class="cm-hero-b__lead"><?php echo esc_html( cm_opt( 'hero_texto' ) ); ?></p>
			<div class="cm-hero-b__btns">
				<a class="cm-btn cm-btn--primary" href="<?php echo esc_url( cm_wa_link() ); ?>" target="_blank" rel="noopener"><?php echo cm_icon( 'whatsapp' ); ?> <?php echo esc_html( cm_opt( 'hero_boton1' ) ); ?></a>
				<a class="cm-btn cm-btn--ghost-light" href="<?php echo esc_url( home_url( '/rutas/' ) ); ?>"><?php echo cm_icon( 'route' ); ?> <?php echo esc_html( cm_opt( 'hero_boton2' ) ); ?></a>
			</div>
			<?php echo cm_checks_html( cm_lineas( 'hero_checks' ) ); // phpcs:ignore ?>
		</div>
		<div class="cm-hero-b__media">
			<?php if ( $img ) {
				echo wp_get_attachment_image( $img, 'full', false, array( 'loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'async', 'sizes' => '(max-width: 1024px) 90vw, 560px' ) );
			} ?>
		</div>
	</div>
	<?php
	return ob_get_clean();
} );

/** [cm_cifras oscuro="si"] */
add_shortcode( 'cm_cifras', function ( $atts ) {
	$a  = shortcode_atts( array( 'oscuro' => 'si', 'cantidad' => 4 ), $atts );
	$out = '<div class="cm-cifras' . ( 'si' === $a['oscuro'] ? ' cm-cifras--dark' : '' ) . '">';
	for ( $i = 1; $i <= (int) $a['cantidad']; $i++ ) {
		$n = cm_opt( "cifra{$i}_n" );
		if ( '' === $n ) {
			continue;
		}
		$out .= '<div class="cm-cifra"><p class="cm-cifra__n">' . esc_html( $n ) . '</p><h3 class="cm-cifra__t">' . esc_html( cm_opt( "cifra{$i}_t" ) ) . '</h3><p class="cm-cifra__d">' . esc_html( cm_opt( "cifra{$i}_d" ) ) . '</p></div>';
	}
	return $out . '</div>';
} );

/** [cm_servicios] — tres tarjetas de la portada. */
add_shortcode( 'cm_servicios', function () {
	$srv = array( 'chanas' => 'chanas', 'micro' => 'micro', 'taxi' => 'taxi' );
	$out = '<div class="cm-servicios">';
	foreach ( $srv as $k => $img_def ) {
		$img  = cm_img_id( "srv_{$k}_imagen", $img_def );
		$link = cm_opt( "srv_{$k}_enlace" );
		$wa   = '' === trim( $link ) || 'whatsapp' === strtolower( trim( $link ) );
		$out .= '<article class="cm-svc-b">';
		$out .= '<div class="cm-svc-b__img">' . ( $img ? wp_get_attachment_image( $img, 'cm-card', false, array( 'loading' => 'lazy' ) ) : '' ) . '</div>';
		$out .= '<div class="cm-svc-b__body"><span class="cm-tag-b">' . esc_html( cm_opt( "srv_{$k}_tag" ) ) . '</span>';
		$out .= '<h3 class="cm-h3">' . esc_html( cm_opt( "srv_{$k}_titulo" ) ) . '</h3>';
		$out .= '<p>' . esc_html( cm_opt( "srv_{$k}_texto" ) ) . '</p>';
		$out .= '<a class="cm-btn cm-btn--green" href="' . esc_url( cm_enlace( $link ) ) . '"' . ( $wa ? ' target="_blank" rel="noopener"' : '' ) . '>' . cm_icon( $wa ? 'whatsapp' : 'arrow' ) . ' ' . esc_html( cm_opt( "srv_{$k}_boton" ) ) . '</a>';
		$out .= '</div></article>';
	}
	return $out . '</div>';
} );

/** [cm_historia] — Nosotros: texto + foto. */
add_shortcode( 'cm_historia', function () {
	$img = cm_img_id( 'historia_imagen', 'micro' );
	return '<div class="cm-historia"><div class="cm-historia__txt"><p class="cm-eyebrow">Nuestra historia</p><h2 class="cm-h2">' . esc_html( cm_opt( 'historia_titulo' ) ) . '</h2><div class="cm-historia__p">' . cm_parrafos( cm_opt( 'historia_texto' ) ) . '</div></div>'
		. '<div class="cm-historia__img">' . ( $img ? wp_get_attachment_image( $img, 'large', false, array( 'loading' => 'lazy' ) ) : '' ) . '</div></div>';
} );

/** [cm_mision_vision] */
add_shortcode( 'cm_mision_vision', function () {
	return '<div class="cm-mv">'
		. '<div class="cm-card"><p class="cm-eyebrow">Misión</p><h3 class="cm-h3">Lo que hacemos</h3><p>' . esc_html( cm_opt( 'mision' ) ) . '</p></div>'
		. '<div class="cm-card cm-card--green"><p class="cm-eyebrow cm-eyebrow--yellow">Visión</p><h3 class="cm-h3">Hacia dónde vamos</h3><p>' . esc_html( cm_opt( 'vision' ) ) . '</p></div>'
		. '</div>';
} );

/** [cm_valores] — «Valor | descripción» por línea. */
add_shortcode( 'cm_valores', function () {
	$out = '<div class="cm-valores">';
	foreach ( cm_lineas( 'valores' ) as $l ) {
		$p = array_map( 'trim', explode( '|', $l, 2 ) );
		$out .= '<div class="cm-valor"><h3>' . esc_html( $p[0] ) . '</h3>' . ( ! empty( $p[1] ) ? '<p>' . esc_html( $p[1] ) . '</p>' : '' ) . '</div>';
	}
	return $out . '</div>';
} );

/** [cm_lista campo="empleo_requisitos"] — lista con viñetas de verificación. */
add_shortcode( 'cm_lista', function ( $atts ) {
	$a = shortcode_atts( array( 'campo' => '', 'oscuro' => 'no' ), $atts );
	$permitidos = array( 'empleo_requisitos', 'empleo_beneficios', 'hero_checks' );
	if ( ! in_array( $a['campo'], $permitidos, true ) ) {
		return '';
	}
	return cm_checks_html( cm_lineas( $a['campo'] ), 'si' !== $a['oscuro'] );
} );

/** [cm_dato campo="tel1"] — un dato suelto de la empresa dentro de cualquier texto. */
add_shortcode( 'cm_dato', function ( $atts ) {
	$a = shortcode_atts( array( 'campo' => '' ), $atts );
	$permitidos = array( 'nombre', 'nit', 'direccion', 'ciudad', 'tel1', 'tel2', 'cel1', 'cel2', 'email', 'horario_dias', 'horario_horas' );
	return in_array( $a['campo'], $permitidos, true ) ? esc_html( cm_opt( $a['campo'] ) ) : '';
} );
