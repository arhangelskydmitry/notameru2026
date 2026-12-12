document.addEventListener('DOMContentLoaded', function () {
    var nav = document.querySelector('.gorod-nav');
    var toggle = document.querySelector('.gorod-menu-toggle');
    if (!nav || !toggle) return;

    toggle.addEventListener('click', function () {
        var open = nav.classList.toggle('is-open');
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
});
