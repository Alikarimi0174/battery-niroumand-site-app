(function () {
    'use strict';

    var THEME_KEY = 'pb_theme_mode';

    function applyTheme(theme) {
        var validTheme = theme === 'light' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-theme', validTheme);
        var label = document.getElementById('pb-theme-label');
        if (label) {
            label.textContent = validTheme === 'dark' ? 'تم سفید' : 'تم مشکی';
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        var current = document.documentElement.getAttribute('data-theme') || 'dark';
        applyTheme(current);

        var toggleBtn = document.getElementById('pb-theme-toggle');
        if (toggleBtn) {
            toggleBtn.addEventListener('click', function () {
                var next = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
                applyTheme(next);
                try {
                    localStorage.setItem(THEME_KEY, next);
                } catch (e) {}
            });
        }

        var mobileBtn = document.getElementById('pb-mobile-toggle');
        var navWrap = document.getElementById('pb-main-nav');
        if (mobileBtn && navWrap) {
            mobileBtn.addEventListener('click', function () {
                var isOpen = navWrap.classList.toggle('open');
                mobileBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });
        }
    });
})();
