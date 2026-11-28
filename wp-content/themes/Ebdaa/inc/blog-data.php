<?php

function be_blog_image_size() {
	add_image_size( 'be-post-card', 800, 500, true );
}
add_action( 'after_setup_theme', 'be_blog_image_size' );

function be_blog_post( $post ) {
	$id         = $post->ID;
	$categories = get_the_category( $id );
	$category   = ! empty( $categories ) && ! is_wp_error( $categories ) ? $categories[0] : null;
	$thumbnail  = get_post_thumbnail_id( $id );
	$image      = $thumbnail ? wp_get_attachment_image_src( $thumbnail, 'be-post-card' ) : array( '', 0, 0 );
	$excerpt    = '' !== $post->post_excerpt ? $post->post_excerpt : wp_trim_words( $post->post_content, 25 );
	$words      = str_word_count( strip_tags( (string) $post->post_content ) );

	return array(
		'id'           => (int) $id,
		'url'          => get_permalink( $id ),
		'title'        => get_the_title( $id ),
		'category'     => $category ? $category->name : '',
		'category_id'  => $category ? (int) $category->term_id : 0,
		'category_url' => $category ? get_category_link( $category->term_id ) : '',
		'image'        => $image[0],
		'date'         => get_the_date( 'j F Y', $post ),
		'excerpt'      => $excerpt,
		'content'      => apply_filters( 'the_content', $post->post_content ),
		'views'        => (int) get_post_meta( $id, '_be_views', true ),
		'reading_time' => max( 1, (int) ceil( $words / 200 ) ),
	);
}

function be_blog_posts( $limit = -1, $args = array() ) {
	$query = new WP_Query( array_merge(
		array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => $limit,
			'orderby'        => 'date',
			'order'          => 'DESC',
			'no_found_rows'  => true,
		),
		$args
	) );

	$posts = array();
	foreach ( $query->posts as $post ) {
		$posts[] = be_blog_post( $post );
	}

	return $posts;
}

function be_blog_top_posts( $limit = 5 ) {
	$posts = be_blog_posts();
	usort( $posts, function ( $a, $b ) {
		return $b['views'] - $a['views'];
	} );

	return array_slice( $posts, 0, $limit );
}

function be_blog_related_posts( $post, $limit = 2 ) {
	$categories = get_the_category( $post->ID );
	$category   = ! empty( $categories ) && ! is_wp_error( $categories ) ? (int) $categories[0]->term_id : 0;
	$posts      = be_blog_posts( -1, array( 'post__not_in' => array( $post->ID ) ) );

	usort( $posts, function ( $a, $b ) use ( $category ) {
		return ( $b['category_id'] === $category ? 1 : 0 ) - ( $a['category_id'] === $category ? 1 : 0 );
	} );

	return array_slice( $posts, 0, $limit );
}

function be_blog_record_view( $post_id ) {
	$views = (int) get_post_meta( $post_id, '_be_views', true );
	update_post_meta( $post_id, '_be_views', $views + 1 );
}

function be_blog_is_context() {
	return is_singular( 'post' ) || is_home() || is_archive() || is_page_template( 'page-blog.php' );
}

function be_blog_enqueue_assets() {
	if ( ! be_blog_is_context() ) {
		return;
	}

	wp_enqueue_script( 'be-blog', get_template_directory_uri() . '/assets/js/blog-ui.js', array(), '1.0', true );
}
add_action( 'wp_enqueue_scripts', 'be_blog_enqueue_assets' );
