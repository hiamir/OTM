// resources/js/navigation.js

Alpine.data('navigation', () => ({
    mobileMenu: false,   // Mobile menu state
    openMenu: null,      // Currently open desktop menu

    // Toggle desktop dropdown
    toggle(key) {
        this.openMenu = this.openMenu === key ? null : key;
    },

    // Close desktop dropdown
    close() {
        this.openMenu = null;
    },

    init() {
        console.log('✅ Navigation initialized');

        // Optional: close dropdown if click outside
        document.addEventListener('click', (event) => {
            const dropdowns = document.querySelectorAll('.dropdown');
            dropdowns.forEach((dropdown) => {
                if (!dropdown.contains(event.target)) {
                    this.close();
                }
            });
        });
    }
}));
