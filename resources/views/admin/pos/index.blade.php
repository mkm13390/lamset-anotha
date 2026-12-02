<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>نقطة البيع | لمسة أنوثة</title>
    <link rel="icon" href="{{ asset('images/logo.jpeg') }}">

    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        :root{
            --red:#e21b23;
            --bg:#f4f5f7;
            --card:#fff;
            --text:#171717;
            --muted:#777;
            --border:#e2e4e7;
            --shadow:0 8px 28px rgba(0,0,0,.07)
        }
        body.dark{
            --bg:#101010;
            --card:#191919;
            --text:#f5f5f5;
            --muted:#aaa;
            --border:#303030;
            --shadow:0 12px 35px rgba(0,0,0,.35)
        }
        body{
            font-family:Arial,"Segoe UI",sans-serif;
            background:var(--bg);
            color:var(--text);
            transition:.25s
        }
        a{color:inherit;text-decoration:none}
        button,input,select,textarea{font:inherit}
        .app{
            min-height:100vh;
            display:grid;
            grid-template-columns:245px 1fr
        }
        .side{
            background:#090909;
            color:#eee;
            padding:18px 13px
        }
        .logo{
            height:98px;
            display:flex;
            align-items:center;
            justify-content:center;
            border-bottom:1px solid #292929;
            margin-bottom:15px
        }
        .logo img{
            width:205px;
            height:86px;
            object-fit:contain
        }
        .nav a{
            display:flex;
            gap:10px;
            padding:12px;
            border-radius:9px;
            margin:3px 0;
            font-size:14px
        }
        .nav a:hover,.nav a.active{background:var(--red)}
        .main{min-width:0}
        .top{
            height:74px;
            padding:0 3%;
            display:flex;
            align-items:center;
            justify-content:space-between;
            background:var(--card);
            border-bottom:1px solid var(--border)
        }
        .top h1{font-size:21px}
        .tools{display:flex;gap:8px}
        .tool{
            height:40px;
            padding:0 12px;
            border:1px solid var(--border);
            border-radius:8px;
            background:var(--card);
            color:var(--text);
            cursor:pointer
        }
        .content{padding:24px 3% 55px}
        .notice{
            padding:11px 13px;
            border-radius:8px;
            margin-bottom:15px;
            font-size:12px
        }
        .notice.success{background:#d1fae5;color:#087443}
        .notice.error{background:#fee2e2;color:#b91c1c}
        .pos-grid{
            display:grid;
            grid-template-columns:minmax(0,1.55fr) minmax(340px,.75fr);
            gap:18px
        }
        .card{
            background:var(--card);
            border:1px solid var(--border);
            border-radius:14px;
            box-shadow:var(--shadow)
        }
        .card-head{
            padding:16px 18px;
            border-bottom:1px solid var(--border)
        }
        .card-head h2{font-size:18px}
        .card-head p{
            color:var(--muted);
            font-size:12px;
            margin-top:5px
        }
        .search-wrap{
            padding:14px 16px;
            display:grid;
            grid-template-columns:1fr 180px;
            gap:10px;
            border-bottom:1px solid var(--border)
        }
        .search-wrap input,.search-wrap select{
            height:44px;
            border:1px solid var(--border);
            border-radius:8px;
            background:var(--bg);
            color:var(--text);
            padding:0 12px;
            outline:0
        }
        .products{
            padding:16px;
            display:grid;
            grid-template-columns:repeat(3,minmax(0,1fr));
            gap:12px;
            max-height:690px;
            overflow:auto
        }
        .product{
            border:1px solid var(--border);
            border-radius:12px;
            overflow:hidden;
            background:var(--card)
        }
        .product-image{
            height:145px;
            background:var(--bg);
            display:grid;
            place-items:center;
            overflow:hidden;
            font-size:38px
        }
        .product-image img{
            width:100%;
            height:100%;
            object-fit:cover
        }
        .product-body{padding:11px}
        .product-body h3{
            font-size:14px;
            line-height:1.5;
            min-height:42px
        }
        .meta{
            color:var(--muted);
            font-size:11px;
            line-height:1.6;
            margin:6px 0
        }
        .product-row{
            display:flex;
            justify-content:space-between;
            gap:8px;
            align-items:center;
            margin-top:9px
        }
        .price{
            color:var(--red);
            font-weight:bold;
            font-size:13px
        }
        .add{
            height:34px;
            border:0;
            border-radius:7px;
            padding:0 10px;
            background:var(--red);
            color:#fff;
            cursor:pointer
        }
        .add:disabled{
            opacity:.45;
            cursor:not-allowed
        }
        .cart-panel{
            position:sticky;
            top:95px;
            overflow:hidden
        }
        .cart-items{
            max-height:310px;
            overflow:auto;
            padding:4px 16px
        }
        .cart-empty{
            text-align:center;
            padding:35px 15px;
            color:var(--muted);
            font-size:13px
        }
        .cart-item{
            display:grid;
            grid-template-columns:1fr auto;
            gap:10px;
            padding:12px 0;
            border-bottom:1px solid var(--border)
        }
        .cart-item h4{
            font-size:13px;
            margin-bottom:4px
        }
        .cart-item small{
            display:block;
            color:var(--muted);
            font-size:10px;
            line-height:1.5
        }
        .cart-item-total{
            color:var(--red);
            font-weight:bold;
            font-size:12px;
            margin-top:5px
        }
        .qty{
            display:flex;
            align-items:center;
            gap:5px
        }
        .qty button{
            width:29px;
            height:29px;
            border:1px solid var(--border);
            border-radius:6px;
            background:var(--card);
            color:var(--text);
            cursor:pointer
        }
        .qty span{
            min-width:25px;
            text-align:center;
            font-size:12px
        }
        .remove{
            margin-top:5px;
            width:100%;
            border:0;
            background:none;
            color:var(--red);
            cursor:pointer;
            font-size:10px
        }
        .checkout-form{
            padding:16px;
            border-top:1px solid var(--border)
        }
        .field{
            display:grid;
            gap:5px;
            margin-bottom:10px
        }
        .field label{
            color:var(--muted);
            font-size:11px
        }
        .field input,.field select,.field textarea{
            width:100%;
            border:1px solid var(--border);
            border-radius:8px;
            background:var(--bg);
            color:var(--text);
            padding:0 11px;
            outline:0
        }
        .field input,.field select{height:40px}
        .field textarea{
            min-height:66px;
            padding-top:10px;
            resize:vertical
        }
        .two{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:9px
        }
        .summary{
            margin-top:12px;
            border-top:1px solid var(--border);
            padding-top:10px
        }
        .line{
            display:flex;
            justify-content:space-between;
            padding:7px 0;
            color:var(--muted);
            font-size:12px
        }
        .line strong{color:var(--text)}
        .line.total{
            border-top:1px solid var(--border);
            margin-top:5px;
            padding-top:12px;
            font-size:16px
        }
        .line.total strong{
            color:var(--red);
            font-size:18px
        }
        .pay{
            width:100%;
            height:46px;
            border:0;
            border-radius:8px;
            background:var(--red);
            color:#fff;
            cursor:pointer;
            margin-top:10px
        }
        .pay:disabled{
            opacity:.45;
            cursor:not-allowed
        }
        .recent{
            margin-top:18px
        }
        .table-wrap{overflow:auto}
        table{
            width:100%;
            border-collapse:collapse;
            white-space:nowrap
        }
        th,td{
            text-align:start;
            padding:12px 14px;
            border-bottom:1px solid var(--border);
            font-size:11px
        }
        th{
            background:var(--bg);
            color:var(--muted);
            font-weight:normal
        }
        .empty{
            padding:32px;
            text-align:center;
            color:var(--muted)
        }
        .shift-strip{
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:12px;
            padding:12px 16px;
            margin-bottom:14px;
            border-radius:11px;
            border:1px solid var(--border);
            background:var(--card)
        }
        .shift-strip.open{border-color:#86efac}
        .shift-strip.closed{border-color:#fecaca}
        .shift-info{
            display:flex;
            align-items:center;
            gap:10px;
            flex-wrap:wrap
        }
        .shift-badge{
            display:inline-flex;
            align-items:center;
            gap:6px;
            padding:6px 10px;
            border-radius:999px;
            font-size:11px;
            font-weight:bold
        }
        .shift-badge.open{background:#dcfce7;color:#166534}
        .shift-badge.closed{background:#fee2e2;color:#991b1b}
        .shift-link{
            height:38px;
            padding:0 13px;
            display:inline-flex;
            align-items:center;
            border-radius:8px;
            background:#111;
            color:#fff;
            font-size:12px
        }
        .shortcut-bar{
            display:grid;
            grid-template-columns:repeat(7,minmax(0,1fr));
            gap:7px;
            margin-bottom:14px
        }
        .shortcut{
            border:1px solid var(--border);
            background:var(--card);
            color:var(--text);
            border-radius:9px;
            padding:9px 7px;
            text-align:center;
            font-size:11px;
            cursor:pointer
        }
        .shortcut b{
            display:block;
            color:var(--red);
            font-size:12px;
            margin-bottom:3px
        }
        .shortcut:hover{border-color:var(--red)}
        .pos-lock{
            padding:26px;
            text-align:center;
            border:1px solid #fecaca;
            background:#fff1f2;
            color:#991b1b;
            border-radius:12px;
            margin-bottom:15px
        }
        body.dark .pos-lock{background:#2b1113}
        .pos-lock h2{margin-bottom:8px}
        .pos-lock p{font-size:13px;line-height:1.7;margin-bottom:14px}
        .pos-lock a{
            display:inline-flex;
            align-items:center;
            height:42px;
            padding:0 16px;
            border-radius:8px;
            background:var(--red);
            color:#fff
        }
        .register-readonly{
            min-height:40px;
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:8px;
            padding:0 11px;
            border:1px solid var(--border);
            border-radius:8px;
            background:var(--bg);
            font-size:12px
        }
        @media(max-width:1150px){
            .products{grid-template-columns:repeat(2,minmax(0,1fr))}
            .shortcut-bar{grid-template-columns:repeat(4,minmax(0,1fr))}
        }
        @media(max-width:900px){
            .app{grid-template-columns:1fr}
            .side{display:none}
            .pos-grid{grid-template-columns:1fr}
            .cart-panel{position:static}
        }
        @media(max-width:560px){
            .products{grid-template-columns:1fr 1fr}
            .search-wrap{grid-template-columns:1fr}
            .two{grid-template-columns:1fr}
            .shortcut-bar{grid-template-columns:repeat(2,minmax(0,1fr))}
            .shift-strip{align-items:flex-start;flex-direction:column}
        }
        @media(max-width:410px){
            .products{grid-template-columns:1fr}
        }

        .selected-cart-item{
            outline:2px solid var(--red);
            outline-offset:-2px;
        }
        .payment-box,.action-panel{
            border:1px solid var(--line);
            border-radius:14px;
            padding:12px;
            background:var(--soft);
            display:grid;
            gap:10px;
        }
        .payment-grid{
            display:grid;
            grid-template-columns:repeat(2,minmax(0,1fr));
            gap:10px;
        }
        .payment-grid.three{
            grid-template-columns:repeat(3,minmax(0,1fr));
        }
        .small-help{
            color:var(--muted);
            font-size:12px;
            line-height:1.6;
        }
        .change-box{
            padding:10px 12px;
            border-radius:12px;
            border:1px dashed var(--line);
            display:flex;
            justify-content:space-between;
            align-items:center;
            font-weight:800;
        }
        .modal-backdrop{
            position:fixed;
            inset:0;
            z-index:9998;
            background:rgba(0,0,0,.52);
            display:none;
            align-items:center;
            justify-content:center;
            padding:18px;
        }
        .modal-backdrop.show{display:flex}
        .pos-modal{
            width:min(760px,100%);
            max-height:88vh;
            overflow:auto;
            background:var(--card);
            border:1px solid var(--line);
            border-radius:20px;
            box-shadow:0 24px 70px rgba(0,0,0,.25);
            padding:18px;
        }
        .modal-head{
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:12px;
            margin-bottom:14px;
        }
        .modal-head h3{margin:0}
        .modal-close{
            border:1px solid var(--line);
            background:var(--soft);
            color:var(--text);
            border-radius:10px;
            padding:7px 11px;
            cursor:pointer;
        }
        .modal-list{display:grid;gap:8px}
        .modal-item{
            border:1px solid var(--line);
            border-radius:12px;
            padding:10px;
            display:flex;
            gap:10px;
            justify-content:space-between;
            align-items:center;
        }
        .modal-item button{
            border:0;
            border-radius:9px;
            padding:8px 12px;
            cursor:pointer;
        }
        .toolbar-mini{
            display:flex;
            gap:8px;
            flex-wrap:wrap;
            margin-bottom:10px;
        }
        .toolbar-mini button{
            border:1px solid var(--line);
            background:var(--soft);
            color:var(--text);
            border-radius:10px;
            padding:8px 11px;
            cursor:pointer;
        }
        .toast-pos{
            position:fixed;
            z-index:10000;
            left:18px;
            bottom:18px;
            min-width:240px;
            max-width:420px;
            background:#111;
            color:#fff;
            border-radius:12px;
            padding:12px 14px;
            display:none;
            box-shadow:0 18px 50px rgba(0,0,0,.25);
        }
        .toast-pos.show{display:block}
        .terminal-note{
            font-size:12px;
            padding:9px 10px;
            border:1px dashed var(--line);
            border-radius:10px;
            color:var(--muted);
        }
        @media(max-width:700px){
            .payment-grid,.payment-grid.three{grid-template-columns:1fr}
        }

    








/* LAMSA INFINITY V6 — SINGLE DESIGN SYSTEM */
body.theme-modern{--red:#a57d45;--bg:#f4f5f6;--card:#fff;--text:#17212b;--muted:#7c8792;--border:#e5e9ed;--line:#e5e9ed;--soft:#f7f8fa;--shadow:0 3px 16px rgba(20,30,45,.045)}
body.theme-modern.dark{--bg:#10161e;--card:#19222c;--text:#eef2f6;--muted:#a1adb9;--border:#303d4a;--line:#303d4a;--soft:#202d39;--shadow:0 4px 24px rgba(0,0,0,.22)}
body.theme-modern{background:var(--bg);color:var(--text);font-family:system-ui,-apple-system,'Segoe UI',Tahoma,Arial,sans-serif}

body.theme-modern{
.app{grid-template-columns:214px minmax(0,1fr)}
.side{background:#111d2a;padding:16px 12px}.nav a.active,.nav a:hover{background:#ad8853;color:#fff}
.main{min-width:0}.top{height:62px;padding:0 22px;background:var(--card)}
.top h1{display:flex;align-items:center;gap:13px;font-size:18px;font-weight:850}.pos-wordmark{direction:ltr;font-size:11px;letter-spacing:1.6px;background:#172331;color:#fff;border-radius:9px;padding:10px 11px}
.content{padding:15px 18px 38px;max-width:2200px;margin:0 auto}
.shift-strip{padding:8px 13px;margin:0 0 12px;border-radius:12px;background:var(--card);border:1px solid var(--border);min-height:44px}
.shift-info{gap:8px;font-size:12px}.shift-info .muted{font-size:11px}.shift-badge.open{background:#e2f6e9;color:#17633c}.shift-link{height:32px;padding:0 11px;background:#1d2c3a;border-radius:8px;font-size:11px}
.shortcut-bar{margin-bottom:11px;gap:6px}.shortcut{padding:6px 5px;border-radius:8px;font-size:10px}.shortcut b{font-size:10px;margin:0}
.pos-grid{display:grid;grid-template-columns:minmax(0,1fr) 365px;gap:14px;align-items:start}
.pos-grid>.card{min-width:0;background:var(--card);border:1px solid var(--border);border-radius:17px;box-shadow:var(--shadow)}
.lamsa-catalog{display:flex;flex-direction:column;gap:0;overflow:hidden}
.lamsa-catalog>.card-head{padding:13px 16px 8px;border:0;margin:0}
.lamsa-catalog>.card-head h2{font-size:17px;font-weight:850}
.pos-heading-mark{font-size:11px;font-weight:500;color:var(--muted)}
.lamsa-catalog>.card-head p{display:none}
.lamsa-catalog>.search-wrap{display:grid;grid-template-columns:minmax(0,1fr) 150px;gap:8px;padding:0 14px 12px;background:transparent;border:0;margin:0}
.search-wrap input,.search-wrap select{height:43px;min-width:0;width:100%;background:var(--soft);border:1px solid var(--border);border-radius:10px;padding:0 11px;color:var(--text);font-size:12px}
.search-wrap input:focus,.search-wrap select:focus{border-color:#a57d45;outline:2px solid #a57d4533}
#products{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;padding:0 14px 15px;max-height:none;overflow:visible;align-content:start}
#products .product{min-width:0;display:flex;flex-direction:column;overflow:hidden;border:1px solid var(--border);border-radius:13px;background:var(--card);box-shadow:0 2px 7px rgba(10,20,35,.025)}
#products .product-image{height:135px;min-height:135px;flex:0 0 135px;display:grid;place-items:center;background:#f8f9fa;border-bottom:1px solid var(--border);overflow:hidden}
#products .product-image img{width:100%;height:100%;object-fit:contain;padding:5px}
#products .product-body{display:flex;flex:1;flex-direction:column;gap:6px;padding:10px}
#products .product-body h3{font-size:13px;line-height:1.35;font-weight:800;min-height:0;margin:0;overflow-wrap:anywhere}
#products .meta{display:none}
#products .lamsa-variants{display:flex;flex-wrap:wrap;gap:4px;margin:1px 0 0}
#products .lamsa-variant{min-width:32px;min-height:32px;padding:4px 6px;border-radius:8px;border:1px solid var(--border);background:var(--soft);color:var(--text);font-size:11px;font-weight:750;cursor:pointer}
#products .lamsa-variant.active{background:#1b2b3a;color:#fff;border-color:#1b2b3a}
#products .lamsa-variant:disabled{opacity:.35;text-decoration:line-through;cursor:not-allowed}
#products .lamsa-stock{font-size:10px;color:var(--muted);margin:0}
#products .product-row{display:flex;flex-direction:column;align-items:stretch;gap:6px;margin-top:auto;padding-top:7px;border-top:1px solid var(--border)}
#products .price{font-size:15px;font-weight:900;color:var(--text);white-space:nowrap}
#products button.add{display:block;width:100%;height:39px;min-height:39px;padding:7px 9px;border-radius:9px;border:0;background:#1b2b3a;color:#fff;font-size:12px;font-weight:800;cursor:pointer}
#products button.add:not(:disabled):active{background:#a57d45}
#products button.add:disabled{background:#aeb5bc;opacity:.6;cursor:not-allowed}
.lamsa-checkout{position:sticky;top:12px;max-height:calc(100dvh - 24px);overflow:auto;min-width:0}
.lamsa-checkout>.card-head{background:#1b2b3a;color:#fff;padding:14px 16px;border:0}
.lamsa-checkout>.card-head h2{font-size:17px;color:#fff}.lamsa-checkout>.card-head p{color:#d0dce5}
.lamsa-checkout .cart-items{padding:5px 14px;max-height:260px}
.lamsa-checkout .checkout-form{padding:13px 14px}.lamsa-checkout .field input,.lamsa-checkout .field select{height:39px}
.lamsa-checkout .pay{background:#1b2b3a;border-radius:10px;min-height:49px;font-weight:800}
.lamsa-checkout .line.total strong{color:#1b2b3a}
.pos-drawer-close{display:none}
#lamSaCartDock{display:none}
.recent{margin-top:14px}
@media(min-width:1440px){.pos-grid{grid-template-columns:minmax(0,1fr) 410px}#products{grid-template-columns:repeat(4,minmax(0,1fr))}}
@media(min-width:1850px){#products{grid-template-columns:repeat(5,minmax(0,1fr))}}
@media(min-width:768px) and (max-width:1100px){.app{grid-template-columns:1fr}.side{display:none}.pos-grid{grid-template-columns:minmax(0,1fr) 320px}#products{grid-template-columns:repeat(2,minmax(0,1fr))}.content{padding:12px}}
@media(max-width:767px){
 .app{display:block}.side{display:none}.top{height:50px;padding:0 12px}.top h1{font-size:16px;gap:8px}.pos-wordmark{font-size:9px;padding:8px}
 .content{padding:8px 9px 90px}.shift-strip{display:flex;flex-direction:row;align-items:center;gap:5px;padding:7px 9px;margin-bottom:8px;min-height:39px}.shift-info{gap:5px;min-width:0;flex:1}.shift-info .muted{display:none}.shift-link{flex-shrink:0;padding:0 8px;height:30px;font-size:10px}.shift-badge{font-size:10px;padding:5px 8px}
 .shortcut-bar{display:none}.pos-grid{display:block}.lamsa-catalog>.card-head{padding:10px 11px 7px}.lamsa-catalog>.card-head h2{font-size:15px}
 .lamsa-catalog>.search-wrap{grid-template-columns:minmax(0,1fr) 104px;gap:6px;padding:0 10px 10px}.search-wrap input,.search-wrap select{height:39px;font-size:11px;padding:0 8px}
 #products{grid-template-columns:repeat(2,minmax(0,1fr));gap:8px;padding:0 9px 12px}
 #products .product-image{height:112px;min-height:112px;flex-basis:112px}
 #products .product-body{padding:8px;gap:5px}#products .product-body h3{font-size:12px}
 #products .lamsa-variant{min-width:29px;min-height:30px;padding:3px 5px;font-size:10px}
 #products .price{font-size:13px}#products button.add{height:38px;min-height:38px}
 #lamSaCartDock{position:fixed;bottom:calc(9px + env(safe-area-inset-bottom));left:10px;right:10px;z-index:9997;display:flex;align-items:center;justify-content:space-between;gap:12px;background:#1b2b3a;color:#fff;border:1px solid #3a4d5f;border-radius:13px;padding:10px 14px;min-height:53px;box-shadow:0 8px 28px #15263750;font-size:13px;font-weight:850;cursor:pointer}
 .pos-dock-title{display:flex;flex-direction:column;align-items:flex-start;gap:2px}.pos-dock-title small{font-size:10px;color:#c2d0db;font-weight:500}
 .lamsa-checkout{position:fixed!important;top:0!important;right:0!important;bottom:0!important;left:auto!important;width:min(440px,100vw)!important;max-width:none!important;max-height:100dvh!important;z-index:10000!important;overflow-y:auto!important;visibility:hidden!important;transform:translateX(105%)!important;transition:transform .23s ease,visibility .23s ease!important;border-radius:16px 0 0 16px!important;box-shadow:-12px 0 40px #111a2940!important}
 &.lamsa-cart-open{overflow:hidden}
 &.lamsa-cart-open::before{content:'';position:fixed;inset:0;z-index:9999;background:#0c1729a8}
 &.lamsa-cart-open .lamsa-checkout{visibility:visible!important;transform:translateX(0)!important}
 .pos-drawer-close{display:block;position:sticky;top:0;z-index:2;width:100%;padding:13px;border:0;background:#e9edf1;color:#1b2b3a;font-weight:800;text-align:right;cursor:pointer}
}
@media(prefers-reduced-motion:reduce){.lamsa-checkout{transition:none!important}}


/* LAMSA V7 COMPACT CARDS AND VISIBLE SHORTCUTS */
.shortcut-bar{display:grid!important;grid-template-columns:repeat(5,minmax(0,1fr))!important;gap:7px!important;margin:8px 0 12px!important;overflow:visible!important}
.shortcut-bar .shortcut{display:flex!important;flex-direction:column!important;align-items:center!important;justify-content:center!important;gap:3px!important;min-width:0!important;min-height:66px!important;padding:7px 3px!important;border:1px solid #dfe5ec!important;border-radius:12px!important;background:#fff!important;color:#213247!important;font-size:11px!important;font-weight:800!important;line-height:1.3!important;text-align:center!important;white-space:normal!important;cursor:pointer!important}
.shortcut-bar .shortcut .pos-ico{display:flex;align-items:center;justify-content:center;width:27px;height:27px;border-radius:8px;background:#eaf0f7;color:#18334b;font-size:21px;line-height:1;font-weight:900}
.shortcut-bar .shortcut[data-shortcut-action="hold"],.shortcut-bar .shortcut[data-shortcut-action="held"]{border-color:#b3d0c2!important;background:#f1faf5!important}
.shortcut-bar .shortcut[data-shortcut-action="hold"] .pos-ico,.shortcut-bar .shortcut[data-shortcut-action="held"] .pos-ico{background:#d4f1e2;color:#156446}
.shortcut-bar .shortcut[data-shortcut-action="complete"]{background:#1b2b3a!important;color:white!important}
.shortcut-bar .shortcut[data-shortcut-action="complete"] .pos-ico{background:#334c61;color:white}
.shortcut-bar .shortcut:focus-visible{outline:3px solid #6d9dd5;outline-offset:2px}
/* Cart line items become true compact cards */
.lamsa-checkout .cart-items{display:flex!important;flex-direction:column!important;gap:7px!important;padding:10px!important;max-height:250px!important;overflow-y:auto!important;background:#f4f7fa!important}
.lamsa-checkout .cart-item{display:grid!important;grid-template-columns:minmax(0,1fr) auto!important;align-items:center!important;gap:8px!important;padding:9px 10px!important;margin:0!important;border:1px solid #dfe5eb!important;border-radius:12px!important;background:#fff!important;box-shadow:none!important;min-height:0!important}
.lamsa-checkout .cart-item h4{font-size:13px!important;line-height:1.3!important;margin:0 0 3px!important}
.lamsa-checkout .cart-item small{font-size:10px!important;line-height:1.3!important;overflow-wrap:anywhere}
.lamsa-checkout .cart-item-total{font-size:14px!important;font-weight:900!important;margin-top:3px!important}
.lamsa-checkout .cart-item .qty{display:flex!important;align-items:center!important;gap:4px!important;justify-content:center!important}
.lamsa-checkout .cart-item .qty button{width:30px!important;height:30px!important;min-width:30px!important;padding:0!important;border-radius:8px!important;font-size:18px!important}
.lamsa-checkout .cart-item .remove{display:block!important;margin:4px auto 0!important;font-size:11px!important;padding:2px 5px!important}
/* Smaller, clearly grouped payment cards */
.lamsa-checkout .checkout-form{display:flex!important;flex-direction:column!important;gap:8px!important;padding:10px!important}
.lamsa-checkout .checkout-form>.field,.lamsa-checkout .checkout-form>.two,.lamsa-checkout .checkout-form>.payment-box,.lamsa-checkout .checkout-form>.summary{margin:0!important}
.lamsa-checkout .checkout-form .field{margin:0!important;min-width:0!important}
.lamsa-checkout .checkout-form .field label{display:block!important;font-size:11px!important;margin-bottom:3px!important}
.lamsa-checkout .checkout-form .field input,.lamsa-checkout .checkout-form .field select{height:36px!important;min-height:36px!important;padding:5px 9px!important;border-radius:9px!important;font-size:13px!important}
.lamsa-checkout .checkout-form .two{display:grid!important;grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:8px!important}
.lamsa-checkout .checkout-form .register-readonly{min-height:37px!important;padding:6px 9px!important;font-size:12px!important}
.lamsa-checkout .checkout-form .payment-box{padding:9px!important;border-radius:12px!important}
.lamsa-checkout .checkout-form .change-box{padding:7px 9px!important;margin-top:6px!important}
.lamsa-checkout .checkout-form .summary{padding:10px!important;border-radius:12px!important}
.lamsa-checkout .checkout-form textarea{min-height:40px!important;max-height:70px!important}
.lamsa-checkout .checkout-form .pay{min-height:45px!important}
@media(max-width:767px){
 .shortcut-bar{display:grid!important;grid-template-columns:repeat(5,minmax(0,1fr))!important;gap:5px!important;margin:7px 0 10px!important}
 .shortcut-bar .shortcut{min-height:60px!important;padding:6px 2px!important;font-size:10px!important;border-radius:10px!important}
 .shortcut-bar .shortcut .pos-ico{width:25px;height:25px;font-size:19px}
 .lamsa-checkout .cart-items{max-height:195px!important;padding:8px!important}
 .lamsa-checkout .checkout-form{gap:7px!important}
 .lamsa-checkout>.card-head{padding:9px 12px!important}
 .lamsa-checkout .checkout-form .two{grid-template-columns:repeat(2,minmax(0,1fr))!important}
}
@media(max-width:355px){.shortcut-bar{grid-template-columns:repeat(4,minmax(0,1fr))!important}}


/* LAMSA INFINITY V8 - CART PAYMENT DASHBOARD */
.v8-cart-actions{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:7px;padding:8px 0 10px;direction:rtl}
.v8-cart-actions button{display:flex;align-items:center;justify-content:center;flex-direction:column;gap:4px;border:1px solid #d8e1eb;background:#f4f8fc;color:#1c354b;border-radius:12px;padding:9px 3px;min-height:58px;font-size:12px;font-weight:800;cursor:pointer}
.v8-cart-actions button span{font-size:22px;line-height:1.1}
.v8-cart-actions button[data-shortcut-action="hold"],.v8-cart-actions button[data-shortcut-action="held"]{background:#eef9f3;border-color:#b5ddc7;color:#17603c}
.v8-cart-actions button:focus-visible,.v8-method:focus-visible{outline:3px solid #448bd0;outline-offset:2px}
.v8-payment-methods{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:7px;margin:7px 0 12px;direction:rtl}
.v8-method{min-width:0;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:5px;padding:12px 3px;min-height:79px;background:#f6f8fb;border:2px solid #e0e6ec;border-radius:13px;color:#263749;font:inherit;font-size:12px;cursor:pointer}
.v8-method-icon{font-size:24px;line-height:1.2}
.v8-method[aria-pressed="true"]{background:#e9f4ff;border-color:#2472b9;color:#134a80;box-shadow:inset 0 0 0 1px #2472b9}
.v8-native-method-field{position:absolute!important;width:1px!important;height:1px!important;padding:0!important;margin:-1px!important;overflow:hidden!important;clip:rect(0,0,0,0)!important;white-space:nowrap!important;border:0!important}
.v8-totals{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:9px;margin:13px 0;direction:rtl}
.v8-total-card{min-width:0;padding:13px 12px;border-radius:15px;border:1px solid;display:flex;flex-direction:column;gap:8px}
.v8-total-card>span{font-size:12px;font-weight:800}
.v8-total-card strong{display:block;white-space:nowrap;direction:ltr;text-align:right;font-size:clamp(23px,5.5vw,32px);line-height:1.15;font-weight:900;font-variant-numeric:tabular-nums}
.v8-total-card small{font-size:12px;font-weight:800}
.v8-order{grid-column:1/-1;background:#1b2c3f;border-color:#1b2c3f;color:#fff}
.v8-order strong{font-size:clamp(32px,8vw,44px)}
.v8-paid{background:#e8f8ed;border-color:#b5e1c4;color:#136638}
.v8-balance{background:#fff0e7;border-color:#f1c7ad;color:#a44817}
.v8-balance.v8-change{background:#e8f4ff;border-color:#b5d5f5;color:#15568e}
.lamsa-checkout .cart-items{padding:6px!important;background:#fff!important}
.lamsa-checkout .cart-item{border-radius:12px!important}
.lamsa-checkout .summary{margin-top:6px!important}
@media(max-width:600px){
 .lamsa-checkout{padding:10px!important;padding-top:54px!important}
 .lamsa-checkout>.card-head{padding:10px 12px!important}
 .v8-cart-actions{grid-template-columns:repeat(3,minmax(0,1fr));gap:6px}
 .v8-cart-actions button{min-height:52px;font-size:11px;padding:7px 2px}
 .v8-payment-methods{gap:5px}
 .v8-method{min-height:69px;padding:8px 2px;font-size:11px}
 .v8-method-icon{font-size:21px}
 .v8-total-card{padding:12px 9px}
 .v8-total-card strong{font-size:clamp(21px,6vw,29px)}
 .v8-order strong{font-size:clamp(30px,9vw,42px)}
}

}

/* ============================================================
   "Vivid" design — third POS option. Every feature/action gets
   its own distinct accent color. Flat, saturated, no gradients.
   Scoped under body.theme-vivid, toggled by the same button.
   ============================================================ */
body.theme-vivid{
    --v-cash:#0f9d6e; --v-cash-bg:#e4f8f0;
    --v-card:#2563eb; --v-card-bg:#e8f0fe;
    --v-transfer:#7c3aed; --v-transfer-bg:#f1eafe;
    --v-mixed:#ea580c; --v-mixed-bg:#fdede2;
    --v-hold:#d97706; --v-hold-bg:#fef3e0;
    --v-discount:#9333ea; --v-discount-bg:#f4e9fd;
    --v-customer:#0d9488; --v-customer-bg:#e2f7f4;
    --v-history:#475569; --v-history-bg:#eef1f4;
    --v-new:#16a34a; --v-new-bg:#e5f8ec;
    --v-print:#0891b2; --v-print-bg:#e2f6fa;
    --v-barcode:#4338ca; --v-barcode-bg:#e8e6fb;
    --v-ink:#1b2430;
    background:#f5f6f8;
}
body.theme-vivid.dark{background:#11151b;--v-ink:#eef1f4}

body.theme-vivid .side{background:#171c24;border-left:1px solid #242b35}
body.theme-vivid .nav a{border-radius:10px;margin:2px 10px;transition:.15s}
body.theme-vivid .nav a.active{background:#4338ca;box-shadow:0 6px 16px rgba(67,56,202,.35)}

body.theme-vivid .card{border-radius:16px;box-shadow:0 2px 14px rgba(20,30,45,.06)}
body.theme-vivid .product{border-radius:14px;transition:.15s}
body.theme-vivid .product:hover{transform:translateY(-2px);box-shadow:0 10px 26px rgba(20,30,45,.1)}
body.theme-vivid .product .add{background:var(--v-cash);border-color:var(--v-cash);color:#fff;border-radius:9px;font-weight:700}
body.theme-vivid .product .add:hover:not(:disabled){filter:brightness(1.08)}

/* Cashier shortcuts — one color per action */
body.theme-vivid .shortcut-bar .shortcut,
body.theme-vivid .v8-cart-actions button{border-radius:12px;font-weight:700;transition:.15s}
body.theme-vivid .shortcut-bar .shortcut:hover,
body.theme-vivid .v8-cart-actions button:hover{transform:translateY(-1px)}

body.theme-vivid [data-shortcut-action="barcode"]{background:var(--v-barcode-bg)!important;border-color:var(--v-barcode)!important;color:var(--v-barcode)!important}
body.theme-vivid [data-shortcut-action="barcode"] .pos-ico{background:var(--v-barcode)!important;color:#fff!important}

body.theme-vivid [data-shortcut-action="discount"]{background:var(--v-discount-bg)!important;border-color:var(--v-discount)!important;color:var(--v-discount)!important}
body.theme-vivid [data-shortcut-action="discount"] .pos-ico{background:var(--v-discount)!important;color:#fff!important}

body.theme-vivid [data-shortcut-action="customer"]{background:var(--v-customer-bg)!important;border-color:var(--v-customer)!important;color:var(--v-customer)!important}
body.theme-vivid [data-shortcut-action="customer"] .pos-ico{background:var(--v-customer)!important;color:#fff!important}

body.theme-vivid [data-shortcut-action="hold"],body.theme-vivid [data-shortcut-action="held"]{background:var(--v-hold-bg)!important;border-color:var(--v-hold)!important;color:var(--v-hold)!important}
body.theme-vivid [data-shortcut-action="hold"] .pos-ico,body.theme-vivid [data-shortcut-action="held"] .pos-ico{background:var(--v-hold)!important;color:#fff!important}

body.theme-vivid [data-shortcut-action="history"]{background:var(--v-history-bg)!important;border-color:var(--v-history)!important;color:var(--v-history)!important}
body.theme-vivid [data-shortcut-action="history"] .pos-ico{background:var(--v-history)!important;color:#fff!important}

body.theme-vivid [data-shortcut-action="new"]{background:var(--v-new-bg)!important;border-color:var(--v-new)!important;color:var(--v-new)!important}
body.theme-vivid [data-shortcut-action="new"] .pos-ico{background:var(--v-new)!important;color:#fff!important}

body.theme-vivid [data-shortcut-action="print"]{background:var(--v-print-bg)!important;border-color:var(--v-print)!important;color:var(--v-print)!important}
body.theme-vivid [data-shortcut-action="print"] .pos-ico{background:var(--v-print)!important;color:#fff!important}

body.theme-vivid [data-shortcut-action="complete"]{background:var(--v-ink)!important;color:#fff!important}
body.theme-vivid [data-shortcut-action="complete"] .pos-ico{background:rgba(255,255,255,.15)!important;color:#fff!important}

/* Payment methods — one color per method */
body.theme-vivid .v8-method{border-radius:13px;font-weight:700;transition:.15s}
body.theme-vivid .v8-method[data-method="cash"]{background:var(--v-cash-bg)}
body.theme-vivid .v8-method[data-method="cash"] .v8-method-icon{color:var(--v-cash)}
body.theme-vivid .v8-method[data-method="cash"][aria-pressed="true"]{background:var(--v-cash);color:#fff;border-color:var(--v-cash)}
body.theme-vivid .v8-method[data-method="cash"][aria-pressed="true"] .v8-method-icon{filter:brightness(3)}

body.theme-vivid .v8-method[data-method="card"]{background:var(--v-card-bg)}
body.theme-vivid .v8-method[data-method="card"] .v8-method-icon{color:var(--v-card)}
body.theme-vivid .v8-method[data-method="card"][aria-pressed="true"]{background:var(--v-card);color:#fff;border-color:var(--v-card)}
body.theme-vivid .v8-method[data-method="card"][aria-pressed="true"] .v8-method-icon{filter:brightness(3)}

body.theme-vivid .v8-method[data-method="transfer"]{background:var(--v-transfer-bg)}
body.theme-vivid .v8-method[data-method="transfer"] .v8-method-icon{color:var(--v-transfer)}
body.theme-vivid .v8-method[data-method="transfer"][aria-pressed="true"]{background:var(--v-transfer);color:#fff;border-color:var(--v-transfer)}
body.theme-vivid .v8-method[data-method="transfer"][aria-pressed="true"] .v8-method-icon{filter:brightness(3)}

body.theme-vivid .v8-method[data-method="mixed"]{background:var(--v-mixed-bg)}
body.theme-vivid .v8-method[data-method="mixed"] .v8-method-icon{color:var(--v-mixed)}
body.theme-vivid .v8-method[data-method="mixed"][aria-pressed="true"]{background:var(--v-mixed);color:#fff;border-color:var(--v-mixed)}
body.theme-vivid .v8-method[data-method="mixed"][aria-pressed="true"] .v8-method-icon{filter:brightness(3)}

body.theme-vivid .pay{background:var(--v-cash);border-color:var(--v-cash);border-radius:12px;font-weight:800;box-shadow:0 10px 22px rgba(15,157,110,.3)}
body.theme-vivid .pay:hover{filter:brightness(1.06)}

body.theme-vivid .cart-item{border-radius:10px;background:#f8f9fb}
body.theme-vivid .tool{border-radius:10px}

/* Bigger touch targets: shortcut icons + size/variant buttons */
body.theme-vivid .shortcut-bar .shortcut .pos-ico{width:38px!important;height:38px!important;font-size:26px!important;border-radius:11px!important}
body.theme-vivid .shortcut-bar .shortcut{min-height:56px;padding:10px 12px}

body.theme-vivid #products .lamsa-variants{gap:8px!important;margin-top:6px!important}
body.theme-vivid #products .lamsa-variant{
    min-width:46px!important;min-height:46px!important;
    padding:8px 12px!important;font-size:14px!important;font-weight:800!important;
    border-radius:11px!important;border-width:2px!important;
    background:var(--v-customer-bg)!important;color:var(--v-customer)!important;border-color:var(--v-customer)!important;
}
body.theme-vivid #products .lamsa-variant.active{
    background:var(--v-customer)!important;color:#fff!important;border-color:var(--v-customer)!important;
    box-shadow:0 4px 12px rgba(13,148,136,.35);
}
body.theme-vivid #products .lamsa-variant:disabled{
    background:#eee!important;color:#aaa!important;border-color:#ddd!important;opacity:.6!important;
}
body.theme-vivid #products .lamsa-stock{font-size:12px!important;font-weight:600}

body.theme-vivid .v8-method-icon{font-size:28px!important}
body.theme-vivid .v8-method{min-height:64px!important}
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
            <a href="{{ url('/admin/orders') }}">▤ الطلبات</a>
            <a href="{{ url('/admin/products/import') }}">⇧ المنتجات</a>
            <a href="{{ url('/admin/coupons') }}">٪ الكوبونات</a>
            <a class="active" href="{{ route('admin.pos.index') }}">▰ نقطة البيع</a>
            <a href="{{ route('admin.customers.index') }}">♙ العملاء</a>
            <a href="{{ url('/admin/reports') }}">▥ التقارير</a>
        </nav>
    </aside>

    <main class="main">

        <header class="top">
            <h1><span class="pos-wordmark">LAMSA / POS</span><span>نقطة البيع</span></h1>

            <div class="tools">
                <button class="tool" id="design-switch" type="button" title="تبديل شكل نقطة البيع" style="min-width:36px">🎨</button>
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
                                        >
                                    @else
                                        🛍️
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
let posDesign = localStorage.posDesign || 'modern';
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

const posDesigns = ['modern', 'vivid', 'classic'];
const posDesignNext = {modern: 'التحويل للتصميم الملوّن', vivid: 'التحويل للتصميم الأساسي', classic: 'التحويل للتصميم الجديد'};
function applyPosDesign(){
    document.body.classList.toggle('theme-modern', posDesign === 'modern');
    document.body.classList.toggle('theme-vivid', posDesign === 'vivid');
    q('#design-switch').title = posDesignNext[posDesign] || 'تبديل شكل نقطة البيع';
}
q('#design-switch').onclick = () => {
    const i = posDesigns.indexOf(posDesign);
    posDesign = posDesigns[(i + 1) % posDesigns.length];
    localStorage.posDesign = posDesign;
    applyPosDesign();
};
applyPosDesign();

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
                <div class="cart-item-total">${money(net)} ر.ع</div>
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
