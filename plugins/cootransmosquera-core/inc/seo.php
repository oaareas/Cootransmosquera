<?php
/**
 * SEO local básico. Si más adelante se instala Rank Math o Yoast, este bloque se desactiva solo.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function cm_hay_plugin_seo() {
	return defined( 'RANK_MATH_VERSION' ) || defined( 'WPSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' );
}

add_action( 'after_setup_theme', function () {
	remove_action( 'wp_head', 'hello_elementor_add_description_meta_tag' );
}, 30 );

function cm_meta_desc() {
	if ( is_singular() ) {
		$m = get_post_meta( get_queried_object_id(), '_cm_desc', true );
		if ( $m ) {
			return $m;
		}
		if ( is_singular( 'cm_ruta' ) ) {
			$t = cm_ruta_tipo( get_queried_object_id() );
			return sprintf( 'Ruta %s de Cootransmosquera en Mosquera, Cundinamarca: frecuencia, capacidad, horario y tarifa. Pide información por WhatsApp.', get_the_title() . ( $t ? ' (' . $t->name . ')' : '' ) );
		}
		$ex = get_the_excerpt( get_queried_object_id() );
		if ( $ex ) {
			return wp_strip_all_tags( $ex );
		}
	}
	return 'Cootransmosquera Ltda.: transporte público de pasajeros en Mosquera, Cundinamarca, desde 1994. Chanas, microbuses y taxi especial. Pide tu servicio por WhatsApp.';
}

function cm_canonical_url() {
	if ( is_singular() ) {
		return get_permalink();
	}
	if ( is_home() && get_option( 'page_for_posts' ) ) {
		return get_permalink( get_option( 'page_for_posts' ) );
	}
	if ( is_tax() || is_category() || is_tag() ) {
		$link = get_term_link( get_queried_object() );
		if ( ! is_wp_error( $link ) ) {
			return $link;
		}
	}
	return home_url( '/' );
}

add_action( 'wp_head', function () {
	if ( cm_hay_plugin_seo() ) {
		return;
	}
	$desc  = cm_meta_desc();
	$title = wp_get_document_title();
	$url   = cm_canonical_url();
	$img   = has_post_thumbnail() && is_singular() ? get_the_post_thumbnail_url( null, 'large' ) : get_option( 'cm_og_image' );
	echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
	echo '<meta property="og:type" content="website"><meta property="og:locale" content="es_CO">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '"><meta property="og:description" content="' . esc_attr( $desc ) . '"><meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
	if ( $img ) {
		echo '<meta property="og:image" content="' . esc_url( $img ) . '"><meta name="twitter:card" content="summary_large_image">' . "\n";
	}
}, 2 );

/* Datos estructurados: la empresa en todas las páginas; la ruta en su ficha. */
add_action( 'wp_head', function () {
	if ( cm_hay_plugin_seo() ) {
		return;
	}
	$d = cm_datos();
	$logo_id = (int) get_theme_mod( 'custom_logo' );
	$org = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'LocalBusiness',
		'@id'         => home_url( '/#empresa' ),
		'additionalType' => 'https://schema.org/TaxiService',
		'name'        => $d['nombre'],
		'description' => 'Cooperativa de transporte público de pasajeros en Mosquera, Cundinamarca: chanas, microbuses y taxi especial individual.',
		'url'         => home_url( '/' ),
		'taxID'       => $d['nit'],
		'foundingDate'=> $d['fundacion'],
		'telephone'   => '+57 ' . $d['tel1'],
		'email'       => $d['email'],
		'address'     => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => $d['direccion'],
			'addressLocality' => $d['ciudad'],
			'addressRegion'   => $d['depto'],
			'addressCountry'  => 'CO',
		),
		'areaServed'  => 'Mosquera, Cundinamarca',
		'openingHoursSpecification' => array(
			array( '@type' => 'OpeningHoursSpecification', 'dayOfWeek' => array( 'Monday', 'Wednesday', 'Friday' ), 'opens' => '08:00', 'closes' => '12:00' ),
			array( '@type' => 'OpeningHoursSpecification', 'dayOfWeek' => array( 'Monday', 'Wednesday', 'Friday' ), 'opens' => '13:00', 'closes' => '17:00' ),
		),
		'sameAs'      => array_values( $d['redes'] ),
	);
	if ( $logo_id ) {
		$org['logo']  = wp_get_attachment_image_url( $logo_id, 'full' );
		$org['image'] = $org['logo'];
	}
	echo '<script type="application/ld+json">' . wp_json_encode( $org, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";

	if ( is_singular( 'cm_ruta' ) ) {
		$id   = get_queried_object_id();
		list( $a, $b ) = cm_ruta_partes( get_the_title( $id ) );
		$ruta = array(
			'@context' => 'https://schema.org',
			'@type'    => 'BusTrip',
			'name'     => get_the_title( $id ),
			'provider' => array( '@id' => home_url( '/#empresa' ) ),
			'departureBusStop' => array( '@type' => 'BusStop', 'name' => $a ),
		);
		if ( $b ) {
			$ruta['arrivalBusStop'] = array( '@type' => 'BusStop', 'name' => $b );
		}
		echo '<script type="application/ld+json">' . wp_json_encode( $ruta, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
	}
}, 20 );
