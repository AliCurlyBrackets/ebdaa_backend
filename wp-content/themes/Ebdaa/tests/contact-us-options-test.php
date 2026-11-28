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

$page = isset( $GLOBALS['ebdaa_test']['options_pages']['contact_us'] ) ? $GLOBALS['ebdaa_test']['options_pages']['contact_us'] : array();

check( isset( $page['page_title'] ) && $page['page_title'] === 'Contact_Us', 'options page title is Contact_Us' );
check( isset( $page['menu_title'] ) && $page['menu_title'] === 'تواصل معنا', 'options page appears in the admin sidebar as تواصل معنا' );
check( isset( $page['menu_slug'] ) && $page['menu_slug'] === 'contact_us', 'options page slug is contact_us' );
check( isset( $page['capability'] ) && $page['capability'] === 'edit_posts', 'options page is available to editors' );
check( isset( $page['redirect'] ) && $page['redirect'] === false, 'options page opens its own settings screen' );

$group = isset( $GLOBALS['ebdaa_test']['field_groups']['Contact_Us'] ) ? $GLOBALS['ebdaa_test']['field_groups']['Contact_Us'] : array();

check( is_array( $group ) && ! empty( $group ), 'Contact_Us field group is registered' );
check( isset( $group['title'] ) && $group['title'] === 'Contact_Us', 'field group is titled Contact_Us' );

$names = isset( $group['fields'] ) ? array_column( $group['fields'], 'name' ) : array();

$expected_fields = array(
	'contact_tag',
	'contact_title',
	'contact_highlight',
	'contact_description',
	'contact_benefits',
	'contact_form_name_placeholder',
	'contact_form_phone_placeholder',
	'contact_form_services',
	'contact_form_message_placeholder',
	'contact_form_button_label',
);

foreach ( $expected_fields as $name ) {
	check( in_array( $name, $names, true ), "field {$name} is registered" );
}

$fields_by_name = array();

foreach ( isset( $group['fields'] ) ? $group['fields'] : array() as $field ) {
	$fields_by_name[ $field['name'] ] = $field;
}

foreach ( array( 'contact_tag', 'contact_title', 'contact_highlight', 'contact_form_name_placeholder', 'contact_form_phone_placeholder', 'contact_form_message_placeholder', 'contact_form_button_label' ) as $name ) {
	check(
		isset( $fields_by_name[ $name ]['type'] ) && $fields_by_name[ $name ]['type'] === 'text',
		"{$name} uses an editable text field"
	);
}

check(
	isset( $fields_by_name['contact_description']['type'] ) && $fields_by_name['contact_description']['type'] === 'textarea',
	'contact_description uses an editable textarea field'
);

foreach ( array( 'contact_benefits', 'contact_form_services' ) as $name ) {
	check(
		isset( $fields_by_name[ $name ]['type'] ) && $fields_by_name[ $name ]['type'] === 'repeater',
		"{$name} is editable in a repeater"
	);
}

$benefit_fields = isset( $fields_by_name['contact_benefits']['sub_fields'] ) ? $fields_by_name['contact_benefits']['sub_fields'] : array();
check(
	count( $benefit_fields ) === 1 && isset( $benefit_fields[0]['name'], $benefit_fields[0]['type'] ) && $benefit_fields[0]['name'] === 'text' && $benefit_fields[0]['type'] === 'text',
	'benefits use an editable text subfield'
);

$service_fields = isset( $fields_by_name['contact_form_services']['sub_fields'] ) ? $fields_by_name['contact_form_services']['sub_fields'] : array();
check(
	count( $service_fields ) === 1 && isset( $service_fields[0]['name'], $service_fields[0]['type'] ) && $service_fields[0]['name'] === 'name' && $service_fields[0]['type'] === 'text',
	'form service options use an editable text subfield'
);

$location = isset( $group['location'][0][0] ) ? $group['location'][0][0] : array();

check(
	isset( $location['param'], $location['value'] ) && $location['param'] === 'options_page' && $location['value'] === 'contact_us',
	'field group is attached to the Contact_Us options page'
);

$GLOBALS['ebdaa_test']['values'] = array(
	'contact_tag'                    => 'TEST tag',
	'contact_title'                  => 'TEST title',
	'contact_highlight'              => 'TEST highlight',
	'contact_description'            => 'TEST description',
	'contact_benefits'               => array(
		array( 'text' => 'TEST benefit one' ),
		array( 'text' => 'TEST benefit two' ),
		array( 'text' => 'TEST benefit three' ),
	),
	'contact_form_name_placeholder'  => 'TEST name placeholder',
	'contact_form_phone_placeholder' => 'TEST phone placeholder',
	'contact_form_services'          => array(
		array( 'name' => 'TEST service one' ),
		array( 'name' => 'TEST service two' ),
	),
	'contact_form_message_placeholder' => 'TEST message placeholder',
	'contact_form_button_label'      => 'TEST button label',
);

ob_start();
include $theme_dir . '/template-parts/contact.php';
$html = ob_get_clean();

