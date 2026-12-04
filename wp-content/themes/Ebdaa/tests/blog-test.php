<?php

$theme_dir = dirname( __DIR__ );

if ( ! defined( 'OBJECT' ) ) {
	define( 'OBJECT', 'OBJECT' );
}

$GLOBALS['be_test'] = array(
	'actions'         => array(),
	'filters'         => array(),
	'image_sizes'     => array(),
	'meta'            => array(),
	'posts'           => array(),
	'categories'      => array(),
	'post_categories' => array(),
	'query_vars'      => array(),
	'enqueued'        => array(),
	'inline'          => array(),
	'inserted_posts'  => array(),
	'pages_by_path'   => array(),
	'insert_error'    => false,
	'context'         => array(
		'singular'      => false,
		'home'          => false,
		'archive'       => false,
		'page_template' => false,
	),
);

function add_action( $hook, $callback ) {
	$GLOBALS['be_test']['actions'][ $hook ][] = $callback;
}

function add_filter( $hook, $callback ) {
	$GLOBALS['be_test']['filters'][ $hook ][] = $callback;
}

function apply_filters( $hook, $value ) {
	$args = func_get_args();
	if ( empty( $GLOBALS['be_test']['filters'][ $hook ] ) ) {
		return $value;
	}
	foreach ( $GLOBALS['be_test']['filters'][ $hook ] as $callback ) {
		$value = call_user_func_array( $callback, array_slice( $args, 1 ) );
	}
	return $value;
}

function add_theme_support( $feature ) {
	$GLOBALS['be_test']['theme_support'][] = $feature;
}

function add_image_size( $name, $width, $height, $crop = false ) {
	$GLOBALS['be_test']['image_sizes'][ $name ] = array( $width, $height, $crop );
}

function get_post_meta( $post_id, $key, $single = false ) {
	return isset( $GLOBALS['be_test']['meta'][ $post_id ][ $key ] ) ? $GLOBALS['be_test']['meta'][ $post_id ][ $key ] : '';
}

function update_post_meta( $post_id, $key, $value ) {
	$GLOBALS['be_test']['meta'][ $post_id ][ $key ] = $value;
	return true;
}

function get_permalink( $post_id ) {
	$post = be_test_post( $post_id );
	$slug = $post && isset( $post->post_name ) ? $post->post_name : (string) $post_id;
	return 'https://ebdaa.test/' . $slug . '/';
}

function get_the_title( $post_id ) {
	$post = be_test_post( $post_id );
	return $post && isset( $post->post_title ) ? $post->post_title : 'Post ' . $post_id;
}

function get_the_date( $format, $post ) {
	return date( $format, strtotime( is_object( $post ) ? $post->post_date : be_test_post( $post )->post_date ) );
}

function get_post_thumbnail_id( $post_id ) {
	$post = be_test_post( $post_id );
	return $post && isset( $post->thumbnail ) ? $post->thumbnail : 0;
}

function wp_get_attachment_image_src( $id, $size = 'thumbnail' ) {
	return array( 'https://ebdaa.test/uploads/' . $id . '-' . $size . '.webp', 800, 500 );
}

function get_the_category( $post_id ) {
	return isset( $GLOBALS['be_test']['post_categories'][ $post_id ] ) ? $GLOBALS['be_test']['post_categories'][ $post_id ] : array();
}

function get_categories() {
	return array_values( $GLOBALS['be_test']['categories'] );
}

function get_category_link( $term_id ) {
	return 'https://ebdaa.test/category/' . $term_id . '/';
}

function get_page_by_path( $path, $output = OBJECT, $post_type = 'page' ) {
	return isset( $GLOBALS['be_test']['pages_by_path'][ $path ] ) ? $GLOBALS['be_test']['pages_by_path'][ $path ] : null;
}

function wp_insert_post( $postarr, $wp_error = false ) {
	$GLOBALS['be_test']['inserted_posts'][] = $postarr;

	if ( $GLOBALS['be_test']['insert_error'] ) {
		return new WP_Error( 'could_not_insert_page' );
	}

	return 501 + count( $GLOBALS['be_test']['inserted_posts'] );
}

