<?php
$footer_logo        = get_field( 'field_footer_logo', 'options' );
$footer_link        = get_field( 'field_footer_link', 'options' );
$footer_link_name   = get_field( 'field_footer_link_name', 'options' );
$footer_quick_links = get_field( 'field_footer_quick_links', 'options' );
$footer_services    = get_field( 'field_footer_services', 'options' );
$footer_email       = get_field( 'field_footer_contact_email', 'options' );
$footer_phone       = get_field( 'field_footer_contact_phone', 'options' );
$footer_socials     = get_field( 'field_footer_social_links', 'options' );
$popup_image        = get_field( 'field_popup_image', 'options' );

if ( ! is_array( $footer_quick_links ) || empty( $footer_quick_links ) ) {
	$footer_quick_links = be_footer_default_quick_links();
}

if ( ! is_array( $footer_services ) || empty( $footer_services ) ) {
	$footer_services = be_footer_default_services();
}

if ( ! is_array( $footer_socials ) || empty( $footer_socials ) ) {
	$footer_socials = be_footer_default_social_links();
}
?>
  </main>

    <footer id="footer">
        <div class="wrap">
            <div class="fg">
                <div><a href="<?php echo esc_url( $footer_link ); ?>"><img src="<?php echo esc_url( $footer_logo ); ?>"
                            alt="<?php echo esc_attr( $footer_link_name ); ?>"></a>
                    <p style="color:var(--mut);font-size:14px;margin:0">Build · Grow · Inspire</p>
                </div>
                <div>
                    <h4>روابط سريعة</h4>
                    <ul>
                        <?php foreach ( $footer_quick_links as $footer_quick_link ) : ?>
                            <li><a href="<?php echo esc_url( $footer_quick_link['url'] ); ?>"><?php echo esc_html( $footer_quick_link['label'] ); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div>
                    <h4>خدماتنا</h4>
                    <ul>
                        <?php foreach ( $footer_services as $footer_service ) : ?>
                            <li><?php echo esc_html( $footer_service['label'] ); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div>
                    <h4>تواصل معنا</h4>
                    <ul>
                        <li>✉ <?php echo esc_html( $footer_email ); ?></li>
                        <li dir="ltr" style="text-align:right">☎ <?php echo esc_html( $footer_phone ); ?></li>
                    </ul>
                    <div class="soc">
                        <?php foreach ( $footer_socials as $footer_social ) : ?>
                            <a href="<?php echo esc_url( $footer_social['url'] ); ?>"><?php if ( ! empty( $footer_social['icon'] ) ) : ?>
                                    <img src="<?php echo esc_url( $footer_social['icon'] ); ?>" alt="<?php echo esc_attr( $footer_social['label'] ); ?>">
                                <?php else : ?>
                                    <?php echo esc_html( $footer_social['label'] ); ?>
                                <?php endif; ?></a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div>
                    <h4>اشترك في نشرتنا البريدية</h4><small style="color:var(--mut)">ليصلك كل جديد عن عالم
                        التقنية</small>
                    <form class="nl"
                        onsubmit="event.preventDefault();this.querySelector('input').value='';this.querySelector('button').textContent='✓'">
                        <input type="email" placeholder="بريدك الإلكتروني" required><button
                            aria-label="إرسال">➤</button></form>
                </div>
            </div>
            <div class="copy"><span>© 2025 إبداع. جميع الحقوق محفوظة</span><i class="ln"></i><b>Build · Grow ·
                    Inspire</b></div>
        </div>
    </footer>

    <?php if ( ! be_is_services_context() ) : ?>
    <script src="<?php echo get_template_directory_uri(  ) . '/assets/js/home.js' ?>"></script>
    <?php endif; ?>
    <?php if ( ! empty( $popup_image ) ) : ?>
    <div id="be-popup" class="be-popup" data-popup-image="<?php echo esc_url( $popup_image ); ?>" hidden>
        <div class="be-popup-card">
            <button class="be-popup-close" type="button" aria-label="إغلاق">&times;</button>
            <img class="be-popup-image" src="<?php echo esc_url( $popup_image ); ?>" alt="إعلان">
        </div>
    </div>
    <script src="<?php echo esc_url( get_template_directory_uri() . '/assets/js/popup.js' ); ?>"></script>
    <?php endif; ?>
    <?php wp_footer(); ?>
</body>

</html>
