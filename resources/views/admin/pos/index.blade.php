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
   LAMSA POS — Professional Design System
   ════════════════════════════════════════════════════ */
*{box-sizing:border-box;margin:0;padding:0}
:root{
    --red:#C8232B;
    --navy:#0F1D2E;
    --navy2:#1B2E45;
    --bg:#F1F4F8;
    --card:#FFFFFF;
    --text:#1A202C;
    --muted:#6B7A8D;
    --border:#E2E8F0;
    --shadow:0 1px 8px rgba(15,29,46,.07);
    --shadow-md:0 4px 18px rgba(15,29,46,.1);
}
body.dark{
    --bg:#0D1117;--card:#161B22;--text:#E6EDF3;
    --muted:#8B949E;--border:#21262D;
    --shadow:0 1px 8px rgba(0,0,0,.35);
    --shadow-md:0 4px 18px rgba(0,0,0,.45);
}
body{
    font-family:system-ui,-apple-system,'Segoe UI',Tahoma,Arial,sans-serif;
    background:var(--bg);color:var(--text);
}
a{color:inherit;text-decoration:none}
button,input,select,textarea{font:inherit}

/* ── Layout ─────────────────────────────────────────── */
.app{min-height:100vh;display:grid;grid-template-columns:230px 1fr}