class WP_Error {
	private $message;

	public function __construct( $message ) {
		$this->message = $message;
	}

	public function get_error_message() {
		return $this->message;
	}
}

function is_wp_error( $thing ) {
	return $thing instanceof WP_Error;
}

function wp_trim_words( $content, $count ) {
	$words = preg_split( '/\s+/u', trim( strip_tags( (string) $content ) ) );
	return implode( ' ', array_slice( $words, 0, $count ) );
}

function esc_html( $value ) {
	return htmlspecialchars( (string) $value, ENT_QUOTES, 'UTF-8' );
}

function esc_attr( $value ) {
	return htmlspecialchars( (string) $value, ENT_QUOTES, 'UTF-8' );
}

function esc_url( $value ) {
	return htmlspecialchars( (string) $value, ENT_QUOTES, 'UTF-8' );
}

function esc_html__( $text, $domain = null ) {
	return htmlspecialchars( $text, ENT_QUOTES, 'UTF-8' );
}

function esc_html_e( $text, $domain = null ) {
	echo esc_html__( $text, $domain );
}

function esc_attr__( $text, $domain = null ) {
	return htmlspecialchars( $text, ENT_QUOTES, 'UTF-8' );
}

function __( $text, $domain = null ) {
	return $text;
}

function _e( $text, $domain = null ) {
	echo $text;
}

function wp_kses_post( $value ) {
	return (string) $value;
}

function get_template_directory_uri() {
	return 'https://ebdaa.test/wp-content/themes/Ebdaa';
}

function home_url( $path = '' ) {
	return 'https://ebdaa.test' . $path;
}

function get_post_type_archive_link( $type ) {
	return 'https://ebdaa.test/blog/';
}

function get_query_var( $key, $default = '' ) {
	return isset( $GLOBALS['be_test']['query_vars'][ $key ] ) ? $GLOBALS['be_test']['query_vars'][ $key ] : $default;
}

function is_singular( $type = '' ) {
	return $GLOBALS['be_test']['context']['singular'];
}

function is_home() {
	return $GLOBALS['be_test']['context']['home'];
}

function is_archive() {
	return $GLOBALS['be_test']['context']['archive'];
}

function is_page_template( $template = '' ) {
	return $GLOBALS['be_test']['context']['page_template'];
}

function get_queried_object() {
	return isset( $GLOBALS['be_test_queried'] ) ? $GLOBALS['be_test_queried'] : null;
}

function get_previous_post() {
	return isset( $GLOBALS['be_test_prev'] ) ? $GLOBALS['be_test_prev'] : null;
}

function get_next_post() {
	return isset( $GLOBALS['be_test_next'] ) ? $GLOBALS['be_test_next'] : null;
}

function get_template_part( $slug, $name = '', $args = array() ) {
	$path = $GLOBALS['be_test_theme_dir'] . '/' . $slug . ( '' !== $name ? '-' . $name : '' ) . '.php';
	include $path;
}

function wp_enqueue_script( $handle, $src = false, $deps = array(), $version = false, $footer = false ) {
	$GLOBALS['be_test']['enqueued'][ $handle ] = $src;
}

function wp_enqueue_style( $handle, $src = false, $deps = array(), $version = false ) {
	$GLOBALS['be_test']['enqueued'][ $handle ] = $src;
}

function wp_add_inline_script( $handle, $data, $position = 'after' ) {
	$GLOBALS['be_test']['inline'][ $handle ] = $data;
}

function wp_json_encode( $data ) {
	return json_encode( $data );
}

function be_test_post( $post_id ) {
	return isset( $GLOBALS['be_test']['posts'][ $post_id ] ) ? $GLOBALS['be_test']['posts'][ $post_id ] : null;
}

class WP_Query {
	public $posts;

