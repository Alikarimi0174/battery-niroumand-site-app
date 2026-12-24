(function () {
    'use strict';

    var L3_TIERS = [50, 55, 60, 66, 70, 74];
    var FA_DIGITS = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];

    function toFa(value) {
        return String(value).replace(/\d/g, function (d) {
            return FA_DIGITS[parseInt(d, 10)] || d;
        });
    }

    function normalizeText(value) {
        var faDigits = '۰۱۲۳۴۵۶۷۸۹';
        var arDigits = '٠١٢٣٤٥٦٧٨٩';
        return String(value || '')
            .replace(/[۰-۹]/g, function (d) { return String(faDigits.indexOf(d)); })
            .replace(/[٠-٩]/g, function (d) { return String(arDigits.indexOf(d)); })
            .replace(/[يى]/g, 'ی')
            .replace(/ك/g, 'ک')
            .replace(/[\u200c\u200f\u200e]/g, ' ')
            .replace(/\s+/g, ' ')
            .trim()
            .toLowerCase();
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
        var searchHint = root.querySelector('[data-calc-search-hint]');
        var selectEl = root.querySelector('[data-calc-select]');
        var toggleBtns = root.querySelectorAll('[data-calc-toggle]');
        var ahEl = root.querySelector('[data-calc-ah]');
        var titleEl = root.querySelector('[data-calc-title]');
        var specsEl = root.querySelector('[data-calc-specs]');
        var noteEl = root.querySelector('[data-calc-note]');
        var priceEl = root.querySelector('[data-calc-price]');
        var buyLink = root.querySelector('[data-calc-buy]');
        var askLink = root.querySelector('[data-calc-ask]');
        var provinceEl = root.querySelector('[data-calc-province]');
        var cityEl = root.querySelector('[data-calc-city]');
        var deliveryNote = root.querySelector('[data-calc-delivery-note]');

        var state = {
            carId: cars[0].id,
            audio: false,
            options: false,
            cold: false
        };
        var delivery = {
            province: '',
            city: ''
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

        /* Residence/delivery location is shared with the homepage finder and
           the battery finder page through sessionStorage (`nb_delivery`). */
        try {
            var savedDelivery = JSON.parse(window.sessionStorage.getItem('nb_delivery') || 'null');
            if (savedDelivery && typeof savedDelivery === 'object') {
                delivery.province = typeof savedDelivery.province === 'string' ? savedDelivery.province : '';
                delivery.city = typeof savedDelivery.city === 'string' ? savedDelivery.city : '';
            }
        } catch (e) {}
        if (provinceEl && delivery.province) {
            var hasProvince = Array.prototype.some.call(provinceEl.options, function (opt) {
                return opt.value === delivery.province;
            });
            if (!hasProvince) {
                delivery.province = '';
            }
        }
        if (provinceEl) {
            provinceEl.value = delivery.province;
        }
        if (cityEl) {
            cityEl.value = delivery.city;
        }

        function deliveryText() {
            return [delivery.province, delivery.city].filter(Boolean).join(' — ');
        }

        function saveDelivery() {
            try {
                window.sessionStorage.setItem('nb_delivery', JSON.stringify({
                    province: delivery.province,
                    city: delivery.city
                }));
            } catch (e) {}
        }

        function paintDeliveryNote() {
            if (!deliveryNote) {
                return;
            }
            var loc = deliveryText();
            deliveryNote.textContent = loc
                ? ('باتری برای تحویل در «' + loc + '» هماهنگ می‌شود.')
                : 'برای نمایش محل تحویل، استان و شهر محل سکونت را انتخاب کنید.';
        }

        if (provinceEl) {
            provinceEl.addEventListener('change', function () {
                delivery.province = provinceEl.value;
                saveDelivery();
                paintDeliveryNote();
                updateResult();
            });
        }
        if (cityEl) {
            cityEl.addEventListener('input', function () {
                delivery.city = cityEl.value.trim();
                saveDelivery();
                paintDeliveryNote();
                updateResult();
            });
        }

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
                var warranty = (live && live.warranty) ? live.warranty : (seed ? seed.warranty : 12);
                var stockText = (live && live.stock) ? live.stock : 'موجود';
                specsEl.textContent = 'خودرو: ' + car.model + ' • قطبیت: ' + car.polarity + ' • CCA: ' + toFa(cca) + ' • گارانتی: ' + toFa(warranty) + ' ماه (' + stockText + ')';
            }
            if (noteEl) {
                var extraText = bonus > 0 ? (' (با +' + toFa(bonus) + ' آمپر ضریب مصرف اضافی)') : '';
                var deliverySuffix = deliveryText() ? (' • تحویل باتری به: ' + deliveryText()) : '';
                noteEl.textContent = car.note + extraText + deliverySuffix;
            }
            if (priceEl) {
                if (live && live.price_text) {
                    priceEl.textContent = live.price_text;
                } else if (live && live.price_html) {
                    priceEl.textContent = live.price_html;
                } else if (seed) {
                    priceEl.textContent = formatNumberFa(seed.sale) + ' ریال';
                } else {
                    priceEl.textContent = 'مشاهده در فروشگاه';
                }
            }
            if (buyLink) {
                var liveInStock = !live || live.in_stock !== false;
                var livePurchasable = live && live.purchasable !== false && liveInStock && live.add_url;
                if (livePurchasable) {
                    buyLink.setAttribute('href', safeUrl(live.add_url, shopUrl));
                    buyLink.textContent = 'افزودن به سبد خرید';
                } else if (live && live.url) {
                    buyLink.setAttribute('href', safeUrl(live.url, shopUrl));
                    buyLink.textContent = liveInStock ? 'مشاهده محصول' : 'ناموجود — مشاهده محصول';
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

        function renderSelectOptions(list) {
            if (!selectEl) {
                return;
            }
            while (selectEl.firstChild) {
                selectEl.removeChild(selectEl.firstChild);
            }
            list.forEach(function (c) {
                var opt = document.createElement('option');
                opt.value = c.id;
                opt.textContent = c.brand + ' — ' + c.model;
                selectEl.appendChild(opt);
            });
        }

        function setSearchHint(message) {
            if (!searchHint) {
                return;
            }
            if (message) {
                searchHint.textContent = message;
                searchHint.hidden = false;
            } else {
                searchHint.textContent = '';
                searchHint.hidden = true;
            }
        }

        function filterSelectOptions(query) {
            if (!selectEl) {
                return;
            }
            var q = normalizeText(query);
            var currentCar = findCarById(state.carId);

            if (!q) {
                renderSelectOptions(cars);
                selectEl.value = state.carId;
                setSearchHint('');
                return;
            }

            var matches = cars.filter(function (c) {
                var haystack = normalizeText(c.brand + ' ' + c.model + ' ' + c.id);
                return haystack.indexOf(q) !== -1;
            });

            if (!matches.length) {
                var emptyOpt = document.createElement('option');
                emptyOpt.value = '';
                emptyOpt.disabled = true;
                emptyOpt.selected = true;
                emptyOpt.textContent = 'موردی یافت نشد';
                while (selectEl.firstChild) {
                    selectEl.removeChild(selectEl.firstChild);
                }
                selectEl.appendChild(emptyOpt);
                setSearchHint('موردی یافت نشد؛ نام خودرو را دقیق‌تر وارد کنید (مثلاً پژو ۲۰۶، دنا، شاهین یا پراید).');
                return;
            }

            renderSelectOptions(matches);
            setSearchHint('');

            // Keep the current car selected if it is still among the matches; otherwise pick the first match.
            var stillMatches = matches.some(function (c) { return c.id === state.carId; });
            if (stillMatches) {
                selectEl.value = state.carId;
            } else if (matches.length) {
                state.carId = matches[0].id;
                selectEl.value = state.carId;
                updateResult();
            } else if (currentCar) {
                selectEl.value = state.carId;
            }
        }

        if (searchInput) {
            searchInput.addEventListener('input', function () {
                filterSelectOptions(searchInput.value);
            });
            searchInput.addEventListener('search', function () {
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

        paintDeliveryNote();
        updateResult();
    }

    function initAdvisor(root, data) {
        var cars = Array.isArray(data.cars) ? data.cars : [];
        var catalog = Array.isArray(data.catalog) ? data.catalog : [];
        var branches = Array.isArray(data.branches) ? data.branches : [];
        var liveByAh = data.liveByAh && typeof data.liveByAh === 'object' ? data.liveByAh : {};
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

        var ADVISOR_KEYWORDS = {
            pride: ['پراید', 'صبا', '111', '131', '132'],
            tiba: ['تیبا', 'ساینا', 'کوییک'],
            peugeot_206: ['206', '207', 'رانا'],
            l90: ['تندر', 'ساندرو', 'l90', 'ال 90', 'پارس تندر'],
            peugeot_405: ['405', 'پارس', 'سمند'],
            dena: ['دنا', 'سورن'],
            shahin: ['شاهین'],
            tara: ['تارا'],
            jack_s5: ['جک', 's5', 't8', 'هایما'],
            tiggo: ['تیگو', 'اریزو', 'فونیکس'],
            mazda3: ['مزدا', 'بسترن', 'فیدلیتی', 'b30'],
            nissan_pickup: ['نیسان', 'آریسان', 'وانت']
        };

        function findSpecificCars(q) {
            var specific = [];
            cars.forEach(function (c) {
                var keys = ADVISOR_KEYWORDS[c.id] || [];
                var hit = keys.some(function (k) {
                    var nk = normalizeText(k);
                    return nk && q.indexOf(nk) !== -1;
                });
                if (hit) {
                    specific.push(c);
                }
            });
            return specific;
        }

        function findGenericCars(q) {
            // Generic brand or model words (e.g. "پژو", "ایران خودرو", "سایپا").
            var generic = [];
            cars.forEach(function (c) {
                var tokens = normalizeText(c.brand + ' ' + c.model).split(/[^a-z0-9\u0600-\u06FF]+/);
                var hit = tokens.some(function (tok) {
                    return tok.length >= 3 && q.indexOf(tok) !== -1;
                });
                if (hit) {
                    generic.push(c);
                }
            });
            return generic;
        }

        function buildCarReply(c) {
            var ah = pickL3Tier(c.baseAh);
            var seed = catalog.find(function (item) { return Number(item.ah) === ah; });
            var live = liveByAh[String(ah)] || liveByAh[ah] || null;
            var priceText = live && live.price_text
                ? live.price_text
                : (seed ? (formatNumberFa(seed.sale) + ' ریال') : '');
            var extra = seed ? (' — قیمت ' + priceText + '، CCA: ' + toFa(seed.cca) + ' و گارانتی ' + toFa(seed.warranty) + ' ماه.') : '.';
            return 'برای ' + c.model + ' باتری ' + toFa(ah) + ' آمپر سری L3 شرکت باتری نیرومند (قطبیت ' + c.polarity + ') پیشنهاد می‌شود' + extra + ' اگر سیستم صوتی یا آپشن برقی سنگین دارید، از محاسبه‌گر بالا یک پله بالاتر را انتخاب کنید.';
        }

        function buildReply(query) {
            var q = normalizeText(query);

            if (q.indexOf('آدرس') !== -1 || q.indexOf('شعب') !== -1 || q.indexOf('گنبد') !== -1 || q.indexOf('کلاله') !== -1 || q.indexOf('شعبه') !== -1) {
                var lines = branches.map(function (b) {
                    return b.title + ': ' + b.address;
                });
                return lines.length ? lines.join('\n') : 'شعب رسمی شرکت باتری نیرومند در گنبد و کلاله فعال هستند.';
            }

            var matchedCars = findSpecificCars(q);
            if (!matchedCars.length && (q.indexOf('قیمت') !== -1 || q.indexOf('گارانتی') !== -1 || q.indexOf('لیست') !== -1 || q.indexOf('l3') !== -1 || q.indexOf('موجودی') !== -1)) {
                var summary = catalog.map(function (item) {
                    var live = liveByAh[String(item.ah)] || liveByAh[item.ah] || null;
                    var priceText = live && live.price_text ? live.price_text : (formatNumberFa(item.sale) + ' ریال');
                    return toFa(item.ah) + 'Ah: ' + priceText + ' (' + toFa(item.warranty) + ' ماه گارانتی)';
                }).join(' | ');
                return 'لیست سری L3 شرکت باتری نیرومند: ' + summary;
            }
            if (!matchedCars.length) {
                matchedCars = findGenericCars(q);
            }
            if (matchedCars.length === 1) {
                return buildCarReply(matchedCars[0]);
            }
            if (matchedCars.length === 2) {
                return buildCarReply(matchedCars[0]) + '\n\n' + buildCarReply(matchedCars[1]);
            }
            if (matchedCars.length > 2) {
                var options = matchedCars.map(function (c) {
                    return c.model + ' → ' + toFa(pickL3Tier(c.baseAh)) + ' آمپر';
                }).join(' | ');
                return 'برای این برند چند مدل سری L3 داریم: ' + options + '. لطفاً مدل دقیق خودرو را بنویسید تا قیمت و گارانتی را اعلام کنم.';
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
