<?php
/**
 * Rendering widgets from the cached sample data in dev/sample.json.
 *
 * @package GitWidget
 */

use PHPUnit\Framework\TestCase;

class RenderTest extends TestCase {

	/**
	 * Every preview case in dev/cases.json.
	 */
	public function cases() {
		$out = array();
		foreach ( json_decode( file_get_contents( dirname( __DIR__ ) . '/dev/cases.json' ), true ) as $label => $atts ) {
			$out[ $label ] = array( $atts );
		}
		return $out;
	}

	/**
	 * @dataProvider cases
	 */
	public function test_preview_case_renders_every_requested_section( $atts ) {
		$html = gw_render( $atts );
		$this->assertStringStartsWith( '<div id="gw-', $html );
		$this->assertStringNotContainsString( 'gw-note', $html, 'A section fell back to an error note.' );
		foreach ( array_map( 'trim', explode( ',', $atts['sections'] ) ) as $section ) {
			$this->assertStringContainsString( 'class="gw-section gw-' . $section . '"', $html );
		}
	}

	public function test_unknown_sections_are_ignored() {
		$html = gw_render( array( 'sections' => 'profile,nonsense' ) );
		$this->assertStringContainsString( 'gw-section gw-profile', $html );
		$this->assertStringNotContainsString( 'nonsense', $html );
	}

	public function test_invalid_accent_falls_back_to_github_green() {
		$html = gw_render( array( 'sections' => 'profile', 'accent' => 'red;background:url(x)' ) );
		$this->assertStringContainsString( '--gw-accent:#2da44e', $html );
	}

	public function test_custom_accent_is_a_pro_option() {
		$atts = array( 'sections' => 'profile', 'accent' => '#8250df' );
		$this->assertStringContainsString( '--gw-accent:#2da44e', gw_render( $atts ), 'Free edition keeps GitHub colours.' );

		add_filter( 'gw_is_pro', '__return_true' );
		try {
			$html = gw_render( $atts );
		} finally {
			unset( $GLOBALS['gw_f']['gw_is_pro'] );
		}
		$this->assertStringContainsString( '--gw-accent:#8250df', $html );
		$this->assertStringContainsString( 'data-gw-edition="pro"', $html );
	}

	public function test_title_is_escaped() {
		$html = gw_render( array( 'sections' => 'profile', 'title' => '<img src=x onerror=alert(1)>' ) );
		$this->assertStringNotContainsString( '<img src=x', $html );
		$this->assertStringContainsString( '&lt;img', $html );
	}

	public function test_view_on_github_link_can_be_hidden() {
		$this->assertStringContainsString( 'gw-footer', gw_render( array( 'sections' => 'profile' ) ) );
		$this->assertStringNotContainsString( 'gw-footer', gw_render( array( 'sections' => 'profile', 'show_link' => 'no' ) ) );
	}

	public function test_free_edition_keeps_the_credit_line() {
		$html = gw_render( array( 'sections' => 'profile' ) );
		$this->assertStringContainsString( 'data-gw-edition="free"', $html );
		$this->assertStringContainsString( 'gw-credit', $html );
		$this->assertStringContainsString( 'data-gw="' . GW_VERSION . '"', $html );
	}

	public function test_extra_sections_can_be_registered() {
		add_filter( 'gw_sections', function ( $s ) { return $s + array( 'extra' => 'Extra' ); } );
		try {
			$this->assertArrayHasKey( 'extra', gw_sections() );
			$html = gw_render( array( 'sections' => 'profile,extra' ) );
		} finally {
			unset( $GLOBALS['gw_f']['gw_sections'] );
		}
		// No gw_section_extra() function exists, so the section is skipped rather than breaking the widget.
		$this->assertStringContainsString( 'gw-section gw-profile', $html );
		$this->assertStringNotContainsString( 'gw-section gw-extra', $html );
	}

	public function test_newer_pro_options_fall_back_on_free_sites() {
		add_filter( 'gw_pro_options', function ( $o ) { return $o + array( 'repo_sort' => 'stars' ); } );
		try {
			$this->assertSame( 'stars', gw_pro_options()['repo_sort'] );
		} finally {
			unset( $GLOBALS['gw_f']['gw_pro_options'] );
		}
		$this->assertArrayNotHasKey( 'repo_sort', gw_pro_options() );
	}

	public function test_repository_list_can_be_filtered() {
		$full = gw_render( array( 'sections' => 'repositories', 'count' => 24 ) );
		add_filter( 'gw_repos_view', function ( $repos, $a, $section ) { return 'repositories' === $section ? array_slice( $repos, 0, 1 ) : $repos; }, 10, 3 );
		try {
			$one = gw_render( array( 'sections' => 'repositories', 'count' => 24 ) );
		} finally {
			unset( $GLOBALS['gw_f']['gw_repos_view'] );
		}
		$this->assertSame( 1, substr_count( $one, 'class="gw-repo"' ) );
		$this->assertGreaterThanOrEqual( 1, substr_count( $full, 'class="gw-repo"' ) );
	}

	public function test_shortcode_drops_unknown_attributes() {
		$html = gw_shortcode( array( 'sections' => 'profile', 'onclick' => 'evil()' ) );
		$this->assertStringContainsString( 'gw-section gw-profile', $html );
		$this->assertStringNotContainsString( 'evil()', $html );
	}
}
