$(document).ready(function () {
    // ===== EARLY EXIT IF SIDEBAR IS NOT PRESENT =====
    if ($('#asideLeft').length === 0 || $('.navigation').length === 0) return;

    const $nav = $('.navigation');
    const $header = $('header');
    const $footer = $('footer');
    const $content = $('#content');
    const $asideLeft = $('#asideLeft');
    const $desktopButton = $('#desktopSidebarButton');
    const $mobileButton = $('#mobileSidebarButton');
    const $overlay = $('#mobileOverlay');
    const $toggleIcon = $('#sidebarToggleIcon');

    let sidebarStaticLeft = 0;
    let wasMobile = $(window).width() <= 1024;

    // ======== Helper Functions ========
    const isMobile = () => $(window).width() <= 1024;
    const debounce = (func, wait) => {
        let timeout;
        return function () {
            clearTimeout(timeout);
            timeout = setTimeout(func, wait);
        };
    };
    const captureStaticPosition = () => {
        if (isMobile()) return;

        const wasFixed = $asideLeft.hasClass('fixed');
        const currentTop = $asideLeft.css('top');

        $asideLeft.removeClass('fixed stickyBottom').css({ left: '', top: '' });
        sidebarStaticLeft = $asideLeft.offset().left;

        if (wasFixed) {
            $asideLeft.addClass('fixed').css({
                left: sidebarStaticLeft + 'px',
                top: currentTop === 'auto' ? 0 : currentTop
            });
        }
    };

    // ======== Alpine Store for Sidebar State ========
    if (typeof Alpine !== 'undefined' && Alpine.store('sidebar') === undefined) {
        Alpine.store('sidebar', { isSidebarExpanded: !isMobile() });
    }
    const isExpanded = () => Alpine?.store('sidebar')?.isSidebarExpanded ?? !isMobile();
    const setExpanded = (state) => {
        if (Alpine?.store('sidebar')) {
            Alpine.store('sidebar').isSidebarExpanded = state;
        }
    };

    function updateToggleIcon() {
        const expanded = isExpanded();
        $toggleIcon
            .toggleClass('rotate-180', expanded)
            .toggleClass('rotate-0', !expanded);
    }

    // ======== Build Sidebar Menu ========
    $nav.empty();
    const title = `<h6 id="tocTitle" class="block whitespace-nowrap !text-center border-b lg:text-left border-slate-700 border-dashed !pb-2 uppercase text-sm font-medium tracking-widest text-slate-300">Table of contents</h6>`;
    $nav.append(title);

    let side_menu = '';
    $('#content section').each(function () {
        const $section = $(this);
        const headingText = $section.find('h3').first().text().trim();
        if (!headingText) return;

        const initials = headingText.split(/\s+/).map(w => w[0]).join('').substring(0, 2).toUpperCase();
        const sectionId = $section.attr('id');

        side_menu += `<li class="flex group flex-row overflow-hidden items-center justify-start">
            <a href="#${sectionId}" class="flex items-center space-x-3 w-full py-2 px-3 !pl-5 hover:bg-gray-100 transition-colors">
                <div class="flex items-center justify-center flex-none">
                    <span class="initials_wrapper"><span class="initials">${initials}</span></span>
                </div>
                <div class="flex-1 overflow-hidden !m-0 pl-2">
                    <span class="side_menu_title block">${headingText}</span>
                </div>
            </a>
        </li>`;
    });

    const circle = `<li class="flex flex-col justify-start items-start">
        <div x-data="scrollProgress()" x-init="init()" x-cloak class="inline-flex items-center justify-center overflow-hidden rounded-full bottom-5 right-5"></div>
    </li>`;

    const $ul = $('<ul class="flex flex-col space-y-4 pr-4 lg:pr-0"></ul>');
    $ul.append('<div class="active-indicator"></div>'); // red indicator
    $ul.append(side_menu + circle);
    $nav.append($ul);

    // ======== Layout Functions ========
    function setLayout() {
        updateAsideWidth();
        updateContentMargin();
        updateTOCTitle();
    }

    function updateAsideWidth() {
        const expanded = isExpanded();
        if (isMobile()) {
            $asideLeft.toggleClass('mobile-expanded', expanded);
            $overlay.toggleClass('active', expanded);
        } else {
            const width = expanded ? '250px' : '80px';
            $asideLeft.css({ width, maxWidth: width });
            $('.side_menu_title').toggleClass('menu-hidden', !expanded);
            $('.initials_wrapper').toggleClass('menu-hidden', expanded);
        }
    }

    function updateContentMargin() {
        if (isMobile()) {
            $content.css('margin-left', 0);
            return;
        }
        const expanded = isExpanded();
        const isFixed = $asideLeft.hasClass('fixed');
        const margin = isFixed ? (expanded ? 270 : 100) : 20;
        $content.css('margin-left', margin + 'px');
    }

    function updateTOCTitle() {
        const expanded = isExpanded();
        const isDesktop = !isMobile();
        $('#tocTitle')
            .text(expanded ? 'Table of contents' : 'TOC')
            .toggleClass('text-left', expanded || !isDesktop)
            .toggleClass('text-center', !expanded && isDesktop);
    }

    // ======== Sticky Sidebar ========
    function handleStickyBehavior() {
        const scrollTop = $(window).scrollTop();
        const headerHeight = $header.outerHeight(true) || 0;
        const asideHeight = $asideLeft.outerHeight(true);
        const footerTop = $footer.offset().top;
        const bottomGap = 40;

        if (isMobile()) {
            $asideLeft.removeClass('fixed stickyBottom').css({ top: '', left: '' });
            return;
        }

        captureStaticPosition();
        const distanceToFooter = footerTop - (scrollTop + asideHeight);

        if (distanceToFooter < bottomGap) {
            const topValue = distanceToFooter - bottomGap;
            $asideLeft.addClass('fixed stickyBottom').css({
                top: topValue + 'px',
                left: sidebarStaticLeft + 'px'
            });
        } else if (scrollTop >= headerHeight) {
            $asideLeft.addClass('fixed').removeClass('stickyBottom').css({
                top: '0px',
                left: sidebarStaticLeft + 'px'
            });
        } else {
            $asideLeft.removeClass('fixed stickyBottom').css({ top: '', left: '' });
        }

        updateContentMargin();
    }

    // ======== Event Handlers ========
    $desktopButton.click(function () {
        const expanded = !isExpanded();
        setExpanded(expanded);
        setLayout();
        updateToggleIcon();
    });

    $mobileButton.click(function () {
        const expanded = !isExpanded();
        setExpanded(expanded);
        $asideLeft.toggleClass('mobile-expanded', expanded);
        $overlay.toggleClass('active', expanded);
    });

    $overlay.click(function () {
        setExpanded(false);
        $asideLeft.removeClass('mobile-expanded');
        $overlay.removeClass('active');
    });

    $nav.on('click', 'a', function () {
        if (isMobile()) {
            setExpanded(false);
            $asideLeft.removeClass('mobile-expanded');
            $overlay.removeClass('active');
        }
    });

    function updateMobileButtonPosition() {
        const headerBottom = $header.offset().top + $header.outerHeight();
        const scrollTop = $(window).scrollTop();
        if (scrollTop >= headerBottom) {
            $mobileButton.css({ position: 'fixed', top: '10px', right: '10px', zIndex: 1000 });
        } else {
            $mobileButton.css({ position: 'absolute', top: '', right: '', zIndex: '' });
        }
    }
    $(window).on('scroll resize', updateMobileButtonPosition);
    updateMobileButtonPosition();

    // ======== Scroll Spy (with red indicator) ========
    let observer = null;
    const $links = $('.navigation a');
    const $indicator = $('.navigation .active-indicator');

    function initScrollSpy() {
        if (observer) observer.disconnect();
        const sections = document.querySelectorAll('#content section[id]');

        observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;

                const activeId = entry.target.id;
                const $activeLink = $(`.navigation a[href="#${activeId}"]`);
                const currentIndex = $links.index($activeLink);

                // Reset classes
                $('.side_menu_title').removeClass('active_title inactive_title');
                $('.initials_wrapper').removeClass('active_img inactive_initial_border');
                $('.initials').removeClass('inactive_initial');
                $links.removeClass('active_border');

                $links.each(function (index) {
                    const $link = $(this);
                    const $title = $link.find('.side_menu_title');
                    const $initialsWrapper = $link.find('.initials_wrapper');
                    const $initials = $initialsWrapper.find('.initials');

                    if (index < currentIndex) {
                        $title.addClass('inactive_title');
                        $initialsWrapper.addClass('inactive_initial_border');
                        $initials.addClass('inactive_initial');
                        $link.addClass('active_border');
                    } else if (index === currentIndex) {
                        $title.addClass('active_title');
                        $initialsWrapper.addClass('active_img');
                        $link.addClass('active_border');
                    } else {
                        $link.removeClass('active_border');
                    }
                });

                if ($activeLink.length > 0) {
                    const linkOffset = $activeLink.position().top;
                    const linkHeight = $activeLink.outerHeight();
                    $indicator.css({ top: linkOffset + 'px', height: linkHeight + 'px', opacity: 1 });
                } else {
                    $indicator.css({ opacity: 0 });
                }
            });
        }, { rootMargin: '-20% 0px -70% 0px', threshold: 0 });

        sections.forEach(section => observer.observe(section));
    }

    // ======== Resize Handler ========
    let resizeTimeout;
    $(window).on('resize', () => {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(() => {
            const nowMobile = isMobile();
            const switchedToDesktop = wasMobile && !nowMobile;

            $asideLeft.removeClass('fixed stickyBottom').css({ left: '', top: '', width: '', maxWidth: '' });

            captureStaticPosition();

            if (switchedToDesktop) setExpanded(true);

            setLayout();
            updateToggleIcon();
            handleStickyBehavior();
            initScrollSpy();

            wasMobile = nowMobile;
        }, 200);
    });

    // ======== Event Listeners ========
    $(window).on('scroll', debounce(handleStickyBehavior, 10));

    // ======== Initialize ========
    captureStaticPosition();
    setLayout();
    handleStickyBehavior();
    initScrollSpy();
    updateToggleIcon();
});
