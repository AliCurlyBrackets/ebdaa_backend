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
	return htmlspecialchars( (string) $value, ENT_QUOTES, 'UTF-8' );
}

function get_template_directory_uri() {
	return 'https://example.test/wp-content/themes/Ebdaa';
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

$page = isset( $GLOBALS['ebdaa_test']['options_pages']['faq'] ) ? $GLOBALS['ebdaa_test']['options_pages']['faq'] : array();

check( isset( $page['page_title'] ) && $page['page_title'] === 'FAQ', 'options page title is FAQ' );
check( isset( $page['menu_title'] ) && $page['menu_title'] === 'الاسئلة الشائعة', 'options page appears in the admin sidebar as الاسئلة الشائعة' );
check( isset( $page['menu_slug'] ) && $page['menu_slug'] === 'faq', 'options page slug is faq' );
check( isset( $page['capability'] ) && $page['capability'] === 'edit_posts', 'options page is available to editors' );
check( isset( $page['redirect'] ) && $page['redirect'] === false, 'options page opens its own settings screen' );

$group = isset( $GLOBALS['ebdaa_test']['field_groups']['FAQ'] ) ? $GLOBALS['ebdaa_test']['field_groups']['FAQ'] : array();

check( is_array( $group ) && ! empty( $group ), 'FAQ field group is registered' );
check( isset( $group['title'] ) && $group['title'] === 'FAQ', 'field group is titled FAQ' );

$names = isset( $group['fields'] ) ? array_column( $group['fields'], 'name' ) : array();

$expected_fields = array( 'faq_tag', 'faq_title', 'faq_items' );

foreach ( $expected_fields as $name ) {
	check( in_array( $name, $names, true ), "field {$name} is registered" );
}

$fields_by_name = array();

foreach ( isset( $group['fields'] ) ? $group['fields'] : array() as $field ) {
	$fields_by_name[ $field['name'] ] = $field;
}

foreach ( array( 'faq_tag', 'faq_title' ) as $name ) {
	check(
		isset( $fields_by_name[ $name ]['type'] ) && $fields_by_name[ $name ]['type'] === 'text',
		"{$name} uses an editable text field"
	);
}

check(
	isset( $fields_by_name['faq_items']['type'] ) && $fields_by_name['faq_items']['type'] === 'repeater',
	'FAQ entries are editable in a repeater'
);

$sub_fields = isset( $fields_by_name['faq_items']['sub_fields'] ) ? $fields_by_name['faq_items']['sub_fields'] : array();
$sub_by_name = array();

foreach ( $sub_fields as $field ) {
	$sub_by_name[ $field['name'] ] = $field;
}

check(
	isset( $sub_by_name['question']['type'] ) && $sub_by_name['question']['type'] === 'text',
	'FAQ question uses an editable text field'
);
check(
	isset( $sub_by_name['answer']['type'] ) && $sub_by_name['answer']['type'] === 'textarea',
	'FAQ answer uses an editable textarea field'
);

$location = isset( $group['location'][0][0] ) ? $group['location'][0][0] : array();

check(
	isset( $location['param'], $location['value'] ) && $location['param'] === 'options_page' && $location['value'] === 'faq',
	'field group is attached to the FAQ options page'
);

$GLOBALS['ebdaa_test']['values'] = array(
	'faq_tag'   => 'TEST tag',
	'faq_title' => 'TEST title',
	'faq_items' => array(
		array(
			'question' => 'TEST question one',
			'answer'   => 'TEST answer one',
		),
		array(
			'question' => 'TEST question two',
			'answer'   => 'TEST answer two',
		),
	),
);

ob_start();
include $theme_dir . '/template-parts/faq.php';
$html = ob_get_clean();

foreach ( $GLOBALS['ebdaa_test']['values']['faq_items'] as $item ) {
	foreach ( $item as $value ) {
		check( strpos( $html, $value ) !== false, "FAQ template renders option value {$value}" );
	}
}

check( strpos( $html, 'TEST tag' ) !== false, 'FAQ template renders the option tag' );
check( strpos( $html, 'TEST title' ) !== false, 'FAQ template renders the option title' );
check( substr_count( $html, '<div class="q' ) === 2, 'FAQ template renders one item per option entry' );
check( strpos( $html, '<div class="q open">' ) !== false, 'FAQ template keeps the first item open' );
check( count( $GLOBALS['ebdaa_test']['post_ids'] ) === count( $expected_fields ), 'FAQ template reads every field from the options page' );
check(
	count( array_filter( $GLOBALS['ebdaa_test']['selectors'], function ( $selector ) {
		return strpos( $selector, 'field_' ) === 0;
	} ) ) === count( $expected_fields ),
	'FAQ template resolves fields by their ACF keys'
);
check(
	count( array_unique( $GLOBALS['ebdaa_test']['post_ids'] ) ) === 1 && $GLOBALS['ebdaa_test']['post_ids'][0] === 'options',
	'FAQ template resolves fields with the options post id'
);

$template_source = file_get_contents( $theme_dir . '/template-parts/faq.php' );

check( strpos( $template_source, 'كم يستغرق تنفيذ الموقع؟' ) === false, 'original question is no longer hardcoded in the template' );
check( strpos( $template_source, 'من أسبوعين إلى 6 أسابيع' ) === false, 'original answer is no longer hardcoded in the template' );
check( strpos( $html, 'id="faq"' ) !== false, 'FAQ template keeps the section id' );
check( strpos( $html, 'class="wrap"' ) !== false, 'FAQ template keeps the original wrap class' );
check( strpos( $html, 'class="faq"' ) !== false, 'FAQ template keeps the original accordion class' );

$GLOBALS['ebdaa_test']['post_ids']  = array();
$GLOBALS['ebdaa_test']['selectors'] = array();
$GLOBALS['ebdaa_test']['values']    = array(
	'faq_tag'   => '<script>alert(1)</script>',
	'faq_title' => '<script>alert(1)</script>',
	'faq_items' => array(
		array(
			'question' => '<script>alert(1)</script>',
			'answer'   => '<b>bad</b>',
		),
	),
);

ob_start();
include $theme_dir . '/template-parts/faq.php';
$escaped_html = ob_get_clean();

check( strpos( $escaped_html, '&lt;script&gt;' ) !== false, 'option values are escaped before rendering' );
check( strpos( $escaped_html, '<script>alert(1)</script>' ) === false, 'option values cannot inject markup into the template' );

$defaults = array();

foreach ( isset( $group['fields'] ) ? $group['fields'] : array() as $field ) {
	if ( array_key_exists( 'default_value', $field ) ) {
		$defaults[ $field['name'] ] = $field['default_value'];
	}
}

$GLOBALS['ebdaa_test']['values'] = $defaults;

ob_start();
include $theme_dir . '/template-parts/faq.php';
$default_html = ob_get_clean();

foreach ( array(
	'الأسئلة الشائعة',
	'إجابات على أكثر ما يشغل بالك',
) as $text ) {
	check( strpos( $default_html, $text ) !== false, "default option value preserves original content: {$text}" );
}

foreach ( be_faq_default_items() as $item ) {
	foreach ( $item as $value ) {
		check( strpos( $default_html, $value ) !== false, "default FAQ preserves original content: {$value}" );
	}
}

check( substr_count( $default_html, '<div class="q' ) === 6, 'defaults render the six original FAQ entries' );

$index_source = file_get_contents( $theme_dir . '/index.php' );

check( strpos( $index_source, 'template-parts/faq"' ) !== false, 'front page loads the option-backed FAQ template part' );

if ( $failures ) {
	echo count( $failures ) . ' test(s) failed.' . PHP_EOL;
	exit( 1 );
}

echo 'All FAQ option tests passed.' . PHP_EOL;
