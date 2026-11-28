<?php

if ( function_exists( 'acf_add_options_page' ) ) {
	acf_add_options_page(
		array(
			'page_title' => 'Clients',
			'menu_title' => 'عملاؤنا',
			'menu_slug'  => 'clients',
			'capability' => 'edit_posts',
			'redirect'   => false,
			'icon_url'   => 'dashicons-admin-customizer',
			'position'   => 7,
		)
	);
}

if ( function_exists( 'acf_add_local_field_group' ) ) {
	acf_add_local_field_group(
		array(
			'key'                   => 'group_clients',
			'title'                 => 'Clients',
			'fields'                => array(
				array(
					'key'           => 'field_clients_tag',
					'label'         => 'Section tag',
					'name'          => 'clients_tag',
					'type'          => 'text',
					'default_value' => 'عملاؤنا',
				),
				array(
					'key'           => 'field_clients_title',
					'label'         => 'Section title',
					'name'          => 'clients_title',
					'type'          => 'text',
					'default_value' => 'نفخر بالعمل مع أفضل العملاء',
				),
				array(
					'key'        => 'field_clients_items',
					'label'      => 'Clients',
					'name'       => 'clients_items',
					'type'       => 'repeater',
					'sub_fields' => array(
						array(
							'key'   => 'field_clients_item_name',
							'label' => 'Client name',
							'name'  => 'name',
							'type'  => 'text',
						),
						array(
							'key'   => 'field_clients_item_industry',
							'label' => 'Client industry',
							'name'  => 'industry',
							'type'  => 'text',
						),
						array(
							'key'           => 'field_clients_item_logo',
							'label'         => 'Client logo',
							'name'          => 'logo',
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
						'value'    => 'clients',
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
