<?php

if ( function_exists( 'acf_add_options_page' ) ) {
	acf_add_options_page(
		array(
			'page_title' => 'FAQ',
			'menu_title' => 'الاسئلة الشائعة',
			'menu_slug'  => 'faq',
			'capability' => 'edit_posts',
			'redirect'   => false,
			'icon_url'   => 'dashicons-admin-customizer',
			'position'   => 9,
		)
	);
}

if ( function_exists( 'acf_add_local_field_group' ) ) {
	acf_add_local_field_group(
		array(
			'key'                   => 'group_faq',
			'title'                 => 'FAQ',
			'fields'                => array(
				array(
					'key'           => 'field_faq_tag',
					'label'         => 'Section tag',
					'name'          => 'faq_tag',
					'type'          => 'text',
					'default_value' => 'الأسئلة الشائعة',
				),
				array(
					'key'           => 'field_faq_title',
					'label'         => 'Section title',
					'name'          => 'faq_title',
					'type'          => 'text',
					'default_value' => 'إجابات على أكثر ما يشغل بالك',
				),
				array(
					'key'        => 'field_faq_items',
					'label'      => 'FAQ entries',
					'name'       => 'faq_items',
					'type'       => 'repeater',
					'sub_fields' => array(
						array(
							'key'   => 'field_faq_item_question',
							'label' => 'Question',
							'name'  => 'question',
							'type'  => 'text',
						),
						array(
							'key'   => 'field_faq_item_answer',
							'label' => 'Answer',
							'name'  => 'answer',
							'type'  => 'textarea',
						),
					),
				),
			),
			'location'              => array(
				array(
					array(
						'param'    => 'options_page',
						'operator' => '==',
						'value'    => 'faq',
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

function be_faq_default_items() {
	return array(
		array(
			'question' => 'كم يستغرق تنفيذ الموقع؟',
			'answer'   => 'من أسبوعين إلى 6 أسابيع حسب حجم المشروع والباقة، وبنتفق معاك على جدول زمني واضح من البداية.',
		),
		array(
			'question' => 'هل الموقع يعمل على الموبايل؟',
			'answer'   => 'طبعاً، كل مواقعنا متجاوبة وتظهر بشكل مثالي على الموبايل والتابلت والكمبيوتر.',
		),
		array(
			'question' => 'هل أقدر أعدّل المحتوى بنفسي؟',
			'answer'   => 'نعم، بنوفر لوحة تحكم سهلة تقدر من خلالها تعدّل النصوص والصور بدون خبرة برمجية.',
		),
		array(
			'question' => 'هل في دعم فني بعد التسليم؟',
			'answer'   => 'كل باقة فيها فترة دعم فني مجانية، وبعدها تقدر تجدد بخطة صيانة شهرية أو سنوية.',
		),
		array(
			'question' => 'هل يمكن ترقية الباقة لاحقاً؟',
			'answer'   => 'أكيد، تقدر تنتقل لباقة أعلى في أي وقت وتدفع الفرق فقط.',
		),
		array(
			'question' => 'إزاي أبدأ معاكم؟',
			'answer'   => 'تواصل معانا من قسم التواصل، وهنرد عليك خلال 24 ساعة لتحديد احتياجك وإرسال عرض سعر.',
		),
	);
}
