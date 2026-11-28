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

$page = isset( $GLOBALS['ebdaa_test']['options_pages']['reviews'] ) ? $GLOBALS['ebdaa_test']['options_pages']['reviews'] : array();

check( isset( $page['page_title'] ) && $page['page_title'] === 'Reviews', 'options page title is Reviews' );
check( isset( $page['menu_title'] ) && $page['menu_title'] === 'التقييمات', 'options page appears in the admin sidebar as التقييمات' );
check( isset( $page['menu_slug'] ) && $page['menu_slug'] === 'reviews', 'options page slug is reviews' );
check( isset( $page['capability'] ) && $page['capability'] === 'edit_posts', 'options page is available to editors' );
check( isset( $page['redirect'] ) && $page['redirect'] === false, 'options page opens its own settings screen' );

$group = isset( $GLOBALS['ebdaa_test']['field_groups']['Reviews'] ) ? $GLOBALS['ebdaa_test']['field_groups']['Reviews'] : array();

check( is_array( $group ) && ! empty( $group ), 'Reviews field group is registered' );
check( isset( $group['title'] ) && $group['title'] === 'Reviews', 'field group is titled Reviews' );

$names = isset( $group['fields'] ) ? array_column( $group['fields'], 'name' ) : array();

check( in_array( 'reviews_items', $names, true ), 'reviews_items field is registered' );

$fields_by_name = array();

foreach ( isset( $group['fields'] ) ? $group['fields'] : array() as $field ) {
	$fields_by_name[ $field['name'] ] = $field;
}

check(
	isset( $fields_by_name['reviews_items']['type'] ) && $fields_by_name['reviews_items']['type'] === 'repeater',
	'reviews are editable in a repeater'
);

$sub_fields = isset( $fields_by_name['reviews_items']['sub_fields'] ) ? $fields_by_name['reviews_items']['sub_fields'] : array();
$sub_by_name = array();

foreach ( $sub_fields as $field ) {
	$sub_by_name[ $field['name'] ] = $field;
}

foreach ( array( 'name', 'role' ) as $name ) {
	check(
		isset( $sub_by_name[ $name ]['type'] ) && $sub_by_name[ $name ]['type'] === 'text',
		"review {$name} uses an editable text field"
	);
}

check(
	isset( $sub_by_name['quote']['type'] ) && $sub_by_name['quote']['type'] === 'textarea',
	'review quote uses an editable textarea field'
);
check(
	isset( $sub_by_name['initial']['type'] ) && $sub_by_name['initial']['type'] === 'text',
	'review avatar initial uses an editable text field'
);
check(
	isset( $sub_by_name['avatar']['type'] ) && $sub_by_name['avatar']['type'] === 'image',
	'review avatar uses the native image upload field, not a path text field'
);
check(
	isset( $sub_by_name['avatar']['return_format'] ) && $sub_by_name['avatar']['return_format'] === 'url',
	'review avatar returns the uploaded image URL'
);
check(
	isset( $sub_by_name['avatar'] ) && ! array_key_exists( 'default_value', $sub_by_name['avatar'] ),
	'review avatar has no hardcoded path default'
);

$location = isset( $group['location'][0][0] ) ? $group['location'][0][0] : array();

check(
	isset( $location['param'], $location['value'] ) && $location['param'] === 'options_page' && $location['value'] === 'reviews',
	'field group is attached to the Reviews options page'
);

$GLOBALS['ebdaa_test']['values'] = array(
	'reviews_items' => array(
		array(
			'quote'   => 'TEST quote one',
			'name'    => 'TEST name one',
			'role'    => 'TEST role one',
			'initial' => 'ا',
			'avatar'  => 'https://example.test/wp-content/uploads/2026/11/avatar-one.webp',
		),
		array(
			'quote'   => 'TEST quote two',
			'name'    => 'TEST name two',
			'role'    => 'TEST role two',
			'initial' => 'ب',
			'avatar'  => '',
		),
	),
);

ob_start();
include $theme_dir . '/template-parts/reviews.php';
$html = ob_get_clean();

