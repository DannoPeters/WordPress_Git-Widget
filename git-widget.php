<?php
/**
 * Plugin Name: Git Widget
 * Plugin URI:  https://github.com/DannoPeters/WordPress_Git-Widget
 * Description: Embed your GitHub profile, contribution calendar, activity charts, achievements and organisations anywhere on your site. Works as a Beaver Builder module or the [git_widget] shortcode.
 * Version:     0.9.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author:      Danno Peters
 * License:     GPL-3.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain: git-widget
 * Update URI:              https://github.com/DannoPeters/WordPress_Git-Widget
 * Instant Update Branch:   feature/instant-updates
 * Instant Update Artifact: git-widget-
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Plugin version, used to version assets. */
define( 'GW_VERSION', '0.9.0' );
/** This plugin's main file, for activation and deactivation hooks. */
define( 'GW_FILE', __FILE__ );
/** Absolute path to this plugin's folder, with a trailing slash. */
define( 'GW_DIR', plugin_dir_path( __FILE__ ) );
/** URL of this plugin's folder, with a trailing slash. */
define( 'GW_URL', plugin_dir_url( __FILE__ ) );

require_once GW_DIR . 'assets/brand/brand.php';
require_once GW_DIR . 'includes/settings.php';
require_once GW_DIR . 'includes/github.php';
require_once GW_DIR . 'includes/preload.php';
require_once GW_DIR . 'includes/assets.php';
require_once GW_DIR . 'includes/seo.php';
require_once GW_DIR . 'includes/render.php';
require_once GW_DIR . 'includes/shortcode.php';
require_once GW_DIR . 'includes/beaver-builder.php';
