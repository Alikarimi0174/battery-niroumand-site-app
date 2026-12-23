/*
 * Niroumand Battery — Splash Screen behaviour (v2.8.0)
 * - Reveals the animated gradient fallback + logs a console.warn when the
 *   splash video is missing, fails to load or times out.
 * - Honours prefers-reduced-motion: pauses the decorative video (static first
 *   frame) in addition to the CSS entrance animations being disabled.
 * - Registers the PWA service worker so `/` keeps working offline.
 */
(function () {
    'use strict';

    var root = document.querySelector('[data-nb-splash]');
    if (!root) {
        return;
    }

    var stage = root.querySelector('[data-splash-media]') || root.querySelector('[data-splash-stage]');
    var video = root.querySelector('[data-splash-video]');
    var warned = false;
    var hardFail = false;

    function setFallback(on) {
        if (stage) {
            stage.classList.toggle('is-fallback', !!on);
        }
        root.classList.toggle('is-fallback', !!on);
    }

    function warnOnce(reason) {
        if (warned) {
            return;
        }
        warned = true;
        if (window.console && typeof window.console.warn === 'function') {
            window.console.warn(
                '[Niroumand Splash] ویدیوی اسپلش در دسترس نیست؛ گرادیان جایگزین نمایش داده می‌شود. ' +
                (reason || '')
            );
        }
    }

    function fail(reason, isHard) {
        if (isHard) {
            hardFail = true;
        }
        if (video) {
            try { video.pause(); } catch (e) {}
        }
        setFallback(true);
        warnOnce(reason);
    }

    if (!video) {
        // Server already rendered the fallback when the file was missing;
        // also covers a missing <video> element for any other reason.
        fail('video element missing');
    } else {
        var source = video.querySelector('source');
        var srcAttr = source ? source.getAttribute('src') : video.getAttribute('src');

        if (!srcAttr) {
            fail('video source attribute missing');
        } else {
            video.addEventListener('error', function () {
                fail('video error event (' + srcAttr + ')', true);
            });
            if (source) {
                source.addEventListener('error', function () {
                    fail('source error event (' + srcAttr + ')', true);
                });
            }

            // If nothing decodable arrived after 10s, show the fallback; if the
            // video then starts loading, recover automatically.
            var timer = window.setTimeout(function () {
                if (!hardFail && video.readyState < 2) {
                    fail('timeout waiting for video data (' + srcAttr + ')', false);
                }
            }, 10000);

            video.addEventListener('loadeddata', function () {
                window.clearTimeout(timer);
                if (!hardFail && !(video.error)) {
                    setFallback(false);
                }
            });

            video.addEventListener('canplay', function () {
                if (!hardFail && !(video.error)) {
                    setFallback(false);
                }
            });

            // Short check for a source that is instantly rejected.
            window.setTimeout(function () {
                if ((video.error || video.networkState === 3) && !hardFail) {
                    fail('no playable video source (' + srcAttr + ')', true);
                }
            }, 1500);
        }
    }

    /* Reduced motion: keep the video box static (first frame, no animation) */
    var motionQuery = window.matchMedia ? window.matchMedia('(prefers-reduced-motion: reduce)') : null;
    var wantsReducedMotion = function () {
        return !!(motionQuery && motionQuery.matches);
    };

    function applyMotionPreference() {
        var reduce = wantsReducedMotion();
        root.classList.toggle('nb-reduce-motion', reduce);
        if (!video || hardFail) {
            return;
        }
        if (reduce) {
            try {
                video.pause();
                if (video.readyState >= 1) {
                    video.currentTime = 0;
                }
            } catch (e) {}
        } else {
            var attempt = video.play();
            if (attempt && typeof attempt.catch === 'function') {
                attempt.catch(function () {});
            }
        }
    }

    applyMotionPreference();
    if (motionQuery) {
        if (typeof motionQuery.addEventListener === 'function') {
            motionQuery.addEventListener('change', applyMotionPreference);
        } else if (typeof motionQuery.addListener === 'function') {
            motionQuery.addListener(applyMotionPreference);
        }
    }

    if (video && !hardFail && !wantsReducedMotion()) {
        // Autoplay is muted, but some browsers still reject it (e.g. Low Power
        // Mode). Retry on the first user interaction.
        var attemptPlay = function () {
            if (hardFail || wantsReducedMotion()) {
                return;
            }
            var p = video.play();
            if (p && typeof p.catch === 'function') {
                p.catch(function () {});
            }
        };
        var playPromise = video.play();
        if (playPromise && typeof playPromise.catch === 'function') {
            playPromise.catch(function () {
                ['pointerdown', 'touchstart', 'keydown'].forEach(function (evt) {
                    document.addEventListener(evt, attemptPlay, { once: true, passive: true });
                });
            });
        }
    }

    /* PWA: keep the service worker registered when visitors enter at `/` */
    if ('serviceWorker' in navigator) {
        var secure = window.location.protocol === 'https:' ||
            window.location.hostname === 'localhost' ||
            window.location.hostname === '127.0.0.1';
        if (secure) {
            window.addEventListener('load', function () {
                try {
                    navigator.serviceWorker.register('/sw.js', { scope: '/' }).catch(function () {});
                } catch (e) {}
            });
        }
    }
})();
