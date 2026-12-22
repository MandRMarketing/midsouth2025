//Mobile menu for the landing page header
(function () {
    var toggle = document.querySelector('.landing-menu__toggle');
    var nav = document.getElementById('landing-nav');
    if (!toggle || !nav) return;

    function setOpen(isOpen) {
        toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        nav.classList.toggle('is-open', isOpen);
        //keeps the header on screen while the menu is open (see _header.scss)
        document.body.classList.toggle('nav-active', isOpen);
    }

    toggle.addEventListener('click', function () {
        setOpen(toggle.getAttribute('aria-expanded') !== 'true');
    });

    //listens in the capture phase, because the theme's smooth scroll script stops anchor clicks from bubbling
    nav.addEventListener(
        'click',
        function (e) {
            if (e.target.closest('a')) setOpen(false);
        },
        true
    );

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && nav.classList.contains('is-open')) {
            setOpen(false);
            toggle.focus();
        }
    });
})();
