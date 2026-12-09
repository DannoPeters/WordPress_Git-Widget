<?php
/**
 * Settings > Git Widget: default GitHub username, optional token and cache time.
 *
 * @package GitWidget
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Name of the option that stores the plugin settings. */
const GW_OPTION = 'gw_settings';

/**
 * Saved settings merged with defaults.
 *
 * @return array username, token, cache_hours.
 */
/**
 * The update-frequency choices for the settings menu. Everything from 24 hours up is always available; Git
 * Widget Pro adds the shorter intervals.
 *
 * @return array Minutes => label.
 */
function gw_update_frequency_options() {
	$opts = array(
		1440  => __( 'Once a day', 'git-widget' ),
		2880  => __( 'Every 2 days', 'git-widget' ),
		10080 => __( 'Once a week', 'git-widget' ),
		43200 => __( 'Once a month', 'git-widget' ),
	);
	if ( function_exists( 'gw_is_pro' ) && gw_is_pro() ) {
		$opts = array(
			5   => __( 'Every 5 minutes', 'git-widget' ),
			15  => __( 'Every 15 minutes', 'git-widget' ),
			30  => __( 'Every 30 minutes', 'git-widget' ),
			60  => __( 'Every hour', 'git-widget' ),
			360 => __( 'Every 6 hours', 'git-widget' ),
			720 => __( 'Every 12 hours', 'git-widget' ),
		) + $opts;
	}
	return $opts;
}

function gw_settings() {
	return wp_parse_args(
		get_option( GW_OPTION, array() ),
		array(
			'username'       => '',
			'token'          => '',
			'cache_hours'    => 6,
			'update_minutes' => 1440,
			'schema'         => 1, // Structured data (schema.org JSON-LD) for search engines.
			'analytics'      => 1, // Send widget events to the site's own Google Analytics or Tag Manager, if any.
		)
	);
}

/**
 * The saved site style merged with the built-in look.
 *
 * @return array accent, theme, layout, types_style.
 */
function gw_site_style_admin() {
	return wp_parse_args(
		(array) get_option( 'gw_style', array() ),
		array( 'accent' => '', 'theme' => 'auto', 'layout' => 'stack', 'types_style' => 'axes' )
	);
}

/**
 * Register the settings page.
 *
 * @return void
 */
function gw_settings_menu() {
	gwb_brand_register( add_options_page( 'Git Widget', 'Git Widget', 'manage_options', 'git-widget', 'gw_settings_page' ) );
}
add_action( 'admin_menu', 'gw_settings_menu' );

/**
 * Draw the settings page.
 *
 * @return void
 */
