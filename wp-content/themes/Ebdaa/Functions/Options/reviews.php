<?php

if ( function_exists( 'acf_add_options_page' ) ) {
	acf_add_options_page(
		array(
			'page_title' => 'Reviews',
			'menu_title' => 'التقييمات',
			'menu_slug'  => 'reviews',
			'capability' => 'edit_posts',
			'redirect'   => false,
			'icon_url'   => 'dashicons-admin-customizer',
			'position'   => 8,
		)
	);
}

if ( function_exists( 'acf_add_local_field_group' ) ) {
	acf_add_local_field_group(
		array(
			'key'                   => 'group_reviews',
			'title'                 => 'Reviews',
			'fields'                => array(
				array(
					'key'        => 'field_reviews_items',
					'label'      => 'Reviews',
					'name'       => 'reviews_items',
					'type'       => 'repeater',
					'sub_fields' => array(
						array(
							'key'   => 'field_reviews_item_quote',
							'label' => 'Review quote',
							'name'  => 'quote',
							'type'  => 'textarea',
						),
						array(
							'key'   => 'field_reviews_item_name',
							'label' => 'Author name',
							'name'  => 'name',
							'type'  => 'text',
						),
						array(
							'key'   => 'field_reviews_item_role',
							'label' => 'Author role',
							'name'  => 'role',
							'type'  => 'text',
						),
						array(
							'key'   => 'field_reviews_item_initial',
							'label' => 'Avatar initial',
							'name'  => 'initial',
							'type'  => 'text',
						),
						array(
							'key'           => 'field_reviews_item_avatar',
							'label'         => 'Avatar image',
							'name'          => 'avatar',
							'type'          => 'image',
							'return_format' => 'url',
							'preview_size'  => 'medium',
							'library'       => 'all',
						),
					),
				),
			),
			'location'              => array(
				array(
					array(
						'param'    => 'options_page',
						'operator' => '==',
						'value'    => 'reviews',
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

function be_reviews_default_items() {
	return array(
		array(
			'quote'   => 'تجربة رائعة مع فريق إبداع .. احترافية في العمل ودعم مستمر ونتيجة تفوق توقعاتنا.',
			'name'    => 'أحمد محمد',
			'role'    => 'مدير شركة عقارية',
			'initial' => '',
			'avatar'  => get_template_directory_uri() . '/assets/img/avatar.webp',
		),
		array(
			'quote'   => 'سرعة في التسليم وتصميم أنيق رفع مبيعات متجرنا بشكل ملحوظ.',
			'name'    => 'سارة علي',
			'role'    => 'صاحبة متجر إلكتروني',
			'initial' => 'س',
			'avatar'  => '',
		),
		array(
			'quote'   => 'موقع قانوني بهوية واضحة ساعدنا على الوصول لعملاء جدد.',
			'name'    => 'خالد حسن',
			'role'    => 'محامٍ ومستشار قانوني',
			'initial' => 'خ',
			'avatar'  => '',
		),
	);
}
