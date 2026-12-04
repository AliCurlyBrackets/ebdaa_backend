<?php

$theme_dir = dirname( __DIR__ );

$GLOBALS['ebdaa_test'] = array(
	'options_pages' => array(),
	'field_groups'  => array(),
);

function add_action( $hook, $callback ) {
}

function acf_add_options_page( $args ) {
	$GLOBALS['ebdaa_test']['options_pages'][ $args['menu_slug'] ] = $args;
}

function acf_add_local_field_group( $args ) {
	$GLOBALS['ebdaa_test']['field_groups'][ $args['title'] ] = $args;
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

$page = isset( $GLOBALS['ebdaa_test']['options_pages']['popup'] ) ? $GLOBALS['ebdaa_test']['options_pages']['popup'] : array();

check( isset( $page['page_title'] ) && $page['page_title'] === 'Popup', 'options page title is Popup' );
check( isset( $page['menu_title'] ) && $page['menu_title'] === 'بوب اب اعلاني', 'options page appears in the dashboard as بوب اب اعلاني' );
check( isset( $page['menu_slug'] ) && $page['menu_slug'] === 'popup', 'options page slug is popup' );
check( isset( $page['capability'] ) && $page['capability'] === 'edit_posts', 'options page is available to editors' );
check( isset( $page['redirect'] ) && $page['redirect'] === false, 'options page opens its own settings screen' );

$group = isset( $GLOBALS['ebdaa_test']['field_groups']['Popup'] ) ? $GLOBALS['ebdaa_test']['field_groups']['Popup'] : array();

check( is_array( $group ) && ! empty( $group ), 'Popup field group is registered' );
check( isset( $group['key'] ) && $group['key'] === 'group_popup', 'field group has a unique key' );
check( isset( $group['title'] ) && $group['title'] === 'Popup', 'field group is titled Popup' );

$fields_by_name = array();

foreach ( isset( $group['fields'] ) ? $group['fields'] : array() as $field ) {
	$fields_by_name[ $field['name'] ] = $field;
}

check( isset( $fields_by_name['popup_image'] ), 'popup_image field is registered' );
check(
	isset( $fields_by_name['popup_image']['type'] ) && $fields_by_name['popup_image']['type'] === 'image',
	'popup image uses the native image upload field, not a path text field'
);
check(
	isset( $fields_by_name['popup_image']['return_format'] ) && $fields_by_name['popup_image']['return_format'] === 'url',
	'popup image returns the uploaded image URL'
);
check(
	isset( $fields_by_name['popup_image'] ) && ! array_key_exists( 'default_value', $fields_by_name['popup_image'] ),
	'popup image has no hardcoded path default'
);

$location = isset( $group['location'][0][0] ) ? $group['location'][0][0] : array();

check(
	isset( $location['param'], $location['value'] ) && $location['param'] === 'options_page' && $location['value'] === 'popup',
	'field group is attached to the Popup options page'
);

if ( $failures ) {
	echo count( $failures ) . ' test(s) failed.' . PHP_EOL;
	exit( 1 );
}

echo 'All popup option tests passed.' . PHP_EOL;
