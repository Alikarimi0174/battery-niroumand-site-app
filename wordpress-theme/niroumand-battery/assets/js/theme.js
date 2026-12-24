(function () {
    'use strict';

    var THEME_KEY = 'pb_theme_mode_v2';
    var LEGACY_THEME_KEY = 'pb_theme_mode';
    var WISH_KEY = 'pb_wishlist';
    var FA_DIGITS = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
    var EN_DIGITS = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
    var reduceMotion = !!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);

    function toFaDigits(text) {
        return String(text).replace(/[0-9]/g, function (d) {
            return FA_DIGITS[parseInt(d, 10)] || d;
        });
    }

    function toEnDigits(text) {
        return String(text || '')
            .replace(/[۰-۹]/g, function (d) { return String(FA_DIGITS.indexOf(d)); })
            .replace(/[٠-٩]/g, function (d) { return String('٠١٢٣٤٥٦٧٨٩'.indexOf(d)); });
    }

    function pad2(n) {
        n = Math.max(0, Math.floor(n));
        var s = String(n);
        return s.length < 2 ? '0' + s : s;
    }

    function $(selector, root) {
        return (root || document).querySelector(selector);
    }

    function $all(selector, root) {
        return Array.prototype.slice.call((root || document).querySelectorAll(selector));
    }

    function debounce(fn, wait) {
        var t = null;
        return function () {
            var args = arguments;
            var self = this;
            if (t) {
                clearTimeout(t);
            }
            t = setTimeout(function () {
                t = null;
                fn.apply(self, args);
            }, wait || 120);
        };
    }

    /* ------------------------------------------------------------------
     * Toast notifications
     * ---------------------------------------------------------------- */
    function showToast(message, type) {
        var wrap = $('.isp-toast-wrap');
        if (!wrap) {
            wrap = document.createElement('div');
            wrap.className = 'isp-toast-wrap';
            wrap.setAttribute('role', 'status');
            wrap.setAttribute('aria-live', 'polite');
            document.body.appendChild(wrap);
        }
        var toast = document.createElement('div');
        toast.className = 'isp-toast' + (type ? ' is-' + type : '');
        toast.textContent = message;
        wrap.appendChild(toast);
        window.requestAnimationFrame(function () {
            toast.classList.add('is-show');
        });
        window.setTimeout(function () {
            toast.classList.remove('is-show');
            window.setTimeout(function () {
                if (toast.parentNode) {
                    toast.parentNode.removeChild(toast);
                }
            }, 300);
        }, 2600);
    }

    /* ------------------------------------------------------------------
     * Theme (light iShop default / optional dark)
     * ---------------------------------------------------------------- */
    function applyTheme(theme) {
        var valid = theme === 'dark' ? 'dark' : 'light';
        document.documentElement.setAttribute('data-theme', valid);
        var meta = $('meta[name="theme-color"]');
        if (meta) {
            meta.setAttribute('content', valid === 'dark' ? '#120F18' : '#0A8518');
        }
        $all('[data-theme-toggle]').forEach(function (btn) {
            btn.setAttribute('aria-pressed', valid === 'dark' ? 'true' : 'false');
        });
    }

    function initTheme() {
        try {
            localStorage.removeItem(LEGACY_THEME_KEY);
        } catch (e) {}
        /* White (light) theme is the default; dark is only restored after an explicit toggle. */
        applyTheme(document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light');
        $all('[data-theme-toggle]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var next = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
                applyTheme(next);
                try {
                    localStorage.setItem(THEME_KEY, next);
                } catch (e) {}
            });
        });
    }

    /* ------------------------------------------------------------------
     * Header: mobile menu + compact on scroll
     * ---------------------------------------------------------------- */
    function initHeader() {
        var header = document.getElementById('isp-header');
        var mobileBtn = document.getElementById('pb-mobile-toggle');
        var navWrap = document.getElementById('pb-main-nav');

        if (mobileBtn && navWrap) {
            var setOpen = function (open) {
                navWrap.classList.toggle('open', open);
                mobileBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            };
            mobileBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                setOpen(!navWrap.classList.contains('open'));
            });
            navWrap.addEventListener('click', function (e) {
                var link = e.target.closest('a');
                if (link && window.matchMedia('(max-width: 900px)').matches) {
                    setOpen(false);
                }
            });
            document.addEventListener('click', function (e) {
                if (navWrap.classList.contains('open') && !navWrap.contains(e.target) && !mobileBtn.contains(e.target)) {
                    setOpen(false);
                }
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && navWrap.classList.contains('open')) {
                    setOpen(false);
                    mobileBtn.focus();
                }
            });
        }

        if (header) {
            var updateCompact = function () {
                header.classList.toggle('is-compact', window.scrollY > 150);
            };
            updateCompact();
            window.addEventListener('scroll', updateCompact, { passive: true });
        }
    }

    /* ------------------------------------------------------------------
     * Persian digits inside dynamic WooCommerce price fragments
     * ---------------------------------------------------------------- */
    function convertPriceDigits(root) {
        if (!root) {
            return;
        }
        var selectors = '.woocommerce-Price-amount, .wc-block-components-formatted-money-amount, .wc-block-components-product-price, .wc-block-components-totals-item__value, .wc-block-components-order-summary-item__total-price, .woocommerce-result-count, .woocommerce-info, .woocommerce-message';
        root.querySelectorAll(selectors).forEach(function (el) {
            walk(el);
        });
        function walk(node) {
            for (var child = node.firstChild; child; child = child.nextSibling) {
                if (child.nodeType === 3) {
                    if (/[0-9]/.test(child.nodeValue)) {
                        child.nodeValue = toFaDigits(child.nodeValue);
                    }
                } else if (child.nodeType === 1 && !child.classList.contains('screen-reader-text') && child.tagName !== 'INPUT' && child.tagName !== 'TEXTAREA' && child.tagName !== 'SCRIPT' && child.tagName !== 'STYLE') {
                    walk(child);
                }
            }
        }
    }

    function initPriceDigits() {
        var main = document.querySelector('main');
        if (!main) {
            return;
        }
        convertPriceDigits(main);
        if (typeof MutationObserver === 'undefined') {
            return;
        }
        var scheduled = false;
        var observer = new MutationObserver(function () {
            if (scheduled) {
                return;
            }
            scheduled = true;
            window.requestAnimationFrame(function () {
                scheduled = false;
                convertPriceDigits(main);
            });
        });
        observer.observe(main, { childList: true, subtree: true, characterData: true });
    }

    /* ------------------------------------------------------------------
     * Hero Slider (RTL, infinite loop with clones, autoplay, swipe, a11y)
     * ---------------------------------------------------------------- */
    function initHero(root) {
        var track = $('[data-hero-track]', root);
        var viewport = $('.isp-hero-viewport', root);
        var originalSlides = $all('[data-hero-slide]', track);
        if (!track || !viewport || !originalSlides.length) {
            return;
        }
        var count = originalSlides.length;
        var dots = $all('[data-hero-dot]', root);
        var prevBtn = $('[data-hero-prev]', root);
        var nextBtn = $('[data-hero-next]', root);
        var pauseBtn = $('[data-hero-pause]', root);
        var interval = parseInt(root.getAttribute('data-hero-interval'), 10) || 6500;

        var slides = originalSlides.slice();
        var pos = 0;
        var currentIndex = 0;
        var timer = null;
        var paused = false;
        var hovered = false;
        var focused = false;
        var fallbackTimer = null;

        if (count > 1) {
            var firstClone = originalSlides[0].cloneNode(true);
            var lastClone = originalSlides[count - 1].cloneNode(true);
            [firstClone, lastClone].forEach(function (clone) {
                clone.classList.add('is-clone');
                clone.classList.remove('is-active');
                clone.setAttribute('aria-hidden', 'true');
                $all('a, button', clone).forEach(function (el) {
                    el.setAttribute('tabindex', '-1');
                });
            });
            track.insertBefore(lastClone, originalSlides[0]);
            track.appendChild(firstClone);
            slides = $all('[data-hero-slide]', track);
            pos = 1;
        }

        function setTransform(p, animate, dragPx) {
            if (animate && !reduceMotion) {
                track.style.transition = 'transform 0.62s cubic-bezier(0.22, 0.8, 0.26, 1)';
            } else {
                track.style.transition = 'none';
            }
            var transform = 'translate3d(' + (p * 100) + '%,0,0)';
            if (dragPx) {
                transform += ' translateX(' + dragPx + 'px)';
            }
            track.style.transform = transform;
            if (!animate) {
                void track.offsetWidth;
            }
        }

        function logicalFromPos(p) {
            if (p === 0) {
                return count - 1;
            }
            if (p === count + 1) {
                return 0;
            }
            return p - 1;
        }

        function updateUI(index, physical) {
            var p = typeof physical === 'number' ? physical : pos;
            dots.forEach(function (dot, i) {
                var on = i === index;
                dot.classList.toggle('is-active', on);
                dot.setAttribute('aria-current', on ? 'true' : 'false');
            });
            slides.forEach(function (slide, i) {
                var visible = i === p;
                slide.classList.toggle('is-active', visible);
                slide.setAttribute('aria-hidden', visible ? 'false' : 'true');
                $all('a', slide).forEach(function (a) {
                    if (visible) {
                        a.removeAttribute('tabindex');
                    } else {
                        a.setAttribute('tabindex', '-1');
                    }
                });
            });
        }

        function finishTransition() {
            if (fallbackTimer) {
                clearTimeout(fallbackTimer);
                fallbackTimer = null;
            }
            if (count <= 1) {
                return;
            }
            if (pos === count + 1) {
                pos = 1;
                setTransform(pos, false);
            } else if (pos === 0) {
                pos = count;
                setTransform(pos, false);
            }
            updateUI(logicalFromPos(pos), pos);
        }

        function move(delta) {
            if (count <= 1) {
                return;
            }
            var next = (currentIndex + delta + count) % count;
            var targetPos;
            if (delta > 0) {
                targetPos = (currentIndex === count - 1) ? count + 1 : next + 1;
            } else {
                targetPos = (currentIndex === 0) ? 0 : next + 1;
            }
            currentIndex = next;
            pos = targetPos;
            setTransform(pos, true);
            updateUI(currentIndex, pos);
            if (reduceMotion || !track.style.transition || track.style.transition === 'none') {
                finishTransition();
            } else {
                if (fallbackTimer) {
                    clearTimeout(fallbackTimer);
                }
                fallbackTimer = setTimeout(finishTransition, 720);
            }
        }

        function goTo(index) {
            if (count <= 1 || index === currentIndex) {
                return;
            }
            currentIndex = index;
            pos = index + 1;
            setTransform(pos, true);
            updateUI(currentIndex, pos);
            if (fallbackTimer) {
                clearTimeout(fallbackTimer);
            }
            fallbackTimer = setTimeout(finishTransition, 720);
        }

        function startAutoplay() {
            stopAutoplay();
            if (count < 2 || paused || reduceMotion || document.hidden) {
                return;
            }
            timer = setInterval(function () {
                if (!document.hidden && !hovered && !focused) {
                    move(1);
                }
            }, interval);
        }

        function stopAutoplay() {
            if (timer) {
                clearInterval(timer);
                timer = null;
            }
        }

        track.addEventListener('transitionend', function (e) {
            if (e.target !== track || e.propertyName !== 'transform') {
                return;
            }
            finishTransition();
        });
        track.addEventListener('dragstart', function (e) {
            e.preventDefault();
        });

        if (prevBtn) {
            prevBtn.addEventListener('click', function () {
                move(-1);
            });
        }
        if (nextBtn) {
            nextBtn.addEventListener('click', function () {
                move(1);
            });
        }
        dots.forEach(function (dot) {
            dot.addEventListener('click', function () {
                goTo(parseInt(dot.getAttribute('data-hero-dot'), 10) || 0);
            });
        });

        if (pauseBtn) {
            pauseBtn.addEventListener('click', function () {
                paused = !paused;
                root.classList.toggle('is-paused', paused);
                pauseBtn.setAttribute('aria-pressed', paused ? 'true' : 'false');
                pauseBtn.setAttribute('aria-label', paused ? 'پخش خودکار اسلایدها' : 'توقف پخش خودکار');
                if (paused) {
                    stopAutoplay();
                } else {
                    startAutoplay();
                }
            });
        }

        root.addEventListener('mouseenter', function () {
            hovered = true;
            stopAutoplay();
        });
        root.addEventListener('mouseleave', function () {
            hovered = false;
            startAutoplay();
        });
        root.addEventListener('focusin', function () {
            focused = true;
            stopAutoplay();
        });
        root.addEventListener('focusout', function (e) {
            if (root.contains(e.relatedTarget)) {
                return;
            }
            focused = false;
            startAutoplay();
        });
        root.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowLeft') {
                e.preventDefault();
                move(1);
            } else if (e.key === 'ArrowRight') {
                e.preventDefault();
                move(-1);
            }
        });
        document.addEventListener('visibilitychange', function () {
            if (document.hidden) {
                stopAutoplay();
            } else {
                startAutoplay();
            }
        });

        /* Pointer swipe (touch + mouse drag on non-interactive areas) */
        var drag = { active: false, startX: 0, startY: 0, dx: 0, axis: null, id: null };

        function endDrag(commit) {
            if (!drag.active) {
                return;
            }
            drag.active = false;
            root.classList.remove('is-dragging');
            if (drag.axis !== 'x') {
                drag.dx = 0;
                drag.axis = null;
                return;
            }
            var threshold = Math.max(36, Math.min(80, viewport.clientWidth * 0.12));
            var dx = drag.dx;
            drag.dx = 0;
            drag.axis = null;
            if (commit && dx < -threshold) {
                move(1);
            } else if (commit && dx > threshold) {
                move(-1);
            } else {
                setTransform(pos, true, 0);
                if (pos === 0 || pos === count + 1) {
                    finishTransition();
                }
            }
        }

        viewport.addEventListener('pointerdown', function (e) {
            if (e.pointerType === 'mouse' && e.button !== 0) {
                return;
            }
            if (e.target.closest('a, button')) {
                return;
            }
            drag.active = true;
            drag.startX = e.clientX;
            drag.startY = e.clientY;
            drag.dx = 0;
            drag.axis = null;
            drag.id = e.pointerId;
            root.classList.add('is-dragging');
            stopAutoplay();
        });

        window.addEventListener('pointermove', function (e) {
            if (!drag.active || (drag.id !== null && e.pointerId !== drag.id)) {
                return;
            }
            var dx = e.clientX - drag.startX;
            var dy = e.clientY - drag.startY;
            if (!drag.axis) {
                if (Math.abs(dx) < 8 && Math.abs(dy) < 8) {
                    return;
                }
                drag.axis = Math.abs(dx) > Math.abs(dy) ? 'x' : 'y';
            }
            if (drag.axis !== 'x') {
                return;
            }
            drag.dx = dx;
            setTransform(pos, false, dx);
        });

        window.addEventListener('pointerup', function (e) {
            if (drag.active && (drag.id === null || e.pointerId === drag.id)) {
                endDrag(true);
                startAutoplay();
            }
        });
        window.addEventListener('pointercancel', function (e) {
            if (drag.active && (drag.id === null || e.pointerId === drag.id)) {
                endDrag(false);
                startAutoplay();
            }
        });

        setTransform(pos, false);
        updateUI(0, pos);
        startAutoplay();
    }

    /* ------------------------------------------------------------------
     * Horizontal product carousels (scroll-snap, RTL aware, buttons + drag)
     * ---------------------------------------------------------------- */
    function initCarousels() {
        $all('[data-carousel-track]').forEach(function (track) {
            var id = track.id;
            if (!id) {
                return;
            }
            var prevBtns = $all('[data-carousel-prev="' + id + '"]');
            var nextBtns = $all('[data-carousel-next="' + id + '"]');

            $all('img', track).forEach(function (img) {
                img.draggable = false;
            });

            function metrics() {
                var card = $('.pb-product-card', track);
                var styles = window.getComputedStyle(track);
                var gap = parseFloat(styles.columnGap || styles.gap) || 16;
                var cardW = card ? card.getBoundingClientRect().width : 240;
                var perView = Math.max(1, Math.floor((track.clientWidth + gap) / (cardW + gap)));
                return { cardW: cardW, gap: gap, step: Math.min(track.clientWidth, perView * (cardW + gap)) };
            }

            function updateNav() {
                var max = track.scrollWidth - track.clientWidth;
                var sl = track.scrollLeft;
                var abs = Math.abs(sl);
                var atStart = abs <= 2;
                var atEnd = max <= 2 || abs >= max - 2;
                prevBtns.forEach(function (b) {
                    b.disabled = atStart;
                });
                nextBtns.forEach(function (b) {
                    b.disabled = atEnd;
                });
            }

            nextBtns.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var step = metrics().step;
                    track.scrollBy({ left: -step, behavior: reduceMotion ? 'auto' : 'smooth' });
                });
            });
            prevBtns.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var step = metrics().step;
                    track.scrollBy({ left: step, behavior: reduceMotion ? 'auto' : 'smooth' });
                });
            });

            track.addEventListener('scroll', debounce(updateNav, 60), { passive: true });
            window.addEventListener('resize', debounce(updateNav, 160));
            setTimeout(updateNav, 60);
            if (document.fonts && document.fonts.ready) {
                document.fonts.ready.then(updateNav).catch(function () {});
            }

            /* Mouse drag to scroll (touch uses native swipe + snap) */
            var drag = { active: false, startX: 0, lastX: 0, moved: false, id: null };
            var fallbackNavTimer = null;
            var releaseTimer = null;
            track.addEventListener('dragstart', function (e) {
                e.preventDefault();
            });
            track.addEventListener('pointerdown', function (e) {
                if (e.pointerType !== 'mouse' || e.button !== 0) {
                    return;
                }
                if (e.target.closest('button')) {
                    return;
                }
                drag.active = true;
                drag.startX = e.clientX;
                drag.lastX = e.clientX;
                drag.moved = false;
                drag.id = e.pointerId;
                if (fallbackNavTimer) {
                    clearTimeout(fallbackNavTimer);
                    fallbackNavTimer = null;
                }
            });
            window.addEventListener('pointermove', function (e) {
                if (!drag.active || e.pointerId !== drag.id) {
                    return;
                }
                var dx = e.clientX - drag.startX;
                if (!drag.moved && Math.abs(dx) > 6) {
                    drag.moved = true;
                    track.classList.add('is-dragging');
                }
                if (drag.moved) {
                    var delta = e.clientX - drag.lastX;
                    track.scrollLeft -= delta;
                    drag.lastX = e.clientX;
                }
            });
            function endDrag(e) {
                if (!drag.active || (e && e.pointerId !== drag.id)) {
                    return;
                }
                drag.active = false;
                track.classList.remove('is-dragging');
                if (drag.moved) {
                    track.classList.add('was-dragged');
                    if (releaseTimer) {
                        clearTimeout(releaseTimer);
                    }
                    releaseTimer = setTimeout(function () {
                        track.classList.remove('was-dragged');
                        drag.moved = false;
                    }, 60);
                    setTimeout(updateNav, 80);
                }
            }
            window.addEventListener('pointerup', endDrag);
            window.addEventListener('pointercancel', endDrag);
            window.addEventListener('pointerleave', endDrag);
            track.addEventListener('click', function (e) {
                if (drag.moved || track.classList.contains('was-dragged')) {
                    e.preventDefault();
                    e.stopPropagation();
                }
            }, true);
        });
    }

    /* ------------------------------------------------------------------
     * Real countdown timer (deadline-driven, stops on expiry)
     * ---------------------------------------------------------------- */
    function initCountdowns() {
        $all('[data-countdown]').forEach(function (wrap) {
            var deadline = parseInt(wrap.getAttribute('data-deadline'), 10) || 0;
            var remaining = parseInt(wrap.getAttribute('data-remaining'), 10) || 0;
            var serverNow = parseInt(wrap.getAttribute('data-server-now'), 10) || 0;
            if (!deadline) {
                return;
            }
            var offset = serverNow ? (serverNow * 1000 - Date.now()) : 0;
            var timerEl = $('.isp-countdown', wrap);
            var endedEl = $('[data-cd-ended]', wrap);
            var banner = wrap.closest('[data-amazing-banner]');
            var cells = {
                days: $('[data-cd="days"]', wrap),
                hours: $('[data-cd="hours"]', wrap),
                minutes: $('[data-cd="minutes"]', wrap),
                seconds: $('[data-cd="seconds"]', wrap)
            };
            var timerId = null;

            function render(rem) {
                var days = Math.floor(rem / 86400);
                var hours = Math.floor((rem % 86400) / 3600);
                var minutes = Math.floor((rem % 3600) / 60);
                var seconds = rem % 60;
                if (cells.days) cells.days.textContent = toFaDigits(pad2(days));
                if (cells.hours) cells.hours.textContent = toFaDigits(pad2(hours));
                if (cells.minutes) cells.minutes.textContent = toFaDigits(pad2(minutes));
                if (cells.seconds) cells.seconds.textContent = toFaDigits(pad2(seconds));
            }

            function finish() {
                if (timerId) {
                    clearInterval(timerId);
                    timerId = null;
                }
                render(0);
                if (timerEl) {
                    timerEl.hidden = true;
                }
                if (endedEl) {
                    endedEl.hidden = false;
                }
                if (banner) {
                    banner.classList.add('is-expired');
                }
                wrap.classList.add('is-expired');
            }

            function tick() {
                var now = Date.now() + offset;
                var rem = Math.max(0, Math.floor((deadline * 1000 - now) / 1000));
                if (rem <= 0) {
                    finish();
                    return;
                }
                render(rem);
            }

            var initialRem = Math.max(0, Math.floor((deadline * 1000 - (Date.now() + offset)) / 1000));
            if (remaining <= 0 || initialRem <= 0) {
                finish();
                return;
            }
            tick();
            timerId = setInterval(tick, 1000);
        });
    }

    /* ------------------------------------------------------------------
     * Wishlist (localStorage + animated state + toast)
     * ---------------------------------------------------------------- */
    function getWishlist() {
        try {
            var raw = JSON.parse(localStorage.getItem(WISH_KEY) || '[]');
            return Array.isArray(raw) ? raw.map(String) : [];
        } catch (e) {
            return [];
        }
    }

    function saveWishlist(list) {
        try {
            localStorage.setItem(WISH_KEY, JSON.stringify(list));
        } catch (e) {}
    }

    function syncWishlist() {
        var list = getWishlist();
        $all('[data-wishlist]').forEach(function (btn) {
            var id = btn.getAttribute('data-wishlist');
            if (!id || id === '0') {
                btn.disabled = true;
                btn.setAttribute('aria-hidden', 'true');
                btn.classList.add('is-disabled');
                return;
            }
            var on = list.indexOf(id) !== -1;
            btn.classList.toggle('is-active', on);
            btn.setAttribute('aria-pressed', on ? 'true' : 'false');
            var card = btn.closest('.pb-product-card');
            var titleEl = card ? $('.isp-card-title', card) : null;
            var title = titleEl ? titleEl.textContent.trim() : '';
            btn.setAttribute('aria-label', on ? 'حذف ' + title + ' از علاقه‌مندی‌ها' : 'افزودن ' + title + ' به علاقه‌مندی‌ها');
        });
    }

    function initWishlist() {
        syncWishlist();
        document.addEventListener('click', function (e) {
            var btn = e.target.closest('[data-wishlist]');
            if (!btn) {
                return;
            }
            e.preventDefault();
            var id = btn.getAttribute('data-wishlist');
            if (!id || id === '0') {
                return;
            }
            var list = getWishlist();
            var idx = list.indexOf(id);
            var added = idx === -1;
            if (added) {
                list.push(id);
            } else {
                list.splice(idx, 1);
            }
            saveWishlist(list);
            syncWishlist();
            btn.classList.remove('is-pop');
            void btn.offsetWidth;
            btn.classList.add('is-pop');
            showToast(added ? 'به علاقه‌مندی‌ها اضافه شد' : 'از علاقه‌مندی‌ها حذف شد', 'wish');
        });
    }

    /* ------------------------------------------------------------------
     * Product gallery dots + add-to-cart feedback
     * ---------------------------------------------------------------- */
    function initProductInteractions() {
        document.addEventListener('click', function (e) {
            var dot = e.target.closest('[data-gallery-dot]');
            if (!dot) {
                return;
            }
            var card = dot.closest('.pb-product-card');
            var img = card ? $('[data-card-img]', card) : null;
            var src = dot.getAttribute('data-gallery-src');
            if (!img || !src) {
                return;
            }
            img.src = src;
            $all('[data-gallery-dot]', card).forEach(function (d) {
                var on = d === dot;
                d.classList.toggle('is-active', on);
                d.setAttribute('aria-pressed', on ? 'true' : 'false');
            });
        });

        var resetTimers = new WeakMap();
        function addFeedback(btn) {
            if (!btn) {
                return;
            }
            var label = $('[data-buy-label]', btn);
            if (label) {
                if (!btn.dataset.originalLabel) {
                    btn.dataset.originalLabel = label.textContent;
                }
                label.textContent = 'افزوده شد';
            }
            btn.classList.add('is-added');
            var card = btn.closest('.pb-product-card');
            if (card) {
                card.classList.add('is-added');
            }
            showToast('به سبد خرید اضافه شد', 'ok');
            var prev = resetTimers.get(btn);
            if (prev) {
                clearTimeout(prev);
            }
            resetTimers.set(btn, setTimeout(function () {
                btn.classList.remove('is-added');
                if (card) {
                    card.classList.remove('is-added');
                }
                if (label && btn.dataset.originalLabel) {
                    label.textContent = btn.dataset.originalLabel;
                }
            }, 2300));
        }

        if (window.jQuery) {
            window.jQuery(document.body).on('added_to_cart', function (event, fragments, cartHash, $button) {
                var btn = $button && $button[0] ? $button[0] : null;
                addFeedback(btn);
            });
            window.jQuery(document.body).on('wc_fragments_refreshed wc_fragments_loaded', function () {
                syncWishlist();
            });
        }
    }

    /* ------------------------------------------------------------------
     * Scroll reveal animations (respects prefers-reduced-motion)
     * ---------------------------------------------------------------- */
    function initReveal() {
        if (reduceMotion || !('IntersectionObserver' in window)) {
            $all('[data-reveal]').forEach(function (el) {
                el.classList.add('is-visible');
            });
            return;
        }
        $all('[data-reveal-group], .pb-woo-grid, .isp-product-grid').forEach(function (group) {
            Array.prototype.forEach.call(group.children, function (child, i) {
                child.setAttribute('data-reveal', '');
                child.style.setProperty('--reveal-delay', Math.min(i * 55, 330) + 'ms');
            });
        });
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { rootMargin: '0px 0px -6% 0px', threshold: 0.06 });

        $all('[data-reveal]').forEach(function (el) {
            observer.observe(el);
        });
        /* Safety net: never leave content hidden if the observer misbehaves. */
        window.setTimeout(function () {
            $all('[data-reveal]:not(.is-visible)').forEach(function (el) {
                var rect = el.getBoundingClientRect();
                if (rect.top < window.innerHeight * 1.15) {
                    el.classList.add('is-visible');
                }
            });
        }, 1400);
    }

    /* ------------------------------------------------------------------
     * Order badges: dashboard order-count badge + cart badge after checkout
     * ---------------------------------------------------------------- */
    function setDashBadge(el, count) {
        if (!el) {
            return;
        }
        var n = Math.max(0, parseInt(count, 10) || 0);
        el.textContent = n > 99 ? '۹۹+' : toFaDigits(n);
        el.setAttribute('data-count', String(n));
        if (n > 0) {
            el.removeAttribute('hidden');
        } else {
            el.setAttribute('hidden', '');
        }
    }

    function applyDashBadges() {
        var data = window.niroumandTheme || {};
        if (typeof data.dashCount === 'undefined') {
            return;
        }
        var count = parseInt(data.dashCount, 10);
        if (isNaN(count)) {
            return;
        }
        $all('[data-dash-count]').forEach(function (badge) {
            setDashBadge(badge, count);
        });
    }

    function initOrderState() {
        var data = window.niroumandTheme || {};
        applyDashBadges();

        /* WooCommerce caches cart fragments in sessionStorage keyed only by the cart hash;
         * after OTP login/logout (same cart) those stale fragments can overwrite the
         * server-rendered dashboard badge. Re-apply the fresh server count afterwards. */
        if (window.jQuery) {
            window.jQuery(document.body).on(
                'wc_fragments_loaded wc_fragments_refreshed wc_fragment_refresh',
                applyDashBadges
            );
        }
        window.addEventListener('load', applyDashBadges);
        window.setTimeout(applyDashBadges, 250);

        var orderReceived = data.isOrderReceived === true || data.isOrderReceived === 1 || data.isOrderReceived === '1';
        if (orderReceived) {
            /* Order placed: the cart is now empty — show ۰ immediately and refresh WooCommerce fragments. */
            $all('#pb-cart-count').forEach(function (el) {
                el.textContent = toFaDigits(0);
            });
            if (window.jQuery) {
                window.jQuery(document.body).trigger('wc_fragment_refresh');
            }
        }
    }

    /* ------------------------------------------------------------------
     * OTP mobile login (dashboard)
     * ---------------------------------------------------------------- */
    function initOtpLogin() {
        var root = $('[data-otp-root]');
        if (!root) {
            return;
        }
        var data = window.niroumandTheme || {};
        var form = $('[data-otp-form]', root);
        var phoneStep = $('[data-otp-step="phone"]', root);
        var codeStep = $('[data-otp-step="code"]', root);
        var phoneInput = $('#pb-otp-phone', root);
        var codeInput = $('#pb-otp-code', root);
        var msgEl = $('[data-otp-msg]', root);
        var devEl = $('[data-otp-dev]', root);
        var timerEl = $('[data-otp-timer]', root);
        var resendBtn = $('[data-otp-resend]', root);
        var changeBtn = $('[data-otp-change]', root);
        var sendBtn = $('[data-otp-send-btn]', root);
        var verifyBtn = $('[data-otp-verify-btn]', root);
        if (!form || !phoneInput || !codeInput) {
            return;
        }

        var step = 'phone';
        var timerId = null;
        var codeTtl = 180;

        function setMsg(text, type) {
            if (!msgEl) {
                return;
            }
            msgEl.textContent = text || '';
            msgEl.className = 'pb-otp-msg' + (type ? ' is-' + type : '');
        }

        function setDevCode(code) {
            if (!devEl) {
                return;
            }
            if (code) {
                devEl.hidden = false;
                devEl.textContent = 'کد آزمایشی (فقط محیط تست): ' + toFaDigits(code);
            } else {
                devEl.hidden = true;
                devEl.textContent = '';
            }
        }

        function setLoading(btn, loading, label) {
            if (!btn) {
                return;
            }
            if (loading) {
                if (!btn.dataset.label) {
                    btn.dataset.label = btn.textContent;
                }
                btn.disabled = true;
                btn.textContent = label || 'لطفاً صبر کنید...';
            } else {
                btn.disabled = false;
                btn.textContent = label || btn.dataset.label || btn.textContent;
            }
        }

        function stopTimer() {
            if (timerId) {
                window.clearInterval(timerId);
                timerId = null;
            }
        }

        function startTimer(seconds) {
            stopTimer();
            codeTtl = Math.max(30, parseInt(seconds, 10) || 180);
            var endAt = Date.now() + codeTtl * 1000;
            if (resendBtn) {
                resendBtn.hidden = true;
            }
            function tick() {
                var remaining = Math.max(0, Math.round((endAt - Date.now()) / 1000));
                var mm = Math.floor(remaining / 60);
                var ss = remaining % 60;
                if (timerEl) {
                    timerEl.textContent = remaining > 0
                        ? 'اعتبار کد: ' + toFaDigits(mm) + ':' + toFaDigits(ss < 10 ? '0' + ss : ss)
                        : 'زمان اعتبار کد تمام شد.';
                }
                if (codeTtl - remaining >= 60 && remaining > 0 && resendBtn) {
                    resendBtn.hidden = false;
                }
                if (remaining <= 0) {
                    stopTimer();
                    if (resendBtn) {
                        resendBtn.hidden = false;
                    }
                }
            }
            tick();
            timerId = window.setInterval(tick, 1000);
        }

        function post(action, payload) {
            var fd = new FormData();
            fd.append('action', action);
            fd.append('nonce', data.otpNonce || '');
            Object.keys(payload || {}).forEach(function (key) {
                fd.append(key, payload[key]);
            });
            return fetch(data.ajaxUrl || '/wp-admin/admin-ajax.php', {
                method: 'POST',
                credentials: 'same-origin',
                body: fd
            }).then(function (res) {
                return res.json().catch(function () {
                    return { success: false, data: { message: 'خطای غیرمنتظره در ارتباط با سرور.' } };
                });
            });
        }

        function toPhoneStep() {
            step = 'phone';
            stopTimer();
            if (codeStep) {
                codeStep.hidden = true;
            }
            if (phoneStep) {
                phoneStep.hidden = false;
            }
            if (timerEl) {
                timerEl.textContent = '';
            }
            if (resendBtn) {
                resendBtn.hidden = true;
            }
            setDevCode('');
            setMsg('');
            phoneInput.focus();
        }

        function toCodeStep() {
            step = 'code';
            if (phoneStep) {
                phoneStep.hidden = true;
            }
            if (codeStep) {
                codeStep.hidden = false;
            }
            codeInput.value = '';
            codeInput.focus();
        }

        function requestCode(isResend) {
            var raw = phoneInput.value.trim();
            if (!raw) {
                setMsg('شماره موبایل خود را وارد کنید.', 'error');
                phoneInput.focus();
                return;
            }
            setMsg('در حال ارسال کد تایید...', 'info');
            setDevCode('');
            setLoading(isResend ? resendBtn : sendBtn, true, 'در حال ارسال...');
            post('niroumand_send_otp', { phone: raw }).then(function (res) {
                setLoading(isResend ? resendBtn : sendBtn, false, isResend ? 'ارسال دوباره کد' : 'دریافت کد ورود');
                if (!res || !res.success) {
                    setMsg((res && res.data && res.data.message) || 'ارسال کد ناموفق بود؛ دوباره تلاش کنید.', 'error');
                    return;
                }
                var d = res.data || {};
                if (!isResend) {
                    toCodeStep();
                } else {
                    codeInput.value = '';
                    codeInput.focus();
                }
                setMsg(d.message || 'کد تایید پیامک شد.', 'ok');
                setDevCode(d.dev_code || '');
                startTimer(parseInt(d.expires, 10) || 180);
            }).catch(function () {
                setLoading(isResend ? resendBtn : sendBtn, false, isResend ? 'ارسال دوباره کد' : 'دریافت کد ورود');
                setMsg('خطا در ارتباط با سرور؛ لطفاً دوباره تلاش کنید.', 'error');
            });
        }

        function verifyCode() {
            var code = toEnDigits(codeInput.value).replace(/\D/g, '');
            if (code.length !== 6) {
                setMsg('کد تایید ۶ رقمی را کامل وارد کنید.', 'error');
                codeInput.focus();
                return;
            }
            setMsg('در حال بررسی کد تایید...', 'info');
            setLoading(verifyBtn, true, 'در حال ورود...');
            post('niroumand_verify_otp', { phone: phoneInput.value.trim(), code: code }).then(function (res) {
                if (!res || !res.success) {
                    setLoading(verifyBtn, false, 'تایید و ورود');
                    setMsg((res && res.data && res.data.message) || 'کد تایید صحیح نیست.', 'error');
                    codeInput.focus();
                    codeInput.select();
                    return;
                }
                var d = res.data || {};
                setMsg(d.message || 'ورود موفق بود؛ در حال انتقال...', 'ok');
                if (typeof d.dashCount !== 'undefined') {
                    $all('[data-dash-count]').forEach(function (badge) {
                        setDashBadge(badge, d.dashCount);
                    });
                }
                window.location.href = d.redirect || data.dashboardUrl || window.location.href;
            }).catch(function () {
                setLoading(verifyBtn, false, 'تایید و ورود');
                setMsg('خطا در ارتباط با سرور؛ لطفاً دوباره تلاش کنید.', 'error');
            });
        }

        phoneInput.addEventListener('input', function () {
            phoneInput.value = toEnDigits(phoneInput.value).replace(/[^\d+]/g, '');
        });
        codeInput.addEventListener('input', function () {
            codeInput.value = toEnDigits(codeInput.value).replace(/\D/g, '').slice(0, 6);
        });

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            if (step === 'phone') {
                requestCode(false);
            } else {
                verifyCode();
            }
        });

        if (resendBtn) {
            resendBtn.addEventListener('click', function () {
                requestCode(true);
            });
        }
        if (changeBtn) {
            changeBtn.addEventListener('click', toPhoneStep);
        }
    }

    /* ------------------------------------------------------------------
     * PWA: service worker registration + install prompt
     * ---------------------------------------------------------------- */
    function initPWA() {
        var deferredPrompt = null;
        var installButtons = $all('[data-pwa-install]');

        window.addEventListener('beforeinstallprompt', function (e) {
            e.preventDefault();
            deferredPrompt = e;
            installButtons.forEach(function (btn) {
                btn.hidden = false;
            });
        });

        installButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (!deferredPrompt) {
                    return;
                }
                deferredPrompt.prompt();
                deferredPrompt.userChoice.then(function (choice) {
                    if (choice && choice.outcome === 'accepted') {
                        btn.hidden = true;
                    }
                    deferredPrompt = null;
                }).catch(function () {});
            });
        });

        window.addEventListener('appinstalled', function () {
            deferredPrompt = null;
            installButtons.forEach(function (btn) {
                btn.hidden = true;
            });
            showToast('اپلیکیشن باتری نیرومند نصب شد', 'ok');
        });

        if ('serviceWorker' in navigator) {
            var secure = location.protocol === 'https:' || location.hostname === 'localhost' || location.hostname === '127.0.0.1';
            if (secure) {
                window.addEventListener('load', function () {
                    navigator.serviceWorker.register('/sw.js', { scope: '/' }).catch(function () {});
                });
            }
        }
    }

    /* ------------------------------------------------------------------
     * Product specs modal (v2.3.0) — morph open, qty, working buy button
     * ---------------------------------------------------------------- */
    function initSpecsModal() {
        var backdrop = $('#nbSpecsBackdrop');
        if (!backdrop) return;
        var modal = $('#nbSpecsModal', backdrop);
        var titleEl = $('#nbSpecsTitle', backdrop);
        var brandEl = $('#nbSpecsBrand', backdrop);
        var rowsEl = $('#nbSpecsRows', backdrop);
        var priceEl = $('#nbSpecsPrice', backdrop);
        var buyBtn = $('#nbSpecsBuy', backdrop);
        var viewBtn = $('#nbSpecsView', backdrop);
        var cartBtn = $('#nbSpecsCart', backdrop);
        var qtyVal = $('#nbQtyVal', backdrop);
        var plusBtn = $('#nbQtyPlus', backdrop);
        var minusBtn = $('#nbQtyMinus', backdrop);
        var closeBtn = $('#nbSpecsClose', backdrop);
        var qty = 1;
        var currentPid = '';
        var currentCanBuy = false;
        var lastFocus = null;

        function setQty(n) {
            qty = Math.max(1, Math.min(99, n || 1));
            if (qtyVal) qtyVal.textContent = toFaDigits(qty);
            if (buyBtn) buyBtn.setAttribute('data-quantity', String(qty));
        }

        function open(card) {
            if (!card || !modal) return;
            lastFocus = document.activeElement;
            var d = card.dataset;
            if (titleEl) titleEl.textContent = d.title || '';
            if (brandEl) brandEl.textContent = d.brand || '';
            var rows = [
                ['برند', d.brand],
                ['ظرفیت', d.ah ? toFaDigits(d.ah) + ' آمپر ساعت' : ''],
                ['ولتاژ نامی', d.voltage],
                ['نوع باتری', d.btype],
                ['تکنولوژی', d.tech],
                ['جریان استارت سرد (CCA)', d.cca ? toFaDigits(d.cca) : ''],
                ['آرایش قطب‌ها', d.polarity],
                ['ابعاد', d.dimensions],
                ['اقلیم کاری', d.climate],
                ['مدت گارانتی', d.warranty ? toFaDigits(d.warranty) + ' ماه' : ''],
                ['کد محصول', d.sku]
            ].filter(function (r) { return r[1]; });
            if (rowsEl) {
                rowsEl.innerHTML = rows.map(function (r) {
                    return '<div class="nb-specs-row"><span>' + r[0] + '</span><strong></strong></div>';
                }).join('');
                Array.prototype.forEach.call(rowsEl.children, function (row, i) {
                    row.querySelector('strong').textContent = rows[i][1];
                });
            }
            if (priceEl) priceEl.textContent = d.priceText || '';
            if (viewBtn) viewBtn.href = d.permalink || '#';
            if (cartBtn) {
                var themeData = window.niroumandTheme || {};
                cartBtn.href = themeData.cartUrl || '/cart/';
            }
            var pid = card.getAttribute('data-product-id');
            currentPid = pid && pid !== '0' ? pid : '';
            currentCanBuy = d.canBuy === '1' && !!currentPid;
            if (buyBtn) {
                /* Manual ajax add (v2.7.0): never navigate away from the page. */
                buyBtn.classList.remove('add_to_cart_button', 'ajax_add_to_cart', 'product_type_simple');
                buyBtn.removeAttribute('data-product_id');
                if (currentCanBuy) {
                    buyBtn.href = d.addUrl || (d.permalink || '#');
                    buyBtn.textContent = 'افزودن به سبد خرید';
                } else {
                    buyBtn.href = d.permalink || '#';
                    buyBtn.textContent = 'مشاهده و خرید محصول';
                }
            }
            setQty(1);
            backdrop.hidden = false;
            document.body.classList.add('nb-modal-open');
            backdrop.classList.remove('is-morph-in');
            void backdrop.offsetWidth;
            backdrop.classList.add('is-morph-in');
            if (closeBtn) closeBtn.focus();
        }

        function close() {
            backdrop.hidden = true;
            document.body.classList.remove('nb-modal-open');
            if (lastFocus && lastFocus.focus) lastFocus.focus();
        }

        document.addEventListener('click', function (e) {
            var btn = e.target.closest ? e.target.closest('[data-specs-open]') : null;
            if (btn) {
                var card = btn.closest('[data-card]');
                if (card) open(card);
            }
        });

        /* v2.6.0 — card "خرید" button opens this box instead of adding directly,
           so the user confirms quantity/price first. Capture phase +
           stopPropagation keeps WooCommerce's ajax handler from firing. */
        document.addEventListener('click', function (e) {
            var buy = e.target.closest ? e.target.closest('.isp-buy-btn') : null;
            if (!buy || backdrop.contains(buy)) return;
            var card = buy.closest('[data-card]');
            if (!card || card.dataset.canBuy !== '1') return;
            e.preventDefault();
            e.stopPropagation();
            open(card);
        }, true);
        if (closeBtn) closeBtn.addEventListener('click', close);
        backdrop.addEventListener('click', function (e) { if (e.target === backdrop) close(); });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !backdrop.hidden) close();
        });
        if (plusBtn) plusBtn.addEventListener('click', function () { setQty(qty + 1); });
        if (minusBtn) minusBtn.addEventListener('click', function () { setQty(qty - 1); });
        if (buyBtn) buyBtn.addEventListener('click', function (e) {
            /* v2.7.0 — add via ajax without leaving the page, then close the box. */
            if (!currentCanBuy || !currentPid) return; // fallback: follow href (product page)
            e.preventDefault();
            if (buyBtn.dataset.busy) return;
            buyBtn.dataset.busy = '1';
            var oldText = buyBtn.textContent;
            buyBtn.textContent = 'در حال افزودن…';
            var themeData = window.niroumandTheme || {};
            var endpoint = (themeData.homeUrl || '/') + '?wc-ajax=add_to_cart';
            var fd = new FormData();
            fd.append('product_id', currentPid);
            fd.append('quantity', String(qty));
            fetch(endpoint, {
                method: 'POST',
                body: fd,
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            }).then(function (r) {
                return r.text().then(function () { return r.ok; });
            }).then(function (ok) {
                delete buyBtn.dataset.busy;
                buyBtn.textContent = oldText;
                if (ok) {
                    close();
                    showToast('به سبد خرید اضافه شد.', 'ok');
                    if (window.jQuery) window.jQuery(document.body).trigger('wc_fragment_refresh');
                } else {
                    showToast('افزودن به سبد ناموفق بود؛ دوباره تلاش کنید.', 'error');
                }
            }).catch(function () {
                delete buyBtn.dataset.busy;
                buyBtn.textContent = oldText;
                showToast('افزودن به سبد ناموفق بود؛ دوباره تلاش کنید.', 'error');
            });
        });
    }

    /* ------------------------------------------------------------------
     * 3D card tilt (Folio-style, pointer-fine only, reduced-motion safe)
     * ---------------------------------------------------------------- */
    function initCardTilt() {
        if (reduceMotion || !window.matchMedia || !window.matchMedia('(pointer: fine)').matches) return;
        $all('.pb-product-card').forEach(function (card) {
            var raf = 0;
            card.addEventListener('pointermove', function (e) {
                if (raf) return;
                var rect = card.getBoundingClientRect();
                var px = (e.clientX - rect.left) / rect.width - 0.5;
                var py = (e.clientY - rect.top) / rect.height - 0.5;
                raf = window.requestAnimationFrame(function () {
                    raf = 0;
                    card.classList.add('is-tilting');
                    card.style.transform = 'perspective(950px) rotateX(' + (-py * 6).toFixed(2) + 'deg) rotateY(' + (px * 8).toFixed(2) + 'deg) translateY(-3px)';
                });
            });
            card.addEventListener('pointerleave', function () {
                if (raf) { window.cancelAnimationFrame(raf); raf = 0; }
                card.classList.remove('is-tilting');
                card.style.transform = '';
            });
        });
    }

    /* Mobile filters toggle (shop sidebar drawer) */
    function initFilterToggle() {
        var btn = $('[data-filter-toggle]');
        var panel = $('#nbFilters');
        if (!btn || !panel) return;
        btn.addEventListener('click', function () {
            var open = panel.classList.toggle('is-open');
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    /* Homepage finder band (v2.9.0) — car + residence/delivery location; hands off to /battery-finder/?car= */
    function initHomeFinder() {
        var form = $('#nbHomeFinder');
        if (!form) return;
        var brandSel = $('[data-home-brand]', form);
        var modelSel = $('[data-home-model]', form);
        var provinceSel = $('[data-home-province]', form);
        var cityInput = $('[data-home-city]', form);
        var hint = $('[data-home-hint]', form);
        var deliveryEl = $('[data-home-delivery]', form);

        function setHint(text) {
            if (hint) hint.textContent = text || '';
        }
        function deliveryText() {
            return [
                provinceSel ? provinceSel.value : '',
                cityInput ? cityInput.value.trim() : ''
            ].filter(Boolean).join(' — ');
        }
        function paintDelivery() {
            if (!deliveryEl) return;
            var loc = deliveryText();
            deliveryEl.textContent = loc ? ('محل تحویل: ' + loc) : '';
        }
        function saveDelivery() {
            try {
                window.sessionStorage.setItem('nb_delivery', JSON.stringify({
                    province: provinceSel ? provinceSel.value : '',
                    city: cityInput ? cityInput.value.trim() : ''
                }));
            } catch (err) {}
        }

        /* Restore previously chosen residence/delivery location. */
        try {
            var saved = JSON.parse(window.sessionStorage.getItem('nb_delivery') || 'null');
            if (saved && typeof saved === 'object') {
                if (provinceSel && saved.province) {
                    var hasProvince = Array.prototype.some.call(provinceSel.options, function (opt) {
                        return opt.value === saved.province;
                    });
                    if (hasProvince) provinceSel.value = saved.province;
                }
                if (cityInput && saved.city) cityInput.value = saved.city;
            }
        } catch (err) {}
        paintDelivery();

        if (brandSel && modelSel) {
            brandSel.addEventListener('change', function () {
                var brand = brandSel.value;
                Array.prototype.forEach.call(modelSel.options, function (opt) {
                    if (!opt.value) return;
                    opt.hidden = opt.dataset.brand !== brand;
                    opt.disabled = opt.dataset.brand !== brand;
                });
                modelSel.value = '';
                setHint('');
            });
        }
        if (provinceSel) {
            provinceSel.addEventListener('change', function () {
                paintDelivery();
                saveDelivery();
                setHint('');
            });
        }
        if (cityInput) {
            cityInput.addEventListener('input', function () {
                paintDelivery();
                saveDelivery();
                setHint('');
            });
        }

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            if (!brandSel || !brandSel.value || !modelSel || !modelSel.value) {
                setHint('ابتدا سازنده و مدل خودرو را انتخاب کنید.');
                if (brandSel && !brandSel.value) brandSel.focus();
                else if (modelSel) modelSel.focus();
                return;
            }
            if (!provinceSel || !provinceSel.value) {
                setHint('استان محل سکونت / تحویل باتری را انتخاب کنید.');
                if (provinceSel) provinceSel.focus();
                return;
            }
            if (!cityInput || !cityInput.value.trim()) {
                setHint('شهر محل سکونت / تحویل باتری را وارد کنید.');
                if (cityInput) cityInput.focus();
                return;
            }
            saveDelivery();
            setHint('');
            window.location.href = (window.niroumandTheme && window.niroumandTheme.homeUrl ? window.niroumandTheme.homeUrl : '/') + 'battery-finder/?car=' + encodeURIComponent(modelSel.value);
        });
    }

    /* Header search autocomplete (v2.4.0) — products by name/brand/Ah/SKU */
    function initSearchSuggest() {
        var input = $('#isp-search-input');
        if (!input) return;
        var form = input.closest('form');
        var data = window.niroumandTheme || {};
        if (!form || !data.ajaxUrl) return;
        var box = document.createElement('div');
        box.className = 'nb-suggest';
        box.setAttribute('role', 'listbox');
        box.hidden = true;
        form.appendChild(box);
        var timer = null;
        var active = -1;
        var items = [];

        function render(list) {
            items = list;
            active = list.length ? 0 : -1;
            if (!list.length) { box.hidden = true; box.innerHTML = ''; return; }
            box.innerHTML = list.map(function (it, i) {
                return '<a href="' + it.url.replace(/"/g, '&quot;') + '" role="option" data-i="' + i + '" class="' + (i === active ? 'is-active' : '') + '">' +
                    '<span class="nb-suggest-title"></span>' +
                    (it.price ? '<span class="nb-suggest-price"></span>' : '') + '</a>';
            }).join('');
            list.forEach(function (it, i) {
                var a = box.children[i];
                a.querySelector('.nb-suggest-title').textContent = it.title;
                var p = a.querySelector('.nb-suggest-price');
                if (p) p.textContent = /ریال/.test(it.price) ? it.price : it.price + ' ریال';
            });
            box.hidden = false;
        }
        function paint() {
            Array.prototype.forEach.call(box.children, function (a, i) {
                a.classList.toggle('is-active', i === active);
            });
        }
        input.addEventListener('input', function () {
            window.clearTimeout(timer);
            var q = input.value.trim();
            if (q.length < 2) { box.hidden = true; return; }
            timer = window.setTimeout(function () {
                fetch(data.ajaxUrl + '?action=nb_search_suggest&q=' + encodeURIComponent(q), { credentials: 'same-origin' })
                    .then(function (r) { return r.json(); })
                    .then(function (j) { render((j && j.items) || []); })
                    .catch(function () { box.hidden = true; });
            }, 250);
        });
        input.addEventListener('keydown', function (e) {
            if (box.hidden) return;
            if (e.key === 'ArrowDown') { e.preventDefault(); active = Math.min(active + 1, items.length - 1); paint(); }
            else if (e.key === 'ArrowUp') { e.preventDefault(); active = Math.max(active - 1, 0); paint(); }
            else if (e.key === 'Enter' && active >= 0 && items[active]) { e.preventDefault(); window.location.href = items[active].url; }
            else if (e.key === 'Escape') { box.hidden = true; }
        });
        input.addEventListener('blur', function () { window.setTimeout(function () { box.hidden = true; }, 180); });
    }

    /* Fixed header spacing (v2.7.0) — header is position:fixed (CSS);
       keep body offset in sync with its real height (compact/mobile aware). */
    function initFixedHeader() {
        var header = $('.isp-header');
        if (!header) return;
        function sync() {
            var h = header.offsetHeight || 0;
            document.body.style.paddingTop = h + 'px';
            document.documentElement.style.setProperty('--nb-header-h', h + 'px');
        }
        sync();
        if ('ResizeObserver' in window) {
            new ResizeObserver(sync).observe(header);
        }
        window.addEventListener('resize', sync);
        window.addEventListener('load', sync);
        window.setTimeout(sync, 600);
    }

    /* ------------------------------------------------------------------
     * Boot
     * ---------------------------------------------------------------- */
    function boot() {
        initTheme();
        initFixedHeader();
        initHeader();
        initPriceDigits();
        initOrderState();
        initOtpLogin();
        $all('[data-hero]').forEach(initHero);
        initCarousels();
        initCountdowns();
        initWishlist();
        initProductInteractions();
        initReveal();
        initSpecsModal();
        initCardTilt();
        initFilterToggle();
        initHomeFinder();
        initSearchSuggest();
        initPWA();
        document.documentElement.setAttribute('data-nb-ready', '1');
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
