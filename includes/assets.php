<?php
/**
 * Front-end asset loading tuned for render speed.
 *
 * - The stylesheet goes in <head> on pages that are known to hold a widget (a [git_widget] or [git_widget_repo]
 *   shortcode in the content, or a Beaver Builder module), so the widget never flashes unstyled or shifts the
 *   layout when a footer stylesheet arrives. Anywhere else (a text widget, a template call) it still loads the
 *   moment a widget is drawn, as before.
 * - The script is deferred and in the footer: it never blocks rendering.
 * - Pages with a widget preconnect to GitHub's avatar host, so profile and organisation pictures start sooner.
 *
 * @package GitWidget
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the stylesheet and script once (safe to call any number of times, from any hook).
 *
 * @return void
 */
function gw_register_assets() {
	if ( wp_style_is( 'git-widget', 'registered' ) ) {
		return;
	}
	wp_register_style( 'git-widget', GW_URL . 'assets/git-widget.css', array(), GW_VERSION );
	wp_register_script( 'git-widget', GW_URL . 'assets/git-widget.js', array(), GW_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
}

/**
 * Whether the current page is known, before it's drawn, to hold a widget.
 *
 * @return bool
 */
function gw_page_has_widget() {
	static $has = null;
	if ( null !== $has ) {
		return $has;
	}
	$has  = false;
	$post = is_singular() ? get_queried_object() : null;
	if ( $post instanceof WP_Post ) {
		$has = has_shortcode( $post->post_content, 'git_widget' ) || has_shortcode( $post->post_content, 'git_widget_repo' );
	}
	/**
	 * Filters whether the page holds a Git Widget, so its stylesheet loads in <head>. Return true from a theme for
	 * templates that always show one (a sidebar, a footer).
	 *
	 * @param bool $has Whether a widget was found in the content.
	 */
	$has = (bool) apply_filters( 'gw_page_has_widget', $has );
	return $has;
}

/**
 * Register the assets, and load the stylesheet early on pages with a widget (hooked to wp_enqueue_scripts).
 *
 * @return void
 */
function gw_enqueue_early() {
	gw_register_assets();
	if ( gw_page_has_widget() ) {
		wp_enqueue_style( 'git-widget' );
	}
}
add_action( 'wp_enqueue_scripts', 'gw_enqueue_early', 5 );

/**
 * Preconnect to GitHub's avatar host on pages whose widget is known by <head> time (hooked to wp_resource_hints).
 *
 * @param array  $urls Hint URLs.
 * @param string $type Hint type.
 * @return array
 */
function gw_resource_hints( $urls, $type ) {
	if ( 'preconnect' === $type && wp_style_is( 'git-widget', 'enqueued' ) ) {
		$urls[] = 'https://avatars.githubusercontent.com';
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'gw_resource_hints', 10, 2 );
