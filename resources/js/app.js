// resources/js/app.js

// ----------------------------------------------------
// CSS & Libraries
// ----------------------------------------------------
import '../css/app.css';

import $ from 'jquery';
window.$ = window.jQuery = $;

import tippy from 'tippy.js';
import 'flowbite';
import '@fortawesome/fontawesome-free/css/all.min.css';

// ----------------------------------------------------
// Custom Scripts
// ----------------------------------------------------
import './bootstrap';
import './loader';
import './header-navigation';
import './back_to_top';
import './scroll_progress_bar';
import './main';
import './nav_active';

// ----------------------------------------------------
// Alpine.js Setup
// ----------------------------------------------------
import Alpine from 'alpinejs';
import Resize from '@alpinejs/resize';

window.Alpine = Alpine;
Alpine.plugin(Resize);

// ----------------------------------------------------
// SIMPLE NAVIGATION (used elsewhere, keep it)
// ----------------------------------------------------
Alpine.data('navigation', () => ({
    mobileMenu: false,
    openMenu: null,

    toggle(key) {
        this.openMenu = this.openMenu === key ? null : key;
    },

    close() {
        this.openMenu = null;
    },

    init() {
        console.log('✅ Navigation initialized');
    }
}));

// ----------------------------------------------------
// HEADER NAVIGATION (OMJ HEADER – DESKTOP + MOBILE)
// ----------------------------------------------------
// resources/js/app.js



// ----------------------------------------------------
// APP LAYOUT (Sidebar / Drawer)
// ----------------------------------------------------
Alpine.data('appLayout', () => ({
    drawerBackground: false,
    isSidebarExpanded: false,
    wWidth: 0,
    hHeight: 0,

    init() {
        this.updateViewport();
        this.sideBarHandle();

        window.addEventListener('resize', () => this.updateViewport());

        window.addEventListener('open-eic-drawer', () => {
            this.drawerBackground = true;
        });

        window.addEventListener('close-eic-drawer', () => {
            this.drawerBackground = false;
        });

        window.addEventListener('open-highlight-drawer', () => {
            this.drawerBackground = true;
        });

        window.addEventListener('close-highlight-drawer', () => {
            this.drawerBackground = false;
        });

        window.appLayoutState = { isSidebarExpanded: this.isSidebarExpanded };

        this.$watch('isSidebarExpanded', (value) => {
            window.appLayoutState = { isSidebarExpanded: value };
            window.dispatchEvent(new CustomEvent('sidebar:state-changed'));
        });
    },

    updateViewport() {
        this.wWidth = window.innerWidth;
        this.hHeight = window.innerHeight;
    },

    sideBarHandle() {
        this.drawerBackground = this.wWidth < 1024 && this.isSidebarExpanded;
    },

    toggleSidebar() {
        this.isSidebarExpanded = !this.isSidebarExpanded;
        this.sideBarHandle();
    },

    closeSidebar() {
        this.isSidebarExpanded = false;
        this.drawerBackground = false;
    }
}));

// ----------------------------------------------------
// SCROLL PROGRESS BAR
// ----------------------------------------------------
Alpine.data('scrollProgress', () => ({
    percent: 0,

    init() {
        this.update();
        window.addEventListener('scroll', () => this.update());
        window.addEventListener('resize', () => this.update());
    },

    update() {
        const scrollTop =
            document.documentElement.scrollTop || document.body.scrollTop;

        const scrollHeight =
            document.documentElement.scrollHeight -
            document.documentElement.clientHeight;

        this.percent = scrollHeight > 0
            ? (scrollTop / scrollHeight) * 100
            : 0;
    }
}));

// ----------------------------------------------------
// START ALPINE
// ----------------------------------------------------
Alpine.start();
console.log('✅ Alpine started');
