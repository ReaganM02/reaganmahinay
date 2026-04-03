<?php
$heroBg     = esc_url( '/wp-content/uploads/2026/04/top-header-bg-scaled.webp' );
$heroImage  = esc_url( '/wp-content/uploads/2026/04/main-banner-image.webp' );
?>

<section id="hero" class="flex flex-col lg:flex-row min-h-[calc(100vh-130px)]">

    <!-- ── Left: Content ─────────────────────────────────── -->
    <div class="flex-1 bg-white flex items-center px-8 py-16 lg:px-16 xl:px-24">
        <div class="w-full max-w-xl">

            <h1 class="text-4xl lg:text-5xl xl:text-6xl font-bold leading-tight tracking-tight text-grey-20 mb-6">
                <?php esc_html_e( 'Discover Your Dream Property with Estatein', 'reaganmahinay' ); ?>
            </h1>

            <p class="text-grey-40 text-base lg:text-lg leading-relaxed mb-10">
                <?php esc_html_e( 'Your journey to finding the perfect property begins here. Explore our listings to find the home that matches your dreams.', 'reaganmahinay' ); ?>
            </p>

            <!-- CTA Buttons -->
            <div class="flex flex-wrap gap-4 mb-12">
                <a href="<?php echo esc_url( home_url( '/about' ) ); ?>"
                   class="inline-flex items-center px-6 py-3 border border-grey-20 rounded-xl text-grey-20 text-sm font-medium hover:bg-white-97 transition-colors duration-200">
                    <?php esc_html_e( 'Learn More', 'reaganmahinay' ); ?>
                </a>
                <a href="<?php echo esc_url( home_url( '/properties' ) ); ?>"
                   class="inline-flex items-center px-6 py-3 bg-purple rounded-xl text-white text-sm font-medium hover:opacity-90 transition-opacity duration-200">
                    <?php esc_html_e( 'Browse Properties', 'reaganmahinay' ); ?>
                </a>
            </div>

            <!-- Stats -->
            <div class="flex flex-wrap gap-3">

                <div class="bg-grey-08 border border-grey-15 rounded-xl px-6 py-5 flex-1 min-w-[140px]">
                    <div class="text-2xl lg:text-3xl font-bold text-white mb-1">200+</div>
                    <div class="text-grey-50 text-sm">
                        <?php esc_html_e( 'Happy Customers', 'reaganmahinay' ); ?>
                    </div>
                </div>

                <div class="bg-grey-08 border border-grey-15 rounded-xl px-6 py-5 flex-1 min-w-[140px]">
                    <div class="text-2xl lg:text-3xl font-bold text-white mb-1">10k+</div>
                    <div class="text-grey-50 text-sm">
                        <?php esc_html_e( 'Properties For Clients', 'reaganmahinay' ); ?>
                    </div>
                </div>

                <div class="bg-grey-08 border border-grey-15 rounded-xl px-6 py-5 flex-1 min-w-[140px]">
                    <div class="text-2xl lg:text-3xl font-bold text-white mb-1">16+</div>
                    <div class="text-grey-50 text-sm">
                        <?php esc_html_e( 'Years of Experience', 'reaganmahinay' ); ?>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <!-- ── Right: Image ──────────────────────────────────── -->
    <div class="relative flex-1 bg-grey-08 overflow-hidden min-h-[50vh] lg:min-h-0"
         style="background-image: url('<?php echo $heroBg; ?>'); background-size: cover; background-position: center;">

        <!-- Building image -->
        <img src="<?php echo $heroImage; ?>"
             alt="<?php esc_attr_e( 'Modern property building', 'reaganmahinay' ); ?>"
             class="w-full h-full object-cover object-bottom"
             loading="eager"
             decoding="async">

        <!-- Circular spinning badge -->
        <a href="<?php echo esc_url( home_url( '/properties' ) ); ?>"
           class="absolute top-1/3 left-0 -translate-x-1/2 -translate-y-1/2 z-10 w-32 h-32 lg:w-40 lg:h-40 block"
           aria-label="<?php esc_attr_e( 'Discover Your Dream Property', 'reaganmahinay' ); ?>">

            <!-- Rotating ring with text -->
            <svg class="badge-ring w-full h-full" viewBox="0 0 160 160" aria-hidden="true">
                <circle cx="80" cy="80" r="79" fill="#141414" stroke="#262626" stroke-width="1"/>
                <defs>
                    <path id="badgeTextPath" d="M 80,80 m -57,0 a 57,57 0 1,1 114,0 a 57,57 0 1,1 -114,0"/>
                </defs>
                <text fill="white" font-size="11" letter-spacing="2.8" font-family="Urbanist, sans-serif">
                    <textPath href="#badgeTextPath">
                        ✦ Discover Your Dream Property
                    </textPath>
                </text>
            </svg>

            <!-- Static arrow icon in center -->
            <div class="absolute inset-0 flex items-center justify-center">
                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="7" y1="17" x2="17" y2="7"></line>
                    <polyline points="7 7 17 7 17 17"></polyline>
                </svg>
            </div>

        </a>

    </div><!-- .hero-right -->

</section><!-- #hero -->
