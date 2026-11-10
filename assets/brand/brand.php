<?php
/**
 * DannoPeters.ca brand: header, spinner and scoped admin styles for this plugin's own pages.
 * Bundled copy; this plugin does not depend on any other plugin for it.
 */

defined( 'ABSPATH' ) || exit;

/** Admin page hook suffixes that get the brand (filled by gwb_brand_register()). */
function gwb_brand_pages( $add = null ) {
	static $pages = array();
	if ( null !== $add ) {
		$pages[] = $add;
	}
	return $pages;
}

/** Register a page hook suffix (the value add_*_page() returns) for the brand. */
function gwb_brand_register( $hook_suffix ) {
	if ( $hook_suffix ) {
		gwb_brand_pages( $hook_suffix );
	}
}

function gwb_brand_is_page() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	return $screen && in_array( $screen->id, gwb_brand_pages(), true );
}

add_filter(
	'admin_body_class',
	function ( $classes ) {
		return gwb_brand_is_page() ? $classes . ' dp-admin ' : $classes;
	}
);

add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		if ( in_array( $hook, gwb_brand_pages(), true ) ) {
			wp_enqueue_style( 'gwb-dp-brand', gwb_brand_url() . 'dp-brand.css', array(), gwb_brand_ver() );
		}
	}
);

function gwb_brand_url() {
	return plugin_dir_url( __FILE__ );
}

function gwb_brand_ver() {
	$file = __DIR__ . '/dp-brand.css';
	return file_exists( $file ) ? (string) filemtime( $file ) : '1';
}

/** The camera mark as inline SVG (decorative). */
function gwb_brand_svg() {
	static $svg = null;
	if ( null === $svg ) {
		$raw = (string) file_get_contents( __DIR__ . '/dp-icon.svg' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		$svg = str_replace(
			array( 'role="img" aria-label="Danno Peters"><title>Danno Peters</title>', "\n" ),
			array( 'aria-hidden="true" focusable="false">', '' ),
			$raw
		);
	}
	return $svg;
}

/** Branded page header: camera mark, plugin name, site name. */
function gwb_brand_header( $title ) {
	echo '<div class="dp-header"><span class="dp-mark">' . gwb_brand_svg() . '</span><h1 class="dp-title">' . esc_html( $title ) . '</h1><a class="dp-by" href="https://dannopeters.ca/" target="_blank" rel="noopener">DannoPeters.ca</a></div><hr class="wp-header-end">'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/** Gear spinner markup. Size is 16, 20, 32 or 48. */
function gwb_brand_spinner( $label = '', $size = 20, $attrs = '' ) {
	$size  = in_array( (int) $size, array( 16, 20, 32, 48 ), true ) ? (int) $size : 20;
	$label = '' === $label ? __( 'Loading', 'default' ) : $label;
	return '<span class="dp-spinner dp-spinner--' . $size . '" role="status"' . ( $attrs ? ' ' . $attrs : '' ) . '>' . gwb_brand_svg() . '<span class="dp-vh">' . esc_html( $label ) . '</span></span>';
}
