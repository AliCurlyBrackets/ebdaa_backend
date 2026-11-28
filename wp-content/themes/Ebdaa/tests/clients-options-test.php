<?php

$theme_dir = dirname( __DIR__ );

$GLOBALS['ebdaa_test'] = array(
	'options_page'   => null,
	'options_pages'  => array(),
	'field_group'    => null,
	'field_groups'   => array(),
	'values'         => array(),
	'actions'        => array(),
	'post_ids'       => array(),
	'selectors'      => array(),
);

function add_action( $hook, $callback ) {
	$GLOBALS['ebdaa_test']['actions'][ $hook ][] = $callback;
}

function acf_add_options_page( $args ) {
	if ( null === $GLOBALS['ebdaa_test']['options_page'] ) {
		$GLOBALS['ebdaa_test']['options_page'] = $args;
	}

	$GLOBALS['ebdaa_test']['options_pages'][ $args['menu_slug'] ] = $args;
}

function acf_add_local_field_group( $args ) {
	if ( null === $GLOBALS['ebdaa_test']['field_group'] ) {
		$GLOBALS['ebdaa_test']['field_group'] = $args;
	}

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

require $theme_dir . '/functions.php';

$failures = array();

function check( $condition, $message ) {
	global $failures;

	if ( ! $condition ) {
		$failures[] = $message;
	}

	echo ( $condition ? 'PASS ' : 'FAIL ' ) . $message . PHP_EOL;
}

$page = isset( $GLOBALS['ebdaa_test']['options_pages']['clients'] ) ? $GLOBALS['ebdaa_test']['options_pages']['clients'] : array();

check( isset( $page['page_title'] ) && $page['page_title'] === 'Clients', 'options page title is Clients' );
check( isset( $page['menu_title'] ) && $page['menu_title'] === 'عملاؤنا', 'options page appears in the admin sidebar as عملاؤنا' );
check( isset( $page['menu_slug'] ) && $page['menu_slug'] === 'clients', 'options page slug is clients' );
check( isset( $page['redirect'] ) && $page['redirect'] === false, 'options page opens its own settings screen' );

$group = isset( $GLOBALS['ebdaa_test']['field_groups']['Clients'] ) ? $GLOBALS['ebdaa_test']['field_groups']['Clients'] : array();

check( is_array( $group ) && ! empty( $group ), 'Clients field group is registered' );
check( isset( $group['title'] ) && $group['title'] === 'Clients', 'field group is titled Clients' );

$names = isset( $group['fields'] ) ? array_column( $group['fields'], 'name' ) : array();

foreach ( array( 'clients_tag', 'clients_title', 'clients_items' ) as $name ) {
	check( in_array( $name, $names, true ), "field {$name} is registered" );
}

$fields_by_name = array();

foreach ( isset( $group['fields'] ) ? $group['fields'] : array() as $field ) {
	$fields_by_name[ $field['name'] ] = $field;
}

foreach ( array( 'clients_tag', 'clients_title' ) as $name ) {
	check(
		isset( $fields_by_name[ $name ]['type'] ) && $fields_by_name[ $name ]['type'] === 'text',
		"{$name} uses an editable text field"
	);
}

check(
	isset( $fields_by_name['clients_items']['type'] ) && $fields_by_name['clients_items']['type'] === 'repeater',
	'client entries are editable in a repeater'
);

$sub_fields = isset( $fields_by_name['clients_items']['sub_fields'] ) ? $fields_by_name['clients_items']['sub_fields'] : array();
$sub_by_name = array();

foreach ( $sub_fields as $field ) {
	$sub_by_name[ $field['name'] ] = $field;
}

foreach ( array( 'name', 'industry' ) as $name ) {
	check(
		isset( $sub_by_name[ $name ]['type'] ) && $sub_by_name[ $name ]['type'] === 'text',
		"client {$name} uses an editable text field"
	);
}

check(
	isset( $sub_by_name['logo']['type'] ) && $sub_by_name['logo']['type'] === 'image',
	'client logo uses the native image upload field, not a path text field'
);
check(
	isset( $sub_by_name['logo']['return_format'] ) && $sub_by_name['logo']['return_format'] === 'url',
	'client logo returns the uploaded image URL'
);
check(
	isset( $sub_by_name['logo'] ) && ! array_key_exists( 'default_value', $sub_by_name['logo'] ),
	'client logo has no hardcoded path default'
);

$location = isset( $group['location'][0][0] ) ? $group['location'][0][0] : array();

check(
	isset( $location['param'], $location['value'] ) && $location['param'] === 'options_page' && $location['value'] === 'clients',
	'field group is attached to the Clients options page'
);

$GLOBALS['ebdaa_test']['values'] = array(
	'clients_tag'   => 'TEST tag',
	'clients_title' => 'TEST title',
	'clients_items' => array(
		array( 'name' => 'TEST client one', 'industry' => 'TEST industry one', 'logo' => 'https://example.test/wp-content/uploads/logo-one.svg' ),
		array( 'name' => 'TEST client two', 'industry' => 'TEST industry two', 'logo' => 'https://example.test/wp-content/uploads/logo-two.svg' ),
	),
);

ob_start();
include $theme_dir . '/template-parts/clients.php';
$html = ob_get_clean();

check( strpos( $html, 'TEST tag' ) !== false, 'clients template renders the option tag' );
check( strpos( $html, 'TEST title' ) !== false, 'clients template renders the option title' );
check( strpos( $html, 'TEST client one' ) !== false, 'clients template renders the option client name' );
check( strpos( $html, 'TEST industry two' ) !== false, 'clients template renders the option client industry' );
check( strpos( $html, 'src="https://example.test/wp-content/uploads/logo-one.svg"' ) !== false, 'clients template renders the uploaded logo URL' );
check( substr_count( $html, '<div class="cc' ) === 2, 'clients template renders one card per option entry' );
check( count( $GLOBALS['ebdaa_test']['post_ids'] ) === 3, 'clients template reads every field from the options page' );
check(
	count( array_filter( $GLOBALS['ebdaa_test']['selectors'], function ( $selector ) {
		return strpos( $selector, 'field_' ) === 0;
	} ) ) === 3,
	'clients template resolves fields by their ACF keys'
);
check(
	count( array_unique( $GLOBALS['ebdaa_test']['post_ids'] ) ) === 1 && $GLOBALS['ebdaa_test']['post_ids'][0] === 'options',
	'clients template resolves fields with the options post id'
);
check( strpos( $html, 'عملاؤنا' ) === false, 'clients tag is no longer hardcoded' );
check( strpos( $html, 'نفخر بالعمل مع أفضل العملاء' ) === false, 'clients title is no longer hardcoded' );
check( strpos( $html, 'SkyTech' ) === false, 'hardcoded client data is no longer in the template' );
check( strpos( $html, 'id="ctr"' ) !== false, 'clients template keeps the slider container' );

$GLOBALS['ebdaa_test']['post_ids']  = array();
$GLOBALS['ebdaa_test']['selectors'] = array();
$GLOBALS['ebdaa_test']['values']    = array(
	'clients_title' => '<script>alert(1)</script>',
	'clients_items' => array(
		array( 'name' => '<script>alert(1)</script>', 'industry' => '<b>bad</b>', 'logo' => 'javascript:alert(1)' ),
	),
);

ob_start();
include $theme_dir . '/template-parts/clients.php';
$escaped_html = ob_get_clean();

check( strpos( $escaped_html, '&lt;script&gt;' ) !== false, 'option values are escaped before rendering' );
check( strpos( $escaped_html, '<script>alert(1)</script>' ) === false, 'option values cannot inject markup into the template' );
check( strpos( $escaped_html, 'javascript:alert(1)' ) === false, 'unsafe logo URLs are not rendered' );

$defaults = array();

foreach ( isset( $group['fields'] ) ? $group['fields'] : array() as $field ) {
	if ( array_key_exists( 'default_value', $field ) ) {
		$defaults[ $field['name'] ] = $field['default_value'];
	}
}

$GLOBALS['ebdaa_test']['values'] = $defaults;

ob_start();
include $theme_dir . '/template-parts/clients.php';
$default_html = ob_get_clean();

foreach ( array(
	'عملاؤنا',
	'نفخر بالعمل مع أفضل العملاء',
) as $text ) {
	check( strpos( $default_html, $text ) !== false, "default option value preserves original content: {$text}" );
}

check( strpos( $default_html, '<img' ) === false, 'no placeholder logos are rendered when no logos are uploaded' );

$index_source = file_get_contents( $theme_dir . '/index.php' );

check( strpos( $index_source, 'template-parts/clients"' ) !== false, 'front page loads the option-backed clients template part' );

if ( $failures ) {
	echo count( $failures ) . ' test(s) failed.' . PHP_EOL;
	exit( 1 );
}

echo 'All clients option tests passed.' . PHP_EOL;
