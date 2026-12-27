<?php
/**
 * Exercise the two archive render hooks without loading a site or a database.
 * Pass the path to a WordPress wp-includes directory as the first argument.
 */
declare( strict_types=1 );

$core = $argv[1] ?? '';
if ( ! is_file( $core . '/html-api/class-wp-html-tag-processor.php' ) ) {
	throw new RuntimeException( 'Pass the WordPress wp-includes directory.' );
}
define( 'ABSPATH', dirname( $core ) . '/' );
define( 'WPINC', basename( $core ) );
foreach ( array( 'compat', 'utf8', 'plugin', 'formatting', 'kses', 'class-wpdb', 'class-wp-token-map', 'class-wp-query', 'query', 'class-wp-post', 'post', 'post-template', 'class-wp-block-type-registry', 'class-wp-block' ) as $file ) {
	require_once $core . '/' . $file . '.php';
}
require_once $core . '/html-api/html5-named-character-references.php';
foreach ( array( 'span', 'attribute-token', 'text-replacement', 'decoder', 'tag-processor' ) as $file ) {
	require_once $core . '/html-api/class-wp-html-' . $file . '.php';
}

function is_admin(): bool {
	return false;
}

function has_post_thumbnail( WP_Post $post ): bool {
	return $GLOBALS['has_thumbnail'];
}

function get_permalink( WP_Post $post ): string {
	return 'https://example.org/?lang=pl&p=' . $post->ID;
}

$wp_query              = new WP_Query();
$wp_the_query          = $wp_query;
$wp_query->is_home     = true;
$wp_query->in_the_loop = true;
$has_thumbnail         = true;
$post                  = new WP_Post( (object) array( 'ID' => 41, 'filter' => 'raw', 'post_title' => 'Łódź &amp; <em>Gdańsk</em> &#8211; "Ä" <span>س</span>' ) );
$wp_query->post        = $post;

require_once dirname( __DIR__ ) . '/includes/class-archive-image-links.php';
MCP_Abilities_GeneratePress_Archive_Image_Links::register();

function check_markup( $expected, $actual, string $case ): void {
	if ( $actual !== $expected ) {
		throw new RuntimeException( $case );
	}
}

$attrs = array(
	'useDynamicData'     => true,
	'dynamicContentType' => 'featured-image',
	'dynamicLinkType'    => 'single-post',
);
$block = new WP_Block( array( 'blockName' => 'generateblocks/image', 'attrs' => $attrs ) );
$block->context['postId'] = $post->ID;

$render_image = static function ( $html, ?array $options = null ) use ( $block ) {
	if ( null === $options ) {
		return apply_filters( 'generate_featured_image_output', $html );
	}
	return apply_filters( 'render_block_generateblocks/image', $html, array( 'attrs' => $options ), $block );
};

$link     = '<a href="https://example.org/?lang=pl&amp;p=41" rel="bookmark">';
$image    = '<img src="photo.webp" alt="Shared description" loading="lazy" class="attachment-medium wp-post-image">';
$category = '<div class="post-image">' . $link . "\n\t" . $image . "\n</a></div>";
$blog     = '<figure class="gb-block-image">' . $link . str_replace( 'attachment-medium wp-post-image', 'gb-image-local', $image ) . '</a><figcaption>Original caption</figcaption></figure>';
$expected = 'Łódź &amp; Gdańsk – &quot;Ä&quot; س';

foreach ( array( 'category' => $category, 'search' => $category, 'blog' => $blog ) as $view => $html ) {
	$options              = 'blog' === $view ? $attrs : null;
	$wp_query->is_home    = 'blog' === $view;
	$wp_query->is_archive = 'category' === $view;
	$wp_query->is_search  = 'search' === $view;
	$localized            = str_replace( 'Shared description', $expected, $html );
	check_markup( $localized, $render_image( $html, $options ), $view . ' image takes the post title only' );
	check_markup( $localized, $render_image( $localized, $options ), 'repeat render' );

	foreach ( array(
		'other target'   => str_replace( 'p=41', 'p=42', $html ),
		'unlinked'       => str_replace( array( $link, '</a>' ), '', $html ),
		'leading text'   => str_replace( $link, $link . 'Read ', $html ),
		'trailing text'  => str_replace( '</a>', ' Open</a>', $html ),
		'second image'   => str_replace( '</a>', $image . '</a>', $html ),
		'nested label'   => str_replace( '</a>', '<span>Open</span></a>', $html ),
		'explicit label' => str_replace( '<a ', '<a aria-label="Open" ', $html ),
		'named by ID'    => str_replace( '<a ', '<a aria-labelledby="name" ', $html ),
		'named image'    => str_replace( '<img ', '<img aria-label="Photo" ', $html ),
		'unclosed link'  => str_replace( '</a>', '', $html ),
	) as $name => $unchanged ) {
		check_markup( $unchanged, $render_image( $unchanged, $options ), $view . ' ' . $name );
	}
	$wp_query->in_the_loop = false;
	check_markup( $html, $render_image( $html, $options ), 'outside the loop' );
	$wp_query->in_the_loop = true;
	$wp_query->is_feed     = true;
	check_markup( $html, $render_image( $html, $options ), 'feed' );
	$wp_query->is_feed = false;
	$wp_the_query     = new WP_Query();
	check_markup( $html, $render_image( $html, $options ), 'secondary query' );
	$wp_the_query          = $wp_query;
	$wp_query->post        = null;
	check_markup( $html, $render_image( $html, $options ), 'missing query post' );
	$wp_query->post     = clone $post;
	$wp_query->post->ID = $post->ID + 1;
	check_markup( $html, $render_image( $html, $options ), 'different query post' );
	$wp_query->post        = $post;
	$has_thumbnail         = false;
	check_markup( $html, $render_image( $html, $options ), 'fallback image' );
	$has_thumbnail    = true;
	$title            = $post->post_title;
	$post->post_title = ' ';
	check_markup( $html, $render_image( $html, $options ), 'untitled post' );
	$post->post_title = 'How to get there';
	check_markup( str_replace( 'Shared description', $post->post_title, $html ), $render_image( $html, $options ), 'title from another language' );
	$post->post_title     = $title;
	$wp_query->is_home    = false;
	$wp_query->is_archive = false;
	$wp_query->is_search  = false;
	$wp_query->is_single  = true;
	check_markup( $html, $render_image( $html, $options ), 'article body' );
	$wp_query->is_single = false;
}
$wp_query->is_search = true;
check_markup( $blog, $render_image( $blog, $attrs ), 'embedded block in search results' );
$wp_query->is_search = false;
$wp_query->is_home = true;
$other_image = str_replace( 'wp-post-image', 'site-logo', $category );
check_markup( $other_image, $render_image( $other_image ), 'unrelated theme image' );
unset( $block->context['postId'] );
check_markup( str_replace( 'Shared description', $expected, $blog ), $render_image( $blog, $attrs ), 'native global loop post' );
foreach ( array(
	'useDynamicData'     => false,
	'dynamicContentType' => 'post-meta',
	'dynamicLinkType'    => 'single-image',
	'dynamicSource'      => 'other-post',
) as $key => $value ) {
	check_markup( $blog, $render_image( $blog, array( $key => $value ) + $attrs ), $key );
}
$block->context['postId'] = $post->ID + 1;
check_markup( $blog, $render_image( $blog, $attrs ), 'another block post' );
check_markup( false, $render_image( false ), 'hidden by theme setting' );
echo "Archive image link checks passed.\n";
