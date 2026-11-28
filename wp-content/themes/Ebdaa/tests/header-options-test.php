<?php

$theme_dir = dirname( __DIR__ );

$GLOBALS['ebdaa_test'] = array(
	'options_pages' => array(),
	'field_groups'  => array(),
	'values'        => array(),
	'post_ids'      => array(),
	'selectors'     => array(),
);

function add_action( $hook, $callback ) {
}

function acf_add_options_page( $args ) {
	$GLOBALS['ebdaa_test']['options_pages'][ $args['menu_slug'] ] = $args;
}

function acf_add_local_field_group( $args ) {
	$GLOBALS['ebdaa_test']['field_groups'][ $args['title'] ] = $args;
}

function get_field( $selector, $post_id = false ) {
	$GLOBALS['ebdaa_test']['post_ids'][]  = $post_id;
	$GLOBALS['ebdaa_test']['selectors'][] = $selector;

	$name = strpos( $selector, 'field_' ) === 0 ? substr( $selector, strlen( 'field_' ) ) : $selector;

	return array_key_exists( $name, $GLOBALS['ebdaa_test']['values'] ) ? $GLOBALS['ebdaa_test']['values'][ $name ] : null;
}

function esc_html( $value ) {
	return htmlspecialchars( (string) $value, ENT_QUOTES, 'UTF-8' );
}

function esc_attr( $value ) {
	return htmlspecialchars( (string) $value, ENT_QUOTES, 'UTF-8' );
}

function esc_url( $value ) {
	$value = (string) $value;

	if ( strpos( $value, 'javascript:' ) === 0 ) {
		return '';
	}

	return htmlspecialchars( $value, ENT_QUOTES, 'UTF-8' );
}

function get_template_directory_uri() {
	return 'https://example.test/wp-content/themes/Ebdaa';
}

function is_page_template( $template ) {
	return false;
}

function is_singular( $post_type = '' ) {
	return false;
}

function get_query_var( $var ) {
	return '';
}

function wp_head() {
}

require $theme_dir . '/functions.php';

$failures = array();

function check( $condition, $message ) {
	global $failures;

	if ( ! $condition ) {
		$failures[] = $message;
	}

	echo ( $condition ? 'PASS ' : 'FAIL ' ) . $message . PHP_EOL;
}

$page = isset( $GLOBALS['ebdaa_test']['options_pages']['header-setting'] ) ? $GLOBALS['ebdaa_test']['options_pages']['header-setting'] : array();

check( isset( $page['page_title'] ) && $page['page_title'] === 'Header Setting', 'options page title is Header Setting' );
check( isset( $page['menu_title'] ) && $page['menu_title'] === 'اعدادات الهيدر', 'options page appears in the admin sidebar as اعدادات الهيدر' );
check( isset( $page['menu_slug'] ) && $page['menu_slug'] === 'header-setting', 'options page slug is header-setting' );
check( isset( $page['capability'] ) && $page['capability'] === 'edit_posts', 'options page is available to editors' );
check( isset( $page['redirect'] ) && $page['redirect'] === false, 'options page opens its own settings screen' );

$group = isset( $GLOBALS['ebdaa_test']['field_groups']['Header Setting'] ) ? $GLOBALS['ebdaa_test']['field_groups']['Header Setting'] : array();

check( is_array( $group ) && ! empty( $group ), 'Header Setting field group is registered' );
check( isset( $group['title'] ) && $group['title'] === 'Header Setting', 'field group is titled Header Setting' );

$names = isset( $group['fields'] ) ? array_column( $group['fields'], 'name' ) : array();

foreach ( array( 'header_logo', 'header_link', 'header_link_name' ) as $name ) {
	check( in_array( $name, $names, true ), "field {$name} is registered" );
}

$fields_by_name = array();

foreach ( isset( $group['fields'] ) ? $group['fields'] : array() as $field ) {
	$fields_by_name[ $field['name'] ] = $field;
}

check(
	isset( $fields_by_name['header_logo']['type'] ) && $fields_by_name['header_logo']['type'] === 'image',
	'header logo uses the native image upload field, not a path text field'
);
check(
	isset( $fields_by_name['header_logo']['return_format'] ) && $fields_by_name['header_logo']['return_format'] === 'url',
	'header logo returns the uploaded image URL'
);
check(
	isset( $fields_by_name['header_logo'] ) && ! array_key_exists( 'default_value', $fields_by_name['header_logo'] ),
	'header logo has no hardcoded path default'
);

foreach ( array( 'header_link', 'header_link_name' ) as $name ) {
	check(
		isset( $fields_by_name[ $name ]['type'] ) && $fields_by_name[ $name ]['type'] === 'text',
		"{$name} uses an editable text field"
	);
}

$location = isset( $group['location'][0][0] ) ? $group['location'][0][0] : array();

check(
	isset( $location['param'], $location['value'] ) && $location['param'] === 'options_page' && $location['value'] === 'header-setting',
	'field group is attached to the Header Setting options page'
);

if ( $failures ) {
	echo count( $failures ) . ' test(s) failed.' . PHP_EOL;
	exit( 1 );
}

echo 'All header option tests passed.' . PHP_EOL;
