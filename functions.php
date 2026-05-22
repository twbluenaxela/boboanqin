<?php
/**
 * 波波安親班 Theme Functions
 */

function bobo_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [
        'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'navigation-widgets',
    ] );
    add_theme_support( 'custom-logo', [
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ] );

    register_nav_menus( [ 'primary' => '主選單' ] );
    load_theme_textdomain( 'boboanqin', get_template_directory() . '/languages' );
}
add_action( 'after_setup_theme', 'bobo_setup' );


function bobo_enqueue() {
    wp_enqueue_style( 'bobo-fonts',
        'https://fonts.googleapis.com/css2?family=Noto+Sans+TC:wght@400;500;700;900&display=swap',
        [], null );

    wp_enqueue_style( 'bobo-style', get_stylesheet_uri(), [ 'bobo-fonts' ], '1.2' );

    wp_enqueue_script( 'bobo-main',
        get_template_directory_uri() . '/assets/js/main.js',
        [], '1.0', true );
}
add_action( 'wp_enqueue_scripts', 'bobo_enqueue' );


function bobo_fallback_nav() {
    echo '<ul id="site-nav" class="site-nav">'
       . '<li><a href="#about">關於我們</a></li>'
       . '<li><a href="#courses">課程介紹</a></li>'
       . '<li><a href="#teachers">師資團隊</a></li>'
       . '<li><a href="#results">學習成果</a></li>'
       . '<li><a href="#news">最新消息</a></li>'
       . '<li><a href="#contact">聯繫我們</a></li>'
       . '</ul>';
}

