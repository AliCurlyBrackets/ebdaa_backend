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
