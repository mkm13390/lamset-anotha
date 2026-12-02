const vm=require('vm'),fs=require('fs'),assert=require('assert');
const source=fs.readFileSync(require('path').join(__dirname,'../public/js/lamset-experience.js'),'utf8');
function element(dataset={}){return {dataset,textContent:'',attrs:{},handlers:{},replaceChildren(...nodes){this.textContent=nodes.map(x=>x.textContent).join('');},append(n){this.textContent+=n.textContent;},setAttribute(k,v){this.attrs[k]=v;},addEventListener(k,f){this.handlers[k]=f;},closest(){return {removeAttribute(){}};}};}
async function run({defaults='OMR',revision='r2',saved='USD',savedRevision='r1',rates={OMR:1,USD:2.6,AED:9.55},fail=false,storageDisabled=false}={}){
 const storage={'lamset.currency':saved,'lamset.currencyRevision':savedRevision,'lamset.productView':'two'};
 const prices=[element({omrPrice:'10'}),element({omrPrice:'invalid'})],label=element(),flag=element();
 const currencies=['OMR','USD','AED'].map(c=>element({currencySelect:c,flag:c+'.svg'}));
 const modes=['grid','list','two','four'].map(c=>element({productView:c}));const grids=[element()];let observer;
 const selectors={'[data-omr-price]':prices,'[data-current-currency-code]':[label],'[data-current-currency-flag]':[flag],'[data-currency-select]':currencies,'[data-product-grid]':grids,'[data-product-view]':modes,'[data-footer-toggle]':[]};
 const context={window:{StorefrontConfig:{currency:defaults,currencyRevision:revision,ratesUrl:'/rates'},makeOmaniRialSymbol:()=>({textContent:'[OMR]'})},document:{body:{},querySelectorAll:s=>selectors[s]||[],querySelector:s=>currencies.find(b=>s===`[data-currency-select="${b.dataset.currencySelect}"]`),createTextNode:t=>({textContent:t})},localStorage:{getItem:k=>{if(storageDisabled)throw Error('disabled');return storage[k]},setItem:(k,v)=>{if(storageDisabled)throw Error('disabled');storage[k]=v}},MutationObserver:class{constructor(f){observer=f}observe(){}},fetch:async()=>{if(fail)throw Error('offline');return{ok:true,json:async()=>({base:'OMR',rates})}}};
 vm.runInNewContext(source,context);await new Promise(r=>setImmediate(r));return {prices,label,flag,currencies,modes,grids,storage,observer};
}
(async()=>{
 let t=await run();assert.equal(t.prices[0].textContent,'10.000 [OMR]');assert.equal(t.storage['lamset.currency'],'OMR');
 t.currencies[1].handlers.click();assert.equal(t.prices[0].textContent,'26.00 USD');
 t.prices[0].dataset.omrPrice='20';t.observer();assert.equal(t.prices[0].textContent,'52.00 USD');
 t.modes[3].handlers.click();assert.equal(t.grids[0].dataset.view,'four');assert.equal(t.storage['lamset.productView'],'four');
 t=await run({savedRevision:'r2'});assert.equal(t.prices[0].textContent,'26.00 USD');assert.equal(t.grids[0].dataset.view,'two');
 t=await run({defaults:'AED',revision:'r3'});assert.equal(t.prices[0].textContent,'95.50 AED');
 t=await run({defaults:'USD',fail:true});assert.equal(t.prices[0].textContent,'10.000 [OMR]');assert.equal(t.flag.alt,'OMR');
 t=await run({defaults:'USD',storageDisabled:true});assert.equal(t.prices[0].textContent,'26.00 USD');
 t=await run({defaults:'USD',rates:{OMR:1,USD:-2}});assert.equal(t.prices[0].textContent,'10.000 [OMR]');
 console.log('PASS: 8 currency/layout behavior scenarios in a Node DOM stub (not a browser).');
})().catch(e=>{console.error(e);process.exit(1)});
