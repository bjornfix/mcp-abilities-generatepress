<?php
/**
 * Extend a Font Library family with language-specific glyphs.
 *
 * @package MCP_Abilities_GeneratePress
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Append restricted faces from a separate Font Library family.
 *
 * The opt-in option names two registered font slugs, an HTML language tag,
 * and the missing Unicode code points for each font style.
 *
 * @param string $css   Native Font Library stylesheet.
 * @param array  $fonts Native Font Library font records.
 * @return string
 */
function mcp_abilities_generatepress_append_font_supplement( string $css, array $fonts ): string {
	$config = get_option( 'mcp_abilities_generatepress_font_supplement' );
	if ( ! is_array( $config ) ) {
		return $css;
	}

	$language        = $config['language'] ?? '';
	$base_slug       = $config['base'] ?? '';
	$supplement_slug = $config['supplement'] ?? '';
	$codepoints      = $config['codepoints'] ?? array();

	if ( ! is_string( $language ) || ! preg_match( '/\A[a-z]{2,8}(?:-[a-z0-9]{1,8})*\z/i', $language )
		|| ! is_string( $base_slug ) || ! is_string( $supplement_slug ) || $base_slug === $supplement_slug
		|| ! is_array( $codepoints ) ) {
		return $css;
	}

	$fonts_by_slug = array_column( $fonts, null, 'slug' );
	$base          = $fonts_by_slug[ $base_slug ] ?? array();
	$supplement    = $fonts_by_slug[ $supplement_slug ] ?? array();
	$base_variable = $base['cssVariable'] ?? '';
	$base_family   = $base['fontFamily'] ?? '';
	$variants      = $supplement['variants'] ?? array();

	if ( empty( $base_family ) || ! empty( $base['disabled'] ) || ! empty( $supplement['disabled'] )
		|| ! preg_match( '/\A--[a-z][a-z0-9-]*\z/i', $base_variable )
		|| ! preg_match( '/\A[a-z0-9][a-z0-9-]*\z/', $supplement_slug )
		|| ! is_array( $variants ) ) {
		return $css;
	}

	$family = 'mcp-gp-supplement-' . $supplement_slug;
	$faces  = '';
	foreach ( $variants as $variant ) {
		$points = $codepoints[ $variant['fontStyle'] ] ?? array();
		if ( ! is_array( $points ) || empty( $points ) || ! empty( $variant['disabled'] ) ) {
			continue;
		}

		$ranges = array();
		foreach ( $points as $point ) {
			if ( ! is_int( $point ) || $point < 0 || $point > 0x10FFFF ) {
				return $css;
			}
			$ranges[] = sprintf( 'U+%04X', $point );
		}

		$font             = $supplement;
		$font['alias']    = $family;
		$font['variants'] = array( $variant );
		$rule             = rtrim( GeneratePress_Pro_Font_Library::get_font_face_rule( $font ) );
		if ( ! str_ends_with( $rule, '}' ) ) {
			return $css;
		}

		$faces .= substr( $rule, 0, -1 ) . "\tunicode-range: " . implode( ', ', $ranges ) . ";\n}\n";
	}

	if ( '' === $faces ) {
		return $css;
	}

	return $css . "\n" . $faces . sprintf( ':root:lang(%s) { %s: "%s", %s; }', $language, $base_variable, $family, $base_family ) . "\n";
}
add_filter( 'generatepress_font_css', 'mcp_abilities_generatepress_append_font_supplement', 10, 2 );
