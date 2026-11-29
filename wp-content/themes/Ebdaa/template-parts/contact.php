<?php
$contact_tag                      = get_field( 'field_contact_tag', 'options' );
$contact_title                    = get_field( 'field_contact_title', 'options' );
$contact_highlight                = get_field( 'field_contact_highlight', 'options' );
$contact_description              = get_field( 'field_contact_description', 'options' );
$contact_benefits                 = get_field( 'field_contact_benefits', 'options' );
$contact_form_name_placeholder    = get_field( 'field_contact_form_name_placeholder', 'options' );
$contact_form_phone_placeholder   = get_field( 'field_contact_form_phone_placeholder', 'options' );
$contact_form_services            = get_field( 'field_contact_form_services', 'options' );
$contact_form_message_placeholder = get_field( 'field_contact_form_message_placeholder', 'options' );
$contact_form_button_label        = get_field( 'field_contact_form_button_label', 'options' );

if ( ! is_array( $contact_benefits ) || empty( $contact_benefits ) ) {
	$contact_benefits = be_contact_default_benefits();
}

if ( ! is_array( $contact_form_services ) || empty( $contact_form_services ) ) {
	$contact_form_services = be_contact_default_services();
}
?>
<section id="contact">
            <div class="wrap">
                <div class="fin rv">
                    <div>
                        <p class="tag"><?php echo esc_html( $contact_tag ); ?></p>
                        <h2><?php echo esc_html( $contact_title ); ?> <span><?php echo esc_html( $contact_highlight ); ?></span></h2>
                        <p><?php echo esc_html( $contact_description ); ?></p>
                        <ul><?php foreach ( $contact_benefits as $benefit ) : ?>
                            <li><?php echo esc_html( $benefit['text'] ); ?></li>
                            <?php endforeach; ?></ul>
                    </div>
                    <form class="fm" id="fm"><input name="n" placeholder="<?php echo esc_attr( $contact_form_name_placeholder ); ?>" required><input name="p" type="tel"
                            placeholder="<?php echo esc_attr( $contact_form_phone_placeholder ); ?>" required><select name="s">
                            <?php foreach ( $contact_form_services as $service ) : ?>
                            <option><?php echo esc_html( $service['name'] ); ?></option>
                            <?php endforeach; ?></select><textarea name="m" placeholder="<?php echo esc_attr( $contact_form_message_placeholder ); ?>"></textarea><button
                            class="btn pri" style="justify-content:center"><?php echo esc_html( $contact_form_button_label ); ?></button></form>
                </div>
            </div>
        </section>
