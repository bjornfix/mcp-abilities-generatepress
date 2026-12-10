<?php
/**
 * Exercise Element content through registered abilities and the native editor endpoint.
 * Run on a WordPress development site with GP Premium Elements enabled.
 */

$admin_ids = get_users( array( 'role' => 'administrator', 'number' => 1, 'orderby' => 'ID', 'fields' => 'ID' ) );
if ( empty( $admin_ids ) || ! post_type_exists( 'gp_elements' ) ) {
	throw new RuntimeException( 'An administrator and native GeneratePress Elements are required.' );
}
wp_set_current_user( (int) $admin_ids[0] );

$call = static function ( string $action, array $input ): array {
	$ability = wp_get_ability( 'generatepress/' . $action );
	$result  = $ability ? $ability->execute( $input ) : null;
	if ( ! is_array( $result ) || empty( $result['success'] ) ) {
		throw new RuntimeException( $action . ' failed: ' . wp_json_encode( $result ) );
	}
	return $result;
};

$failures = array();
$check    = static function ( $expected, $actual, string $label ) use ( &$failures ): void {
	if ( $expected !== $actual ) {
		$failures[] = $label;
	}
};

$fixture = static function ( string $class_name ): string {
	$html = '<p class="' . esc_attr( $class_name ) . '">Element content fixture</p>';
	return serialize_block(
		array(
			'blockName'    => 'core/paragraph',
			'attrs'        => array( 'className' => $class_name ),
			'innerBlocks'  => array(),
			'innerContent' => array( $html ),
		)
	);
};

$get = static function ( int $id ) use ( $call ): array {
	return $call( 'get-element', array( 'id' => $id, 'include_content' => true, 'include_meta' => true ) );
};

$check_content = static function ( int $id, string $expected, string $label ) use ( $get, $check ): void {
	$result = $get( $id );
	$check( $expected, $result['content'], $label . ' ability content' );
	$check( $expected, $result['post_content'], $label . ' post content' );
	$check( $expected, $result['meta']['_generate_element_content'], $label . ' stored meta' );
};

$ids         = array();
$suffix      = wp_generate_password( 10, false, false );
$block_title = 'Element content regression ' . $suffix;

try {
	$first  = $fixture( 'example\first' );
	$second = $fixture( 'example\second' );
	$edited = $fixture( 'example\editor' );
	$block_id = $ids[] = $call(
		'create-element',
		array( 'title' => $block_title, 'status' => 'draft', 'element_type' => 'block', 'content' => $first )
	)['id'];
	$check_content( $block_id, $first, 'Create block' );
	$check( 'example\first', parse_blocks( $get( $block_id )['post_content'] )[0]['attrs']['className'] ?? null, 'Create preserves parsed block attributes' );
	$call( 'update-element', array( 'id' => $block_id, 'content' => $second ) );
	$check_content( $block_id, $second, 'Update block' );

	$route = rest_get_route_for_post( $block_id );
	if ( ! $route ) {
		throw new RuntimeException( 'Native Block Element editor route is unavailable.' );
	}
	$request = new WP_REST_Request( 'POST', $route );
	$request->set_param( 'content', $edited );
	$response = rest_do_request( $request );
	$check( 200, $response->get_status(), 'Native block editor save' );
	$check( $edited, $response->get_data()['content']['raw'] ?? null, 'Native editor response' );
	$after_edit = $get( $block_id );
	$check( $edited, $after_edit['content'], 'Read block after native edit' );
	$check( $second, $after_edit['meta']['_generate_element_content'], 'Native edit leaves legacy meta as stored' );
	$list = $call( 'list-elements', array( 'search' => $block_title, 'include_content' => true ) );
	$check( $edited, $list['elements'][0]['content'] ?? null, 'List block after native edit' );

	$call( 'update-element', array( 'id' => $block_id, 'content' => '' ) );
	$check_content( $block_id, '', 'Clear block' );

	$hook_body = '<span title="C:\Docs\Drafts">Hook \ text</span>';
	$hook_id = $ids[] = $call(
		'create-element',
		array( 'title' => 'Hook content regression ' . $suffix, 'status' => 'draft', 'element_type' => 'hook', 'content' => $hook_body )
	)['id'];
	$check_content( $hook_id, $hook_body, 'Create native hook' );
	$hook_update = $hook_body . ' \ updated';
	$call( 'update-element', array( 'id' => $hook_id, 'content' => $hook_update ) );
	$check_content( $hook_id, $hook_update, 'Update native hook' );
	$hook_meta = $hook_body . ' \ meta only';
	$call( 'update-element', array( 'id' => $hook_id, 'meta' => array( '_generate_element_content' => $hook_meta ) ) );
	$check( $hook_meta, $get( $hook_id )['content'], 'Native hook reads its saved meta' );
	$check( $hook_update, $get( $hook_id )['post_content'], 'Hook meta-only update preserves post field' );
	$hidden = $call( 'get-element', array( 'id' => $hook_id, 'include_content' => false, 'include_meta' => true ) );
	$check( array( '', '', false ), array( $hidden['content'], $hidden['post_content'], isset( $hidden['meta']['_generate_element_content'] ) ), 'Content opt-out' );
	$call( 'update-element', array( 'id' => $hook_id, 'content' => '' ) );
	$check_content( $hook_id, '', 'Clear native hook' );

	$upsert_input = array(
		'title'              => 'Block upsert regression ' . $suffix,
		'slug'               => 'element-upsert-' . strtolower( $suffix ),
		'status'             => 'draft',
		'block_type'         => 'content-template',
		'content'            => $first . "\n\n<!-- wp:post-content /-->",
		'display_conditions' => array( array( 'rule' => 'general:blog', 'object' => '' ) ),
	);
	$upserted = $call( 'upsert-block-element', $upsert_input );
	$ids[]    = $upserted['id'];
	$check_content( $upserted['id'], $upsert_input['content'], 'Upsert block' );
	$repeat = $call( 'upsert-block-element', $upsert_input );
	$check( array( $upserted['id'], 'unchanged' ), array( $repeat['id'], $repeat['action'] ), 'Repeated upsert' );

	if ( $failures ) {
		throw new RuntimeException( 'Failed: ' . implode( ', ', $failures ) );
	}

	echo "Element content passed for create, update, read, native editor save, and repeated upsert.\n";
} finally {
	foreach ( $ids as $id ) {
		wp_delete_post( $id, true );
	}
}
