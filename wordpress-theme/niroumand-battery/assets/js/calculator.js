(function () {
    'use strict';

    var L3_TIERS = [50, 55, 60, 66, 70, 74];
    var FA_DIGITS = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];

    function toFa(value) {
        return String(value).replace(/\d/g, function (d) {
            return FA_DIGITS[parseInt(d, 10)] || d;
        });
    }

    function formatNumberFa(num) {
        var n = Number(num) || 0;
        return toFa(Math.round(n).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ','));
    }

    function safeUrl(raw, fallback) {
        if (typeof raw !== 'string' || !raw.trim()) {
            return fallback;
        }
        var trimmed = raw.trim();
        if (trimmed.indexOf('/') === 0 || trimmed.indexOf('#') === 0) {
            return trimmed;
        }
        try {
            var parsed = new URL(trimmed, window.location.origin);
            if (parsed.protocol === 'http:' || parsed.protocol === 'https:') {
                return parsed.href;
            }
        } catch (e) {}
        return fallback;
    }

    function pickL3Tier(targetAh) {
        for (var i = 0; i < L3_TIERS.length; i++) {
            if (L3_TIERS[i] >= targetAh) {
                return L3_TIERS[i];
            }
        }
        return L3_TIERS[L3_TIERS.length - 1];
    }

    function initCalculator(root, data) {
        var cars = Array.isArray(data.cars) ? data.cars : [];
        var catalog = Array.isArray(data.catalog) ? data.catalog : [];
        var liveByAh = data.liveByAh && typeof data.liveByAh === 'object' ? data.liveByAh : {};
        var shopUrl = safeUrl(data.shopUrl, '/');
        var advisorUrl = safeUrl(data.advisorUrl, '/quick-advisor/');

        if (!cars.length) {
            return;
        }

        var searchInput = root.querySelector('[data-calc-search]');
        var selectEl = root.querySelector('[data-calc-select]');
        var toggleBtns = root.querySelectorAll('[data-calc-toggle]');
        var ahEl = root.querySelector('[data-calc-ah]');
        var titleEl = root.querySelector('[data-calc-title]');
        var specsEl = root.querySelector('[data-calc-specs]');
        var noteEl = root.querySelector('[data-calc-note]');
        var priceEl = root.querySelector('[data-calc-price]');
        var buyLink = root.querySelector('[data-calc-buy]');
        var askLink = root.querySelector('[data-calc-ask]');

        var state = {
            carId: cars[0].id,
            audio: false,
            options: false,
            cold: false
        };

        try {
            var params = new URLSearchParams(window.location.search);
            var paramCar = params.get('car');
            if (paramCar) {
                var matched = cars.find(function (c) { return c.id === paramCar; });
                if (matched) {
                    state.carId = matched.id;
                    if (selectEl) {
                        selectEl.value = matched.id;
                    }
                }
            }
        } catch (e) {}

        function findCatalogByAh(ah) {
            for (var i = 0; i < catalog.length; i++) {
                if (Number(catalog[i].ah) === Number(ah)) {
                    return catalog[i];
                }
            }
            return catalog[0] || null;
        }

        function findCarById(id) {
            for (var i = 0; i < cars.length; i++) {
                if (cars[i].id === id) {
                    return cars[i];
                }
            }
            return cars[0];
        }

        function updateResult() {
            var car = findCarById(state.carId);
            var bonus = (state.audio ? 5 : 0) + (state.options ? 5 : 0) + (state.cold ? 4 : 0);
            var targetAh = Number(car.baseAh) + bonus;
            var recAh = pickL3Tier(targetAh);
            var seed = findCatalogByAh(recAh);
            var live = liveByAh[String(recAh)] || liveByAh[recAh] || null;

            if (ahEl) {
                ahEl.textContent = toFa(recAh);
            }
            if (titleEl) {
                titleEl.textContent = (live && live.name) ? live.name : (seed ? seed.name : ('باتری ' + toFa(recAh) + ' آمپر L3 شرکت باتری نیرومند'));
            }
            if (specsEl) {
                var cca = (live && live.cca) ? live.cca : (seed ? seed.cca : 550);
                var warranty = (live && live.warranty) ? live.warranty : (seed ? seed.warranty : 18);
                var stockText = (live && live.stock) ? live.stock : 'موجود';
                specsEl.textContent = 'خودرو: ' + car.model + ' • قطبیت: ' + car.polarity + ' • CCA: ' + toFa(cca) + ' • گارانتی: ' + toFa(warranty) + ' ماه (' + stockText + ')';
            }
            if (noteEl) {
                var extraText = bonus > 0 ? (' (با +' + toFa(bonus) + ' آمپر ضریب مصرف اضافی)') : '';
                noteEl.textContent = car.note + extraText;
            }
            if (priceEl) {
                if (live && live.price_html) {
                    priceEl.textContent = live.price_html;
                } else if (seed) {
                    priceEl.textContent = formatNumberFa(seed.sale) + ' ریال';
                } else {
                    priceEl.textContent = 'مشاهده در فروشگاه';
                }
            }
            if (buyLink) {
                if (live && live.add_url) {
                    buyLink.setAttribute('href', safeUrl(live.add_url, shopUrl));
                    buyLink.textContent = 'افزودن به سبد خرید';
                } else if (live && live.url) {
                    buyLink.setAttribute('href', safeUrl(live.url, shopUrl));
                    buyLink.textContent = 'مشاهده محصول';
                } else {
                    buyLink.setAttribute('href', shopUrl);
                    buyLink.textContent = 'مشاهده در فروشگاه';
                }
            }
            if (askLink) {
                var sep = advisorUrl.indexOf('?') === -1 ? '?' : '&';
                askLink.setAttribute('href', safeUrl(advisorUrl + sep + 'car=' + encodeURIComponent(car.id) + '&ah=' + encodeURIComponent(recAh), advisorUrl));
            }
        }

        function filterSelectOptions(query) {
            if (!selectEl) {
                return;
            }
            var q = (query || '').trim().toLowerCase();
            var matches = cars.filter(function (c) {
                if (!q) {
                    return true;
                }
                return (c.brand + ' ' + c.model).toLowerCase().indexOf(q) !== -1;
            });

            while (selectEl.firstChild) {
                selectEl.removeChild(selectEl.firstChild);
            }

            if (!matches.length) {
                var emptyOpt = document.createElement('option');
                emptyOpt.value = state.carId;
                emptyOpt.textContent = 'موردی یافت نشد — نمایش لیست کامل';
                selectEl.appendChild(emptyOpt);
                matches = cars;
            }

            matches.forEach(function (c) {
                var opt = document.createElement('option');
                opt.value = c.id;
                opt.textContent = c.brand + ' — ' + c.model;
                selectEl.appendChild(opt);
            });

            if (matches.length) {
                state.carId = matches[0].id;
                selectEl.value = state.carId;
                updateResult();
            }
        }

        if (searchInput) {
            searchInput.addEventListener('input', function () {
                filterSelectOptions(searchInput.value);
            });
        }

        if (selectEl) {
            selectEl.addEventListener('change', function () {
                state.carId = selectEl.value;
                updateResult();
            });
        }

        toggleBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var key = btn.getAttribute('data-calc-toggle');
                if (key === 'audio' || key === 'options' || key === 'cold') {
                    state[key] = !state[key];
                    btn.classList.toggle('selected', state[key]);
                    btn.setAttribute('aria-pressed', state[key] ? 'true' : 'false');
                    updateResult();
                }
            });
        });

        updateResult();
    }

    function initAdvisor(root, data) {
        var cars = Array.isArray(data.cars) ? data.cars : [];
        var catalog = Array.isArray(data.catalog) ? data.catalog : [];
        var branches = Array.isArray(data.branches) ? data.branches : [];
        var logEl = root.querySelector('[data-adv-log]');
        var formEl = root.querySelector('[data-adv-form]');
        var inputEl = root.querySelector('[data-adv-input]');
        var promptBtns = root.querySelectorAll('[data-adv-prompt]');

        if (!logEl || !formEl || !inputEl) {
            return;
        }

        function appendMessage(role, text) {
            var bubble = document.createElement('div');
            bubble.className = 'pb-chat-msg ' + (role === 'user' ? 'user' : 'bot');
            bubble.textContent = text;
            logEl.appendChild(bubble);
            logEl.scrollTop = logEl.scrollHeight;
        }

        function buildReply(query) {
            var q = (query || '').trim().toLowerCase();

            if (q.indexOf('آدرس') !== -1 || q.indexOf('شعب') !== -1 || q.indexOf('گنبد') !== -1 || q.indexOf('کلاله') !== -1) {
                var lines = branches.map(function (b) {
                    return b.title + ': ' + b.address;
                });
                return lines.length ? lines.join('\n') : 'شعب رسمی شرکت باتری نیرومند در گنبد و کلاله فعال هستند.';
            }

            for (var i = 0; i < cars.length; i++) {
                var c = cars[i];
                var parts = c.model.split('/').map(function (p) { return p.trim().toLowerCase(); });
                var hit = parts.some(function (p) { return p && q.indexOf(p.split(' ')[0]) !== -1 && (q.indexOf(p) !== -1 || (p.length >= 3 && q.indexOf(p.slice(0, 4)) !== -1)); });
                if (hit || q.indexOf('۲۰۶') !== -1 && c.id === 'peugeot_206' || q.indexOf('206') !== -1 && c.id === 'peugeot_206' || q.indexOf('405') !== -1 && c.id === 'peugeot_405' || q.indexOf('دنا') !== -1 && c.id === 'dena' || q.indexOf('شاهین') !== -1 && c.id === 'shahin' || q.indexOf('پراید') !== -1 && c.id === 'pride' || q.indexOf('تیبا') !== -1 && c.id === 'tiba' || q.indexOf('تندر') !== -1 && c.id === 'l90' || q.indexOf('تارا') !== -1 && c.id === 'tara' || q.indexOf('جک') !== -1 && c.id === 'jack_s5' || q.indexOf('تیگو') !== -1 && c.id === 'tiggo' || q.indexOf('مزدا') !== -1 && c.id === 'mazda3' || q.indexOf('نیسان') !== -1 && c.id === 'nissan_pickup') {
                    var ah = pickL3Tier(c.baseAh);
                    var seed = catalog.find(function (item) { return Number(item.ah) === ah; });
                    var extra = seed ? (' — قیمت حدود ' + formatNumberFa(seed.sale) + ' ریال، CCA: ' + toFa(seed.cca) + ' و گارانتی ' + toFa(seed.warranty) + ' ماه.') : '.';
                    return 'برای ' + c.model + ' باتری ' + toFa(ah) + ' آمپر سری L3 شرکت باتری نیرومند (قطبیت ' + c.polarity + ') پیشنهاد می‌شود' + extra + ' اگر سیستم صوتی یا آپشن برقی سنگین دارید، از محاسبه‌گر بالا یک پله بالاتر را انتخاب کنید.';
                }
            }

            if (q.indexOf('قیمت') !== -1 || q.indexOf('گارانتی') !== -1 || q.indexOf('لیست') !== -1 || q.indexOf('l3') !== -1) {
                var summary = catalog.map(function (item) {
                    return toFa(item.ah) + 'Ah: ' + formatNumberFa(item.sale) + ' ریال (' + toFa(item.warranty) + ' ماه گارانتی)';
                }).join(' | ');
                return 'لیست سری L3 شرکت باتری نیرومند: ' + summary;
            }

            return 'مدل خودروی خود را از محاسبه‌گر بالای همین صفحه انتخاب کنید یا نام خودرو (مثل پژو ۲۰۶، دنا پلاس، شاهین، پراید، تیبا، تندر ۹۰) یا عبارت «آدرس شعب» و «لیست L3» را ارسال کنید.';
        }

        function handleSend(text) {
            var clean = (text || '').trim();
            if (!clean) {
                return;
            }
            appendMessage('user', clean);
            inputEl.value = '';
            appendMessage('bot', buildReply(clean));
        }

        formEl.addEventListener('submit', function (e) {
            e.preventDefault();
            handleSend(inputEl.value);
        });

        promptBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                handleSend(btn.getAttribute('data-adv-prompt') || btn.textContent);
            });
        });

        try {
            var params = new URLSearchParams(window.location.search);
            var ahParam = params.get('ah');
            var carParam = params.get('car');
            if (carParam && ahParam) {
                var carObj = cars.find(function (c) { return c.id === carParam; });
                if (carObj) {
                    appendMessage('bot', 'نتیجه محاسبه‌گر شما برای ' + carObj.model + ': باتری ' + toFa(ahParam) + ' آمپر سری L3 شرکت باتری نیرومند. در صورت نیاز درباره موجودی، نصب یا گارانتی سوال بپرسید.');
                }
            }
        } catch (e) {}
    }

    document.addEventListener('DOMContentLoaded', function () {
        var data = window.niroumandData || {};
        document.querySelectorAll('[data-pb-calculator]').forEach(function (el) {
            initCalculator(el, data);
        });
        document.querySelectorAll('[data-pb-advisor]').forEach(function (el) {
            initAdvisor(el, data);
        });
    });
})();
