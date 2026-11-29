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
				array(
					'key'        => 'field_footer_quick_links',
					'label'      => 'Quick links',
					'name'       => 'footer_quick_links',
					'type'       => 'repeater',
					'sub_fields' => array(
						array(
							'key'   => 'field_footer_quick_link_label',
							'label' => 'Link name',
							'name'  => 'label',
							'type'  => 'text',
						),
						array(
							'key'   => 'field_footer_quick_link_url',
							'label' => 'Link',
							'name'  => 'url',
							'type'  => 'text',
						),
					),
				),
				array(
					'key'        => 'field_footer_services',
					'label'      => 'Services',
					'name'       => 'footer_services',
					'type'       => 'repeater',
					'sub_fields' => array(
						array(
							'key'   => 'field_footer_service_label',
							'label' => 'Service name',
							'name'  => 'label',
							'type'  => 'text',
						),
					),
				),
				array(
					'key'           => 'field_footer_contact_email',
					'label'         => 'Contact email',
					'name'          => 'footer_contact_email',
					'type'          => 'text',
					'default_value' => 'hello@example.com',
				),
				array(
					'key'           => 'field_footer_contact_phone',
					'label'         => 'Contact phone',
					'name'          => 'footer_contact_phone',
					'type'          => 'text',
					'default_value' => '+20 123 456 7890',
				),
				array(
					'key'        => 'field_footer_social_links',
					'label'      => 'Social links',
					'name'       => 'footer_social_links',
					'type'       => 'repeater',
					'sub_fields' => array(
						array(
							'key'   => 'field_footer_social_label',
							'label' => 'Link name',
							'name'  => 'label',
							'type'  => 'text',
						),
						array(
							'key'           => 'field_footer_social_icon',
							'label'         => 'Icon image',
							'name'          => 'icon',
							'type'          => 'image',
							'return_format' => 'url',
							'preview_size'  => 'medium',
							'library'       => 'all',
						),
						array(
							'key'   => 'field_footer_social_url',
							'label' => 'Link',
							'name'  => 'url',
							'type'  => 'text',
						),
					),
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

function be_footer_default_quick_links() {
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
			'label' => 'الباقات',
			'url'   => '#pricing',
		),
		array(
			'label' => 'المدونة',
			'url'   => 'blog.html',
		),
	);
}

function be_footer_default_services() {
	return array(
		array(
			'label' => 'تصميم المواقع',
		),
		array(
			'label' => 'تطوير المتاجر',
		),
		array(
			'label' => 'حلول مخصصة',
		),
		array(
			'label' => 'استشارات رقمية',
		),
	);
}

function be_footer_default_social_links() {
	return array(
		array(
			'label' => 'in',
			'icon'  => '',
			'url'   => '#',
		),
		array(
			'label' => 'X',
			'icon'  => '',
			'url'   => '#',
		),
		array(
			'label' => '▶',
			'icon'  => '',
			'url'   => '#',
		),
		array(
			'label' => 'f',
			'icon'  => '',
			'url'   => '#',
		),
	);
}
