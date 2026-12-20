<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>نقطة البيع | لمسة أنوثة</title>
    <link rel="icon" href="{{ asset('images/logo.jpeg') }}">

<style>
/* ════════════════════════════════════════════════════
   LAMSA POS — Purple Professional Design (v9)
   ════════════════════════════════════════════════════ */
*{box-sizing:border-box;margin:0;padding:0}
:root{
    --purple:#6D28D9;
    --purple2:#4F46E5;
    --purple3:#7C3AED;
    --navy:#1E1033;
    --navy2:#2D1B5E;
    --bg:#F5F3FF;
    --card:#FFFFFF;
    --text:#1A0533;
    --muted:#6B6B8D;
    --border:#DDD6FE;
    --shadow:0 1px 8px rgba(109,40,217,.07);
    --shadow-md:0 4px 18px rgba(109,40,217,.12);
    --cash:#16A34A;--cash-bg:#DCFCE7;--cash-border:#86EFAC;
    --card-pay:#2563EB;--card-bg:#DBEAFE;--card-border:#93C5FD;
    --transfer:#7C3AED;--transfer-bg:#EDE9FE;--transfer-border:#C4B5FD;
    --mixed:#EA580C;--mixed-bg:#FFEDD5;--mixed-border:#FED7AA;
}
body.dark{
    --bg:#0D0A1A;--card:#160D2A;--text:#E8E0F5;
    --muted:#9080B0;--border:#2D1B5E;
    --shadow:0 1px 8px rgba(0,0,0,.35);
    --shadow-md:0 4px 18px rgba(0,0,0,.45);
}
body{font-family:system-ui,-apple-system,'Segoe UI',Tahoma,Arial,sans-serif;background:var(--bg);color:var(--text)}
a{color:inherit;text-decoration:none}
button,input,select,textarea{font:inherit}

/* Layout */
.app{min-height:100vh;display:grid;grid-template-columns:230px 1fr}

