<?php
$posts      = be_blog_posts();
$sidebar_args = array(
	'latest'     => be_blog_posts( 5 ),
	'top'        => be_blog_top_posts( 5 ),
	'categories' => get_categories(),
);
?>
<div class="ban">
    <div class="wrap">
        <h1><?php echo esc_html__( 'مدونة', 'be' ); ?> <span><?php echo esc_html__( 'إبداع', 'be' ); ?></span></h1>
        <p><?php echo esc_html__( 'مقالات ونصائح في التسويق والتطوير التقني لتنمية أعمالك', 'be' ); ?></p>
        <div class="crumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html__( 'الرئيسية', 'be' ); ?></a><span>›</span><span><?php echo esc_html__( 'المدونة', 'be' ); ?></span></div>
    </div>
</div>
<div class="wrap bl">
    <div id="main">
        <div class="posts"><?php foreach ( $posts as $index => $post ) : ?><?php get_template_part( 'template-parts/blog/card', '', array( 'post' => $post, 'index' => $index, 'big' => 0 === $index && count( $posts ) > 2 ) ); ?><?php endforeach; ?></div>
    </div>
    <?php get_template_part( 'template-parts/blog/sidebar', '', $sidebar_args ); ?>
</div>