function gw_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	wp_enqueue_style( 'wp-color-picker' );
	wp_enqueue_script( 'wp-color-picker' );
	$s      = gw_settings();
	$st     = gw_site_style_admin();
	$notice = get_transient( 'gw_notice' );
	delete_transient( 'gw_notice' );
	?>
	<div class="wrap">
		<?php gwb_brand_header( 'Git Widget' ); ?>
		<?php if ( $notice ) : ?>
			<div class="notice notice-<?php echo esc_attr( $notice[0] ); ?>"><p><?php echo esc_html( $notice[1] ); ?></p></div>
		<?php endif; ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php wp_nonce_field( 'gw_save' ); ?>
			<input type="hidden" name="action" value="gw_save">
			<input type="hidden" name="gw_section" value="main">
			<table class="form-table" role="presentation">
				<tr>
					<th><label for="gw-username">GitHub username</label></th>
					<td><input id="gw-username" name="username" type="text" class="regular-text" value="<?php echo esc_attr( $s['username'] ); ?>">
						<p class="description">Used by every widget unless a widget sets its own.</p></td>
				</tr>
				<tr>
					<th><label for="gw-token">GitHub token (optional)</label></th>
					<td><input id="gw-token" name="token" type="password" class="regular-text" autocomplete="new-password" data-lpignore="true" data-1p-ignore
						placeholder="<?php echo $s['token'] ? esc_attr__( 'Saved (leave blank to keep)', 'git-widget' ) : 'github_pat_…'; ?>">
						<p class="description">Needed for contribution type statistics and yearly charts. A fine-grained token with <strong>no permissions</strong> is enough: it only reads public data. Without one, the profile, organisations, calendar and achievements still work.</p></td>
				</tr>
				<tr>
					<th><label for="gw-frequency"><?php esc_html_e( 'Update frequency', 'git-widget' ); ?></label></th>
					<td><?php $gw_cur = gw_update_minutes(); $gw_opts = gw_update_frequency_options(); if ( ! isset( $gw_opts[ $gw_cur ] ) ) { $gw_opts[ $gw_cur ] = sprintf( __( 'Every %d minutes', 'git-widget' ), $gw_cur ); ksort( $gw_opts ); } ?>
						<select id="gw-frequency" name="update_minutes">
							<?php foreach ( $gw_opts as $gw_min => $gw_label ) : ?>
								<option value="<?php echo (int) $gw_min; ?>" <?php selected( $gw_cur, $gw_min ); ?>><?php echo esc_html( $gw_label ); ?></option>
							<?php endforeach; ?>
						</select>
						<p class="description"><?php esc_html_e( 'How often GitHub data is refreshed (and how often the preloader re-warms it). Free sites refresh at most once a day; Git Widget Pro allows down to every 5 minutes.', 'git-widget' ); ?></p></td>
				</tr>
				<tr>
					<th><?php esc_html_e( 'Search engines', 'git-widget' ); ?></th>
					<td><label><input type="checkbox" name="schema" value="1" <?php checked( ! empty( $s['schema'] ) ); ?>> <?php esc_html_e( 'Add structured data (schema.org) for the profile', 'git-widget' ); ?></label>
						<p class="description"><?php esc_html_e( 'Tells Google who the profile belongs to: name, picture, bio, employer, and that the GitHub, website and X accounts are the same person. Turn it off if your SEO plugin already describes you as the site\'s author.', 'git-widget' ); ?></p></td>
				</tr>
				<tr>
					<th><?php esc_html_e( 'Analytics', 'git-widget' ); ?></th>
					<td><label><input type="checkbox" name="analytics" value="1" <?php checked( ! empty( $s['analytics'] ) ); ?>> <?php esc_html_e( 'Send widget events to Google Analytics', 'git-widget' ); ?></label>
						<p class="description"><?php esc_html_e( 'Uses the Google Analytics (gtag.js) or Google Tag Manager already on your site; Git Widget never loads either itself. Events: gw_view (a widget scrolled into view), gw_click (a link in a widget, with the section it was in) and gw_year_select (a visitor chose a year). Your consent banner and Consent Mode still apply.', 'git-widget' ); ?></p></td>
				</tr>
			</table>
			<?php submit_button(); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'Site style', 'git-widget' ); ?></th>
					<td><p class="description"><?php esc_html_e( 'Used by any widget set to "Match the site style". Leave as-is to use the built-in look.', 'git-widget' ); ?></p></td>
				</tr>
				<tr>
					<th><label for="gw-accent"><?php esc_html_e( 'Accent colour', 'git-widget' ); ?></label></th>
					<td><input id="gw-accent" name="style_accent" type="text" class="regular-text gw-colour" value="<?php echo esc_attr( $st['accent'] ); ?>" placeholder="#2da44e"></td>
				</tr>
				<tr>
					<th><label for="gw-theme"><?php esc_html_e( 'Background', 'git-widget' ); ?></label></th>
					<td><select id="gw-theme" name="style_theme">
						<?php foreach ( array( 'auto' => __( 'Match the page', 'git-widget' ), 'light' => __( 'Light card', 'git-widget' ), 'dark' => __( 'Dark card', 'git-widget' ) ) as $v => $l ) : ?>
							<option value="<?php echo esc_attr( $v ); ?>" <?php selected( $st['theme'], $v ); ?>><?php echo esc_html( $l ); ?></option>
						<?php endforeach; ?>
					</select></td>
				</tr>
				<tr>
					<th><label for="gw-layout"><?php esc_html_e( 'Layout', 'git-widget' ); ?></label></th>
					<td><select id="gw-layout" name="style_layout">
						<?php foreach ( array( 'stack' => __( 'Stacked', 'git-widget' ), 'grid' => __( 'Side by side when there is room', 'git-widget' ) ) as $v => $l ) : ?>
							<option value="<?php echo esc_attr( $v ); ?>" <?php selected( $st['layout'], $v ); ?>><?php echo esc_html( $l ); ?></option>
						<?php endforeach; ?>
					</select></td>
				</tr>
				<tr>
					<th><label for="gw-types-style"><?php esc_html_e( 'Contribution types chart', 'git-widget' ); ?></label></th>
					<td><select id="gw-types-style" name="style_types_style">
						<?php foreach ( array( 'axes' => __( 'Cross chart (like GitHub)', 'git-widget' ), 'bar' => __( 'Bar with counts', 'git-widget' ) ) as $v => $l ) : ?>
							<option value="<?php echo esc_attr( $v ); ?>" <?php selected( $st['types_style'], $v ); ?>><?php echo esc_html( $l ); ?></option>
						<?php endforeach; ?>
					</select></td>
				</tr>
			</table>
			<?php submit_button( __( 'Save settings', 'git-widget' ), 'primary', 'submit', false ); ?>
		</form>
		<h2><?php esc_html_e( 'Preload GitHub data', 'git-widget' ); ?></h2>
		<?php $gw_pl = gw_preload_settings(); $gw_st = gw_preload_status(); ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php wp_nonce_field( 'gw_save' ); ?>
			<input type="hidden" name="action" value="gw_save">
			<input type="hidden" name="gw_section" value="preload">
			<table class="form-table" role="presentation">
				<tr>
					<th><?php esc_html_e( 'Preload in the background', 'git-widget' ); ?></th>
					<td><label><input type="checkbox" name="preload_enabled" value="1" <?php checked( $gw_pl['enabled'] ); ?>> <?php esc_html_e( 'Keep every year and section ready in the cache', 'git-widget' ); ?></label>
						<p class="description"><?php esc_html_e( 'Warms a few entries when the site is visited, so pages never wait on GitHub and switching the year is instant. An idle site makes no calls, and it stays gentle on GitHub\'s rate limit.', 'git-widget' ); ?></p></td>
				</tr>
				<tr>
					<th><label for="gw-batch"><?php esc_html_e( 'Entries per run', 'git-widget' ); ?></label></th>
					<td><input id="gw-batch" name="preload_batch" type="number" min="1" max="20" value="<?php echo (int) $gw_pl['batch']; ?>">
						<p class="description"><?php esc_html_e( 'Without a GitHub token, GitHub allows about 60 requests an hour. 3 per run (every 15 minutes) stays well under that.', 'git-widget' ); ?></p></td>
				</tr>
				<tr>
					<th><?php esc_html_e( 'Status', 'git-widget' ); ?></th>
					<td><p class="description">
						<?php
						if ( ! $gw_st['enabled'] ) {
							esc_html_e( 'Off.', 'git-widget' );
						} elseif ( $gw_st['total'] && $gw_st['finished'] ) {
							printf( esc_html__( 'Ready: all %d entries are cached. It re-checks automatically.', 'git-widget' ), (int) $gw_st['total'] );
						} elseif ( $gw_st['total'] ) {
							printf( esc_html__( 'Warming: %1$d of %2$d entries (%3$d%%).', 'git-widget' ), (int) $gw_st['done'], (int) $gw_st['total'], (int) $gw_st['percent'] );
						} else {
							esc_html_e( 'Starting on the next run.', 'git-widget' );
						}
						if ( $gw_st['rate_reset'] ) {
							echo ' ' . esc_html__( 'Waiting for GitHub\'s rate limit to reset.', 'git-widget' );
						}
						?>
					</p></td>
				</tr>
			</table>
			<?php submit_button( __( 'Save preloading', 'git-widget' ), 'secondary', 'submit', false ); ?>
		</form>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin-top:-1em">
			<?php wp_nonce_field( 'gw_prime' ); ?>
			<input type="hidden" name="action" value="gw_prime">
			<?php submit_button( __( 'Prime cache now', 'git-widget' ), 'secondary', 'submit', false ); ?>
			<p class="description"><?php esc_html_e( 'Warms a chunk right away; the rest keeps filling in as people visit the site.', 'git-widget' ); ?></p>
		</form>
		<details class="gw-advanced" style="margin:1em 0">
			<summary style="cursor:pointer;font-weight:600"><?php esc_html_e( 'Advanced: GitHub fetch activity', 'git-widget' ); ?></summary>
			<?php $gw_fs = gw_fetch_stats(); ?>
			<p class="description" style="margin-top:.6em">
				<?php
				printf(
					/* translators: 1: requests in the last hour, 2: in the last 24 hours, 3: total recorded */
					esc_html__( 'Requests to GitHub: %1$d in the last hour, %2$d in the last 24 hours, %3$d recorded in total.', 'git-widget' ),
					(int) $gw_fs['hour'],
					(int) $gw_fs['day'],
					(int) $gw_fs['total']
				);
				echo '<br>';
				if ( $gw_fs['last'] ) {
					printf(
						/* translators: %s: human time difference, e.g. "3 hours" */
						esc_html__( 'Last fetch: %s ago.', 'git-widget' ),
						esc_html( human_time_diff( (int) $gw_fs['last'] ) )
					);
				} else {
					esc_html_e( 'No fetches recorded yet.', 'git-widget' );
				}
				?>
			</p>
			<p class="description"><?php esc_html_e( 'With caching on, repeated page views reuse stored data instead of calling GitHub, so this stays low.', 'git-widget' ); ?></p>
		</details>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php wp_nonce_field( 'gw_flush' ); ?>
			<input type="hidden" name="action" value="gw_flush">
			<?php submit_button( 'Refresh GitHub data now', 'secondary' ); ?>
		</form>
		<script>jQuery(function($){$('.gw-colour').wpColorPicker();});</script>
	</div>
	<?php
}