	public function __construct( $args ) {
		$posts = array();
		foreach ( $GLOBALS['be_test']['posts'] as $post ) {
			if ( isset( $args['post_type'] ) && $post->post_type !== $args['post_type'] ) {
				continue;
			}
			if ( isset( $args['post_status'] ) && $post->post_status !== $args['post_status'] ) {
				continue;
			}
			if ( ! empty( $args['post__not_in'] ) && in_array( (int) $post->ID, (array) $args['post__not_in'], true ) ) {
				continue;
			}
			if ( ! empty( $args['cat'] ) ) {
				$ids = array();
				foreach ( isset( $GLOBALS['be_test']['post_categories'][ $post->ID ] ) ? $GLOBALS['be_test']['post_categories'][ $post->ID ] : array() as $term ) {
					$ids[] = $term->term_id;
				}
				if ( ! in_array( (int) $args['cat'], $ids, true ) ) {
					continue;
				}
			}
			$posts[] = $post;
		}
		$order = isset( $args['order'] ) ? strtoupper( $args['order'] ) : 'DESC';
		usort( $posts, function ( $a, $b ) use ( $order ) {
			$cmp = strcmp( $a->post_date, $b->post_date );
			return 'ASC' === $order ? $cmp : -$cmp;
		} );
		if ( isset( $args['posts_per_page'] ) && (int) $args['posts_per_page'] > 0 ) {
			$posts = array_slice( $posts, 0, (int) $args['posts_per_page'] );
		}
		$this->posts = $posts;
	}
}

$GLOBALS['be_test_theme_dir'] = $theme_dir;
require $theme_dir . '/functions.php';

$GLOBALS['be_test']['categories'] = array(
	2 => (object) array( 'term_id' => 2, 'name' => 'نصائح', 'slug' => 'tips', 'count' => 2 ),
	3 => (object) array( 'term_id' => 3, 'name' => 'المتاجر', 'slug' => 'stores', 'count' => 1 ),
	4 => (object) array( 'term_id' => 4, 'name' => 'الشركات', 'slug' => 'companies', 'count' => 1 ),
);

$blog_posts = array(
	101 => array( 'كيف تختار الدومين المناسب لموقعك؟', '2026-11-18', 2, 4200, 11, 'nginx domain' ),
	102 => array( '7 أسباب تجعل متجرك الإلكتروني يفقد العملاء', '2026-11-15', 3, 3150, 12, 'checkout flow' ),
	103 => array( 'لماذا تحتاج الشركات إلى موقع احترافي في 2026؟', '2026-11-12', 4, 2780, 13, 'business site' ),
	104 => array( 'تحسين محركات البحث للمبتدئين: 5 خطوات عملية', '2026-11-09', 2, 1960, 14, 'seo basics' ),
	105 => array( 'كيف تبدأ منصة تعليمية أونلاين؟', '2026-11-01', 4, 920, 15, 'online courses' ),
);

foreach ( $blog_posts as $id => $data ) {
	$GLOBALS['be_test']['posts'][ $id ] = (object) array(
		'ID'           => $id,
		'post_type'    => 'post',
		'post_status'  => 'publish',
		'post_date'    => $data[1],
		'post_title'   => $data[0],
		'post_name'    => 'post-' . $id,
		'post_excerpt' => 'ملخص المقال رقم ' . $id,
		'post_content' => '<p>' . $data[5] . '</p>',
		'thumbnail'    => $data[4],
	);
	$GLOBALS['be_test']['post_categories'][ $id ] = array( $GLOBALS['be_test']['categories'][ $data[2] ] );
	$GLOBALS['be_test']['meta'][ $id ]['_be_views'] = $data[3];
}

$GLOBALS['be_test']['posts'][999] = (object) array(
	'ID'          => 999,
	'post_type'   => 'page',
	'post_status' => 'publish',
	'post_date'   => '2026-11-20',
	'post_title'  => 'صفحة ثابتة',
	'post_name'   => 'static-page',
);

$failures = array();

function check( $condition, $message ) {
	global $failures;
	if ( ! $condition ) {
		$failures[] = $message;
	}
	echo ( $condition ? 'PASS ' : 'FAIL ' ) . $message . PHP_EOL;
}

/* --- Data layer --- */

if ( function_exists( 'be_blog_image_size' ) ) {
	be_blog_image_size();
}
check( isset( $GLOBALS['be_test']['image_sizes']['be-post-card'] ), 'the be-post-card image size is registered for post thumbnails' );

