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

function be_footer_sub_fields( $field ) {
	$sub_fields = array();

	foreach ( isset( $field['sub_fields'] ) ? $field['sub_fields'] : array() as $sub_field ) {
		$sub_fields[ $sub_field['name'] ] = $sub_field;
	}

	return $sub_fields;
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

$fields_by_name = array();

foreach ( isset( $group['fields'] ) ? $group['fields'] : array() as $field ) {
	$fields_by_name[ $field['name'] ] = $field;
}

foreach ( array( 'footer_logo', 'footer_link', 'footer_link_name', 'footer_quick_links', 'footer_services', 'footer_contact_email', 'footer_contact_phone', 'footer_social_links' ) as $name ) {
	check( isset( $fields_by_name[ $name ] ), "field {$name} is registered" );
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

foreach ( array( 'footer_link', 'footer_link_name', 'footer_contact_email', 'footer_contact_phone' ) as $name ) {
	check(
		isset( $fields_by_name[ $name ]['type'] ) && $fields_by_name[ $name ]['type'] === 'text',
		"{$name} uses an editable text field"
	);
}

check(
	isset( $fields_by_name['footer_quick_links']['type'] ) && $fields_by_name['footer_quick_links']['type'] === 'repeater',
	'quick links are editable in a repeater'
);
$quick_link_fields = be_footer_sub_fields( isset( $fields_by_name['footer_quick_links'] ) ? $fields_by_name['footer_quick_links'] : array() );
check( isset( $quick_link_fields['label'] ), 'each quick link has a name' );
check( isset( $quick_link_fields['url'] ), 'each quick link has a URL' );

check(
	isset( $fields_by_name['footer_services']['type'] ) && $fields_by_name['footer_services']['type'] === 'repeater',
	'footer services are editable in a repeater'
);
$service_fields = be_footer_sub_fields( isset( $fields_by_name['footer_services'] ) ? $fields_by_name['footer_services'] : array() );
check( isset( $service_fields['label'] ), 'each footer service has an editable name' );

check(
	isset( $fields_by_name['footer_social_links']['type'] ) && $fields_by_name['footer_social_links']['type'] === 'repeater',
	'social links are editable in a repeater'
);
$social_fields = be_footer_sub_fields( isset( $fields_by_name['footer_social_links'] ) ? $fields_by_name['footer_social_links'] : array() );
check( isset( $social_fields['label'] ), 'each social link has an editable name' );
check( isset( $social_fields['url'] ), 'each social link has an editable URL' );
check(
	isset( $social_fields['icon']['type'] ) && $social_fields['icon']['type'] === 'image',
	'social icons use the native image upload field, not a path text field'
);
check(
	isset( $social_fields['icon']['return_format'] ) && $social_fields['icon']['return_format'] === 'url',
	'social icons return the uploaded image URL'
);

$location = isset( $group['location'][0][0] ) ? $group['location'][0][0] : array();

check(
	isset( $location['param'], $location['value'] ) && $location['param'] === 'options_page' && $location['value'] === 'footer-setting',
	'field group is attached to the Footer Setting options page'
);

$GLOBALS['ebdaa_test']['values'] = array(
	'footer_logo'          => 'https://example.test/wp-content/uploads/2026/11/uploaded-logo.webp',
	'footer_link'          => '#test-footer',
	'footer_link_name'     => 'TEST footer name',
	'footer_quick_links'   => array(
		array( 'label' => 'TEST quick one', 'url' => '#quick-one' ),
		array( 'label' => 'TEST quick two', 'url' => '#quick-two' ),
	),
	'footer_services'      => array(
		array( 'label' => 'TEST service one' ),
		array( 'label' => 'TEST service two' ),
	),
	'footer_contact_email' => 'test.contact@example.test',
	'footer_contact_phone' => '+20 000 000 0000',
	'footer_social_links'  => array(
		array( 'label' => 'TEST social one', 'icon' => 'https://example.test/uploads/icon-one.webp', 'url' => 'https://social.test/one' ),
		array( 'label' => 'TEST social two', 'icon' => 'https://example.test/uploads/icon-two.webp', 'url' => 'https://social.test/two' ),
	),
);

ob_start();
include $theme_dir . '/footer.php';
$html = ob_get_clean();

foreach ( $GLOBALS['ebdaa_test']['values'] as $key => $value ) {
	if ( ! is_array( $value ) ) {
		check( strpos( $html, $value ) !== false, "footer template renders option value {$value}" );
	}
}

check( count( $GLOBALS['ebdaa_test']['post_ids'] ) === 8, 'footer template reads every field from the options page' );
check(
	count( array_filter( $GLOBALS['ebdaa_test']['selectors'], function ( $selector ) {
		return strpos( $selector, 'field_' ) === 0;
	} ) ) === 8,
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

foreach ( $GLOBALS['ebdaa_test']['values']['footer_quick_links'] as $quick_link ) {
	check( strpos( $html, 'href="' . $quick_link['url'] . '">' . $quick_link['label'] ) !== false, "quick link {$quick_link['label']} renders its name and URL" );
}
foreach ( $GLOBALS['ebdaa_test']['values']['footer_services'] as $service ) {
	check( strpos( $html, $service['label'] ) !== false, "service {$service['label']} is rendered" );
}
foreach ( $GLOBALS['ebdaa_test']['values']['footer_social_links'] as $social ) {
	check( strpos( $html, 'src="' . $social['icon'] . '"' ) !== false, "social icon {$social['label']} is rendered as an uploaded image" );
	check( strpos( $html, 'alt="' . $social['label'] . '"' ) !== false, "social icon {$social['label']} uses its name as alt text" );
	check( strpos( $html, 'href="' . $social['url'] . '"' ) !== false, "social icon {$social['label']} links to its URL" );
}

$footer_source = file_get_contents( $theme_dir . '/footer.php' );

foreach ( array( 'services.html', 'blog.html', 'hello@example.com', '+20 123 456 7890', '<a href="#">in</a>' ) as $hardcoded ) {
	check( strpos( $footer_source, $hardcoded ) === false, "footer template no longer hardcodes {$hardcoded}" );
}

$style_source = file_get_contents( $theme_dir . '/assets/css/style.css' );

check( strpos( $style_source, '.soc a img' ) !== false, 'uploaded social icons are sized inside the social link circles' );

$GLOBALS['ebdaa_test']['post_ids']  = array();
$GLOBALS['ebdaa_test']['selectors'] = array();
$GLOBALS['ebdaa_test']['values']    = array(
	'footer_logo'          => '" onerror="alert(1)',
	'footer_link'          => 'javascript:alert(1)',
	'footer_link_name'     => '<script>alert(1)</script>',
	'footer_quick_links'   => array(
		array( 'label' => '<script>alert(2)</script>', 'url' => 'javascript:alert(2)' ),
	),
	'footer_services'      => array(
		array( 'label' => '<script>alert(3)</script>' ),
	),
	'footer_contact_email' => '<script>alert(4)</script>',
	'footer_contact_phone' => '" onmouseover="alert(5)',
	'footer_social_links'  => array(
		array( 'label' => '<script>alert(6)</script>', 'icon' => '" onerror="alert(7)', 'url' => 'javascript:alert(8)' ),
	),
);

ob_start();
include $theme_dir . '/footer.php';
$escaped_html = ob_get_clean();

check( strpos( $escaped_html, '&lt;script&gt;' ) !== false, 'option values are escaped before rendering' );
check( strpos( $escaped_html, '<script>' ) === false, 'option values cannot inject markup into the footer' );
check( substr_count( $escaped_html, 'href=""' ) === 3, 'javascript: links are not rendered as href values' );
check( strpos( $escaped_html, 'onerror="alert(7)"' ) === false, 'social icon value cannot break out of the src attribute' );
check( strpos( $escaped_html, 'onmouseover="alert(5)' ) === false, 'contact value cannot break out of the markup' );

$GLOBALS['ebdaa_test']['values'] = array(
	'footer_logo'          => '',
	'footer_link'          => '#home',
	'footer_link_name'     => 'إبداع',
	'footer_quick_links'   => be_footer_default_quick_links(),
	'footer_services'      => be_footer_default_services(),
	'footer_contact_email' => $fields_by_name['footer_contact_email']['default_value'],
	'footer_contact_phone' => $fields_by_name['footer_contact_phone']['default_value'],
	'footer_social_links'  => be_footer_default_social_links(),
);

ob_start();
include $theme_dir . '/footer.php';
$default_html = ob_get_clean();

foreach ( array( 'href="#home"><img', 'alt="إبداع"', 'روابط سريعة', 'خدماتنا', 'تواصل معنا' ) as $text ) {
	check( strpos( $default_html, $text ) !== false, "default option value preserves original content: {$text}" );
}

foreach ( array( 'الرئيسية', 'خدماتنا', 'أعمالنا', 'الباقات', 'المدونة', 'تصميم المواقع', 'تطوير المتاجر', 'حلول مخصصة', 'استشارات رقمية', 'hello@example.com', '+20 123 456 7890', 'in', 'X', '▶', 'f' ) as $text ) {
	check( strpos( $default_html, $text ) !== false, "default footer preserves original content: {$text}" );
}

check( substr_count( $default_html, '<li><a href=' ) === 5, 'defaults render the five original quick links' );
check( substr_count( $default_html, '<li' ) === 11, 'defaults render the five quick links, four services and two contact entries' );

if ( $failures ) {
	echo count( $failures ) . ' test(s) failed.' . PHP_EOL;
	exit( 1 );
}

echo 'All footer option tests passed.' . PHP_EOL;
