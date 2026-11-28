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

function wp_footer() {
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

$page = isset( $GLOBALS['ebdaa_test']['options_pages']['footer-setting'] ) ? $GLOBALS['ebdaa_test']['options_pages']['footer-setting'] : array();

check( isset( $page['page_title'] ) && $page['page_title'] === 'Footer Setting', 'options page title is Footer Setting' );
check( isset( $page['menu_title'] ) && $page['menu_title'] === 'اعدادات الفوتر', 'options page appears in the admin sidebar as اعدادات الفوتر' );
check( isset( $page['menu_slug'] ) && $page['menu_slug'] === 'footer-setting', 'options page slug is footer-setting' );
check( isset( $page['capability'] ) && $page['capability'] === 'edit_posts', 'options page is available to editors' );
check( isset( $page['redirect'] ) && $page['redirect'] === false, 'options page opens its own settings screen' );

$group = isset( $GLOBALS['ebdaa_test']['field_groups']['Footer Setting'] ) ? $GLOBALS['ebdaa_test']['field_groups']['Footer Setting'] : array();

check( is_array( $group ) && ! empty( $group ), 'Footer Setting field group is registered' );
check( isset( $group['key'] ) && $group['key'] === 'group_footer_setting', 'field group has a unique key' );
check( isset( $group['title'] ) && $group['title'] === 'Footer Setting', 'field group is titled Footer Setting' );

$names = isset( $group['fields'] ) ? array_column( $group['fields'], 'name' ) : array();

foreach ( array( 'footer_logo', 'footer_link', 'footer_link_name' ) as $name ) {
	check( in_array( $name, $names, true ), "field {$name} is registered" );
}

$fields_by_name = array();

foreach ( isset( $group['fields'] ) ? $group['fields'] : array() as $field ) {
	$fields_by_name[ $field['name'] ] = $field;
}

check(
	isset( $fields_by_name['footer_logo']['type'] ) && $fields_by_name['footer_logo']['type'] === 'image',
	'footer logo uses the native image upload field, not a path text field'
);
check(
	isset( $fields_by_name['footer_logo']['return_format'] ) && $fields_by_name['footer_logo']['return_format'] === 'url',
	'footer logo returns the uploaded image URL'
);
check(
	isset( $fields_by_name['footer_logo'] ) && ! array_key_exists( 'default_value', $fields_by_name['footer_logo'] ),
	'footer logo has no hardcoded path default'
);

foreach ( array( 'footer_link', 'footer_link_name' ) as $name ) {
	check(
		isset( $fields_by_name[ $name ]['type'] ) && $fields_by_name[ $name ]['type'] === 'text',
		"{$name} uses an editable text field"
	);
}

$location = isset( $group['location'][0][0] ) ? $group['location'][0][0] : array();

check(
	isset( $location['param'], $location['value'] ) && $location['param'] === 'options_page' && $location['value'] === 'footer-setting',
	'field group is attached to the Footer Setting options page'
);

$GLOBALS['ebdaa_test']['values'] = array(
	'footer_logo'      => 'https://example.test/wp-content/uploads/2026/11/uploaded-logo.webp',
	'footer_link'      => '#test-footer',
	'footer_link_name' => 'TEST footer name',
);

ob_start();
include $theme_dir . '/footer.php';
$html = ob_get_clean();

foreach ( $GLOBALS['ebdaa_test']['values'] as $value ) {
	check( strpos( $html, $value ) !== false, "footer template renders option value {$value}" );
}

check( count( $GLOBALS['ebdaa_test']['post_ids'] ) === 3, 'footer template reads every field from the options page' );
check(
	count( array_filter( $GLOBALS['ebdaa_test']['selectors'], function ( $selector ) {
		return strpos( $selector, 'field_' ) === 0;
	} ) ) === 3,
	'footer template resolves fields by their ACF keys'
);
check(
	count( array_unique( $GLOBALS['ebdaa_test']['post_ids'] ) ) === 1 && $GLOBALS['ebdaa_test']['post_ids'][0] === 'options',
	'footer template resolves fields with the options post id'
);
check(
	strpos( $html, 'src="https://example.test/wp-content/uploads/2026/11/uploaded-logo.webp"' ) !== false,
	'footer template uses the uploaded logo as the img src'
);
check( strpos( $html, 'href="#test-footer"' ) !== false, 'footer template uses the configured link for the logo' );
check( strpos( $html, 'alt="TEST footer name"' ) !== false, 'footer template uses the configured link name as the alt text' );
check( strpos( $html, 'assets/img/logo.webp' ) === false, 'footer logo is no longer hardcoded' );

$GLOBALS['ebdaa_test']['post_ids']  = array();
$GLOBALS['ebdaa_test']['selectors'] = array();
$GLOBALS['ebdaa_test']['values']    = array(
	'footer_logo'      => '" onerror="alert(1)',
	'footer_link'      => 'javascript:alert(1)',
	'footer_link_name' => '<script>alert(1)</script>',
);

ob_start();
include $theme_dir . '/footer.php';
$escaped_html = ob_get_clean();

check( strpos( $escaped_html, '&lt;script&gt;' ) !== false, 'option values are escaped before rendering' );
check( strpos( $escaped_html, '<script>' ) === false, 'option values cannot inject markup into the footer' );
check( strpos( $escaped_html, 'href=""' ) !== false, 'javascript: links are not rendered as href values' );
check( strpos( $escaped_html, 'onerror="alert(1)"' ) === false, 'logo value cannot break out of the src attribute' );

$defaults = array();

foreach ( isset( $group['fields'] ) ? $group['fields'] : array() as $field ) {
	if ( array_key_exists( 'default_value', $field ) ) {
		$defaults[ $field['name'] ] = $field['default_value'];
	}
}

$GLOBALS['ebdaa_test']['values'] = $defaults;

ob_start();
include $theme_dir . '/footer.php';
$default_html = ob_get_clean();

foreach ( array( 'href="#home"><img', 'alt="إبداع"' ) as $text ) {
	check( strpos( $default_html, $text ) !== false, "default option value preserves original content: {$text}" );
}

if ( $failures ) {
	echo count( $failures ) . ' test(s) failed.' . PHP_EOL;
	exit( 1 );
}

echo 'All footer option tests passed.' . PHP_EOL;
