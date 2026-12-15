<?php
/**
 * Pie Cootransmosquera + botón flotante de WhatsApp + barra de acción en móvil.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$d = cm_datos();
$sello = (int) get_option( 'cm_img_supertransporte' );
$cun   = (int) get_option( 'cm_img_cun' );
?>
<?php if ( function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'footer' ) ) : ?>
	<!-- Pie diseñado con el Theme Builder de Elementor Pro / PRO Elements -->
<?php else : ?>
<footer class="cm-footer">
	<div class="cm-footer__cta">
		<div class="cm-footer__cta-in">
			<div>
				<p class="cm-eyebrow cm-eyebrow--yellow">Viaja tranquilo, llega a tiempo</p>
				<p class="cm-footer__cta-title">¿Para dónde vas hoy?</p>
			</div>
			<div class="cm-footer__cta-btns">
				<a class="cm-btn cm-btn--primary" href="<?php echo esc_url( cm_wa_link() ); ?>" target="_blank" rel="noopener"><?php echo cm_icon( 'whatsapp' ); ?> Pedir por WhatsApp</a>
				<a class="cm-btn cm-btn--ghost-light" href="<?php echo esc_attr( cm_tel_link( $d['tel1'] ) ); ?>"><?php echo cm_icon( 'phone' ); ?> <?php echo esc_html( $d['tel1'] ); ?></a>
			</div>
		</div>
	</div>

	<div class="cm-footer__main">
		<div class="cm-footer__brand">
			<a class="cm-logo cm-logo--neg" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Inicio"><?php echo cm_logo( 'negativo' ); // phpcs:ignore ?></a>
			<p><?php echo esc_html( cm_opt( 'pie_texto' ) ); ?></p>
			<?php echo cm_redes_html(); // phpcs:ignore ?>
		</div>

		<div class="cm-footer__col">
			<p class="cm-footer__title">Contacto</p>
			<ul class="cm-footer__list">
				<li><a href="<?php echo esc_url( cm_wa_link() ); ?>" target="_blank" rel="noopener"><?php echo cm_icon( 'whatsapp' ); ?> <?php echo esc_html( $d['cel1'] ); ?></a></li>
				<li><a href="<?php echo esc_attr( cm_tel_link( $d['cel2'] ) ); ?>"><?php echo cm_icon( 'phone2' ); ?> <?php echo esc_html( $d['cel2'] ); ?></a></li>
				<li><a href="<?php echo esc_attr( cm_tel_link( $d['tel1'] ) ); ?>"><?php echo cm_icon( 'phone' ); ?> <?php echo esc_html( $d['tel1'] . ' · ' . $d['tel2'] ); ?></a></li>
				<li><a href="mailto:<?php echo esc_attr( $d['email'] ); ?>"><?php echo cm_icon( 'mail' ); ?> <?php echo esc_html( $d['email'] ); ?></a></li>
				<li><span><?php echo cm_icon( 'pin' ); ?> <?php echo esc_html( $d['direccion'] . ', ' . $d['ciudad'] . ' (' . $d['depto'] . ')' ); ?></span></li>
			</ul>
		</div>

		<div class="cm-footer__col">
			<p class="cm-footer__title">Nuestra empresa</p>
			<?php
			wp_nav_menu( array(
				'theme_location' => 'cm-empresa',
				'container'      => false,
				'menu_class'     => 'cm-footer__list',
				'depth'          => 1,
				'fallback_cb'    => 'cm_menu_fallback',
			) );
			?>
		</div>

		<div class="cm-footer__col">
			<p class="cm-footer__title">Atención en oficina</p>
			<p class="cm-footer__hours"><?php echo cm_icon( 'clock' ); ?> <span><?php echo esc_html( cm_opt( 'horario_dias' ) ); ?><br><?php echo esc_html( cm_opt( 'horario_horas' ) ); ?><?php if ( cm_opt( 'horario_nota' ) ) : ?><br><small><?php echo esc_html( cm_opt( 'horario_nota' ) ); ?></small><?php endif; ?></span></p>
			<p class="cm-footer__note"><?php echo esc_html( cm_opt( 'operacion' ) ); ?></p>
			<div class="cm-footer__seals">
				<?php if ( $sello ) : ?>
					<figure class="cm-seal"><?php echo wp_get_attachment_image( $sello, 'medium', false, array( 'loading' => 'lazy', 'alt' => 'Vigilado por la Superintendencia de Transporte' ) ); ?></figure>
				<?php else : ?>
					<p class="cm-seal-text"><?php echo cm_icon( 'shield' ); ?> Vigilado Superintendencia de Transporte</p>
				<?php endif; ?>
				<?php if ( $cun ) : ?>
					<a class="cm-seal cm-seal--cun" href="https://cun.edu.co/" target="_blank" rel="noopener" title="Convenio con la CUN"><?php echo wp_get_attachment_image( $cun, 'medium', false, array( 'loading' => 'lazy', 'alt' => 'Convenio con la CUN' ) ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<div class="cm-footer__bottom">
		<p>© <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( $d['nombre'] ); ?> · NIT <?php echo esc_html( $d['nit'] ); ?></p>
		<?php
		wp_nav_menu( array(
			'theme_location' => 'cm-legal',
			'container'      => false,
			'menu_class'     => 'cm-footer__legal',
			'depth'          => 1,
			'fallback_cb'    => false,
		) );
		?>
	</div>
</footer>
<?php endif; ?>

<a class="cm-wa-float" href="<?php echo esc_url( cm_wa_link() ); ?>" target="_blank" rel="noopener" aria-label="Escríbenos por WhatsApp">
	<?php echo cm_icon( 'whatsapp' ); ?><span class="cm-wa-float__txt">¿Te ayudamos?</span>
</a>

<nav class="cm-mbar" aria-label="Acciones rápidas">
	<a href="<?php echo esc_attr( cm_tel_link( $d['tel1'] ) ); ?>"><?php echo cm_icon( 'phone' ); ?><span>Llamar</span></a>
	<a class="cm-mbar__main" href="<?php echo esc_url( cm_wa_link() ); ?>" target="_blank" rel="noopener"><?php echo cm_icon( 'whatsapp' ); ?><span>Pedir servicio</span></a>
	<a href="<?php echo esc_url( home_url( '/rutas/' ) ); ?>"><?php echo cm_icon( 'route' ); ?><span>Rutas</span></a>
</nav>

<?php wp_footer(); ?>
</body>
</html>