function bobo_register_block_patterns() {
    register_block_pattern_category( 'boboanqin', [ 'label' => '波波安親班' ] );

    register_block_pattern( 'boboanqin/homepage-full', [
        'title'       => '波波安親班 - 完整首頁',
        'description' => '包含英雄區、特色介紹、課程和號召行動的完整首頁版面。',
        'categories'  => [ 'boboanqin' ],
        'content'     => '
<!-- wp:group {"className":"hero"} -->
<div class="wp-block-group hero">

<!-- wp:html -->
<div class="hero-deco-layer" aria-hidden="true">
<svg viewBox="0 0 1200 520" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid meet" style="position:absolute;top:0;left:50%;transform:translateX(-50%);width:100%;max-width:1200px;height:100%;pointer-events:none;z-index:3;">
  <!-- Paper airplane (red outline) top-center, between text and image -->
  <g transform="translate(430,72) rotate(-18)">
    <polygon points="0,0 -40,18 -34,5" stroke="#D42A2A" stroke-width="2.2" stroke-linejoin="round" fill="none"/>
    <polygon points="0,0 -40,18 -16,-12" stroke="#D42A2A" stroke-width="2.2" stroke-linejoin="round" fill="none"/>
    <line x1="-34" y1="5" x2="-22" y2="11" stroke="#D42A2A" stroke-width="1.5" stroke-linecap="round"/>
  </g>
  <path d="M430,72 C452,58 480,46 510,40 C540,34 572,33 600,38" stroke="#D42A2A" stroke-opacity="0.4" stroke-width="1.8" stroke-dasharray="4,7" fill="none"/>
  <circle cx="456" cy="64" r="3"   fill="#D42A2A" fill-opacity="0.3"/>
  <circle cx="484" cy="52" r="2.5" fill="#D42A2A" fill-opacity="0.22"/>
  <!-- Green pencil — lower-right of image area -->
  <g transform="translate(1130,430) rotate(-42)">
    <rect x="-9" y="-55" width="18" height="75" rx="3" fill="#43A047"/>
    <rect x="-9" y="-55" width="18" height="14" rx="3" fill="#EF9A9A"/>
    <rect x="-9" y="-42" width="18" height="6"  fill="#C8B400"/>
    <polygon points="-9,20 9,20 0,40" fill="#F5E6C8"/>
    <polygon points="-4,30 4,30 0,40" fill="#795548"/>
    <line x1="-9" y1="-33" x2="9" y2="-33" stroke="#2E7D32" stroke-opacity="0.3" stroke-width="1"/>
    <line x1="-9" y1="-22" x2="9" y2="-22" stroke="#2E7D32" stroke-opacity="0.25" stroke-width="1"/>
    <line x1="-9" y1="-11" x2="9" y2="-11" stroke="#2E7D32" stroke-opacity="0.25" stroke-width="1"/>
    <line x1="-9" y1="0"   x2="9" y2="0"   stroke="#2E7D32" stroke-opacity="0.25" stroke-width="1"/>
  </g>
</svg>
</div>
<!-- /wp:html -->

<!-- wp:columns {"className":"hero-inner","isStackedOnMobile":true} -->
<div class="wp-block-columns hero-inner">
<!-- wp:column {"className":"hero-text"} -->
<div class="wp-block-column hero-text">
<!-- wp:paragraph {"className":"hero-badge"} --><p class="hero-badge">🎒 專業課後照顧中心</p><!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"hero-title"} --><h1 class="wp-block-heading hero-title">用<span style="color:#D42A2A;">心</span>陪伴<br>快樂學習</h1><!-- /wp:heading -->
<!-- wp:paragraph {"className":"hero-subtitle"} --><p class="hero-subtitle">讓孩子在愛與關懷中成長，<br>自信學習，勇敢追夢！</p><!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#courses">了解更多</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
</div>
<!-- /wp:column -->
<!-- wp:column {"className":"hero-image"} -->
<div class="wp-block-column hero-image">
<!-- wp:image {"sizeSlug":"large","className":"hero-img-block"} --><figure class="wp-block-image size-large hero-img-block"><img src="" alt="孩子快樂學習的照片"/></figure><!-- /wp:image -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->

</div>
<!-- /wp:group -->

<!-- wp:group {"className":"features","layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group features">
<!-- wp:columns {"className":"features-grid","isStackedOnMobile":true} -->
<div class="wp-block-columns features-grid">
<!-- wp:column {"className":"feature-item"} -->
<div class="wp-block-column feature-item">
<!-- wp:html --><div class="feature-icon-wrap orange">🤝</div><!-- /wp:html -->
<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">用心陪伴</h3><!-- /wp:heading -->
<!-- wp:paragraph --><p>細心照顧每位孩子<br>建立堅強的安全感</p><!-- /wp:paragraph -->
</div><!-- /wp:column -->
<!-- wp:column {"className":"feature-item"} -->
<div class="wp-block-column feature-item">
<!-- wp:html --><div class="feature-icon-wrap green">📚</div><!-- /wp:html -->
<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">專業教學</h3><!-- /wp:heading -->
<!-- wp:paragraph --><p>專業培訓的師資團隊<br>包含有效學習方法</p><!-- /wp:paragraph -->
</div><!-- /wp:column -->
<!-- wp:column {"className":"feature-item"} -->
<div class="wp-block-column feature-item">
<!-- wp:html --><div class="feature-icon-wrap pink">⭐</div><!-- /wp:html -->
<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">多元課程</h3><!-- /wp:heading -->
<!-- wp:paragraph --><p>課業輔導 + 才藝學習<br>讓孩子多元成長</p><!-- /wp:paragraph -->
</div><!-- /wp:column -->
<!-- wp:column {"className":"feature-item"} -->
<div class="wp-block-column feature-item">
<!-- wp:html --><div class="feature-icon-wrap blue">🏠</div><!-- /wp:html -->
<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">適雅環境</h3><!-- /wp:heading -->
<!-- wp:paragraph --><p>安全友善的學習環境<br>讓孩子放心成長</p><!-- /wp:paragraph -->
</div><!-- /wp:column -->
</div><!-- /wp:columns -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"courses","layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group courses">
<!-- wp:html --><div class="section-header"><h2 class="section-title">課程介紹</h2><a href="#" class="view-all-link">查看全部課程 →</a></div><!-- /wp:html -->
<!-- wp:columns {"className":"courses-grid","isStackedOnMobile":true} -->
<div class="wp-block-columns courses-grid">
<!-- wp:column {"className":"course-card"} -->
<div class="wp-block-column course-card">
<!-- wp:image {"sizeSlug":"medium_large"} --><figure class="wp-block-image size-medium_large"><img src="" alt="課業輔導"/></figure><!-- /wp:image -->
<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">課業輔導</h3><!-- /wp:heading -->
<!-- wp:paragraph --><p>課業全程輔導，打好學業基礎，幫助孩子建立正確的學習習慣。</p><!-- /wp:paragraph -->
<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} --><div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#">了解更多</a></div><!-- /wp:button --></div><!-- /wp:buttons -->
</div><!-- /wp:column -->
<!-- wp:column {"className":"course-card"} -->
<div class="wp-block-column course-card">
<!-- wp:image {"sizeSlug":"medium_large"} --><figure class="wp-block-image size-medium_large"><img src="" alt="國語加強"/></figure><!-- /wp:image -->
<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">國語加強</h3><!-- /wp:heading -->
<!-- wp:paragraph --><p>閱讀技巧訓練，提升孩子的語文表達能力與閱讀理解。</p><!-- /wp:paragraph -->
<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} --><div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#">了解更多</a></div><!-- /wp:button --></div><!-- /wp:buttons -->
</div><!-- /wp:column -->
<!-- wp:column {"className":"course-card"} -->
<div class="wp-block-column course-card">
<!-- wp:image {"sizeSlug":"medium_large"} --><figure class="wp-block-image size-medium_large"><img src="" alt="數學加強"/></figure><!-- /wp:image -->
<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">數學加強</h3><!-- /wp:heading -->
<!-- wp:paragraph --><p>數學推理訓練，建立良好的邏輯思維，讓孩子愛上數學。</p><!-- /wp:paragraph -->
<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} --><div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#">了解更多</a></div><!-- /wp:button --></div><!-- /wp:buttons -->
</div><!-- /wp:column -->
<!-- wp:column {"className":"course-card"} -->
<div class="wp-block-column course-card">
<!-- wp:image {"sizeSlug":"medium_large"} --><figure class="wp-block-image size-medium_large"><img src="" alt="才藝課程"/></figure><!-- /wp:image -->
<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">才藝課程</h3><!-- /wp:heading -->
<!-- wp:paragraph --><p>多元才藝學習，讓孩子發掘自身潛能，培養自信與創造力。</p><!-- /wp:paragraph -->
<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} --><div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#">了解更多</a></div><!-- /wp:button --></div><!-- /wp:buttons -->
</div><!-- /wp:column -->
</div><!-- /wp:columns -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"cta-section","layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group cta-section">
<!-- wp:html --><svg class="wave-divider cta-wave-top" viewBox="0 0 1440 72" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" aria-hidden="true"><path d="M0,36 C240,0 480,72 720,36 C960,0 1200,72 1440,36 L1440,0 L0,0 Z" fill="#FFF8F0"/></svg><!-- /wp:html -->
<!-- wp:columns {"className":"cta-inner","isStackedOnMobile":true} -->
<div class="wp-block-columns cta-inner">
<!-- wp:column {"className":"cta-text"} -->
<div class="wp-block-column cta-text">
<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">給孩子最好的<br>學習起點</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>波波安親班提供孩子最好的學習環境，讓每位孩子在溫暖的氛圍中自信成長。我們用心建立卓越的學習平台，助孩子找到屬於自己的興趣與天賦。</p><!-- /wp:paragraph -->
<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#about">關於我們</a></div><!-- /wp:button --></div><!-- /wp:buttons -->
</div><!-- /wp:column -->
<!-- wp:column {"className":"cta-image"} -->
<div class="wp-block-column cta-image">
<!-- wp:image {"sizeSlug":"large"} --><figure class="wp-block-image size-large"><img src="" alt="快樂學習的孩子們"/></figure><!-- /wp:image -->
</div><!-- /wp:column -->
</div><!-- /wp:columns -->
</div>
<!-- /wp:group -->
',
    ] );
}
add_action( 'init', 'bobo_register_block_patterns' );
