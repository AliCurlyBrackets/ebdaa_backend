<?php

if ( function_exists( 'acf_add_options_page' ) ) {
	acf_add_options_page(
		array(
			'page_title' => 'Contact_Us',
			'menu_title' => 'تواصل معنا',
			'menu_slug'  => 'contact_us',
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
			'key'                   => 'group_contact_us',
			'title'                 => 'Contact_Us',
			'fields'                => array(
				array(
					'key'           => 'field_contact_tag',
					'label'         => 'Section tag',
					'name'          => 'contact_tag',
					'type'          => 'text',
					'default_value' => 'ابدأ الآن',
				),
				array(
					'key'           => 'field_contact_title',
					'label'         => 'Section title',
					'name'          => 'contact_title',
					'type'          => 'text',
					'default_value' => 'جاهز تحوّل فكرتك إلى',
				),
				array(
					'key'           => 'field_contact_highlight',
					'label'         => 'Highlighted title',
					'name'          => 'contact_highlight',
					'type'          => 'text',
					'default_value' => 'موقع استثنائي؟',
				),
				array(
					'key'           => 'field_contact_description',
					'label'         => 'Description',
					'name'          => 'contact_description',
					'type'          => 'textarea',
					'default_value' => 'موقعك يبدأ من 3000 جنيه، والاستضافة والدومين علينا لأول سنة.',
				),
				array(
					'key'        => 'field_contact_benefits',
					'label'      => 'Benefits',
					'name'       => 'contact_benefits',
					'type'       => 'repeater',
					'sub_fields' => array(
						array(
							'key'   => 'field_contact_benefit_text',
							'label' => 'Benefit',
							'name'  => 'text',
							'type'  => 'text',
						),
					),
				),
				array(
					'key'           => 'field_contact_form_name_placeholder',
					'label'         => 'Name field placeholder',
					'name'          => 'contact_form_name_placeholder',
					'type'          => 'text',
					'default_value' => 'الاسم',
				),
				array(
					'key'           => 'field_contact_form_phone_placeholder',
					'label'         => 'Phone field placeholder',
					'name'          => 'contact_form_phone_placeholder',
					'type'          => 'text',
					'default_value' => 'رقم الموبايل / واتساب',
				),
				array(
					'key'        => 'field_contact_form_services',
					'label'      => 'Form service options',
					'name'       => 'contact_form_services',
					'type'       => 'repeater',
					'sub_fields' => array(
						array(
							'key'   => 'field_contact_form_service_name',
							'label' => 'Service option',
							'name'  => 'name',
							'type'  => 'text',
						),
					),
				),
				array(
					'key'           => 'field_contact_form_message_placeholder',
					'label'         => 'Message field placeholder',
					'name'          => 'contact_form_message_placeholder',
					'type'          => 'text',
					'default_value' => 'حدثنا عن مشروعك (اختياري)',
				),
				array(
					'key'           => 'field_contact_form_button_label',
					'label'         => 'Submit button label',
					'name'          => 'contact_form_button_label',
					'type'          => 'text',
					'default_value' => 'أرسل طلبك ➤',
				),
			),
			'location'              => array(
				array(
					array(
						'param'    => 'options_page',
						'operator' => '==',
						'value'    => 'contact_us',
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

function be_contact_default_benefits() {
	return array(
		array( 'text' => 'نرد عليك خلال 24 ساعة' ),
		array( 'text' => 'استشارة أولية مجانية' ),
		array( 'text' => 'عرض سعر واضح بدون تكاليف مخفية' ),
	);
}

function be_contact_default_services() {
	return array(
		array( 'name' => 'المواقع التعريفية' ),
		array( 'name' => 'المتاجر الإلكترونية' ),
		array( 'name' => 'الشركات' ),
		array( 'name' => 'العقارات' ),
		array( 'name' => 'المحاماة' ),
		array( 'name' => 'التعليم والكورسات' ),
	);
}
