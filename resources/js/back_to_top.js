document.addEventListener('DOMContentLoaded', function () {
    const btn = document.getElementById('back-to-top');
    const footer = document.querySelector('.footer-wrapper'); // Adjust if your footer has a different class

    if (!btn) return;

    // Optional: Only run footer detection if footer exists
    const enableFooterColorChange = !!footer;

    // Show/hide button based on scroll position
    const toggleButtonVisibility = () => {
        if (window.scrollY > 300) {
            btn.classList.add('show');
        } else {
            btn.classList.remove('show');
            btn.classList.remove('in-footer'); // Clean up when hidden
        }
    };

    // Optional: Change colors when button overlaps footer
    const checkFooterOverlap = () => {
        if (!enableFooterColorChange || !btn.classList.contains('show')) return;

        const btnRect = btn.getBoundingClientRect();
        const footerRect = footer.getBoundingClientRect();

        // Consider overlap when button is near or inside footer
        const isInFooterZone = btnRect.bottom >= footerRect.top - 100; // 50px buffer for smoother trigger

        if (isInFooterZone) {
            btn.classList.add('in-footer');
        } else {
            btn.classList.remove('in-footer');
        }
    };

    // Scroll event: visibility + optional footer color change
    window.addEventListener('scroll', () => {
        toggleButtonVisibility();
        if (enableFooterColorChange) {
            checkFooterOverlap();
        }
    });

    // Click: smooth scroll to top
    btn.addEventListener('click', (e) => {
        e.preventDefault();
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });

    // Initial check on load
    toggleButtonVisibility();
    if (enableFooterColorChange) checkFooterOverlap();
});
