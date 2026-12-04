<?php

if ( function_exists( 'acf_add_options_page' ) ) {
	acf_add_options_page(
		array(
			'page_title' => 'Header Setting',
			'menu_title' => 'اعدادات الهيدر',
			'menu_slug'  => 'header-setting',
			'capability' => 'edit_posts',
			'redirect'   => false,
			'icon_url'   => 'dashicons-admin-customizer',
			'position'   => 2,
		)
	);
}

if ( function_exists( 'acf_add_local_field_group' ) ) {
	acf_add_local_field_group(
		array(
			'key'                   => 'group_header_setting',
			'title'                 => 'Header Setting',
			'fields'                => array(
				array(
					'key'           => 'field_header_logo',
					'label'         => 'Logo',
					'name'          => 'header_logo',
					'type'          => 'image',
					'return_format' => 'url',
					'preview_size'  => 'medium',
					'library'       => 'all',
				),
				array(
					'key'           => 'field_header_link',
					'label'         => 'Link',
					'name'          => 'header_link',
					'type'          => 'text',
					'default_value' => '#home',
				),
				array(
					'key'           => 'field_header_link_name',
					'label'         => 'Link name',
					'name'          => 'header_link_name',
					'type'          => 'text',
					'default_value' => 'شعار إبداع للتسويق والتطوير التقني',
				),
				array(
					'key'        => 'field_header_nav_links',
					'label'      => 'Navigation links',
					'name'       => 'header_nav_links',
					'type'       => 'repeater',
					'sub_fields' => array(
						array(
							'key'   => 'field_header_nav_link_label',
							'label' => 'Link name',
							'name'  => 'label',
							'type'  => 'text',
						),
						array(
							'key'   => 'field_header_nav_link_url',
							'label' => 'Link',
							'name'  => 'url',
							'type'  => 'text',
						),
					),
				),
				array(
					'key'           => 'field_header_button_label',
					'label'         => 'Button name',
					'name'          => 'header_button_label',
					'type'          => 'text',
					'default_value' => '▦ عرض البورتفوليو',
				),
				array(
					'key'           => 'field_header_button_link',
					'label'         => 'Button link',
					'name'          => 'header_button_link',
					'type'          => 'text',
					'default_value' => '#works',
				),
			),
			'location'              => array(
				array(
					array(
						'param'    => 'options_page',
						'operator' => '==',
						'value'    => 'header-setting',
					),
				),
			),
			'menu_order'            => 0,
			'position'              => 'normal',
			'style'                 => 'default',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
			'active'                => true,
		)
	);
}

function be_header_href( $url ) {
	$url = (string) $url;

	// esc_url() prepends http:// to relative links such as services.html, so it validates here and esc_attr() renders the original value.
	if ( '' === esc_url( $url ) ) {
		return '';
	}

	return esc_attr( $url );
}

function be_header_default_nav_links() {
	return array(
		array(
			'label' => 'الرئيسية',
			'url'   => '#home',
		),
		array(
			'label' => 'خدماتنا',
			'url'   => 'services.html',
		),
		array(
			'label' => 'أعمالنا',
			'url'   => '#works',
		),
		array(
			'label' => 'من نحن',
			'url'   => '#about',
		),
		array(
			'label' => 'عملاؤنا',
			'url'   => '#clients',
		),
		array(
			'label' => 'الباقات',
			'url'   => '#pricing',
		),
		array(
			'label' => 'المدونة',
			'url'   => 'blog.html',
		),
		array(
			'label' => 'الأسئلة الشائعة',
			'url'   => '#faq',
		),
		array(
			'label' => 'تواصل معنا',
			'url'   => '#contact',
		),
	);
}
