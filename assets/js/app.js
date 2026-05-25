(function () {
    var navToggle = document.querySelector('[data-nav-toggle]');
    var nav = document.querySelector('[data-nav]');
    var accessibility = document.querySelector('[data-accessibility]');
    var savedMode = localStorage.getItem('accessibility-mode');

    if (savedMode === 'on') {
        document.body.classList.add('accessible');
    }

    if (navToggle && nav) {
        navToggle.addEventListener('click', function () {
            nav.classList.toggle('is-open');
        });
    }

    if (accessibility) {
        accessibility.addEventListener('click', function () {
            document.body.classList.toggle('accessible');
            localStorage.setItem('accessibility-mode', document.body.classList.contains('accessible') ? 'on' : 'off');
        });
    }
}());
