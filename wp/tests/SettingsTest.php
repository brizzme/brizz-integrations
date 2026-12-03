<?php

use PHPUnit\Framework\TestCase;

/**
 * Where the settings page sends the organiser for their snippet. The page
 * moved on Brizz from /my-events/embed to /settings/events/embed on
 * 2026-11-06; an old address would land on a 404.
 */
final class SettingsTest extends TestCase {

	public function test_the_embed_button_opens_the_page_at_its_current_address(): void {
		$this->assertSame( 'https://brizz.me/settings/events/embed', Brizz_Tickets_Settings::EMBED_PAGE );
	}

	public function test_the_version_is_the_same_everywhere_it_is_written(): void {
		$root   = dirname( __DIR__ ) . '/brizz-tickets';
		$header = file_get_contents( $root . '/brizz-tickets.php' );
		$readme = file_get_contents( $root . '/readme.txt' );
		$block  = json_decode( (string) file_get_contents( $root . '/blocks/tickets/block.json' ), true );
		preg_match( '/^\s*\*\s*Version:\s*(\S+)/m', $header, $v );
		preg_match( "/define\\(\\s*'BRIZZ_TICKETS_VERSION',\\s*'([^']+)'/", $header, $const );
		preg_match( '/^Stable tag:\s*(\S+)/m', $readme, $tag );
		$this->assertSame( $v[1], $const[1] );
		$this->assertSame( $v[1], $tag[1] );
		$this->assertSame( $v[1], $block['version'] );
		$this->assertFileExists( $root . '/blocks/tickets/editor.asset.php' );
		$this->assertSame( $v[1], ( require $root . '/blocks/tickets/editor.asset.php' )['version'] );
	}

	/**
	 * brizz.me renamed the page "Embed on your site" to "Tickets on your
	 * site" (2026-12-02; its address did not change). An organiser who
	 * installed the plugin looked at the home page and saw nothing, so the
	 * settings say the tickets show only where the block is placed.
	 */
	public function test_the_plugin_uses_the_page_name_brizz_shows_and_says_where_tickets_appear(): void {
		$root     = dirname( __DIR__ ) . '/brizz-tickets';
		$settings = (string) file_get_contents( $root . '/includes/class-brizz-tickets-settings.php' );
		$editor   = (string) file_get_contents( $root . '/blocks/tickets/editor.js' );
		foreach ( array( $settings, $editor ) as $source ) {
			$this->assertStringNotContainsString( 'Embed on your site', $source );
			$this->assertStringContainsString( 'Tickets on your site', $source );
		}
		$this->assertStringContainsString( 'Open Tickets on your site at brizz.me', $settings );
		$this->assertStringContainsString( 'The tickets show only on the pages where you add the block or shortcode, not across your whole site.', $settings );
	}

	public function test_the_block_editor_script_declares_its_dependencies(): void {
		$file = dirname( __DIR__ ) . '/brizz-tickets/blocks/tickets/editor.asset.php';
		$this->assertFileExists( $file );
		$asset = require $file;
		$this->assertIsArray( $asset );
		$deps = $asset['dependencies'];
		sort( $deps );
		$this->assertSame( array( 'wp-block-editor', 'wp-blocks', 'wp-components', 'wp-element', 'wp-i18n' ), $deps );
	}
}