check( strpos( $html, 'TEST quote one' ) !== false, 'reviews template renders the option quote' );
check( strpos( $html, 'TEST name two' ) !== false, 'reviews template renders the option author' );
check( strpos( $html, 'TEST role one' ) !== false, 'reviews template renders the option role' );
check(
	strpos( $html, 'src="https://example.test/wp-content/uploads/2026/11/avatar-one.webp"' ) !== false,
	'reviews template renders the uploaded avatar URL'
);
check( strpos( $html, '<i class="av">ب</i>' ) !== false, 'reviews template renders the initial when no avatar is uploaded' );
check( substr_count( $html, '<div class="sl' ) === 2, 'reviews template renders one slide per option entry' );
check( strpos( $html, '<div class="sl on">' ) !== false, 'reviews template keeps the first slide active' );
check( count( $GLOBALS['ebdaa_test']['post_ids'] ) === 1, 'reviews template reads the field from the options page' );
check(
	count( array_filter( $GLOBALS['ebdaa_test']['selectors'], function ( $selector ) {
		return strpos( $selector, 'field_' ) === 0;
	} ) ) === 1,
	'reviews template resolves the field by its ACF key'
);
check(
	count( array_unique( $GLOBALS['ebdaa_test']['post_ids'] ) ) === 1 && $GLOBALS['ebdaa_test']['post_ids'][0] === 'options',
	'reviews template resolves the field with the options post id'
);

$template_source = file_get_contents( $theme_dir . '/template-parts/reviews.php' );

check( strpos( $template_source, 'تجربة رائعة مع فريق إبداع' ) === false, 'original quote is no longer hardcoded in the template' );
check( strpos( $template_source, 'أحمد محمد' ) === false, 'original author is no longer hardcoded in the template' );
check( strpos( $template_source, 'assets/img/avatar.webp' ) === false, 'original avatar path is no longer hardcoded in the template' );
check( strpos( $html, 'id="ts"' ) !== false, 'reviews template keeps the slider container' );
check( strpos( $html, 'id="pg"' ) !== false, 'reviews template keeps the slider pagination container' );

$GLOBALS['ebdaa_test']['post_ids']  = array();
$GLOBALS['ebdaa_test']['selectors'] = array();
$GLOBALS['ebdaa_test']['values']    = array(
	'reviews_items' => array(
		array(
			'quote'   => '<script>alert(1)</script>',
			'name'    => '<script>alert(1)</script>',
			'role'    => '<b>bad</b>',
			'initial' => '<img src=x>',
			'avatar'  => 'javascript:alert(1)',
		),
	),
);

ob_start();
include $theme_dir . '/template-parts/reviews.php';
$escaped_html = ob_get_clean();

check( strpos( $escaped_html, '&lt;script&gt;' ) !== false, 'option values are escaped before rendering' );
check( strpos( $escaped_html, '<script>alert(1)</script>' ) === false, 'option values cannot inject markup into the template' );
check( strpos( $escaped_html, 'javascript:alert(1)' ) === false, 'unsafe avatar URLs are not rendered' );

$GLOBALS['ebdaa_test']['values'] = array();

ob_start();
include $theme_dir . '/template-parts/reviews.php';
$default_html = ob_get_clean();

foreach ( array(
	'تجربة رائعة مع فريق إبداع',
	'أحمد محمد',
	'مدير شركة عقارية',
	'سرعة في التسليم وتصميم أنيق',
	'سارة علي',
	'صاحبة متجر إلكتروني',
	'موقع قانوني بهوية واضحة',
	'خالد حسن',
	'محامٍ ومستشار قانوني',
) as $text ) {
	check( strpos( $default_html, $text ) !== false, "default option value preserves original content: {$text}" );
}

check(
	strpos( $default_html, 'src="https://example.test/wp-content/themes/Ebdaa/assets/img/avatar.webp"' ) !== false,
	'default avatar preserves the original image as an absolute URL'
);
check( substr_count( $default_html, '<div class="sl' ) === 3, 'defaults render the three original testimonials' );

$index_source = file_get_contents( $theme_dir . '/index.php' );

check( strpos( $index_source, 'template-parts/reviews"' ) !== false, 'front page loads the option-backed reviews template part' );

if ( $failures ) {
	echo count( $failures ) . ' test(s) failed.' . PHP_EOL;
	exit( 1 );
}

echo 'All reviews option tests passed.' . PHP_EOL;
