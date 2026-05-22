<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="波波安親班 – 用心陪伴，快樂學習。提供課業輔導、才藝課程等多元學習環境。">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
    <div class="container">
        <nav class="nav-inner" aria-label="主選單">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo">
                波波安親班
            </a>

            <?php wp_nav_menu( [
                'theme_location' => 'primary',
                'container'      => false,
                'menu_id'        => 'site-nav',
                'menu_class'     => 'site-nav',
                'fallback_cb'    => 'bobo_fallback_nav',
            ] ); ?>

            <a href="#contact" class="nav-cta">我的追蹤</a>

            <button class="nav-hamburger" id="nav-hamburger" aria-label="開啟選單" aria-expanded="false" aria-controls="site-nav">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </nav>
    </div>
</header>