foreach ( array(
	'TEST tag',
	'TEST title',
	'TEST highlight',
	'TEST description',
	'TEST benefit one',
	'TEST benefit two',
	'TEST benefit three',
	'TEST name placeholder',
	'TEST phone placeholder',
	'TEST service one',
	'TEST service two',
	'TEST message placeholder',
	'TEST button label',
) as $value ) {
	check( strpos( $html, $value ) !== false, "contact template renders option value {$value}" );
}

check( substr_count( $html, '<li>' ) === 3, 'contact template renders one list item per benefit option' );
check( substr_count( $html, '<option>' ) === 2, 'contact template renders one option per form service option' );
check( count( $GLOBALS['ebdaa_test']['post_ids'] ) === count( $expected_fields ), 'contact template reads every field from the options page' );
check(
	count( array_filter( $GLOBALS['ebdaa_test']['selectors'], function ( $selector ) {
		return strpos( $selector, 'field_' ) === 0;
	} ) ) === count( $expected_fields ),
	'contact template resolves fields by their ACF keys'
);
check(
	count( array_unique( $GLOBALS['ebdaa_test']['post_ids'] ) ) === 1 && $GLOBALS['ebdaa_test']['post_ids'][0] === 'options',
	'contact template resolves fields with the options post id'
);

$template_source = file_get_contents( $theme_dir . '/template-parts/contact.php' );

foreach ( array( 'ابدأ الآن', 'جاهز تحوّل فكرتك إلى', 'موقعك يبدأ من 3000 جنيه', 'نرد عليك خلال 24 ساعة' ) as $text ) {
	check( strpos( $template_source, $text ) === false, "original content is no longer hardcoded in the template: {$text}" );
}

check( strpos( $html, 'id="contact"' ) !== false, 'contact template keeps the section id' );
check( strpos( $html, 'class="wrap"' ) !== false, 'contact template keeps the original wrap class' );
check( strpos( $html, 'class="fin rv"' ) !== false, 'contact template keeps the original layout class' );
check( strpos( $html, '<form class="fm" id="fm">' ) !== false, 'contact template keeps the form markup' );

$GLOBALS['ebdaa_test']['post_ids']  = array();
$GLOBALS['ebdaa_test']['selectors'] = array();
$GLOBALS['ebdaa_test']['values']    = array(
	'contact_tag'                      => '<script>alert(1)</script>',
	'contact_title'                    => '<script>alert(1)</script>',
	'contact_highlight'                => '<script>alert(1)</script>',
	'contact_description'              => '<script>alert(1)</script>',
	'contact_benefits'                 => array( array( 'text' => '<script>alert(1)</script>' ) ),
	'contact_form_name_placeholder'    => '<script>alert(1)</script>',
	'contact_form_phone_placeholder'   => '<script>alert(1)</script>',
	'contact_form_services'            => array( array( 'name' => '<script>alert(1)</script>' ) ),
	'contact_form_message_placeholder' => '<script>alert(1)</script>',
	'contact_form_button_label'        => '<script>alert(1)</script>',
);

ob_start();
include $theme_dir . '/template-parts/contact.php';
$escaped_html = ob_get_clean();

check( strpos( $escaped_html, '&lt;script&gt;' ) !== false, 'option values are escaped before rendering' );
check( strpos( $escaped_html, '<script>alert(1)</script>' ) === false, 'option values cannot inject markup into the template' );

$defaults = array();

foreach ( isset( $group['fields'] ) ? $group['fields'] : array() as $field ) {
	if ( array_key_exists( 'default_value', $field ) ) {
		$defaults[ $field['name'] ] = $field['default_value'];
	}
}

$defaults['contact_benefits']      = be_contact_default_benefits();
$defaults['contact_form_services'] = be_contact_default_services();

$GLOBALS['ebdaa_test']['values'] = $defaults;

ob_start();
include $theme_dir . '/template-parts/contact.php';
$default_html = ob_get_clean();

foreach ( array(
	'ابدأ الآن',
	'جاهز تحوّل فكرتك إلى',
	'موقع استثنائي؟',
	'موقعك يبدأ من 3000 جنيه، والاستضافة والدومين علينا لأول سنة.',
	'الاسم',
	'رقم الموبايل / واتساب',
	'حدثنا عن مشروعك (اختياري)',
	'أرسل طلبك ➤',
) as $text ) {
	check( strpos( $default_html, $text ) !== false, "default option value preserves original content: {$text}" );
}

foreach ( be_contact_default_benefits() as $benefit ) {
	check( strpos( $default_html, $benefit['text'] ) !== false, "default benefit preserves original content: {$benefit['text']}" );
}

foreach ( be_contact_default_services() as $service ) {
	check( strpos( $default_html, $service['name'] ) !== false, "default service preserves original content: {$service['name']}" );
}

check( substr_count( $default_html, '<li>' ) === 3, 'defaults render the three original benefits' );
check( substr_count( $default_html, '<option>' ) === 6, 'defaults render the six original form service options' );

$index_source = file_get_contents( $theme_dir . '/index.php' );

check( strpos( $index_source, 'template-parts/contact"' ) !== false, 'front page loads the option-backed contact template part' );

if ( $failures ) {
	echo count( $failures ) . ' test(s) failed.' . PHP_EOL;
	exit( 1 );
}

echo 'All Contact_Us option tests passed.' . PHP_EOL;
