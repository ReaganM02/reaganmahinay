( function () {

    /**
     * Dismisses the announcement bar for the current page visit.
     */
    function initAnnouncementBar() {
        var announcementBar = document.getElementById( 'announcement-bar' );
        var closeButton     = document.getElementById( 'announcement-close' );

        if ( ! announcementBar || ! closeButton ) {
            return;
        }

        closeButton.addEventListener( 'click', function () {
            announcementBar.style.display = 'none';
        } );
    }

    /**
     * Fullscreen overlay navigation.
     */
    function initMobileNav() {
        var navToggle   = document.getElementById( 'nav-toggle' );
        var overlayMenu = document.getElementById( 'overlay-menu' );

        if ( ! navToggle || ! overlayMenu ) {
            return;
        }

        function openMenu() {
            var masthead      = document.getElementById( 'site-masthead' );
            var mastheadHeight = masthead ? masthead.offsetHeight : 0;
            var overlayNav    = overlayMenu.querySelector( '.overlay-nav' );

            if ( overlayNav ) {
                overlayNav.style.paddingTop = ( mastheadHeight + 24 ) + 'px';
            }

            navToggle.setAttribute( 'aria-expanded', 'true' );
            overlayMenu.classList.add( 'active' );
            overlayMenu.setAttribute( 'aria-hidden', 'false' );
            document.body.classList.add( 'menu-open' );
        }

        function closeMenu() {
            navToggle.setAttribute( 'aria-expanded', 'false' );
            overlayMenu.classList.remove( 'active' );
            overlayMenu.setAttribute( 'aria-hidden', 'true' );
            document.body.classList.remove( 'menu-open' );
        }

        navToggle.addEventListener( 'click', function () {
            var isExpanded = navToggle.getAttribute( 'aria-expanded' ) === 'true';
            isExpanded ? closeMenu() : openMenu();
        } );

        // Close on menu link click
        overlayMenu.querySelectorAll( '.overlay-nav-menu a, .overlay-contact-btn' ).forEach( function ( link ) {
            link.addEventListener( 'click', closeMenu );
        } );

        // Close on Escape key
        document.addEventListener( 'keydown', function ( e ) {
            if ( e.key === 'Escape' && overlayMenu.classList.contains( 'active' ) ) {
                closeMenu();
            }
        } );

        // Close when resizing to desktop
        var resizeObserver = new ResizeObserver( function () {
            if ( window.innerWidth >= 768 && overlayMenu.classList.contains( 'active' ) ) {
                closeMenu();
            }
        } );

        resizeObserver.observe( document.body );
    }

    document.addEventListener( 'DOMContentLoaded', function () {
        initAnnouncementBar();
        initMobileNav();
    } );

} )();
