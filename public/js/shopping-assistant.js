(() => {
    const panel=document.getElementById('shopping-assistant'); if(!panel) return;
    const launch=document.getElementById('assistant-launch'), close=document.getElementById('assistant-close');
    const messages=document.getElementById('assistant-messages'), input=document.getElementById('assistant-input');
    const status=document.getElementById('assistant-status'), send=document.getElementById('assistant-send');
    const compare=document.getElementById('assistant-compare'),reset=document.getElementById('assistant-reset');
    let history=[], selected=new Set(), busy=false, aborter=null;
    const original=messages.firstElementChild.cloneNode(true);
    const text=(tag,value,className)=>{const el=document.createElement(tag);el.textContent=String(value??'');if(className)el.className=className;return el;};
    function safeLink(raw, internal=false){try{const url=new URL(raw,location.origin);return (url.protocol==='https:' || (url.protocol==='http:'&&url.origin===location.origin))&&(!internal||url.origin===location.origin)?url.href:null;}catch{return null;}}
    function appendMessage(value,customer=false){const el=text('p',value,'assistant-message'+(customer?' assistant-message--customer':''));messages.append(el);messages.scrollTop=messages.scrollHeight;}
    function updateSelection(){compare.textContent=`مقارنة المختار (${selected.size}/3)`;compare.disabled=busy||selected.size<2;panel.querySelectorAll('[data-compare-id]').forEach(button=>{const active=selected.has(Number(button.dataset.compareId));button.textContent=active?'إزالة من المقارنة':'إضافة للمقارنة';button.setAttribute('aria-pressed',String(active));button.disabled=busy||(!active&&selected.size>=3);});}
    function setBusy(value){busy=value;send.disabled=value;input.disabled=value;reset.disabled=value;panel.querySelectorAll('[data-assistant-prompt]').forEach(button=>button.disabled=value);updateSelection();}
    function showProduct(product){
        const card=document.createElement('article');card.className='assistant-product';
        const imageUrl=product.image&&safeLink(product.image);if(imageUrl){const img=document.createElement('img');img.src=imageUrl;img.alt='';img.loading='lazy';img.addEventListener('error',()=>img.remove());card.append(img);}
        card.append(text('h4',product.name));
        if(product.category)card.append(text('p',product.category));
        const price=Number(product.price_from);card.append(text('p',`${product.available?'من':'آخر سعر مسجل من'} ${Number.isFinite(price)?price.toFixed(3):'—'} ر.ع · ${product.available?'متاح':'غير متاح حاليًا'}`));
        if(Array.isArray(product.colors)&&product.colors.length)card.append(text('p','الألوان: '+product.colors.join('، ')));
        if(Array.isArray(product.sizes)&&product.sizes.length)card.append(text('p','المقاسات: '+product.sizes.join('، ')));
        const href=safeLink(product.url,true);if(href){const link=text('a','عرض المنتج');link.href=href;card.append(link);}
        if(Number.isSafeInteger(product.id)){const button=text('button','إضافة للمقارنة');button.type='button';button.dataset.compareId=product.id;button.addEventListener('click',()=>{if(selected.has(product.id))selected.delete(product.id);else if(selected.size<3)selected.add(product.id);updateSelection();});card.append(button);}
        messages.append(card);
    }
    async function ask(message,ids){
        if(busy||!message.trim())return;
        appendMessage(message,true);setBusy(true);status.textContent='جارٍ البحث في المتجر…';
        aborter=new AbortController();const timer=setTimeout(()=>aborter.abort(),28000);
        try{
            const payload={message,history:history.slice(-4)};if(ids)payload.compare_ids=ids;
            const response=await fetch(panel.dataset.endpoint,{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json',Accept:'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]')?.content||''},body:JSON.stringify(payload),signal:aborter.signal});
            const data=await response.json().catch(()=>({}));
            if(!response.ok){const error=response.status===429?'وصلتِ إلى حد الطلبات؛ حاولي لاحقًا.':response.status===419?'انتهت جلسة الصفحة؛ حدّثي الصفحة ثم حاولي مجددًا.':'المساعد غير متاح مؤقتًا. يمكنك متابعة البحث في المتجر.';appendMessage(error);return;}
            history.push(message);history=history.slice(-4);appendMessage(data.message);
            if(Array.isArray(data.products))data.products.slice(0,4).forEach(showProduct);
            if(Array.isArray(data.policies))data.policies.slice(0,12).forEach(policy=>{const block=document.createElement('div');block.className='assistant-policy';block.append(text('h4',policy.title),text('p',policy.text,'assistant-message'));messages.append(block);});
            const contact=data.contact_url&&safeLink(data.contact_url);if(contact){const link=text('a','التواصل مع المتجر عبر واتساب');link.href=contact;link.target='_blank';link.rel='noopener noreferrer';messages.append(link);}
        }catch(error){appendMessage(error.name==='AbortError'?'استغرق الطلب وقتًا طويلًا؛ حاولي مجددًا.':'تعذّر الاتصال؛ تحققي من الشبكة.');}
        finally{clearTimeout(timer);aborter=null;setBusy(false);status.textContent='';messages.scrollTop=messages.scrollHeight;if(!panel.hidden)input.focus();}
    }
    function hide(){panel.hidden=true;launch.hidden=false;launch.setAttribute('aria-expanded','false');launch.focus();}
    launch.addEventListener('click',()=>{panel.hidden=false;launch.hidden=true;launch.setAttribute('aria-expanded','true');input.focus();});close.addEventListener('click',hide);
    panel.addEventListener('keydown',event=>{
        if(event.key==='Escape'){event.preventDefault();hide();}
        if(event.key==='Tab'){const items=[...panel.querySelectorAll('button:not([disabled]),input:not([disabled]),a[href]')].filter(el=>el.getClientRects().length);const first=items[0],last=items[items.length-1];if(event.shiftKey&&document.activeElement===first){event.preventDefault();last.focus();}else if(!event.shiftKey&&document.activeElement===last){event.preventDefault();first.focus();}}
    });
    document.getElementById('assistant-form').addEventListener('submit',event=>{event.preventDefault();const value=input.value.trim();if(!value)return;input.value='';ask(value);});
    panel.querySelectorAll('[data-assistant-prompt]').forEach(button=>button.addEventListener('click',()=>ask(button.dataset.assistantPrompt)));
    compare.addEventListener('click',()=>ask('قارني المنتجات المختارة',Array.from(selected)));
    document.getElementById('assistant-reset').addEventListener('click',()=>{if(busy)return;history=[];selected.clear();messages.replaceChildren(original.cloneNode(true));updateSelection();input.focus();});
})();
