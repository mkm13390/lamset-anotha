(() => {
    if (window.__LamsetExperienceLoaded) return;
    window.__LamsetExperienceLoaded = true;

    const root = document.documentElement;

    const themes = {
        oman:{name:'اليوم الوطني العُماني',bg:'#ffffff',surface:'#ffffff',surface2:'#f7f7f7',text:'#00843d',muted:'#2e9a63',border:'#00843d',primary:'#c8102e',primaryText:'#ffffff'},
        dark:{name:'داكن',bg:'#000000',surface:'#0a0a0a',surface2:'#141414',text:'#ffffff',muted:'#a3a3a3',border:'#262626',primary:'#e3321f',primaryText:'#ffffff'},
        light:{name:'فاتح',bg:'#f7f3ef',surface:'#ffffff',surface2:'#f1ebe5',text:'#1c1715',muted:'#746e69',border:'#ddd4cc',primary:'#d82b1b',primaryText:'#ffffff'},
        ramadan:{name:'رمضان',bg:'#0f1f1a',surface:'#16302a',surface2:'#1d3d35',text:'#f5efe0',muted:'#c9b98a',border:'#2e5a4d',primary:'#c9a24a',primaryText:'#0f1f1a'},
        official:{name:'الرسمي الأصلي',bg:'#f8f7f5',surface:'#ffffff',surface2:'#f1efeb',text:'#1f1f1f',muted:'#74706a',border:'#e6e1da',primary:'#171717',primaryText:'#ffffff'},
        rose:{name:'وردي بودري',bg:'#fff7f9',surface:'#ffffff',surface2:'#fcecef',text:'#472f36',muted:'#8b6d76',border:'#efd9df',primary:'#b95775',primaryText:'#ffffff'},
        lavender:{name:'لافندر',bg:'#faf7ff',surface:'#ffffff',surface2:'#f1eafd',text:'#40364f',muted:'#81758e',border:'#e4d9f1',primary:'#8d6caf',primaryText:'#ffffff'},
        nude:{name:'بيج ناعم',bg:'#fbf7f1',surface:'#fffdf9',surface2:'#f2e8dc',text:'#493a31',muted:'#8a7769',border:'#e5d7c8',primary:'#9a7359',primaryText:'#ffffff'},
        berry:{name:'توتي',bg:'#fff7fa',surface:'#ffffff',surface2:'#f9e7ee',text:'#492d39',muted:'#876a76',border:'#ebd4de',primary:'#8f3657',primaryText:'#ffffff'},
        sage:{name:'سيج',bg:'#fafbf6',surface:'#ffffff',surface2:'#eef1e7',text:'#3f4539',muted:'#78806e',border:'#dde3d4',primary:'#788665',primaryText:'#ffffff'},
        peach:{name:'خوخي',bg:'#fff9f5',surface:'#ffffff',surface2:'#fcece3',text:'#503a33',muted:'#8d7268',border:'#f0d9cd',primary:'#d47e68',primaryText:'#ffffff'},
        night:{name:'ليلي فاخر',bg:'#151214',surface:'#211b1f',surface2:'#2b2328',text:'#f8eef2',muted:'#bba6af',border:'#40343b',primary:'#d791aa',primaryText:'#1b1518'},
        gold:{name:'ذهب شامبانيا',bg:'#0d0b09',surface:'#161310',surface2:'#211c16',text:'#f6efe6',muted:'#b3a797',border:'#3a3125',primary:'#d4af6a',primaryText:'#17120a'}
    };

    const currencies = {
        OMR:{rate:1,label:'ر.ع',decimals:3},
        AED:{rate:9.55,label:'د.إ',decimals:2},
        SAR:{rate:9.75,label:'ر.س',decimals:2},
        QAR:{rate:9.47,label:'ر.ق',decimals:2},
        KWD:{rate:0.80,label:'د.ك',decimals:3},
        BHD:{rate:0.98,label:'د.ب',decimals:3},
        USD:{rate:2.60,label:'USD',decimals:2}
    };

  // أولوية الاختيار: ما اختاره الزائر (داكن/فاتح/ثيم من القائمة)، ثم الثيم الافتراضي من لوحة الإدارة، ثم الداكن
  const storedTheme = localStorage.getItem('siteTheme');
  const themeAliases = {};
  // الثيم المناسباتي الذي تضبطه الإدارة يسري على الجميع ولا يُلغيه اختيار الزائر المحفوظ
  // الإدارة تحسم الثيم: العماني والداكن والفاتح تُطبَّق كما ضبطتها، والزائر لا يغيّرها
  let theme = ['oman','dark','light','gold'].includes(root.dataset.theme) ? root.dataset.theme
    : (themes[storedTheme] ? storedTheme : (themeAliases[storedTheme] || 'dark'));
  if (!themes[theme]) theme = 'dark';

    let currency = localStorage.getItem('siteCurrency') || window.StorefrontConfig?.currency || 'OMR';
    if (!currencies[currency]) currency = 'OMR';

    function applyTheme(id){
        const t = themes[id] || themes.dark;
        theme = themes[id] ? id : 'dark';
  if (theme !== 'ramadan') localStorage.setItem('siteTheme', theme); 
  root.dataset.theme = theme;
  // خطوط ثيم «ذهب شامبانيا» تُحمَّل فقط عند تفعيله حتى لا تتأثر سرعة الثيمات الأخرى
  if (theme === 'gold' && !document.getElementById('gx-fonts')) {
      const f = document.createElement('link'); f.id = 'gx-fonts'; f.rel = 'stylesheet';
      f.href = 'https://fonts.googleapis.com/css2?family=El+Messiri:wght@500;700&family=IBM+Plex+Sans+Arabic:wght@400;500;600&display=swap';
      document.head.appendChild(f);
  }
        const map = {
            '--sf-bg':t.bg,'--sf-surface':t.surface,'--sf-surface-2':t.surface2,'--sf-text':t.text,
            '--sf-muted':t.muted,'--sf-border':t.border,'--sf-primary':t.primary,'--sf-primary-text':t.primaryText
        };
        Object.entries(map).forEach(([k,v]) => root.style.setProperty(k,v));
    }


    const omrSymbol = "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 922.01 479.53\" aria-hidden=\"true\" focusable=\"false\" style=\"width:1.65em;height:.86em;fill:currentColor\"><path d=\"M409.56,478.8h-125.86c41.94-.01,83.93,0,125.86,0Z\"/><path d=\"M922.01,236.09l-59.34,95.95-333.24-.07c25.34,15.62,52.07,30.01,80.14,40.23,7.12,2.58,30.02,10.71,36.24,10.71h179.3l-56.94,96.38c-12.64.7-651.61-.33-755.19-.49-5.78,0-9.89,0-12.13,0h-.85l55.44-95.88h343.63c.12,0-26.38-33.78-38.46-50.94l-264.7-.49,56.43-95.39h173.31c-.8-61.59,16.04-121.33,49.53-172.7,31.83-48.8,63.2-75.17,125.05-58.28,41.3,11.29,78.52,39.73,107.65,70.21l-36.5,142.79c-1.77.36-12.58-12.88-16.95-17.5-37.63-39.81-102.37-90.88-160.53-66.57-14.35,6-29.47,19.14-30.02,35.91-.73,22.61,27.02,49.43,40.69,65.64l517.44.5Z\"/></svg>";
    const officialSymbols = {
        SAR: 'https://www.sama.gov.sa/ar-sa/Currency/Documents/Saudi_Riyal_Symbol-2.svg',
        AED: 'https://centralbank.ae/media/jqjnurst/dirham-logo-black-thumbnail.png?height=29&width=29'
    };
    const flags = {OMR:'🇴🇲',AED:'🇦🇪',SAR:'🇸🇦',QAR:'🇶🇦',KWD:'🇰🇼',BHD:'🇧🇭',USD:'🇺🇸'};
    // Only recognize explicit OMR amounts, never bare numbers or other currencies.
    const moneyPattern = /(?:([0-9]+(?:,[0-9]{3})*(?:\.[0-9]+)?)\s*(?:ر\.?\s*ع\.?|OMR(?![A-Za-z]))|OMR\s*([0-9]+(?:,[0-9]{3})*(?:\.[0-9]+)?))/gi;
    function formatValue(base, code=currency){
        const c = currencies[code] || currencies.OMR;
        return (base * c.rate).toFixed(c.decimals);
    }
    function renderMoney(el){
        const value = Number(el.dataset.omrPrice);
        if (!Number.isFinite(value)) return;
        const c = currencies[currency];
        const key = `${currency}:${value}:${c.rate}`;
        if (el.dataset.lxRendered === key) return;
        el.dataset.lxRendered = key;
        el.dataset.lxMoney = '1';
        el.setAttribute('aria-label', `${formatValue(value)} ${currency}`);
        const amount = document.createElement('bdi');
        amount.textContent = formatValue(value);
        const mark = document.createElement('span');
        mark.className = 'lx-currency-symbol';
        mark.setAttribute('aria-hidden','true');
        if (currency === 'OMR') {
            mark.innerHTML = omrSymbol;
        } else if (officialSymbols[currency]) {
            const fallback = document.createElement('span');
            fallback.textContent = c.label;
            const image = document.createElement('img');
            image.alt = ''; image.hidden = true;
            image.onload = () => { image.hidden = false; fallback.hidden = true; };
            image.onerror = () => { image.hidden = true; fallback.hidden = false; };
            image.src = officialSymbols[currency];
            mark.append(image, fallback);
        } else mark.textContent = c.label;
        el.replaceChildren(amount, document.createTextNode(' '), mark);
    }
    function shouldSkip(node){
        const p = node.parentElement;
        return !p || !!p.closest('script,style,textarea,input,select,option,noscript,svg,[contenteditable],[data-currency-ui],[data-currency-picker],[data-current-currency-code],[data-omr-price],[data-lx-money]');
    }
    function scan(rootNode=document.body){
        if (!rootNode) return;
        const nodes=[];
        if (rootNode.nodeType === 3) nodes.push(rootNode);
        else {
            const walker=document.createTreeWalker(rootNode,NodeFilter.SHOW_TEXT);
            let n; while((n=walker.nextNode())) nodes.push(n);
        }
        for (const node of nodes){
            if (shouldSkip(node)) continue;
            const text=node.nodeValue || '';
            const matches=[...text.matchAll(moneyPattern)];
            if (!matches.length) continue;
            const fragment=document.createDocumentFragment();
            let offset=0;
            for(const match of matches){
                fragment.append(document.createTextNode(text.slice(offset,match.index)));
                const money=document.createElement('span');
                money.dataset.omrPrice=String(Number((match[1]||match[2]).replace(/,/g,'')));
                renderMoney(money); fragment.append(money);
                offset=match.index+match[0].length;
            }
            fragment.append(document.createTextNode(text.slice(offset)));
            node.replaceWith(fragment);
        }
        if(rootNode.nodeType===1 && rootNode.matches('[data-omr-price]')) renderMoney(rootNode);
        rootNode.querySelectorAll?.('[data-omr-price]').forEach(renderMoney);
    }
    function setCurrency(code){
        currency = currencies[code] ? code : 'OMR';
        localStorage.setItem('siteCurrency',currency);
        scan();
        document.querySelectorAll('[data-current-currency],[data-current-currency-code]').forEach(el=>el.textContent=currency);
        const selected=document.querySelector(`[data-currency-select="${currency}"][data-flag]`);
        document.querySelectorAll('[data-current-currency-flag]').forEach(img=>{
            if(selected?.dataset.flag) img.src=selected.dataset.flag;
            img.alt=currency;
        });
        refreshUI();
    }

    const style = document.createElement('style');
    style.textContent = `
      .lamset-theme-btn,.sf-theme-palette,.lamset-theme-box,[data-theme-toggle]{display:none!important}
      .lx-fab{position:fixed;left:14px;bottom:86px;z-index:9997;width:52px;height:52px;border:0;border-radius:50%;background:var(--sf-primary,#171717);color:var(--sf-primary-text,#fff);box-shadow:0 9px 28px rgba(0,0,0,.22);font-size:22px;cursor:pointer}
      .lx-track{position:fixed;left:14px;bottom:148px;z-index:9996;padding:9px 12px;border-radius:999px;background:var(--sf-surface,#fff);color:var(--sf-text,#171717);border:1px solid var(--sf-border,#ddd);box-shadow:0 8px 24px rgba(0,0,0,.12);text-decoration:none;font-size:12px}
      .lx-panel{position:fixed;left:14px;bottom:150px;z-index:9998;width:min(340px,calc(100vw - 28px));background:var(--sf-surface,#fff);color:var(--sf-text,#171717);border:1px solid var(--sf-border,#ddd);border-radius:18px;padding:14px;box-shadow:0 16px 45px rgba(0,0,0,.24)}
      .lx-panel[hidden]{display:none}.lx-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;font-weight:700}.lx-close{border:0;background:transparent;color:inherit;font-size:22px;cursor:pointer}
      .lx-themes{display:grid;grid-template-columns:1fr 1fr;gap:8px}.lx-theme{border:1px solid var(--sf-border,#ddd);background:var(--sf-surface-2,#f5f5f5);color:inherit;border-radius:11px;padding:9px;cursor:pointer;text-align:right}.lx-theme.active{border:2px solid var(--sf-primary,#171717)}
      .lx-field{margin-top:12px}.lx-field label{display:block;font-size:12px;color:var(--sf-muted,#777);margin-bottom:5px}.lx-field select{width:100%;height:42px;border:1px solid var(--sf-border,#ddd);border-radius:10px;background:var(--sf-surface,#fff);color:var(--sf-text,#171717);padding:0 9px}

      .lx-theme{display:flex;align-items:center;gap:8px;min-height:44px}
      .lx-swatch{width:22px;height:22px;border-radius:50%;flex:none;background:var(--lx-swatch);box-shadow:0 0 0 1px rgba(127,127,127,.4)}
      .lx-theme-name{flex:1}.lx-theme-check{visibility:hidden;font-weight:800}.lx-theme.active .lx-theme-check{visibility:visible}
      .lx-panel{box-sizing:border-box;max-height:calc(100dvh - 180px);overflow-y:auto}
      .lx-currency-symbol{display:inline-flex;align-items:center;vertical-align:middle;line-height:1}
      .lx-currency-symbol img{width:1em;height:1em;object-fit:contain;background:#fff;border-radius:2px}
      .lx-currency-symbol [hidden]{display:none!important}
    `;
    document.head.appendChild(style);

    const fab = document.createElement('button');
    fab.type='button'; fab.className='lx-fab'; fab.textContent='🎀'; fab.setAttribute('aria-label','مظهر المتجر');

    const track = document.createElement('a');
    track.className='lx-track'; track.href='/track-order'; track.setAttribute('data-i18n-ar','📦 تتبع الطلب'); track.setAttribute('data-i18n-en','📦 Track order'); track.textContent = root.lang==='en' ? '📦 Track order' : '📦 تتبع الطلب';

    const panel = document.createElement('div');
    panel.className='lx-panel'; panel.hidden=true; panel.dataset.currencyUi='1';
    panel.innerHTML = `
      <div class="lx-head"><span>مظهر المتجر</span><button type="button" class="lx-close">×</button></div>
      <div class="lx-themes">${Object.entries(themes).map(([id,t]) => `<button type="button" class="lx-theme" data-theme-id="${id}" aria-pressed="false"><span class="lx-swatch" style="--lx-swatch:${t.primary}" aria-hidden="true"></span><span class="lx-theme-name">${t.name}</span><span class="lx-theme-check" aria-hidden="true">✓</span></button>`).join('')}</div>
      <div class="lx-field"><label>العملة</label><select data-currency-select>${Object.keys(currencies).map(c => `<option value="${c}">${flags[c]} ${c}</option>`).join('')}</select></div>`;

    document.body.appendChild(fab);
    document.body.appendChild(track);
    document.body.appendChild(panel);

    function refreshUI(){
        panel.querySelectorAll('[data-theme-id]').forEach(b => { const active = b.dataset.themeId === theme; b.classList.toggle('active', active); b.setAttribute('aria-pressed',String(active)); });
        const select = panel.querySelector('[data-currency-select]');
        if (select) select.value = currency;
    }

    fab.addEventListener('click', () => { refreshUI(); panel.hidden = !panel.hidden; });
    panel.querySelector('.lx-close').addEventListener('click', () => panel.hidden = true);
    panel.querySelectorAll('[data-theme-id]').forEach(b => b.addEventListener('click', () => { applyTheme(b.dataset.themeId); refreshUI(); }));
    panel.querySelector('[data-currency-select]').addEventListener('change', e => setCurrency(e.target.value));

    // معاينة خاصة لثيم دون تغيير الافتراضي للزبائن: ?preview-theme=gold
    const previewTheme = new URLSearchParams(location.search).get('preview-theme');
    if (previewTheme && themes[previewTheme]) { theme = previewTheme; }
    applyTheme(theme);
    setCurrency(currency);

    // Currency buttons in both the header and drawer share the same formatter.
    document.querySelectorAll('button[data-currency-select]').forEach(button => {
        button.addEventListener('click', () => setCurrency(button.dataset.currencySelect));
    });
    let scanPending=false;
    const observer = new MutationObserver(mutations => {
        const relevant=mutations.some(m=>{
            const parent=m.target.nodeType===1 ? m.target : m.target.parentElement;
            if(parent?.closest('[data-lx-money],[data-currency-ui],[data-current-currency-code],[data-current-currency]')) return false;
            return m.type==='characterData' || [...m.addedNodes].some(n=>n.nodeType===1||n.nodeType===3);
        });
        if(!relevant || scanPending) return;
        scanPending=true;
        queueMicrotask(()=>{scanPending=false;scan();});
    });
    observer.observe(document.body,{childList:true,characterData:true,subtree:true});
})();
