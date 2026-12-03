<?php
// Hand-written, as there is no build step to generate it. WordPress reads
// the editor script's dependencies and version from this file; without it
// 6.0–6.4 refuse to register the script and 6.5+ load it before wp.blocks.

if ( ! defined( 'ABSPATH' ) && ! defined( 'BRIZZ_TICKETS_TESTING' ) ) {
	exit;
}

return array(
	'dependencies' => array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n' ),
	'version'      => '1.0.3',
);
