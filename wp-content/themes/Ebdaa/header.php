<?php
$header_logo         = get_field( 'field_header_logo', 'options' );
$header_link         = get_field( 'field_header_link', 'options' );
$header_link_name    = get_field( 'field_header_link_name', 'options' );
$header_nav_links    = get_field( 'field_header_nav_links', 'options' );
$header_button_label = get_field( 'field_header_button_label', 'options' );
$header_button_link  = get_field( 'field_header_button_link', 'options' );

if ( ! is_array( $header_nav_links ) || empty( $header_nav_links ) ) {
	$header_nav_links = be_header_default_nav_links();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>إبداع للتسويق والتطوير التقني</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" href="assets/img/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(  ) . '/assets/css/style.css' ?>">
    <?php if ( ! be_is_services_context() ) : ?>
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(  ) . '/assets/css/home.css' ?>">
    <?php endif; ?>
    <?php wp_head(  ) ; ?>
</head>

<body>
    <header id="hd">
        <div class="wrap nav">
            <?php if ( $header_logo ) : ?>
            <a href="<?php echo esc_url( $header_link ); ?>"><img src="<?php echo esc_url( $header_logo ); ?>"
                        alt="<?php echo esc_attr( $header_link_name ); ?>"></a>
            <?php endif; ?>
            <ul id="mn">
                <?php foreach ( $header_nav_links as $header_nav_index => $header_nav_link ) : ?>
                <li><a <?php echo 0 === $header_nav_index ? 'class="on" ' : ''; ?>href="<?php echo be_header_href( $header_nav_link['url'] ); ?>"><?php echo esc_html( $header_nav_link['label'] ); ?></a></li>
                <?php endforeach; ?>
            </ul><a class="btn pri" target="_blank" rel="noopener noreferrer" href="<?php echo be_header_href( $header_button_link ); ?>"><?php echo esc_html( $header_button_label ); ?></a><button class="burger" id="bg"
                aria-label="القائمة">☰</button>
        </div>
    </header>

    <main>