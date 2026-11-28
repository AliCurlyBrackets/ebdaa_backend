<?php
$header_logo      = get_field( 'field_header_logo', 'options' );
$header_link      = get_field( 'field_header_link', 'options' );
$header_link_name = get_field( 'field_header_link_name', 'options' );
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
                <li><a class="on" href="#home">الرئيسية</a></li>
                <li><a href="services.html">خدماتنا</a></li>
                <li><a href="#works">أعمالنا</a></li>
                <li><a href="#about">من نحن</a></li>
                <li><a href="#clients">عملاؤنا</a></li>
                <li><a href="#pricing">الباقات</a></li>
                <li><a href="blog.html">المدونة</a></li>
                <li><a href="#faq">الأسئلة الشائعة</a></li>
                <li><a href="#contact">تواصل معنا</a></li>
            </ul><a class="btn pri" href="#works">▦ عرض البورتفوليو</a><button class="burger" id="bg"
                aria-label="القائمة">☰</button>
        </div>
    </header>

    <main>