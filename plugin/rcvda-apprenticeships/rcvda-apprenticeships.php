<?php
/**
 * Plugin Name:       RCVDA Apprenticeships
 * Description:       Living dashboard of the current apprenticeship picture across the five Tees Valley authorities (2020/21 onward), via the [rcvda_apprenticeships] shortcode. KPI tiles and hand-built SVG panels — starts, achievements and participation by level, age and sex; per-head rates; ethnicity and sector subject area; a GSS-keyed choropleth; and England/North East context (levy split, provider type, achievement rate, vacancies) — read live from the public open-data repo over the jsDelivr CDN, with automatic fallback to a bundled copy. Data lives in rcvda/tees-valley-apprenticeships.
 * Version:           0.1.0
 * Author:            RCVDA
 * License:           MIT
 * Text Domain:       rcvda-apprenticeships
 * GitHub Plugin URI: rcvda/rcvda-apprenticeships
 * Primary Branch:    main
 * Release Asset:     true
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'RCVDA_AP_VER', '0.1.0' );
define( 'RCVDA_AP_URL', plugin_dir_url( __FILE__ ) );
define( 'RCVDA_AP_DIR', plugin_dir_path( __FILE__ ) );

function rcvda_ap_default_ref() {
	return apply_filters( 'rcvda_ap_ref', 'main' );
}

function rcvda_ap_datasets() {
	$datasets = array(
		'tees-valley' => array(
			'repo'  => 'rcvda/tees-valley-apprenticeships',
			'data'  => 'data/apprenticeships-data.json',
			'geo'   => 'data/geo/tv-boroughs.geojson',
			'label' => 'Tees Valley',
		),
	);
	return apply_filters( 'rcvda_ap_datasets', $datasets );
}

function rcvda_ap_cdn_url( $repo, $path, $ref = '' ) {
	$ref = $ref ? $ref : rcvda_ap_default_ref();
	return sprintf( 'https://cdn.jsdelivr.net/gh/%s@%s/%s', $repo, rawurlencode( $ref ), ltrim( $path, '/' ) );
}

function rcvda_ap_register_assets() {
	wp_register_style( 'rcvda-ap', RCVDA_AP_URL . 'assets/css/ap.css', array(), RCVDA_AP_VER );
	wp_register_script( 'rcvda-ap', RCVDA_AP_URL . 'assets/js/ap.js', array(), RCVDA_AP_VER, true );
}
add_action( 'init', 'rcvda_ap_register_assets' );

/**
 * [rcvda_apprenticeships data="tees-valley" source="live" ref="" title="" since="2020/21"]
 *
 * since — earliest academic year to show (default 2020/21, the post-covid window).
 */
function rcvda_ap_shortcode( $atts ) {
	$atts = shortcode_atts(
		array( 'data' => 'tees-valley', 'source' => 'live', 'ref' => '', 'title' => '', 'since' => '2020/21' ),
		$atts,
		'rcvda_apprenticeships'
	);

	wp_enqueue_style( 'rcvda-ap' );
	wp_enqueue_script( 'rcvda-ap' );

	$datasets = rcvda_ap_datasets();
	$data     = trim( $atts['data'] );
	$set      = isset( $datasets[ $data ] ) ? $datasets[ $data ] : null;
	$source   = ( 'bundled' === strtolower( $atts['source'] ) ) ? 'bundled' : 'live';

	$bundled_data = RCVDA_AP_URL . 'assets/data/apprenticeships-data.json';
	$bundled_geo  = RCVDA_AP_URL . 'assets/data/geo/tv-boroughs.geojson';

	if ( $set && 'live' === $source ) {
		$src  = rcvda_ap_cdn_url( $set['repo'], $set['data'], $atts['ref'] );
		$fb   = $bundled_data;
		$gsrc = rcvda_ap_cdn_url( $set['repo'], $set['geo'], $atts['ref'] );
		$gfb  = $bundled_geo;
	} else {
		$src = $bundled_data; $fb = '';
		$gsrc = $bundled_geo; $gfb = '';
	}

	$title = trim( $atts['title'] );
	if ( 'none' === strtolower( $title ) ) { $title = ''; }
	$since = trim( $atts['since'] );

	static $n = 0; $n++;
	$id = 'rcvda-ap-' . $n;

	return sprintf(
		'<div class="rcvda-ap" id="%s" data-src="%s" data-fallback="%s" data-geo="%s" data-geo-fallback="%s" data-title="%s" data-since="%s"></div>',
		esc_attr( $id ), esc_url( $src ), esc_url( $fb ), esc_url( $gsrc ), esc_url( $gfb ),
		esc_attr( $title ), esc_attr( $since )
	);
}
add_shortcode( 'rcvda_apprenticeships', 'rcvda_ap_shortcode' );