/* ── Sidebar ──────────────────────────────────────── */
.side{
    background:var(--navy);color:#EEF2F7;
    padding:0;position:sticky;top:0;height:100vh;
    overflow-y:auto;display:flex;flex-direction:column;
}
.logo{
    padding:16px;display:flex;align-items:center;justify-content:center;
    border-bottom:1px solid rgba(255,255,255,.07);
    margin-bottom:8px;flex-shrink:0;
}
.logo img{width:160px;height:66px;object-fit:contain}
.nav{padding:0 10px 20px;flex:1}
.nav a{
    display:flex;align-items:center;gap:9px;padding:10px 11px;
    border-radius:8px;margin:1px 0;font-size:13px;
    color:rgba(238,242,247,.72);transition:background .15s,color .15s;
}
.nav a:hover{background:rgba(255,255,255,.07);color:#EEF2F7}
.nav a.active{background:var(--red);color:#fff;font-weight:600}

/* ── Top bar ───────────────────────────────────────── */
.main{min-width:0;display:flex;flex-direction:column}
.top{
    height:60px;padding:0 20px;
    display:flex;align-items:center;justify-content:space-between;
    background:var(--card);border-bottom:1px solid var(--border);
    position:sticky;top:0;z-index:100;flex-shrink:0;
    box-shadow:var(--shadow);
}
.top h1{font-size:17px;font-weight:800;display:flex;align-items:center;gap:10px}
.pos-wordmark{
    font-size:10px;letter-spacing:1.6px;text-transform:uppercase;
    background:var(--navy);color:#fff;border-radius:7px;
    padding:5px 9px;direction:ltr;font-weight:700;
}
.tools{display:flex;gap:7px}
.tool{
    height:36px;padding:0 11px;
    border:1px solid var(--border);border-radius:8px;
    background:var(--card);color:var(--text);cursor:pointer;font-size:14px;
    transition:background .15s;
}
.tool:hover{background:var(--bg)}

/* ── Content ───────────────────────────────────────── */
.content{padding:14px 18px 60px;flex:1}

/* ── Notices ──────────────────────────────────────── */
.notice{padding:10px 13px;border-radius:9px;margin-bottom:12px;font-size:13px}
.notice.success{background:#D1FAE5;color:#065F46;border:1px solid #A7F3D0}
.notice.error{background:#FEE2E2;color:#991B1B;border:1px solid #FECACA}

/* ── Shift strip ──────────────────────────────────── */
.shift-strip{
    display:flex;align-items:center;justify-content:space-between;
    gap:10px;padding:9px 14px;margin-bottom:12px;
    border-radius:10px;border:1px solid var(--border);
    background:var(--card);box-shadow:var(--shadow);
}
.shift-strip.open{border-color:#A7F3D0;background:#F0FDF4}
.shift-strip.closed{border-color:#FECACA;background:#FFF1F2}
body.dark .shift-strip.open{background:#0A1F14;border-color:#166534}
body.dark .shift-strip.closed{background:#1F0A0A;border-color:#991B1B}
.shift-info{display:flex;align-items:center;gap:10px;flex-wrap:wrap;font-size:12px}
.shift-badge{
    display:inline-flex;align-items:center;gap:5px;
    padding:4px 10px;border-radius:999px;font-size:11px;font-weight:700;
}
.shift-badge.open{background:#D1FAE5;color:#065F46}
.shift-badge.closed{background:#FEE2E2;color:#991B1B}
.shift-link{
    height:34px;padding:0 12px;display:inline-flex;align-items:center;
    border-radius:8px;background:var(--navy);color:#fff;font-size:12px;font-weight:600;
    transition:opacity .15s;
}
.shift-link:hover{opacity:.85}

/* ── POS lock ─────────────────────────────────────── */
.pos-lock{
    padding:28px;text-align:center;
    border:1px solid #FECACA;background:#FFF1F2;color:#991B1B;
    border-radius:14px;margin-bottom:16px;
}
body.dark .pos-lock{background:#2B1113;border-color:#7F1D1D;color:#FCA5A5}
.pos-lock h2{margin-bottom:8px;font-size:18px;font-weight:800}
.pos-lock p{font-size:13px;line-height:1.75;margin-bottom:14px}
.pos-lock a{
    display:inline-flex;align-items:center;height:40px;padding:0 16px;
    border-radius:8px;background:var(--red);color:#fff;font-weight:700;
    transition:opacity .15s;
}
.pos-lock a:hover{opacity:.9}

/* ── Shortcut bar ─────────────────────────────────── */
.shortcut-bar{
    display:grid;grid-template-columns:repeat(5,minmax(0,1fr));
    gap:7px;margin-bottom:12px;
}
.shortcut{
    display:flex;flex-direction:column;align-items:center;justify-content:center;
    gap:4px;padding:8px 5px;min-height:62px;
    border:1px solid var(--border);border-radius:11px;
    background:var(--card);color:var(--text);
    font-size:11px;font-weight:700;cursor:pointer;text-align:center;line-height:1.3;
    transition:border-color .12s,background .12s,box-shadow .12s;
}
.shortcut:hover{
    border-color:var(--red);background:#FFF5F5;
    box-shadow:0 2px 8px rgba(200,35,43,.12);
}
.pos-ico{
    display:flex;align-items:center;justify-content:center;
    width:30px;height:30px;border-radius:8px;
    background:#EEF2F7;color:var(--navy);font-size:17px;line-height:1;
    transition:background .12s;
}
body.dark .pos-ico{background:#21262D;color:#E6EDF3}
.shortcut[data-shortcut-action="complete"]{
    background:var(--navy);color:#fff;border-color:var(--navy);
}
.shortcut[data-shortcut-action="complete"]:hover{
    background:var(--navy2);border-color:var(--navy2);box-shadow:none;
}
.shortcut[data-shortcut-action="complete"] .pos-ico{background:rgba(255,255,255,.12);color:#fff}
.shortcut[data-shortcut-action="hold"],
.shortcut[data-shortcut-action="held"]{border-color:#86EFAC;background:#F0FDF4;color:#065F46}
.shortcut[data-shortcut-action="hold"] .pos-ico,
.shortcut[data-shortcut-action="held"] .pos-ico{background:#A7F3D0;color:#065F46}

/* ── POS grid ─────────────────────────────────────── */
.pos-grid{display:grid;grid-template-columns:minmax(0,1fr) 370px;gap:14px;align-items:start}

/* ── Cards ────────────────────────────────────────── */
.card{
    background:var(--card);border:1px solid var(--border);
    border-radius:14px;box-shadow:var(--shadow);
    overflow:hidden;
}
.card-head{
    padding:13px 16px;border-bottom:1px solid var(--border);
    display:flex;align-items:center;justify-content:space-between;
}
.card-head h2{font-size:16px;font-weight:800}
.card-head p{font-size:11px;color:var(--muted);margin-top:3px}
.pos-heading-mark{font-size:11px;font-weight:500;color:var(--muted)}

/* ── Catalog ──────────────────────────────────────── */
.lamsa-catalog{display:flex;flex-direction:column;min-width:0;overflow:hidden}

/* ── Search wrap ──────────────────────────────────── */
.search-wrap{
    padding:11px 14px;
    display:grid;grid-template-columns:minmax(0,1fr) 160px;gap:9px;
    border-bottom:1px solid var(--border);background:var(--card);
}
.search-wrap input,.search-wrap select{
    height:42px;padding:0 11px;
    border:1.5px solid var(--border);border-radius:9px;
    background:var(--bg);color:var(--text);
    outline:none;font-size:13px;transition:border-color .15s,box-shadow .15s;
}
.search-wrap input:focus,.search-wrap select:focus{
    border-color:var(--red);box-shadow:0 0 0 3px rgba(200,35,43,.08);
}

/* ── Product grid ─────────────────────────────────── */
.products,#products{
    display:grid;grid-template-columns:repeat(3,minmax(0,1fr));
    gap:11px;padding:14px;background:var(--bg);
}

/* ── Product card ─────────────────────────────────── */
.product{
    display:flex;flex-direction:column;min-width:0;
    border:1.5px solid var(--border);border-radius:13px;
    overflow:hidden;background:var(--card);
    transition:box-shadow .15s,transform .15s,border-color .15s;
}
.product:hover{
    box-shadow:0 8px 24px rgba(15,29,46,.12);
    transform:translateY(-2px);border-color:#CBD5E1;
}
.product-image{
    height:140px;min-height:140px;flex-shrink:0;
    background:linear-gradient(145deg,#EEF2F7 0%,#E2E8F0 100%);
    display:grid;place-items:center;overflow:hidden;
    border-bottom:1px solid var(--border);position:relative;
}
body.dark .product-image{background:linear-gradient(145deg,#1A2535 0%,#141E2B 100%)}
.product-image img{
    width:100%;height:100%;
    object-fit:contain;padding:6px;
    transition:transform .2s;
}
.product:hover .product-image img{transform:scale(1.04)}
.img-placeholder{
    display:flex;flex-direction:column;align-items:center;gap:6px;
    color:var(--muted);
}
.img-placeholder .ico{font-size:38px;opacity:.45;line-height:1}
.img-placeholder .lbl{
    font-size:10px;font-weight:600;text-align:center;
    max-width:90%;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;
    opacity:.6;
}
.product-body{display:flex;flex-direction:column;flex:1;padding:10px;gap:5px}
.product-body h3{
    font-size:13px;font-weight:800;line-height:1.35;overflow-wrap:anywhere;margin:0;
}
.meta{font-size:11px;color:var(--muted);line-height:1.6;display:none}
.lamsa-variants{display:flex;flex-wrap:wrap;gap:4px;margin:2px 0 0}
.lamsa-variant{
    min-width:30px;min-height:30px;padding:4px 7px;
    border-radius:7px;border:1.5px solid var(--border);
    background:var(--bg);color:var(--text);
    font-size:11px;font-weight:700;cursor:pointer;
    transition:background .12s,border-color .12s;
}
.lamsa-variant:hover:not(:disabled){border-color:var(--red);background:#FFF5F5}
.lamsa-variant.active{background:var(--navy);color:#fff;border-color:var(--navy)}
.lamsa-variant:disabled{opacity:.35;text-decoration:line-through;cursor:not-allowed}
.lamsa-stock{font-size:10px;color:var(--muted);margin:0;font-weight:500}
.product-row{
    display:flex;flex-direction:column;align-items:stretch;gap:5px;
    margin-top:auto;padding-top:8px;border-top:1px solid var(--border);
}
.price{font-size:15px;font-weight:900;color:var(--text);white-space:nowrap}
.add{
    display:block;width:100%;height:38px;border:0;border-radius:9px;
    background:var(--navy);color:#fff;font-size:12px;font-weight:800;cursor:pointer;
    transition:background .15s,transform .1s;
}
.add:not(:disabled):hover{background:var(--red)}
.add:not(:disabled):active{transform:scale(.97)}
.add:disabled{background:#BFC4CB;cursor:not-allowed;opacity:.7}
.empty{padding:40px;text-align:center;color:var(--muted);font-size:13px}

/* ── Checkout panel ───────────────────────────────── */
.cart-panel,.lamsa-checkout{
    position:sticky;top:76px;min-width:0;
    max-height:calc(100dvh - 90px);overflow-y:auto;
}
.lamsa-checkout>.card-head{
    background:var(--navy);color:#fff;
    border-radius:0;position:sticky;top:0;z-index:1;
    border-bottom:1px solid rgba(255,255,255,.1);
}
.lamsa-checkout>.card-head h2{color:#fff;font-size:16px}
.lamsa-checkout>.card-head p{color:#94A3B8}
.lamsa-checkout>.card-head .pos-heading-mark{color:#94A3B8}
.pos-drawer-close{display:none}

/* V8 cart actions */
.v8-cart-actions{
    display:grid;grid-template-columns:repeat(3,minmax(0,1fr));
    gap:6px;padding:9px 10px 5px;direction:rtl;
    background:var(--bg);border-bottom:1px solid var(--border);
}
.v8-cart-actions button{
    display:flex;align-items:center;justify-content:center;flex-direction:column;gap:3px;
    border:1px solid var(--border);background:var(--card);color:var(--text);
    border-radius:10px;padding:7px 3px;min-height:50px;
    font-size:11px;font-weight:700;cursor:pointer;transition:background .12s,border-color .12s;
}
.v8-cart-actions button:hover{border-color:var(--red);background:#FFF5F5}
.v8-cart-actions button span{font-size:18px;line-height:1.1}
.v8-cart-actions button[data-shortcut-action="hold"],
.v8-cart-actions button[data-shortcut-action="held"]{
    background:#F0FDF4;border-color:#A7F3D0;color:#065F46;
}

/* Cart items */
.cart-items{
    display:flex;flex-direction:column;gap:6px;
    padding:8px 10px;max-height:230px;overflow-y:auto;
    background:#F8FAFB;
}
body.dark .cart-items{background:#0D1117}
.cart-empty{text-align:center;padding:28px 15px;color:var(--muted);font-size:13px}
.cart-item{
    display:grid;grid-template-columns:minmax(0,1fr) auto;
    align-items:center;gap:8px;padding:9px 10px;
    border:1px solid var(--border);border-radius:11px;
    background:var(--card);min-height:0;
}
.cart-item.selected-cart-item{
    outline:2px solid var(--red);outline-offset:-1px;
    box-shadow:0 0 0 4px rgba(200,35,43,.08);
}
.cart-item h4{font-size:13px;font-weight:800;line-height:1.3;margin:0 0 2px}
.cart-item small{font-size:10px;color:var(--muted);display:block;line-height:1.3;overflow-wrap:anywhere}
.cart-item-total{font-size:13px;font-weight:900;color:var(--red);margin-top:3px}
.ci-orig{font-size:10px;color:var(--muted);text-decoration:line-through;margin-top:2px}
.ci-disc-row{display:flex;align-items:center;gap:5px;margin-top:5px}
.ci-disc{
    width:80px;height:28px;padding:0 7px;
    border:1px solid var(--border);border-radius:7px;
    background:var(--bg);color:var(--text);font-size:12px;outline:0;
    transition:border-color .12s;
}
.ci-disc:focus{border-color:var(--red)}
.ci-disc-label{font-size:10px;color:var(--muted);white-space:nowrap}
.ci-disc-badge{
    font-size:10px;padding:2px 6px;border-radius:5px;
    background:rgba(200,35,43,.1);color:var(--red);font-weight:700;
}
.qty{display:flex;align-items:center;gap:5px}
.qty button{
    width:30px;height:30px;border:1px solid var(--border);border-radius:7px;
    background:var(--card);color:var(--text);cursor:pointer;font-size:16px;
    transition:background .12s;
}
.qty button:hover{background:var(--bg)}
.qty span{min-width:24px;text-align:center;font-size:12px;font-weight:800}
.remove{
    margin-top:4px;width:100%;border:0;background:none;
    color:var(--red);cursor:pointer;font-size:10px;
}

/* Checkout form */
.checkout-form{display:flex;flex-direction:column;gap:7px;padding:10px 11px}
.field{display:grid;gap:4px;min-width:0}
.field label{font-size:11px;color:var(--muted);font-weight:600}
.field input,.field select,.field textarea{
    width:100%;padding:0 10px;
    border:1.5px solid var(--border);border-radius:8px;
    background:var(--bg);color:var(--text);outline:0;transition:border-color .12s;
}
.field input,.field select{height:38px}
.field input:focus,.field select:focus{border-color:var(--red)}
.field textarea{min-height:50px;max-height:70px;padding:8px 10px;resize:vertical}
.two{display:grid;grid-template-columns:1fr 1fr;gap:8px}

/* Register readonly */
.register-readonly{
    min-height:38px;display:flex;align-items:center;justify-content:space-between;
    gap:8px;padding:0 10px;border:1.5px solid var(--border);border-radius:8px;
    background:var(--bg);font-size:12px;
}

/* Payment methods */
.v8-payment-methods{
    display:grid;grid-template-columns:repeat(4,minmax(0,1fr));
    gap:6px;direction:rtl;
}
.v8-method{
    min-width:0;display:flex;flex-direction:column;align-items:center;justify-content:center;
    gap:4px;padding:10px 3px;min-height:70px;
    background:var(--bg);border:2px solid var(--border);border-radius:11px;
    color:var(--text);font:inherit;font-size:11px;font-weight:700;cursor:pointer;
    transition:background .12s,border-color .12s;
}
.v8-method:hover{border-color:var(--muted)}
.v8-method[aria-pressed="true"]{background:#EBF4FF;border-color:#2563EB;color:#1D4ED8}
.v8-method-icon{font-size:22px;line-height:1.2}
.v8-native-method-field{
    position:absolute!important;width:1px!important;height:1px!important;
    padding:0!important;margin:-1px!important;overflow:hidden!important;
    clip:rect(0,0,0,0)!important;white-space:nowrap!important;border:0!important;
}

/* Payment box */
.payment-box{
    border:1px solid var(--border);border-radius:11px;
    padding:10px;background:var(--bg);display:grid;gap:9px;
}
.payment-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:9px}
.payment-grid.three{grid-template-columns:repeat(3,minmax(0,1fr))}
.small-help{color:var(--muted);font-size:12px;line-height:1.6}
.change-box{
    padding:9px 12px;border-radius:10px;border:1px dashed var(--border);
    display:flex;justify-content:space-between;align-items:center;font-weight:700;
}
.terminal-note{
    font-size:11px;padding:7px 9px;
    border:1px dashed var(--border);border-radius:9px;color:var(--muted);
}
.action-panel{
    border:1px solid var(--border);border-radius:12px;
    padding:11px;background:var(--bg);display:grid;gap:9px;
}

/* V8 Totals */
.v8-totals{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:8px;direction:rtl}
.v8-total-card{
    min-width:0;padding:12px 10px;border-radius:12px;border:1px solid;
    display:flex;flex-direction:column;gap:6px;
}
.v8-total-card>span{font-size:11px;font-weight:700}
.v8-total-card strong{
    display:block;white-space:nowrap;direction:ltr;text-align:right;
    font-size:clamp(20px,4.5vw,28px);line-height:1.15;font-weight:900;
    font-variant-numeric:tabular-nums;
}
.v8-total-card small{font-size:11px;font-weight:700}
.v8-order{grid-column:1/-1;background:var(--navy);border-color:var(--navy);color:#fff}
.v8-order strong{font-size:clamp(28px,6vw,36px);color:#fff}
.v8-paid{background:#ECFDF5;border-color:#A7F3D0;color:#065F46}
.v8-balance{background:#FFF7ED;border-color:#FED7AA;color:#9A3412}
.v8-balance.v8-change{background:#EFF6FF;border-color:#BFDBFE;color:#1D4ED8}
body.dark .v8-paid{background:#0A1F14;border-color:#166534;color:#6EE7B7}
body.dark .v8-balance{background:#1F0A00;border-color:#9A3412;color:#FED7AA}

/* Summary */
.summary{border-top:1px solid var(--border);padding-top:8px;margin-top:4px}
.line{display:flex;justify-content:space-between;padding:5px 0;color:var(--muted);font-size:12px}
.line strong{color:var(--text)}
.line.total{
    border-top:2px solid var(--border);margin-top:5px;
    padding-top:10px;font-size:14px;font-weight:800;
}
.line.total strong{color:var(--navy);font-size:17px}
.line.disc-line{color:var(--red)}

/* Pay button */
.pay{
    width:100%;height:50px;border:0;border-radius:11px;
    background:var(--navy);color:#fff;cursor:pointer;
    font-size:15px;font-weight:900;margin-top:5px;
    transition:background .15s,transform .1s;
    letter-spacing:.3px;
}
.pay:not(:disabled):hover{background:var(--red)}
.pay:not(:disabled):active{transform:scale(.99)}
.pay:disabled{opacity:.45;cursor:not-allowed}

/* Recent sales */
.recent{margin-top:14px}
.table-wrap{overflow-x:auto}
table{width:100%;border-collapse:collapse;white-space:nowrap}
th,td{text-align:start;padding:11px 13px;border-bottom:1px solid var(--border);font-size:12px;vertical-align:top}
th{background:var(--bg);color:var(--muted);font-weight:600}
tr:last-child td{border-bottom:0}

/* Modals */
.modal-backdrop{
    position:fixed;inset:0;z-index:9998;
    background:rgba(0,0,0,.5);backdrop-filter:blur(2px);
    display:none;align-items:center;justify-content:center;padding:16px;
}
.modal-backdrop.show{display:flex}
.pos-modal{
    width:min(720px,100%);max-height:88vh;overflow-y:auto;
    background:var(--card);border:1px solid var(--border);
    border-radius:16px;box-shadow:0 20px 60px rgba(0,0,0,.2);padding:16px;
}
.modal-head{
    display:flex;justify-content:space-between;align-items:center;
    gap:12px;margin-bottom:12px;
}
.modal-head h3{margin:0;font-size:16px;font-weight:800}
.modal-close{
    border:1px solid var(--border);background:var(--bg);color:var(--text);
    border-radius:9px;padding:6px 11px;cursor:pointer;
}
.modal-list{display:grid;gap:7px}
.modal-item{
    border:1px solid var(--border);border-radius:11px;padding:10px;
    display:flex;gap:10px;justify-content:space-between;align-items:center;
}
.modal-item button{
    border:0;border-radius:8px;padding:7px 12px;cursor:pointer;
    background:var(--navy);color:#fff;font-weight:700;font:inherit;
}
.toolbar-mini{display:flex;gap:7px;flex-wrap:wrap}
.toolbar-mini button{
    border:1px solid var(--border);background:var(--bg);color:var(--text);
    border-radius:9px;padding:7px 11px;cursor:pointer;font:inherit;
}

/* Toast */
.toast-pos{
    position:fixed;z-index:10000;left:18px;bottom:18px;
    min-width:220px;max-width:400px;
    background:var(--navy);color:#fff;border-radius:11px;
    padding:11px 14px;display:none;
    box-shadow:0 14px 40px rgba(0,0,0,.2);font-size:13px;
}
.toast-pos.show{display:block}

/* Mobile cart dock */
#lamSaCartDock{display:none}

/* Responsive */
@media(min-width:1440px){
    .pos-grid{grid-template-columns:minmax(0,1fr) 400px}
    .products,#products{grid-template-columns:repeat(4,minmax(0,1fr))}
}
@media(min-width:1800px){.products,#products{grid-template-columns:repeat(5,minmax(0,1fr))}}
@media(max-width:1150px){
    .products,#products{grid-template-columns:repeat(2,minmax(0,1fr))}
}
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
    .product-image{height:110px;min-height:110px}
    #lamSaCartDock{
        position:fixed;bottom:calc(9px + env(safe-area-inset-bottom));
        left:10px;right:10px;z-index:9997;
        display:flex;align-items:center;justify-content:space-between;gap:12px;
        background:var(--navy);color:#fff;
        border:1px solid #3A4D5F;border-radius:13px;
        padding:10px 14px;min-height:52px;
        box-shadow:0 8px 28px rgba(0,0,0,.3);
        font-size:13px;font-weight:800;cursor:pointer;
    }
    .pos-dock-title{display:flex;flex-direction:column;align-items:flex-start;gap:2px}
    .pos-dock-title small{font-size:10px;color:#C2D0DB;font-weight:500}
    .lamsa-checkout{
        position:fixed!important;top:0!important;right:0!important;
        bottom:0!important;left:auto!important;
        width:min(440px,100vw)!important;max-width:none!important;
        max-height:100dvh!important;z-index:10000!important;
        overflow-y:auto!important;visibility:hidden!important;
        transform:translateX(105%)!important;
        transition:transform .23s ease,visibility .23s ease!important;
        border-radius:16px 0 0 16px!important;
        box-shadow:-12px 0 40px rgba(0,0,0,.25)!important;
    }
    body.lamsa-cart-open{overflow:hidden}
    body.lamsa-cart-open::before{
        content:'';position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,.55);
    }
    body.lamsa-cart-open .lamsa-checkout{
        visibility:visible!important;transform:translateX(0)!important;
    }
    .pos-drawer-close{
        display:block;position:sticky;top:0;z-index:2;width:100%;
        padding:12px;border:0;background:#E9EDF1;color:var(--navy);
        font-weight:800;text-align:right;cursor:pointer;
    }
    .v8-payment-methods{grid-template-columns:repeat(2,minmax(0,1fr))}
    .payment-grid.three{grid-template-columns:repeat(2,minmax(0,1fr))}
}
@media(prefers-reduced-motion:reduce){.lamsa-checkout{transition:none!important}}
@media(max-width:600px){
    .two{grid-template-columns:1fr}
    .v8-totals{grid-template-columns:1fr}
    .v8-order{grid-column:auto}
}
    </style>
</head>

<body>

<div class="app">

    <aside class="side">
        <a class="logo" href="{{ url('/admin') }}">
            <img src="{{ asset('images/logo.jpeg') }}" alt="لمسة أنوثة">
        </a>

        <nav class="nav">
            <a href="{{ url('/admin') }}">⌂ لوحة التحكم</a>

            <div style="padding:7px 10px 3px;color:#8899aa;font-size:10px;font-weight:700;letter-spacing:.3px">المبيعات</div>
            <a href="{{ url('/admin/orders') }}">▤ الطلبات</a>
            <a class="active" href="{{ route('admin.pos.index') }}">▰ نقطة البيع</a>
            <a href="{{ url('/admin/reports') }}">▥ التقارير</a>

            <div style="padding:7px 10px 3px;color:#8899aa;font-size:10px;font-weight:700;letter-spacing:.3px">المشتريات</div>
            <a href="{{ route('admin.purchases.index') }}">🧾 أوامر الشراء</a>
            <a href="{{ route('admin.suppliers.index') }}">♧ الموردون</a>

            <div style="padding:7px 10px 3px;color:#8899aa;font-size:10px;font-weight:700;letter-spacing:.3px">المخزون</div>
            <a href="{{ route('admin.inventory.index') }}">▦ المخزون</a>
            <a href="{{ route('admin.inventory.alerts.index') }}">🔔 التنبيهات</a>

            <div style="padding:7px 10px 3px;color:#8899aa;font-size:10px;font-weight:700;letter-spacing:.3px">المنتجات</div>
            <a href="{{ url('/admin/products/manage') }}">✎ تعديل المنتجات</a>
            <a href="{{ route('admin.products.create') }}">＋ إضافة منتج</a>

            <div style="padding:7px 10px 3px;color:#8899aa;font-size:10px;font-weight:700;letter-spacing:.3px">أخرى</div>
            <a href="{{ url('/admin/coupons') }}">٪ الكوبونات</a>
            <a href="{{ route('admin.customers.index') }}">♙ العملاء</a>
        </nav>
    </aside>

    <main class="main">

        <header class="top">
            <h1><span class="pos-wordmark">LAMSA / POS</span><span>نقطة البيع</span></h1>

            <div class="tools">
                <button class="tool" id="theme" type="button">☾</button>
            </div>
        </header>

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
                    <button class="shortcut" type="button" data-shortcut-action="search"><span class="pos-ico">⌕</span><span>بحث</span></button>
                    <button class="shortcut" type="button" data-shortcut-action="barcode"><span class="pos-ico">▥</span><span>باركود</span></button>
                    <button class="shortcut" type="button" data-shortcut-action="hold"><span class="pos-ico">▣</span><span>حجز الفاتورة</span></button>
                    <button class="shortcut" type="button" data-shortcut-action="held"><span class="pos-ico">▤</span><span>المحجوزة</span></button>
                    <button class="shortcut" type="button" data-shortcut-action="customer"><span class="pos-ico">♙</span><span>العملاء</span></button>
                    <button class="shortcut" type="button" data-shortcut-action="discount"><span class="pos-ico">%</span><span>خصم</span></button>
                    <button class="shortcut" type="button" data-shortcut-action="history"><span class="pos-ico">↺</span><span>السجل</span></button>
                    <button class="shortcut" type="button" data-shortcut-action="print"><span class="pos-ico">▤</span><span>طباعة</span></button>
                    <button class="shortcut" type="button" data-shortcut-action="new"><span class="pos-ico">＋</span><span>فاتورة جديدة</span></button>
                    <button class="shortcut" type="button" data-shortcut-action="complete"><span class="pos-ico">✓</span><span>إتمام البيع</span></button>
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
                        <h2>المنتجات <span class="pos-heading-mark">/ اختر وأضف</span></h2>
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
                                        >
                                    @else
                                        <div class="img-placeholder">
                                            <span class="ico">🛍️</span>
                                            <span class="lbl">{{ mb_substr($product->name_ar ?? 'منتج', 0, 10) }}</span>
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
                                            {{ $stock > 0 ? 'إضافة' : 'نفد' }}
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
                        <button type="button" data-shortcut-action="hold"><span>▣</span> حجز</button>
                        <button type="button" data-shortcut-action="held"><span>▤</span> المحجوزة</button>
                        <button type="button" data-shortcut-action="customer"><span>♙</span> عميل</button>
                        <button type="button" data-shortcut-action="discount"><span>٪</span> خصم</button>
                        <button type="button" data-shortcut-action="new"><span>＋</span> جديد</button>
                        <button type="button" data-shortcut-action="print"><span>▧</span> طباعة</button>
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
                            <button type="button" class="v8-method" data-method="cash" aria-pressed="true"><span class="v8-method-icon">💵</span><b>نقدي</b></button>
                            <button type="button" class="v8-method" data-method="card" aria-pressed="false"><span class="v8-method-icon">💳</span><b>بطاقة</b></button>
                            <button type="button" class="v8-method" data-method="transfer" aria-pressed="false"><span class="v8-method-icon">⇄</span><b>تحويل</b></button>
                            <button type="button" class="v8-method" data-method="mixed" aria-pressed="false"><span class="v8-method-icon">▦</span><b>مختلط</b></button>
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
                                <span>المجموع قبل الخصم</span>
                                <strong>
                                    <span id="subtotal">0.000</span> <x-omr-symbol />
                                </strong>
                            </div>

                            <div class="line disc-line" id="lineDiscRow" style="display:none">
                                <span>خصم الأصناف 🏷</span>
                                <strong>
                                    −<span id="lineDiscView">0.000</span> <x-omr-symbol />
                                </strong>
                            </div>

                            <div class="line">
                                <span>خصم الطلب</span>
                                <strong>
                                    −<span id="discountView">0.000</span> <x-omr-symbol />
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
                            حفظ عملية البيع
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

                            <tr>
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
    drawer: @json(route('admin.pos.drawer.open'))
};

let theme = localStorage.adminTheme || 'light';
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
    const afterLineDisc = cartSubtotal();
    const globalDisc = Math.min(
        Math.max(Number(q('#discount').value || 0), 0),
        afterLineDisc
    );
    return Number(Math.max(afterLineDisc - globalDisc, 0).toFixed(3));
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
            <div style="flex:1;min-width:0">
                <h4>${escapeHtml(item.name)}</h4>
                <small>
                    ${item.sku ? 'SKU: ' + escapeHtml(item.sku) + ' · ' : ''}${money(item.price)} ر.ع للوحدة
                </small>
                ${Number(item.lineDiscount || 0) > 0
                    ? `<div class="ci-orig">${money(gross)} ر.ع قبل الخصم</div>`
                    : ''}
                <div class="cart-item-total">${money(net)} ر.ع
                    ${Number(item.lineDiscount || 0) > 0
                        ? `<span class="ci-disc-badge">خصم ${money(item.lineDiscount)}</span>`
                        : ''}
                </div>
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
            <div style="display:flex;flex-direction:column;align-items:center;gap:5px;flex-shrink:0">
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
                value="${Number(item.lineDiscount || 0).toFixed(3)}">
        `);
        index++;
    });

    q('#cartCount').textContent = totalQuantity + ' منتج';
    q('#submitSale').disabled = cart.size === 0;

    bindCartButtons();
    updateTotalsDisplay();
}

function updateTotalsDisplay(){
    const rawSubtotal = [...cart.values()].reduce((s, i) => s + i.price * i.quantity, 0);
    const lineDiscTotal = [...cart.values()].reduce((s, i) => s + Number(i.lineDiscount || 0), 0);
    const afterLineDisc = Math.max(rawSubtotal - lineDiscTotal, 0);
    const globalDisc = Math.min(Math.max(Number(q('#discount').value || 0), 0), afterLineDisc);
    const total = Math.max(afterLineDisc - globalDisc, 0);

    q('#subtotal').textContent = money(rawSubtotal);
    q('#lineDiscView').textContent = money(lineDiscTotal);
    q('#lineDiscRow').style.display = lineDiscTotal > 0 ? '' : 'none';
    q('#discountView').textContent = money(globalDisc);
    q('#total').textContent = money(total);

    updatePaymentUI();
}

function bindCartButtons(){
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

    qa('.ci-disc').forEach(input => {
        input.addEventListener('input', () => {
            const id = String(input.dataset.discId);
            if (!cart.has(id)) return;
            const item = cart.get(id);
            const max  = item.price * item.quantity;
            const val  = Math.min(Math.max(Number(input.value) || 0, 0), max);
            item.lineDiscount = Number(val.toFixed(3));

            const row = input.closest('.cart-item');
            if (row) {
                const net      = Math.max(max - item.lineDiscount, 0);
                const totalEl  = row.querySelector('.cart-item-total');
                const origEl   = row.querySelector('.ci-orig');
                if (totalEl) {
                    totalEl.innerHTML = money(net) + ' ر.ع'
                        + (item.lineDiscount > 0
                            ? ` <span class="ci-disc-badge">خصم ${money(item.lineDiscount)}</span>`
                            : '');
                }
                if (origEl) origEl.style.display = item.lineDiscount > 0 ? '' : 'none';
            }
            updateTotalsDisplay();
        });

        input.addEventListener('focus', () => {
            input.select();
            selectedCartId = String(input.dataset.discId);
            qa('.cart-item').forEach(r => r.classList.remove('selected-cart-item'));
            input.closest('.cart-item')?.classList.add('selected-cart-item');
        });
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
}

async function openHeld(){
    const data = await api(routes.held);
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

async function openHistory(mode = null){
    activeReturnMode = mode || 'refund';
    const data = await api(routes.history);
    const box = q('#historyList');
    box.innerHTML = '';

    data.sales.forEach(sale => {
        const row = document.createElement('div');
        row.className = 'modal-item';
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
                <button type="button" data-op="receipt">إيصال</button>
                <button type="button" data-op="return">
                    ${activeReturnMode === 'exchange' ? 'استبدال' : 'مرتجع'}
                </button>
            </div>
        `;
        row.querySelector('[data-op="receipt"]').onclick =
            () => openReceipt(sale.id);
        row.querySelector('[data-op="return"]').onclick =
            () => openReturnSale(sale.id, activeReturnMode);
        box.appendChild(row);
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
            if (selectedCartId) {
                const inp = q(`.ci-disc[data-disc-id="${selectedCartId}"]`);
                if (inp) { inp.focus(); inp.select(); return; }
            }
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
qa('.modal-backdrop').forEach(backdrop => {
    backdrop.addEventListener('click', event => {
        if (event.target === backdrop) backdrop.classList.remove('show');
    });
});

q('#submitReturn').onclick = submitReturn;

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
      var stockInfo=document.createElement('div');stockInfo.className='lamsa-stock';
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
      var first=choices.querySelector('button:not(:disabled)');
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
    // A fixed checkout dock on narrow screens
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