/* Sidebar */
.side{background:var(--navy);color:#EEF2F7;padding:0;position:sticky;top:0;height:100vh;overflow-y:auto;display:flex;flex-direction:column}
.logo{padding:16px;display:flex;align-items:center;justify-content:center;border-bottom:1px solid rgba(255,255,255,.07);margin-bottom:8px;flex-shrink:0}
.logo img{width:160px;height:66px;object-fit:contain}
.nav{padding:0 10px 20px;flex:1}
.nav a{display:flex;align-items:center;gap:9px;padding:10px 11px;border-radius:8px;margin:1px 0;font-size:13px;color:rgba(238,242,247,.72);transition:background .15s,color .15s}
.nav a:hover{background:rgba(255,255,255,.07);color:#EEF2F7}
.nav a.active{background:var(--purple);color:#fff;font-weight:600}

/* Top bar */
.main{min-width:0;display:flex;flex-direction:column}
.top{height:60px;padding:0 20px;display:flex;align-items:center;justify-content:space-between;background:var(--card);border-bottom:1px solid var(--border);position:sticky;top:0;z-index:100;flex-shrink:0;box-shadow:var(--shadow)}
.top h1{font-size:17px;font-weight:800;display:flex;align-items:center;gap:10px}
.pos-wordmark{font-size:10px;letter-spacing:1.6px;text-transform:uppercase;background:var(--purple);color:#fff;border-radius:7px;padding:5px 9px;direction:ltr;font-weight:700}
.tools{display:flex;gap:7px}
.tool{
    height:38px;padding:0 12px;
    border:1.5px solid var(--border);border-radius:10px;
    background:var(--card);color:var(--text);cursor:pointer;font-size:14px;font-weight:700;
    box-shadow:0 3px 0 rgba(0,0,0,.1),0 1px 4px rgba(0,0,0,.06);
    transform:translateY(0);
    transition:transform .08s,box-shadow .08s,background .1s;
}
.tool:hover{background:var(--bg);transform:translateY(-1px);box-shadow:0 4px 0 rgba(0,0,0,.1),0 2px 8px rgba(0,0,0,.08)}
.tool:active{transform:translateY(2px)!important;box-shadow:0 1px 0 rgba(0,0,0,.08)!important}

/* Content */
.content{padding:14px 18px 60px;flex:1}

/* Notices */
.notice{padding:10px 13px;border-radius:9px;margin-bottom:12px;font-size:13px}
.notice.success{background:#D1FAE5;color:#065F46;border:1px solid #A7F3D0}
.notice.error{background:#FEE2E2;color:#991B1B;border:1px solid #FECACA}

/* Shift strip */
.shift-strip{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:9px 14px;margin-bottom:12px;border-radius:10px;border:1px solid var(--border);background:var(--card);box-shadow:var(--shadow)}
.shift-strip.open{border-color:#A7F3D0;background:#F0FDF4}
.shift-strip.closed{border-color:#FECACA;background:#FFF1F2}
body.dark .shift-strip.open{background:#0A1F14;border-color:#166534}
body.dark .shift-strip.closed{background:#1F0A0A;border-color:#991B1B}
.shift-info{display:flex;align-items:center;gap:10px;flex-wrap:wrap;font-size:12px}
.shift-badge{display:inline-flex;align-items:center;gap:5px;padding:4px 10px;border-radius:999px;font-size:11px;font-weight:700}
.shift-badge.open{background:#D1FAE5;color:#065F46}
.shift-badge.closed{background:#FEE2E2;color:#991B1B}
.shift-link{height:34px;padding:0 12px;display:inline-flex;align-items:center;border-radius:8px;background:var(--purple);color:#fff;font-size:12px;font-weight:600;transition:opacity .15s}
.shift-link:hover{opacity:.85}

/* POS lock */
.pos-lock{padding:28px;text-align:center;border:1px solid #FECACA;background:#FFF1F2;color:#991B1B;border-radius:14px;margin-bottom:16px}
body.dark .pos-lock{background:#2B1113;border-color:#7F1D1D;color:#FCA5A5}
.pos-lock h2{margin-bottom:8px;font-size:18px;font-weight:800}
.pos-lock p{font-size:13px;line-height:1.75;margin-bottom:14px}
.pos-lock a{display:inline-flex;align-items:center;height:40px;padding:0 16px;border-radius:8px;background:var(--purple);color:#fff;font-weight:700;transition:opacity .15s}
.pos-lock a:hover{opacity:.9}

/* ════ SHORTCUT BAR — 3D COLORFUL BUTTONS ════════════ */
.shortcut-bar{display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:8px;margin-bottom:14px}
.shortcut{
    display:flex;flex-direction:column;align-items:center;justify-content:center;gap:5px;
    padding:10px 5px;min-height:76px;
    border:1.5px solid var(--border);border-radius:14px;
    background:var(--card);color:var(--text);
    font-size:11px;font-weight:800;cursor:pointer;text-align:center;line-height:1.3;
    position:relative;overflow:hidden;
    box-shadow:0 5px 0 rgba(0,0,0,.14),0 2px 8px rgba(0,0,0,.07);
    transform:translateY(0);
    transition:transform .08s cubic-bezier(.4,0,.2,1),box-shadow .08s cubic-bezier(.4,0,.2,1),background .12s;
}
.shortcut::before{
    content:'';position:absolute;top:0;left:0;right:0;height:48%;
    background:linear-gradient(180deg,rgba(255,255,255,.24) 0%,transparent 100%);
    pointer-events:none;border-radius:12px 12px 0 0;
}
.shortcut:hover{transform:translateY(-2px);box-shadow:0 7px 0 rgba(0,0,0,.14),0 4px 14px rgba(0,0,0,.12)}
.shortcut:active{transform:translateY(4px)!important;box-shadow:0 1px 0 rgba(0,0,0,.1)!important}
.pos-ico{
    display:flex;align-items:center;justify-content:center;
    width:38px;height:38px;border-radius:11px;
    background:#EDE9FE;color:var(--purple);
    font-size:22px;line-height:1;
    transition:background .12s;
    box-shadow:inset 0 -2px 0 rgba(0,0,0,.14),inset 0 1px 0 rgba(255,255,255,.55);
}
body.dark .pos-ico{background:#2D1B5E;color:#A78BFA;box-shadow:inset 0 -2px 0 rgba(0,0,0,.35),inset 0 1px 0 rgba(255,255,255,.08)}
/* Individual shortcut colors */
.shortcut[data-shortcut-action="search"]{border-color:#BFDBFE}
.shortcut[data-shortcut-action="search"] .pos-ico{background:#DBEAFE;color:#1D4ED8}
.shortcut[data-shortcut-action="barcode"]{border-color:#A5B4FC}
.shortcut[data-shortcut-action="barcode"] .pos-ico{background:#E0E7FF;color:#4338CA}
.shortcut[data-shortcut-action="hold"]{border-color:#FDE68A;background:#FFFEF5}
.shortcut[data-shortcut-action="hold"] .pos-ico{background:#FEF3C7;color:#D97706}
.shortcut[data-shortcut-action="held"]{border-color:#A7F3D0;background:#F0FDF8}
.shortcut[data-shortcut-action="held"] .pos-ico{background:#D1FAE5;color:#059669}
.shortcut[data-shortcut-action="customer"]{border-color:#99F6E4}
.shortcut[data-shortcut-action="customer"] .pos-ico{background:#CCFBF1;color:#0D9488}
.shortcut[data-shortcut-action="discount"]{border-color:#FED7AA}
.shortcut[data-shortcut-action="discount"] .pos-ico{background:#FFEDD5;color:#EA580C}
.shortcut[data-shortcut-action="history"]{border-color:#DDD6FE}
.shortcut[data-shortcut-action="history"] .pos-ico{background:#EDE9FE;color:#7C3AED}
.shortcut[data-shortcut-action="print"]{border-color:#CBD5E1}
.shortcut[data-shortcut-action="print"] .pos-ico{background:#F1F5F9;color:#475569}
.shortcut[data-shortcut-action="new"]{border-color:#C4B5FD}
.shortcut[data-shortcut-action="new"] .pos-ico{background:#EDE9FE;color:var(--purple)}
.shortcut[data-shortcut-action="return"]{border-color:#FECACA}
.shortcut[data-shortcut-action="return"] .pos-ico{background:#FEE2E2;color:#DC2626}
.shortcut[data-shortcut-action="exchange"]{border-color:#BAE6FD}
.shortcut[data-shortcut-action="exchange"] .pos-ico{background:#E0F2FE;color:#0284C7}
.shortcut[data-shortcut-action="drawer"]{border-color:#D9F99D}
.shortcut[data-shortcut-action="drawer"] .pos-ico{background:#ECFCCB;color:#65A30D}
/* Complete — always purple 3D */
.shortcut[data-shortcut-action="complete"]{background:var(--purple);color:#fff;border-color:var(--purple);box-shadow:0 5px 0 rgba(79,46,120,.7),0 2px 10px rgba(109,40,217,.25)}
.shortcut[data-shortcut-action="complete"]:hover{background:var(--purple2);border-color:var(--purple2);box-shadow:0 7px 0 rgba(79,46,120,.7),0 4px 16px rgba(109,40,217,.3)}
.shortcut[data-shortcut-action="complete"]:active{box-shadow:0 1px 0 rgba(79,46,120,.6)!important}
.shortcut[data-shortcut-action="complete"] .pos-ico{background:rgba(255,255,255,.22);color:#fff;box-shadow:inset 0 -2px 0 rgba(0,0,0,.2),inset 0 1px 0 rgba(255,255,255,.3)}
/* Dark mode — reset individual light backgrounds */
body.dark .shortcut:not([data-shortcut-action="complete"]){background:var(--card);border-color:var(--border)}

/* POS grid */
.pos-grid{display:grid;grid-template-columns:minmax(0,1fr) 390px;gap:14px;align-items:start}

/* Cards */
.card{background:var(--card);border:1px solid var(--border);border-radius:14px;box-shadow:var(--shadow);overflow:hidden}
.card-head{padding:13px 16px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between}
.card-head h2{font-size:16px;font-weight:800}
.card-head p{font-size:11px;color:var(--muted);margin-top:3px}
.pos-heading-mark{font-size:11px;font-weight:500;color:var(--muted)}

/* Catalog */
.lamsa-catalog{display:flex;flex-direction:column;min-width:0;overflow:hidden}

/* Search — prominent barcode bar */
.search-wrap{padding:12px 14px;display:grid;grid-template-columns:minmax(0,1fr) 160px;gap:9px;border-bottom:1px solid var(--border);background:var(--card)}
.search-wrap input{height:48px;padding:0 16px;border:2.5px solid var(--purple);border-radius:12px;background:var(--bg);color:var(--text);outline:none;font-size:14px;font-weight:600;transition:border-color .15s,box-shadow .15s;box-shadow:0 0 0 4px rgba(109,40,217,.08)}
.search-wrap input:focus{border-color:var(--purple2);box-shadow:0 0 0 5px rgba(79,70,229,.14)}
.search-wrap input::placeholder{font-weight:400;color:var(--muted)}
.search-wrap select{height:48px;padding:0 11px;border:1.5px solid var(--border);border-radius:9px;background:var(--bg);color:var(--text);outline:none;font-size:13px;transition:border-color .15s}
.search-wrap select:focus{border-color:var(--purple)}

/* Product grid */
.products,#products{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;padding:14px;background:var(--bg);align-items:start}

/* Product card */
.product{display:flex;flex-direction:column;min-width:0;border:1.5px solid var(--border);border-radius:14px;overflow:hidden;background:var(--card);transition:box-shadow .15s,transform .15s,border-color .15s}
.product:hover{box-shadow:0 10px 28px rgba(109,40,217,.18);transform:translateY(-3px);border-color:#C4B5FD}
.product-image{width:100%;min-height:120px;max-height:300px;flex-shrink:0;background:linear-gradient(145deg,#F5F3FF 0%,#EDE9FE 100%);display:flex;align-items:center;justify-content:center;overflow:hidden;border-bottom:1px solid var(--border);position:relative}
body.dark .product-image{background:linear-gradient(145deg,#1A0F2E 0%,#2D1B5E 100%)}
.product-image img{width:100%;height:auto;max-height:300px;object-fit:contain;display:block;transition:transform .2s}
.product:hover .product-image img{transform:scale(1.05)}
.img-placeholder{display:flex;flex-direction:column;align-items:center;gap:6px;color:var(--muted)}
.img-placeholder .ico{font-size:42px;opacity:.45;line-height:1}
.img-placeholder .lbl{font-size:10px;font-weight:600;text-align:center;max-width:90%;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;opacity:.6}
.product-body{display:flex;flex-direction:column;flex:1;padding:10px;gap:5px}
.product-body h3{font-size:13px;font-weight:800;line-height:1.35;overflow-wrap:anywhere;margin:0}
.meta{font-size:11px;color:var(--muted);line-height:1.6;display:none}
.lamsa-variants{display:flex;flex-wrap:wrap;gap:4px;margin:2px 0 0}
.lamsa-variant{min-width:30px;min-height:30px;padding:4px 7px;border-radius:7px;border:1.5px solid var(--border);background:var(--bg);color:var(--text);font-size:11px;font-weight:700;cursor:pointer;transition:background .12s,border-color .12s}
.lamsa-variant:hover:not(:disabled){border-color:var(--purple);background:#EDE9FE}
.lamsa-variant.active{background:var(--purple);color:#fff;border-color:var(--purple)}
.lamsa-variant:disabled{opacity:.35;text-decoration:line-through;cursor:not-allowed}
.lamsa-stock{font-size:12px;color:var(--muted);margin:0;font-weight:700}
.lamsa-stock.is-low{color:#b45309}
.lamsa-stock.is-out{color:#c62828}
.product-row{display:flex;flex-direction:column;align-items:stretch;gap:5px;margin-top:auto;padding-top:8px;border-top:1px solid var(--border)}
.price{font-size:16px;font-weight:900;color:var(--purple);white-space:nowrap}
.add{display:block;width:100%;height:40px;border:0;border-radius:9px;background:var(--purple);color:#fff;font-size:12px;font-weight:800;cursor:pointer;transition:background .15s,transform .1s}
.add:not(:disabled):hover{background:var(--purple2)}
.add:not(:disabled):active{transform:scale(.97)}
.add:disabled{background:#BFC4CB;cursor:not-allowed;opacity:.7}
.empty{padding:40px;text-align:center;color:var(--muted);font-size:13px}

/* Checkout panel */
.cart-panel,.lamsa-checkout{position:sticky;top:76px;min-width:0;max-height:calc(100dvh - 90px);overflow-y:auto}
.lamsa-checkout>.card-head{background:var(--navy);color:#fff;border-radius:0;position:sticky;top:0;z-index:1;border-bottom:1px solid rgba(255,255,255,.1)}
.lamsa-checkout>.card-head h2{color:#fff;font-size:16px}
.lamsa-checkout>.card-head p{color:#C4B5FD}
.lamsa-checkout>.card-head .pos-heading-mark{color:#C4B5FD}
.pos-drawer-close{display:none}

/* ════ V8 CART ACTIONS — 3D MINI BUTTONS ════════════ */
.v8-cart-actions{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:6px;padding:9px 10px 7px;direction:rtl;background:var(--bg);border-bottom:1px solid var(--border)}
.v8-cart-actions button{
    display:flex;align-items:center;justify-content:center;flex-direction:column;gap:3px;
    border:1.5px solid var(--border);background:var(--card);color:var(--text);
    border-radius:11px;padding:7px 3px;min-height:56px;font-size:11px;font-weight:800;cursor:pointer;
    position:relative;overflow:hidden;
    box-shadow:0 4px 0 rgba(0,0,0,.12),0 1px 4px rgba(0,0,0,.06);
    transform:translateY(0);
    transition:transform .08s cubic-bezier(.4,0,.2,1),box-shadow .08s;
}
.v8-cart-actions button::before{
    content:'';position:absolute;top:0;left:0;right:0;height:46%;
    background:linear-gradient(180deg,rgba(255,255,255,.22) 0%,transparent 100%);
    pointer-events:none;border-radius:9px 9px 0 0;
}
.v8-cart-actions button:hover{transform:translateY(-1px);box-shadow:0 5px 0 rgba(0,0,0,.12),0 2px 8px rgba(0,0,0,.1)}
.v8-cart-actions button:active{transform:translateY(3px)!important;box-shadow:0 1px 0 rgba(0,0,0,.08)!important}
.v8-cart-actions button span{font-size:22px;line-height:1.1}
.v8-cart-actions button[data-shortcut-action="hold"]{background:#FFFEF5;border-color:#FDE68A;color:#D97706}
.v8-cart-actions button[data-shortcut-action="held"]{background:#F0FDF8;border-color:#A7F3D0;color:#059669}
.v8-cart-actions button[data-shortcut-action="return"]{background:#FFF5F5;border-color:#FECACA;color:#DC2626}
.v8-cart-actions button[data-shortcut-action="new"]{background:#F5F3FF;border-color:#C4B5FD;color:var(--purple)}
body.dark .v8-cart-actions button:not([data-shortcut-action="hold"]):not([data-shortcut-action="held"]):not([data-shortcut-action="return"]):not([data-shortcut-action="new"]){background:var(--card);border-color:var(--border)}

/* Cart items */
.cart-items{display:flex;flex-direction:column;gap:6px;padding:8px 10px;max-height:230px;overflow-y:auto;background:#F8F5FF}
body.dark .cart-items{background:#0D0A1A}
.cart-empty{text-align:center;padding:28px 15px;color:var(--muted);font-size:13px}
.cart-item{display:grid;grid-template-columns:minmax(0,1fr) auto;align-items:center;gap:8px;padding:9px 10px;border:1px solid var(--border);border-radius:11px;background:var(--card);min-height:0}
.cart-item.selected-cart-item{outline:2px solid var(--purple);outline-offset:-1px;box-shadow:0 0 0 4px rgba(109,40,217,.1)}
.cart-item h4{font-size:13px;font-weight:800;line-height:1.3;margin:0 0 2px}
.cart-item small{font-size:10px;color:var(--muted);display:block;line-height:1.3;overflow-wrap:anywhere}
.cart-item-total{font-size:13px;font-weight:900;color:var(--purple);margin-top:3px}
.ci-disc-row{display:flex;align-items:center;gap:5px;margin-top:5px}
.ci-disc{width:84px;height:28px;padding:0 7px;border:1px solid var(--border);border-radius:7px;background:var(--bg);color:var(--text);font-size:12px;outline:0;transition:border-color .12s}
.ci-disc:focus{border-color:var(--purple)}
.ci-disc-label{font-size:10px;color:var(--muted);white-space:nowrap}
.ci-disc-badge{font-size:10px;padding:2px 6px;border-radius:5px;background:rgba(109,40,217,.1);color:var(--purple);font-weight:700}
.qty{display:flex;align-items:center;gap:5px}
.qty button{width:30px;height:30px;border:1px solid var(--border);border-radius:7px;background:var(--card);color:var(--text);cursor:pointer;font-size:16px;transition:background .12s}
.qty button:hover{background:var(--bg)}
.qty span{min-width:24px;text-align:center;font-size:12px;font-weight:800}
.remove{margin-top:4px;width:100%;border:0;background:none;color:var(--purple);cursor:pointer;font-size:10px}

/* Checkout form */
.checkout-form{display:flex;flex-direction:column;gap:7px;padding:10px 11px}
.field{display:grid;gap:4px;min-width:0}
.field label{font-size:11px;color:var(--muted);font-weight:600}
.field input,.field select,.field textarea{width:100%;padding:0 10px;border:1.5px solid var(--border);border-radius:8px;background:var(--bg);color:var(--text);outline:0;transition:border-color .12s}
.field input,.field select{height:38px}
.field input:focus,.field select:focus{border-color:var(--purple)}
.field textarea{min-height:50px;max-height:70px;padding:8px 10px;resize:vertical}
.two{display:grid;grid-template-columns:1fr 1fr;gap:8px}

/* Register readonly */
.register-readonly{min-height:38px;display:flex;align-items:center;justify-content:space-between;gap:8px;padding:0 10px;border:1.5px solid var(--border);border-radius:8px;background:var(--bg);font-size:12px}

/* ════ PAYMENT METHODS — COLORFUL 3D BUTTONS ════════ */
.v8-payment-methods{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:7px;direction:rtl}
.v8-method{
    min-width:0;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:5px;
    padding:12px 4px;min-height:86px;border:2.5px solid transparent;border-radius:14px;
    color:inherit;font:inherit;font-size:12px;font-weight:800;cursor:pointer;
    position:relative;overflow:hidden;
    box-shadow:0 5px 0 rgba(0,0,0,.1),0 2px 8px rgba(0,0,0,.06);
    transform:translateY(0);
    transition:transform .08s cubic-bezier(.4,0,.2,1),box-shadow .08s,background .12s;
}
.v8-method::before{
    content:'';position:absolute;top:0;left:0;right:0;height:46%;
    background:linear-gradient(180deg,rgba(255,255,255,.28) 0%,transparent 100%);
    pointer-events:none;border-radius:12px 12px 0 0;
}
.v8-method:hover{transform:translateY(-2px);box-shadow:0 7px 0 rgba(0,0,0,.1),0 4px 12px rgba(0,0,0,.1)}
.v8-method:active{transform:translateY(4px)!important;box-shadow:0 1px 0 rgba(0,0,0,.08)!important}
.v8-method-icon{display:flex;align-items:center;justify-content:center;line-height:1}
.v8-method-icon svg{width:34px;height:34px;transition:transform .12s}
/* Cash — green */
.v8-method[data-method="cash"]{background:var(--cash-bg);border-color:var(--cash-border);color:var(--cash)}
.v8-method[data-method="cash"][aria-pressed="true"]{background:var(--cash);border-color:var(--cash);color:#fff;box-shadow:0 6px 16px rgba(22,163,74,.35)}
/* Card — blue */
.v8-method[data-method="card"]{background:var(--card-bg);border-color:var(--card-border);color:var(--card-pay)}
.v8-method[data-method="card"][aria-pressed="true"]{background:var(--card-pay);border-color:var(--card-pay);color:#fff;box-shadow:0 6px 16px rgba(37,99,235,.35)}
/* Transfer — purple */
.v8-method[data-method="transfer"]{background:var(--transfer-bg);border-color:var(--transfer-border);color:var(--transfer)}
.v8-method[data-method="transfer"][aria-pressed="true"]{background:var(--transfer);border-color:var(--transfer);color:#fff;box-shadow:0 6px 16px rgba(124,58,237,.35)}
/* Mixed — orange */
.v8-method[data-method="mixed"]{background:var(--mixed-bg);border-color:var(--mixed-border);color:var(--mixed)}
.v8-method[data-method="mixed"][aria-pressed="true"]{background:var(--mixed);border-color:var(--mixed);color:#fff;box-shadow:0 6px 16px rgba(234,88,12,.35)}

.v8-native-method-field{position:absolute!important;width:1px!important;height:1px!important;padding:0!important;margin:-1px!important;overflow:hidden!important;clip:rect(0,0,0,0)!important;white-space:nowrap!important;border:0!important}

/* Payment box */
.payment-box{border:1px solid var(--border);border-radius:11px;padding:10px;background:var(--bg);display:grid;gap:9px}
.payment-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:9px}
.payment-grid.three{grid-template-columns:repeat(3,minmax(0,1fr))}
.small-help{color:var(--muted);font-size:12px;line-height:1.6}
.change-box{padding:9px 12px;border-radius:10px;border:1px dashed var(--border);display:flex;justify-content:space-between;align-items:center;font-weight:700}
.terminal-note{font-size:11px;padding:7px 9px;border:1px dashed var(--border);border-radius:9px;color:var(--muted)}
.action-panel{border:1px solid var(--border);border-radius:12px;padding:11px;background:var(--bg);display:grid;gap:9px}

/* ════ V8 TOTALS — ALWAYS VISIBLE, LARGE NUMBERS ════ */
.v8-totals{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:9px;direction:rtl;margin:4px 0}
.v8-total-card{min-width:0;padding:14px 12px;border-radius:14px;border:1.5px solid;display:flex;flex-direction:column;gap:7px}
.v8-total-card>span{font-size:11px;font-weight:700}
.v8-total-card strong{display:block;white-space:nowrap;direction:ltr;text-align:right;font-size:clamp(22px,4.5vw,30px);line-height:1.15;font-weight:900;font-variant-numeric:tabular-nums}
.v8-total-card small{font-size:11px;font-weight:700}
.v8-order{grid-column:1/-1;background:var(--navy);border-color:var(--navy);color:#fff}
.v8-order strong{font-size:clamp(32px,7vw,42px);color:#A78BFA}
.v8-paid{background:#ECFDF5;border-color:#A7F3D0;color:#065F46}
.v8-balance{background:#FFF7ED;border-color:#FED7AA;color:#9A3412}
.v8-balance.v8-change{background:#EFF6FF;border-color:#BFDBFE;color:#1D4ED8}
body.dark .v8-paid{background:#0A1F14;border-color:#166534;color:#6EE7B7}
body.dark .v8-balance{background:#1F0A00;border-color:#9A3412;color:#FED7AA}

/* Summary */
.summary{border-top:1px solid var(--border);padding-top:8px;margin-top:4px}
.line{display:flex;justify-content:space-between;padding:5px 0;color:var(--muted);font-size:12px}
.line strong{color:var(--text)}
.line.total{border-top:2px solid var(--border);margin-top:5px;padding-top:10px;font-size:14px;font-weight:800}
.line.total strong{color:var(--purple);font-size:17px}
.line.disc-line{color:var(--purple)}

/* ════ PAY BUTTON — BIG GREEN 3D ════════════════════ */
.pay{
    width:100%;height:60px;border:0;border-radius:14px;
    background:linear-gradient(180deg,#22C55E 0%,#16A34A 50%,#15803D 100%);
    color:#fff;cursor:pointer;font-size:17px;font-weight:900;margin-top:7px;letter-spacing:.5px;
    position:relative;overflow:hidden;
    box-shadow:0 7px 0 #14532D,0 10px 24px rgba(22,163,74,.35);
    transform:translateY(0);
    transition:transform .08s cubic-bezier(.4,0,.2,1),box-shadow .08s,filter .1s;
}
.pay::before{
    content:'';position:absolute;top:0;left:0;right:0;height:50%;
    background:linear-gradient(180deg,rgba(255,255,255,.26) 0%,transparent 100%);
    pointer-events:none;border-radius:13px 13px 0 0;
}
.pay:not(:disabled):hover{transform:translateY(-2px);box-shadow:0 9px 0 #14532D,0 14px 28px rgba(22,163,74,.4)}
.pay:not(:disabled):active{transform:translateY(5px)!important;box-shadow:0 2px 0 #14532D,0 4px 10px rgba(22,163,74,.2)!important}
.pay:disabled{opacity:.4;cursor:not-allowed;box-shadow:none}

/* Recent sales */
.recent{margin-top:14px}
.table-wrap{overflow-x:auto}
table{width:100%;border-collapse:collapse;white-space:nowrap}
th,td{text-align:start;padding:11px 13px;border-bottom:1px solid var(--border);font-size:12px;vertical-align:top}
th{background:var(--bg);color:var(--muted);font-weight:600}
tr:last-child td{border-bottom:0}

/* Modals */
.modal-backdrop{position:fixed;inset:0;z-index:9998;background:rgba(0,0,0,.55);backdrop-filter:blur(2px);display:none;align-items:center;justify-content:center;padding:16px}
.modal-backdrop.show{display:flex}
.pos-modal{width:min(720px,100%);max-height:88vh;overflow-y:auto;background:var(--card);border:1px solid var(--border);border-radius:16px;box-shadow:0 20px 60px rgba(0,0,0,.2);padding:16px}
.modal-head{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:12px}
.modal-head h3{margin:0;font-size:16px;font-weight:800}
.modal-close{border:1px solid var(--border);background:var(--bg);color:var(--text);border-radius:9px;padding:6px 11px;cursor:pointer}
.modal-list{display:grid;gap:7px}
.modal-item{border:1px solid var(--border);border-radius:11px;padding:10px;display:flex;gap:10px;justify-content:space-between;align-items:center}
.modal-item button{border:0;border-radius:8px;padding:7px 12px;cursor:pointer;background:var(--purple);color:#fff;font-weight:700;font:inherit}
.toolbar-mini{display:flex;gap:7px;flex-wrap:wrap}
.toolbar-mini button{border:1px solid var(--border);background:var(--bg);color:var(--text);border-radius:9px;padding:7px 11px;cursor:pointer;font:inherit}

/* Toast */
.toast-pos{position:fixed;z-index:10000;left:18px;bottom:18px;min-width:220px;max-width:400px;background:var(--navy);color:#fff;border-radius:11px;padding:11px 14px;display:none;box-shadow:0 14px 40px rgba(0,0,0,.2);font-size:13px}
.toast-pos.show{display:block}

/* Mobile cart dock */
#lamSaCartDock{display:none}

/* Responsive */
@media(min-width:1440px){
    .pos-grid{grid-template-columns:minmax(0,1fr) 420px}
    .products,#products{grid-template-columns:repeat(4,minmax(0,1fr))}
}
@media(min-width:1800px){.products,#products{grid-template-columns:repeat(5,minmax(0,1fr))}}
@media(max-width:1150px){.products,#products{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:950px){
    .app{grid-template-columns:1fr}.side{display:none}
    .pos-grid{grid-template-columns:1fr}
    .cart-panel,.lamsa-checkout{position:static;max-height:none}
}
@media(max-width:767px){
    .app{display:block}.side{display:none}
    .top{height:50px;padding:0 12px}
    .content{padding:8px 10px 90px}
    .shift-strip{flex-direction:row;min-height:40px;flex-wrap:nowrap}
    .shift-info .muted{display:none}
    .shortcut-bar{display:none}
    .products,#products{grid-template-columns:repeat(2,minmax(0,1fr));gap:8px;padding:10px}
    .product-image{min-height:100px;max-height:220px}
    #lamSaCartDock{position:fixed;bottom:calc(9px + env(safe-area-inset-bottom));left:10px;right:10px;z-index:9997;display:flex;align-items:center;justify-content:space-between;gap:12px;background:var(--navy);color:#fff;border:1px solid #3A2060;border-radius:13px;padding:10px 14px;min-height:52px;box-shadow:0 8px 28px rgba(0,0,0,.3);font-size:13px;font-weight:800;cursor:pointer}
    .pos-dock-title{display:flex;flex-direction:column;align-items:flex-start;gap:2px}
    .pos-dock-title small{font-size:10px;color:#C4B5FD;font-weight:500}
    .lamsa-checkout{position:fixed!important;top:0!important;right:0!important;bottom:0!important;left:auto!important;width:min(440px,100vw)!important;max-width:none!important;max-height:100dvh!important;z-index:10000!important;overflow-y:auto!important;visibility:hidden!important;transform:translateX(105%)!important;transition:transform .23s ease,visibility .23s ease!important;border-radius:16px 0 0 16px!important;box-shadow:-12px 0 40px rgba(0,0,0,.25)!important}
    body.lamsa-cart-open{overflow:hidden}
    body.lamsa-cart-open::before{content:'';position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,.55)}
    body.lamsa-cart-open .lamsa-checkout{visibility:visible!important;transform:translateX(0)!important}
    .pos-drawer-close{display:block;position:sticky;top:0;z-index:2;width:100%;padding:12px;border:0;background:#1E1033;color:#fff;font-weight:800;text-align:right;cursor:pointer}
    .v8-payment-methods{grid-template-columns:repeat(2,minmax(0,1fr))}
    .payment-grid.three{grid-template-columns:repeat(2,minmax(0,1fr))}
}
@media(prefers-reduced-motion:reduce){.lamsa-checkout{transition:none!important}}
@media(max-width:600px){
    .two{grid-template-columns:1fr}
    .v8-totals{grid-template-columns:1fr}
    .v8-order{grid-column:auto}
}

/* ════ THEME-MODERN — ذهبي داكن ════════════════════ */
body.theme-modern{
    --purple:#C8A456;--purple2:#B8942E;--purple3:#D4AF5A;
    --navy:#1A2535;--navy2:#243448;
    --bg:#F4F5F6;--card:#FFF;--text:#1A2535;--muted:#7c8792;--border:#e5e9ed;
    --shadow:0 2px 10px rgba(20,30,45,.06);--shadow-md:0 6px 20px rgba(20,30,45,.1);
    background:var(--bg);
}
body.theme-modern.dark{--bg:#10161e;--card:#19222c;--text:#eef2f6;--muted:#a1adb9;--border:#303d4a}
body.theme-modern .side{background:#111d2a}
body.theme-modern .nav a.active{background:var(--purple);color:#fff}
body.theme-modern .pos-wordmark{background:var(--navy);color:#fff}
body.theme-modern .shift-link{background:var(--navy)}
body.theme-modern .shortcut:hover{background:#FFF8E8;border-color:var(--purple)}
body.theme-modern .pos-ico{background:#FFF3D0;color:var(--purple)}
body.theme-modern .shortcut[data-shortcut-action="complete"]{background:var(--navy);color:#fff;border-color:var(--navy)}
body.theme-modern .shortcut[data-shortcut-action="complete"] .pos-ico{background:rgba(255,255,255,.15);color:#fff}
body.theme-modern .lamsa-checkout>.card-head{background:var(--navy)}
body.theme-modern .product-image{background:linear-gradient(145deg,#f8f4e8 0%,#f0e9d2 100%)}
body.theme-modern .price{color:var(--purple)}
body.theme-modern .add{background:var(--navy)}
body.theme-modern .add:not(:disabled):hover{background:var(--purple)}
body.theme-modern .lamsa-variant.active{background:var(--navy);border-color:var(--navy)}
body.theme-modern .cart-item-total{color:var(--purple)}
body.theme-modern .remove{color:var(--purple)}
body.theme-modern .v8-order{background:var(--navy);border-color:var(--navy)}
body.theme-modern .line.total strong{color:var(--navy)}
body.theme-modern .modal-item button{background:var(--navy)}
body.theme-modern .toast-pos{background:var(--navy)}
body.theme-modern #lamSaCartDock{background:var(--navy);border-color:#2c3e50}
body.theme-modern .pos-drawer-close{background:var(--navy);color:#fff}
/* Payment buttons — golden theme */
body.theme-modern .v8-method[data-method="cash"][aria-pressed="true"],body.theme-modern .v8-method[data-method="card"][aria-pressed="true"],body.theme-modern .v8-method[data-method="transfer"][aria-pressed="true"],body.theme-modern .v8-method[data-method="mixed"][aria-pressed="true"]{box-shadow:0 6px 16px rgba(26,37,53,.2)}
body.theme-modern .pay{background:linear-gradient(135deg,#16A34A 0%,#15803D 100%)}

/* ════ THEME-VIVID — ألوان حية مشرقة ════════════════ */
body.theme-vivid{
    --purple:#4338CA;--purple2:#3730A3;--purple3:#6366F1;
    --navy:#0F172A;--navy2:#1E293B;
    --bg:#F0F9FF;--card:#FFF;--text:#0F172A;--muted:#64748B;--border:#BAE6FD;
    --shadow:0 2px 10px rgba(15,23,42,.06);
    background:var(--bg);
}
body.theme-vivid .side{background:#0F172A}
body.theme-vivid .nav a.active{background:#4338CA;box-shadow:0 6px 16px rgba(67,56,202,.35)}
body.theme-vivid .pos-wordmark{background:#4338CA}
body.theme-vivid .shift-link{background:#4338CA}
body.theme-vivid .shortcut:hover{background:#EEF2FF;border-color:#4338CA}
body.theme-vivid .pos-ico{background:#E0E7FF;color:#4338CA}
body.theme-vivid .shortcut[data-shortcut-action="complete"]{background:#4338CA;border-color:#4338CA}
body.theme-vivid .shortcut[data-shortcut-action="complete"] .pos-ico{background:rgba(255,255,255,.18);color:#fff}
body.theme-vivid .lamsa-checkout>.card-head{background:#0F172A}
body.theme-vivid .product-image{background:linear-gradient(145deg,#EFF6FF 0%,#DBEAFE 100%)}
body.theme-vivid .product:hover{border-color:#93C5FD;box-shadow:0 10px 28px rgba(37,99,235,.18)}
body.theme-vivid .price{color:#4338CA}
body.theme-vivid .add{background:#4338CA}
body.theme-vivid .add:not(:disabled):hover{background:#3730A3}
body.theme-vivid .lamsa-variant.active{background:#4338CA;border-color:#4338CA}
body.theme-vivid .cart-items{background:#EFF6FF}
body.theme-vivid .cart-item.selected-cart-item{outline-color:#4338CA;box-shadow:0 0 0 4px rgba(67,56,202,.1)}
body.theme-vivid .cart-item-total{color:#4338CA}
body.theme-vivid .remove{color:#4338CA}
body.theme-vivid .v8-order{background:#0F172A;border-color:#0F172A}
body.theme-vivid .v8-order strong{color:#A5B4FC}
body.theme-vivid .line.total strong{color:#4338CA}
body.theme-vivid .modal-item button{background:#4338CA}
body.theme-vivid .toast-pos{background:#0F172A}
body.theme-vivid #lamSaCartDock{background:#0F172A;border-color:#1E293B}
body.theme-vivid .pos-drawer-close{background:#0F172A;color:#fff}
body.theme-vivid .pay{background:linear-gradient(135deg,#16A34A 0%,#15803D 100%)}

/* ════ أزرار الإضافة السريعة (منتج / مخزون) ═════════ */
.pos-quick-btn{
    height:34px;padding:0 11px;
    border:1.5px solid var(--border);border-radius:9px;
    background:var(--card);color:var(--text);cursor:pointer;
    font-size:11px;font-weight:800;
    display:inline-flex;align-items:center;gap:5px;white-space:nowrap;
    box-shadow:0 3px 0 rgba(0,0,0,.1),0 1px 4px rgba(0,0,0,.05);
    transform:translateY(0);
    transition:transform .08s,box-shadow .08s;
}
.pos-quick-btn:hover{transform:translateY(-1px);box-shadow:0 4px 0 rgba(0,0,0,.1),0 2px 8px rgba(0,0,0,.08)}
.pos-quick-btn:active{transform:translateY(2px)!important;box-shadow:0 1px 0 rgba(0,0,0,.08)!important}
.pos-quick-btn--product{background:#EDE9FE;border-color:#C4B5FD;color:var(--purple)}
.pos-quick-btn--restock{background:#DCFCE7;border-color:#86EFAC;color:#166534}
.card-head-row{display:flex;align-items:center;justify-content:space-between;gap:8px;flex-wrap:wrap}
.card-head-actions{display:flex;gap:6px;flex-wrap:wrap}

/* Quick modals */
.qm-grid{display:grid;gap:11px}
.qm-search-results{max-height:190px;overflow-y:auto;display:grid;gap:5px;margin-top:4px}
.qm-selected{padding:9px 12px;background:var(--bg);border:1.5px solid var(--border);border-radius:10px;display:none}
.qm-selected h4{font-size:13px;font-weight:800;margin:0 0 3px}
.qm-selected small{font-size:11px;color:var(--muted)}
.btn-submit-green{
    width:100%;height:50px;border:0;border-radius:12px;
    background:linear-gradient(180deg,#22C55E 0%,#16A34A 60%,#15803D 100%);
    color:#fff;cursor:pointer;font-size:14px;font-weight:900;
    box-shadow:0 5px 0 #14532D,0 8px 18px rgba(22,163,74,.3);
    transform:translateY(0);transition:transform .08s,box-shadow .08s;
}
.btn-submit-green:not(:disabled):hover{transform:translateY(-2px);box-shadow:0 7px 0 #14532D,0 10px 22px rgba(22,163,74,.35)}
.btn-submit-green:not(:disabled):active{transform:translateY(4px)!important;box-shadow:0 1px 0 #14532D!important}
.btn-submit-green:disabled{opacity:.4;cursor:not-allowed;box-shadow:none}
.form-error{color:#DC2626;font-size:12px;font-weight:600;padding:6px 0;display:none}

/* ════ مودال الدفع البنكي ══════════════════════════ */
#cardPayModal .pos-modal{max-width:480px;width:min(480px,96vw)}
.cpay-header{text-align:center;padding:4px 0 12px}
.cpay-header .cpay-amount{font-size:2rem;font-weight:900;color:var(--purple);direction:ltr}
.cpay-header .cpay-label{font-size:.8rem;color:var(--muted);margin-top:2px}
.cpay-tabs{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:14px}
.cpay-tab{
    display:flex;flex-direction:column;align-items:center;gap:5px;
    padding:12px 8px;border:2.5px solid var(--border);border-radius:14px;
    background:var(--card);cursor:pointer;transition:all .12s;
    font-size:12px;font-weight:700;color:var(--muted);
    position:relative;overflow:hidden;
}
.cpay-tab::before{
    content:'';position:absolute;top:0;left:0;right:0;height:46%;
    background:linear-gradient(180deg,rgba(255,255,255,.22) 0%,transparent 100%);
    pointer-events:none;border-radius:12px 12px 0 0;
}
.cpay-tab:hover{transform:translateY(-2px);border-color:var(--purple);color:var(--text)}
.cpay-tab.active{border-color:var(--purple);background:var(--purple-50,#F5F3FF);color:var(--purple)}
.cpay-tab-icon{font-size:28px;line-height:1}
.cpay-pane{display:none}
.cpay-pane.active{display:block}
.cpay-qr-wrap{display:flex;flex-direction:column;align-items:center;gap:10px;padding:16px 0 8px}
#cpay-qr-canvas{background:#fff;border-radius:12px;padding:10px;border:2px solid var(--border)}
.cpay-qr-status{
    display:flex;align-items:center;gap:7px;font-size:13px;font-weight:700;
    padding:7px 14px;border-radius:30px;background:#EFF6FF;color:#1D4ED8;
}
.cpay-qr-status.paid{background:#DCFCE7;color:#15803D}
.cpay-qr-status.failed{background:#FEE2E2;color:#DC2626}
.cpay-qr-timer{font-size:11px;color:var(--muted);direction:ltr}
.cpay-qr-btn{
    width:100%;height:46px;border:0;border-radius:12px;cursor:pointer;
    background:linear-gradient(135deg,#2563EB,#1D4ED8);color:#fff;
    font-size:14px;font-weight:800;
    box-shadow:0 5px 0 #1e3a8a,0 6px 16px rgba(37,99,235,.3);
    transition:transform .08s,box-shadow .08s;
}
.cpay-qr-btn:hover:not(:disabled){transform:translateY(-2px);box-shadow:0 7px 0 #1e3a8a}
.cpay-qr-btn:active:not(:disabled){transform:translateY(4px)!important;box-shadow:0 1px 0 #1e3a8a!important}
.cpay-qr-btn:disabled{opacity:.45;cursor:not-allowed;box-shadow:none}
.cpay-link{font-size:11px;color:var(--muted);text-align:center;margin-top:4px}
.cpay-link a{color:var(--purple);text-decoration:none}
.cpay-manual-box{background:var(--bg);border:1.5px solid var(--border);border-radius:14px;padding:16px;margin-bottom:12px}
.cpay-manual-box .cpay-instr{font-size:13px;font-weight:700;margin-bottom:10px;text-align:center}
.cpay-manual-box .cpay-amount-badge{
    display:inline-block;background:var(--purple);color:#fff;
    padding:4px 14px;border-radius:30px;font-size:1.1rem;font-weight:900;direction:ltr;margin-bottom:10px;
}
.cpay-manual-box .field{margin-bottom:10px}
.cpay-manual-box .field label{font-size:12px;font-weight:700;color:var(--muted);display:block;margin-bottom:4px}
.cpay-manual-box .field input,.cpay-manual-box .field select{
    width:100%;height:40px;border:1.5px solid var(--border);border-radius:9px;
    padding:0 10px;font-size:14px;font-weight:700;background:var(--card);color:var(--text);
}
.cpay-approve-btn{
    width:100%;height:50px;border:0;border-radius:12px;cursor:pointer;
    background:linear-gradient(180deg,#16A34A 0%,#15803D 100%);color:#fff;
    font-size:14px;font-weight:900;
    box-shadow:0 5px 0 #14532D,0 6px 16px rgba(22,163,74,.3);
    transition:transform .08s,box-shadow .08s;
}
.cpay-approve-btn:hover:not(:disabled){transform:translateY(-2px);box-shadow:0 7px 0 #14532D}
.cpay-approve-btn:active:not(:disabled){transform:translateY(4px)!important;box-shadow:0 1px 0 #14532D!important}
.cpay-approve-btn:disabled{opacity:.45;cursor:not-allowed;box-shadow:none}
.cpay-err{color:#DC2626;font-size:12px;font-weight:600;padding:4px 0;display:none;text-align:center}

/* ════ لوحة تخصيص الألوان ════════════════════════════ */
#color-panel-btn{position:relative}
.color-panel{
    position:fixed;top:65px;left:16px;z-index:9990;
    width:260px;background:var(--card);border:1px solid var(--border);
    border-radius:16px;box-shadow:0 12px 40px rgba(0,0,0,.18);
    padding:16px;display:none;flex-direction:column;gap:12px;
    direction:rtl;
}
.color-panel.show{display:flex}
.color-panel-title{
    font-size:14px;font-weight:800;color:var(--text);
    display:flex;align-items:center;justify-content:space-between;
    padding-bottom:10px;border-bottom:1px solid var(--border);
}
.color-panel-title button{
    border:0;background:none;cursor:pointer;font-size:18px;color:var(--muted);
}
.color-row{display:flex;align-items:center;justify-content:space-between;gap:8px}
.color-row label{font-size:12px;font-weight:600;color:var(--muted);flex:1}
.color-row input[type=color]{
    width:40px;height:30px;border:2px solid var(--border);
    border-radius:8px;cursor:pointer;padding:2px;background:var(--bg);
}
.color-presets{display:flex;gap:6px;flex-wrap:wrap;padding-top:4px}
.color-preset{
    width:28px;height:28px;border-radius:8px;cursor:pointer;border:2px solid transparent;
    transition:transform .12s,border-color .12s;flex-shrink:0;
}
.color-preset:hover{transform:scale(1.15);border-color:var(--text)}
.color-panel-actions{display:flex;gap:8px;padding-top:4px}
.color-panel-actions button{
    flex:1;height:34px;border-radius:8px;border:0;cursor:pointer;
    font-size:12px;font-weight:700;
}
.btn-reset{background:var(--bg);color:var(--muted);border:1px solid var(--border)!important}
.btn-apply{background:var(--purple);color:#fff}
.sale-details{margin:-4px 0 10px;padding:10px 12px;border:1px dashed #cbd5e1;border-radius:12px;background:rgba(148,163,184,.08)}
.sale-item-line{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:8px 0;border-bottom:1px solid rgba(148,163,184,.25)}
.sale-item-line:last-child{border-bottom:0}
.sale-row .toolbar-mini button{min-height:40px}
.shortcut[data-shortcut-action="held"],[data-shortcut-action="held"]{position:relative}
.held-badge{position:absolute;top:-6px;inset-inline-start:-6px;min-width:22px;height:22px;padding:0 6px;border-radius:999px;background:#e11d48;color:#fff;font-size:12px;font-weight:800;line-height:1;display:none;align-items:center;justify-content:center;box-shadow:0 2px 6px rgba(0,0,0,.3);pointer-events:none}

/* ═══════════════════════════════════════════════════════
   أشكال نقطة البيع الثلاثة
   1) الشكل الحالي (vivid) — ثابت وهو الافتراضي
   2) احترافي داكن (theme-pro): سلة يمين + منتجات قائمة أفقية
   3) لمس كبير (theme-touch): أزرار وأيقونات كبيرة، منتجات عمودان
   ═══════════════════════════════════════════════════════ */

/* ---------- 2) احترافي داكن ---------- */
body.theme-vivid.theme-pro{
    --purple:#10B981;--purple2:#059669;--purple3:#34D399;
    --navy:#0B1220;--navy2:#111827;
    --bg:#0F172A;--card:#1E293B;--text:#E2E8F0;--muted:#94A3B8;--border:#334155;
    --shadow:0 2px 12px rgba(0,0,0,.35);
    background:#0F172A;color:#E2E8F0;
}
body.theme-pro .side{display:none}
body.theme-pro .app{grid-template-columns:1fr}
body.theme-pro .top{background:#0B1220;border-bottom:1px solid #1F2937;color:#E2E8F0}
body.theme-pro .tool{background:#1E293B;color:#E2E8F0;border-color:#334155}
body.theme-pro .pos-wordmark,body.theme-pro .shift-link{background:#059669}
body.theme-pro .card,body.theme-pro .pos-modal{background:#1E293B;color:#E2E8F0;border-color:#334155}
body.theme-pro .card-head{background:transparent;color:#E2E8F0;border-color:#334155}
body.theme-pro input,body.theme-pro select,body.theme-pro textarea{background:#0F172A;color:#E2E8F0;border-color:#334155}
body.theme-pro .products,body.theme-pro #products{background:#0F172A;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
body.theme-pro .product{flex-direction:row;align-items:stretch;border-radius:12px;background:#1E293B;border-color:#334155}
body.theme-pro .product:hover{border-color:#10B981;box-shadow:0 8px 22px rgba(16,185,129,.18);transform:none}
body.theme-pro .product-image{width:104px;min-width:104px;min-height:104px;max-height:none;flex:0 0 104px;background:#0F172A}
body.theme-pro .product-body{padding:10px 12px;justify-content:space-between}
body.theme-pro .product-row{flex-direction:row;align-items:center;justify-content:space-between;border-top:0;padding-top:4px}
body.theme-pro .price{color:#34D399;font-size:17px}
body.theme-pro .add{width:auto;min-width:92px;padding:0 16px;background:#059669}
body.theme-pro .lamsa-variant{background:#0F172A;color:#E2E8F0;border-color:#334155}
body.theme-pro .lamsa-variant.active{background:#059669;border-color:#10B981;color:#fff}
body.theme-pro .lamsa-checkout>.card-head{background:#064E3B}
body.theme-pro .shortcut{background:#1E293B;color:#E2E8F0;border-color:#334155}
body.theme-pro .pos-ico{background:#064E3B;color:#34D399}
body.theme-pro .v8-cart-actions{background:#0F172A;border-color:#334155}
body.theme-pro .v8-cart-actions button{background:#1E293B;color:#E2E8F0;border-color:#334155}
body.theme-pro table th{background:#0F172A;color:#94A3B8}
body.theme-pro table td{border-color:#334155;color:#E2E8F0}
@media(min-width:951px){
    body.theme-pro .pos-grid{grid-template-columns:460px minmax(0,1fr)}
}

/* ---------- 3) لمس كبير ---------- */
body.theme-vivid.theme-touch{
    --purple:#BE185D;--purple2:#9D174D;--purple3:#EC4899;
    --navy:#4C0519;--navy2:#831843;
    --bg:#FFF1F2;--card:#FFFFFF;--text:#3B0A1F;--muted:#9F6B80;--border:#FBCFE8;
    background:#FFF1F2;
}
body.theme-touch .side{display:none}
body.theme-touch .app{grid-template-columns:1fr}
body.theme-touch .top{height:74px;background:#fff;border-bottom:2px solid #FBCFE8}
body.theme-touch .top h1{font-size:20px}
body.theme-touch .tool{height:52px;min-width:56px;font-size:16px;border-radius:14px}
body.theme-touch .pos-wordmark,body.theme-touch .shift-link{background:#BE185D}
body.theme-touch .products,body.theme-touch #products{grid-template-columns:repeat(2,minmax(0,1fr));gap:16px;padding:16px}
body.theme-touch .product{border-radius:20px;border-width:2px}
body.theme-touch .product:hover{border-color:#EC4899;box-shadow:0 12px 30px rgba(190,24,93,.2)}
body.theme-touch .product-image{min-height:210px;background:linear-gradient(145deg,#FFF1F2,#FCE7F3)}
body.theme-touch .product-body{padding:14px;gap:8px}
body.theme-touch .product-body h3{font-size:17px}
body.theme-touch .price{font-size:24px;color:#BE185D}
body.theme-touch .add{height:62px;font-size:17px;border-radius:16px;background:#BE185D}
body.theme-touch .lamsa-variant{min-width:54px;min-height:54px;font-size:16px;border-radius:12px;border-color:#F9A8D4}
body.theme-touch .lamsa-variant.active{background:#BE185D;border-color:#BE185D}
body.theme-touch .lamsa-stock{font-size:13px}
body.theme-touch .lamsa-checkout>.card-head{background:#831843}
body.theme-touch .lamsa-checkout>.card-head p,body.theme-touch .lamsa-checkout>.card-head .pos-heading-mark{color:#FBCFE8}
body.theme-touch .nav a.active{background:#BE185D}
body.theme-touch .shortcut{min-height:72px;font-size:14px;border-radius:16px}
body.theme-touch .shortcut:hover{background:#FDF2F8;border-color:#BE185D}
body.theme-touch .pos-ico{background:#FCE7F3;color:#BE185D;width:48px;height:48px;font-size:24px}
body.theme-touch .v8-cart-actions button{min-height:84px;font-size:14px;border-radius:16px}
body.theme-touch input,body.theme-touch select{min-height:52px;font-size:16px;border-radius:12px}
body.theme-touch .modal-close,body.theme-touch .toolbar-mini button{min-height:50px;font-size:15px}
@media(min-width:951px){
    body.theme-touch .pos-grid{grid-template-columns:minmax(0,1fr) 500px}
}

/* تحسينات ختامية للأشكال */
body.theme-pro .shift-strip,body.theme-pro .shift-strip strong,body.theme-pro .shift-strip .muted{color:#064E3B}
body.theme-pro .shift-strip .muted{opacity:.85}
body.theme-pro .shortcut[data-shortcut-action="complete"]{background:#059669;border-color:#10B981;color:#fff}
body.theme-pro .shortcut[data-shortcut-action="complete"] .pos-ico{background:rgba(255,255,255,.18);color:#fff}
body.theme-touch .shortcut[data-shortcut-action="complete"]{background:#BE185D;border-color:#BE185D;color:#fff}
body.theme-touch .shortcut[data-shortcut-action="complete"] .pos-ico{background:rgba(255,255,255,.2);color:#fff}
</style>
</head>

<body>

<div class="app">

    <aside class="side">
        <a class="logo" href="{{ url('/admin') }}">
            <img src="{{ asset('images/logo.jpeg') }}" alt="لمسة أنوثة">
        </a>

        <nav class="nav">
            <a href="{{ url('/admin') }}">🏠 لوحة التحكم</a>
            <a href="{{ url('/admin/orders') }}">📦 الطلبات</a>
            <a href="{{ url('/admin/products/import') }}">👕 المنتجات</a>
            <a href="{{ url('/admin/coupons') }}">🎟️ الكوبونات</a>
            <a class="active" href="{{ route('admin.pos.index') }}">🏪 نقطة البيع</a>
            <a href="{{ route('admin.customers.index') }}">👥 العملاء</a>
            <a href="{{ url('/admin/reports') }}">📊 التقارير</a>
        </nav>
    </aside>

    <main class="main">

        <header class="top">
            <h1><span class="pos-wordmark">LAMSA / POS</span><span>نقطة البيع</span></h1>

            <div class="tools">
                <button class="tool" id="color-panel-btn" type="button" title="تخصيص الألوان" style="min-width:38px;font-size:18px">🎨</button>
                <button class="tool" id="design-switch" type="button" title="تبديل شكل نقطة البيع" style="min-width:54px;font-size:12px;font-weight:800;gap:4px">🎭 ثيم</button>
                <button class="tool" id="theme" type="button" style="font-size:18px">☾</button>
            </div>
        </header>

        <!-- لوحة تخصيص الألوان -->
        <div class="color-panel" id="colorPanel">
            <div class="color-panel-title">
                <span>🎨 تخصيص الألوان</span>
                <button onclick="document.getElementById('colorPanel').classList.remove('show')">✕</button>
            </div>

            <div class="color-row">
                <label>اللون الأساسي</label>
                <input type="color" id="cp-primary" value="#6D28D9">
            </div>
            <div class="color-row">
                <label>الشريط الجانبي</label>
                <input type="color" id="cp-sidebar" value="#1E1033">
            </div>
            <div class="color-row">
                <label>الخلفية</label>
                <input type="color" id="cp-bg" value="#F5F3FF">
            </div>
            <div class="color-row">
                <label>البطاقات</label>
                <input type="color" id="cp-card" value="#FFFFFF">
            </div>

            <div style="font-size:11px;font-weight:700;color:var(--muted);margin-top:4px">ألوان جاهزة</div>
            <div class="color-presets" id="colorPresets">
                <div class="color-preset" style="background:#6D28D9" data-primary="#6D28D9" data-sidebar="#1E1033" data-bg="#F5F3FF" title="بنفسجي"></div>
                <div class="color-preset" style="background:#0F172A" data-primary="#2563EB" data-sidebar="#0F172A" data-bg="#F0F9FF" title="أزرق داكن"></div>
                <div class="color-preset" style="background:#065F46" data-primary="#059669" data-sidebar="#065F46" data-bg="#ECFDF5" title="أخضر"></div>
                <div class="color-preset" style="background:#9D174D" data-primary="#BE185D" data-sidebar="#9D174D" data-bg="#FDF2F8" title="وردي"></div>
                <div class="color-preset" style="background:#92400E" data-primary="#D97706" data-sidebar="#92400E" data-bg="#FFFBEB" title="ذهبي"></div>
                <div class="color-preset" style="background:#1E3A5F" data-primary="#0369A1" data-sidebar="#1E3A5F" data-bg="#F0F8FF" title="بحري"></div>
                <div class="color-preset" style="background:#3730A3" data-primary="#4F46E5" data-sidebar="#1E1B4B" data-bg="#EEF2FF" title="إنديغو"></div>
                <div class="color-preset" style="background:#111827" data-primary="#6B7280" data-sidebar="#111827" data-bg="#F9FAFB" title="رمادي"></div>
            </div>

            <div class="color-panel-actions">
                <button class="btn-reset" id="cp-reset">↺ افتراضي</button>
                <button class="btn-apply" id="cp-apply">✓ تطبيق</button>
            </div>
        </div>

        <div class="content">

            @if(session('success'))
                <div class="notice success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="notice error">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @if($openShift)
                <div class="shift-strip open">
                    <div class="shift-info">
                        <span class="shift-badge open">● وردية مفتوحة</span>
                        <strong>{{ $openShift->cashRegister->name ?? 'الخزينة' }}</strong>
                        <span class="muted">
                            بدأت {{ optional($openShift->opened_at)->format('H:i') }}
                        </span>
                        <span class="muted">
                            النقد المتوقع:
                            {{ number_format((float)$openShift->expected_cash,3) }} <x-omr-symbol />
                        </span>
                    </div>

                    <a class="shift-link" href="{{ route('admin.pos.shifts.index') }}">
                        إدارة الوردية
                    </a>
                </div>

                <div class="shortcut-bar" aria-label="اختصارات الكاشير">
                    <button class="shortcut" type="button" data-shortcut-action="search"   title="F1 — بحث في المنتجات"><span class="pos-ico">🔍</span><span>بحث</span></button>
                    <button class="shortcut" type="button" data-shortcut-action="barcode"  title="Ctrl+B — مسح باركود"><span class="pos-ico">📷</span><span>باركود</span></button>
                    <button class="shortcut" type="button" data-shortcut-action="hold"     title="F3 — تعليق الفاتورة"><span class="pos-ico">📌</span><span>تعليق</span></button>
                    <button class="shortcut" type="button" data-shortcut-action="held"     title="F4 — الفواتير المعلقة"><span class="pos-ico">📋</span><span>المعلقة</span></button>
                    <button class="shortcut" type="button" data-shortcut-action="customer" title="F2 — اختيار عميل"><span class="pos-ico">👤</span><span>عميل</span></button>
                    <button class="shortcut" type="button" data-shortcut-action="discount" title="F5 — خصم الفاتورة"><span class="pos-ico">🏷️</span><span>خصم</span></button>
                    <button class="shortcut" type="button" data-shortcut-action="history"  title="Ctrl+H — سجل المبيعات"><span class="pos-ico">📜</span><span>السجل</span></button>
                    <button class="shortcut" type="button" data-shortcut-action="return"   title="Ctrl+R — مرتجع"><span class="pos-ico">↩️</span><span>مرتجع</span></button>
                    <button class="shortcut" type="button" data-shortcut-action="exchange" title="Ctrl+E — استبدال"><span class="pos-ico">🔄</span><span>استبدال</span></button>
                    <button class="shortcut" type="button" data-shortcut-action="print"    title="F10 — طباعة آخر فاتورة"><span class="pos-ico">🖨️</span><span>طباعة</span></button>
                    <button class="shortcut" type="button" data-shortcut-action="new"      title="F12 — فاتورة جديدة"><span class="pos-ico">🆕</span><span>جديد</span></button>
                    <button class="shortcut" type="button" data-shortcut-action="complete" title="Ctrl+Enter — إتمام البيع"><span class="pos-ico">✅</span><span>إتمام</span></button>
                </div>
            @else
                <div class="pos-lock">
                    <h2>نقطة البيع مقفلة</h2>
                    <p>
                        افتح وردية كاشير وحدد الخزينة والرصيد الافتتاحي قبل بدء البيع.
                    </p>
                    <a href="{{ route('admin.pos.shifts.index') }}">
                        فتح وردية الآن
                    </a>
                </div>
            @endif
<div class="pos-grid" @if(!$openShift) style="opacity:.45;pointer-events:none" @endif>

                <section class="card lamsa-catalog">

                    <div class="card-head">
                        <div class="card-head-row" style="width:100%">
                            <h2>المنتجات <span class="pos-heading-mark">/ اختر وأضف</span></h2>
                            <div class="card-head-actions">
                                <button type="button" class="pos-quick-btn pos-quick-btn--product" id="btn-quick-add" title="إضافة منتج جديد للنظام">
                                    🛍️ منتج جديد
                                </button>
                                <button type="button" class="pos-quick-btn pos-quick-btn--restock" id="btn-quick-restock" title="إضافة كمية لمنتج موجود">
                                    📦 إضافة مخزون
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="search-wrap">
                        <input
                            id="productSearch"
                            type="text"
                            placeholder="⌕ ابحث عن منتج أو باركود"
                        >

                        <select id="stockFilter">
                            <option value="all">جميع المنتجات</option>
                            <option value="available">المتوفر فقط</option>
                            <option value="out">النافد فقط</option>
                        </select>
                    </div>

                    <div class="products" id="products">

                        @forelse($variants as $variant)

                            @php
                                $product = $variant->product;
                                $stock = (int)($variant->stock_quantity ?? 0);

                                $image = $variant->image;

                                if (!$image && $product) {
                                    $primary = $product->images
                                        ->firstWhere('is_primary', true)
                                        ?? $product->images->first();

                                    $image = $primary?->image;
                                }

                                $imagePath = null;

                                if ($image) {
                                    $imagePath = str_starts_with($image, 'http')
                                        ? $image
                                        : asset('storage/' . ltrim($image, '/'));
                                }

                                $price = $variant->price !== null
                                    ? (float)$variant->price
                                    : (float)($product->price ?? 0);

                                $searchText = mb_strtolower(
                                    ($product->name_ar ?? '')
                                    . ' ' . ($product->name_en ?? '')
                                    . ' ' . ($variant->sku ?? '')
                                    . ' ' . ($variant->color_name_ar ?? '')
                                    . ' ' . ($variant->color_name_en ?? '')
                                    . ' ' . ($variant->size ?? '')
                                );
                            @endphp

                            <article
                                class="product"
                                data-search="{{ $searchText }}"
                                data-sku="{{ mb_strtolower((string)($variant->sku ?? '')) }}"
                                data-stock="{{ $stock }}"
                            >
                                <div class="product-image">
                                    @if($imagePath)
                                        <img
                                            src="{{ $imagePath }}"
                                            alt="{{ $product->name_ar ?? 'منتج' }}"
                                            loading="lazy"
                                            onerror="this.style.display='none';this.nextElementSibling.style.display='flex'"
                                        >
                                        <div class="img-placeholder" style="display:none">
                                            <span class="ico">🛍️</span>
                                            <span class="lbl">{{ Str::limit($product->name_ar ?? 'منتج', 18) }}</span>
                                        </div>
                                    @else
                                        <div class="img-placeholder">
                                            <span class="ico">🛍️</span>
                                            <span class="lbl">{{ Str::limit($product->name_ar ?? 'منتج', 18) }}</span>
                                        </div>
                                    @endif
                                </div>

                                <div class="product-body">
                                    <h3>{{ $product->name_ar ?? 'منتج' }}</h3>

                                    <div class="meta">
                                        @if($variant->sku)
                                            SKU: {{ $variant->sku }}<br>
                                        @endif

                                        @if($variant->color_name_ar)
                                            اللون: {{ $variant->color_name_ar }}<br>
                                        @endif

                                        @if($variant->size)
                                            المقاس: {{ $variant->size }}<br>
                                        @endif

                                        المخزون: {{ $stock }}
                                    </div>

                                    <div class="lamsa-stock lamsa-stock-single {{ $stock <= 0 ? 'is-out' : ($stock <= 3 ? 'is-low' : '') }}">{{ $stock <= 0 ? 'غير متوفر' : 'المتوفر: ' . $stock }}</div>

                                    <div class="product-row">
                                        <span class="price">
                                            {{ number_format($price,3) }} <x-omr-symbol />
                                        </span>

                                        <button
                                            class="add"
                                            type="button"
                                            data-id="{{ $variant->id }}"
                                            data-name="{{ $product->name_ar ?? 'منتج' }}"
                                            data-sku="{{ $variant->sku }}"
                                            data-price="{{ $price }}"
                                            data-stock="{{ $stock }}"
                                            @disabled($stock <= 0)
                                        >
                                            إضافة
                                        </button>
                                    </div>
                                </div>
                            </article>

                        @empty

                            <div class="empty">
                                لا توجد خيارات منتجات متاحة حاليًا.
                            </div>

                        @endforelse

                    </div>

                </section>

                <aside class="card cart-panel lamsa-checkout" id="lamsaCheckout" aria-label="سلة المبيعات">
                    <button type="button" class="pos-drawer-close" id="posDrawerClose" aria-label="إغلاق السلة">✕ إغلاق</button>

                    <div class="card-head">
                        <h2>السلة <span class="pos-heading-mark">/ تفاصيل الفاتورة</span></h2>
                        <p id="cartCount">0 منتج</p>
                    </div>


                    <!-- LAMSA V8: quick actions inside checkout -->
                    <nav class="v8-cart-actions" aria-label="اختصارات السلة">
                        <button type="button" data-shortcut-action="hold"     title="تعليق الفاتورة"><span>📌</span> تعليق</button>
                        <button type="button" data-shortcut-action="held"     title="الفواتير المعلقة"><span>📋</span> المعلقة</button>
                        <button type="button" data-shortcut-action="customer" title="اختيار عميل"><span>👤</span> عميل</button>
                        <button type="button" data-shortcut-action="discount" title="خصم على الفاتورة"><span>🏷️</span> خصم</button>
                        <button type="button" data-shortcut-action="return"   title="مرتجع من مبيعات سابقة"><span>↩️</span> مرتجع</button>
                        <button type="button" data-shortcut-action="new"      title="فاتورة جديدة"><span>🆕</span> جديد</button>
                    </nav>

                    <div class="cart-items" id="cartItems" aria-live="polite">
                        <div class="cart-empty" id="cartEmpty">
                            لم تتم إضافة أي منتجات بعد.
                        </div>
                    </div>

                    <form
                        class="checkout-form"
                        id="saleForm"
                        method="POST"
                        action="{{ route('admin.pos.store') }}"
                    >
                        @csrf

                        <div id="hiddenItems"></div>

                        <div class="field">
                            <label>خزينة الوردية</label>

                            @if($openShift)
                                <input
                                    type="hidden"
                                    name="cash_register_id"
                                    id="cashRegister"
                                    value="{{ $openShift->cash_register_id }}"
                                >

                                <div class="register-readonly">
                                    <strong>{{ $openShift->cashRegister->name ?? 'الخزينة' }}</strong>
                                    <span>
                                        {{ number_format((float)($openShift->cashRegister->current_balance ?? 0),3) }} <x-omr-symbol />
                                    </span>
                                </div>
                            @else
                                <input type="hidden" id="cashRegister" value="">
                                <div class="register-readonly">
                                    <span>لا توجد وردية مفتوحة</span>
                                </div>
                            @endif
                        </div>

                        <input
                            type="hidden"
                            name="customer_id"
                            id="customerId"
                            value="{{ old('customer_id') }}"
                        >
                        <input type="hidden" name="held_sale_id" id="heldSaleId" value="">
                        <input type="hidden" name="exchange_parent_sale_id" id="exchangeParentSaleId" value="">

                        <div class="two">

                            <div class="field">
                                <label>اسم العميل</label>
                                <input
                                    type="text"
                                    name="customer_name"
                                    id="customerName"
                                    value="{{ old('customer_name') }}"
                                    placeholder="اختياري"
                                >
                            </div>

                            <div class="field">
                                <label>الهاتف</label>
                                <input
                                    type="text"
                                    name="customer_phone"
                                    id="customerPhone"
                                    value="{{ old('customer_phone') }}"
                                    placeholder="اختياري"
                                >
                            </div>

                        </div>


                        <!-- LAMSA V8: accessible visual payment choices; native select remains authoritative -->
                        <div class="v8-payment-methods" role="group" aria-label="اختيار طريقة الدفع">
                            <!-- نقدي -->
                            <button type="button" class="v8-method" data-method="cash" aria-pressed="true">
                                <span class="v8-method-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round">
                                        <!-- Back note -->
                                        <rect x="4" y="4" width="18" height="11" rx="2" opacity=".35" stroke-width="1.4"/>
                                        <!-- Front note -->
                                        <rect x="2" y="8" width="18" height="11" rx="2"/>
                                        <!-- Center oval -->
                                        <ellipse cx="11" cy="13.5" rx="3" ry="2.5"/>
                                        <!-- Corner marks -->
                                        <circle cx="5.5" cy="10.5" r=".8" fill="currentColor" stroke="none"/>
                                        <circle cx="16.5" cy="16.5" r=".8" fill="currentColor" stroke="none"/>
                                    </svg>
                                </span>
                                <b>نقدي</b>
                            </button>

                            <!-- بطاقة -->
                            <button type="button" class="v8-method" data-method="card" aria-pressed="false">
                                <span class="v8-method-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round">
                                        <!-- Card outline -->
                                        <rect x="2" y="5" width="20" height="14" rx="2.5"/>
                                        <!-- Magnetic stripe -->
                                        <path d="M2 10h20" stroke-width="3.5" stroke-opacity=".3"/>
                                        <path d="M2 10h20"/>
                                        <!-- Chip -->
                                        <rect x="5" y="13" width="4" height="3" rx=".75"/>
                                        <line x1="6.3" y1="13" x2="6.3" y2="16"/>
                                        <line x1="7.7" y1="13" x2="7.7" y2="16"/>
                                        <line x1="5" y1="14.5" x2="9" y2="14.5"/>
                                        <!-- Card numbers -->
                                        <circle cx="13"  cy="14.5" r=".9" fill="currentColor" stroke="none"/>
                                        <circle cx="15.5" cy="14.5" r=".9" fill="currentColor" stroke="none"/>
                                        <circle cx="18"  cy="14.5" r=".9" fill="currentColor" stroke="none"/>
                                    </svg>
                                </span>
                                <b>بطاقة</b>
                            </button>

                            <!-- تحويل بنكي -->
                            <button type="button" class="v8-method" data-method="transfer" aria-pressed="false">
                                <span class="v8-method-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round">
                                        <!-- Base -->
                                        <path d="M3 21h18"/>
                                        <!-- Columns -->
                                        <path d="M5 10v11M9.5 10v11M14.5 10v11M19 10v11"/>
                                        <!-- Roof -->
                                        <path d="M3 10h18"/>
                                        <path d="M12 3 2.5 10h19L12 3z"/>
                                        <!-- Up/down arrows (transfer feel) -->
                                        <path d="M22 15l2-2-2-2" stroke-width="1.4"/>
                                    </svg>
                                </span>
                                <b>تحويل</b>
                            </button>

                            <!-- مختلط -->
                            <button type="button" class="v8-method" data-method="mixed" aria-pressed="false">
                                <span class="v8-method-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round">
                                        <!-- Mini card top-left -->
                                        <rect x="1" y="2" width="11" height="8" rx="1.5"/>
                                        <line x1="1" y1="5.5" x2="12" y2="5.5"/>
                                        <!-- Mini note bottom-right -->
                                        <rect x="12" y="14" width="11" height="8" rx="1.5"/>
                                        <ellipse cx="17.5" cy="18" rx="2" ry="1.5"/>
                                        <!-- Connecting arrow -->
                                        <path d="M13 10 17 14" stroke-dasharray="1.5 1.5"/>
                                        <path d="M15.5 12.5 17 14l-2 .5"/>
                                    </svg>
                                </span>
                                <b>مختلط</b>
                            </button>
                        </div>

                        <div class="two">

                            <div class="field v8-native-method-field">
                                <label>طريقة الدفع</label>

                                <select name="payment_method" id="paymentMethod" required>
                                    <option value="cash" @selected(old('payment_method') === 'cash')>
                                        نقدي
                                    </option>
                                    <option value="card" @selected(old('payment_method') === 'card')>
                                        بطاقة
                                    </option>
                                    <option value="transfer" @selected(old('payment_method') === 'transfer')>
                                        تحويل
                                    </option>
                                    <option value="mixed" @selected(old('payment_method') === 'mixed')>
                                        مختلط
                                    </option>
                                </select>
                            </div>

                            <div class="field">
                                <label>الخصم</label>
                                <input
                                    id="discount"
                                    type="number"
                                    name="discount_amount"
                                    value="{{ old('discount_amount', 0) }}"
                                    min="0"
                                    step="0.001"
                                >
                            </div>

                        </div>

                        <div class="payment-box" id="paymentDetails">
                            <div id="cashPaymentPanel">
                                <div class="field">
                                    <label>المبلغ النقدي المستلم</label>
                                    <input
                                        id="cashReceived"
                                        type="number"
                                        min="0"
                                        step="0.001"
                                        placeholder="0.000"
                                    >
                                </div>
                                <div class="change-box">
                                    <span>الباقي للعميل</span>
                                    <span><b id="changeDue">0.000</b> <x-omr-symbol /></span>
                                </div>
                            </div>

                            <div id="cardPaymentPanel" style="display:none">
                                <div class="field">
                                    <label>مرجع البطاقة</label>
                                    <input
                                        id="cardReference"
                                        type="text"
                                        maxlength="150"
                                        placeholder="اختياري حاليًا"
                                    >
                                </div>
                                <div class="terminal-note">
                                    ربط بنك مسقط مهيأ داخل النظام. الإرسال المباشر
                                    للماكينة يفعّل بعد معرفة موديل الجهاز وبروتوكول ECR المعتمد.
                                </div>
                            </div>

                            <div id="transferPaymentPanel" style="display:none">
                                <div class="field">
                                    <label>مرجع التحويل</label>
                                    <input
                                        id="transferReference"
                                        type="text"
                                        maxlength="150"
                                        placeholder="رقم المرجع أو التحويل"
                                    >
                                </div>
                            </div>

                            <div id="mixedPaymentPanel" style="display:none">
                                <div class="payment-grid three">
                                    <div class="field">
                                        <label>نقدي</label>
                                        <input id="mixedCash" type="number" min="0" step="0.001" value="0">
                                    </div>
                                    <div class="field">
                                        <label>بطاقة</label>
                                        <input id="mixedCard" type="number" min="0" step="0.001" value="0">
                                    </div>
                                    <div class="field">
                                        <label>تحويل</label>
                                        <input id="mixedTransfer" type="number" min="0" step="0.001" value="0">
                                    </div>
                                </div>
                                <div class="payment-grid">
                                    <div class="field">
                                        <label>النقد المستلم فعليًا</label>
                                        <input id="mixedCashTendered" type="number" min="0" step="0.001" value="0">
                                    </div>
                                    <div class="field">
                                        <label>مرجع البطاقة/التحويل</label>
                                        <input id="mixedReference" type="text" maxlength="150">
                                    </div>
                                </div>
                                <div class="change-box">
                                    <span>المتبقي للتوزيع</span>
                                    <span><b id="mixedRemaining">0.000</b> <x-omr-symbol /></span>
                                </div>
                            </div>

                            <div id="hiddenPayments"></div>
                        </div>

                        <div class="field">
                            <label>تاريخ ووقت البيع (اختياري)</label>
                            <input type="datetime-local" name="sale_date" id="saleDate" value="{{ old('sale_date') }}">
                            <small class="small-help">اتركيه فارغًا ليُسجَّل البيع الآن. حدّدي تاريخًا آخر لتسجيل بيع سابق أو لاحق.</small>
                        </div>

                        <div class="field">
                            <label>ملاحظات</label>
                            <textarea
                                name="notes"
                                placeholder="اختياري"
                            >{{ old('notes') }}</textarea>
                        </div>


                        <!-- LAMSA V8: prominent live amounts, informational only -->
                        <div class="v8-totals" aria-label="ملخص المبالغ">
                            <div class="v8-total-card v8-order"><span>قيمة السلة / الطلب</span><strong><b id="v8Order">0.000</b> <small>ر.ع</small></strong></div>
                            <div class="v8-total-card v8-paid"><span id="v8PaidLabel">المبلغ النقدي المستلم</span><strong><b id="v8Paid">0.000</b> <small>ر.ع</small></strong></div>
                            <div class="v8-total-card v8-balance"><span id="v8BalanceLabel">المتبقي للدفع</span><strong><b id="v8Balance">0.000</b> <small>ر.ع</small></strong></div>
                        </div>

                        <div class="summary">

                            <div class="line">
                                <span>المجموع الفرعي</span>
                                <strong>
                                    <span id="subtotal">0.000</span> <x-omr-symbol />
                                </strong>
                            </div>

                            <div class="line">
                                <span>الخصم</span>
                                <strong>
                                    <span id="discountView">0.000</span> <x-omr-symbol />
                                </strong>
                            </div>

                            <div class="line total">
                                <span>الإجمالي</span>
                                <strong>
                                    <span id="total">0.000</span> <x-omr-symbol />
                                </strong>
                            </div>

                        </div>

                        <button class="pay" id="submitSale" type="submit" disabled>
                            💰 إتمام البيع
                        </button>

                    </form>

                </aside>

            </div>

            <section class="card recent">

                <div class="card-head">
                    <h2>آخر عمليات البيع</h2>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                        <tr>
                            <th>رقم العملية</th>
                            <th>العميل</th>
                            <th>طريقة الدفع</th>
                            <th>الإجمالي</th>
                            <th>الحالة</th>
                            <th>التاريخ</th>
                        </tr>
                        </thead>

                        <tbody>

                        @forelse($recentSales as $sale)

                            <tr class="recent-sale-row" data-sale-id="{{ $sale->id }}" data-sale-number="{{ $sale->sale_number }}" style="cursor:pointer" title="اضغطي لعرض الأصناف">
                                <td>
                                    <strong>{{ $sale->sale_number }}</strong>
                                </td>

                                <td>
                                    {{ $sale->customer_name ?: 'عميل نقدي' }}
                                </td>

                                <td>
                                    {{ $sale->payment_method }}
                                </td>

                                <td>
                                    {{ number_format((float)$sale->total,3) }} <x-omr-symbol />
                                </td>

                                <td>
                                    {{ $sale->status }}
                                </td>

                                <td>
                                    {{ optional($sale->created_at)->format('Y-m-d H:i') }}
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6">
                                    <div class="empty">
                                        لا توجد عمليات بيع حتى الآن.
                                    </div>
                                </td>
                            </tr>

                        @endforelse

                        </tbody>
                    </table>
                </div>

            </section>

        </div>
    </main>
</div>

<div class="modal-backdrop" id="customerModal">
    <div class="pos-modal">
        <div class="modal-head">
            <h3>اختيار العميل</h3>
            <button class="modal-close" type="button" data-modal-close="customerModal">إغلاق</button>
        </div>
        <div class="field">
            <input id="customerQuery" type="text" placeholder="الاسم أو الهاتف أو البريد">
        </div>
        <div class="modal-list" id="customerList"></div>
    </div>
</div>

<div class="modal-backdrop" id="heldModal">
    <div class="pos-modal">
        <div class="modal-head">
            <h3>الفواتير المعلقة</h3>
            <button class="modal-close" type="button" data-modal-close="heldModal">إغلاق</button>
        </div>
        <div class="modal-list" id="heldList"></div>
    </div>
</div>

<div class="modal-backdrop" id="saleItemsModal">
    <div class="pos-modal">
        <div class="modal-head">
            <h3 id="saleItemsTitle">تفاصيل العملية</h3>
            <button class="modal-close" type="button" data-modal-close="saleItemsModal">إغلاق</button>
        </div>
        <div class="modal-list" id="saleItemsBody"></div>
        <div class="toolbar-mini" style="padding:10px 14px">
            <button type="button" id="saleItemsReceipt">إيصال</button>
        </div>
    </div>
</div>

<div class="modal-backdrop" id="historyModal">
    <div class="pos-modal">
        <div class="modal-head">
            <h3>سجل المبيعات</h3>
            <button class="modal-close" type="button" data-modal-close="historyModal">إغلاق</button>
        </div>
        <div class="modal-list" id="historyList"></div>
    </div>
</div>

<div class="modal-backdrop" id="returnModal">
    <div class="pos-modal">
        <div class="modal-head">
            <h3 id="returnTitle">مرتجع</h3>
            <button class="modal-close" type="button" data-modal-close="returnModal">إغلاق</button>
        </div>

        <input type="hidden" id="returnSaleId">
        <input type="hidden" id="returnMode" value="refund">

        <div class="modal-list" id="returnItems"></div>

        <div class="payment-grid" style="margin-top:12px">
            <div class="field">
                <label>طريقة رد المبلغ</label>
                <select id="refundMethod">
                    <option value="original_method">نفس طريقة الدفع الأصلية</option>
                    <option value="cash">نقدي</option>
                    <option value="card">بطاقة</option>
                    <option value="bank_transfer">تحويل</option>
                    <option value="store_credit">رصيد متجر</option>
                </select>
            </div>
            <div class="field">
                <label>استقطاع</label>
                <input id="returnDeduction" type="number" min="0" step="0.001" value="0">
            </div>
        </div>

        <div class="field">
            <label>السبب</label>
            <input id="returnReason" type="text" maxlength="500">
        </div>

        <button class="pay" type="button" id="submitReturn">
            تنفيذ العملية
        </button>
    </div>
</div>

<!-- ══════════════════════════════════════════════════
     مودال: إضافة منتج جديد سريع
══════════════════════════════════════════════════ -->
<div class="modal-backdrop" id="quickAddModal">
    <div class="pos-modal" style="max-width:500px;width:min(500px,100%)">
        <div class="modal-head">
            <h3>🛍️ إضافة منتج جديد</h3>
            <button class="modal-close" type="button" data-modal-close="quickAddModal">إغلاق</button>
        </div>

        <div class="qm-grid">
            <div class="field">
                <label>اسم المنتج (بالعربي) <span style="color:#DC2626">*</span></label>
                <input type="text" id="qa-name" placeholder="مثال: كريم ترطيب للوجه" autocomplete="off">
            </div>

            <div class="two">
                <div class="field">
                    <label>السعر (ر.ع) <span style="color:#DC2626">*</span></label>
                    <input type="number" id="qa-price" min="0" step="0.001" placeholder="0.000">
                </div>
                <div class="field">
                    <label>الكمية الافتتاحية</label>
                    <input type="number" id="qa-stock" min="0" step="1" value="0">
                </div>
            </div>

            <div class="two">
                <div class="field">
                    <label>الباركود / SKU (اختياري)</label>
                    <input type="text" id="qa-sku" placeholder="مثال: LM-00123" autocomplete="off">
                </div>
                <div class="field">
                    <label>سعر التكلفة (اختياري)</label>
                    <input type="number" id="qa-cost" min="0" step="0.001" placeholder="0.000">
                </div>
            </div>

            <div class="field">
                <label>التصنيف (اختياري)</label>
                <select id="qa-category">
                    <option value="">— بدون تصنيف —</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name_ar }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-error" id="qa-error"></div>

            <button type="button" id="qa-submit" class="btn-submit-green">✅ حفظ المنتج</button>
        </div>
    </div>
</div>

<!-- ══════════════════════════════════════════════════
     مودال: إضافة مخزون لمنتج موجود
══════════════════════════════════════════════════ -->
<div class="modal-backdrop" id="quickRestockModal">
    <div class="pos-modal" style="max-width:440px;width:min(440px,100%)">
        <div class="modal-head">
            <h3>📦 إضافة مخزون</h3>
            <button class="modal-close" type="button" data-modal-close="quickRestockModal">إغلاق</button>
        </div>

        <div class="qm-grid">
            <div class="field">
                <label>بحث عن المنتج</label>
                <input type="text" id="rs-search" placeholder="اكتب الاسم أو الباركود..." autocomplete="off">
            </div>

            <div class="qm-search-results" id="rs-results"></div>

            <div class="qm-selected" id="rs-selected-info">
                <input type="hidden" id="rs-variant-id">
                <h4 id="rs-selected-name"></h4>
                <small>المخزون الحالي: <strong id="rs-selected-stock">0</strong> قطعة</small>
            </div>

            <div class="two">
                <div class="field">
                    <label>الكمية المضافة <span style="color:#DC2626">*</span></label>
                    <input type="number" id="rs-qty" min="1" step="1" value="1">
                </div>
                <div class="field">
                    <label>ملاحظة (اختياري)</label>
                    <input type="text" id="rs-notes" placeholder="مثال: استلام شحنة">
                </div>
            </div>

            <div class="form-error" id="rs-error"></div>

            <button type="button" id="rs-submit" class="btn-submit-green" disabled>📦 إضافة للمخزون</button>
        </div>
    </div>
</div>

<!-- ══════════════════════════════════════════════════
     مودال: الدفع البنكي — Thawani QR | بنك مسقط يدوي
══════════════════════════════════════════════════ -->
<div class="modal-backdrop" id="cardPayModal">
    <div class="pos-modal">
        <div class="modal-head">
            <h3>💳 الدفع ببطاقة بنك مسقط</h3>
            <button class="modal-close" type="button" id="cardPayClose">إغلاق</button>
        </div>

        <!-- إجمالي الفاتورة -->
        <div class="cpay-header">
            <div class="cpay-label">إجمالي الفاتورة</div>
            <div class="cpay-amount" id="cpayAmount">0.000</div>
            <div class="cpay-label">ريال عُماني</div>
        </div>

        <!-- تبويبتا الدفع -->
        <div class="cpay-tabs">
            <button type="button" class="cpay-tab active" data-cpay-tab="thawani">
                <span class="cpay-tab-icon">📱</span>
                <span>Thawani QR</span>
                <span style="font-size:10px;opacity:.7">عبر التطبيق</span>
            </button>
            <button type="button" class="cpay-tab" data-cpay-tab="manual">
                <span class="cpay-tab-icon">🏧</span>
                <span>بنك مسقط</span>
                <span style="font-size:10px;opacity:.7">جهاز لاسلكي</span>
            </button>
        </div>

        <!-- ══ Thawani QR Pane ══ -->
        <div class="cpay-pane active" id="cpayPane-thawani">
            <div class="cpay-qr-wrap">
                <div id="cpay-qr-canvas"></div>
                <div class="cpay-qr-status" id="cpayStatus">
                    <span id="cpayStatusDot">⏳</span>
                    <span id="cpayStatusText">اضغط "توليد QR" لبدء عملية الدفع</span>
                </div>
                <div class="cpay-qr-timer" id="cpayTimer"></div>
            </div>

            <button type="button" class="cpay-qr-btn" id="cpayGenBtn">
                📲 توليد رمز QR للدفع
            </button>
            <div class="cpay-err" id="cpayErr"></div>
            <div class="cpay-link" id="cpayLinkRow" style="display:none">
                أو أرسل <a id="cpayLink" href="#" target="_blank">رابط الدفع</a> للعميل
            </div>
        </div>

        <!-- ══ Manual Approval Pane ══ -->
        <div class="cpay-pane" id="cpayPane-manual">
            <div class="cpay-manual-box">
                <div class="cpay-instr">
                    🏧 أرسل هذا المبلغ للجهاز اللاسلكي:
                </div>
                <div style="text-align:center;margin-bottom:10px">
                    <span class="cpay-amount-badge" id="cpayManualAmount">0.000 ر.ع</span>
                </div>
                <ol style="font-size:12px;color:var(--muted);padding-right:18px;line-height:1.9;margin-bottom:12px">
                    <li>اضغط <strong>Sale</strong> أو <strong>Purchase</strong> على الجهاز</li>
                    <li>أدخل المبلغ → اضغط <strong>Enter</strong></li>
                    <li>يطلب العميل الدفع (Tap / Insert / Swipe)</li>
                    <li>انتظر حتى تظهر <strong>Approved</strong> مع رمز الموافقة</li>
                </ol>

                <div class="field">
                    <label>رمز الموافقة (Approval Code) <span style="color:#DC2626">*</span></label>
                    <input type="text" id="cpayApprovalCode"
                        placeholder="مثال: 123456"
                        maxlength="20"
                        autocomplete="off"
                        style="text-transform:uppercase;letter-spacing:2px;font-size:16px;text-align:center">
                </div>

                <div class="two" style="display:grid;grid-template-columns:1fr 1fr;gap:8px">
                    <div class="field">
                        <label>نوع البطاقة (اختياري)</label>
                        <select id="cpayCardScheme">
                            <option value="">— اختر —</option>
                            <option value="VISA">Visa</option>
                            <option value="MASTERCARD">Mastercard</option>
                            <option value="OMANNET">OmanNet</option>
                            <option value="AMEX">Amex</option>
                        </select>
                    </div>
                    <div class="field">
                        <label>آخر 4 أرقام (اختياري)</label>
                        <input type="text" id="cpayLast4"
                            placeholder="مثال: 1234"
                            maxlength="4" pattern="[0-9]{4}"
                            style="text-align:center;letter-spacing:3px">
                    </div>
                </div>
            </div>

            <div class="cpay-err" id="cpayManualErr"></div>
            <button type="button" class="cpay-approve-btn" id="cpayConfirmBtn">
                ✅ تأكيد الموافقة وإتمام البيع
            </button>
        </div>

    </div>
</div>

<script>
const q = s => document.querySelector(s);
const qa = s => [...document.querySelectorAll(s)];
const csrf = @json(csrf_token());

const routes = {
    customers: @json(route('admin.pos.customers.search')),
    history: @json(route('admin.pos.sales.history')),
    held: @json(route('admin.pos.held.index')),
    hold: @json(route('admin.pos.held.store')),
    heldResumeBase: @json(url('/admin/pos/held-sales')),
    saleBase: @json(url('/admin/pos/sales')),
    drawer: @json(route('admin.pos.drawer.open')),
    quickAdd: @json(route('admin.pos.products.quick-add')),
    restock: @json(route('admin.pos.products.restock')),
    variantsSearch: @json(route('admin.pos.variants.search')),
    thawaniSession: @json(route('admin.pos.payment.thawani.session')),
    thawaniCheck: @json(url('/admin/pos/payment/thawani/check')),
    terminalManual: @json(route('admin.pos.payment.terminal.manual')),
};

let theme = localStorage.adminTheme || 'light';
let posDesign = localStorage.posLayout || 'vivid';
const cart = new Map();
let selectedCartId = null;
let lastSaleId = @json(session('pos_last_sale_id'));
let activeReturnMode = 'refund';

function applyTheme(){
    document.body.classList.toggle('dark', theme === 'dark');
    q('#theme').textContent = theme === 'dark' ? '☀' : '☾';
}
q('#theme').onclick = () => {
    theme = theme === 'dark' ? 'light' : 'dark';
    localStorage.adminTheme = theme;
    applyTheme();
};

/* ══════════════════════════════════════════
   لوحة تخصيص الألوان
══════════════════════════════════════════ */
const CP_DEFAULTS = {primary:'#6D28D9', sidebar:'#1E1033', bg:'#F5F3FF', card:'#FFFFFF'};

function applyCustomColors(colors){
    const root = document.documentElement;
    root.style.setProperty('--purple',  colors.primary);
    root.style.setProperty('--purple3', colors.primary);
    root.style.setProperty('--navy',    colors.sidebar);
    root.style.setProperty('--navy2',   colors.sidebar + 'CC');
    root.style.setProperty('--bg',      colors.bg);
    root.style.setProperty('--card',    colors.card);
}

function loadSavedColors(){
    try {
        const saved = JSON.parse(localStorage.posColors || '{}');
        if (saved.primary) {
            applyCustomColors(saved);
            q('#cp-primary').value = saved.primary;
            q('#cp-sidebar').value = saved.sidebar;
            q('#cp-bg').value     = saved.bg;
            q('#cp-card').value   = saved.card;
        }
    } catch(e){}
}

// فتح/إغلاق اللوحة
q('#color-panel-btn').onclick = () => {
    q('#colorPanel').classList.toggle('show');
};

// تطبيق فوري عند تغيير اللون
['cp-primary','cp-sidebar','cp-bg','cp-card'].forEach(id => {
    q('#' + id)?.addEventListener('input', () => {
        applyCustomColors({
            primary: q('#cp-primary').value,
            sidebar: q('#cp-sidebar').value,
            bg:      q('#cp-bg').value,
            card:    q('#cp-card').value,
        });
    });
});

// الألوان الجاهزة (presets)
qa('.color-preset').forEach(el => {
    el.onclick = () => {
        const c = {
            primary: el.dataset.primary,
            sidebar: el.dataset.sidebar,
            bg:      el.dataset.bg,
            card:    q('#cp-card').value
        };
        q('#cp-primary').value = c.primary;
        q('#cp-sidebar').value = c.sidebar;
        q('#cp-bg').value      = c.bg;
        applyCustomColors(c);
    };
});

// حفظ
q('#cp-apply').onclick = () => {
    const c = {
        primary: q('#cp-primary').value,
        sidebar: q('#cp-sidebar').value,
        bg:      q('#cp-bg').value,
        card:    q('#cp-card').value,
    };
    localStorage.posColors = JSON.stringify(c);
    applyCustomColors(c);
    q('#colorPanel').classList.remove('show');
    toast('✅ تم حفظ الألوان!');
};

// إعادة تعيين
q('#cp-reset').onclick = () => {
    localStorage.removeItem('posColors');
    q('#cp-primary').value = CP_DEFAULTS.primary;
    q('#cp-sidebar').value = CP_DEFAULTS.sidebar;
    q('#cp-bg').value      = CP_DEFAULTS.bg;
    q('#cp-card').value    = CP_DEFAULTS.card;
    applyCustomColors(CP_DEFAULTS);
    toast('↺ تم إعادة الألوان الافتراضية');
};

// إغلاق عند الضغط خارج اللوحة
document.addEventListener('click', e => {
    if (!q('#colorPanel').contains(e.target) && e.target !== q('#color-panel-btn')) {
        q('#colorPanel').classList.remove('show');
    }
});

loadSavedColors();

const posDesigns = ['vivid', 'pro', 'touch'];
const posDesignNames = {vivid:'الشكل الحالي', pro:'احترافي داكن', touch:'لمس كبير'};
if (!posDesigns.includes(posDesign)) posDesign = 'vivid';
function applyPosDesign(){
    document.body.classList.remove('theme-modern');
    document.body.classList.add('theme-vivid');
    document.body.classList.toggle('theme-pro', posDesign === 'pro');
    document.body.classList.toggle('theme-touch', posDesign === 'touch');
    const btn = q('#design-switch');
    btn.title = 'الشكل: ' + posDesignNames[posDesign] + ' — اضغطي للتبديل';
    btn.textContent = '🎭 ' + (posDesign === 'vivid' ? '١' : posDesign === 'pro' ? '٢' : '٣');
}
q('#design-switch').onclick = () => {
    const i = posDesigns.indexOf(posDesign);
    posDesign = posDesigns[(i + 1) % posDesigns.length];
    localStorage.posLayout = posDesign;
    applyPosDesign();
    toast('الشكل: ' + posDesignNames[posDesign]);
};

function toast(message){
    const el = q('#posToast');
    el.textContent = message;
    el.classList.add('show');
    clearTimeout(window.__posToast);
    window.__posToast = setTimeout(() => el.classList.remove('show'), 2600);
}

function money(v){ return Number(v || 0).toFixed(3); }

function filterProducts(){
    const search = q('#productSearch').value.trim().toLowerCase();
    const stockFilter = q('#stockFilter').value;
    qa('.product').forEach(product => {
        const text = product.dataset.search || '';
        const stock = Number(product.dataset.stock || 0);
        const visible =
            text.includes(search)
            && (
                stockFilter === 'all'
                || (stockFilter === 'available' && stock > 0)
                || (stockFilter === 'out' && stock <= 0)
            );
        product.style.display = visible ? '' : 'none';
    });
}
q('#productSearch').oninput = filterProducts;
q('#stockFilter').onchange = filterProducts;

function addButtonToCart(button){
    const id = String(button.dataset.id);
    const stock = Number(button.dataset.stock || 0);
    if (stock <= 0) return;

    if (cart.has(id)) {
        const item = cart.get(id);
        if (item.quantity < item.stock) item.quantity++;
    } else {
        cart.set(id, {
            id,
            name: button.dataset.name,
            sku: button.dataset.sku || '',
            price: Number(button.dataset.price || 0),
            stock,
            quantity: 1,
            lineDiscount: 0
        });
    }
    selectedCartId = id;
    renderCart();
}

qa('.add').forEach(button => {
    button.onclick = () => addButtonToCart(button);
});

q('#productSearch').addEventListener('keydown', event => {
    if (event.key !== 'Enter') return;
    event.preventDefault();

    const value = q('#productSearch').value.trim().toLowerCase();
    if (!value) return;

    const exactProduct = qa('.product').find(product =>
        (product.dataset.sku || '') === value
    );

    if (!exactProduct) {
        toast('لم يتم العثور على SKU مطابق.');
        return;
    }

    const button = exactProduct.querySelector('.add');
    if (button && !button.disabled) {
        addButtonToCart(button);
        q('#productSearch').select();
    }
});

function cartSubtotal(){
    let subtotal = 0;
    cart.forEach(item => {
        subtotal += Math.max(
            (item.price * item.quantity) - Number(item.lineDiscount || 0),
            0
        );
    });
    return Number(subtotal.toFixed(3));
}

function currentTotal(){
    const subtotal = cartSubtotal();
    const discount = Math.min(
        Math.max(Number(q('#discount').value || 0), 0),
        subtotal
    );
    return Number(Math.max(subtotal - discount, 0).toFixed(3));
}

function renderCart(){
    const container = q('#cartItems');
    const hidden = q('#hiddenItems');

    container.innerHTML = '';
    hidden.innerHTML = '';

    let totalQuantity = 0;
    let index = 0;

    if (cart.size === 0) {
        selectedCartId = null;
        container.innerHTML = `
            <div class="cart-empty">لم تتم إضافة أي منتجات بعد.</div>
        `;
    }

    cart.forEach(item => {
        totalQuantity += item.quantity;

        const gross = item.price * item.quantity;
        const net = Math.max(gross - Number(item.lineDiscount || 0), 0);

        const row = document.createElement('div');
        row.className = 'cart-item'
            + (String(item.id) === String(selectedCartId)
                ? ' selected-cart-item'
                : '');
        row.dataset.cartId = item.id;

        row.innerHTML = `
            <div>
                <h4>${escapeHtml(item.name)}</h4>
                <small>
                    ${item.sku ? 'SKU: ' + escapeHtml(item.sku) + '<br>' : ''}
                    ${money(item.price)} ر.ع للوحدة
                    ${Number(item.lineDiscount || 0) > 0
                        ? '<br>خصم الصنف: ' + money(item.lineDiscount) + ' ر.ع'
                        : ''}
                </small>
                <div class="cart-item-total">${money(net)} ر.ع${Number(item.lineDiscount || 0) > 0
                    ? ' <span class="ci-disc-badge">خصم ' + money(item.lineDiscount) + '</span>'
                    : ''}</div>
                <div class="ci-disc-row">
                    <input class="ci-disc"
                        type="number"
                        data-disc-id="${item.id}"
                        value="${Number(item.lineDiscount || 0).toFixed(3)}"
                        min="0"
                        max="${gross.toFixed(3)}"
                        step="0.001"
                        placeholder="0.000"
                        aria-label="خصم الصنف">
                    <span class="ci-disc-label">ر.ع خصم</span>
                </div>
            </div>
            <div>
                <div class="qty">
                    <button type="button" data-action="plus" data-id="${item.id}">+</button>
                    <span>${item.quantity}</span>
                    <button type="button" data-action="minus" data-id="${item.id}">−</button>
                </div>
                <button class="remove" type="button" data-action="remove" data-id="${item.id}">
                    حذف
                </button>
            </div>
        `;
        row.onclick = event => {
            if (event.target.closest('button')) return;
            selectedCartId = String(item.id);
            renderCart();
        };

        container.appendChild(row);

        hidden.insertAdjacentHTML('beforeend', `
            <input type="hidden"
                name="items[${index}][product_variant_id]"
                value="${item.id}">
            <input type="hidden"
                name="items[${index}][quantity]"
                value="${item.quantity}">
            <input type="hidden"
                name="items[${index}][line_discount]"
                data-line-discount-id="${item.id}"
                value="${Number(item.lineDiscount || 0).toFixed(3)}">
        `);
        index++;
    });

    const subtotal = cartSubtotal();
    const discount = Math.min(
        Math.max(Number(q('#discount').value || 0), 0),
        subtotal
    );
    const total = Math.max(subtotal - discount, 0);

    q('#cartCount').textContent = totalQuantity + ' منتج';
    q('#subtotal').textContent = money(subtotal);
    q('#discountView').textContent = money(discount);
    q('#total').textContent = money(total);
    q('#submitSale').disabled = cart.size === 0;

    bindCartButtons();
    updatePaymentUI();
}

function bindLineDiscountInputs(){
    qa('.ci-disc').forEach(input => {
        const id = String(input.dataset.discId);

        input.addEventListener('focus', () => {
            input.select();
            selectedCartId = id;
            qa('.cart-item').forEach(r => r.classList.remove('selected-cart-item'));
            input.closest('.cart-item')?.classList.add('selected-cart-item');
        });

        input.addEventListener('input', () => {
            if (!cart.has(id)) return;
            const item = cart.get(id);
            const gross = item.price * item.quantity;
            const value = Math.min(Math.max(Number(input.value) || 0, 0), gross);
            item.lineDiscount = Number(value.toFixed(3));

            const hiddenInput = q(`[data-line-discount-id="${id}"]`);
            if (hiddenInput) hiddenInput.value = item.lineDiscount.toFixed(3);

            const totalEl = input.closest('.cart-item')?.querySelector('.cart-item-total');
            if (totalEl) {
                totalEl.innerHTML = money(Math.max(gross - item.lineDiscount, 0)) + ' ر.ع'
                    + (item.lineDiscount > 0
                        ? ' <span class="ci-disc-badge">خصم ' + money(item.lineDiscount) + '</span>'
                        : '');
            }

            const subtotal = cartSubtotal();
            const invoiceDiscount = Math.min(
                Math.max(Number(q('#discount').value || 0), 0),
                subtotal
            );
            q('#subtotal').textContent = money(subtotal);
            q('#discountView').textContent = money(invoiceDiscount);
            q('#total').textContent = money(Math.max(subtotal - invoiceDiscount, 0));
            updatePaymentUI();
        });

        input.addEventListener('change', () => {
            if (!cart.has(id)) return;
            input.value = Number(cart.get(id).lineDiscount || 0).toFixed(3);
        });
    });
}

function bindCartButtons(){
    bindLineDiscountInputs();
    qa('[data-action]').forEach(button => {
        button.onclick = () => {
            const id = String(button.dataset.id);
            if (!cart.has(id)) return;

            selectedCartId = id;
            const item = cart.get(id);

            if (button.dataset.action === 'plus' && item.quantity < item.stock) {
                item.quantity++;
            }
            if (button.dataset.action === 'minus' && item.quantity > 1) {
                item.quantity--;
            }
            if (button.dataset.action === 'remove') {
                cart.delete(id);
                if (selectedCartId === id) selectedCartId = null;
            }
            renderCart();
        };
    });
}

function selectCartRelative(direction){
    const ids = [...cart.keys()];
    if (!ids.length) return;

    let index = ids.indexOf(String(selectedCartId));
    if (index < 0) index = 0;
    else index = (index + direction + ids.length) % ids.length;

    selectedCartId = ids[index];
    renderCart();
    q(`[data-cart-id="${selectedCartId}"]`)?.scrollIntoView({
        block:'nearest'
    });
}

function changeSelectedQty(delta){
    if (!selectedCartId || !cart.has(selectedCartId)) return;
    const item = cart.get(selectedCartId);
    const next = item.quantity + delta;
    if (next < 1 || next > item.stock) return;
    item.quantity = next;
    renderCart();
}

function removeSelected(){
    if (!selectedCartId || !cart.has(selectedCartId)) return;
    cart.delete(selectedCartId);
    selectedCartId = null;
    renderCart();
}

function itemDiscount(){
    if (!selectedCartId || !cart.has(selectedCartId)) {
        toast('اختر صنفًا من السلة أولًا.');
        return;
    }
    const item = cart.get(selectedCartId);
    const max = item.price * item.quantity;
    const value = prompt(
        'خصم الصنف من 0 إلى ' + money(max),
        Number(item.lineDiscount || 0).toFixed(3)
    );
    if (value === null) return;

    const discount = Number(value);
    if (!Number.isFinite(discount) || discount < 0 || discount > max) {
        toast('قيمة الخصم غير صالحة.');
        return;
    }
    item.lineDiscount = Number(discount.toFixed(3));
    renderCart();
}

q('#discount').oninput = renderCart;
q('#paymentMethod').onchange = updatePaymentUI;

['cashReceived','mixedCash','mixedCard','mixedTransfer','mixedCashTendered']
    .forEach(id => {
        q('#' + id)?.addEventListener('input', updatePaymentUI);
    });

function updatePaymentUI(){
    const method = q('#paymentMethod').value;
    const total = currentTotal();

    q('#cashPaymentPanel').style.display = method === 'cash' ? '' : 'none';
    q('#cardPaymentPanel').style.display = method === 'card' ? '' : 'none';
    q('#transferPaymentPanel').style.display = method === 'transfer' ? '' : 'none';
    q('#mixedPaymentPanel').style.display = method === 'mixed' ? '' : 'none';

    const received = Number(q('#cashReceived').value || 0);
    q('#changeDue').textContent = money(Math.max(received - total, 0));

    const mixedSum =
        Number(q('#mixedCash').value || 0)
        + Number(q('#mixedCard').value || 0)
        + Number(q('#mixedTransfer').value || 0);

    q('#mixedRemaining').textContent = money(total - mixedSum);
}

function buildPaymentInputs(){
    const holder = q('#hiddenPayments');
    holder.innerHTML = '';

    const method = q('#paymentMethod').value;
    const total = currentTotal();
    let payments = [];

    if (method === 'cash') {
        const received = Number(q('#cashReceived').value || total);
        if (received < total) {
            throw new Error('المبلغ النقدي المستلم أقل من إجمالي الفاتورة.');
        }
        payments.push({
            payment_method:'cash',
            amount:total,
            tendered_amount:received
        });
    }

    if (method === 'card') {
        payments.push({
            payment_method:'card',
            amount:total,
            reference:q('#cardReference').value.trim()
        });
    }

    if (method === 'transfer') {
        payments.push({
            payment_method:'bank_transfer',
            amount:total,
            reference:q('#transferReference').value.trim()
        });
    }

    if (method === 'mixed') {
        const cash = Number(q('#mixedCash').value || 0);
        const card = Number(q('#mixedCard').value || 0);
        const transfer = Number(q('#mixedTransfer').value || 0);
        const sum = Number((cash + card + transfer).toFixed(3));

        if (Math.abs(sum - total) > 0.0005) {
            throw new Error(
                'مجموع الدفعات المختلطة يجب أن يساوي إجمالي الفاتورة.'
            );
        }

        if (cash > 0) {
            const tendered = Number(q('#mixedCashTendered').value || cash);
            if (tendered < cash) {
                throw new Error('النقد المستلم أقل من الجزء النقدي.');
            }
            payments.push({
                payment_method:'cash',
                amount:cash,
                tendered_amount:tendered
            });
        }
        if (card > 0) {
            payments.push({
                payment_method:'card',
                amount:card,
                reference:q('#mixedReference').value.trim()
            });
        }
        if (transfer > 0) {
            payments.push({
                payment_method:'bank_transfer',
                amount:transfer,
                reference:q('#mixedReference').value.trim()
            });
        }
    }

    payments.forEach((payment, index) => {
        Object.entries(payment).forEach(([key, value]) => {
            holder.insertAdjacentHTML('beforeend', `
                <input type="hidden"
                    name="payments[${index}][${key}]"
                    value="${escapeHtml(value)}">
            `);
        });
    });
}

async function api(url, options = {}){
    const response = await fetch(url, {
        headers:{
            'Accept':'application/json',
            'Content-Type':'application/json',
            'X-CSRF-TOKEN':csrf,
            ...(options.headers || {})
        },
        ...options
    });

    const data = await response.json().catch(() => ({}));

    if (!response.ok) {
        const errors = data.errors
            ? Object.values(data.errors).flat().join('\n')
            : (data.message || 'تعذر تنفيذ العملية.');
        throw new Error(errors);
    }
    return data;
}

function currentCartPayload(){
    return [...cart.values()].map(item => ({
        product_variant_id:Number(item.id),
        quantity:Number(item.quantity),
        unit_price:Number(item.price),
        line_discount:Number(item.lineDiscount || 0)
    }));
}

async function holdCurrentSale(){
    if (!cart.size) {
        toast('لا توجد أصناف لتعليقها.');
        return;
    }

    const data = await api(routes.hold, {
        method:'POST',
        body:JSON.stringify({
            items:currentCartPayload(),
            customer_id:q('#customerId').value || null,
            customer_name:q('#customerName').value || null,
            customer_phone:q('#customerPhone').value || null,
            discount_amount:Number(q('#discount').value || 0),
            notes:q('textarea[name="notes"]').value || null
        })
    });

    newSale(false);
    toast('تم تعليق الفاتورة: ' + data.held_sale.hold_number);
    refreshHeldCount();
}

function setHeldBadge(count){
    count = Number(count || 0);
    qa('[data-shortcut-action="held"]').forEach(btn => {
        let badge = btn.querySelector('.held-badge');
        if (!badge) {
            badge = document.createElement('span');
            badge.className = 'held-badge';
            btn.appendChild(badge);
        }
        badge.textContent = count > 99 ? '99+' : String(count);
        badge.style.display = count > 0 ? 'flex' : 'none';
        btn.title = count > 0 ? `الفواتير المعلقة (${count})` : 'الفواتير المعلقة';
    });
}

async function refreshHeldCount(){
    try {
        const data = await api(routes.held);
        setHeldBadge((data.held_sales || []).length);
    } catch (e) { /* العداد اختياري */ }
}

async function openHeld(){
    const data = await api(routes.held);
    setHeldBadge((data.held_sales || []).length);
    const box = q('#heldList');
    box.innerHTML = '';

    if (!data.held_sales.length) {
        box.innerHTML = '<div class="empty">لا توجد فواتير معلقة.</div>';
    }

    data.held_sales.forEach(sale => {
        const row = document.createElement('div');
        row.className = 'modal-item';
        row.innerHTML = `
            <div>
                <strong>${escapeHtml(sale.hold_number)}</strong>
                <div class="small-help">
                    ${escapeHtml(sale.customer_name || 'عميل نقدي')}
                    · ${money(sale.total)} ر.ع
                </div>
            </div>
            <button type="button">استرجاع</button>
        `;
        row.querySelector('button').onclick = () => resumeHeld(sale.id);
        box.appendChild(row);
    });

    showModal('heldModal');
}

async function resumeHeld(id){
    const data = await api(`${routes.heldResumeBase}/${id}/resume`);
    const sale = data.held_sale;

    cart.clear();
    sale.items.forEach(item => {
        const variant = item.variant || {};
        const product = variant.product || {};
        cart.set(String(item.product_variant_id), {
            id:String(item.product_variant_id),
            name:product.name_ar || 'منتج',
            sku:variant.sku || '',
            price:Number(item.unit_price || 0),
            stock:Number(variant.stock_quantity || item.quantity || 1),
            quantity:Number(item.quantity || 1),
            lineDiscount:Number(item.line_discount || 0)
        });
    });

    q('#customerId').value = sale.customer_id || '';
    q('#customerName').value = sale.customer_name || '';
    q('#customerPhone').value = sale.customer_phone || '';
    q('#discount').value = sale.discount_amount || 0;
    q('textarea[name="notes"]').value = sale.notes || '';
    q('#heldSaleId').value = sale.id;

    hideModal('heldModal');
    renderCart();
    toast('تم تحميل الفاتورة المعلقة.');
    refreshHeldCount();
}

async function openCustomers(){
    q('#customerQuery').value = '';
    q('#customerList').innerHTML =
        '<div class="small-help">اكتب اسم العميل أو رقم الهاتف.</div>';
    showModal('customerModal');
    await searchCustomers();
}

async function searchCustomers(){
    const query = q('#customerQuery').value.trim();
    const url = routes.customers + '?q=' + encodeURIComponent(query);
    const data = await api(url);
    const box = q('#customerList');
    box.innerHTML = '';

    data.customers.forEach(customer => {
        const row = document.createElement('div');
        row.className = 'modal-item';
        row.innerHTML = `
            <div>
                <strong>${escapeHtml(customer.name || '')}</strong>
                <div class="small-help">
                    ${escapeHtml(customer.phone || '')}
                    ${customer.email ? ' · ' + escapeHtml(customer.email) : ''}
                </div>
            </div>
            <button type="button">اختيار</button>
        `;
        row.querySelector('button').onclick = () => {
            q('#customerId').value = customer.id;
            q('#customerName').value = customer.name || '';
            q('#customerPhone').value = customer.phone || '';
            hideModal('customerModal');
            toast('تم اختيار العميل.');
        };
        box.appendChild(row);
    });

    if (!data.customers.length) {
        box.innerHTML = '<div class="empty">لا توجد نتائج.</div>';
    }
}

async function openSaleItems(saleId, saleNumber){
    const body = q('#saleItemsBody');
    q('#saleItemsTitle').textContent = 'تفاصيل العملية ' + (saleNumber || '');
    q('#saleItemsReceipt').onclick = () => { hideModal('saleItemsModal'); openReceipt(saleId); };
    body.innerHTML = '<div class="small-help">جاري التحميل...</div>';
    showModal('saleItemsModal');
    try {
        const res = await api(`${routes.saleBase}/${saleId}/details`);
        const items = (res.sale && res.sale.items) || [];
        if (!items.length) {
            body.innerHTML = '<div class="empty">لا توجد أصناف.</div>';
            return;
        }
        let total = 0;
        body.innerHTML = items.map(item => {
            const qty = Number(item.quantity || 0);
            const unit = Number(item.unit_price || 0);
            const line = item.line_total !== undefined && item.line_total !== null
                ? Number(item.line_total) : qty * unit;
            total += line;
            const variant = [item.color_name_ar, item.size].filter(Boolean).join(' / ');
            const returned = Number(item.returned_quantity || 0);
            return `
                <div class="sale-item-line">
                    <div>
                        <strong>${escapeHtml(item.product_name_ar || 'منتج')}</strong>
                        ${variant ? `<div class="small-help">${escapeHtml(variant)}</div>` : ''}
                        ${returned > 0 ? `<div class="small-help">مرتجع: ${returned}</div>` : ''}
                    </div>
                    <div class="small-help">${qty} × ${money(unit)} = <strong>${money(line)} ر.ع</strong></div>
                </div>`;
        }).join('') + `<div class="sale-item-line"><strong>مجموع الأصناف</strong><strong>${money(total)} ر.ع</strong></div>`;
    } catch (e) {
        body.innerHTML = '<div class="empty">تعذر تحميل التفاصيل: ' + escapeHtml(e.message || '') + '</div>';
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', refreshHeldCount);
} else {
    refreshHeldCount();
}

document.addEventListener('click', e => {
    const row = e.target.closest('.recent-sale-row');
    if (row) openSaleItems(row.dataset.saleId, row.dataset.saleNumber);
});

async function openHistory(mode = null){
    activeReturnMode = mode || 'refund';
    const data = await api(routes.history);
    const box = q('#historyList');
    box.innerHTML = '';

    data.sales.forEach(sale => {
        const wrap = document.createElement('div');
        wrap.className = 'sale-wrap';

        const row = document.createElement('div');
        row.className = 'modal-item sale-row';
        row.style.cursor = 'pointer';
        row.innerHTML = `
            <div>
                <strong>${escapeHtml(sale.sale_number)}</strong>
                <div class="small-help">
                    ${escapeHtml(sale.customer_name || 'عميل نقدي')}
                    · ${money(sale.total)} ر.ع
                    · ${escapeHtml(sale.status)}
                </div>
            </div>
            <div class="toolbar-mini">
                <button type="button" data-op="details">التفاصيل ▾</button>
                <button type="button" data-op="receipt">إيصال</button>
                <button type="button" data-op="share">مشاركة</button>
                <button type="button" data-op="return">
                    ${activeReturnMode === 'exchange' ? 'استبدال' : 'مرتجع'}
                </button>
            </div>
        `;

        const details = document.createElement('div');
        details.className = 'sale-details';
        details.style.display = 'none';

        let loaded = false;
        const toggleDetails = async () => {
            const open = details.style.display === 'none';
            details.style.display = open ? 'block' : 'none';
            row.querySelector('[data-op="details"]').textContent =
                open ? 'التفاصيل ▴' : 'التفاصيل ▾';
            if (!open || loaded) return;

            details.innerHTML = '<div class="small-help">جاري التحميل...</div>';
            try {
                const res = await api(`${routes.saleBase}/${sale.id}/details`);
                const items = (res.sale && res.sale.items) || [];
                if (!items.length) {
                    details.innerHTML = '<div class="small-help">لا توجد أصناف.</div>';
                } else {
                    details.innerHTML = items.map(item => {
                        const qty = Number(item.quantity || 0);
                        const unit = Number(item.unit_price || 0);
                        const lineTotal = item.line_total !== undefined && item.line_total !== null
                            ? Number(item.line_total)
                            : qty * unit;
                        const variant = [item.color_name_ar, item.size]
                            .filter(Boolean).join(' / ');
                        const returned = Number(item.returned_quantity || 0);
                        return `
                            <div class="sale-item-line">
                                <div>
                                    <strong>${escapeHtml(item.product_name_ar || 'منتج')}</strong>
                                    ${variant ? `<div class="small-help">${escapeHtml(variant)}</div>` : ''}
                                    ${returned > 0 ? `<div class="small-help">مرتجع: ${returned}</div>` : ''}
                                </div>
                                <div class="small-help">
                                    ${qty} × ${money(unit)} = <strong>${money(lineTotal)} ر.ع</strong>
                                </div>
                            </div>`;
                    }).join('');
                }
                loaded = true;
            } catch (e) {
                details.innerHTML = '<div class="small-help">تعذر تحميل التفاصيل: ' + escapeHtml(e.message || '') + '</div>';
            }
        };

        row.onclick = toggleDetails;
        row.querySelector('[data-op="details"]').onclick =
            (e) => { e.stopPropagation(); toggleDetails(); };
        row.querySelector('[data-op="receipt"]').onclick =
            (e) => { e.stopPropagation(); openReceipt(sale.id); };
        row.querySelector('[data-op="share"]').onclick =
            (e) => { e.stopPropagation(); shareSale(sale.id, e.currentTarget); };
        row.querySelector('[data-op="return"]').onclick =
            (e) => { e.stopPropagation(); openReturnSale(sale.id, activeReturnMode); };

        wrap.appendChild(row);
        wrap.appendChild(details);
        box.appendChild(wrap);
    });

    if (!data.sales.length) {
        box.innerHTML = '<div class="empty">لا توجد عمليات بيع.</div>';
    }
    showModal('historyModal');
}

async function openReturnSale(saleId, mode){
    const data = await api(`${routes.saleBase}/${saleId}/details`);
    const sale = data.sale;

    q('#returnSaleId').value = sale.id;
    q('#returnMode').value = mode;
    q('#returnTitle').textContent =
        mode === 'exchange' ? 'استبدال أصناف' : 'مرتجع';

    const box = q('#returnItems');
    box.innerHTML = '';

    sale.items.forEach(item => {
        const returnable = Math.max(
            Number(item.quantity || 0)
            - Number(item.returned_quantity || 0),
            0
        );
        if (returnable <= 0) return;

        const row = document.createElement('div');
        row.className = 'modal-item';
        row.innerHTML = `
            <div style="flex:1">
                <strong>${escapeHtml(item.product_name_ar || 'منتج')}</strong>
                <div class="small-help">
                    المباع: ${item.quantity}
                    · المتاح للمرتجع: ${returnable}
                    · ${money(item.unit_price)} ر.ع
                </div>
                <div class="payment-grid" style="margin-top:8px">
                    <div class="field">
                        <label>الكمية</label>
                        <input class="return-qty"
                            data-item-id="${item.id}"
                            type="number" min="0" max="${returnable}"
                            value="0">
                    </div>
                    <div class="field">
                        <label>المخزون</label>
                        <select class="return-stock"
                            data-item-id="${item.id}">
                            <option value="restock">إعادة للمخزون</option>
                            <option value="damaged">تالف</option>
                            <option value="no_stock_change">بدون تغيير</option>
                        </select>
                    </div>
                </div>
            </div>
        `;
        box.appendChild(row);
    });

    hideModal('historyModal');
    showModal('returnModal');
}

async function submitReturn(){
    const saleId = q('#returnSaleId').value;
    const mode = q('#returnMode').value;

    const items = qa('.return-qty')
        .map(input => {
            const qty = Number(input.value || 0);
            if (qty <= 0) return null;
            const id = input.dataset.itemId;
            return {
                pos_sale_item_id:Number(id),
                quantity:qty,
                stock_action:q(`.return-stock[data-item-id="${id}"]`).value
            };
        })
        .filter(Boolean);

    if (!items.length) {
        toast('اختر كمية للمرتجع.');
        return;
    }

    const refundMethod = mode === 'exchange'
        ? 'none'
        : q('#refundMethod').value;

    const data = await api(`${routes.saleBase}/${saleId}/return`, {
        method:'POST',
        body:JSON.stringify({
            return_type:mode,
            refund_method:refundMethod,
            deduction_amount:Number(q('#returnDeduction').value || 0),
            reason:q('#returnReason').value || null,
            items
        })
    });

    hideModal('returnModal');

    if (mode === 'exchange') {
        q('#exchangeParentSaleId').value = saleId;
        toast('تم تسجيل الأصناف المستبدلة. أضف الأصناف الجديدة الآن.');
    } else {
        toast(data.message || 'تم المرتجع.');
    }
}

async function shareSale(id, btn){
    const old = btn ? btn.textContent : '';
    if (btn) { btn.disabled = true; btn.textContent = '...'; }
    try {
        const data = await api(`${routes.saleBase}/${id}/share`);
        if (navigator.share) {
            try {
                await navigator.share({ title: 'فاتورة لمسة أنوثة', text: data.text });
                return;
            } catch (err) {
                if (err && err.name === 'AbortError') { return; }
            }
        }
        if (navigator.clipboard && navigator.clipboard.writeText) {
            try { await navigator.clipboard.writeText(data.text); toast('تم نسخ رسالة الفاتورة، ألصقيها في أي تطبيق.'); } catch (err) {}
        }
        window.open(data.whatsapp, '_blank');
    } catch (err) {
        toast('تعذّرت مشاركة الفاتورة.');
    } finally {
        if (btn) { btn.disabled = false; btn.textContent = old; }
    }
}

function openReceipt(id){
    lastSaleId = id;
    window.open(
        `${routes.saleBase}/${id}/receipt`,
        '_blank',
        'width=460,height=760'
    );
}

async function printLastReceipt(){
    if (!lastSaleId) {
        toast('لا توجد فاتورة أخيرة للطباعة.');
        return;
    }
    const data = await api(
        `${routes.saleBase}/${lastSaleId}/receipt/print`,
        {method:'POST', body:JSON.stringify({})}
    );
    window.open(data.receipt_url, '_blank', 'width=460,height=760');
}

async function openDrawer(){
    await api(routes.drawer, {
        method:'POST',
        body:JSON.stringify({
            reason:'فتح درج النقد من اختصار POS'
        })
    });
    toast('تم تسجيل طلب فتح درج النقد.');
}

function newSale(confirmFirst = true){
    if (
        confirmFirst
        && cart.size
        && !confirm('مسح الفاتورة الحالية وبدء فاتورة جديدة؟')
    ) {
        return;
    }

    cart.clear();
    selectedCartId = null;
    q('#customerId').value = '';
    q('#customerName').value = '';
    q('#customerPhone').value = '';
    q('#heldSaleId').value = '';
    q('#exchangeParentSaleId').value = '';
    q('#discount').value = '0';
    q('textarea[name="notes"]').value = '';
    if (q('#saleDate')) q('#saleDate').value = '';
    q('#paymentMethod').value = 'cash';
    q('#cashReceived').value = '';
    q('#mixedCash').value = '0';
    q('#mixedCard').value = '0';
    q('#mixedTransfer').value = '0';
    q('#mixedCashTendered').value = '0';
    renderCart();
}

function editQuantity(){
    if (!selectedCartId || !cart.has(selectedCartId)) {
        toast('اختر صنفًا أولًا.');
        return;
    }
    const item = cart.get(selectedCartId);
    const value = prompt(
        'الكمية من 1 إلى ' + item.stock,
        item.quantity
    );
    if (value === null) return;
    const qty = Number(value);
    if (!Number.isInteger(qty) || qty < 1 || qty > item.stock) {
        toast('الكمية غير صالحة.');
        return;
    }
    item.quantity = qty;
    renderCart();
}

function runShortcut(action){
    const actions = {
        search:() => {
            q('#productSearch').focus();
            q('#productSearch').select();
        },
        barcode:() => {
            q('#productSearch').focus();
            q('#productSearch').select();
        },
        customer:openCustomers,
        hold:holdCurrentSale,
        held:openHeld,
        discount:() => {
            q('#discount').focus();
            q('#discount').select();
        },
        cash:() => {
            q('#paymentMethod').value='cash';
            updatePaymentUI();
            q('#cashReceived').focus();
        },
        card:() => {
            q('#paymentMethod').value='card';
            updatePaymentUI();
            q('#cardReference').focus();
        },
        mixed:() => {
            q('#paymentMethod').value='mixed';
            updatePaymentUI();
            q('#mixedCash').focus();
        },
        return:() => openHistory('refund'),
        exchange:() => openHistory('exchange'),
        print:printLastReceipt,
        drawer:openDrawer,
        new:() => newSale(true),
        history:() => openHistory(null),
        itemDiscount,
        invoiceDiscount:() => {
            q('#discount').focus();
            q('#discount').select();
        },
        quantity:editQuantity,
        complete:() => {
            if (!q('#submitSale').disabled) q('#saleForm').requestSubmit();
        }
    };
    actions[action]?.();
}

qa('[data-shortcut-action]').forEach(button => {
    button.onclick = () => runShortcut(button.dataset.shortcutAction);
});

document.addEventListener('keydown', event => {
    const key = event.key;
    const lower = key.toLowerCase();
    const tag = document.activeElement?.tagName?.toLowerCase();
    const typing = ['input','textarea','select'].includes(tag);

    if (key === 'Escape') {
        qa('.modal-backdrop.show').forEach(modal =>
            modal.classList.remove('show')
        );
        return;
    }

    if (event.ctrlKey && event.shiftKey && lower === 'd') {
        event.preventDefault(); runShortcut('invoiceDiscount'); return;
    }

    if (event.ctrlKey) {
        const ctrlMap = {
            b:'barcode',
            p:'print',
            h:'history',
            c:'customer',
            d:'itemDiscount',
            q:'quantity',
            r:'return',
            e:'exchange',
            s:'hold',
            l:'held'
        };
        if (ctrlMap[lower]) {
            event.preventDefault();
            runShortcut(ctrlMap[lower]);
            return;
        }
        if (key === 'Enter') {
            event.preventDefault();
            runShortcut('complete');
            return;
        }
    }

    if (event.altKey) {
        const altMap = {
            '1':'cash',
            '2':'card',
            '3':() => {
                q('#paymentMethod').value='transfer';
                updatePaymentUI();
                q('#transferReference').focus();
            }
        };
        if (altMap[key]) {
            event.preventDefault();
            typeof altMap[key] === 'function'
                ? altMap[key]()
                : runShortcut(altMap[key]);
            return;
        }
    }

    if (!typing) {
        if (key === 'ArrowUp') {
            event.preventDefault(); selectCartRelative(-1); return;
        }
        if (key === 'ArrowDown') {
            event.preventDefault(); selectCartRelative(1); return;
        }
        if (key === 'Delete') {
            event.preventDefault(); removeSelected(); return;
        }
        if (key === '+' || key === '=') {
            event.preventDefault(); changeSelectedQty(1); return;
        }
        if (key === '-') {
            event.preventDefault(); changeSelectedQty(-1); return;
        }

        const fMap = {
            F1:'search',
            F2:'customer',
            F3:'hold',
            F4:'held',
            F5:'discount',
            F6:'cash',
            F7:'card',
            F8:'mixed',
            F9:'return',
            F10:'print',
            F11:'drawer',
            F12:'new'
        };
        if (fMap[key]) {
            event.preventDefault();
            runShortcut(fMap[key]);
        }
    }
});

q('#customerQuery').addEventListener('input', () => {
    clearTimeout(window.__customerSearch);
    window.__customerSearch = setTimeout(searchCustomers, 250);
});

// تتبع حالة موافقة الدفع الإلكتروني
let _cardApproved = false;
/* _thawaniPollTimer معرّف في سكربت الدفع البنكي أدناه */

q('#saleForm').onsubmit = event => {
    const hasOpenShift = @json((bool)$openShift);

    if (!hasOpenShift) {
        event.preventDefault();
        alert('افتح وردية كاشير أولًا.');
        return;
    }

    if (cart.size === 0) {
        event.preventDefault();
        alert('أضف منتجًا واحدًا على الأقل.');
        return;
    }

    // ── اعتراض الدفع بالبطاقة ──────────────────────────
    const method = q('#paymentMethod').value;
    if (method === 'card' && !_cardApproved) {
        event.preventDefault();
        openCardPayModal();
        return;
    }

    try {
        buildPaymentInputs();
    } catch (error) {
        event.preventDefault();
        alert(error.message);
    }
};

function showModal(id){ q('#' + id).classList.add('show'); }
function hideModal(id){ q('#' + id).classList.remove('show'); }

qa('[data-modal-close]').forEach(button => {
    button.onclick = () => hideModal(button.dataset.modalClose);
});

/* إغلاق النوافذ عبر تفويض الأحداث: يعمل حتى لو كانت النافذة معرّفة بعد هذا السكربت */
document.addEventListener('click', event => {
    const closeBtn = event.target.closest('[data-modal-close]');
    if (closeBtn) {
        hideModal(closeBtn.dataset.modalClose);
        return;
    }
    if (event.target.classList && event.target.classList.contains('modal-backdrop')) {
        event.target.classList.remove('show');
    }
});
qa('.modal-backdrop').forEach(backdrop => {
    backdrop.addEventListener('click', event => {
        if (event.target === backdrop) backdrop.classList.remove('show');
    });
});

q('#submitReturn').onclick = submitReturn;

/* ════════════════════════════════════════════════════
   إضافة منتج جديد سريع من POS
════════════════════════════════════════════════════ */
q('#btn-quick-add')?.addEventListener('click', () => {
    q('#qa-name').value   = '';
    q('#qa-price').value  = '';
    q('#qa-stock').value  = '0';
    q('#qa-sku').value    = '';
    q('#qa-cost').value   = '';
    q('#qa-category').value = '';
    q('#qa-error').style.display = 'none';
    q('#qa-submit').disabled    = false;
    q('#qa-submit').textContent = '✅ حفظ المنتج';
    showModal('quickAddModal');
    setTimeout(() => q('#qa-name')?.focus(), 80);
});

q('#qa-submit')?.addEventListener('click', async () => {
    const name  = q('#qa-name').value.trim();
    const price = q('#qa-price').value;
    const stock = q('#qa-stock').value;

    q('#qa-error').style.display = 'none';
    if (!name)                    { showQaError('اسم المنتج مطلوب'); return; }
    if (price === '' || Number(price) < 0) { showQaError('السعر مطلوب'); return; }

    try {
        q('#qa-submit').disabled    = true;
        q('#qa-submit').textContent = '⏳ جارٍ الحفظ...';

        const data = await api(routes.quickAdd, {
            method: 'POST',
            body: JSON.stringify({
                name_ar:        name,
                price:          Number(price),
                stock_quantity: Number(stock || 0),
                sku:            q('#qa-sku').value.trim()  || null,
                cost_price:     q('#qa-cost').value        ? Number(q('#qa-cost').value) : null,
                category_id:    q('#qa-category').value    || null,
            })
        });

        // أدرج بطاقة المنتج الجديد في الشبكة
        const grid    = q('#products');
        const emptyEl = grid.querySelector('.empty');
        if (emptyEl) emptyEl.remove();

        grid.insertAdjacentHTML('afterbegin', buildQuickProductCard(data.variant));

        const addBtn = grid.firstElementChild?.querySelector('.add');
        if (addBtn) addBtn.addEventListener('click', () => addButtonToCart(addBtn));

        hideModal('quickAddModal');
        toast('✅ ' + data.message);
    } catch (e) {
        showQaError(e.message);
        q('#qa-submit').disabled    = false;
        q('#qa-submit').textContent = '✅ حفظ المنتج';
    }
});

function showQaError(msg) {
    const el = q('#qa-error');
    el.textContent  = '⚠ ' + msg;
    el.style.display = 'block';
}

function buildQuickProductCard(v) {
    const price = Number(v.price || 0).toFixed(3);
    const stock = Number(v.stock_quantity || 0);
    return `
        <article class="product"
            data-search="${escapeHtml(v.search_text)}"
            data-sku="${escapeHtml((v.sku || '').toLowerCase())}"
            data-stock="${stock}">
            <div class="product-image">
                <div class="img-placeholder">
                    <div class="ico">🛍️</div>
                    <div class="lbl">${escapeHtml(v.name)}</div>
                </div>
            </div>
            <div class="product-body">
                <h3>${escapeHtml(v.name)}</h3>
                <div class="product-row">
                    <span class="price">${price} ر.ع</span>
                    <button class="add" type="button"
                        data-id="${v.id}"
                        data-name="${escapeHtml(v.name)}"
                        data-sku="${escapeHtml(v.sku || '')}"
                        data-price="${v.price}"
                        data-stock="${stock}"
                        ${stock <= 0 ? 'disabled' : ''}>إضافة</button>
                </div>
            </div>
        </article>`;
}

/* ════════════════════════════════════════════════════
   إضافة مخزون لمنتج موجود من POS
════════════════════════════════════════════════════ */
q('#btn-quick-restock')?.addEventListener('click', () => {
    q('#rs-search').value  = '';
    q('#rs-results').innerHTML = '';
    q('#rs-selected-info').style.display = 'none';
    q('#rs-variant-id').value = '';
    q('#rs-qty').value   = '1';
    q('#rs-notes').value = '';
    q('#rs-submit').disabled    = true;
    q('#rs-submit').textContent = '📦 إضافة للمخزون';
    q('#rs-error').style.display = 'none';
    showModal('quickRestockModal');
    setTimeout(() => q('#rs-search')?.focus(), 80);
});

q('#rs-search')?.addEventListener('input', () => {
    clearTimeout(window.__rsSearch);
    window.__rsSearch = setTimeout(doRestockSearch, 260);
});

async function doRestockSearch() {
    const val = q('#rs-search').value.trim();
    const box = q('#rs-results');
    if (!val) { box.innerHTML = ''; return; }

    try {
        const data = await api(routes.variantsSearch + '?q=' + encodeURIComponent(val));
        box.innerHTML = '';

        if (!data.variants.length) {
            box.innerHTML = '<div class="empty">لا توجد نتائج.</div>';
            return;
        }

        data.variants.forEach(v => {
            const row = document.createElement('div');
            row.className = 'modal-item';
            row.innerHTML = `
                <div>
                    <strong>${escapeHtml(v.name)}</strong>
                    <div class="small-help">
                        ${v.sku ? 'SKU: ' + escapeHtml(v.sku) + ' &middot; ' : ''}
                        المخزون الحالي: <strong>${v.stock}</strong>
                        &middot; ${Number(v.price || 0).toFixed(3)} ر.ع
                    </div>
                </div>
                <button type="button">اختيار</button>
            `;
            row.querySelector('button').addEventListener('click', () => selectRestockVariant(v));
            box.appendChild(row);
        });
    } catch (e) { /* silent */ }
}

function selectRestockVariant(v) {
    q('#rs-variant-id').value       = v.id;
    q('#rs-selected-name').textContent  = v.name;
    q('#rs-selected-stock').textContent = v.stock;
    q('#rs-selected-info').style.display = 'block';
    q('#rs-results').innerHTML = '';
    q('#rs-search').value  = v.name;
    q('#rs-submit').disabled = false;
    q('#rs-qty').focus();
    q('#rs-qty').select();
}

q('#rs-submit')?.addEventListener('click', async () => {
    const variantId = q('#rs-variant-id').value;
    const qty       = Number(q('#rs-qty').value || 0);

    q('#rs-error').style.display = 'none';
    if (!variantId) { showRsError('اختر منتجاً أولاً'); return; }
    if (qty < 1)    { showRsError('الكمية يجب أن تكون 1 على الأقل'); return; }

    try {
        q('#rs-submit').disabled    = true;
        q('#rs-submit').textContent = '⏳ جارٍ الحفظ...';

        const data = await api(routes.restock, {
            method: 'POST',
            body: JSON.stringify({
                variant_id: Number(variantId),
                quantity:   qty,
                notes:      q('#rs-notes').value.trim() || null,
            })
        });

        updateProductCardStock(data.variant_id, data.new_stock);
        hideModal('quickRestockModal');
        toast('✅ ' + data.message);
    } catch (e) {
        showRsError(e.message);
        q('#rs-submit').disabled    = false;
        q('#rs-submit').textContent = '📦 إضافة للمخزون';
    }
});

function showRsError(msg) {
    const el = q('#rs-error');
    el.textContent  = '⚠ ' + msg;
    el.style.display = 'block';
}

function updateProductCardStock(variantId, newStock) {
    const addBtn = document.querySelector(`.add[data-id="${variantId}"]`);
    if (!addBtn) return;
    const card = addBtn.closest('.product');
    if (card) card.dataset.stock = newStock;
    addBtn.dataset.stock = newStock;
    addBtn.disabled      = newStock <= 0;
    const stockEl = card?.querySelector('.lamsa-stock');
    if (stockEl) stockEl.textContent = newStock <= 0 ? 'غير متوفر' : 'المتوفر: ' + newStock;
}

function escapeHtml(value){
    return String(value ?? '')
        .replaceAll('&','&amp;')
        .replaceAll('<','&lt;')
        .replaceAll('>','&gt;')
        .replaceAll('"','&quot;')
        .replaceAll("'","&#039;");
}

applyTheme();
renderCart();
</script>


<!-- QR library -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<script>
/* ════════════════════════════════════════════════════
   منطق مودال الدفع البنكي
════════════════════════════════════════════════════ */
let _thawaniSessionId   = null;
let _thawaniPollTimer   = null;
let _thawaniCountdown   = null;
let _thawaniSecondsLeft = 600; // 10 min

function openCardPayModal() {
    // Reset state
    _cardApproved          = false;
    _thawaniSessionId      = null;
    clearInterval(_thawaniPollTimer);
    clearInterval(_thawaniCountdown);

    const total = currentTotal();
    q('#cpayAmount').textContent        = money(total) + ' ر.ع';
    q('#cpayManualAmount').textContent  = money(total) + ' ر.ع';

    // Reset QR pane
    q('#cpay-qr-canvas').innerHTML = '';
    q('#cpayStatus').className     = 'cpay-qr-status';
    q('#cpayStatusDot').textContent = '⏳';
    q('#cpayStatusText').textContent = 'اضغط "توليد QR" لبدء عملية الدفع';
    q('#cpayTimer').textContent   = '';
    q('#cpayErr').style.display   = 'none';
    q('#cpayLinkRow').style.display = 'none';
    q('#cpayGenBtn').disabled     = false;
    q('#cpayGenBtn').textContent  = '📲 توليد رمز QR للدفع';

    // Reset manual pane
    q('#cpayApprovalCode').value  = '';
    q('#cpayCardScheme').value    = '';
    q('#cpayLast4').value         = '';
    q('#cpayManualErr').style.display = 'none';

    // Default tab
    cpaySelectTab('thawani');

    showModal('cardPayModal');
}

function cpaySelectTab(tab) {
    qa('.cpay-tab').forEach(t => t.classList.remove('active'));
    qa('.cpay-pane').forEach(p => p.classList.remove('active'));
    document.querySelector(`[data-cpay-tab="${tab}"]`)?.classList.add('active');
    q(`#cpayPane-${tab}`)?.classList.add('active');

    // Stop polling when switching away from thawani
    if (tab !== 'thawani') {
        clearInterval(_thawaniPollTimer);
        clearInterval(_thawaniCountdown);
    }
}

qa('.cpay-tab').forEach(tab => {
    tab.addEventListener('click', () => cpaySelectTab(tab.dataset.cpayTab));
});

q('#cardPayClose').addEventListener('click', () => {
    clearInterval(_thawaniPollTimer);
    clearInterval(_thawaniCountdown);
    hideModal('cardPayModal');
});

/* ── Thawani: توليد QR ──────────────────────────── */
q('#cpayGenBtn').addEventListener('click', async () => {
    const btn = q('#cpayGenBtn');
    btn.disabled    = true;
    btn.textContent = '⌛ جاري الإنشاء...';
    q('#cpayErr').style.display = 'none';

    const total = currentTotal();
    const ref   = 'POS-' + Date.now();

    try {
        const data = await api(routes.thawaniSession, {
            method: 'POST',
            body: JSON.stringify({ amount: total, reference: ref })
        });

        if (!data.ok) throw new Error(data.message || 'فشل إنشاء الجلسة');

        _thawaniSessionId = data.session_id;

        // Render QR
        q('#cpay-qr-canvas').innerHTML = '';
        new QRCode(q('#cpay-qr-canvas'), {
            text:         data.pay_url,
            width:        200,
            height:       200,
            colorDark:    '#1e3a8a',
            colorLight:   '#ffffff',
            correctLevel: QRCode.CorrectLevel.M,
        });

        // Show link
        q('#cpayLink').href          = data.pay_url;
        q('#cpayLinkRow').style.display = 'block';

        // Update status
        q('#cpayStatusText').textContent = 'في انتظار دفع العميل...';
        btn.textContent = '🔄 إعادة توليد';
        btn.disabled    = false;

        // Start countdown
        _thawaniSecondsLeft = 600;
        clearInterval(_thawaniCountdown);
        _thawaniCountdown = setInterval(() => {
            _thawaniSecondsLeft--;
            const m = Math.floor(_thawaniSecondsLeft / 60);
            const s = _thawaniSecondsLeft % 60;
            q('#cpayTimer').textContent =
                `ينتهي خلال: ${m}:${s.toString().padStart(2,'0')}`;
            if (_thawaniSecondsLeft <= 0) {
                clearInterval(_thawaniCountdown);
                clearInterval(_thawaniPollTimer);
                q('#cpayStatus').className   = 'cpay-qr-status failed';
                q('#cpayStatusText').textContent = 'انتهت صلاحية الرمز. ولّد رمزًا جديدًا.';
                q('#cpayTimer').textContent  = '';
            }
        }, 1000);

        // Start polling
        clearInterval(_thawaniPollTimer);
        _thawaniPollTimer = setInterval(async () => {
            if (!_thawaniSessionId) return;
            try {
                const st = await api(
                    routes.thawaniCheck + '/' + encodeURIComponent(_thawaniSessionId)
                );
                if (st.paid) {
                    clearInterval(_thawaniPollTimer);
                    clearInterval(_thawaniCountdown);
                    q('#cpayStatus').className   = 'cpay-qr-status paid';
                    q('#cpayStatusDot').textContent = '✅';
                    q('#cpayStatusText').textContent = 'تمت عملية الدفع!';
                    q('#cpayTimer').textContent  = '';

                    // Complete the sale
                    setTimeout(() => cpayFinish('thawani', _thawaniSessionId), 1200);
                }
            } catch {}
        }, 3000);

    } catch (err) {
        const errEl = q('#cpayErr');
        errEl.textContent   = err.message;
        errEl.style.display = 'block';
        btn.disabled    = false;
        btn.textContent = '📲 توليد رمز QR للدفع';
    }
});

/* ── بنك مسقط: تأكيد يدوي ──────────────────────── */
q('#cpayConfirmBtn').addEventListener('click', async () => {
    const code = q('#cpayApprovalCode').value.trim().toUpperCase();
    const errEl = q('#cpayManualErr');
    errEl.style.display = 'none';

    if (!code) {
        errEl.textContent   = 'أدخل رمز الموافقة من الجهاز.';
        errEl.style.display = 'block';
        q('#cpayApprovalCode').focus();
        return;
    }

    const btn   = q('#cpayConfirmBtn');
    btn.disabled    = true;
    btn.textContent = '⌛ جاري الحفظ...';

    const total    = currentTotal();
    const last4    = q('#cpayLast4').value.trim();
    const scheme   = q('#cpayCardScheme').value;
    const maskedCard = last4 ? `**** **** **** ${last4}` : null;

    try {
        const data = await api(routes.terminalManual, {
            method: 'POST',
            body: JSON.stringify({
                approval_code: code,
                amount:        total,
                masked_card:   maskedCard,
                card_scheme:   scheme || null,
            })
        });

        if (!data.ok) throw new Error(data.message || 'فشل الحفظ');

        cpayFinish('manual', code);

    } catch (err) {
        errEl.textContent   = err.message;
        errEl.style.display = 'block';
        btn.disabled    = false;
        btn.textContent = '✅ تأكيد الموافقة وإتمام البيع';
    }
});

/* ── إتمام البيع بعد الموافقة ───────────────────── */
function cpayFinish(source, reference) {
    // Set approval reference in card reference input
    q('#cardReference').value = reference;

    // Mark as approved so form submit won't intercept again
    _cardApproved = true;

    // Close modal
    hideModal('cardPayModal');

    // Submit
    setTimeout(() => q('#saleForm').requestSubmit(), 100);
}

/* postMessage من نافذة callback ثواني */
window.addEventListener('message', event => {
    if (event.data?.type === 'thawani_callback' && !event.data.cancelled) {
        // Trigger a quick status check
        if (_thawaniSessionId) {
            api(routes.thawaniCheck + '/' + encodeURIComponent(_thawaniSessionId))
                .then(st => { if (st.paid) cpayFinish('thawani', _thawaniSessionId); })
                .catch(() => {});
        }
    }
});
</script>

<div class="toast-pos" id="posToast"></div>

@include('partials.omr-assets')

<!-- LAMSA INFINITY V6 UI CONTROLLER -->
<script>
(function(){
  function boot(){
    var grid=document.getElementById('products');
    var cart=document.getElementById('lamsaCheckout');
    if(!grid || !cart || grid.dataset.lamsaV6) return;
    grid.dataset.lamsaV6='1';
    var cards=Array.from(grid.querySelectorAll('.product'));
    var groups=new Map();
    cards.forEach(function(card){
      var add=card.querySelector('button.add');
      if(!add)return;
      var img=card.querySelector('.product-image img');
      var key=(add.dataset.name||'')+'|'+(img?img.getAttribute('src'):'');
      if(!groups.has(key))groups.set(key,[]);
      groups.get(key).push(card);
    });
    groups.forEach(function(items){
      if(items.length<2)return;
      var main=items[0],mainAdd=main.querySelector('button.add');
      var row=main.querySelector('.product-row');
      if(!mainAdd||!row)return;
      var variants=items.map(function(card,index){
        var btn=card.querySelector('button.add');
        var meta=card.querySelector('.meta');
        var price=card.querySelector('.price');
        var match=meta?meta.textContent.match(/المقاس\s*:\s*([^\s]+)/):null;
        return {id:btn.dataset.id,name:btn.dataset.name,sku:btn.dataset.sku,
          price:btn.dataset.price,stock:btn.dataset.stock,disabled:btn.disabled,
          label:match?match[1]:(btn.dataset.sku||('خيار '+(index+1))),
          meta:meta?meta.innerHTML:'',priceHtml:price?price.innerHTML:''};
      });
      var choices=document.createElement('div');choices.className='lamsa-variants';
      choices.setAttribute('aria-label','اختر المقاس');
      var stockInfo=document.createElement('div');stockInfo.className='lamsa-stock';var oldStock=main.querySelector('.lamsa-stock-single');if(oldStock)oldStock.remove();
      variants.forEach(function(v){
        var b=document.createElement('button');b.type='button';b.className='lamsa-variant';
        b.textContent=v.label;b.disabled=v.disabled;
        b.setAttribute('aria-pressed','false');
        b.addEventListener('click',function(e){
          e.stopPropagation();
          ['id','name','sku','price','stock'].forEach(function(k){mainAdd.dataset[k]=v[k]||'';});
          mainAdd.disabled=v.disabled;
          var price=main.querySelector('.price'),meta=main.querySelector('.meta');
          if(price)price.innerHTML=v.priceHtml;
          if(meta)meta.innerHTML=v.meta;
          stockInfo.textContent='المتوفر: '+v.stock;
          choices.querySelectorAll('button').forEach(function(c){
            var selected=c===b;c.classList.toggle('active',selected);
            c.setAttribute('aria-pressed',String(selected));
          });
        });
        choices.appendChild(b);
      });
      row.parentNode.insertBefore(choices,row);
      row.parentNode.insertBefore(stockInfo,row);
      main.classList.add('lamsa-grouped');
      items.slice(1).forEach(function(c){c.dataset.lamsaHiddenVariant='1';c.style.display='none';});
      main.dataset.search=items.map(function(c){return c.dataset.search||'';}).join(' ');
      main.dataset.stock=items.some(function(c){return Number(c.dataset.stock||0)>0;})?'1':'0';
      var first=Array.from(choices.children).find(function(b){return !b.disabled;});
      if(first)first.click();else{mainAdd.disabled=true;stockInfo.textContent='غير متوفر';}
    });
    // Ensure original search and stock filters never redisplay hidden size cards.
    var search=document.getElementById('productSearch');
    var filter=document.getElementById('stockFilter');
    function filterCards(){
      var term=(search?search.value:'').trim().toLowerCase();
      var mode=filter?filter.value:'all';
      cards.forEach(function(card){
        if(card.dataset.lamsaHiddenVariant==='1'){card.style.display='none';return;}
        var stock=Number(card.dataset.stock||0);
        var visible=(card.dataset.search||'').toLowerCase().includes(term)
          && (mode==='all'||(mode==='available'&&stock>0)||(mode==='out'&&stock<=0));
        card.style.display=visible?'':'none';
      });
    }
    if(search)search.addEventListener('input',filterCards);
    if(filter)filter.addEventListener('change',filterCards);
    filterCards();
    // A fixed checkout dock on narrow screens; cart contents and payment remain the original form.
    var dock=document.createElement('button');dock.type='button';dock.id='lamSaCartDock';
    dock.innerHTML='<span class="pos-dock-title">🛒 السلة والدفع <small id="posDockQty">0 منتج</small></span><strong id="lamSaDockCount">0.000 ر.ع</strong>';
    document.body.appendChild(dock);
    var close=document.getElementById('posDrawerClose');
    function isMobile(){return window.matchMedia('(max-width:767px)').matches;}
    function openCart(){document.body.classList.add('lamsa-cart-open');if(close)close.focus();}
    function closeCart(){document.body.classList.remove('lamsa-cart-open');dock.focus();}
    dock.addEventListener('click',function(){if(isMobile())openCart();else cart.scrollIntoView({behavior:'smooth'});});
    if(close)close.addEventListener('click',closeCart);
    document.addEventListener('keydown',function(e){if(e.key==='Escape'&&document.body.classList.contains('lamsa-cart-open'))closeCart();});
    document.addEventListener('click',function(e){
      if(!document.body.classList.contains('lamsa-cart-open'))return;
      if(cart.contains(e.target)||dock.contains(e.target))return;
      closeCart();
    });
    window.addEventListener('resize',function(){if(!isMobile())document.body.classList.remove('lamsa-cart-open');});
    function updateDock(){
      var total=document.getElementById('total');
      var count=document.getElementById('cartCount');
      var amount=document.getElementById('lamSaDockCount');
      var qty=document.getElementById('posDockQty');
      if(total&&amount)amount.textContent=total.textContent.trim()+' ر.ع';
      if(count&&qty)qty.textContent=count.textContent.trim();
    }
    updateDock();
    if(window.MutationObserver){
      ['total','cartCount'].forEach(function(id){
        var el=document.getElementById(id);
        if(el)new MutationObserver(updateDock).observe(el,{childList:true,characterData:true,subtree:true});
      });
    }
  }
  if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',boot);
  else boot();
})();
</script>


<!-- LAMSA INFINITY V8 - payment dashboard wiring -->
<script>
(function(){
  function init(){
    var select=document.getElementById('paymentMethod');
    var total=document.getElementById('total');
    var cart=document.getElementById('lamsaCheckout');
    if(!select||!total||!cart)return;
    var buttons=Array.from(cart.querySelectorAll('.v8-method'));
    var ids=['cashReceived','mixedCash','mixedCard','mixedTransfer','mixedCashTendered','discount'];
    var numeric=function(id){var el=document.getElementById(id);return el?Math.max(0,Number(el.value)||0):0};
    var fmt=function(n){return Math.max(0,Number(n)||0).toFixed(3)};
    var set=function(id,v){var el=document.getElementById(id);if(el)el.textContent=v};
    function refresh(){
      var method=select.value;
      buttons.forEach(function(b){b.setAttribute('aria-pressed',String(b.dataset.method===method))});
      var due=Math.max(0,Number(total.textContent.replace(/,/g,''))||0);
      var paid=0,remaining=0,change=false,label='المبلغ المستلم';
      if(method==='cash'){
        paid=numeric('cashReceived');
        remaining=Math.abs(paid-due);
        change=paid>due;
        label='المبلغ النقدي المستلم';
      }else if(method==='mixed'){
        paid=numeric('mixedCash')+numeric('mixedCard')+numeric('mixedTransfer');
        remaining=Math.max(0,due-paid);
        label='المبلغ الموزع للدفع';
      }else{
        paid=due;
        remaining=0;
        label='المبلغ المحدد للدفع';
      }
      set('v8Order',fmt(due));
      set('v8Paid',fmt(paid));
      set('v8Balance',fmt(remaining));
      set('v8PaidLabel',label);
      set('v8BalanceLabel',change?'الباقي للعميل':'المتبقي للدفع');
      var box=cart.querySelector('.v8-balance');if(box)box.classList.toggle('v8-change',change);
    }
    buttons.forEach(function(b){b.addEventListener('click',function(){
      select.value=b.dataset.method;
      select.dispatchEvent(new Event('change',{bubbles:true}));
      refresh();
    })});
    cart.querySelectorAll('.v8-cart-actions [data-shortcut-action]').forEach(function(b){
      b.addEventListener('click',function(){
        if(typeof runShortcut==='function')runShortcut(b.dataset.shortcutAction);
      });
    });
    select.addEventListener('change',refresh);
    ids.forEach(function(id){var el=document.getElementById(id);if(el)el.addEventListener('input',refresh)});
    if(window.MutationObserver){new MutationObserver(refresh).observe(total,{childList:true,characterData:true,subtree:true})}
    refresh();
  }
  if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);
  else init();
})();
</script>

</body>
</html>
