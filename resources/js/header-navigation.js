
// ----------------------------------------------------
// HEADER NAVIGATION (OMJ HEADER – DESKTOP + MOBILE)
// ----------------------------------------------------

import Alpine from "alpinejs";

Alpine.data('headerNavigation', () => ({
    toggleMainMenu: false,
    openSubMenu: null,
    activeMenu: '',
    headerHeight: 0,

    init() {
        // 1. Measure header
        this.headerHeight = this.$refs.header?.getBoundingClientRect().height || 0;

        // 2. Get current route from meta tag
        const currentRoute = document.querySelector('meta[name="current-route"]')?.content || '';

        // 3. Determine active menu (Logic from your original script)
        if (currentRoute.startsWith('articles.') || currentRoute.includes('issue') || currentRoute.includes('supplement')) {
            this.activeMenu = 'articles';
        } else if (currentRoute.startsWith('publish.') || ['guidelines-for-reviewer','policy'].includes(currentRoute)) {
            this.activeMenu = 'publish';
        } else if (['about-oman-medical-journal','editorial-board','frequently-asked-questions'].includes(currentRoute)) {
            this.activeMenu = 'about';
        } else if (currentRoute === 'contact') {
            this.activeMenu = 'contact';
        }

        console.log('✅ Header navigation initialized. Active Menu:', this.activeMenu);
    },

    toggleSubMenu(menu) {
        this.openSubMenu = this.openSubMenu === menu ? null : menu;
    },

    closeSubMenu() {
        this.openSubMenu = null;
    }
}));


// function headerNavigation() {
//     return {
//
//         toggleMainMenu: false,
//         openSubMenu: null,      // Currently open submenu
//         activeMenu: '',         // Active main menu
//
//         init() {
//             // Get current route from meta tag
//             const currentRoute = document.querySelector('meta[name="current-route"]')?.content || '';
//
//             // Determine active menu
//             if (currentRoute.startsWith('articles.') || currentRoute.includes('issue') || currentRoute.includes('supplement')) {
//                 this.activeMenu = 'articles';
//             } else if (currentRoute.startsWith('publish.') || ['guidelines-for-reviewer','policy'].includes(currentRoute)) {
//                 this.activeMenu = 'publish';
//             } else if (['about-oman-medical-journal','editorial-board','frequently-asked-questions'].includes(currentRoute)) {
//                 this.activeMenu = 'about';
//             } else if (currentRoute === 'contact') {
//                 this.activeMenu = 'contact';
//             }
//
//             console.log('✅ Header navigation initialized. Active Menu:', this.activeMenu);
//         },
//
//         toggleSubMenu(menu) {
//             // Toggle submenu open/close
//             this.openSubMenu = this.openSubMenu === menu ? null : menu;
//         },
//
//         closeSubMenu() {
//             this.openSubMenu = null;
//         }
//     }
// }
