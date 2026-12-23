/*
 * Niroumand Battery — Consult page «کپی شماره» action (v2.8.0)
 * Copies the phone number from data-nb-copy-number, shows an inline status
 * message (aria-live) and falls back to execCommand on older/insecure contexts.
 */
(function () {
    'use strict';

    var button = document.querySelector('[data-nb-copy-number]');
    if (!button) {
        return;
    }

    var status = document.querySelector('[data-nb-copy-status]');
    var label = button.querySelector('[data-nb-copy-label]') || button;
    var originalLabel = label.textContent;
    var resetTimer = null;

    function setStatus(message, ok) {
        if (!status) {
            return;
        }
        status.textContent = message;
        status.classList.toggle('is-ok', !!ok);
        status.classList.toggle('is-error', !ok);
    }

    function legacyCopy(text) {
        try {
            var area = document.createElement('textarea');
            area.value = text;
            area.setAttribute('readonly', '');
            area.setAttribute('aria-hidden', 'true');
            area.style.position = 'fixed';
            area.style.top = '-1000px';
            area.style.opacity = '0';
            document.body.appendChild(area);
            area.select();
            area.setSelectionRange(0, area.value.length);
            var ok = document.execCommand('copy');
            document.body.removeChild(area);
            return !!ok;
        } catch (e) {
            return false;
        }
    }

    function finish(ok, number) {
        if (ok) {
            setStatus('شماره با موفقیت کپی شد.', true);
            label.textContent = 'کپی شد ✓';
        } else {
            setStatus('کپی خودکار در این مرورگر ممکن نشد؛ لطفاً شماره را دستی انتخاب کنید: ' + number, false);
        }
        window.clearTimeout(resetTimer);
        resetTimer = window.setTimeout(function () {
            label.textContent = originalLabel;
        }, 2200);
    }

    button.addEventListener('click', function () {
        var number = button.getAttribute('data-nb-copy-number') || '';
        if (!number) {
            return;
        }

        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(number).then(
                function () { finish(true, number); },
                function () { finish(legacyCopy(number), number); }
            );
        } else {
            finish(legacyCopy(number), number);
        }
    });
})();
