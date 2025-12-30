document.addEventListener('DOMContentLoaded', function () {
    const loader = document.getElementById('loader-main');

    // Add class to body to disable scrolling
    document.body.classList.add('loader-active');

    // Hide loader when everything is loaded
    window.addEventListener('load', function () {
        loader.style.opacity = '0';
        loader.style.transition = 'opacity 0.6s ease-out';

        setTimeout(() => {
            loader.style.display = 'none';
            // Re-enable scrolling
            document.body.classList.remove('loader-active');
        }, 600); // Matches fade duration
    });

    // Optional: Fallback in case 'load' doesn't fire
    setTimeout(() => {
        if (loader.style.display !== 'none') {
            loader.style.opacity = '0';
            setTimeout(() => {
                loader.style.display = 'none';
                document.body.classList.remove('loader-active');
            }, 600);
        }
    }, 4000); // Max 4 seconds
});
