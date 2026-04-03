<?php
get_header();

$heroStats = [
    [
        'value' => '200+',
        'label' => __( 'Happy Customers', 'reaganmahinay' ),
    ],
    [
        'value' => '10k+',
        'label' => __( 'Properties For Clients', 'reaganmahinay' ),
    ],
    [
        'value' => '16+',
        'label' => __( 'Years of Experience', 'reaganmahinay' ),
    ],
];

$featureCards = [
    [
        'title' => __( 'Find Your Dream Home', 'reaganmahinay' ),
        'icon'  => 'home',
    ],
    [
        'title' => __( 'Unlock Property Value', 'reaganmahinay' ),
        'icon'  => 'wallet',
    ],
    [
        'title' => __( 'Effortless Property Management', 'reaganmahinay' ),
        'icon'  => 'building',
    ],
    [
        'title' => __( 'Smart Investments, Informed Decisions', 'reaganmahinay' ),
        'icon'  => 'sun',
    ],
];

function renderFeatureIcon( string $icon ): string {
    switch ( $icon ) {
        case 'wallet':
            return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 16.5C8 13.4624 10.4624 11 13.5 11H34.5C37.5376 11 40 13.4624 40 16.5V31.5C40 34.5376 37.5376 37 34.5 37H13.5C10.4624 37 8 34.5376 8 31.5V16.5Z"/><path d="M31 24H40"/><circle cx="31" cy="24" r="2.5"/><path d="M14 17L27.5 12.5C29.4068 11.8644 31.4844 12.8929 32.12 14.7997L32.5 16"/></svg>';
        case 'building':
            return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 38V16.5C10 15.1193 11.1193 14 12.5 14H23V38"/><path d="M23 38V11.5C23 10.1193 24.1193 9 25.5 9H35.5C36.8807 9 38 10.1193 38 11.5V38"/><path d="M17 20H17.02"/><path d="M17 26H17.02"/><path d="M17 32H17.02"/><path d="M30 16H30.02"/><path d="M30 22H30.02"/><path d="M30 28H30.02"/><path d="M8 38H40"/></svg>';
        case 'sun':
            return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="24" cy="24" r="7"/><path d="M24 10V14"/><path d="M24 34V38"/><path d="M10 24H14"/><path d="M34 24H38"/><path d="M14.1 14.1L16.9 16.9"/><path d="M31.1 31.1L33.9 33.9"/><path d="M33.9 14.1L31.1 16.9"/><path d="M16.9 31.1L14.1 33.9"/></svg>';
        case 'home':
        default:
            return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 21.5L24 10L38 21.5"/><path d="M14 20V35C14 36.1046 14.8954 37 16 37H32C33.1046 37 34 36.1046 34 35V20"/><path d="M20 37V27H28V37"/></svg>';
    }
}
?>

<section class="overflow-hidden border-b border-grey-15 bg-[#0A0A0A]">

    <div class="container mx-auto px-6">

        <div class="flex flex-wrap text-white md:items-stretch">

            <div class="w-full py-16 md:w-1/2 md:py-24 lg:py-32">
                <div class="max-w-[620px]">
                    <h1 class="text-4xl font-bold leading-tight tracking-[-0.03em] text-white sm:text-5xl lg:text-[60px] lg:leading-[1.1]">
                        <?php esc_html_e( 'Discover Your Dream', 'reaganmahinay' ); ?><br>
                        <?php esc_html_e( 'Property with Estatein', 'reaganmahinay' ); ?>
                    </h1>

                    <p class="mt-6 max-w-[560px] text-base leading-8 text-white-90 lg:text-lg">
                        <?php esc_html_e( 'Your journey to finding the perfect property begins here. Explore our listings to find the home that matches your dreams.', 'reaganmahinay' ); ?>
                    </p>

                    <div class="mt-10 flex flex-wrap gap-4">
                        <a
                            href="<?php echo esc_url( home_url( '/about' ) ); ?>"
                            class="inline-flex min-h-15 items-center justify-center rounded-xl border border-grey-15 px-7 py-4 text-base font-bold text-white transition-colors duration-200 hover:bg-grey-15"
                        >
                            <?php esc_html_e( 'Learn More', 'reaganmahinay' ); ?>
                        </a>

                        <a
                            href="<?php echo esc_url( home_url( '/properties' ) ); ?>"
                            class="inline-flex min-h-15 items-center justify-center rounded-xl bg-purple px-7 py-4 text-base font-bold text-white transition-opacity duration-200 hover:opacity-90"
                        >
                            <?php esc_html_e( 'Browse Properties', 'reaganmahinay' ); ?>
                        </a>
                    </div>

                    <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <?php foreach ( $heroStats as $heroStat ) : ?>
                            <div class="rounded-xl border border-grey-15 bg-grey-10 px-6 py-7">
                                <p class="text-4xl font-bold leading-none text-white">
                                    <?php echo esc_html( $heroStat['value'] ); ?>
                                </p>
                                <p class="mt-4 text-lg leading-7 text-white-90">
                                    <?php echo esc_html( $heroStat['label'] ); ?>
                                </p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="hero-right-stretch relative w-full md:w-1/2">
                <div class="hero-right-background absolute inset-y-0 right-0 w-full md:w-[50vw]" aria-hidden="true"></div>
                <div class="banner-image relative z-10 w-full md:w-[50vw]" aria-hidden="true"></div>
                <a
                    href="<?php echo esc_url( home_url( '/properties' ) ); ?>"
                    class="hero-badge absolute z-20 block h-32 w-32 lg:h-40 lg:w-40"
                    style="top: 30px; left: -80px;"
                    aria-label="<?php esc_attr_e( 'Discover Your Dream Property', 'reaganmahinay' ); ?>"
                >
                    <svg class="badge-ring h-full w-full" viewBox="0 0 160 160" aria-hidden="true">
                        <circle cx="80" cy="80" r="79" fill="#141414" stroke="#262626" stroke-width="1"/>
                        <defs>
                            <path id="frontPageBadgeTextPath" d="M 80,80 m -57,0 a 57,57 0 1,1 114,0 a 57,57 0 1,1 -114,0"/>
                        </defs>
                        <text fill="#FFFFFF" font-size="11" letter-spacing="2.8" font-family="Urbanist, sans-serif">
                            <textPath href="#frontPageBadgeTextPath" startOffset="0%">
                                &#10022; Discover Your Dream Property &#10022;
                            </textPath>
                        </text>
                    </svg>

                    <span class="hero-badge-center absolute inset-[18%] flex items-center justify-center rounded-full border border-grey-15 bg-grey-10" aria-hidden="true">
                        <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="7" y1="17" x2="17" y2="7"></line>
                            <polyline points="7 7 17 7 17 17"></polyline>
                        </svg>
                    </span>
                </a>
            </div>

        </div>

    </div>

</section>

<?php get_footer(); ?>
