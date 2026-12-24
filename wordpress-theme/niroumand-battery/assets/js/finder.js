/* Battery finder wizard (v2.3.0) — sequential steps, verified profiles only. */
(function () {
    'use strict';

    var data = window.niroumandFinder || {};
    var cars = Array.isArray(data.cars) ? data.cars : [];
    var live = data.liveByAh || {};

    var province = document.querySelector('[data-nb-finder="province"]');
    var city = document.querySelector('[data-nb-finder="city"]');
    var brandSel = document.querySelector('[data-nb-finder="brand"]');
    var modelSel = document.querySelector('[data-nb-finder="model"]');
    var yearSel = document.querySelector('[data-nb-finder="year"]');
    var trimInput = document.querySelector('[data-nb-finder="trim"]');
    var msg = document.getElementById('nbFinderMsg');
    var result = document.getElementById('nbFinderResult');
    var resultBody = document.getElementById('nbFinderResultBody');
    var resultLoc = document.getElementById('nbFinderLoc');
    var shopLink = document.getElementById('nbFinderShopLink');
    var resetBtn = document.getElementById('nbFinderReset');

    if (!province || !modelSel || !result) {
        return;
    }

    function fa(n) {
        return String(n).replace(/\d/g, function (d) { return '۰۱۲۳۴۵۶۷۸۹'[d]; });
    }
    function setMsg(text) {
        if (msg) msg.textContent = text || '';
    }
    function esc(s) {
        return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    function fillModels() {
        var brand = brandSel.value;
        modelSel.innerHTML = '<option value="">انتخاب مدل…</option>';
        cars.forEach(function (car) {
            if (car.brand === brand) {
                var opt = document.createElement('option');
                opt.value = car.id;
                opt.textContent = car.model;
                modelSel.appendChild(opt);
            }
        });
        modelSel.disabled = !brand;
    }

    function currentCar() {
        for (var i = 0; i < cars.length; i++) {
            if (cars[i].id === modelSel.value) return cars[i];
        }
        return null;
    }

    function showResult() {
        var car = currentCar();
        if (!car) {
            result.hidden = true;
            return;
        }
        var product = live[car.baseAh] || live[String(car.baseAh)] || null;
        var loc = [province.value, city.value.trim()].filter(Boolean).join(' — ');
        resultLoc.textContent = loc ? ('محل تحویل: ' + loc) : 'محل تحویل: هنوز انتخاب نشده است.';
        if (product && product.url) {
            resultBody.innerHTML =
                '<p class="nb-finder-rec">برای <strong>' + esc(car.brand) + ' — ' + esc(car.model) + '</strong> ظرفیت پایهٔ تأییدشده <strong>' +
                fa(car.baseAh) + ' آمپرساعت</strong> است.</p>' +
                '<ul class="nb-finder-meta">' +
                '<li>قطبیت ثبت‌شده: ' + esc(car.polarity || '—') + '</li>' +
                '<li>یادداشت فنی: ' + esc(car.note || '—') + '</li>' +
                '</ul>' +
                '<div class="nb-finder-product">' +
                '<a class="nb-finder-product-name" href="' + esc(product.url) + '">' + esc(product.name) + '</a>' +
                (product.price_text ? '<span class="nb-finder-product-price">' + esc(/ریال/.test(product.price_text) ? product.price_text : product.price_text + ' ریال') + '</span>' : '') +
                '</div>';
            shopLink.href = product.url;
        } else {
            resultBody.innerHTML =
                '<p>برای <strong>' + esc(car.brand) + ' — ' + esc(car.model) + '</strong> ظرفیت پایهٔ تأییدشده <strong>' +
                fa(car.baseAh) + ' آمپرساعت</strong> است، اما محصول متناظر در فروشگاه فعال نیست. لطفاً برای استعلام موجودی با پشتیبانی تماس بگیرید.</p>';
            shopLink.href = data.shopUrl || '/shop/';
        }
        result.hidden = false;
        result.classList.remove('is-morph-in');
        void result.offsetWidth;
        result.classList.add('is-morph-in');
        result.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function saveDelivery() {
        try {
            window.sessionStorage.setItem('nb_delivery', JSON.stringify({
                province: province.value,
                city: city.value.trim()
            }));
        } catch (e) {}
    }

    province.addEventListener('change', function () {
        city.disabled = !province.value;
        if (province.value) city.focus();
        setMsg(province.value ? '' : 'استان محل تحویل را انتخاب کنید.');
        saveDelivery();
        if (modelSel.value) showResult();
    });
    city.addEventListener('input', function () {
        var hasCity = city.value.trim() !== '';
        brandSel.disabled = !hasCity;
        if (hasCity && modelSel.options.length <= 1) {
            fillModels();
        }
        saveDelivery();
        if (modelSel.value) showResult();
    });
    brandSel.addEventListener('change', function () {
        fillModels();
        yearSel.disabled = !modelSel.value;
        if (brandSel.value) modelSel.focus();
    });
    modelSel.addEventListener('change', function () {
        yearSel.disabled = !modelSel.value;
        trimInput.disabled = !modelSel.value;
        if (modelSel.value) {
            setMsg('');
            showResult();
        } else {
            result.hidden = true;
        }
    });
    [yearSel, trimInput].forEach(function (el) {
        if (el) el.addEventListener('change', showResult);
    });

    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            result.hidden = true;
            setMsg('انتخاب‌ها را ویرایش کنید؛ نتیجه پس از انتخاب مدل به‌روزرسانی می‌شود.');
            province.focus();
        });
    }

    /* Preselect from homepage band (?car=PROFILE_ID) + saved delivery place */
    (function preselect() {
        try {
            var saved = window.sessionStorage.getItem('nb_delivery');
            if (saved) {
                var loc = JSON.parse(saved);
                if (loc.province) {
                    province.value = loc.province;
                    province.dispatchEvent(new Event('change', { bubbles: true }));
                }
                if (loc.city) {
                    city.value = loc.city;
                    city.dispatchEvent(new Event('input', { bubbles: true }));
                }
            }
            var carId = new URLSearchParams(window.location.search).get('car');
            if (!carId) return;
            var car = null;
            cars.forEach(function (c) { if (c.id === carId) car = c; });
            if (!car) return;
            brandSel.disabled = false;
            brandSel.value = car.brand;
            brandSel.dispatchEvent(new Event('change', { bubbles: true }));
            modelSel.value = car.id;
            modelSel.dispatchEvent(new Event('change', { bubbles: true }));
            setMsg('خودرو از صفحه اصلی انتخاب شده است؛ محل تحویل و سال ساخت را در صورت نیاز کامل کنید.');
        } catch (e) {}
    })();
})();
