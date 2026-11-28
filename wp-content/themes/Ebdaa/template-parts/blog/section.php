<?php
$posts = be_blog_posts( 3 );
?>
<section class="hbl" id="blog-home">
    <div class="wrap">
        <p class="tag rv"><?php echo esc_html__( 'المدونة', 'be' ); ?></p>
        <h2 class="ttl rv"><?php echo esc_html__( 'أحدث المقالات والنصائح', 'be' ); ?></h2>
        <div class="posts p3" id="hposts"><?php foreach ( $posts as $index => $post ) : ?><?php get_template_part( 'template-parts/blog/card', '', array( 'post' => $post, 'index' => $index ) ); ?><?php endforeach; ?></div>
        <div style="text-align:center;margin-top:28px"><a class="btn pri" href="<?php echo esc_url( get_post_type_archive_link( 'post' ) ); ?>"><?php echo esc_html__( 'عرض كل المقالات ←', 'be' ); ?></a></div>
    </div>
</section>
