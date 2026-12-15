<?php
/**
 * Cabecera Cootransmosquera: franja institucional + barra principal fija con CTA de WhatsApp.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$d = cm_datos();
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="cm-skip" href="#content">Saltar al contenido</a>

<?php if ( function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'header' ) ) : ?>
	<!-- Cabecera diseñada con el Theme Builder de Elementor Pro / PRO Elements -->
<?php else : ?>
<div class="cm-topbar">
	<div class="cm-topbar__in">
		<p class="cm-topbar__inst"><?php echo cm_icon( 'shield' ); ?> <span>Vigilado Supertransporte</span><span class="cm-hide-xs"><span aria-hidden="true">·</span> NIT <?php echo esc_html( $d['nit'] ); ?></span><span><span aria-hidden="true">·</span> Desde 1994</span></p>
		<nav class="cm-topbar__links" aria-label="Enlaces rápidos">
			<a href="<?php echo esc_url( home_url( '/pqrs/' ) ); ?>">PQRSF</a>
			<a href="<?php echo esc_url( home_url( '/trabaja-con-nosotros/' ) ); ?>">Trabaja con nosotros</a>
			<a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">Noticias</a>
			<a class="cm-topbar__tel" href="<?php echo esc_attr( cm_tel_link( $d['tel1'] ) ); ?>"><?php echo cm_icon( 'phone' ); ?> <?php echo esc_html( $d['tel1'] ); ?></a>
		</nav>
	</div>
</div>

<header class="cm-header" data-cm-header>
	<div class="cm-header__in">
		<a class="cm-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?> — inicio"><?php echo cm_logo(); // phpcs:ignore ?></a>

		<nav class="cm-nav" id="cm-nav" aria-label="Menú principal" data-cm-nav>
			<?php
			wp_nav_menu( array(
				'theme_location' => 'cm-principal',
				'container'      => false,
				'menu_class'     => 'cm-nav__list',
				'depth'          => 2,
				'fallback_cb'    => 'cm_menu_fallback',
			) );
			?>
			<div class="cm-nav__mobile-extra">
				<a class="cm-btn cm-btn--primary cm-btn--block" href="<?php echo esc_url( cm_wa_link() ); ?>" target="_blank" rel="noopener"><?php echo cm_icon( 'whatsapp' ); ?> Pedir servicio por WhatsApp</a>
				<a class="cm-btn cm-btn--ghost-light cm-btn--block" href="<?php echo esc_attr( cm_tel_link( $d['tel1'] ) ); ?>"><?php echo cm_icon( 'phone' ); ?> Llamar al <?php echo esc_html( $d['tel1'] ); ?></a>
				<p><a href="<?php echo esc_url( home_url( '/pqrs/' ) ); ?>">PQRSF</a> · <a href="<?php echo esc_url( home_url( '/trabaja-con-nosotros/' ) ); ?>">Trabaja con nosotros</a> · <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">Noticias</a></p>
			</div>
		</nav>

		<div class="cm-header__cta">
			<a class="cm-btn cm-btn--primary cm-btn--sm cm-hide-sm" href="<?php echo esc_url( cm_wa_link() ); ?>" target="_blank" rel="noopener"><?php echo cm_icon( 'whatsapp' ); ?> Pedir servicio</a>
			<button class="cm-burger" type="button" aria-controls="cm-nav" aria-expanded="false" data-cm-burger>
				<span class="cm-burger__open"><?php echo cm_icon( 'menu' ); ?></span><span class="cm-burger__close"><?php echo cm_icon( 'close' ); ?></span>
				<span class="screen-reader-text">Abrir menú</span>
			</button>
		</div>
	</div>
</header>
<?php endif; ?>
<div id="content" class="cm-anchor" tabindex="-1"></div>
