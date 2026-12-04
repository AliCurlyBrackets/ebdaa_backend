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

	if ( '' === $value || strpos( $value, 'javascript:' ) === 0 ) {
		return '';
	}

	if ( strpos( $value, ':' ) === false && ! in_array( $value[0], array( '/', '#', '?' ), true ) && ! preg_match( '/^[a-z0-9-]+?\.php/i', $value ) ) {
		return 'http://' . $value;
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

function be_header_sub_fields( $field ) {
	$sub_fields = array();

	foreach ( isset( $field['sub_fields'] ) ? $field['sub_fields'] : array() as $sub_field ) {
		$sub_fields[ $sub_field['name'] ] = $sub_field;
	}

	return $sub_fields;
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

foreach ( array( 'header_link', 'header_link_name', 'header_button_label', 'header_button_link' ) as $name ) {
	check(
		isset( $fields_by_name[ $name ]['type'] ) && $fields_by_name[ $name ]['type'] === 'text',
		"{$name} uses an editable text field"
	);
}

check(
	isset( $fields_by_name['header_nav_links']['type'] ) && $fields_by_name['header_nav_links']['type'] === 'repeater',
	'header navigation links are editable in a repeater'
);
$nav_link_fields = be_header_sub_fields( isset( $fields_by_name['header_nav_links'] ) ? $fields_by_name['header_nav_links'] : array() );
check( isset( $nav_link_fields['label'] ), 'each header navigation link has an editable name' );
check( isset( $nav_link_fields['url'] ), 'each header navigation link has an editable URL' );

$location = isset( $group['location'][0][0] ) ? $group['location'][0][0] : array();

check(
	isset( $location['param'], $location['value'] ) && $location['param'] === 'options_page' && $location['value'] === 'header-setting',
	'field group is attached to the Header Setting options page'
);

$GLOBALS['ebdaa_test']['values'] = array(
	'header_logo'         => 'https://example.test/wp-content/uploads/2026/11/uploaded-logo.webp',
	'header_link'         => 'https://example.test/custom-home',
	'header_link_name'    => 'TEST logo name',
	'header_nav_links'    => array(
		array( 'label' => 'TEST nav one', 'url' => '#nav-one' ),
		array( 'label' => 'TEST nav two', 'url' => 'https://example.test/nav-two' ),
	),
	'header_button_label' => 'TEST button label',
	'header_button_link'  => 'https://example.test/custom-button',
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
check( count( $GLOBALS['ebdaa_test']['post_ids'] ) === 6, 'header reads every field from the options page' );
check(
	count( array_filter( $GLOBALS['ebdaa_test']['selectors'], function ( $selector ) {
		return strpos( $selector, 'field_' ) === 0;
	} ) ) === 6,
	'header resolves fields by their ACF keys'
);
check(
	count( array_unique( $GLOBALS['ebdaa_test']['post_ids'] ) ) === 1 && $GLOBALS['ebdaa_test']['post_ids'][0] === 'options',
	'header resolves fields with the options post id'
);

foreach ( $GLOBALS['ebdaa_test']['values']['header_nav_links'] as $nav_link ) {
	check( strpos( $html, 'href="' . $nav_link['url'] . '">' . $nav_link['label'] ) !== false, "header navigation link {$nav_link['label']} renders its name and URL" );
}
check(
	strpos( $html, 'href="https://example.test/custom-button">TEST button label</a>' ) !== false,
	'header renders the button label and link from the options page'
);
check( substr_count( $html, '<li><a' ) === 2, 'header renders one list item per configured navigation link' );
check(
	strpos( $html, '<a class="btn pri" target="_blank" rel="noopener noreferrer" href="https://example.test/custom-button">TEST button label</a>' ) !== false,
	'portfolio button opens in a new tab'
);
check( substr_count( $html, 'target="_blank"' ) === 1, 'only the portfolio button opens in a new tab' );

$GLOBALS['ebdaa_test']['post_ids']  = array();
$GLOBALS['ebdaa_test']['selectors'] = array();
$GLOBALS['ebdaa_test']['values']    = array(
	'header_logo'         => 'javascript:alert(1)',
	'header_link'         => 'javascript:alert(1)',
	'header_link_name'    => '<script>alert(1)</script>',
	'header_nav_links'    => array(
		array( 'label' => '<script>alert(2)</script>', 'url' => 'javascript:alert(2)' ),
	),
	'header_button_label' => '<script>alert(3)</script>',
	'header_button_link'  => 'javascript:alert(3)',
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
check( strpos( $escaped_html, '<script>' ) === false, 'navigation and button values cannot inject markup into the header' );
check(
	strpos( $escaped_html, '&lt;script&gt;alert(2)&lt;/script&gt;' ) !== false,
	'navigation link names are escaped before rendering'
);
check(
	strpos( $escaped_html, '&lt;script&gt;alert(3)&lt;/script&gt;' ) !== false,
	'button label is escaped before rendering'
);
check( substr_count( $escaped_html, 'href=""' ) === 3, 'javascript: URLs in logo, navigation and button links are not rendered as href values' );

$GLOBALS['ebdaa_test']['values'] = array(
	'header_logo'         => '',
	'header_link'         => '#home',
	'header_link_name'    => 'شعار إبداع للتسويق والتطوير التقني',
	'header_nav_links'    => array( array( 'label' => 'TEST nav', 'url' => '#test-nav' ) ),
	'header_button_label' => 'TEST button',
	'header_button_link'  => '#test-button',
);

ob_start();
include $theme_dir . '/header.php';
$no_logo_html = ob_get_clean();

check( strpos( $no_logo_html, '<img' ) === false, 'no placeholder logo is rendered when no logo is uploaded' );
check( strpos( $no_logo_html, 'class="wrap nav"' ) !== false, 'header navigation markup is preserved' );
check( strpos( $no_logo_html, 'href="#test-nav">TEST nav</a>' ) !== false, 'navigation still renders when no logo is uploaded' );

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
check(
	isset( $defaults['header_button_label'] ) && $defaults['header_button_label'] === '▦ عرض البورتفوليو',
	'button label default preserves the original button text'
);
check(
	isset( $defaults['header_button_link'] ) && $defaults['header_button_link'] === '#works',
	'button link default preserves the original button URL'
);
check( function_exists( 'be_header_default_nav_links' ), 'header provides default navigation links' );

$GLOBALS['ebdaa_test']['values'] = array(
	'header_logo'         => '',
	'header_link'         => $defaults['header_link'],
	'header_link_name'    => $defaults['header_link_name'],
	'header_nav_links'    => function_exists( 'be_header_default_nav_links' ) ? be_header_default_nav_links() : array(),
	'header_button_label' => $defaults['header_button_label'],
	'header_button_link'  => $defaults['header_button_link'],
);

ob_start();
include $theme_dir . '/header.php';
$default_html = ob_get_clean();

foreach ( array( 'الرئيسية', 'خدماتنا', 'أعمالنا', 'من نحن', 'عملاؤنا', 'الباقات', 'المدونة', 'الأسئلة الشائعة', 'تواصل معنا' ) as $text ) {
	check( strpos( $default_html, '>' . $text . '</a>' ) !== false, "default header preserves navigation link {$text}" );
}
foreach ( array( '#home', 'services.html', '#works', '#about', '#clients', '#pricing', 'blog.html', '#faq', '#contact' ) as $href ) {
	check( strpos( $default_html, 'href="' . $href . '"' ) !== false, "default header preserves navigation URL {$href}" );
}
check( substr_count( $default_html, '<li><a' ) === 9, 'defaults render the nine original navigation links' );
check( strpos( $default_html, 'class="on"' ) !== false, 'first navigation link keeps its active class' );
check(
	strpos( $default_html, 'href="services.html">خدماتنا</a>' ) !== false,
	'relative navigation URLs keep their original path'
);
check(
	strpos( $default_html, 'href="blog.html">المدونة</a>' ) !== false,
	'relative blog URL keeps its original path'
);
check(
	strpos( $default_html, 'href="#works">▦ عرض البورتفوليو</a>' ) !== false,
	'default button preserves the original link and label'
);
check(
	strpos( $default_html, '<a class="btn pri" target="_blank" rel="noopener noreferrer" href="#works">▦ عرض البورتفوليو</a>' ) !== false,
	'default portfolio button opens in a new tab'
);

$header_source = file_get_contents( $theme_dir . '/header.php' );

foreach ( array( '<li><a class="on" href="#home">الرئيسية</a></li>', 'href="services.html">خدماتنا', 'href="#works">▦ عرض البورتفوليو</a>' ) as $hardcoded ) {
	check( strpos( $header_source, $hardcoded ) === false, "header template no longer hardcodes {$hardcoded}" );
}

$index_source = file_get_contents( $theme_dir . '/index.php' );

check( strpos( $index_source, 'get_header()' ) !== false, 'front page loads the header' );

if ( $failures ) {
	echo count( $failures ) . ' test(s) failed.' . PHP_EOL;
	exit( 1 );
}

echo 'All header option tests passed.' . PHP_EOL;
