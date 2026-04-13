document.addEventListener('DOMContentLoaded', () => {
    const THEME_STORAGE_KEY = 'autosphere-theme';
    const appShell = document.querySelector('.app-shell');
    const sidebar = document.querySelector('[data-sidebar]');
    const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
    const sidebarOverlay = document.querySelector('[data-sidebar-overlay]');
    const themeToggles = document.querySelectorAll('[data-theme-toggle]');
    const themeLabels = document.querySelectorAll('[data-theme-label]');
    const tabPills = document.querySelectorAll('.tab-pill');
    const galleryImage = document.querySelector('#detail-main-image');
    const galleryThumbs = document.querySelectorAll('[data-gallery-thumb]');
    const shareButton = document.querySelector('[data-share-button]');

    const applyTheme = (theme) => {
        document.body.classList.toggle('theme-dark', theme === 'dark');
        themeLabels.forEach((label) => {
            label.textContent = theme === 'dark' ? 'Light Mode' : 'Dark Mode';
        });
    };

    const getInitialTheme = () => {
        const savedTheme = window.localStorage.getItem(THEME_STORAGE_KEY);

        if (savedTheme === 'dark' || savedTheme === 'light') {
            return savedTheme;
        }

        return 'light';
    };

    const syncSidebarState = () => {
        if (!appShell) {
            return;
        }

        appShell.classList.toggle('is-scrolled', window.scrollY > 12);
    };

    const closeSidebar = () => {
        if (!appShell) {
            return;
        }

        appShell.classList.remove('sidebar-open');
    };

    const toggleSidebar = () => {
        if (!appShell) {
            return;
        }

        appShell.classList.toggle('sidebar-open');
    };

    tabPills.forEach((pill) => {
        pill.addEventListener('click', () => {
            tabPills.forEach((item) => item.classList.remove('active'));
            pill.classList.add('active');
        });
    });

    galleryThumbs.forEach((thumb) => {
        thumb.addEventListener('click', () => {
            if (!galleryImage) {
                return;
            }

            galleryImage.src = thumb.dataset.imageSrc;
            galleryImage.alt = thumb.dataset.imageAlt || galleryImage.alt;

            galleryThumbs.forEach((item) => item.classList.remove('is-active'));
            thumb.classList.add('is-active');
        });
    });

    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', toggleSidebar);
    }

    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', closeSidebar);
    }

    if (sidebar) {
        sidebar.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                if (window.innerWidth <= 1080) {
                    closeSidebar();
                }
            });
        });
    }

    themeToggles.forEach((toggle) => {
        toggle.addEventListener('click', () => {
            const nextTheme = document.body.classList.contains('theme-dark') ? 'light' : 'dark';
            window.localStorage.setItem(THEME_STORAGE_KEY, nextTheme);
            applyTheme(nextTheme);
        });
    });

    if (shareButton) {
        shareButton.addEventListener('click', async () => {
            const shareUrl = shareButton.dataset.shareUrl;

            try {
                await navigator.clipboard.writeText(shareUrl);
                shareButton.lastElementChild.textContent = 'Copied';
                window.setTimeout(() => {
                    shareButton.lastElementChild.textContent = 'Share';
                }, 1800);
            } catch (error) {
                if (!shareUrl) {
                    return;
                }

                try {
                    await navigator.clipboard.writeText(shareUrl);
                    shareButton.lastElementChild.textContent = 'Copied';
                    window.setTimeout(() => {
                        shareButton.lastElementChild.textContent = 'Share';
                    }, 1800);
                } catch (clipboardError) {
                    // Leave the button unchanged if both share and clipboard fail.
                }
            }
        });
    }

    applyTheme(getInitialTheme());
    syncSidebarState();
    window.addEventListener('scroll', syncSidebarState, { passive: true });
    window.addEventListener('resize', () => {
        if (window.innerWidth > 1080) {
            closeSidebar();
        }
    });
});
