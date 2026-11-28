<?php

get_header();

$queried = get_queried_object();
if ( $queried && isset( $queried->ID ) ) {
	be_blog_record_view( $queried->ID );
}

get_template_part( 'template-parts/blog/single' );

get_footer();