$latest = be_blog_posts( 3 );
check( count( $latest ) === 3, 'the blog section requests exactly three posts' );
check( $latest[0]['title'] === $blog_posts[101][0], 'posts are ordered newest first' );
check( count( be_blog_posts() ) === 5, 'only published posts are returned, never pages' );

$first = $latest[0];
check( $first['url'] === 'https://ebdaa.test/post-101/', 'each post carries its real permalink' );
check( $first['category'] === 'نصائح', 'the post category comes from WordPress terms' );
check( $first['image'] === 'https://ebdaa.test/uploads/11-be-post-card.webp', 'the featured image uses the registered card size' );
check( $first['date'] === '18 November 2026', 'the post date is formatted for display' );
check( $first['views'] === 4200, 'views are read from post meta' );
check( $first['reading_time'] > 0, 'reading time is derived from the post content' );

$top = be_blog_top_posts( 5 );
check( $top[0]['id'] === 101 && $top[3]['id'] === 104, 'the most viewed widget sorts by view count' );

$related = be_blog_related_posts( $GLOBALS['be_test']['posts'][101], 2 );
check( count( $related ) === 2, 'the single page offers two related posts' );
check( $related[0]['id'] === 104, 'related posts prefer the same category' );
check( ! in_array( 101, array_column( $related, 'id' ), true ), 'the current post is excluded from related posts' );

be_blog_record_view( 101 );
check( (int) get_post_meta( 101, '_be_views', true ) === 4201, 'opening a post increments its view counter' );

/* --- Home section --- */

ob_start();
include $theme_dir . '/template-parts/blog.php';
$html = ob_get_clean();
check( strpos( $html, 'id="blog-home"' ) !== false, 'the home page renders the blog section wrapper' );
check( substr_count( $html, 'class="po"' ) === 3, 'the section renders three post cards' );
check( strpos( $html, 'class="posts p3" id="hposts"' ) !== false, 'cards are placed in #hposts with the original p3 class' );
check( strpos( $html, 'href="post-1.html"' ) === false, 'the section no longer links to static html files' );
check( strpos( $html, 'عرض كل المقالات' ) !== false, 'the section keeps the link to every article' );

/* --- Card --- */

ob_start();
$args = array( 'post' => $first, 'index' => 1 );
include $theme_dir . '/template-parts/blog/card.php';
$html = ob_get_clean();
check( strpos( $html, 'href="https://ebdaa.test/post-101/"' ) !== false, 'a card links to the real post' );
check( strpos( $html, 'animation-delay:0.08s' ) !== false, 'cards keep the staggered reveal delay' );
check( strpos( $html, '4,200' ) !== false, 'views are formatted with thousands separators' );
$args = array( 'post' => $first, 'big' => true );
ob_start();
include $theme_dir . '/template-parts/blog/card.php';
$big_html = ob_get_clean();
check( strpos( $big_html, 'class="po big"' ) !== false, 'the featured archive card keeps the big class' );

/* --- Sidebar --- */

ob_start();
get_template_part( 'template-parts/blog/sidebar', '', array(
	'latest'     => be_blog_posts( 5 ),
	'top'        => be_blog_top_posts( 5 ),
	'categories' => get_categories(),
) );
$html = ob_get_clean();
check( strpos( $html, '<aside class="side"' ) !== false, 'the sidebar uses the original side widget wrapper' );
check( substr_count( $html, 'class="mi"' ) === 10, 'latest and most viewed widgets each render five posts' );
check( substr_count( $html, 'https://ebdaa.test/category/' ) === 3, 'category chips link to real WordPress archives' );
check( strpos( $html, 'post-1.html' ) === false, 'sidebar links are no longer static html files' );

/* --- Archive --- */

ob_start();
get_template_part( 'template-parts/blog/archive' );
$html = ob_get_clean();
check( strpos( $html, '<div class="ban"' ) !== false && strpos( $html, 'class="wrap bl"' ) !== false, 'the archive keeps the original banner and two-column layout' );
check( strpos( $html, 'class="po big"' ) !== false && substr_count( $html, 'class="po"' ) === 4, 'the newest archive post is featured and the rest are regular cards' );
check( strpos( $html, 'id="main"' ) !== false && strpos( $html, 'id="latest"' ) !== false, 'the archive includes both the posts column and the sidebar' );

