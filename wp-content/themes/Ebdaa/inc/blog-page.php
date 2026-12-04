<?php

function be_blog_page_title() {
	return 'Blog';
}

function be_blog_page_slug() {
	return 'blog';
}

function be_blog_page_template() {
	return 'page-blog.php';
}

function be_blog_ensure_page() {
	$page = get_page_by_path( be_blog_page_slug(), OBJECT, 'page' );

	if ( $page ) {
		$page_id = (int) $page->ID;
	} else {
		$page_id = wp_insert_post( array(
			'post_type'   => 'page',
			'post_status' => 'publish',
			'post_title'  => be_blog_page_title(),
			'post_name'   => be_blog_page_slug(),
		), true );

		if ( is_wp_error( $page_id ) ) {
			return $page_id;
		}
	}

	update_post_meta( $page_id, '_wp_page_template', be_blog_page_template() );

	return $page_id;
}

function be_blog_create_page_on_activation() {
	be_blog_ensure_page();
}
add_action( 'after_switch_theme', 'be_blog_create_page_on_activation' );

function be_blog_seed_page_command() {
	$page_id = be_blog_ensure_page();

	if ( is_wp_error( $page_id ) ) {
		WP_CLI::error( 'Could not create the Blog page: ' . $page_id->get_error_message() );
	}

	WP_CLI::success( sprintf(
		'Blog page ready (ID %d) using the %s template.',
		$page_id,
		be_blog_page_template()
	) );
}

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command( 'be seed-blog', 'be_blog_seed_page_command' );
}