/**
 * Save the settings form.
 *
 * @return void Redirects back to the page.
 */
function gw_save_settings() {
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'gw_save' ) ) {
		wp_die( 'Not allowed' );
	}
	$section = sanitize_key( wp_unslash( $_POST['gw_section'] ?? 'main' ) );
	if ( 'preload' === $section ) {
		update_option(
			GW_PRELOAD_OPTION,
			array(
				'enabled' => ! empty( $_POST['preload_enabled'] ),
				'batch'   => max( 1, min( 20, (int) ( $_POST['preload_batch'] ?? 3 ) ) ),
			),
			false
		);
		gw_preload_sync_cron();
		set_transient( 'gw_notice', array( 'success', 'Preloading saved.' ), 60 );
	} else {
		$s                = gw_settings();
		$s['username']    = sanitize_text_field( wp_unslash( $_POST['username'] ?? '' ) );
		$s['update_minutes'] = max( gw_update_frequency_min(), (int) ( $_POST['update_minutes'] ?? 1440 ) );
		$s['schema']         = empty( $_POST['schema'] ) ? 0 : 1;
		$s['analytics']      = empty( $_POST['analytics'] ) ? 0 : 1;
		$token            = trim( sanitize_text_field( wp_unslash( $_POST['token'] ?? '' ) ) );
		// Only accept values shaped like a GitHub token, so browser auto-fill can't overwrite it.
		if ( preg_match( '/^(github_pat_|ghp_)[A-Za-z0-9_]{20,}$/', $token ) ) {
			$s['token'] = $token;
		}
		update_option( GW_OPTION, $s, false );
		$accent = ltrim( trim( sanitize_text_field( wp_unslash( $_POST['style_accent'] ?? '' ) ) ), '#' );
		update_option(
			'gw_style',
			array(
				'accent'      => preg_match( '/^[0-9a-fA-F]{3,8}$/', $accent ) ? '#' . $accent : '',
				'theme'       => in_array( $_POST['style_theme'] ?? '', array( 'auto', 'light', 'dark' ), true ) ? $_POST['style_theme'] : 'auto',
				'layout'      => in_array( $_POST['style_layout'] ?? '', array( 'stack', 'grid' ), true ) ? $_POST['style_layout'] : 'stack',
				'types_style' => in_array( $_POST['style_types_style'] ?? '', array( 'axes', 'bar' ), true ) ? $_POST['style_types_style'] : 'axes',
			),
			false
		);
		set_transient( 'gw_notice', array( 'success', 'Settings saved.' ), 60 );
	}
	wp_safe_redirect( admin_url( 'options-general.php?page=git-widget' ) );
	exit;
}
add_action( 'admin_post_gw_save', 'gw_save_settings' );
