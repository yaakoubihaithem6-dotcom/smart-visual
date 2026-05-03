<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Smart Visual — Visualisation IA</title>

    <link href="https://fonts.googleapis.com/css2?family=Clash+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root{
            --bg:#faf9f6;
            --card:#ffffff;
            --navy:#0a1628;
            --navy2:#112240;
            --gold:#c9993a;
            --gold2:#e8b95a;
            --muted:#7b859a;
            --line:rgba(10,22,40,.10);
            --soft:rgba(10,22,40,.06);
            --radius:18px;
            --shadow:0 12px 40px rgba(10,22,40,.10);
            --shadow2:0 18px 60px rgba(10,22,40,.14);
            --fd:'Clash Display',sans-serif;
            --fb:'Plus Jakarta Sans',sans-serif;
        }

        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:var(--fb);background:var(--bg);color:var(--navy);line-height:1.6}
        a{text-decoration:none;color:inherit}
        img{display:block;max-width:100%}

        /* topbar */
        .topbar{
            background:var(--navy);
            color:rgba(255,255,255,.75);
            font-size:.78rem;
            letter-spacing:.06em;
            padding:10px 18px;
            display:flex;
            justify-content:center;
            gap:22px;
            flex-wrap:wrap;
        }
        .topbar span{white-space:nowrap}

        /* navbar */
        .navbar{
            position:sticky; top:0; z-index:1000;
            background:rgba(255,255,255,.92);
            backdrop-filter: blur(14px);
            border-bottom:1px solid var(--line);
        }
        .nav-inner{
            max-width:1200px; margin:0 auto;
            padding:14px 18px;
            display:flex; align-items:center; gap:14px;
        }
        .brand{display:flex; align-items:center; gap:10px; flex-shrink:0}
        .logo{
            width:42px;height:42px;border-radius:14px;flex-shrink:0;
            background:linear-gradient(155deg,#132a45 0%,#0a1628 42%,#060d18 100%);
            border:1px solid rgba(197,148,52,.42);
            box-shadow:0 6px 18px rgba(10,22,40,.22), inset 0 1px 0 rgba(255,255,255,.1), inset 0 -2px 6px rgba(0,0,0,.22);
            display:flex;align-items:center;justify-content:center;
            font-family:var(--fd);font-weight:950;font-size:15px;color:#e8d5a0;
            letter-spacing:-0.06em;line-height:1;
            text-shadow:0 1px 1px rgba(0,0,0,.4);
        }
        .brand-title{font-family:var(--fd);font-weight:800;font-size:1.1rem}
        .brand-title b{color:var(--gold)}
        .search{
            flex:1;
            display:flex; align-items:center; gap:10px;
            background:rgba(10,22,40,.04);
            border:1px solid rgba(10,22,40,.06);
            border-radius:14px;
            padding:10px 14px;
            min-width:180px;
        }
        .search input{
            width:100%;
            border:none; outline:none;
            background:transparent;
            font-size:.9rem;
            color:var(--navy);
        }
        .search .ico{opacity:.55}
        .nav-links{display:flex; gap:8px; align-items:center; flex-shrink:0}
        .nav-links a{
            padding:10px 12px;
            border-radius:12px;
            font-size:.9rem;
            font-weight:700;
            color:rgba(10,22,40,.65);
        }
        .nav-links a:hover{background:rgba(10,22,40,.05); color:var(--navy)}
        .nav-actions{display:flex; gap:10px; align-items:center; flex-shrink:0}
        .btn{
            border:none; cursor:pointer;
            border-radius:14px;
            font-family:var(--fb);
            font-weight:800;
            display:inline-flex; align-items:center; gap:8px;
            padding:10px 14px;
            transition:transform .15s, box-shadow .15s, background .15s;
            white-space:nowrap;
        }
        .btn-primary{
            background:var(--navy);
            color:var(--gold2);
            box-shadow:0 10px 24px rgba(10,22,40,.14);
        }
        .btn-primary:hover{background:var(--navy2); transform:translateY(-1px)}
        .icon-btn{
            width:42px;height:42px;border-radius:14px;
            background:rgba(10,22,40,.05);
            border:1px solid rgba(10,22,40,.06);
            display:flex; align-items:center; justify-content:center;
            cursor:pointer;
        }
        .cart-pill{
            display:inline-flex;align-items:center;gap:8px;
            background:var(--navy);color:#fff;border:none;
            padding:10px 14px;border-radius:12px;font-weight:800;font-size:.9rem;
            cursor:pointer;font-family:var(--fb);
            transition:transform .15s, background .15s;
        }
        .cart-pill:hover{background:var(--navy2);transform:translateY(-1px)}
        .cart-count-badge{
            background:#ef4444;color:#fff;
            min-width:22px;height:22px;border-radius:999px;
            display:inline-flex;align-items:center;justify-content:center;
            font-size:12px;font-weight:900;
        }
        /* Panier / tiroir / modal — même logique que shop/category (z-index au-dessus du header) */
        .shop-cart-overlay{
            position:fixed;inset:0;background:rgba(10,22,40,.45);
            opacity:0;pointer-events:none;transition:.2s;z-index:2100;
        }
        .shop-cart-overlay.open{opacity:1;pointer-events:auto}
        .shop-cart-drawer{
            position:fixed;top:0;right:-420px;height:100%;width:min(380px, 92vw);
            background:#fff;z-index:2101;transition:.25s ease;
            border-left:1px solid var(--line);
            display:flex;flex-direction:column;
        }
        .shop-cart-drawer.open{right:0}
        .shop-cart-drawer-head{
            padding:16px;border-bottom:1px solid var(--line);
            display:flex;align-items:center;justify-content:space-between;
        }
        .shop-cart-drawer-head strong{font-size:16px}
        .shop-cart-close{
            width:38px;height:38px;border-radius:12px;border:1px solid var(--line);
            background:#fff;cursor:pointer;font-weight:900;
        }
        .shop-cart-items{padding:14px 16px;overflow:auto;flex:1}
        .shop-cart-item{
            display:flex;gap:12px;padding:12px 0;border-bottom:1px solid rgba(10,22,40,.06);
        }
        .shop-cart-thumb{
            width:54px;height:54px;border-radius:14px;background:rgba(10,22,40,.06);overflow:hidden;
            flex-shrink:0;
        }
        .shop-cart-thumb img{width:100%;height:100%;object-fit:cover}
        .shop-cart-it-title{font-weight:900;font-size:13px;line-height:1.2}
        .shop-cart-it-price{color:var(--muted);font-size:13px;margin-top:4px}
        .shop-cart-qty{display:flex;align-items:center;gap:8px;margin-top:8px}
        .shop-cart-qbtn{
            width:28px;height:28px;border-radius:10px;border:1px solid var(--line);
            background:#fff;cursor:pointer;font-weight:900;
        }
        .shop-cart-rbtn{
            width:34px;height:34px;border-radius:12px;border:1px solid var(--line);
            background:#fff;cursor:pointer;font-weight:900;
            display:inline-flex;align-items:center;justify-content:center;
        }
        .shop-cart-rbtn:hover{background:#fef2f2;border-color:#fecaca}
        .shop-cart-drawer-foot{padding:16px;border-top:1px solid var(--line)}
        .shop-cart-total{display:flex;justify-content:space-between;font-weight:900;color:var(--navy);margin-bottom:12px}
        .shop-cart-checkout{
            width:100%;padding:12px;border-radius:14px;border:none;
            background:var(--navy);color:#fff;font-weight:900;cursor:pointer;
        }
        .email-modal-overlay{
            position:fixed;inset:0;background:rgba(10,22,40,.45);
            opacity:0;pointer-events:none;transition:.2s;z-index:2200;
        }
        .email-modal-overlay.open{opacity:1;pointer-events:auto}
        .email-modal{
            position:fixed;top:50%;left:50%;
            transform:translate(-50%, -50%) scale(.96);
            width:min(92vw, 640px);
            background:#fff;border-radius:22px;
            box-shadow:0 20px 60px rgba(0,0,0,.14);
            z-index:2201;opacity:0;pointer-events:none;transition:.2s;padding:32px;
        }
        .email-modal.open{
            opacity:1;pointer-events:auto;
            transform:translate(-50%, -50%) scale(1);
        }
        .email-close{
            position:absolute;top:18px;right:18px;
            width:40px;height:40px;border-radius:999px;
            border:1px solid var(--line);background:#fff;cursor:pointer;font-size:20px;
        }
        .email-title{font-size:28px;font-weight:900;line-height:1.2;margin:18px 0 24px;color:#1f2937}
        .email-label{display:block;font-weight:700;margin-bottom:8px}
        .email-input{
            width:100%;border:1px solid #d1d5db;border-radius:12px;
            padding:14px 16px;font-size:16px;outline:none;
        }
        .email-input:focus{border-color:#111827}
        .email-input.email-input--invalid{border-color:#dc2626;box-shadow:0 0 0 1px rgba(220,38,38,.12)}
        .email-btn{
            margin-top:16px;width:100%;border:none;border-radius:12px;padding:16px;
            background:#e60023;color:#fff;font-weight:900;cursor:pointer;font-size:16px;
        }
        .email-divider{height:1px;background:#e5e7eb;margin:30px 0 18px}
        .oauth-box{margin-top:26px;background:#f3f4f6;border-radius:16px;padding:24px;text-align:center}
        .oauth-title{font-size:18px;font-weight:900;margin-bottom:18px;color:#1f2937}
        .oauth-icons{display:flex;align-items:center;justify-content:center;gap:12px;flex-wrap:wrap}
        .oauth-google-wrap{flex-direction:column;gap:10px}
        .oauth-google-mark{
            display:inline-flex;align-items:center;justify-content:center;
            width:56px;height:56px;border-radius:50%;background:#fff;
            box-shadow:0 2px 8px rgba(0,0,0,.08);
        }
        .oauth-google-mark svg{display:block}
        .email-error,.email-success{
            margin-top:14px;border-radius:14px;font-size:14px;line-height:1.5;display:none;
            text-align:left;
        }
        .email-error{
            padding:14px 16px;
            background:linear-gradient(180deg,#fff5f5 0%,#fef2f2 100%);
            border:1px solid rgba(220,38,38,.22);
            color:#991b1b;
            font-weight:600;
            box-shadow:0 4px 16px rgba(153,27,27,.08);
        }
        .email-success{
            padding:16px 18px 18px;
            background:linear-gradient(145deg,#ecfdf5 0%,#d1fae5 42%,#ecfdf5 100%);
            border:1px solid rgba(16,185,129,.38);
            color:#064e3b;
            font-weight:500;
            box-shadow:
                inset 0 1px 0 rgba(255,255,255,.65),
                0 8px 28px rgba(5,150,105,.14);
        }
        .email-success__text{
            margin:0;
            font-size:14px;
            line-height:1.62;
            color:#0f766e;
            font-weight:500;
            max-width:42em;
        }
        .email-success__title{
            display:block;
            margin-bottom:10px;
            font-weight:800;
            font-size:15px;
            color:#047857;
            letter-spacing:-.01em;
        }
        .email-success__text strong{font-weight:700;color:#0d9488}
        .email-success__text .email-success__hint{
            display:block;
            margin-top:14px;
            padding-top:14px;
            border-top:1px solid rgba(16,185,129,.28);
            font-size:13px;
            line-height:1.55;
            color:#115e59;
            font-weight:500;
        }
        /* CTA catalogue : ajouter au panier (rouge pro + icône) */
        .btn-add-cart{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:0;
            background:linear-gradient(165deg, #e11d48 0%, #be123c 55%, #9f1239 100%);
            color:#fff;
            font-weight:800;
            font-size:.8rem;
            line-height:1.2;
            border:none;
            cursor:pointer;
            padding:11px 12px;
            border-radius:14px;
            letter-spacing:.01em;
            box-shadow:0 4px 16px rgba(190,18,60,.28), inset 0 1px 0 rgba(255,255,255,.14);
            transition:transform .15s, box-shadow .15s, filter .15s;
            font-family:var(--fb);
            flex:1;
            min-width:0;
        }
        .btn-add-cart-inner{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:8px;
        }
        .btn-add-cart-ico{
            flex-shrink:0;
            opacity:.95;
        }
        .btn-add-cart-label{
            white-space:nowrap;
            overflow:hidden;
            text-overflow:ellipsis;
        }
        @media (max-width:380px){
            .btn-add-cart-label{white-space:normal;text-align:center;font-size:.74rem}
        }
        .btn-add-cart:hover{
            filter:brightness(1.05);
            transform:translateY(-1px);
            box-shadow:0 6px 22px rgba(190,18,60,.38), inset 0 1px 0 rgba(255,255,255,.16);
        }
        .btn-add-cart:active{transform:translateY(0)}
        .btn-add-cart:disabled{opacity:.72;cursor:not-allowed;transform:none;box-shadow:none}

        /* panier — tiroir (même esprit que la page catégorie) */
        /* categories pills (ONLY TOP) */
        .catsbar{
            border-bottom:1px solid var(--soft);
            background:#fff;
        }
        .catsbar-inner{
            max-width:1200px; margin:0 auto;
            padding:10px 18px;
            display:flex; gap:10px;
            overflow:auto;
        }
        .pill{
            padding:8px 12px;
            border-radius:999px;
            border:1px solid rgba(10,22,40,.10);
            background:#fff;
            font-weight:800;
            font-size:.85rem;
            color:rgba(10,22,40,.75);
            display:inline-flex; align-items:center; gap:8px;
            white-space:nowrap;
            transition:all .15s;
        }
        .pill:hover{
            border-color:rgba(201,153,58,.55);
            box-shadow:0 8px 20px rgba(201,153,58,.14);
            transform:translateY(-1px);
        }

        /* layout */
        .wrap{max-width:1200px; margin:0 auto; padding:22px 18px 80px}

        /* hero */
        .hero{
            display:grid;
            grid-template-columns: 1.2fr .8fr;
            gap:16px;
            margin-top:14px;
        }
        .hero-main{
            border-radius:24px;
            overflow:hidden;
            background:linear-gradient(135deg, var(--navy) 0%, #163664 100%);
            position:relative;
            min-height:420px;
            padding:38px 34px;
            box-shadow:var(--shadow);
        }
        .hero-main:before{
            content:"";
            position:absolute; inset:-40px;
            background:
                radial-gradient(circle at 25% 30%, rgba(201,153,58,.22) 0%, transparent 55%),
                radial-gradient(circle at 75% 70%, rgba(232,185,90,.12) 0%, transparent 50%);
            pointer-events:none;
        }
        .hero-content{position:relative; z-index:2; max-width:560px}
        .badge{
            display:inline-flex; gap:8px; align-items:center;
            padding:7px 14px;
            border-radius:999px;
            background:rgba(255,255,255,.10);
            border:1px solid rgba(255,255,255,.14);
            color:rgba(255,255,255,.78);
            font-weight:800;
            letter-spacing:.04em;
            font-size:.78rem;
        }
        .hero h1{
            font-family:var(--fd);
            font-weight:800;
            color:#fff;
            line-height:1.06;
            font-size:clamp(2.1rem, 3.8vw, 3.2rem);
            margin-top:18px;
        }
        .hero h1 b{color:var(--gold2)}
        .hero p{
            margin-top:14px;
            color:rgba(255,255,255,.62);
            font-size:1rem;
            line-height:1.75;
        }
        .chips{display:flex; flex-wrap:wrap; gap:10px; margin-top:18px}
        .chip{
            border-radius:999px;
            padding:8px 12px;
            background:rgba(255,255,255,.08);
            border:1px solid rgba(255,255,255,.12);
            color:rgba(255,255,255,.78);
            font-weight:700;
            font-size:.86rem;
        }
        .hero-cta{display:flex; gap:12px; flex-wrap:wrap; margin-top:22px}
        .cta{
            padding:12px 16px;
            border-radius:14px;
            font-weight:900;
            border:none;
            cursor:pointer;
            display:inline-flex; align-items:center; gap:8px;
            transition:transform .15s, box-shadow .15s;
        }
        .cta-gold{
            background:var(--gold);
            color:var(--navy);
            box-shadow:0 16px 40px rgba(201,153,58,.25);
        }
        .cta-gold:hover{transform:translateY(-2px)}
        .cta-ghost{
            background:rgba(255,255,255,.10);
            border:1px solid rgba(255,255,255,.20);
            color:#fff;
        }
        .cta-ghost:hover{transform:translateY(-2px)}

        .hero-side{
            display:flex;
            flex-direction:column;
            gap:16px;
        }
        .side-card{
            border-radius:24px;
            overflow:hidden;
            position:relative;
            min-height:202px;
            background:#111;
            box-shadow:var(--shadow);
        }
        .side-card img{position:absolute; inset:0; width:100%; height:100%; object-fit:cover; opacity:.92}
        .side-card:after{
            content:"";
            position:absolute; inset:0;
            background:linear-gradient(to top, rgba(10,22,40,.92), rgba(10,22,40,.12));
        }
        .side-card .txt{
            position:absolute; left:18px; right:18px; bottom:18px;
            z-index:2; color:#fff;
        }
        .tag{
            display:inline-block;
            font-weight:900;
            font-size:.72rem;
            letter-spacing:.06em;
            padding:4px 10px;
            border-radius:10px;
            background:rgba(201,153,58,.95);
            color:var(--navy);
            margin-bottom:8px;
        }
        .side-title{
            font-family:var(--fd);
            font-weight:900;
            font-size:1.2rem;
            line-height:1.1;
        }
        .side-sub{color:rgba(255,255,255,.66); font-size:.9rem; margin-top:6px}

        /* section titles */
        .section{margin-top:26px}
        .section-head{
            display:flex;
            align-items:flex-end;
            justify-content:space-between;
            gap:12px;
            flex-wrap:wrap;
            margin:22px 0 14px;
        }
        .section-head h2{
            font-family:var(--fd);
            font-size:1.6rem;
            letter-spacing:-.01em;
        }
        .section-head p{color:var(--muted); font-weight:600; margin-top:6px}
        .link{
            font-weight:900;
            font-size:.9rem;
            padding:10px 14px;
            border-radius:12px;
            border:1px solid rgba(10,22,40,.12);
            background:#fff;
        }
        .link:hover{background:rgba(10,22,40,.04)}

        /* products grid */
        .grid{
            display:grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap:16px;
        }
        .card{
            background:var(--card);
            border-radius:18px;
            border:1px solid rgba(10,22,40,.08);
            overflow:hidden;
            box-shadow:0 10px 30px rgba(10,22,40,.06);
            transition:transform .18s, box-shadow .18s;
        }
        .card:hover{transform:translateY(-4px); box-shadow:var(--shadow2)}
        .media{
            position:relative;
            background:rgba(10,22,40,.04);
            aspect-ratio:4/3;
            overflow:hidden;
        }
        .media img{width:100%; height:100%; object-fit:cover}
        .media .overlay{
            position:absolute; inset:0;
            background:rgba(10,22,40,.55);
            opacity:0;
            display:flex;
            align-items:center;
            justify-content:center;
            transition:opacity .18s;
        }
        .card:hover .overlay{opacity:1}
        /* Visualiser — même pilule que la fiche produit (#C59434, texte noir, icône) */
        .link-visualize{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:10px;
            background:#C59434;
            color:#000000;
            font-weight:700;
            font-size:.95rem;
            letter-spacing:.01em;
            padding:12px 26px;
            border-radius:999px;
            text-decoration:none;
            box-shadow:0 4px 16px rgba(197,148,52,.38);
            transition:filter .15s, transform .15s, box-shadow .15s;
        }
        .link-visualize:hover{
            color:#000;
            text-decoration:none;
            filter:brightness(1.06);
            transform:translateY(-1px);
            box-shadow:0 6px 20px rgba(197,148,52,.48);
        }
        .link-visualize:active{transform:translateY(0)}
        .link-visualize .viz-ico{font-size:1.2rem;line-height:1}
        .body{padding:14px 14px 16px}
        .meta{
            font-weight:900;
            font-size:.75rem;
            letter-spacing:.06em;
            text-transform:uppercase;
            color:var(--gold);
        }
        .name{
            margin-top:6px;
            font-weight:900;
            font-size:1rem;
            line-height:1.35;
        }
        .card-footer{
            margin-top:14px;
            display:flex;
            flex-direction:column;
            gap:14px;
        }
        .price-line{
            display:flex;
            align-items:baseline;
            gap:10px;
            flex-wrap:wrap;
        }
        .price-amount{
            font-family:var(--fd);
            font-weight:900;
            font-size:1.5rem;
            color:var(--navy);
            letter-spacing:-.03em;
            line-height:1;
        }
        .price-currency{
            font-size:.8rem;
            font-weight:700;
            color:var(--muted);
            letter-spacing:.04em;
        }
        .card-actions{
            display:flex;
            flex-direction:row;
            align-items:stretch;
            gap:10px;
            width:100%;
        }
        .btn-mini{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            background:var(--navy);
            color:#fff;
            font-weight:900;
            font-size:.8rem;
            border:none;
            cursor:pointer;
            padding:11px 12px;
            border-radius:14px;
            text-decoration:none;
            flex:1;
            min-width:0;
            box-shadow:0 4px 14px rgba(10,22,40,.12);
            transition:transform .15s, background .15s, box-shadow .15s;
        }
        .btn-mini:hover{background:var(--navy2);color:#fff;transform:translateY(-1px);box-shadow:0 6px 18px rgba(10,22,40,.16)}
        .btn-mini:active{transform:translateY(0)}

        .qr-modal{
            display:none;
            position:fixed;
            inset:0;
            background:rgba(0,0,0,.45);
            z-index:1100;
        }
        .qr-modal-box{
            max-width:360px;
            margin:8vh auto;
            background:#fff;
            border-radius:14px;
            padding:16px;
            position:relative;
        }
        .cart-toast-overlay{
            position:fixed;
            inset:0;
            background:rgba(10,22,40,.36);
            opacity:0;
            pointer-events:none;
            transition:opacity .2s ease;
            z-index:1150;
        }
        .cart-toast-overlay.open{
            opacity:1;
            pointer-events:auto;
        }
        .cart-toast{
            position:fixed;
            right:0;
            top:0;
            width:min(420px, 94vw);
            height:100vh;
            background:#fff;
            border-left:1px solid rgba(10,22,40,.10);
            box-shadow:-10px 0 28px rgba(0,0,0,.12);
            transform:translateX(100%);
            transition:transform .24s ease;
            z-index:1160;
            display:flex;
            flex-direction:column;
        }
        .cart-toast.open{transform:translateX(0)}
        .cart-toast-head{
            display:flex;
            align-items:center;
            justify-content:space-between;
            padding:16px;
            border-bottom:1px solid rgba(10,22,40,.08);
            font-weight:900;
            color:#0a8f4d;
        }
        .cart-toast-item{
            display:flex;
            gap:12px;
            padding:14px 16px;
            border-bottom:1px solid rgba(10,22,40,.08);
        }
        .cart-toast-item img{
            width:68px;
            height:50px;
            border-radius:10px;
            object-fit:cover;
            background:#f3f4f6;
        }
        .cart-toast-actions{
            margin-top:auto;
            padding:16px;
            display:flex;
            gap:10px;
        }
        .cart-btn{
            flex:1;
            border-radius:10px;
            padding:11px 12px;
            font-weight:900;
            cursor:pointer;
        }
        .cart-btn-outline{
            background:#fff;
            border:1px solid #ef4444;
            color:#ef4444;
        }
        .cart-btn-solid{
            background:#ef4444;
            color:#fff;
            border:1px solid #ef4444;
        }

        /* how it works strip */
        .strip{
            margin-top:18px;
            border-radius:22px;
            background:linear-gradient(135deg, var(--navy) 0%, #1a3560 100%);
            padding:18px 18px;
            color:#fff;
            box-shadow:var(--shadow);
        }
        .strip-inner{
            display:flex; align-items:center; justify-content:space-between;
            gap:16px; flex-wrap:wrap;
        }
        .strip-left{display:flex; gap:14px; align-items:center}
        .strip-ico{
            width:46px; height:46px;
            border-radius:14px;
            background:rgba(201,153,58,.18);
            border:1px solid rgba(201,153,58,.25);
            display:flex; align-items:center; justify-content:center;
            font-size:1.25rem;
        }
        .strip h3{font-family:var(--fd); font-size:1.05rem}
        .strip small{display:block; margin-top:3px; color:rgba(255,255,255,.60); font-weight:600}
        .steps{display:flex; gap:12px; flex-wrap:wrap}
        .step{
            display:flex; align-items:center; gap:8px;
            padding:8px 12px;
            border-radius:999px;
            background:rgba(255,255,255,.08);
            border:1px solid rgba(255,255,255,.10);
            font-weight:800;
            color:rgba(255,255,255,.78);
            font-size:.86rem;
        }

        /* footer */
        footer{
            margin-top:48px;
            padding:28px 18px;
            border-top:1px solid rgba(10,22,40,.08);
            color:rgba(10,22,40,.55);
            font-weight:700;
            text-align:center;
        }

        @media (max-width: 980px){
            .hero{grid-template-columns:1fr}
        }
        @media (max-width: 720px){
            .nav-links{display:none}
            .search{display:none}
        }
    </style>
</head>

<body>

<div class="topbar">
    <span>🇹🇳 Livraison dans toute la Tunisie</span>
    <span>🤖 Visualisation IA en temps réel</span>
</div>

<header class="navbar">
    <div class="nav-inner">
        <a class="brand" href="{{ route('shop.home') }}">
            <div class="logo">SV</div>
            <div class="brand-title">Smart <b>Visual</b></div>
        </a>

        <form class="search" role="search" action="#" onsubmit="return false;">
            <span class="ico" aria-hidden="true">🔎</span>
            <input
                id="shop-search-input"
                type="search"
                placeholder="Catégorie (ex. Canapé, Lunettes)… Entrée"
                enterkeyhint="search"
                autocomplete="off"
                aria-label="Rechercher une catégorie"
            />
        </form>

        <nav class="nav-links">
            <a href="{{ route('shop.home') }}">Accueil</a>
            <a href="#catalogue">Catalogue</a>
        </nav>

        <div class="nav-actions">
            <a class="btn btn-primary" href="#how">🤖 Essayer l'IA</a>
            <a class="icon-btn" href="/admin" title="Admin">👤</a>
            <button class="cart-pill" type="button" onclick="openCart()" title="Panier">
                🛒 Panier <span class="cart-count-badge" id="cartCount">0</span>
            </button>
        </div>
    </div>
</header>

{{-- BARRE CATÉGORIES (juste en haut) --}}
<div class="catsbar">
    <div class="catsbar-inner">
        @foreach(($categories ?? collect()) as $cat)
            <a class="pill" href="{{ route('shop.category', $cat->slug) }}">
                📦 {{ $cat->name }}
            </a>
        @endforeach
    </div>
</div>

<main class="wrap">

    {{-- HERO INTRO (PAS DE LISTE “CANAPÉ / LUNETTES” DANS LA PAGE) --}}
    <section class="hero">
        <div class="hero-main">
            <div class="hero-content">
                <div class="badge">✨ Smart Visual — Visualisation IA</div>

                <h1>
                    Visualisez vos produits <br>
                    <b>directement chez vous</b>
                </h1>

                <p>
                    Prenez une photo de votre espace (salon, chambre…) ou un selfie, choisissez un produit
                    du catalogue, puis lancez la visualisation IA pour obtenir un rendu réaliste.
                </p>

                <div class="chips">
                    <div class="chip">📸 Upload photo</div>
                    <div class="chip">🛋️ Choix produit</div>
                    <div class="chip">⚡ Résultat rapide</div>
                    <div class="chip">✨ Rendu réaliste</div>
                </div>

                <div class="hero-cta">
                    <button class="cta cta-gold" type="button" onclick="document.getElementById('catalogue').scrollIntoView({behavior:'smooth'})">
                        🛒 Découvrir le catalogue
                    </button>
                    <button class="cta cta-ghost" type="button" onclick="document.getElementById('how').scrollIntoView({behavior:'smooth'})">
                        🤖 Comment ça marche ?
                    </button>
                </div>
            </div>
        </div>

        <div class="hero-side">
            <div class="side-card">
                <img src="https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=1200&q=80" alt="Salon design">
                <div class="txt">
                    <div class="tag">NOUVEAUTÉS</div>
                    <div class="side-title">Collection Salon</div>
                    <div class="side-sub">Tendances, confort, design</div>
                </div>
            </div>

            <div class="side-card">
                <img src="https://images.unsplash.com/photo-1511499767150-a48a237f0083?w=1200&q=80" alt="Try-on">
                <div class="txt">
                    <div class="tag">TRY-ON IA</div>
                    <div class="side-title">Essayage virtuel</div>
                    <div class="side-sub">Visualisation sur selfie</div>
                </div>
            </div>
        </div>
    </section>

    {{-- STRIP "COMMENT ÇA MARCHE" --}}
    <section class="strip" id="how">
        <div class="strip-inner">
            <div class="strip-left">
                <div class="strip-ico">🤖</div>
                <div>
                    <h3>Visualisation IA — Comment ça marche ?</h3>
                    <small>3 étapes simples pour voir le produit dans votre espace</small>
                </div>
            </div>

            <div class="steps">
                <div class="step">1) 📸 Upload photo</div>
                <div class="step">2) 🧩 Choix produit</div>
                <div class="step">3) ✨ Rendu IA</div>
            </div>

            <a class="btn btn-primary" href="#catalogue">🚀 Voir le catalogue</a>
        </div>
    </section>

    {{-- CATALOGUE (derniers produits de la base) --}}
    <section class="section" id="catalogue">
        <div class="section-head">
            <div>
                <h2>Catalogue — Derniers produits</h2>
                <p>Produits ajoutés par l’admin (depuis ta base de données).</p>
            </div>
            <a class="link" href="{{ route('shop.home') }}">Actualiser</a>
        </div>

        @php
            $latestProducts = $latestProducts ?? collect();
        @endphp

        @if($latestProducts->isEmpty())
            <div style="background:#fff;border:1px solid rgba(10,22,40,.10);border-radius:18px;padding:18px;color:rgba(10,22,40,.65);font-weight:800;">
                Aucun produit pour le moment. Ajoute des produits depuis l’admin Filament.
            </div>
        @else
            <div class="grid">
                @foreach($latestProducts as $p)
                    @php
                        // Toujours servir les images depuis l’hôte de la page courante (évite APP_PUBLIC_URL / LAN
                        // quand tu ouvres le site en 127.0.0.1 — sinon toutes les <img> sont cassées).
                        $img = null;
                        $origin = rtrim(request()->getSchemeAndHttpHost() . request()->getBaseUrl(), '/');

                        $candidates = array_values(array_filter([
                            $p->cutout_image ?? null,
                            $p->image ?? null,
                            $p->image_path ?? null,
                            $p->image_url ?? null,
                        ]));

                        foreach ($candidates as $rawPath) {
                            $path = trim(str_replace('\\', '/', (string) $rawPath));
                            if ($path === '') {
                                continue;
                            }

                            if (\Illuminate\Support\Str::startsWith($path, ['http://', 'https://'])) {
                                $host = parse_url($path, PHP_URL_HOST);
                                if (in_array($host, ['127.0.0.1', 'localhost'], true)) {
                                    $pathOnly = (string) (parse_url($path, PHP_URL_PATH) ?? '');
                                    $query = parse_url($path, PHP_URL_QUERY);
                                    $img = $origin . $pathOnly . ($query ? '?' . $query : '');
                                } else {
                                    $img = $path;
                                }
                                break;
                            }

                            if (\Illuminate\Support\Str::startsWith($path, '/storage/')) {
                                $img = $origin . $path;
                                break;
                            }

                            if (\Illuminate\Support\Str::startsWith($path, 'storage/')) {
                                $img = $origin . '/' . ltrim($path, '/');
                                break;
                            }

                            if (\Illuminate\Support\Str::startsWith($path, '/')) {
                                $img = $origin . $path;
                                break;
                            }

                            $clean = ltrim(preg_replace('#^storage/#', '', $path), '/');
                            if ($clean !== '') {
                                $img = $origin . \Illuminate\Support\Facades\Storage::url($clean);
                                break;
                            }
                        }

                        if (! $img) {
                            $img = 'https://placehold.co/1200x900?text=Image+indisponible';
                        }
                    @endphp

                    <div class="card">
                        <div class="media">
                            <img src="{{ $img }}" alt="{{ $p->name }}">

                            <div class="overlay">
                                <a href="{{ route('shop.visualize', $p->id) }}" class="link-visualize"><span class="viz-ico" aria-hidden="true">🤖</span><span class="viz-label">Visualiser</span></a>
                            </div>
                        </div>

                        <div class="body">
                            <div class="meta">
                                {{ optional($p->category)->name ?? 'Produit' }}
                            </div>

                            <div class="name">{{ $p->name }}</div>

                            <div class="card-footer">
                                <div class="price-line">
                                    <span class="price-amount">{{ number_format((float)($p->price ?? 0), 2, ',', ' ') }}</span>
                                    <span class="price-currency">DT</span>
                                </div>

                                <div class="card-actions">
                                    <a class="btn-mini" href="{{ route('shop.product', $p->id) }}">Voir</a>
                                    <button
                                        class="btn-add-cart"
                                        type="button"
                                        title="Ajouter au panier"
                                        onclick="addLineToSharedCart({ id: {{ (int) $p->id }}, name: @js($p->name), price: {{ (float)($p->price ?? 0) }}, image: @js($img), categoryUrl: @js(optional($p->category)->slug ? route('shop.category', $p->category->slug) : route('shop.home')), openDrawer: true }, this)"
                                    >
                                        <span class="btn-add-cart-inner">
                                            <svg class="btn-add-cart-ico" width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                <circle cx="8" cy="21" r="1" fill="currentColor"/>
                                                <circle cx="19" cy="21" r="1" fill="currentColor"/>
                                                <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            <span class="btn-add-cart-label">Ajouter au panier</span>
                                        </span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    <footer>
        © {{ date('Y') }} Smart Visual — Tous droits réservés.
    </footer>

</main>

<div id="productQrModal" class="qr-modal">
    <div class="qr-modal-box">
        <button type="button" onclick="closeProductQr()" style="position:absolute;right:10px;top:10px;border:none;background:transparent;font-size:18px;cursor:pointer;">✕</button>
        <h3 id="productQrTitle" style="margin:0 0 10px;">QR Code Produit</h3>
        <img id="productQrImage" src="" alt="QR Code produit" style="width:100%;height:auto;">
        <div style="margin-top:10px;font-size:13px;color:#6b7280;">Scannez pour ouvrir ce produit sur téléphone.</div>
    </div>
</div>

<div id="cartToastOverlay" class="cart-toast-overlay" onclick="closeCartToast()"></div>
<aside id="cartToast" class="cart-toast" aria-hidden="true">
    <div class="cart-toast-head">
        <span>✓ Ajoute au panier</span>
        <button type="button" onclick="closeCartToast()" style="border:none;background:transparent;font-size:20px;cursor:pointer;color:#4b5563;">×</button>
    </div>
    <div class="cart-toast-item">
        <img id="cartToastImage" src="" alt="Produit ajoute">
        <div>
            <div id="cartToastName" style="font-weight:800;line-height:1.3;"></div>
            <div id="cartToastPrice" style="font-weight:900;font-size:24px;margin-top:4px;"></div>
        </div>
    </div>
    <div style="padding:12px 16px;color:#6b7280;font-weight:700;">
        Total articles: <span id="cartToastCount">0</span>
    </div>
    <div class="cart-toast-actions">
        <button class="cart-btn cart-btn-outline" type="button" onclick="closeCartToast(); openCart();">VOIR LE PANIER</button>
        <button class="cart-btn cart-btn-solid" type="button" onclick="goToCategoryForCheckout()">COMMANDER</button>
    </div>
</aside>

<div class="shop-cart-overlay" id="overlay" onclick="closeCart()"></div>
<aside class="shop-cart-drawer" id="drawer" aria-hidden="true">
    <div class="shop-cart-drawer-head">
        <strong>🛒 Mon panier</strong>
        <button class="shop-cart-close" type="button" onclick="closeCart()">✕</button>
    </div>
    <div class="shop-cart-items" id="cartItems"></div>
    <div class="shop-cart-drawer-foot">
        <div class="shop-cart-total">
            <span>Total</span>
            <span id="cartTotal">0,00 DT</span>
        </div>
        <button class="shop-cart-checkout" type="button" onclick="openEmailModal()">✅ Commander</button>
    </div>
</aside>

<div class="email-modal-overlay" id="emailOverlay" onclick="closeEmailModal()"></div>
<div class="email-modal" id="emailModal">
    <button class="email-close" type="button" onclick="closeEmailModal()">×</button>
    <div class="email-title">Créer un compte ou me connecter</div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px">
        <div>
            <label class="email-label" for="checkoutLastName">Nom *</label>
            <input type="text" id="checkoutLastName" class="email-input" placeholder="Nom *" autocomplete="family-name" minlength="2" maxlength="80" inputmode="text" oninput="this.classList.remove('email-input--invalid')">
        </div>
        <div>
            <label class="email-label" for="checkoutFirstName">Prénom *</label>
            <input type="text" id="checkoutFirstName" class="email-input" placeholder="Prénom *" autocomplete="given-name" minlength="2" maxlength="80" inputmode="text" oninput="this.classList.remove('email-input--invalid')">
        </div>
    </div>
    <label class="email-label" for="checkoutPhone">Téléphone *</label>
    <input type="tel" id="checkoutPhone" class="email-input" placeholder="12 345 678 (8 chiffres)" autocomplete="tel" maxlength="24" inputmode="numeric" oninput="this.classList.remove('email-input--invalid')">
    <div style="height:10px"></div>
    <label class="email-label" for="checkoutAddress">Adresse *</label>
    <input type="text" id="checkoutAddress" class="email-input" placeholder="Adresse complète *" autocomplete="street-address" minlength="5" maxlength="500" oninput="this.classList.remove('email-input--invalid')">
    <div style="height:10px"></div>
    <label class="email-label" for="checkoutEmail">Adresse e-mail *</label>
    <input type="email" id="checkoutEmail" class="email-input" placeholder="nom@gmail.com" autocomplete="email" maxlength="254" inputmode="email" oninput="this.classList.remove('email-input--invalid')">
    <button class="email-btn" type="button" onclick="submitCheckoutEmail()">CONTINUER</button>
    <div class="email-error" id="emailError"></div>
    <div class="email-success" id="emailSuccess"></div>
    <div class="email-divider"></div>
    <div class="oauth-box">
        <div class="oauth-title">Continuer avec Gmail / Google</div>
        <div class="oauth-icons oauth-google-wrap">
            <div class="oauth-google-mark" title="Google" aria-label="Logo Google">
                <svg width="32" height="32" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.69 17.74 9.5 24 9.5z"/>
                    <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6C44.21 41.55 48 33.42 48 24c0-1.5-.13-2.95-.38-4.4z"/>
                    <path fill="#FBBC05" d="M6.26 14.16l-7.43-5.74C2.51 5.38 10.74 0 24 0c6.47 0 11.9 2.38 15.52 6.48l-7.52 6c-2.1-1.4-4.8-2.24-8-2.24-6.26 0-11.57 4.19-13.47 9.91z"/>
                    <path fill="#34A853" d="M24 48c6.24 0 11.49-2.06 15.31-5.59l-7.73-6c-2.15 1.45-4.92 2.3-7.58 2.3-5.88 0-10.86-3.96-12.65-9.28l-8.01 6.18C6.51 42.62 14.62 48 24 48z"/>
                </svg>
            </div>
            <span style="font-size:13px;color:#6b7280;font-weight:600;">Connexion Google à activer côté serveur.</span>
        </div>
    </div>
</div>

<script>
(function () {
    const categories = @json(($categories ?? collect())->map(fn ($c) => ['name' => $c->name, 'slug' => $c->slug])->values());
    const categoryBase = @json(url('/categorie'));
    const input = document.getElementById('shop-search-input');
    if (!input) return;

    function normalize(str) {
        return String(str)
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .toLowerCase()
            .trim();
    }

    function resolveSlug(raw) {
        const q = normalize(raw);
        if (!q) return null;
        for (let i = 0; i < categories.length; i++) {
            const c = categories[i];
            const nameN = normalize(c.name);
            const slugN = String(c.slug).toLowerCase();
            if (q === nameN || q === slugN) return c.slug;
        }
        for (let i = 0; i < categories.length; i++) {
            const c = categories[i];
            const nameN = normalize(c.name);
            if (nameN.includes(q) || q.includes(nameN)) return c.slug;
        }
        return null;
    }

    input.addEventListener('keydown', function (e) {
        if (e.key !== 'Enter') return;
        e.preventDefault();
        const slug = resolveSlug(input.value);
        if (slug) {
            window.location.href = categoryBase + '/' + encodeURIComponent(slug);
            return;
        }
        const cat = document.getElementById('catalogue');
        if (cat) cat.scrollIntoView({ behavior: 'smooth' });
    });
})();
</script>

<script>
    const KEY = 'sv_cart_v1';
    let checkoutCategoryUrl = `{{ route('shop.home') }}`;
    let cart = (function () {
        try {
            const parsed = JSON.parse(localStorage.getItem(KEY) || '[]');
            return Array.isArray(parsed) ? parsed : [];
        } catch (e) {
            return [];
        }
    })();

    function formatDT(n) {
        return (Number(n).toFixed(2)).replace('.', ',') + ' DT';
    }

    function saveCart() {
        localStorage.setItem(KEY, JSON.stringify(cart));
        renderCart();
    }

    function openCart() {
        renderCart();
        document.getElementById('overlay').classList.add('open');
        document.getElementById('drawer').classList.add('open');
        document.getElementById('drawer').setAttribute('aria-hidden', 'false');
    }

    function closeCart() {
        document.getElementById('overlay').classList.remove('open');
        document.getElementById('drawer').classList.remove('open');
        document.getElementById('drawer').setAttribute('aria-hidden', 'true');
    }

    function qty(id, delta) {
        const nid = Number(id);
        const item = cart.find((x) => Number(x.id) === nid);
        if (!item) return;
        item.qty = Number(item.qty || 0) + delta;
        if (item.qty <= 0) cart = cart.filter((x) => Number(x.id) !== nid);
        saveCart();
    }

    function removeItem(id) {
        const nid = Number(id);
        cart = cart.filter((x) => Number(x.id) !== nid);
        saveCart();
    }

    function renderCart() {
        const count = cart.reduce((s, i) => s + Number(i.qty || 0), 0);
        const badge = document.getElementById('cartCount');
        if (badge) badge.textContent = String(count);

        const totalEl = document.getElementById('cartTotal');
        const box = document.getElementById('cartItems');
        if (!totalEl || !box) return;

        const total = cart.reduce((s, i) => s + Number(i.price || 0) * Number(i.qty || 0), 0);
        totalEl.textContent = formatDT(total);

        if (cart.length === 0) {
            box.innerHTML = '<div style="color:#7b859a;padding:18px;font-weight:700;">Votre panier est vide.</div>';
            return;
        }

        box.innerHTML = cart
            .map(
                (i) => `
            <div class="shop-cart-item">
                <div class="shop-cart-thumb"><img src="${i.image || 'https://placehold.co/120x120?text=+'}" alt=""></div>
                <div style="flex:1;min-width:0">
                    <div class="shop-cart-it-title">${i.name}</div>
                    <div class="shop-cart-it-price">${formatDT(i.price)} × ${i.qty}</div>
                    <div class="shop-cart-qty">
                        <button class="shop-cart-qbtn" type="button" onclick="qty(${i.id},-1)">−</button>
                        <strong>${i.qty}</strong>
                        <button class="shop-cart-qbtn" type="button" onclick="qty(${i.id},1)">+</button>
                        <button class="shop-cart-rbtn" type="button" onclick="removeItem(${i.id})" title="Supprimer">🗑️</button>
                    </div>
                </div>
            </div>
        `,
            )
            .join('');
    }

    function openEmailModal() {
        if (cart.length === 0) {
            alert('Votre panier est vide.');
            return;
        }
        document.getElementById('emailOverlay').classList.add('open');
        document.getElementById('emailModal').classList.add('open');
    }

    function closeEmailModal() {
        document.getElementById('emailOverlay').classList.remove('open');
        document.getElementById('emailModal').classList.remove('open');
    }

    function clearCheckoutFieldErrors() {
        ['checkoutLastName', 'checkoutFirstName', 'checkoutPhone', 'checkoutAddress', 'checkoutEmail'].forEach((id) => {
            const el = document.getElementById(id);
            if (el) el.classList.remove('email-input--invalid');
        });
    }

    function validateCheckoutFields(lastName, firstName, phone, address, email) {
        const nameRe = /^[\p{L}\s'\-.]{2,80}$/u;
        if (!lastName || !firstName || !phone || !address || !email) {
            return { ok: false, msg: 'Veuillez remplir tous les champs.', field: null };
        }
        if (!nameRe.test(lastName)) {
            return { ok: false, msg: 'Nom : 2 à 80 caractères (lettres, espaces, tiret, apostrophe uniquement).', field: 'checkoutLastName' };
        }
        if (!nameRe.test(firstName)) {
            return { ok: false, msg: 'Prénom : 2 à 80 caractères (lettres, espaces, tiret, apostrophe uniquement).', field: 'checkoutFirstName' };
        }
        let phoneDigits = phone.replace(/\D/g, '');
        if (phoneDigits.length >= 14 && phoneDigits.startsWith('00216')) {
            phoneDigits = phoneDigits.slice(5);
        } else if (phoneDigits.length >= 11 && phoneDigits.startsWith('216')) {
            phoneDigits = phoneDigits.slice(3);
        }
        if (phoneDigits.length !== 8) {
            return {
                ok: false,
                msg: 'Téléphone : exactement 8 chiffres pour le numéro national (ex. 12 345 678 ou +216 12 345 678).',
                field: 'checkoutPhone',
            };
        }
        if (address.length < 5 || address.length > 500) {
            return { ok: false, msg: 'Adresse : entre 5 et 500 caractères.', field: 'checkoutAddress' };
        }
        const emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/i;
        if (!emailRe.test(email)) {
            return { ok: false, msg: 'Adresse e-mail invalide (ex. prenom@gmail.com).', field: 'checkoutEmail' };
        }
        return { ok: true };
    }

    async function submitCheckoutEmail() {
        const lastName = document.getElementById('checkoutLastName').value.trim();
        const firstName = document.getElementById('checkoutFirstName').value.trim();
        const phone = document.getElementById('checkoutPhone').value.trim();
        const address = document.getElementById('checkoutAddress').value.trim();
        const email = document.getElementById('checkoutEmail').value.trim();
        const errorBox = document.getElementById('emailError');
        const successBox = document.getElementById('emailSuccess');

        errorBox.style.display = 'none';
        successBox.style.display = 'none';
        errorBox.textContent = '';
        successBox.textContent = '';
        clearCheckoutFieldErrors();

        const check = validateCheckoutFields(lastName, firstName, phone, address, email);
        if (!check.ok) {
            errorBox.textContent = check.msg;
            errorBox.style.display = 'block';
            if (check.field) {
                const bad = document.getElementById(check.field);
                if (bad) bad.classList.add('email-input--invalid');
            } else {
                ['checkoutLastName', 'checkoutFirstName', 'checkoutPhone', 'checkoutAddress', 'checkoutEmail'].forEach((id) => {
                    const el = document.getElementById(id);
                    if (el && !el.value.trim()) el.classList.add('email-input--invalid');
                });
            }
            return;
        }

        try {
            const res = await fetch("{{ route('checkout.email') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    Accept: 'application/json',
                },
                body: JSON.stringify({
                    last_name: lastName,
                    first_name: firstName,
                    phone: phone,
                    address: address,
                    email: email,
                    cart: cart,
                }),
            });

            const data = await res.json();

            if (!res.ok) {
                if (data.errors) {
                    const firstField = Object.keys(data.errors)[0];
                    errorBox.textContent =
                        data.errors[firstField] && data.errors[firstField][0]
                            ? data.errors[firstField][0]
                            : data.message || 'Erreur lors de l’envoi de l’email.';
                } else {
                    errorBox.textContent = data.message || 'Erreur lors de l’envoi de l’email.';
                }
                errorBox.style.display = 'block';
                return;
            }

            successBox.textContent = '';
            successBox.style.display = 'block';
            const okP = document.createElement('p');
            okP.className = 'email-success__text';
            okP.innerHTML =
                '<span class="email-success__title">Merci pour votre commande.</span>' +
                'Votre demande a bien été enregistrée. Un <strong>e-mail de validation</strong> vient de vous être envoyé à l’adresse indiquée. Ouvrez ce message et utilisez le lien ou le bouton qu’il contient pour confirmer votre adresse e-mail et finaliser votre commande.' +
                '<span class="email-success__hint">Le lien est valable 30 minutes. Si vous ne voyez pas notre message, vérifiez aussi votre dossier <strong>courrier indésirable</strong> (spam).</span>';
            successBox.appendChild(okP);
        } catch (e) {
            errorBox.textContent = 'Erreur réseau. Réessayez.';
            errorBox.style.display = 'block';
        }
    }

    function openCartToast() {
        document.getElementById('cartToastOverlay').classList.add('open');
        document.getElementById('cartToast').classList.add('open');
    }

    function closeCartToast() {
        document.getElementById('cartToastOverlay').classList.remove('open');
        document.getElementById('cartToast').classList.remove('open');
    }

    function goToCategoryForCheckout() {
        window.location.href = checkoutCategoryUrl;
    }

    function addLineToSharedCart(opts, triggerButton) {
        const id = Number(opts.id);
        const name = String(opts.name ?? '');
        const price = Number(opts.price ?? 0);
        const image = String(opts.image ?? '');
        const categoryUrl = opts.categoryUrl;
        const openDrawer = opts.openDrawer === true;
        const showToast = opts.showToast !== false && !openDrawer;
        let qtyAdd = parseInt(String(opts.quantity ?? 1), 10);
        if (isNaN(qtyAdd) || qtyAdd < 1) qtyAdd = 1;
        if (qtyAdd > 99) qtyAdd = 99;

        const row = cart.find((item) => Number(item.id) === id);
        if (row) {
            row.qty = Number(row.qty || 0) + qtyAdd;
        } else {
            cart.push({ id, name, price, image, qty: qtyAdd });
        }

        checkoutCategoryUrl = categoryUrl || `{{ route('shop.home') }}`;
        saveCart();

        if (showToast) {
            const cartCount = cart.reduce((sum, item) => sum + Number(item.qty || 0), 0);
            document.getElementById('cartToastImage').src = image || 'https://placehold.co/240x180?text=Produit';
            document.getElementById('cartToastName').textContent = name;
            document.getElementById('cartToastPrice').textContent = `${price.toFixed(2).replace('.', ',')} DT`;
            document.getElementById('cartToastCount').textContent = String(cartCount);
            openCartToast();
        }

        if (openDrawer) {
            openCart();
        }

        if (triggerButton) {
            const labelEl = triggerButton.querySelector('.btn-add-cart-label');
            const oldText = labelEl ? labelEl.textContent : triggerButton.textContent;
            triggerButton.disabled = true;
            if (labelEl) {
                labelEl.textContent = 'Ajouté ✓';
            } else {
                triggerButton.textContent = 'Ajouté ✓';
            }
            setTimeout(() => {
                triggerButton.disabled = false;
                if (labelEl) {
                    labelEl.textContent = oldText;
                } else {
                    triggerButton.textContent = oldText;
                }
            }, 900);
        }
    }

    function openProductQr(productId, productName) {
        const modal = document.getElementById('productQrModal');
        const img = document.getElementById('productQrImage');
        const title = document.getElementById('productQrTitle');

        img.src = `{{ url('/produit') }}/${productId}/qr`;
        title.textContent = `QR Code — ${productName}`;
        modal.style.display = 'block';
    }

    function closeProductQr() {
        const modal = document.getElementById('productQrModal');
        const img = document.getElementById('productQrImage');
        modal.style.display = 'none';
        img.src = '';
    }

    renderCart();
</script>

<x-chatbot-widget />

</body>
</html>
