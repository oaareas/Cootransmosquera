<?php
/**
 * Shortcodes para usar dentro de Elementor (widget "Shortcode").
 * Sustituyen funciones de Elementor Pro (Loop Grid, Posts) sin depender de él.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** [cm_rutas tipo="chanas" limite="4" filtros="si"] */
add_shortcode( 'cm_rutas', function ( $atts ) {
	if ( ! post_type_exists( 'cm_ruta' ) || ! function_exists( 'cm_ruta_card' ) ) {
		return '';
	}
	$a = shortcode_atts( array( 'tipo' => '', 'limite' => -1, 'filtros' => 'si', 'excluir' => 0 ), $atts );
	$args = array(
		'post_type'      => 'cm_ruta',
		'posts_per_page' => (int) $a['limite'],
		'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
		'no_found_rows'  => true,
		'post__not_in'   => $a['excluir'] ? array( (int) $a['excluir'] ) : array(),
	);
	if ( $a['tipo'] ) {
		$args['tax_query'] = array( array( 'taxonomy' => 'cm_servicio', 'field' => 'slug', 'terms' => sanitize_title( $a['tipo'] ) ) );
	}
	$q = new WP_Query( $args );
	if ( ! $q->have_posts() ) {
		return '<p class="cm-empty">Muy pronto publicaremos el detalle de nuestras rutas. Mientras tanto, <a href="' . esc_url( cm_wa_link( 'Hola, quiero información de rutas.' ) ) . '">pregúntanos por WhatsApp</a>.</p>';
	}
	ob_start();
	echo '<div class="cm-rutas" data-cm-rutas>';
	if ( 'si' === $a['filtros'] && ! $a['tipo'] ) {
		$terms = get_terms( array( 'taxonomy' => 'cm_servicio', 'hide_empty' => true, 'orderby' => 'term_order' ) );
		echo '<div class="cm-rutas__tools"><div class="cm-tabs" role="toolbar" aria-label="Filtrar rutas por tipo de servicio">';
		echo '<button type="button" class="cm-tab is-active" data-filtro="" aria-pressed="true">Todas</button>';
		if ( ! is_wp_error( $terms ) ) {
			foreach ( $terms as $t ) {
				echo '<button type="button" class="cm-tab" data-filtro="' . esc_attr( $t->slug ) . '" aria-pressed="false">' . cm_ruta_icono( $t->slug ) . esc_html( $t->name ) . '</button>';
			}
		}
		echo '</div><label class="cm-search">' . cm_icon( 'search' ) . '<span class="screen-reader-text">Buscar barrio o destino</span><input type="search" placeholder="Busca tu barrio o destino" data-buscar></label></div>';
	}
	echo '<div class="cm-rutas__grid">';
	while ( $q->have_posts() ) {
		$q->the_post();
		echo cm_ruta_card( get_post() ); // phpcs:ignore
	}
	echo '</div><p class="cm-empty" data-vacio hidden>No encontramos rutas con ese nombre. <a href="' . esc_url( cm_wa_link( 'Hola, ¿tienen ruta hacia…?' ) ) . '">Pregúntanos por WhatsApp</a>.</p></div>';
	wp_reset_postdata();
	return ob_get_clean();
} );

/** [cm_noticias cantidad="3"] — si no hay entradas, no imprime nada (la sección desaparece). */
add_shortcode( 'cm_noticias', function ( $atts ) {
	$a = shortcode_atts( array( 'cantidad' => 3 ), $atts );
	$q = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => (int) $a['cantidad'], 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
	if ( ! $q->have_posts() ) {
		return '';
	}
	$blog = get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/blog/' );
	ob_start();
	?>
	<section class="cm-news" aria-labelledby="cm-news-t">
		<div class="cm-news__head">
			<div><p class="cm-eyebrow">Noticias</p><h2 id="cm-news-t" class="cm-h2">Lo más reciente</h2></div>
			<a class="cm-link" href="<?php echo esc_url( $blog ); ?>">Ver todas las noticias <?php echo cm_icon( 'arrow' ); ?></a>
		</div>
		<div class="cm-news__grid">
			<?php while ( $q->have_posts() ) : $q->the_post(); ?>
				<article class="cm-news__item">
					<a href="<?php the_permalink(); ?>" class="cm-news__img"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'cm-card', array( 'loading' => 'lazy' ) ); } else { echo '<span class="cm-news__ph">' . cm_icon( 'bus' ) . '</span>'; } ?></a>
					<div class="cm-news__body">
						<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'j \d\e F, Y' ) ); ?></time>
						<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
					</div>
				</article>
			<?php endwhile; ?>
		</div>
	</section>
	<?php
	wp_reset_postdata();
	return ob_get_clean();
} );

