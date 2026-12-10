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
 * The opt-in option accepts one entry or a list of entries. Each names two
 * registered font slugs, a language tag and the missing code points per style.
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

	$entries       = isset( $config['language'] ) ? array( $config ) : array_values( $config );
	$fonts_by_slug = array_column( $fonts, null, 'slug' );
	foreach ( $entries as $position => $entry ) {
		if ( is_array( $entry ) ) {
			$css .= mcp_abilities_generatepress_font_supplement_css( $entry, $fonts_by_slug, $position );
		}
	}

	return $css;
}
add_filter( 'generatepress_font_css', 'mcp_abilities_generatepress_append_font_supplement', 10, 2 );

/**
 * Render the restricted faces and language selector for one entry.
 *
 * @param array $config        Supplement configuration.
 * @param array $fonts_by_slug Font Library records indexed by slug.
 * @param int   $position      Entry position, to isolate faces that share a registered source.
 * @return string
 */
function mcp_abilities_generatepress_font_supplement_css( array $config, array $fonts_by_slug, int $position ): string {
	$language        = $config['language'] ?? '';
	$base_slug       = $config['base'] ?? '';
	$supplement_slug = $config['supplement'] ?? '';
	$codepoints      = $config['codepoints'] ?? array();

	if ( ! is_string( $language ) || ! preg_match( '/\A[a-z]{2,8}(?:-[a-z0-9]{1,8})*\z/i', $language )
		|| ! is_string( $base_slug ) || ! is_string( $supplement_slug ) || $base_slug === $supplement_slug
		|| ! is_array( $codepoints ) ) {
		return '';
	}

	$base          = $fonts_by_slug[ $base_slug ] ?? array();
	$supplement    = $fonts_by_slug[ $supplement_slug ] ?? array();
	$base_variable = $base['cssVariable'] ?? '';
	$base_family   = $base['fontFamily'] ?? '';
	$variants      = $supplement['variants'] ?? array();

	if ( empty( $base_family ) || ! empty( $base['disabled'] ) || ! empty( $supplement['disabled'] )
		|| ! preg_match( '/\A--[a-z][a-z0-9-]*\z/i', $base_variable )
		|| ! preg_match( '/\A[a-z0-9][a-z0-9-]*\z/', $supplement_slug )
		|| ! is_array( $variants ) ) {
		return '';
	}

	$family = sprintf( 'mcp-gp-supplement%s-%s', $position ?: '', $supplement_slug );
	$faces  = '';
	foreach ( $variants as $variant ) {
		$points = $codepoints[ $variant['fontStyle'] ] ?? array();
		if ( ! is_array( $points ) || empty( $points ) || ! empty( $variant['disabled'] ) ) {
			continue;
		}

		$ranges = array();
		foreach ( $points as $point ) {
			if ( ! is_int( $point ) || $point < 0 || $point > 0x10FFFF ) {
				return '';
			}
			$ranges[] = sprintf( 'U+%04X', $point );
		}

		$font             = $supplement;
		$font['alias']    = $family;
		$font['variants'] = array( $variant );
		$rule             = rtrim( GeneratePress_Pro_Font_Library::get_font_face_rule( $font ) );
		if ( ! str_ends_with( $rule, '}' ) ) {
			return '';
		}

		$faces .= substr( $rule, 0, -1 ) . "\tunicode-range: " . implode( ', ', $ranges ) . ";\n}\n";
	}

	if ( '' === $faces ) {
		return '';
	}

	return "\n" . $faces . sprintf( ':root:lang(%s) { %s: "%s", %s; }', $language, $base_variable, $family, $base_family ) . "\n";
}
