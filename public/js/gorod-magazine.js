document.addEventListener('DOMContentLoaded', function () {
    var nav = document.querySelector('.gorod-nav');
    var toggle = document.querySelector('.gorod-menu-toggle');
    if (!nav || !toggle) return;

    function placeDrawer() {
        document.documentElement.style.setProperty('--gorod-drawer-top', Math.round(nav.getBoundingClientRect().bottom) + 'px');
    }

    function setOpen(open) {
        if (open) placeDrawer();
        nav.classList.toggle('is-open', open);
        document.body.classList.toggle('gorod-menu-open', open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    window.addEventListener('resize', function () {
        if (nav.classList.contains('is-open')) placeDrawer();
    });

    toggle.addEventListener('click', function () {
        setOpen(!nav.classList.contains('is-open'));
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') setOpen(false);
    });

    document.addEventListener('click', function (event) {
        if (!nav.classList.contains('is-open')) return;
        if (toggle.contains(event.target) || event.target.closest('.gorod-nav-list')) return;
        setOpen(false);
    });
});
