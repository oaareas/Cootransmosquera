<?php
/**
 * Ficha de ruta.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
while ( have_posts() ) :
	the_post();
	$id   = get_the_ID();
	$tipo = cm_ruta_tipo( $id );
	list( $a, $b ) = cm_ruta_partes( get_the_title() );
	$campos = array(
		'users' => array( 'Capacidad', get_post_meta( $id, '_cm_capacidad', true ) ? get_post_meta( $id, '_cm_capacidad', true ) . ' pasajeros' : '' ),
		'route' => array( 'Operación', get_post_meta( $id, '_cm_frecuencia', true ) ),
		'clock' => array( 'Horario', get_post_meta( $id, '_cm_horario', true ) ),
		'file'  => array( 'Tarifa', get_post_meta( $id, '_cm_tarifa', true ) ),
	);
	$recorrido = array_filter( array_map( 'trim', explode( "\n", (string) get_post_meta( $id, '_cm_recorrido', true ) ) ) );
	$wa = cm_wa_link( 'Hola, quiero información de la ruta ' . get_the_title() . '.' );
	?>
	<main class="cm-single-ruta">
		<section class="cm-pagehero cm-pagehero--ruta">
			<div class="cm-pagehero__in">
				<nav class="cm-breadcrumb" aria-label="Ruta de navegación"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Inicio</a><span aria-hidden="true">/</span><a href="<?php echo esc_url( home_url( '/rutas/' ) ); ?>">Rutas</a><span aria-hidden="true">/</span><span aria-current="page"><?php the_title(); ?></span></nav>
				<div class="cm-letrero-xl">
					<span class="cm-ruta__tipo"><?php echo cm_ruta_icono( $tipo ? $tipo->slug : '' ); ?><?php echo esc_html( $tipo ? $tipo->name : 'Ruta' ); ?></span>
					<h1><?php echo esc_html( $a ); ?><?php if ( $b ) : ?> <span class="cm-ruta__flecha" aria-hidden="true">→</span> <span class="screen-reader-text">hacia</span> <?php echo esc_html( $b ); ?><?php endif; ?></h1>
				</div>
			</div>
		</section>

		<section class="cm-sec">
			<div class="cm-wrap cm-ruta-detalle">
				<div class="cm-ruta-detalle__info">
					<h2 class="cm-h3">Información de la ruta</h2>
					<dl class="cm-datos">
						<?php foreach ( $campos as $ico => $c ) : ?>
							<div><dt><?php echo cm_icon( $ico ); ?><?php echo esc_html( $c[0] ); ?></dt><dd><?php echo $c[1] ? esc_html( $c[1] ) : '<a href="' . esc_url( $wa ) . '" target="_blank" rel="noopener">Consúltalo por WhatsApp</a>'; ?></dd></div>
						<?php endforeach; ?>
					</dl>
					<?php if ( $recorrido ) : ?>
						<h2 class="cm-h3">Recorrido</h2>
						<ol class="cm-recorrido">
							<?php foreach ( $recorrido as $p ) : ?><li><?php echo esc_html( $p ); ?></li><?php endforeach; ?>
						</ol>
					<?php endif; ?>
					<?php if ( get_the_content() ) : ?><div class="cm-prose"><?php the_content(); ?></div><?php endif; ?>
				</div>
				<aside class="cm-ruta-detalle__aside">
					<div class="cm-card cm-card--green">
						<p class="cm-h3">¿Vas a tomar esta ruta?</p>
						<p>Escríbenos y te confirmamos horario, tarifa y el punto más cercano para abordar.</p>
						<a class="cm-btn cm-btn--primary cm-btn--block" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener"><?php echo cm_icon( 'whatsapp' ); ?> Preguntar por WhatsApp</a>
						<a class="cm-btn cm-btn--ghost-light cm-btn--block" href="<?php echo esc_attr( cm_tel_link( cm_datos()['tel1'] ) ); ?>"><?php echo cm_icon( 'phone' ); ?> <?php echo esc_html( cm_datos()['tel1'] ); ?></a>
					</div>
				</aside>
			</div>
		</section>

		<?php if ( $tipo ) : ?>
		<section class="cm-sec cm-sec--cream">
			<div class="cm-wrap">
				<h2 class="cm-h2">Otras rutas de <?php echo esc_html( strtolower( $tipo->name ) ); ?></h2>
				<?php echo do_shortcode( '[cm_rutas tipo="' . esc_attr( $tipo->slug ) . '" filtros="no" excluir="' . (int) $id . '"]' ); ?>
				<p><a class="cm-link" href="<?php echo esc_url( home_url( '/rutas/' ) ); ?>">Ver todas las rutas <?php echo cm_icon( 'arrow' ); ?></a></p>
			</div>
		</section>
		<?php endif; ?>
	</main>
	<?php
endwhile;
get_footer();
