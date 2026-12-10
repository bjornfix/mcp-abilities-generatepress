<?php
/** Exercise the public element response selection without a running WordPress site. */
$source = file_get_contents( dirname( __DIR__ ) . '/mcp-abilities-generatepress.php' );
$start = strpos( $source, "\n\tmcp_abilities_generatepress_register_ability(\n\t\t'generatepress/get-element'," );
$end = strpos( $source, "\n\t);", $start );
if ( false === $start || false === $end ) { throw new RuntimeException( 'Element registration missing.' ); }
function mcp_abilities_generatepress_register_ability( $name, $args ) { $GLOBALS['ability'] = $args; }
function post_type_exists( $type ) { return true; }
class WP_Post {
	public $ID = 1;
	public $post_type = 'gp_elements';
	public $post_content = 'native block content';
	public $post_title = 'Fixture';
	public $post_status = 'draft';
	public $post_name = 'fixture';
}
function get_post( $id ) { return new WP_Post(); }
function get_post_meta( $id, $key, $single ) { return '_generate_element_content' === $key ? 'native hook content' : $GLOBALS['element_type']; }
function mcp_abilities_generatepress_default_element_meta_keys() { return array( '_generate_element_type', '_generate_element_content' ); }
$read_start = strpos( $source, 'function mcp_abilities_generatepress_read_element_content(' );
$read_end   = false === $read_start ? false : strpos( $source, "\n}", $read_start );
if ( false === $read_end ) { throw new RuntimeException( 'Element content reader missing.' ); }
eval( substr( $source, $read_start, $read_end + 2 - $read_start ) );
eval( substr( $source, $start, $end + 5 - $start ) );
$callback = $ability['execute_callback'];
$GLOBALS['element_type'] = 'hook';
foreach ( array( false, true ) as $include_meta ) {
 $result = $callback( array( 'id' => 1, 'include_content' => false, 'include_meta' => $include_meta ) );
 if ( '' !== $result['content'] || '' !== $result['post_content'] || isset( $result['meta']['_generate_element_content'] ) ) { throw new RuntimeException( 'Excluded content was returned.' ); }
}
$result = $callback( array( 'id' => 1, 'include_content' => true, 'include_meta' => true ) );
if ( 'native hook content' !== $result['content'] || 'native block content' !== $result['post_content'] || 'native hook content' !== $result['meta']['_generate_element_content'] ) { throw new RuntimeException( 'Requested content was lost.' ); }
$GLOBALS['element_type'] = 'block';
$result = $callback( array( 'id' => 1, 'include_content' => true, 'include_meta' => true ) );
if ( 'native block content' !== $result['content'] || 'native hook content' !== $result['meta']['_generate_element_content'] ) { throw new RuntimeException( 'Block content must come from the post field.' ); }
echo "Element content selection: 4 cases passed.\n";
