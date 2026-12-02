<div class="product-view-controls" role="group">

@foreach([
'grid'=>['⌘','شبكة'],
'list'=>['☰','عمودي'],
'two'=>['▦','عمودان'],
'four'=>['▥','أربعة أعمدة']
] as $mode=>$item)

<button type="button"
class="product-view-btn"
data-view="{{ $mode }}"
aria-label="{{ $item[1] }}"
title="{{ $item[1] }}">
<span class="view-icon">{{ $item[0] }}</span>
</button>

@endforeach

</div>

<style>
.product-view-controls{display:flex;gap:6px;margin:10px 0;flex-wrap:wrap}
.product-view-controls .product-view-btn{
    border:1px solid var(--sf-border,#ddd);background:var(--sf-surface,#fff);color:var(--sf-text,#222);
    border-radius:10px;min-height:40px;min-width:40px;padding:6px 10px;cursor:pointer;
    display:flex;align-items:center;justify-content:center;font-size:16px;
}
.product-view-controls .product-view-btn.active{background:#171717;color:#fff;border-color:#171717}

[data-product-grid]{display:grid;gap:16px;grid-template-columns:repeat(4,1fr)}
[data-product-grid][data-view="grid"]{grid-template-columns:repeat(4,1fr)}
[data-product-grid][data-view="four"]{grid-template-columns:repeat(4,1fr)}
[data-product-grid][data-view="two"]{grid-template-columns:repeat(2,1fr)}
[data-product-grid][data-view="list"]{grid-template-columns:1fr}
[data-product-grid][data-view="list"] > *{display:flex;align-items:center;gap:14px;text-align:start}
@media (max-width:760px){
    [data-product-grid],
    [data-product-grid][data-view="grid"],
    [data-product-grid][data-view="four"]{grid-template-columns:repeat(2,1fr)}
}
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    function wireViewControls(controls) {
        const grid = controls.nextElementSibling && controls.nextElementSibling.hasAttribute('data-product-grid')
            ? controls.nextElementSibling
            : controls.closest('.sf-container, .section, section')?.querySelector('[data-product-grid]');

        const buttons = controls.querySelectorAll('.product-view-btn');
        if (!grid || !buttons.length) return;

        const allowed = ['grid', 'list', 'two', 'four'];
        const storageKey = 'lamsetStoreProductView';

        let selected = localStorage.getItem(storageKey) || grid.getAttribute('data-view') || 'grid';
        if (!allowed.includes(selected)) selected = 'grid';

        function apply(view) {
            grid.setAttribute('data-view', view);
            buttons.forEach(btn => btn.classList.toggle('active', btn.dataset.view === view));
            localStorage.setItem(storageKey, view);
        }

        buttons.forEach(btn => {
            btn.addEventListener('click', () => apply(btn.dataset.view));
        });

        apply(selected);
    }

    document.querySelectorAll('.product-view-controls').forEach(wireViewControls);
});
</script>
