<?php
/** Exercise the Font Library filter with two independent font families. */

define( 'ABSPATH', __DIR__ );

function add_filter( $hook, $callback, $priority, $accepted_args ) {
	if ( 'generatepress_font_css' !== $hook || 2 !== $accepted_args ) {
		throw new RuntimeException( 'Font Library must supply the native stylesheet and its font entries.' );
	}
	$GLOBALS['font_filter'] = $callback;
}

function get_option( $name ) {
	return $GLOBALS['font_supplement'] ?? false;
}

class GeneratePress_Pro_Font_Library {
	public static function get_font_face_rule( $font ) {
		$variant = $font['variants'][0];
		return "@font-face {\n\tfont-family: \"{$font['alias']}\";\n\tfont-style: {$variant['fontStyle']};\n\tsrc: url('{$variant['src']}');\n}\n";
	}
}

require dirname( __DIR__ ) . '/includes/font-supplement.php';

$original = ":root { --gp-font--sample: \"Sample\", serif; }\n";
$fonts    = array(
	array( 'slug' => 'sample', 'cssVariable' => '--gp-font--sample', 'fontFamily' => '"Sample", serif' ),
	array(
		'slug'     => 'sample-extra',
		'variants' => array(
			array( 'fontStyle' => 'normal', 'src' => 'https://example.org/normal.woff2' ),
			array( 'fontStyle' => 'italic', 'src' => 'https://example.org/italic.woff2' ),
			array( 'fontStyle' => 'italic', 'src' => 'https://example.org/disabled.woff2', 'disabled' => true ),
		),
	),
);

$filter = $GLOBALS['font_filter'];
if ( $original !== $filter( $original, $fonts ) ) {
	throw new RuntimeException( 'The default output changed.' );
}

$GLOBALS['font_supplement'] = array(
	'base'       => 'sample',
	'supplement' => 'sample-extra',
	'language'   => 'vi',
	'codepoints' => array( 'normal' => array( 0x1EBD ), 'italic' => array( 0x1EC1 ) ),
);

$result = $filter( $original, $fonts );
if ( ! str_starts_with( $result, $original )
	|| ! str_contains( $result, ':root:lang(vi) { --gp-font--sample: "mcp-gp-supplement-sample-extra", "Sample", serif; }' )
	|| ! str_contains( $result, "\tfont-style: normal;\n\tsrc: url('https://example.org/normal.woff2');\n\tunicode-range: U+1EBD;" )
	|| ! str_contains( $result, "\tfont-style: italic;\n\tsrc: url('https://example.org/italic.woff2');\n\tunicode-range: U+1EC1;" )
	|| str_contains( $result, 'disabled.woff2' ) ) {
	throw new RuntimeException( 'The restricted faces and language rule do not match the fixture.' );
}

$vietnamese = $GLOBALS['font_supplement'];
$polish     = array_replace(
	$vietnamese,
	array(
		'language'   => 'pl',
		'codepoints' => array( 'normal' => array( 0x0107 ), 'italic' => array( 0x0142 ) ),
	)
);
$invalid = array_replace( $polish, array( 'language' => 'pl, :root' ) );

$GLOBALS['font_supplement'] = array( $vietnamese, $polish, $invalid );
$combined = $filter( $original, $fonts );
if ( ! str_starts_with( $combined, $result )
	|| ! str_contains( $combined, ':root:lang(pl) { --gp-font--sample: "mcp-gp-supplement1-sample-extra", "Sample", serif; }' )
	|| ! str_contains( $combined, "font-family: \"mcp-gp-supplement1-sample-extra\";\n\tfont-style: normal;\n\tsrc: url('https://example.org/normal.woff2');\n\tunicode-range: U+0107;" )
	|| ! str_contains( $combined, "font-family: \"mcp-gp-supplement1-sample-extra\";\n\tfont-style: italic;\n\tsrc: url('https://example.org/italic.woff2');\n\tunicode-range: U+0142;" )
	|| 2 !== substr_count( $combined, ':root:lang(' ) ) {
	throw new RuntimeException( 'Each language must receive its own restricted faces, even when sharing a font source.' );
}

$GLOBALS['font_supplement'] = $invalid;
if ( $original !== $filter( $original, $fonts ) ) {
	throw new RuntimeException( 'An invalid language changed the original CSS.' );
}

echo "Font Library supplement passed.\n";
