<?php
$faq_tag   = get_field( 'field_faq_tag', 'options' );
$faq_title = get_field( 'field_faq_title', 'options' );
$faq_items = get_field( 'field_faq_items', 'options' );

if ( ! is_array( $faq_items ) || empty( $faq_items ) ) {
	$faq_items = be_faq_default_items();
}
?>
        <section id="faq">
            <div class="wrap">
                <p class="tag rv"><?php echo esc_html( $faq_tag ); ?></p>
                <h2 class="ttl rv"><?php echo esc_html( $faq_title ); ?></h2>
                <div class="faq"><?php foreach ( $faq_items as $index => $item ) : ?>
                    <div class="q<?php echo 0 === $index ? ' open' : ''; ?>"><button><?php echo esc_html( $item['question'] ); ?><i>＋</i></button>
                        <div class="a"><p><?php echo esc_html( $item['answer'] ); ?></p></div>
                    </div><?php endforeach; ?></div>
            </div>
        </section>

