<?php

if ( function_exists( 'acf_add_options_page' ) ) {
	acf_add_options_page(
		array(
			'page_title' => 'Footer Setting',
			'menu_title' => 'اعدادات الفوتر',
			'menu_slug'  => 'footer-setting',
			'capability' => 'edit_posts',
			'redirect'   => false,
			'icon_url'   => 'dashicons-admin-customizer',
			'position'   => 10,
		)
	);
}

if ( function_exists( 'acf_add_local_field_group' ) ) {
	acf_add_local_field_group(
		array(
			'key'                   => 'group_footer_setting',
			'title'                 => 'Footer Setting',
			'fields'                => array(
				array(
					'key'           => 'field_footer_logo',
					'label'         => 'Logo',
					'name'          => 'footer_logo',
					'type'          => 'image',
					'return_format' => 'url',
					'preview_size'  => 'medium',
					'library'       => 'all',
				),
				array(
					'key'           => 'field_footer_link',
					'label'         => 'Link',
					'name'          => 'footer_link',
					'type'          => 'text',
					'default_value' => '#home',
				),
				array(
					'key'           => 'field_footer_link_name',
					'label'         => 'Link name',
					'name'          => 'footer_link_name',
					'type'          => 'text',
					'default_value' => 'إبداع',
				),
			),
			'location'              => array(
				array(
					array(
						'param'    => 'options_page',
						'operator' => '==',
						'value'    => 'footer-setting',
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
