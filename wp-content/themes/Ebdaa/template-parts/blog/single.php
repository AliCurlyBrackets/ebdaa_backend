<?php
$queried = get_queried_object();
$post    = be_blog_post( $queried );
$shared  = urlencode( $post['url'] );
$prev    = get_previous_post();
$next    = get_next_post();
$related = be_blog_related_posts( $queried, 2 );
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
        <div class="crumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html__( 'الرئيسية', 'be' ); ?></a><span>›</span><a href="<?php echo esc_url( get_post_type_archive_link( 'post' ) ); ?>"><?php echo esc_html__( 'المدونة', 'be' ); ?></a><span>›</span><span><?php echo esc_html( $post['category'] ); ?></span></div>
    </div>
</div>
<div class="wrap bl">
    <div id="main">
        <article class="art">
            <a class="badge" href="<?php echo esc_url( $post['category_url'] ); ?>"><?php echo esc_html( $post['category'] ); ?></a>
            <h2><?php echo esc_html( $post['title'] ); ?></h2>
            <div class="mt2"><span>📅 <?php echo esc_html( $post['date'] ); ?></span><span>👁 <?php echo esc_html( number_format( $post['views'], 0, '.', ',' ) ); ?> <?php echo esc_html__( 'مشاهدة', 'be' ); ?></span><span>⏱ <?php echo esc_html( $post['reading_time'] ); ?> <?php echo esc_html__( 'دقائق قراءة', 'be' ); ?></span></div>
            <div class="ac"><div class="aci"<?php echo '' !== $post['image'] ? ' style="background-image:url(' . esc_url( $post['image'] ) . ')"' : ''; ?>></div></div>
            <div class="bd"><?php echo wp_kses_post( $post['content'] ); ?></div>
            <div class="sh"><b><?php echo esc_html__( 'شارك المقال:', 'be' ); ?></b><button id="cp" type="button"><?php echo esc_html__( 'نسخ الرابط', 'be' ); ?></button><a target="_blank" rel="noopener" href="https://wa.me/?text=<?php echo esc_url( $shared ); ?>"><?php echo esc_html__( 'واتساب', 'be' ); ?></a><a target="_blank" rel="noopener" href="https://twitter.com/intent/tweet?url=<?php echo esc_url( $shared ); ?>">X</a></div>
            <div class="pn"><?php if ( $prev ) : $previous = be_blog_post( $prev ); ?><a href="<?php echo esc_url( $previous['url'] ); ?>"><small>→ <?php echo esc_html__( 'المقال السابق', 'be' ); ?></small><b><?php echo esc_html( $previous['title'] ); ?></b></a><?php else : ?><span></span><?php endif; ?><?php if ( $next ) : $following = be_blog_post( $next ); ?><a href="<?php echo esc_url( $following['url'] ); ?>"><small><?php echo esc_html__( 'المقال التالي ←', 'be' ); ?></small><b><?php echo esc_html( $following['title'] ); ?></b></a><?php else : ?><span></span><?php endif; ?></div>
        </article>
        <?php if ( ! empty( $related ) ) : ?>
        <div class="rel"><h3><?php echo esc_html__( 'مقالات ذات صلة', 'be' ); ?></h3><div class="posts"><?php foreach ( $related as $index => $item ) : ?><?php get_template_part( 'template-parts/blog/card', '', array( 'post' => $item, 'index' => $index ) ); ?><?php endforeach; ?></div></div>
        <?php endif; ?>
    </div>
    <?php get_template_part( 'template-parts/blog/sidebar', '', $sidebar_args ); ?>
</div>
