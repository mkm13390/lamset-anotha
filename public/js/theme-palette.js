(() => {
    const root = document.documentElement;

    const themes = [
        ['rose','🌸','وردي بودري','#b95775'],
        ['lavender','💜','لافندر','#8d6caf'],
        ['nude','🤎','بيج ناعم','#9a7359'],
        ['berry','🍓','توتي','#8f3657'],
        ['sage','🌿','سيج','#788665'],
        ['peach','🍑','خوخي','#d47e68'],
        ['night','✨','ليلي فاخر','#d791aa']
    ];

    let saved = localStorage.getItem('siteTheme');

    if (!themes.some(t => t[0] === saved)) {
        saved = saved === 'dark' ? 'night' : 'rose';
    }

    function applyTheme(id) {
        root.dataset.theme = id;
        localStorage.setItem('siteTheme', id);

        document.querySelectorAll('[data-lamset-theme]').forEach(el => {
            el.classList.toggle(
                'active',
                el.dataset.lamsetTheme === id
            );
        });
    }

    const style = document.createElement('style');
    style.textContent = `
        .lamset-theme-btn{
            position:fixed;
            left:16px;
            bottom:90px;
            z-index:9998;
            width:52px;
            height:52px;
            border:0;
            border-radius:50%;
            background:var(--sf-primary);
            color:var(--sf-primary-text);
            box-shadow:0 8px 28px rgba(0,0,0,.22);
            font-size:23px;
            cursor:pointer;
        }

        .lamset-theme-box{
            position:fixed;
            left:14px;
            bottom:152px;
            z-index:9999;
            width:min(330px,calc(100vw - 28px));
            padding:15px;
            border-radius:20px;
            background:var(--sf-surface);
            border:1px solid var(--sf-border);
            box-shadow:0 14px 45px rgba(0,0,0,.22);
            color:var(--sf-text);
        }

        .lamset-theme-box[hidden]{display:none}

        .lamset-theme-head{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:12px;
            font-weight:bold;
        }

        .lamset-theme-close{
            border:0;
            background:transparent;
            color:var(--sf-text);
            font-size:22px;
        }

        .lamset-theme-list{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:8px;
        }

        .lamset-theme-item{
            min-height:48px;
            border-radius:13px;
            border:1px solid var(--sf-border);
            background:var(--sf-surface-2);
            color:var(--sf-text);
            padding:8px 10px;
            display:flex;
            align-items:center;
            gap:8px;
            cursor:pointer;
        }

        .lamset-theme-item.active{
            border:2px solid var(--sf-primary);
        }

        .lamset-theme-color{
            width:23px;
            height:23px;
            border-radius:50%;
            flex:0 0 23px;
        }
    `;
    document.head.appendChild(style);

    const box = document.createElement('div');
    box.className = 'lamset-theme-box';
    box.hidden = true;

    box.innerHTML = `
        <div class="lamset-theme-head">
            <span>اختاري ألوان المتجر 🎀</span>
            <button class="lamset-theme-close" type="button">×</button>
        </div>

        <div class="lamset-theme-list">
            ${themes.map(t => `
                <button
                    type="button"
                    class="lamset-theme-item"
                    data-lamset-theme="${t[0]}"
                >
                    <span
                        class="lamset-theme-color"
                        style="background:${t[3]}"
                    ></span>
                    <span>${t[1]} ${t[2]}</span>
                </button>
            `).join('')}
        </div>
    `;

    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'lamset-theme-btn';
    button.textContent = '🎨';
    button.setAttribute('aria-label','ألوان المتجر');

    document.body.appendChild(button);
    document.body.appendChild(box);

    button.addEventListener('click', () => {
        box.hidden = !box.hidden;
    });

    box.querySelector('.lamset-theme-close')
        .addEventListener('click', () => box.hidden = true);

    box.querySelectorAll('[data-lamset-theme]').forEach(btn => {
        btn.addEventListener('click', () => {
            applyTheme(btn.dataset.lamsetTheme);
            box.hidden = true;
        });
    });

    applyTheme(saved);
})();


/* LAMSET THEME ICONS V1 */
(() => {
    const themes = {
        'الرسمي الأصلي': ['🖤', 'linear-gradient(135deg,#111 50%,#e21b23 50%)'],
        'وردي بودري': ['🌸', '#d99aaa'],
        'لافندر': ['💜', '#9b7bbb'],
        'بيج ناعم': ['🤎', '#c5a98b'],
        'توتي': ['🍓', '#8f3657'],
        'سيج': ['🌿', '#7d8c68'],
        'خوخي': ['🍑', '#dd8c73'],
        'ليلي فاخر': ['✨', '#29222d']
    };

    const currencies = {
        OMR: '🇴🇲',
        AED: '🇦🇪',
        SAR: '🇸🇦',
        QAR: '🇶🇦',
        BHD: '🇧🇭',
        KWD: '🇰🇼',
        USD: '🇺🇸'
    };

    function enhanceThemes() {
        document.querySelectorAll('button').forEach(btn => {
            if (btn.dataset.lamsetIconDone === '1') return;

            const original = btn.textContent.trim();

            for (const [label, data] of Object.entries(themes)) {
                if (original === label) {
                    btn.dataset.lamsetIconDone = '1';

                    btn.style.display = 'flex';
                    btn.style.alignItems = 'center';
                    btn.style.justifyContent = 'flex-start';
                    btn.style.gap = '10px';

                    btn.innerHTML = `
                        <span style="
                            width:34px;
                            height:34px;
                            border-radius:50%;
                            display:grid;
                            place-items:center;
                            flex:0 0 34px;
                            font-size:18px;
                            background:${data[1]};
                            box-shadow:0 2px 8px rgba(0,0,0,.12);
                        ">${data[0]}</span>

                        <span style="flex:1">${label}</span>
                    `;
                    break;
                }
            }
        });
    }

    function enhanceCurrencies() {
        document.querySelectorAll('select').forEach(select => {
            [...select.options].forEach(option => {
                const code = String(option.value || '').toUpperCase();

                if (!currencies[code]) return;
                if (option.dataset.flagDone === '1') return;

                option.dataset.flagDone = '1';

                const current = option.textContent
                    .replace(/^[🇴🇲🇦🇪🇸🇦🇶🇦🇧🇭🇰🇼🇺🇸]+\s*/u, '')
                    .trim();

                option.textContent = `${currencies[code]} ${current || code}`;
            });
        });
    }

    function run() {
        enhanceThemes();
        enhanceCurrencies();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', run);
    } else {
        run();
    }

    new MutationObserver(run).observe(document.documentElement, {
        childList: true,
        subtree: true
    });
})();
