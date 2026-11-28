<?php
$reviews_items = get_field( 'field_reviews_items', 'options' );

if ( ! is_array( $reviews_items ) || empty( $reviews_items ) ) {
	$reviews_items = be_reviews_default_items();
}
?>
<section>
            <div class="wrap">
                <div class="tst rv" id="ts">
                    <?php foreach ( $reviews_items as $index => $review ) : ?>
                        <div class="sl<?php echo 0 === $index ? ' on' : ''; ?>"><span class="qm">”</span><q><?php echo esc_html( $review['quote'] ); ?></q>
                            <?php if ( ! empty( $review['avatar'] ) ) : ?>
                                <img src="<?php echo esc_url( $review['avatar'] ); ?>" alt="<?php echo esc_attr( $review['name'] ); ?>">
                            <?php elseif ( ! empty( $review['initial'] ) ) : ?>
                                <i class="av"><?php echo esc_html( $review['initial'] ); ?></i>
                            <?php endif; ?>
                            <div><cite><?php echo esc_html( $review['name'] ); ?></cite><small><?php echo esc_html( $review['role'] ); ?></small></div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="pg" id="pg"></div>
            </div>
        </section>
