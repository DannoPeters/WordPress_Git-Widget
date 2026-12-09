<?php
/**
 * Structured data (schema.org JSON-LD) for search engines.
 *
 * A widget showing a profile describes that person: a Person node with their name, picture, bio, employer and
 * the profiles that are theirs (GitHub, website, X). It's printed once per page in the footer, however many
 * widgets show the same person, and add-ons can add nodes of their own (Git Widget Pro adds repositories).
 * Turn it off on Settings > Git Widget if an SEO plugin already describes the site's author.
 *
 * @package GitWidget
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether structured data is switched on.
 *
 * @return bool
 */
function gw_schema_enabled() {
	return ! empty( gw_settings()['schema'] );
}

/**
 * The page's collected nodes, by @id. Pass a node to add it; a node with an @id already present is merged.
 *
 * @param array|null $node schema.org node with an @id, or null to read.
 * @return array
 */
function gw_schema_nodes( $node = null ) {
	static $nodes = array();
	if ( is_array( $node ) && ! empty( $node['@id'] ) && gw_schema_enabled() ) {
		$id           = $node['@id'];
		$nodes[ $id ] = isset( $nodes[ $id ] ) ? array_merge( $nodes[ $id ], $node ) : $node;
	} elseif ( false === $node ) {
		$nodes = array(); // Reset (tests).
	}
	return $nodes;
}

/**
 * The @id for a GitHub user's Person node.
 *
 * @param string $login GitHub username.
 * @return string
 */
function gw_schema_person_id( $login ) {
	return 'https://github.com/' . rawurlencode( $login ) . '#person';
}

/**
 * Add a Person node for a profile from gw_profile().
 *
 * @param array $p Profile.
 * @return void
 */
function gw_schema_person( $p ) {
	if ( ! gw_schema_enabled() || empty( $p['login'] ) ) {
		return;
	}
	$site  = $p['blog'] ? ( preg_match( '#^https?://#', $p['blog'] ) ? $p['blog'] : 'https://' . $p['blog'] ) : '';
	$same  = array_filter( array( $p['url'], $site, $p['twitter'] ? 'https://x.com/' . rawurlencode( $p['twitter'] ) : '' ) );
	$node  = array(
		'@type'         => 'Person',
		'@id'           => gw_schema_person_id( $p['login'] ),
		'name'          => $p['name'] ? $p['name'] : $p['login'],
		'alternateName' => $p['login'],
		'url'           => $site ? $site : $p['url'],
		'image'         => $p['avatar'],
		'description'   => wp_strip_all_tags( (string) $p['bio'] ),
		'sameAs'        => array_values( array_unique( $same ) ),
	);
	if ( $p['company'] ) {
		$node['worksFor'] = array( '@type' => 'Organization', 'name' => ltrim( trim( $p['company'] ), '@' ) );
	}
	if ( $p['location'] ) {
		$node['homeLocation'] = array( '@type' => 'Place', 'name' => $p['location'] );
	}
	$node['interactionStatistic'] = array(
		'@type'                => 'InteractionCounter',
		'interactionType'      => 'https://schema.org/FollowAction',
		'userInteractionCount' => (int) $p['followers'],
	);
	/**
	 * Filters the Person node for a profile. Return an empty array to leave it out.
	 *
	 * @param array $node schema.org Person.
	 * @param array $p    Profile from gw_profile().
	 */
	$node = (array) apply_filters( 'gw_schema_person', array_filter( $node ), $p );
	if ( $node ) {
		gw_schema_nodes( $node );
	}
}

/**
 * The JSON-LD script tag for the collected nodes, or "" when there are none.
 *
 * @return string
 */
function gw_schema_script() {
	$nodes = gw_schema_nodes();
	if ( ! $nodes ) {
		return '';
	}
	$json = wp_json_encode(
		array( '@context' => 'https://schema.org', '@graph' => array_values( $nodes ) ),
		JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP
	);
	return $json ? '<script type="application/ld+json">' . $json . "</script>\n" : '';
}

/**
 * Print the structured data once, in the footer (hooked to wp_footer).
 *
 * @return void
 */
function gw_schema_print() {
	echo gw_schema_script(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON with < > & hex-escaped.
}
add_action( 'wp_footer', 'gw_schema_print', 20 );
