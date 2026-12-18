(() => {
    const root = document.documentElement;
    const body = document.body;
    const qs = (s, scope = document) => scope.querySelector(s);
    const qsa = (s, scope = document) => [...scope.querySelectorAll(s)];
    const defaults = window.StorefrontConfig || {};

    let language = localStorage.getItem('siteLanguage') || defaults.language || 'ar';
    // الثيم المحفوظ يُقبل فقط إن كان فاتحًا أو داكنًا؛ الثيمات المناسباتية تُضبط من الإدارة فقط
    const storedTheme = localStorage.getItem('siteTheme');
    const visitorTheme = (storedTheme === 'dark' || storedTheme === 'light') ? storedTheme : null;
    let theme = (defaults.theme === 'oman' || defaults.theme === 'gold') ? defaults.theme : (visitorTheme || defaults.theme || 'dark');

    function applyTheme() {
        root.dataset.theme = theme;
        qsa('[data-theme-icon]').forEach(el => {
            el.textContent = theme === 'dark' ? '☀' : (theme === 'oman' ? '🇴🇲' : '☾');
        });
    }

    function applyLanguage() {
        root.lang = language;
        root.dir = language === 'en' ? 'ltr' : 'rtl';

        qsa('[data-i18n-ar][data-i18n-en]').forEach(el => {
            el.textContent = language === 'en' ? el.dataset.i18nEn : el.dataset.i18nAr;
        });

        qsa('[data-placeholder-ar][data-placeholder-en]').forEach(el => {
            el.placeholder = language === 'en' ? el.dataset.placeholderEn : el.dataset.placeholderAr;
        });

        qsa('[data-language-toggle]').forEach(el => {
            el.textContent = language === 'en' ? 'AR' : 'EN';
        });
    }

    function openDrawer(drawer, overlay) {
        if (!drawer || !overlay) return;
        drawer.hidden = false;
        overlay.hidden = false;
        body.classList.add('sf-lock');
    }

    function closeDrawer(drawer, overlay) {
        if (!drawer || !overlay) return;
        drawer.hidden = true;
        overlay.hidden = true;
        body.classList.remove('sf-lock');
    }

    const menu = qs('[data-mobile-menu]');
    const menuOverlay = qs('[data-mobile-menu-overlay]');
    const cart = qs('[data-mini-cart]');
    const cartOverlay = qs('[data-mini-cart-overlay]');

    qsa('[data-theme-toggle]').forEach(button => {
        button.addEventListener('click', () => {
            theme = theme === 'dark' ? 'light' : 'dark';
            localStorage.setItem('siteTheme', theme);
            applyTheme();
        });
    });

    qsa('[data-language-toggle]').forEach(button => {
        button.addEventListener('click', () => {
            language = language === 'en' ? 'ar' : 'en';
            localStorage.setItem('siteLanguage', language);
            applyLanguage();
            applyCurrency();
        });
    });

    qsa('[data-mobile-menu-open]').forEach(b => b.addEventListener('click', () => openDrawer(menu, menuOverlay)));
    qsa('[data-mobile-menu-close]').forEach(b => b.addEventListener('click', () => closeDrawer(menu, menuOverlay)));
    menuOverlay?.addEventListener('click', () => closeDrawer(menu, menuOverlay));

    qsa('[data-mini-cart-open]').forEach(b => b.addEventListener('click', () => openDrawer(cart, cartOverlay)));
    qsa('[data-mini-cart-close]').forEach(b => b.addEventListener('click', () => closeDrawer(cart, cartOverlay)));
    cartOverlay?.addEventListener('click', () => closeDrawer(cart, cartOverlay));

    qs('[data-close-announcement]')?.addEventListener('click', e => {
        e.currentTarget.closest('[data-announcement]')?.remove();
    });

    /*
    |--------------------------------------------------------------------------
    | Currency
    |--------------------------------------------------------------------------
    */

    const currencies = {
        OMR: { ar: 'ر.ع', en: 'OMR', decimals: 3, rate: 1 },
        AED: { ar: 'د.إ', en: 'AED', decimals: 2, rate: 9.55 },
        SAR: { ar: 'ر.س', en: 'SAR', decimals: 2, rate: 9.75 },
        QAR: { ar: 'ر.ق', en: 'QAR', decimals: 2, rate: 9.47 },
        KWD: { ar: 'د.ك', en: 'KWD', decimals: 3, rate: 0.80 },
        BHD: { ar: 'د.ب', en: 'BHD', decimals: 3, rate: 0.98 },
        USD: { ar: '$', en: 'USD', decimals: 2, rate: 2.60 }
    };

    const codes = Object.keys(currencies);
    const originalText = new WeakMap();

    function normalizeCode(value) {
        const text = String(value || '').toUpperCase().trim();
        return codes.find(code => text === code || text.includes(code)) || null;
    }

    function detectCurrencyFromPage() {
        const selectors = [
            '[data-current-currency-code]',
            '[data-currency-current]',
            '.currency-current',
            '#currencyCurrent',
            '[name="currency"]'
        ];

        for (const selector of selectors) {
            const el = qs(selector);
            if (!el) continue;
            const value = el.value || el.textContent || el.getAttribute('data-value') || '';
            const code = normalizeCode(value);
            if (code) return code;
        }

        return null;
    }

    let selectedCurrency =
        localStorage.getItem('siteCurrency')
        || localStorage.getItem('currency')
        || localStorage.getItem('selectedCurrency')
        || detectCurrencyFromPage()
        || defaults.currency
        || 'OMR';

    selectedCurrency = normalizeCode(selectedCurrency) || 'OMR';

    function format(value, code) {
        const meta = currencies[code] || currencies.OMR;
        return new Intl.NumberFormat('en-US', {
            minimumFractionDigits: meta.decimals,
            maximumFractionDigits: meta.decimals
        }).format(value);
    }

    function label(code) {
        const meta = currencies[code] || currencies.OMR;
        return language === 'en' ? meta.en : meta.ar;
    }

    function convert(omr) {
        return Number(omr) * Number(currencies[selectedCurrency]?.rate || 1);
    }

    const fullPricePattern =
        /(-?\s*\d+(?:,\d{3})*(?:\.\d+)?)\s*(?:ر\s*\.?\s*ع\.?|OMR|⃄)/gi;

    const numberOnlyPattern =
        /^\s*(-?\d+(?:,\d{3})*(?:\.\d+)?)\s*$/;

    const markerPattern =
        /(?:ر\s*\.?\s*ع\.?|OMR|⃄)/i;

    function excluded(node) {
        const parent = node?.parentElement;
        return !parent || !!parent.closest(
            'script,style,textarea,pre,code,' +
            '[data-no-currency],[data-current-currency-code],' +
            '[data-currency-current],[data-currency-menu],[data-omr-price],.omr-symbol'
        );
    }

    function convertWholeText(node) {
        if (!node || node.nodeType !== Node.TEXT_NODE || excluded(node)) return;

        const text = node.nodeValue || '';
        fullPricePattern.lastIndex = 0;

        if (!originalText.has(node)) {
            if (!fullPricePattern.test(text)) {
                fullPricePattern.lastIndex = 0;
                return;
            }
            originalText.set(node, text);
        }

        const source = originalText.get(node);
        fullPricePattern.lastIndex = 0;

        const replaced = source.replace(fullPricePattern, (match, raw) => {
            const omr = Number(String(raw).replace(/[\s,]/g, ''));
            if (!Number.isFinite(omr)) return match;
            return `${format(convert(omr), selectedCurrency)} ${label(selectedCurrency)}`;
        });

        if (node.nodeValue !== replaced) {
            node.nodeValue = replaced;
        }
    }

    function convertSplitText(markerNode) {
        if (!markerNode || markerNode.nodeType !== Node.TEXT_NODE || excluded(markerNode)) return;

        const markerText = markerNode.nodeValue || '';
        if (!markerPattern.test(markerText)) return;

        let amountNode = markerNode.previousSibling;
        while (amountNode && amountNode.nodeType === Node.TEXT_NODE && !(amountNode.nodeValue || '').trim()) {
            amountNode = amountNode.previousSibling;
        }

        if (!amountNode) return;

        let sourceText = '';
        if (amountNode.nodeType === Node.TEXT_NODE) {
            sourceText = amountNode.nodeValue || '';
        } else if (amountNode.nodeType === Node.ELEMENT_NODE) {
            sourceText = amountNode.textContent || '';
        } else {
            return;
        }

        if (!originalText.has(amountNode)) {
            const m = sourceText.match(numberOnlyPattern);
            if (!m) return;
            originalText.set(amountNode, m[1]);
        }

        const omr = Number(String(originalText.get(amountNode)).replace(/,/g, ''));
        if (!Number.isFinite(omr)) return;

        const newValue = format(convert(omr), selectedCurrency);

        if (amountNode.nodeType === Node.TEXT_NODE) {
            amountNode.nodeValue = newValue;
        } else {
            amountNode.textContent = newValue;
        }

        markerNode.nodeValue = ` ${label(selectedCurrency)}`;
    }

    // Keep currency-managed prices out of the legacy text scanner.
    function renderDataPrices(scope = document) {
        const prices = qsa('[data-omr-price]', scope);
        if (scope.nodeType === Node.ELEMENT_NODE && scope.matches('[data-omr-price]')) {
            prices.unshift(scope);
        }
        const symbolUrl = qs('script[data-symbol-url]')?.dataset.symbolUrl
            || '/images/omr-symbol.svg';

        prices.forEach(el => {
            const omr = Number(el.dataset.omrPrice);
            if (!Number.isFinite(omr)) return;
            const amount = format(convert(omr), selectedCurrency);

            if (selectedCurrency !== 'OMR') {
                const text = `${amount} ${label(selectedCurrency)}`;
                if (el.textContent !== text || el.querySelector('.omr-symbol')) {
                    el.textContent = text;
                }
                return;
            }

            const amountEl = el.querySelector('[data-price-amount]');
            const existingSymbol = el.querySelector('.omr-symbol');
            if (amountEl && existingSymbol) {
                if (amountEl.textContent !== amount) amountEl.textContent = amount;
                return;
            }

            const value = document.createElement('span');
            value.dataset.priceAmount = '';
            value.textContent = amount;
            const symbol = document.createElement('span');
            symbol.className = 'omr-symbol';
            symbol.setAttribute('role', 'img');
            symbol.setAttribute('aria-label', 'ريال عماني');
            symbol.style.cssText = 'display:inline-block;vertical-align:baseline;white-space:nowrap';
            const image = document.createElement('img');
            image.alt = 'ريال عماني';
            image.style.cssText = 'height:.8em;width:1.45em;object-fit:contain';
            const fallback = document.createElement('span');
            fallback.hidden = true;
            fallback.textContent = 'ر.ع';
            image.addEventListener('error', () => {
                image.hidden = true;
                fallback.hidden = false;
            });
            image.src = symbolUrl;
            symbol.append(image, fallback);
            el.replaceChildren(value, document.createTextNode(' '), symbol);
        });
    }

    function scanPrices(scope = body) {
        if (!scope) return;

        renderDataPrices(scope.nodeType === Node.ELEMENT_NODE ? scope : document);

        const walker = document.createTreeWalker(scope, NodeFilter.SHOW_TEXT);
        const nodes = [];

        while (walker.nextNode()) nodes.push(walker.currentNode);

        nodes.forEach(convertWholeText);
        nodes.forEach(convertSplitText);
    }

    function saveCurrency() {
        localStorage.setItem('siteCurrency', selectedCurrency);
        localStorage.setItem('currency', selectedCurrency);
        localStorage.setItem('selectedCurrency', selectedCurrency);
    }

    function updateCurrencyLabels() {
        qsa('[data-current-currency-code],[data-currency-current]').forEach(el => {
            if ('value' in el && ['INPUT','SELECT'].includes(el.tagName)) {
                el.value = selectedCurrency;
            } else {
                el.textContent = selectedCurrency;
            }
        });

        qsa('[data-currency-select]').forEach(el => {
            el.classList.toggle(
                'is-active',
                normalizeCode(el.dataset.currencySelect || el.value || el.textContent) === selectedCurrency
            );
        });
    }

    function applyCurrency() {
        saveCurrency();
        updateCurrencyLabels();
        scanPrices(body);
    }

    function selectCurrency(code) {
        code = normalizeCode(code);
        if (!code) return;

        selectedCurrency = code;
        applyCurrency();

        window.dispatchEvent(new CustomEvent('storefront:currency-changed', {
            detail: {
                currency: selectedCurrency,
                rate: currencies[selectedCurrency].rate
            }
        }));
    }

    /*
     * 1) النظام الجديد: data-currency-select
     * 2) النظام القديم: أي زر/رابط/خيار مكتوب عليه AED / SAR / ...
     */
    document.addEventListener('click', event => {
        const direct = event.target.closest('[data-currency-select]');

        if (direct) {
            const code = normalizeCode(
                direct.dataset.currencySelect ||
                direct.value ||
                direct.textContent
            );
            if (code) {
                setTimeout(() => selectCurrency(code), 0);
                return;
            }
        }

        const clickable = event.target.closest(
            'button,a,[role="button"],li,[data-value],[data-code]'
        );

        if (!clickable) return;

        const candidates = [
            clickable.dataset?.value,
            clickable.dataset?.code,
            clickable.getAttribute?.('value'),
            clickable.textContent
        ];

        for (const value of candidates) {
            const code = normalizeCode(value);
            if (code) {
                setTimeout(() => selectCurrency(code), 0);
                return;
            }
        }
    }, true);

    document.addEventListener('change', event => {
        const el = event.target;
        if (!el) return;

        const code = normalizeCode(
            el.value ||
            el.dataset?.currencySelect ||
            el.textContent
        );

        if (code) {
            selectCurrency(code);
        }
    }, true);

    /*
     * إذا سكربت العملة القديم غيّر فقط اسم العملة،
     * نلتقط التغيير ونعيد تحويل الأسعار تلقائيًا.
     */
    let mutationLock = false;

    const observer = new MutationObserver(mutations => {
        if (mutationLock) return;
        mutationLock = true;

        try {
            for (const mutation of mutations) {
                if (mutation.type === 'attributes' && mutation.attributeName === 'data-omr-price') {
                    renderDataPrices(mutation.target);
                }
                if (mutation.type === 'characterData') {
                    const node = mutation.target;
                    const code = normalizeCode(node.nodeValue);

                    if (code && code !== selectedCurrency) {
                        selectedCurrency = code;
                        saveCurrency();
                    }

                    convertWholeText(node);
                    convertSplitText(node);
                }

                mutation.addedNodes.forEach(node => {
                    if (node.nodeType === Node.TEXT_NODE) {
                        convertWholeText(node);
                        convertSplitText(node);
                    }

                    if (node.nodeType === Node.ELEMENT_NODE) {
                        const code = normalizeCode(node.textContent);

                        if (
                            code &&
                            node.textContent.trim().length <= 8 &&
                            code !== selectedCurrency
                        ) {
                            selectedCurrency = code;
                            saveCurrency();
                        }

                        scanPrices(node);
                    }
                });
            }
        } finally {
            mutationLock = false;
        }
    });

    observer.observe(body, {
        childList: true,
        subtree: true,
        characterData: true,
        attributes: true,
        attributeFilter: ['data-omr-price']
    });

    /*
     * دعم تغيير العملة من سكربت آخر عبر localStorage.
     */
    window.addEventListener('storage', event => {
        if (['siteCurrency','currency','selectedCurrency'].includes(event.key)) {
            const code = normalizeCode(event.newValue);
            if (code) {
                selectedCurrency = code;
                applyCurrency();
            }
        }
    });

    window.Storefront = {
        get language() { return language; },
        get theme() { return theme; },
        get currency() { return selectedCurrency; },
        selectCurrency,
        refreshCurrency() { applyCurrency(); },
        openMiniCart() { openDrawer(cart, cartOverlay); },
        closeMiniCart() { closeDrawer(cart, cartOverlay); },
        setCartCount(count) {
            qsa('[data-cart-count]').forEach(el => {
                el.textContent = String(Math.max(0, Number(count) || 0));
            });
        }
    };

    applyTheme();
    applyLanguage();
    applyCurrency();

    /*
     * إعادة تطبيق بسيطة بعد تحميل بقية سكربتات الصفحة.
     */
    setTimeout(applyCurrency, 300);
    setTimeout(applyCurrency, 1200);
})();