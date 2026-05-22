<?php get_header(); ?>

<!-- ================================================
     HERO
     ================================================ -->
<section class="hero" id="about">
    <div class="container">
        <div class="hero-inner">

            <!-- Floating decorations -->
            <span class="hero-deco hero-deco-bulb"  aria-hidden="true">💡</span>
            <span class="hero-deco hero-deco-plane"  aria-hidden="true">✈️</span>
            <span class="hero-deco hero-deco-star1"  aria-hidden="true">⭐</span>
            <span class="hero-deco hero-deco-smile"  aria-hidden="true">😊</span>
            <span class="hero-deco hero-deco-star2"  aria-hidden="true">✨</span>

            <div class="hero-text">
                <div class="hero-badge">
                    <span>🎒</span> 專業課後照顧中心
                </div>

                <h1 class="hero-title">
                    <span class="accent-line">用<span class="heart-char">心</span>陪伴</span>
                    快樂學習
                </h1>

                <p class="hero-subtitle">
                    讓孩子在愛與關懷中成長，<br>
                    自信學習，勇敢追夢！
                </p>

                <a href="#courses" class="btn-primary">了解更多</a>
            </div>

            <div class="hero-image">
                <?php
                // Use a featured image set in Customizer/theme options if available,
                // otherwise show a styled placeholder.
                $hero_img_id = get_theme_mod( 'bobo_hero_image', 0 );
                if ( $hero_img_id ) :
                    echo wp_get_attachment_image( $hero_img_id, 'large', false, [
                        'class' => 'hero-img',
                        'alt'   => '孩子快樂學習',
                    ] );
                else : ?>
                    <div class="hero-img-placeholder" role="img" aria-label="孩子快樂學習的照片">
                        <span class="placeholder-icon">👧🧒</span>
                        <span>上傳孩子學習的照片</span>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>

    <!-- Wave: red → white -->
    <svg class="wave-divider" viewBox="0 0 1440 72" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0,36 C240,72 480,0 720,36 C960,72 1200,0 1440,36 L1440,72 L0,72 Z" fill="#ffffff"/>
    </svg>
</section>


<!-- ================================================
     FEATURES
     ================================================ -->
<section class="features" id="features">
    <div class="container">
        <div class="features-grid">

            <div class="feature-item">
                <div class="feature-icon-wrap orange" aria-hidden="true">🤝</div>
                <h3>用心陪伴</h3>
                <p>細心照顧每位孩子<br>建立堅強的安全感</p>
            </div>

            <div class="feature-item">
                <div class="feature-icon-wrap green" aria-hidden="true">📚</div>
                <h3>專業教學</h3>
                <p>專業培訓的師資團隊<br>包含有效學習方法</p>
            </div>

            <div class="feature-item">
                <div class="feature-icon-wrap pink" aria-hidden="true">⭐</div>
                <h3>多元課程</h3>
                <p>課業輔導 + 才藝學習<br>讓孩子多元成長</p>
            </div>

            <div class="feature-item">
                <div class="feature-icon-wrap blue" aria-hidden="true">🏠</div>
                <h3>適雅環境</h3>
                <p>安全友善的學習環境<br>讓孩子放心成長</p>
            </div>

        </div>
    </div>
</section>


<!-- ================================================
     COURSES
     ================================================ -->
