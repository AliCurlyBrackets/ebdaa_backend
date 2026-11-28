<?php
$post  = isset( $args['post'] ) ? $args['post'] : array();
$big   = ! empty( $args['big'] );
$delay = isset( $args['index'] ) ? (float) $args['index'] * 0.08 : 0;
$image = '' !== $post['image'] ? ' style="background-image:url(' . esc_url( $post['image'] ) . ')"' : '';
?>
<a class="po<?php echo $big ? ' big' : ''; ?>" href="<?php echo esc_url( $post['url'] ); ?>" style="animation-delay:<?php echo number_format( $delay, 2 ); ?>s">
    <div class="th"<?php echo $image; ?>><span class="cat"><?php echo esc_html( $post['category'] ); ?></span></div>
    <div class="pb2">
        <h3><?php echo esc_html( $post['title'] ); ?></h3>
        <p><?php echo esc_html( $post['excerpt'] ); ?></p>
        <div class="mt2"><span>📅 <?php echo esc_html( $post['date'] ); ?></span><span>👁 <?php echo esc_html( number_format( $post['views'], 0, '.', ',' ) ); ?> <?php echo esc_html__( 'مشاهدة', 'be' ); ?></span><span>⏱ <?php echo esc_html( $post['reading_time'] ); ?> <?php echo esc_html__( 'دقائق قراءة', 'be' ); ?></span></div>
        <span class="more"><?php echo esc_html__( 'اقرأ المقال ←', 'be' ); ?></span>
    </div>
</a>
