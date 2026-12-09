<?php
/**
 * Structured data, analytics markers and the lean chart markup.
 *
 * @package GitWidget
 */

use PHPUnit\Framework\TestCase;

class SeoAnalyticsTest extends TestCase {

	protected function setUp(): void {
		gw_schema_nodes( false );
	}

	public function test_profile_adds_one_person_node_per_user() {
		gw_render( array( 'sections' => 'profile' ) );
		gw_render( array( 'sections' => 'profile,overview' ) );
		$nodes = gw_schema_nodes();
		$this->assertCount( 1, $nodes );
		$person = reset( $nodes );
		$this->assertSame( 'Person', $person['@type'] );
		$this->assertStringStartsWith( 'https://github.com/', $person['@id'] );
		$this->assertContains( 'https://github.com/' . gw_dev_user(), $person['sameAs'] );
		$this->assertSame( gw_dev_user(), $person['alternateName'] );
	}

	public function test_schema_script_is_json_ld_that_cannot_break_out_of_its_tag() {
		gw_schema_nodes( array( '@id' => 'x#y', '@type' => 'Thing', 'name' => '</script><script>alert(1)</script>' ) );
		$out = gw_schema_script();
		$this->assertStringStartsWith( '<script type="application/ld+json">', $out );
		$this->assertSame( 1, substr_count( $out, '</script>' ) );
		$json = json_decode( substr( $out, strlen( '<script type="application/ld+json">' ), -strlen( "</script>\n" ) ), true );
		$this->assertSame( 'https://schema.org', $json['@context'] );
		$this->assertSame( '</script><script>alert(1)</script>', $json['@graph'][0]['name'] );
	}

	public function test_no_sections_with_a_profile_means_no_schema() {
		gw_render( array( 'sections' => 'calendar' ) );
		$this->assertSame( '', gw_schema_script() );
	}

	public function test_widget_is_marked_for_analytics_with_its_user() {
		$html = gw_render( array( 'sections' => 'profile' ) );
		$this->assertStringContainsString( 'data-gw-track', $html );
		$this->assertStringContainsString( 'data-gw-user="' . gw_dev_user() . '"', $html );
	}

	public function test_calendar_days_carry_tooltips_as_attributes_not_title_elements() {
		$html = gw_render( array( 'sections' => 'calendar' ) );
		$this->assertStringNotContainsString( '<title>', $html );
		$this->assertMatchesRegularExpression( '/<rect class="gw-l\d"[^>]+data-t="[^"]*contribution/', $html );
	}

	public function test_images_decode_off_the_main_thread() {
		$html = gw_render( array( 'sections' => 'profile' ) );
		$this->assertStringContainsString( 'loading="lazy" decoding="async"', $html );
	}
}
