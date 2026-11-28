<?php
$latest     = isset( $args['latest'] ) ? $args['latest'] : array();
$top        = isset( $args['top'] ) ? $args['top'] : array();
$categories = isset( $args['categories'] ) ? $args['categories'] : array();
?>
<aside class="side">
    <div class="wd"><h4><?php echo esc_html__( 'بحث', 'be' ); ?></h4>
        <form class="sr" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>"><input name="s" type="search" placeholder="<?php echo esc_attr__( 'ابحث في المقالات...', 'be' ); ?>"><button type="submit" aria-label="<?php echo esc_attr__( 'بحث', 'be' ); ?>">⌕</button></form>
    </div>
    <div class="wd"><h4><?php echo esc_html__( 'أحدث المقالات', 'be' ); ?></h4>
        <div id="latest"><?php foreach ( $latest as $post ) : ?><a class="mi" href="<?php echo esc_url( $post['url'] ); ?>"><span class="mth"<?php echo '' !== $post['image'] ? ' style="background-image:url(' . esc_url( $post['image'] ) . ')"' : ''; ?>></span><div><b><?php echo esc_html( $post['title'] ); ?></b><small><?php echo esc_html( $post['date'] ); ?></small></div></a><?php endforeach; ?></div>
    </div>
    <div class="wd"><h4><?php echo esc_html__( 'الأكثر مشاهدة', 'be' ); ?></h4>
        <div id="top"><?php foreach ( $top as $rank => $post ) : ?><a class="mi" href="<?php echo esc_url( $post['url'] ); ?>"><span class="rk"><?php echo esc_html( $rank + 1 ); ?></span><div><b><?php echo esc_html( $post['title'] ); ?></b><small>👁 <?php echo esc_html( number_format( $post['views'], 0, '.', ',' ) ); ?> <?php echo esc_html__( 'مشاهدة', 'be' ); ?></small></div></a><?php endforeach; ?></div>
    </div>
    <div class="wd"><h4><?php echo esc_html__( 'التصنيفات', 'be' ); ?></h4>
        <div class="chs" id="cats"><?php foreach ( $categories as $category ) : ?><a href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>"><?php echo esc_html( $category->name ); ?> (<?php echo esc_html( $category->count ); ?>)</a><?php endforeach; ?></div>
    </div>
    <div class="wd cta2"><small><?php echo esc_html__( 'موقعك يبدأ من', 'be' ); ?></small><b><?php echo esc_html__( '3000 جنيه', 'be' ); ?></b><p><?php echo esc_html__( 'والاستضافة والدومين علينا', 'be' ); ?></p><a class="btn pri" href="#contact"><?php echo esc_html__( 'شاهد الباقات', 'be' ); ?></a></div>
</aside>