<section class="courses" id="courses">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">課程介紹</h2>
            <a href="#" class="view-all-link">查看全部課程 →</a>
        </div>

        <div class="courses-grid">

            <article class="course-card">
                <?php
                $img = get_theme_mod( 'bobo_course1_image', 0 );
                if ( $img ) :
                    echo wp_get_attachment_image( $img, 'medium_large', false, [ 'class' => 'course-card-thumb', 'alt' => '課業輔導' ] );
                else : ?>
                    <div class="course-card-thumb-placeholder" role="img" aria-label="課業輔導">
                        <span class="ph-icon">📝</span>
                        <span>課業輔導</span>
                    </div>
                <?php endif; ?>
                <div class="course-card-body">
                    <h3>課業輔導</h3>
                    <p>課業全程輔導，打好學業基礎，幫助孩子建立正確的學習習慣。</p>
                    <a href="#" class="btn-outline">了解更多</a>
                </div>
            </article>

            <article class="course-card">
                <?php
                $img = get_theme_mod( 'bobo_course2_image', 0 );
                if ( $img ) :
                    echo wp_get_attachment_image( $img, 'medium_large', false, [ 'class' => 'course-card-thumb', 'alt' => '國語加強' ] );
                else : ?>
                    <div class="course-card-thumb-placeholder" role="img" aria-label="國語加強">
                        <span class="ph-icon">📖</span>
                        <span>國語加強</span>
                    </div>
                <?php endif; ?>
                <div class="course-card-body">
                    <h3>國語加強</h3>
                    <p>閱讀技巧訓練，提升孩子的語文表達能力與閱讀理解。</p>
                    <a href="#" class="btn-outline">了解更多</a>
                </div>
            </article>

            <article class="course-card">
                <?php
                $img = get_theme_mod( 'bobo_course3_image', 0 );
                if ( $img ) :
                    echo wp_get_attachment_image( $img, 'medium_large', false, [ 'class' => 'course-card-thumb', 'alt' => '數學加強' ] );
                else : ?>
                    <div class="course-card-thumb-placeholder" role="img" aria-label="數學加強">
                        <span class="ph-icon">🔢</span>
                        <span>數學加強</span>
                    </div>
                <?php endif; ?>
                <div class="course-card-body">
                    <h3>數學加強</h3>
                    <p>數學推理訓練，建立良好的邏輯思維，讓孩子愛上數學。</p>
                    <a href="#" class="btn-outline">了解更多</a>
                </div>
            </article>

            <article class="course-card">
                <?php
                $img = get_theme_mod( 'bobo_course4_image', 0 );
                if ( $img ) :
                    echo wp_get_attachment_image( $img, 'medium_large', false, [ 'class' => 'course-card-thumb', 'alt' => '才藝課程' ] );
                else : ?>
                    <div class="course-card-thumb-placeholder" role="img" aria-label="才藝課程">
                        <span class="ph-icon">🎨</span>
                        <span>才藝課程</span>
                    </div>
                <?php endif; ?>
                <div class="course-card-body">
                    <h3>才藝課程</h3>
                    <p>多元才藝學習，讓孩子發掘自身潛能，培養自信與創造力。</p>
                    <a href="#" class="btn-outline">了解更多</a>
                </div>
            </article>

        </div>
    </div>
</section>


<!-- ================================================
     CTA – 給孩子最好的學習起點
     ================================================ -->
<section class="cta-section" id="results">

    <!-- Wave: cream → red -->
    <svg class="wave-divider" viewBox="0 0 1440 72" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" aria-hidden="true"
         style="margin-top:-72px; position:relative; z-index:1;">
        <path d="M0,36 C240,0 480,72 720,36 C960,0 1200,72 1440,36 L1440,0 L0,0 Z" fill="#FFF8F0"/>
    </svg>

    <div class="container" style="position:relative; z-index:2;">
        <div class="cta-inner">

            <div class="cta-text">
                <h2>給孩子最好的<br>學習起點</h2>
                <p>
                    波波安親班提供孩子最好的學習環境，讓每位孩子<br>
                    在溫暖的氛圍中自信成長。我們用心建立卓越的<br>
                    學習平台，助孩子找到屬於自己的興趣與天賦。
                </p>
                <a href="#about" class="btn-white">關於我們</a>
            </div>

            <div class="cta-image">
                <?php
                $cta_img = get_theme_mod( 'bobo_cta_image', 0 );
                if ( $cta_img ) :
                    echo wp_get_attachment_image( $cta_img, 'large', false, [
                        'class' => 'cta-img',
                        'alt'   => '快樂學習的孩子們',
                    ] );
                else : ?>
                    <div class="cta-img-placeholder" role="img" aria-label="快樂學習的孩子們照片">
                        <span class="placeholder-icon">👨‍👩‍👧‍👦</span>
                        <span>上傳團體照片</span>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</section>

<?php get_footer(); ?>