/** [cm_contacto] — bloque de datos de contacto clicables. */
add_shortcode( 'cm_contacto', function () {
	$d = cm_datos();
	ob_start();
	?>
	<ul class="cm-contact">
		<li><span class="cm-contact__ico"><?php echo cm_icon( 'whatsapp' ); ?></span><div><small>WhatsApp y celular</small><a href="<?php echo esc_url( cm_wa_link() ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $d['cel1'] ); ?></a> · <a href="<?php echo esc_attr( cm_tel_link( $d['cel2'] ) ); ?>"><?php echo esc_html( $d['cel2'] ); ?></a></div></li>
		<li><span class="cm-contact__ico"><?php echo cm_icon( 'phone' ); ?></span><div><small>Teléfonos fijos</small><a href="<?php echo esc_attr( cm_tel_link( $d['tel1'] ) ); ?>"><?php echo esc_html( $d['tel1'] ); ?></a> · <a href="<?php echo esc_attr( cm_tel_link( $d['tel2'] ) ); ?>"><?php echo esc_html( $d['tel2'] ); ?></a></div></li>
		<li><span class="cm-contact__ico"><?php echo cm_icon( 'mail' ); ?></span><div><small>Correo</small><a href="mailto:<?php echo esc_attr( $d['email'] ); ?>"><?php echo esc_html( $d['email'] ); ?></a></div></li>
		<li><span class="cm-contact__ico"><?php echo cm_icon( 'pin' ); ?></span><div><small>Oficina</small><a href="https://www.google.com/maps/search/?api=1&amp;query=<?php echo rawurlencode( $d['direccion'] . ', ' . $d['ciudad'] . ', ' . $d['depto'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $d['direccion'] . ', ' . $d['ciudad'] . ' (' . $d['depto'] . ')' ); ?></a></div></li>
		<li><span class="cm-contact__ico"><?php echo cm_icon( 'clock' ); ?></span><div><small>Atención en oficina</small><span><?php echo esc_html( $d['horario'] ); ?></span></div></li>
	</ul>
	<?php
	return ob_get_clean();
} );

/** [cm_redes] */
add_shortcode( 'cm_redes', 'cm_redes_html' );
function cm_redes_html() {
	$out = '<ul class="cm-social">';
	$nombres = array( 'facebook' => 'Facebook', 'instagram' => 'Instagram', 'linkedin' => 'LinkedIn', 'youtube' => 'YouTube' );
	foreach ( cm_datos()['redes'] as $k => $u ) {
		$out .= '<li><a href="' . esc_url( $u ) . '" target="_blank" rel="noopener" aria-label="' . esc_attr( $nombres[ $k ] ) . '">' . cm_icon( $k ) . '</a></li>';
	}
	return $out . '</ul>';
}

/** [cm_app_badge] — botón de descarga en Google Play. */
add_shortcode( 'cm_app_badge', function () {
	$d   = cm_datos();
	$out = '<div class="cm-stores">';
	if ( $d['app_android'] ) {
		$out .= '<a class="cm-store" href="' . esc_url( $d['app_android'] ) . '" target="_blank" rel="noopener">' . cm_icon( 'play' ) . '<span><small>Disponible en</small>Google Play</span></a>';
	}
	if ( $d['app_ios'] ) {
		$out .= '<a class="cm-store" href="' . esc_url( $d['app_ios'] ) . '" target="_blank" rel="noopener">' . cm_icon( 'apple' ) . '<span><small>Descárgala en</small>App Store</span></a>';
	}
	return $out . '</div>';
} );
