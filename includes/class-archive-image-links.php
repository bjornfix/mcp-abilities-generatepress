<?php
/**
 * Accessible names for linked archive thumbnails.
 *
 * @package MCP_Abilities_GeneratePress
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Use the destination title when the featured image is the entire link. */
final class MCP_Abilities_GeneratePress_Archive_Image_Links {
	/** Register only the two native render paths that own the complete link. */
	public static function register(): void {
		add_filter( 'generate_featured_image_output', array( __CLASS__, 'theme_image' ), 20 );
		add_filter( 'render_block_generateblocks/image', array( __CLASS__, 'block_image' ), 20, 3 );
	}

	/** GeneratePress can suppress the image by returning false. */
	public static function theme_image( $html ) {
		return is_string( $html ) ? self::name_link( $html, true ) : $html;
	}

	/** Only follow a featured image linked to the current post. */
	public static function block_image( string $html, array $block, WP_Block $instance ): string {
		$attrs = $block['attrs'] ?? array();
		if ( empty( $attrs['useDynamicData'] )
			|| 'featured-image' !== ( $attrs['dynamicContentType'] ?? '' )
			|| 'single-post' !== ( $attrs['dynamicLinkType'] ?? '' )
			|| 'current-post' !== ( $attrs['dynamicSource'] ?? 'current-post' )
			|| ( isset( $instance->context['postId'] ) && (int) $instance->context['postId'] !== get_the_ID() )
		) {
			return $html;
		}
		return self::name_link( $html, false );
	}

	/** Confine the replacement to the current loop item's own image-only link. */
	private static function name_link( string $html, bool $theme_image ): string {
		global $wp_query;
		if ( '' === $html || is_admin() || ! in_the_loop() || ! is_main_query() || is_feed() || ! ( is_home() || is_archive() || ( $theme_image && is_search() ) ) ) {
			return $html;
		}

		$post = get_post();
		if ( ! $post instanceof WP_Post || $post->ID <= 0 || $post->ID !== ( $wp_query->post->ID ?? null ) || ! has_post_thumbnail( $post ) ) {
			return $html;
		}

		$url = get_permalink( $post );
		if ( ! $url ) {
			return $html;
		}

		$tags = new WP_HTML_Tag_Processor( $html );
		while ( $tags->next_tag( 'A' ) ) {
			if ( $url !== $tags->get_attribute( 'href' ) ) {
				continue;
			}
			if ( self::has_label( $tags )
				|| ! self::next_tag_is( $tags, 'IMG', false )
				|| ( $theme_image && ! $tags->has_class( 'wp-post-image' ) )
				|| self::has_label( $tags )
			) {
				return $html;
			}

			// The HTML API escapes attribute values. Supply plain, decoded title text.
			$title = trim( html_entity_decode( wp_strip_all_tags( get_the_title( $post ) ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
			if ( '' === $title || $title === $tags->get_attribute( 'alt' ) ) {
				return $html;
			}
			$tags->set_attribute( 'alt', $title );
			return self::next_tag_is( $tags, 'A', true ) ? $tags->get_updated_html() : $html;
		}
		return $html;
	}

	/** Respect explicit names on both the link and the image. */
	private static function has_label( WP_HTML_Tag_Processor $tags ): bool {
		return null !== $tags->get_attribute( 'aria-label' ) || null !== $tags->get_attribute( 'aria-labelledby' );
	}

	/** Any text or additional element inside the link disqualifies it. */
	private static function next_tag_is( WP_HTML_Tag_Processor $tags, string $name, bool $closing ): bool {
		while ( $tags->next_token() ) {
			if ( '#text' === $tags->get_token_type() && '' === trim( $tags->get_modifiable_text() ) ) {
				continue;
			}
			return $name === $tags->get_tag() && $closing === $tags->is_tag_closer();
		}
		return false;
	}
}
