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

$GLOBALS['ebdaa_test']['values'] = array(
	'header_logo'      => 'https://example.test/wp-content/uploads/2026/11/uploaded-logo.webp',
	'header_link'      => 'https://example.test/custom-home',
	'header_link_name' => 'TEST logo name',
);

ob_start();
include $theme_dir . '/header.php';
$html = ob_get_clean();

check(
	strpos( $html, 'src="https://example.test/wp-content/uploads/2026/11/uploaded-logo.webp"' ) !== false,
	'header renders the uploaded logo URL as the img src'
);
check(
	strpos( $html, 'href="https://example.test/custom-home"' ) !== false,
	'header renders the link option as the logo anchor href'
);
check(
	strpos( $html, 'alt="TEST logo name"' ) !== false,
	'header renders the link name option as the logo alt text'
);
check( strpos( $html, 'src="assets/img/logo.webp"' ) === false, 'header no longer hardcodes the logo path' );
check(
	strpos( $html, 'alt="شعار إبداع للتسويق والتطوير التقني"' ) === false,
	'header no longer hardcodes the logo alt text'
);
check( count( $GLOBALS['ebdaa_test']['post_ids'] ) === 3, 'header reads every field from the options page' );
check(
	count( array_filter( $GLOBALS['ebdaa_test']['selectors'], function ( $selector ) {
		return strpos( $selector, 'field_' ) === 0;
	} ) ) === 3,
	'header resolves fields by their ACF keys'
);
check(
	count( array_unique( $GLOBALS['ebdaa_test']['post_ids'] ) ) === 1 && $GLOBALS['ebdaa_test']['post_ids'][0] === 'options',
	'header resolves fields with the options post id'
);

$GLOBALS['ebdaa_test']['post_ids']  = array();
$GLOBALS['ebdaa_test']['selectors'] = array();
$GLOBALS['ebdaa_test']['values']    = array(
	'header_logo'      => 'javascript:alert(1)',
	'header_link'      => 'javascript:alert(1)',
	'header_link_name' => '<script>alert(1)</script>',
);

ob_start();
include $theme_dir . '/header.php';
$escaped_html = ob_get_clean();

check( strpos( $escaped_html, '<script>alert(1)</script>' ) === false, 'option values cannot inject markup into the header' );
check( strpos( $escaped_html, 'javascript:alert(1)' ) === false, 'unsafe logo and link URLs are not rendered' );
check(
	strpos( $escaped_html, 'alt="&lt;script&gt;alert(1)&lt;/script&gt;"' ) !== false,
	'link name is escaped before rendering'
);

$GLOBALS['ebdaa_test']['values'] = array(
	'header_link'      => '#home',
	'header_link_name' => 'شعار إبداع للتسويق والتطوير التقني',
);

ob_start();
include $theme_dir . '/header.php';
$no_logo_html = ob_get_clean();

check( strpos( $no_logo_html, '<img' ) === false, 'no placeholder logo is rendered when no logo is uploaded' );
check( strpos( $no_logo_html, 'class="wrap nav"' ) !== false, 'header navigation markup is preserved' );

$defaults = array();

foreach ( isset( $group['fields'] ) ? $group['fields'] : array() as $field ) {
	if ( array_key_exists( 'default_value', $field ) ) {
		$defaults[ $field['name'] ] = $field['default_value'];
	}
}

check( isset( $defaults['header_link'] ) && $defaults['header_link'] === '#home', 'link default preserves the original home link' );
check(
	isset( $defaults['header_link_name'] ) && $defaults['header_link_name'] === 'شعار إبداع للتسويق والتطوير التقني',
	'link name default preserves the original alt text'
);

$index_source = file_get_contents( $theme_dir . '/index.php' );

check( strpos( $index_source, 'get_header()' ) !== false, 'front page loads the header' );

if ( $failures ) {
	echo count( $failures ) . ' test(s) failed.' . PHP_EOL;
	exit( 1 );
}

echo 'All header option tests passed.' . PHP_EOL;