/* --- Single --- */

$GLOBALS['be_test_queried']  = $GLOBALS['be_test']['posts'][101];
$GLOBALS['be_test_prev']     = $GLOBALS['be_test']['posts'][102];
$GLOBALS['be_test_next']     = $GLOBALS['be_test']['posts'][104];
ob_start();
get_template_part( 'template-parts/blog/single' );
$html = ob_get_clean();
check( strpos( $html, '<article class="art"' ) !== false, 'the single page renders the original article wrapper' );
check( strpos( $html, 'كيف تختار الدومين المناسب لموقعك؟' ) !== false, 'the article title comes from the post' );
check( strpos( $html, '<p>nginx domain</p>' ) !== false, 'the article body comes from the post content' );
check( strpos( $html, 'class="badge"' ) !== false && strpos( $html, 'نصائح' ) !== false, 'the category badge comes from the post terms' );
check( strpos( $html, 'href="https://ebdaa.test/post-102/"' ) !== false, 'previous and next links use real permalinks' );
check( strpos( $html, 'class="rel"' ) !== false && substr_count( $html, 'class="po"' ) === 2, 'related posts render two cards' );
check( strpos( $html, 'https://wa.me/?text=' ) !== false, 'share links use the post permalink' );

/* --- Templates and assets --- */

foreach ( array( 'single.php', 'archive.php', 'page-blog.php' ) as $template ) {
	$source = file_get_contents( $theme_dir . '/' . $template );
	check( strpos( $source, 'template-parts/blog/' ) !== false, "{$template} delegates to the blog template parts" );
}

/* --- Blog page --- */

$page_template = file_get_contents( $theme_dir . '/page-blog.php' );
check( strpos( $page_template, 'Template Name: Blog' ) !== false, 'the page template is named Blog' );

$blog_page_id = be_blog_ensure_page();
check( count( $GLOBALS['be_test']['inserted_posts'] ) === 1, 'the Blog page is created when none exists' );
$inserted_page = $GLOBALS['be_test']['inserted_posts'][0];
check( $inserted_page['post_title'] === 'Blog', 'the created page is titled Blog' );
check( $inserted_page['post_name'] === 'blog', 'the created page uses the blog slug' );
check( $inserted_page['post_type'] === 'page' && $inserted_page['post_status'] === 'publish', 'the created page is a published page' );
check( get_post_meta( $blog_page_id, '_wp_page_template', true ) === 'page-blog.php', 'the Blog page uses the Blog template' );

$GLOBALS['be_test']['pages_by_path']['blog'] = (object) array( 'ID' => 888 );
be_blog_ensure_page();
check( count( $GLOBALS['be_test']['inserted_posts'] ) === 1, 'an existing Blog page is reused, not duplicated' );
check( get_post_meta( 888, '_wp_page_template', true ) === 'page-blog.php', 'the existing page is related to the Blog template' );

unset( $GLOBALS['be_test']['pages_by_path']['blog'] );
$GLOBALS['be_test']['insert_error'] = true;
check( is_wp_error( be_blog_ensure_page() ), 'a failed page insert is surfaced as an error' );
$GLOBALS['be_test']['insert_error'] = false;

$home_js = file_get_contents( $theme_dir . '/assets/js/home.js' );
check( strpos( $home_js, "#hposts').innerHTML" ) === false, 'the home script no longer overwrites server-rendered posts' );
$footer = file_get_contents( $theme_dir . '/footer.php' );
check( strpos( $footer, 'assets/js/posts.js' ) === false, 'the static posts data file is no longer loaded' );

$GLOBALS['be_test']['context']['singular'] = true;
be_blog_enqueue_assets();
check( isset( $GLOBALS['be_test']['enqueued']['be-blog'] ), 'the blog interaction script is enqueued on a post page' );

if ( $failures ) {
	echo count( $failures ) . ' test(s) failed.' . PHP_EOL;
	exit( 1 );
}

echo 'All blog tests passed.' . PHP_EOL;
