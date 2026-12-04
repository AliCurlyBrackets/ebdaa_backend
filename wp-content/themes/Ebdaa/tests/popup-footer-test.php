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

function render_footer() {
	global $theme_dir;

	ob_start();
	include $theme_dir . '/footer.php';
	return ob_get_clean();
}

$GLOBALS['ebdaa_test']['values'] = array(
	'popup_image' => 'https://example.test/wp-content/uploads/2026/11/uploaded-popup.webp',
);

$html = render_footer();

check( strpos( $html, 'id="be-popup"' ) !== false, 'footer renders the popup container' );
check(
	(bool) preg_match( '/<div[^>]*id="be-popup"[^>]*\shidden(?:\s|>)/', $html ),
	'popup starts hidden so JavaScript can decide when to show it'
);
check(
	strpos( $html, 'src="https://example.test/wp-content/uploads/2026/11/uploaded-popup.webp"' ) !== false,
	'popup renders the image uploaded in the options page'
);
check(
	strpos( $html, 'data-popup-image="https://example.test/wp-content/uploads/2026/11/uploaded-popup.webp"' ) !== false,
	'popup carries the image URL so its dismissal can be scoped to this image'
);
check( strpos( $html, 'alt="إعلان"' ) !== false, 'popup image has descriptive alt text' );
check(
	(bool) preg_match( '/<button[^>]*class="be-popup-close"[^>]*>&times;<\/button>/', $html ),
	'popup contains a close icon button'
);
check(
	(bool) preg_match( '/<button[^>]*class="be-popup-close"[^>]*aria-label="إغلاق"/', $html ),
	'close icon has an accessible label'
);
check( strpos( $html, 'assets/js/popup.js' ) !== false, 'footer loads the popup behaviour script' );
check(
	in_array( 'field_popup_image', $GLOBALS['ebdaa_test']['selectors'], true ),
	'footer reads the popup image by its ACF key'
);
check(
	in_array( 'options', $GLOBALS['ebdaa_test']['post_ids'], true ),
	'footer reads the popup image from the options page'
);

$GLOBALS['ebdaa_test']['values'] = array(
	'popup_image' => '',
);

$empty_html = render_footer();

check( strpos( $empty_html, 'id="be-popup"' ) === false, 'no popup is rendered when no image is uploaded' );
check( strpos( $empty_html, 'assets/js/popup.js' ) === false, 'popup script is not loaded when there is no popup' );

$GLOBALS['ebdaa_test']['values'] = array(
	'popup_image' => 'javascript:alert(1)',
);

$unsafe_html = render_footer();

check( strpos( $unsafe_html, 'javascript:alert(1)' ) === false, 'unsafe popup image URLs are not rendered' );

$GLOBALS['ebdaa_test']['values'] = array(
	'popup_image' => '" onerror="alert(1)',
);

$escaped_html = render_footer();

check( strpos( $escaped_html, 'onerror="alert(1)"' ) === false, 'popup image URL cannot break out of the src attribute' );

$style_source = file_get_contents( $theme_dir . '/assets/css/style.css' );

check( strpos( $style_source, '.be-popup[hidden]' ) !== false, 'hidden popup stays hidden until JavaScript shows it' );
check( strpos( $style_source, '.be-popup-close' ) !== false, 'close icon is styled inside the popup' );
check( strpos( $style_source, '.be-popup-image' ) !== false, 'popup image is sized for the viewport' );
check(
	(bool) preg_match( '/\.be-popup\{[^}]*place-items:center/', $style_source ) &&
	(bool) preg_match( '/\.be-popup-card\{[^}]*margin:auto/', $style_source ),
	'popup card is centered in the middle of the screen'
);
check(
	(bool) preg_match( '/\.be-popup-card\{[^}]*max-width:min\((\d+)px,/', $style_source, $card_width ) &&
	(int) $card_width[1] <= 600,
	'popup card is capped to a smaller width'
);
check(
	(bool) preg_match( '/\.be-popup-image\{[^}]*max-height:(\d+)vh/', $style_source, $image_height ) &&
	(int) $image_height[1] <= 70,
	'popup image is capped to a smaller height'
);
check(
	(bool) preg_match( '/\.be-popup\{[^}]*background:rgba\(2,10,18,\.(\d+)\)/', $style_source, $overlay_alpha ) &&
	(int) $overlay_alpha[1] <= 60,
	'popup overlay is lighter than the previous nearly opaque shade'
);
check(
	strpos( $style_source, '@keyframes be-popup-in' ) !== false &&
	(bool) preg_match( '/\.be-popup-card\{[^}]*animation:be-popup-in/', $style_source ),
	'popup card animates in when it opens'
);
check(
	strpos( $style_source, 'transform:scale(.8)' ) !== false &&
	strpos( $style_source, 'transform:scale(1)' ) !== false,
	'opening animation scales the popup from back to front'
);

foreach ( array( 'index.php', 'single.php', 'archive.php', 'page-blog.php', 'page-services.php', 'single-service.php' ) as $template ) {
	$template_source = file_get_contents( $theme_dir . '/' . $template );
	check( strpos( $template_source, 'get_footer' ) !== false, "{$template} loads the shared footer so the popup appears on every page" );
}

if ( $failures ) {
	echo count( $failures ) . ' test(s) failed.' . PHP_EOL;
	exit( 1 );
}

echo 'All popup footer tests passed.' . PHP_EOL;
