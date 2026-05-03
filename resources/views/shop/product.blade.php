<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $product->name }} | Smart Visual</title>

  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

  <style>
    :root{
      --navy:#0a1628;
      --navy2:#112240;
      --muted:#6b7280;
      --line:rgba(10,22,40,.10);
    }
    body{margin:0;font-family:'Plus Jakarta Sans',sans-serif;background:#f9fafb;color:#111827;}
    .navbar{background:#fff;padding:15px 40px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 4px 20px rgba(0,0,0,.05);}
    .logo{display:flex;align-items:center;gap:12px;font-weight:800;font-size:20px;color:var(--navy);}
    .logo-mark{
      width:42px;height:42px;border-radius:14px;flex-shrink:0;
      background:linear-gradient(155deg,#132a45 0%,#0a1628 42%,#060d18 100%);
      border:1px solid rgba(197,148,52,.42);
      box-shadow:0 6px 18px rgba(10,22,40,.22), inset 0 1px 0 rgba(255,255,255,.1), inset 0 -2px 6px rgba(0,0,0,.22);
      display:grid;place-items:center;
      color:#e8d5a0;font-weight:950;font-size:15px;letter-spacing:-0.06em;line-height:1;
      text-shadow:0 1px 1px rgba(0,0,0,.4);
    }
    .logo-accent{color:#c59434;font-weight:800;}
    .nav-links a{margin-left:20px;text-decoration:none;color:#374151;font-weight:500;}
    .nav-links a:hover{color:#f59e0b;}

    .container{max-width:1300px;margin:30px auto;padding:0 20px;}
    .breadcrumb{font-size:14px;color:#6b7280;margin-bottom:12px;}
    .breadcrumb a{text-decoration:none;color:#6b7280;}
    .breadcrumb a:hover{color:#f59e0b;}

    .grid{display:grid;grid-template-columns:1.4fr 1fr;gap:24px;align-items:start;}
    @media (max-width: 980px){ .grid{grid-template-columns:1fr;} }

    .media-card{background:#fff;border-radius:18px;box-shadow:0 10px 30px rgba(0,0,0,.06);overflow:hidden;}
    .media{
      width:100%;
      min-height:520px;
      background:#f3f4f6;
      display:flex;
      align-items:center;
      justify-content:center;
    }
    .media img{
      width:100%;
      height:520px;
      object-fit:contain; /* مهم: باش تبان كاملة */
      display:block;
      background:#fff;
    }

    .info-card{background:#fff;border-radius:18px;box-shadow:0 10px 30px rgba(0,0,0,.06);padding:22px;}
    .badge{display:inline-block;background:#fff7ed;color:#b45309;border:1px solid #fed7aa;padding:6px 10px;border-radius:999px;font-weight:700;font-size:12px;letter-spacing:.5px;}
    h1{margin:12px 0 12px;font-size:28px;line-height:1.2;}
    .price-line{display:flex;align-items:baseline;gap:10px;flex-wrap:wrap;margin:8px 0 16px;}
    .price-amount{font-size:2rem;font-weight:900;color:var(--navy);letter-spacing:-.03em;line-height:1;}
    .price-currency{font-size:.85rem;font-weight:700;color:var(--muted);letter-spacing:.04em;}
    .actions{display:flex;flex-direction:column;gap:12px;margin:14px 0 18px;}
    .actions-qty-row{width:100%;}
    .actions-cta-row{
      display:flex;flex-direction:row;flex-wrap:wrap;align-items:stretch;gap:10px;width:100%;
    }
    /* Même ligne que le catalogue (home) : bouton rouge + Visualiser */
    .actions-cta-row .btn-add-cart{
      flex:1;
      min-width:0;
      justify-content:center;
    }
    .actions-cta-row .link-visualize{
      flex:1;
      min-width:min(160px, 100%);
      justify-content:center;
    }
    /* Bouton Visualiser — pilule or / texte noir (maquette) */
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
    .link-visualize .viz-ico{
      font-size:1.2rem;
      line-height:1;
    }
    .actions-secondary{
      display:flex;gap:12px;flex-wrap:wrap;width:100%;margin-top:6px;
    }
    .btn{border:none;border-radius:12px;padding:12px 16px;font-weight:700;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;justify-content:center;}
    .btn-dark{background:#111827;color:#fff;}
    .btn-gold{background:#d4a23a;color:#111827;}
    .btn-outline{background:#fff;border:1px solid #e5e7eb;color:#111827;}
    /* PDF + QR — style pro (pilules, ombres, icônes) */
    .btn-action{
      flex:1;min-width:min(168px,100%);
      display:inline-flex;align-items:center;justify-content:center;gap:10px;
      padding:13px 18px;border-radius:999px;font-family:inherit;
      font-weight:800;font-size:.86rem;letter-spacing:.02em;line-height:1.2;
      text-decoration:none;border:1px solid transparent;cursor:pointer;
      transition:transform .15s ease, box-shadow .15s ease, filter .15s ease, border-color .15s;
      -webkit-tap-highlight-color:transparent;
    }
    .btn-action svg{flex-shrink:0;opacity:.92}
    .btn-action--pdf{
      background:linear-gradient(180deg,#fff 0%,#f0f4f8 100%);
      color:var(--navy);
      border-color:rgba(10,22,40,.14);
      box-shadow:0 4px 16px rgba(10,22,40,.08), inset 0 1px 0 rgba(255,255,255,.95);
    }
    .btn-action--pdf:hover{
      border-color:rgba(10,22,40,.22);
      filter:brightness(1.02);
      transform:translateY(-2px);
      box-shadow:0 8px 24px rgba(10,22,40,.12), inset 0 1px 0 #fff;
    }
    .btn-action--pdf:active{transform:translateY(0)}
    .btn-action--qr{
      background:linear-gradient(165deg,#1a3052 0%,#0a1628 55%,#081220 100%);
      color:#fff;
      border-color:rgba(197,148,52,.35);
      box-shadow:0 4px 18px rgba(10,22,40,.22), inset 0 1px 0 rgba(255,255,255,.1);
    }
    .btn-action--qr:hover{
      filter:brightness(1.07);
      transform:translateY(-2px);
      box-shadow:0 8px 28px rgba(10,22,40,.28), inset 0 1px 0 rgba(255,255,255,.14);
      border-color:rgba(197,148,52,.55);
    }
    .btn-action--qr:active{transform:translateY(0)}
    @media (max-width:380px){
      .btn-action{font-size:.8rem;padding:12px 14px;gap:8px}
    }

    /* Modal code QR */
    .qr-modal{
      position:fixed;inset:0;z-index:2300;
      display:flex;align-items:center;justify-content:center;padding:24px 16px;
      opacity:0;visibility:hidden;pointer-events:none;
      transition:opacity .28s ease, visibility .28s ease;
    }
    .qr-modal.is-open{
      opacity:1;visibility:visible;pointer-events:auto;
    }
    .qr-modal__backdrop{
      position:absolute;inset:0;
      background:linear-gradient(165deg, rgba(10,22,40,.55) 0%, rgba(17,34,64,.45) 100%);
      backdrop-filter:blur(4px);
      -webkit-backdrop-filter:blur(4px);
      cursor:pointer;
      -webkit-tap-highlight-color:transparent;
      touch-action:manipulation;
    }
    .qr-modal__panel{
      position:relative;z-index:1;width:100%;max-width:360px;
      background:linear-gradient(180deg, #ffffff 0%, #fafbfc 100%);
      border-radius:24px;padding:28px 24px 24px;
      box-shadow:0 8px 40px rgba(10,22,40,.12), 0 32px 64px rgba(10,22,40,.14);
      border:1px solid rgba(255,255,255,.8);
      transform:scale(.96) translateY(8px);
      transition:transform .28s cubic-bezier(.34,1.56,.64,1);
    }
    .qr-modal.is-open .qr-modal__panel{
      transform:scale(1) translateY(0);
    }
    .qr-modal__close{
      position:absolute;top:14px;right:14px;width:42px;height:42px;
      border-radius:14px;border:1px solid rgba(10,22,40,.08);background:#fff;
      font-size:17px;line-height:1;cursor:pointer;font-weight:700;color:var(--navy);
      display:inline-flex;align-items:center;justify-content:center;
      -webkit-tap-highlight-color:transparent;
      touch-action:manipulation;
      box-shadow:0 2px 8px rgba(10,22,40,.06);
      transition:background .15s, transform .15s;
    }
    .qr-modal__close:hover{background:#f3f4f6;transform:scale(1.03)}
    .qr-modal__header{text-align:center;margin-bottom:20px;padding:0 36px 0 8px}
    .qr-modal__eyebrow{
      margin:0 0 6px;font-size:11px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;
      color:#c59434;
    }
    .qr-modal__title{
      margin:0 0 6px;font-size:1.35rem;font-weight:900;color:var(--navy);line-height:1.2;letter-spacing:-.02em;
    }
    .qr-modal__subtitle{
      margin:0;font-size:14px;color:var(--muted);font-weight:600;line-height:1.4;
    }
    .qr-modal__qr-card{
      border-radius:20px;
      background:linear-gradient(145deg, #fff 0%, #f4f6f9 100%);
      border:1px solid rgba(10,22,40,.06);
      box-shadow:inset 0 1px 0 rgba(255,255,255,.9);
      padding:16px;
      margin-bottom:18px;
    }
    .qr-modal__svg-wrap{display:flex;justify-content:center;align-items:center;padding:4px}
    .qr-modal__svg-wrap svg{display:block;width:100%;max-width:min(280px,100%);height:auto;border-radius:12px}
    .qr-modal__hint{
      margin:0 0 16px;text-align:center;font-size:13px;color:var(--muted);font-weight:600;line-height:1.5;
    }
    .qr-modal__btn-open{
      display:flex;align-items:center;justify-content:center;width:100%;
      padding:14px 18px;border-radius:16px;
      background:linear-gradient(165deg, #0a1628 0%, #112240 100%);
      color:#fff;font-weight:800;font-size:14px;text-decoration:none;
      box-shadow:0 6px 20px rgba(10,22,40,.25);
      transition:filter .15s, transform .15s;
    }
    .qr-modal__btn-open:hover{filter:brightness(1.06);transform:translateY(-1px);color:#fff}
    .qr-modal__btn-open:active{transform:translateY(0)}
    .qr-modal__url{
      margin:12px 0 0;text-align:center;font-size:11px;color:#9ca3af;
      word-break:break-all;line-height:1.45;font-weight:500;
    }
    .qr-modal__help{
      margin:0 0 16px;border-radius:16px;
      border:1px solid rgba(245,158,11,.25);background:rgba(255,251,235,.85);
      overflow:hidden;
    }
    .qr-modal__help summary{
      cursor:pointer;list-style:none;padding:12px 14px;font-size:13px;font-weight:800;color:#92400e;
      user-select:none;
    }
    .qr-modal__help summary::-webkit-details-marker{display:none}
    .qr-modal__help summary::after{content:' +';font-weight:900;opacity:.6}
    .qr-modal__help[open] summary::after{content:' −'}
    .qr-modal__help .qr-modal__help-body{
      padding:0 14px 14px;font-size:12px;color:#78350f;line-height:1.55;font-weight:600;
    }
    .qr-modal__help code{font-size:11px;font-weight:700;background:rgba(255,255,255,.7);padding:2px 6px;border-radius:6px}

    /* Copié depuis shop/home (catalogue — carte produit) */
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
      font-family:inherit;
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
    /* Panier / tiroir / modal — même logique que shop/home */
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

    .qty{
      display:inline-flex;
      align-items:stretch;
      border:1px solid #dfe3ea;
      border-radius:999px;
      background:#fff;
      overflow:hidden;
      box-shadow:0 1px 2px rgba(15,23,42,.05);
    }
    .qty button{
      width:30px;
      min-width:30px;
      height:32px;
      border:none;
      background:#fafbfc;
      color:#111827;
      font-size:1rem;
      font-weight:800;
      line-height:1;
      cursor:pointer;
      display:inline-flex;
      align-items:center;
      justify-content:center;
      padding:0;
      border-right:1px solid #eef0f3;
      transition:background .15s, color .15s;
    }
    .qty button:hover{background:#f3f4f6;color:#000;}
    .qty button:active{background:#e8eaef;}
    .qty input{
      width:36px;
      min-width:32px;
      height:32px;
      border:none;
      border-right:1px solid #eef0f3;
      text-align:center;
      font-weight:800;
      font-size:14px;
      color:#111827;
      outline:none;
      background:#fff;
      padding:0 2px;
      -moz-appearance:textfield;
    }
    .qty input::-webkit-outer-spin-button,
    .qty input::-webkit-inner-spin-button{-webkit-appearance:none;margin:0}
    .qty button:last-of-type{border-right:none;}

    details{border-top:1px solid #e5e7eb;padding-top:12px;margin-top:12px;}
    details summary{cursor:pointer;font-weight:800;}
    .muted{color:#6b7280;line-height:1.7;margin-top:8px;}

    ul{margin:10px 0 0 18px;color:#374151;}
    li{margin:6px 0;}

    .footer{margin-top:60px;padding:28px;text-align:center;font-size:14px;color:#6b7280;}
  </style>
</head>

<body>

  <div class="navbar">
    <div class="logo">
      <span class="logo-mark" aria-hidden="true">SV</span>
      <span>Smart <span class="logo-accent">Visual</span></span>
    </div>
    <div class="nav-links">
      <a href="{{ route('shop.home') }}">Accueil</a>
      <a href="/admin">Admin</a>
    </div>
  </div>

  <div class="container">
    <div class="breadcrumb">
      <a href="{{ route('shop.home') }}">Accueil</a> /
      @if(!empty($product->category?->slug))
        <a href="{{ route('shop.category', $product->category->slug) }}">{{ $product->category->name }}</a> /
      @endif
      {{ $product->name }}
    </div>

    @php
      // Même logique que l’accueil : URLs basées sur l’hôte courant (évite APP_PUBLIC_URL / LAN quand tu es en 127.0.0.1).
      $imgUrl = null;
      $origin = rtrim(request()->getSchemeAndHttpHost() . request()->getBaseUrl(), '/');

      $candidates = array_values(array_filter([
          $product->cutout_image ?? null,
          $product->image ?? null,
          $product->image_path ?? null,
          $product->image_url ?? null,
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
                  $imgUrl = $origin . $pathOnly . ($query ? '?' . $query : '');
              } else {
                  $imgUrl = $path;
              }
              break;
          }

          if (\Illuminate\Support\Str::startsWith($path, '/storage/')) {
              $imgUrl = $origin . $path;
              break;
          }

          if (\Illuminate\Support\Str::startsWith($path, 'storage/')) {
              $imgUrl = $origin . '/' . ltrim($path, '/');
              break;
          }

          if (\Illuminate\Support\Str::startsWith($path, '/')) {
              $imgUrl = $origin . $path;
              break;
          }

          $clean = ltrim(preg_replace('#^storage/#', '', $path), '/');
          if ($clean !== '') {
              $imgUrl = $origin . \Illuminate\Support\Facades\Storage::url($clean);
              break;
          }
      }
    @endphp

    <div class="grid">

      <!-- IMAGE -->
      <div class="media-card">
        <div class="media">
          @if($imgUrl)
            <img src="{{ $imgUrl }}" alt="{{ $product->name }}">
          @else
            <img src="https://placehold.co/1200x800?text=Image+indisponible" alt="Produit">
          @endif
        </div>
      </div>

      <!-- INFO -->
      <div class="info-card">
        <span class="badge">{{ strtoupper($product->category?->name ?? 'PRODUIT') }}</span>

        <h1>{{ $product->name }}</h1>

        <div class="price-line">
          <span class="price-amount">{{ number_format((float)$product->price, 2, ',', ' ') }}</span>
          <span class="price-currency">DT</span>
        </div>

        <div class="actions">
          <div class="actions-qty-row">
            <div class="qty">
              <button type="button" onclick="decQty()">−</button>
              <input id="qty" type="text" value="1" inputmode="numeric">
              <button type="button" onclick="incQty()">+</button>
            </div>
          </div>

          <div class="actions-cta-row">
            <button
              class="btn-add-cart"
              type="button"
              title="Ajouter au panier"
              onclick="addProductPageToCart(this)"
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

            <a href="{{ route('shop.visualize', $product->id) }}" class="link-visualize"><span class="viz-ico" aria-hidden="true">🤖</span><span class="viz-label">Visualiser</span></a>
          </div>

          <div class="actions-secondary">
            <a href="{{ route('shop.product.pdf', $product->id) }}" class="btn-action btn-action--pdf">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6Z" stroke="currentColor" stroke-width="1.65" stroke-linejoin="round"/>
                <path d="M14 2v6h6" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M12 11v7M9 15l3 3 3-3" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
              <span>Télécharger le PDF</span>
            </a>
            <button type="button" class="btn-action btn-action--qr" onclick="openQrModal()" aria-haspopup="dialog" aria-controls="qrModal">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <rect x="3" y="3" width="5" height="5" rx="1.2"/>
                <rect x="9.5" y="3" width="5" height="5" rx="1.2"/>
                <rect x="16" y="3" width="5" height="5" rx="1.2"/>
                <rect x="3" y="9.5" width="5" height="5" rx="1.2"/>
                <rect x="16" y="9.5" width="5" height="5" rx="1.2"/>
                <rect x="3" y="16" width="5" height="5" rx="1.2"/>
                <rect x="9.5" y="16" width="5" height="5" rx="1.2"/>
                <rect x="16" y="16" width="5" height="5" rx="1.2"/>
              </svg>
              <span>Code QR</span>
            </button>
          </div>
        </div>

        <details open>
          <summary>Descriptif produit</summary>
          <div class="muted">
            {{ $product->description ?? 'Aucune description disponible.' }}
          </div>
        </details>

        @php
          $chars = $product->characteristics ?? null;
          if (is_string($chars)) {
            $decoded = json_decode($chars, true);
            if (json_last_error() === JSON_ERROR_NONE) $chars = $decoded;
          }
        @endphp

        <details>
          <summary>Caractéristiques</summary>
          <div class="muted">
            @if(is_array($chars) && count($chars))
              <ul>
                @foreach($chars as $k => $v)
                  <li><b>{{ $k }}</b> : {{ is_array($v) ? json_encode($v) : $v }}</li>
                @endforeach
              </ul>
            @else
              Aucune caractéristique.
            @endif
          </div>
        </details>

      </div>
    </div>
  </div>

  <div class="footer">© {{ date('Y') }} Smart Visual — Tous droits réservés</div>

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

  <div
    class="qr-modal"
    id="qrModal"
    role="dialog"
    aria-modal="true"
    aria-labelledby="qrModalTitle"
    aria-hidden="true"
  >
    <div class="qr-modal__backdrop" onclick="closeQrModal()" aria-hidden="true"></div>
    <div class="qr-modal__panel">
      <button type="button" class="qr-modal__close" onclick="closeQrModal()" aria-label="Fermer">✕</button>
      <div class="qr-modal__header">
        <p class="qr-modal__eyebrow">Smart Visual</p>
        <h3 class="qr-modal__title" id="qrModalTitle">Partager ce produit</h3>
        <p class="qr-modal__subtitle">Scannez le code avec votre téléphone</p>
      </div>
      @if(!empty($qrPhoneNeedsLanSetup))
        <details class="qr-modal__help">
          <summary>Le scan ne fonctionne pas sur le mobile ?</summary>
          <div class="qr-modal__help-body">
            Le QR pointe vers <code>127.0.0.1</code>, inaccessible depuis un autre appareil.
            Dans <code>.env</code> : <code>APP_QR_BASE_URL=http://VOTRE_IP:8000</code> puis <code>php artisan config:clear</code>,
            ou ouvrez la fiche avec <code>http://VOTRE_IP:8000/produit/…</code> sur le PC.
          </div>
        </details>
      @endif
      <div class="qr-modal__qr-card">
        <div class="qr-modal__svg-wrap" aria-hidden="true">{!! $qrSvgInline !!}</div>
      </div>
      <p class="qr-modal__hint">Ouvrez la même fiche sur mobile — même réseau Wi‑Fi que cet ordinateur.</p>
      <a href="{{ $qrScanUrl }}" class="qr-modal__btn-open" target="_blank" rel="noopener noreferrer">Ouvrir le lien</a>
      <p class="qr-modal__url">{{ $qrScanUrl }}</p>
    </div>
  </div>

  <script>
    function incQty(){
      const el = document.getElementById('qty');
      let v = parseInt(el.value || '1', 10);
      if (isNaN(v)) v = 1;
      el.value = v + 1;
    }
    function decQty(){
      const el = document.getElementById('qty');
      let v = parseInt(el.value || '1', 10);
      if (isNaN(v)) v = 1;
      el.value = Math.max(1, v - 1);
    }

    function openQrModal() {
      const modal = document.getElementById('qrModal');
      if (!modal) return;
      modal.classList.add('is-open');
      modal.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
    }
    function closeQrModal() {
      const modal = document.getElementById('qrModal');
      if (!modal) return;
      modal.classList.remove('is-open');
      modal.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
    }
    document.addEventListener('keydown', function (e) {
      if (e.key !== 'Escape') return;
      const modal = document.getElementById('qrModal');
      if (modal && modal.classList.contains('is-open')) closeQrModal();
    });

    // ——— Panier (identique à shop/home : KEY, cart, overlay/drawer/cartItems) ———
    const KEY = 'sv_cart_v1';
    let checkoutCategoryUrl = @js(optional($product->category)->slug ? route('shop.category', $product->category->slug) : route('shop.home'));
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
        const res = await fetch(@js(route('checkout.email')), {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': @js(csrf_token()),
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

      checkoutCategoryUrl = categoryUrl || @js(route('shop.home'));
      saveCart();

      if (showToast && document.getElementById('cartToast')) {
        const cartCount = cart.reduce((sum, item) => sum + Number(item.qty || 0), 0);
        const toastImg = document.getElementById('cartToastImage');
        if (toastImg) toastImg.src = image || 'https://placehold.co/240x180?text=Produit';
        const nm = document.getElementById('cartToastName');
        if (nm) nm.textContent = name;
        const pr = document.getElementById('cartToastPrice');
        if (pr) pr.textContent = `${price.toFixed(2).replace('.', ',')} DT`;
        const tc = document.getElementById('cartToastCount');
        if (tc) tc.textContent = String(cartCount);
        const ov = document.getElementById('cartToastOverlay');
        const t = document.getElementById('cartToast');
        if (ov && t) {
          ov.classList.add('open');
          t.classList.add('open');
        }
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

    function addProductPageToCart(btn) {
      let q = parseInt(document.getElementById('qty').value || '1', 10);
      if (isNaN(q) || q < 1) q = 1;
      if (q > 99) q = 99;
      addLineToSharedCart(
        {
          id: {{ (int) $product->id }},
          name: @js($product->name),
          price: {{ (float) $product->price }},
          image: @js($imgUrl ?: ''),
          categoryUrl: checkoutCategoryUrl,
          quantity: q,
          openDrawer: true,
        },
        btn,
      );
    }

    renderCart();
  </script>

  <x-chatbot-widget />

</body>
</html>
