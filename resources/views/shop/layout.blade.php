<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Smart Visual' }}</title>

    <style>
        :root{
            --bg:#f5f6f8;
            --card:#ffffff;
            --text:#101114;
            --muted:#6b7280;
            --line:#e8eaef;
            --brand:#e60023; /* rouge style retail */
            --brand2:#111827;
            --radius:18px;
            --shadow: 0 18px 45px rgba(16,17,20,.08);
        }

        *{box-sizing:border-box}
        body{margin:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;background:var(--bg);color:var(--text);}
        a{color:inherit}

        /* Top promo bar */
        .promo-bar{
            background:var(--brand);
            color:#fff;
            font-weight:700;
            text-align:center;
            padding:10px 12px;
            font-size:13px;
        }

        /* Header */
        .header{
            background:#fff;
            border-bottom:1px solid var(--line);
        }
        .header-inner{
            max-width:1180px;
            margin:0 auto;
            padding:14px 18px;
            display:flex;
            align-items:center;
            gap:14px;
        }
        .logo{
            display:flex; align-items:center; gap:12px;
            font-weight:900; letter-spacing:.2px;
            font-size:18px;
        }
        /* Sigle SV — premium (navy + or, type vitrine) */
        .logo-badge{
            width:42px;height:42px;border-radius:14px;
            flex-shrink:0;
            background:linear-gradient(155deg, #132a45 0%, #0a1628 42%, #060d18 100%);
            border:1px solid rgba(197,148,52,.42);
            box-shadow:
                0 6px 18px rgba(10,22,40,.28),
                inset 0 1px 0 rgba(255,255,255,.1),
                inset 0 -2px 6px rgba(0,0,0,.25);
            display:grid;place-items:center;
            color:#e8d5a0;
            font-weight:950;
            font-size:15px;
            letter-spacing:-0.06em;
            line-height:1;
            font-family:system-ui,-apple-system,'Segoe UI',Roboto,'Helvetica Neue',Arial,sans-serif;
            text-shadow:0 1px 1px rgba(0,0,0,.45);
        }
        @media (max-width:480px){
            .logo-badge{width:38px;height:38px;font-size:14px;border-radius:12px}
        }
        .search{
            flex:1;
            display:flex;
            gap:10px;
            align-items:center;
            background:#f3f4f6;
            border:1px solid #eee;
            padding:10px 12px;
            border-radius:999px;
        }
        .search input{
            border:none; outline:none; background:transparent;
            width:100%;
            font-size:14px;
        }
        .nav-actions{
            display:flex; gap:10px; align-items:center;
        }
        .header-inner--compact .nav-actions{
            margin-left:auto;
        }
        .btn{
            display:inline-flex;
            align-items:center;
            gap:8px;
            padding:10px 14px;
            border-radius:999px;
            border:1px solid var(--line);
            background:#fff;
            text-decoration:none;
            font-weight:800;
            font-size:13px;
        }
        .btn-primary{
            background:var(--brand2);
            color:#fff;
            border-color:var(--brand2);
        }

        /* Layout container */
        .container{
            max-width:1180px;
            margin:18px auto;
            padding:0 18px;
        }

        /* Helpers */
        .grid{display:grid; gap:14px;}
        .grid-4{grid-template-columns:repeat(4, 1fr);}
        .grid-3{grid-template-columns:repeat(3, 1fr);}
        .grid-2{grid-template-columns:repeat(2, 1fr);}

        .card{
            background:var(--card);
            border:1px solid var(--line);
            border-radius:var(--radius);
            box-shadow: var(--shadow);
        }
        .card-pad{padding:16px;}
        .muted{color:var(--muted); font-size:13px;}

        /* Hero */
        .hero{
            display:grid;
            grid-template-columns: 1.35fr .65fr;
            gap:14px;
        }
        .hero-left{
            overflow:hidden;
            position:relative;
            min-height:320px;
            border-radius:var(--radius);
            background:linear-gradient(135deg,#ffd3db,#ffe8b6);
            border:1px solid var(--line);
            box-shadow: var(--shadow);
        }
        .hero-left .content{
            position:absolute; inset:0;
            padding:26px;
            display:flex;
            flex-direction:column;
            justify-content:space-between;
        }
        .hero-title{
            font-size:42px;
            line-height:1.02;
            font-weight:1000;
            margin:0;
            max-width:520px;
        }
        .hero-tag{
            display:inline-flex;
            align-items:center;
            gap:8px;
            padding:10px 14px;
            border-radius:999px;
            background:#fff;
            border:1px solid var(--line);
            font-weight:900;
            width:max-content;
        }
        .hero-badges{
            display:flex; gap:10px; flex-wrap:wrap;
        }
        .badge{
            background:#fff;
            border:1px solid var(--line);
            border-radius:999px;
            padding:10px 12px;
            font-weight:800;
            font-size:13px;
        }
        .hero-right{
            display:grid;
            gap:14px;
        }
        .promo{
            overflow:hidden;
            border-radius:var(--radius);
            border:1px solid var(--line);
            box-shadow: var(--shadow);
            background:#fff;
            position:relative;
            min-height:153px;
        }
        .promo .pcontent{
            padding:16px;
        }
        .promo .ptitle{font-weight:1000; font-size:16px; margin:0 0 6px;}
        .promo .psub{color:var(--muted); font-size:13px; margin:0 0 10px;}
        .promo .pct{
            display:inline-flex;
            padding:8px 10px;
            border-radius:999px;
            background:#fff;
            border:1px solid var(--line);
            font-weight:1000;
        }

        /* Categories */
        .section-title{
            display:flex;
            align-items:flex-end;
            justify-content:space-between;
            margin:18px 0 10px;
        }
        .section-title h2{margin:0; font-size:18px; font-weight:1000;}
        .cats-card{
            padding:14px;
        }
        .cat-item{
            display:flex;
            gap:12px;
            align-items:center;
            padding:14px;
            border-radius:16px;
            border:1px solid var(--line);
            background:#fff;
            text-decoration:none;
            transition:.15s transform ease, .15s border-color ease;
        }
        .cat-item:hover{ transform: translateY(-2px); border-color:#d6d9e0;}
        .cat-icon{
            width:46px;height:46px;border-radius:14px;
            background:#f3f4f6;
            display:grid;place-items:center;
            font-size:22px;
        }
        .cat-name{font-weight:1000;}
        .cat-sub{color:var(--muted); font-size:13px;}

        /* Footer */
        .footer{
            margin:22px 0 40px;
            color:var(--muted);
            font-size:13px;
            text-align:center;
        }

        @media (max-width: 1000px){
            .hero{grid-template-columns:1fr; }
            .grid-4{grid-template-columns:repeat(2,1fr);}
        }
        @media (max-width: 560px){
            .grid-4{grid-template-columns:1fr;}
            .hero-title{font-size:34px;}
        }
    </style>
</head>
<body class="{{ trim($bodyClass ?? '') }}">

@if(!($hidePromoBar ?? false))
<div class="promo-bar">
    🎁 Démo PFE — Visualisation IA pour e-commerce (Canapé & Lunettes)
</div>
@endif

<div class="header">
    <div class="header-inner {{ ($hideHeaderSearch ?? false) ? 'header-inner--compact' : '' }}">
        <div class="logo">
            <div class="logo-badge">SV</div>
            Smart Visual
        </div>

        @if(!($hideHeaderSearch ?? false))
        <div class="search">
            🔎 <input placeholder="Rechercher un produit..." disabled>
        </div>
        @endif

        <div class="nav-actions">
            <a class="btn" href="{{ route('shop.home') }}">Accueil</a>
            <a class="btn btn-primary" href="/admin" target="_blank">Admin</a>
        </div>
    </div>
</div>

<div class="container">
    @yield('content')
    <div class="footer">© {{ date('Y') }} Smart Visual — Prototype PFE</div>
</div>

<x-chatbot-widget />

</body>
</html>
