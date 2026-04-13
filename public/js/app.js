document.addEventListener('DOMContentLoaded', () => {
    const header = document.querySelector('.site-header');
    const tabPills = document.querySelectorAll('.tab-pill');

    const syncHeaderState = () => {
        if (!header) {
            return;
        }

        header.classList.toggle('is-scrolled', window.scrollY > 12);
    };

    tabPills.forEach((pill) => {
        pill.addEventListener('click', () => {
            tabPills.forEach((item) => item.classList.remove('active'));
            pill.classList.add('active');
        });
    });

    syncHeaderState();
    window.addEventListener('scroll', syncHeaderState, { passive: true });
});
