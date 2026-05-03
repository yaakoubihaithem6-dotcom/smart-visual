<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $category->name }} | Smart Visual</title>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
:root{
  --navy:#0a1628;
  --navy2:#112240;
  --gold:#c9993a;
  --bg:#f6f7fb;
  --card:#ffffff;
  --muted:#6b7280;
  --line:rgba(10,22,40,.10);
  --shadow:0 10px 30px rgba(0,0,0,.06);
  --radius:16px;
}
*{box-sizing:border-box}
body{margin:0;font-family:'Plus Jakarta Sans',sans-serif;background:var(--bg);color:#111827;}
a{text-decoration:none;color:inherit}

/* NAV */
.navbar{
  position:sticky;top:0;z-index:50;
  background:#fff;
  border-bottom:1px solid var(--line);
}
.nav-inner{
  max-width:1280px;margin:0 auto;
  display:flex;align-items:center;justify-content:space-between;
  padding:14px 18px;gap:14px;
}
.brand{display:flex;align-items:center;gap:10px;font-weight:800;font-size:18px;}
.brand .mark{
  width:42px;height:42px;border-radius:14px;flex-shrink:0;
  background:linear-gradient(155deg,#132a45 0%,#0a1628 42%,#060d18 100%);
  border:1px solid rgba(197,148,52,.42);
  box-shadow:0 6px 18px rgba(10,22,40,.22), inset 0 1px 0 rgba(255,255,255,.1), inset 0 -2px 6px rgba(0,0,0,.22);
  display:flex;align-items:center;justify-content:center;
  font-weight:950;font-size:15px;color:#e8d5a0;
  letter-spacing:-0.06em;line-height:1;
  text-shadow:0 1px 1px rgba(0,0,0,.4);
}
.brand span{color:var(--gold)}
.nav-right{display:flex;align-items:center;gap:10px;}
.nav-btn{
  padding:10px 14px;border-radius:12px;
  border:1px solid var(--line);
  background:#fff;font-weight:700;color:var(--navy);
}
.nav-btn:hover{border-color:rgba(10,22,40,.25)}
.cart-pill{
  display:flex;align-items:center;gap:8px;
  background:var(--navy);color:#fff;border:none;
  padding:10px 14px;border-radius:12px;font-weight:800;cursor:pointer;
}
.badge{
  background:#ef4444;color:#fff;
  min-width:22px;height:22px;border-radius:999px;
  display:inline-flex;align-items:center;justify-content:center;
  font-size:12px;font-weight:900;
}

/* PAGE */
.container{max-width:1280px;margin:26px auto;padding:0 18px;}
.breadcrumb{font-size:13px;color:var(--muted);margin-bottom:10px;}
.breadcrumb a{color:var(--muted)}
.breadcrumb a:hover{color:var(--gold)}
.head-row{display:flex;align-items:flex-end;justify-content:space-between;gap:14px;flex-wrap:wrap;margin-bottom:18px;}
.title{font-size:34px;margin:0;font-weight:900;letter-spacing:-.02em;}
.sub{color:var(--muted);font-size:14px;margin-top:6px;}

/* GRID */
.grid{
  display:grid;
  grid-template-columns:repeat(auto-fill,minmax(260px,1fr));
  gap:18px;
}
.card{
  background:var(--card);
  border:1px solid rgba(10,22,40,.06);
  border-radius:var(--radius);
  overflow:hidden;
  box-shadow:var(--shadow);
  transition:.2s ease;
}
.card:hover{transform:translateY(-4px)}
.imgwrap{
  height:210px;background:#eef1f6;
  display:flex;align-items:center;justify-content:center;
  overflow:hidden;
}
.imgwrap img{width:100%;height:100%;object-fit:cover}
.content{padding:16px;}
.tag{
  display:inline-flex;align-items:center;gap:6px;
  font-size:12px;font-weight:900;
  color:var(--gold);letter-spacing:.08em;
  text-transform:uppercase;
  margin-bottom:10px;
}
.name{
  font-size:15px;font-weight:800;line-height:1.35;
  min-height:42px;
}
.price-row{
  display:flex;align-items:center;justify-content:space-between;
  margin-top:12px;gap:10px;
}
.price{
  font-size:20px;font-weight:900;color:var(--navy);
}
.price small{font-size:12px;color:var(--muted);font-weight:700}

/* BUTTONS */
.btnrow{display:flex;gap:10px;flex-wrap:wrap;margin-top:14px;}
.btn{
  border:none;cursor:pointer;
  padding:10px 12px;border-radius:12px;
  font-weight:900;font-size:13px;
  display:inline-flex;align-items:center;justify-content:center;gap:8px;
}
.btn-dark{background:var(--navy);color:#fff}
.btn-gold{background:var(--gold);color:var(--navy)}
.btn-ghost{background:#fff;border:1px solid var(--line);color:var(--navy)}
.btn:hover{filter:brightness(.98)}
a.link-visualize{
  display:inline-flex;align-items:center;justify-content:center;gap:10px;
  background:#C59434;color:#000;font-weight:700;font-size:13px;
  padding:10px 20px;border-radius:999px;text-decoration:none;
  box-shadow:0 4px 14px rgba(197,148,52,.35);
  transition:filter .15s, transform .15s, box-shadow .15s;
}
a.link-visualize:hover{
  color:#000;text-decoration:none;filter:brightness(1.06);
  transform:translateY(-1px);box-shadow:0 6px 18px rgba(197,148,52,.45);
}
.link-visualize .viz-ico{font-size:1.15rem;line-height:1}
.empty{padding:60px 0;text-align:center;color:var(--muted);}

/* FOOTER */
.footer{margin:40px 0 20px;text-align:center;color:var(--muted);font-size:13px}

/* CART DRAWER */
.overlay{
  position:fixed;inset:0;background:rgba(10,22,40,.45);
  opacity:0;pointer-events:none;transition:.2s;z-index:90;
}
.overlay.open{opacity:1;pointer-events:auto}
.drawer{
  position:fixed;top:0;right:-420px;height:100%;width:380px;
  background:#fff;z-index:100;transition:.25s ease;
  border-left:1px solid var(--line);
  display:flex;flex-direction:column;
}
.drawer.open{right:0}
.drawer-head{
  padding:16px;border-bottom:1px solid var(--line);
  display:flex;align-items:center;justify-content:space-between;
}
.drawer-head strong{font-size:16px}
.close{
  width:38px;height:38px;border-radius:12px;border:1px solid var(--line);
  background:#fff;cursor:pointer;font-weight:900;
}
.items{padding:14px 16px;overflow:auto;flex:1}
.item{
  display:flex;gap:12px;padding:12px 0;border-bottom:1px solid rgba(10,22,40,.06);
}
.thumb{
  width:54px;height:54px;border-radius:14px;background:#eef1f6;overflow:hidden;
  flex-shrink:0;
}
.thumb img{width:100%;height:100%;object-fit:cover}
.it-title{font-weight:900;font-size:13px;line-height:1.2}
.it-price{color:var(--muted);font-size:13px;margin-top:4px}
.qty{
  display:flex;
  align-items:center;
  gap:8px;
  margin-top:8px;
}
.qbtn{
  width:28px;height:28px;border-radius:10px;border:1px solid var(--line);
  background:#fff;cursor:pointer;font-weight:900;
}
.rbtn{
  width:34px;height:34px;
  border-radius:12px;
  border:1px solid var(--line);
  background:#fff;
  cursor:pointer;
  font-weight:900;
  display:inline-flex;
  align-items:center;
  justify-content:center;
  transition:.15s;
}
.rbtn:hover{background:#fef2f2;border-color:#fecaca}

.drawer-foot{
  padding:16px;border-top:1px solid var(--line);
}
.total{display:flex;justify-content:space-between;font-weight:900;color:var(--navy);margin-bottom:12px}
.checkout{
  width:100%;padding:12px;border-radius:14px;border:none;
  background:var(--navy);color:#fff;font-weight:900;cursor:pointer;
}

/* EMAIL MODAL */
.email-modal-overlay{
  position:fixed;inset:0;background:rgba(10,22,40,.45);
  opacity:0;pointer-events:none;transition:.2s;z-index:120;
}
.email-modal-overlay.open{opacity:1;pointer-events:auto}
.email-modal{
  position:fixed;
  top:50%;left:50%;
  transform:translate(-50%, -50%) scale(.96);
  width:min(92vw, 640px);
  background:#fff;
  border-radius:22px;
  box-shadow:0 20px 60px rgba(0,0,0,.14);
  z-index:130;
  opacity:0;
  pointer-events:none;
  transition:.2s;
  padding:32px;
}
.email-modal.open{
  opacity:1;
  pointer-events:auto;
  transform:translate(-50%, -50%) scale(1);
}
.email-close{
  position:absolute;top:18px;right:18px;
  width:40px;height:40px;border-radius:999px;
  border:1px solid var(--line);background:#fff;cursor:pointer;
  font-size:20px;
}
.email-title{
  font-size:28px;font-weight:900;line-height:1.2;margin:18px 0 24px;
  color:#1f2937;
}
.email-label{display:block;font-weight:700;margin-bottom:8px}
.email-input{
  width:100%;
  border:1px solid #d1d5db;
  border-radius:12px;
  padding:14px 16px;
  font-size:16px;
  outline:none;
}
.email-input:focus{border-color:#111827}
.email-input.email-input--invalid{border-color:#dc2626;box-shadow:0 0 0 1px rgba(220,38,38,.12)}
.email-btn{
  margin-top:16px;
  width:100%;
  border:none;
  border-radius:12px;
  padding:16px;
  background:#e60023;
  color:#fff;
  font-weight:900;
  cursor:pointer;
  font-size:16px;
}
.email-divider{
  height:1px;background:#e5e7eb;margin:30px 0 18px;
}
.oauth-box{
  margin-top:26px;
  background:#f3f4f6;
  border-radius:16px;
  padding:24px;
  text-align:center;
}
.oauth-title{
  font-size:18px;font-weight:900;margin-bottom:18px;color:#1f2937;
}
.oauth-icons{
  display:flex;align-items:center;justify-content:center;gap:12px;
  flex-wrap:wrap;
}
.oauth-google-wrap{flex-direction:column;gap:10px}
.oauth-google-mark{
  display:inline-flex;align-items:center;justify-content:center;
  width:56px;height:56px;border-radius:50%;background:#fff;
  box-shadow:0 2px 8px rgba(0,0,0,.08);
}
.oauth-google-mark svg{display:block}
.email-error,.email-success{
  margin-top:14px;
  border-radius:14px;
  font-size:14px;
  line-height:1.5;
  display:none;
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
</style>
</head>
<body>

<div class="navbar">
  <div class="nav-inner">
    <a class="brand" href="{{ route('shop.home') }}">
      <div class="mark">SV</div>
      Smart <span>Visual</span>
    </a>

    <div class="nav-right">
      <a class="nav-btn" href="{{ route('shop.home') }}">Accueil</a>
      <a class="nav-btn" href="/admin">Admin</a>
      <button class="cart-pill" type="button" onclick="openCart()">
        🛒 Panier <span class="badge" id="cartCount">0</span>
      </button>
    </div>
  </div>
</div>

<div class="container">

  <div class="breadcrumb">
    <a href="{{ route('shop.home') }}">Accueil</a> / {{ $category->name }}
  </div>

  <div class="head-row">
    <div>
      <h1 class="title">{{ $category->name }}</h1>
      <div class="sub">Tous les produits ajoutés par l’admin dans cette catégorie.</div>
    </div>
  </div>

  @if($products->count() > 0)
    <div class="grid">
      @foreach($products as $product)
        @php
          // Même logique que l’accueil : hôte courant + cutout / image (évite APP_PUBLIC_URL / chemins storage cassés).
          $img = null;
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
            if (str_starts_with($path, '[')) {
              $decoded = json_decode($path, true);
              if (is_array($decoded) && isset($decoded[0])) {
                $path = trim(str_replace('\\', '/', (string) $decoded[0]));
              }
            }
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
            $img = 'https://placehold.co/800x600?text=Image+indisponible';
          }
        @endphp

        <div class="card">
          <div class="imgwrap">
            <img src="{{ $img }}" alt="{{ $product->name }}">
          </div>

          <div class="content">
            <div class="tag">{{ $category->name }}</div>
            <div class="name">{{ $product->name }}</div>

            <div class="price-row">
              <div class="price">
                {{ number_format((float)$product->price, 2, ',', ' ') }} <small>DT</small>
              </div>
            </div>

            <div class="btnrow">
              <a class="btn btn-dark" href="{{ route('shop.product', $product->id) }}">👁️ Voir</a>
              <a class="link-visualize" href="{{ route('shop.visualize', $product->id) }}"><span class="viz-ico" aria-hidden="true">🤖</span><span class="viz-label">Visualiser</span></a>
              <button class="btn btn-ghost" type="button" onclick="openProductQr({{ (int)$product->id }}, @js($product->name))">📱 QR Code</button>

              <button class="btn btn-ghost" type="button"
                onclick="addToCart({
                  id: {{ (int)$product->id }},
                  name: @js($product->name),
                  price: {{ (float)$product->price }},
                  image: @js($img)
                })">
                ➕ Ajouter au panier
              </button>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  @else
    <div class="empty">Aucun produit disponible dans cette catégorie.</div>
  @endif

  <div class="footer">© {{ date('Y') }} Smart Visual — Tous droits réservés.</div>
</div>

<div class="overlay" id="overlay" onclick="closeCart()"></div>
<div class="drawer" id="drawer">
  <div class="drawer-head">
    <strong>🛒 Mon panier</strong>
    <button class="close" type="button" onclick="closeCart()">✕</button>
  </div>

  <div class="items" id="cartItems"></div>

  <div class="drawer-foot">
    <div class="total">
      <span>Total</span>
      <span id="cartTotal">0,00 DT</span>
    </div>

    <button class="checkout" type="button" onclick="openEmailModal()">✅ Commander</button>
  </div>
</div>

<!-- EMAIL MODAL -->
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

<div id="productQrModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.4);z-index:140;">
  <div style="max-width:360px;margin:8vh auto;background:#fff;border-radius:14px;padding:16px;position:relative;">
    <button type="button" onclick="closeProductQr()" style="position:absolute;right:10px;top:10px;border:none;background:transparent;font-size:18px;cursor:pointer;">✕</button>
    <h3 id="productQrTitle" style="margin:0 0 10px;">QR Code Produit</h3>
    <img id="productQrImage" src="" alt="QR Code produit" style="width:100%;height:auto;">
    <div style="margin-top:10px;font-size:13px;color:#6b7280;">Scannez pour ouvrir cette fiche produit.</div>
  </div>
</div>

<script>
  const KEY = 'sv_cart_v1';
  let cart = JSON.parse(localStorage.getItem(KEY) || '[]');

  function saveCart(){
    localStorage.setItem(KEY, JSON.stringify(cart));
    renderCart();
  }

  function formatDT(n){
    return (Number(n).toFixed(2)).replace('.', ',') + ' DT';
  }

  function addToCart(p){
    const found = cart.find(x => x.id === p.id);
    if(found) found.qty += 1;
    else cart.push({ ...p, qty: 1 });
    saveCart();
    openCart();
  }

  function qty(id, delta){
    const item = cart.find(x => x.id === id);
    if(!item) return;
    item.qty += delta;
    if(item.qty <= 0) cart = cart.filter(x => x.id !== id);
    saveCart();
  }

  function removeItem(id){
    cart = cart.filter(x => x.id !== id);
    saveCart();
  }

  function openCart(){
    document.getElementById('overlay').classList.add('open');
    document.getElementById('drawer').classList.add('open');
  }

  function closeCart(){
    document.getElementById('overlay').classList.remove('open');
    document.getElementById('drawer').classList.remove('open');
  }

  function openEmailModal(){
    if(cart.length === 0){
      alert('Votre panier est vide.');
      return;
    }

    document.getElementById('emailOverlay').classList.add('open');
    document.getElementById('emailModal').classList.add('open');
  }

  function closeEmailModal(){
    document.getElementById('emailOverlay').classList.remove('open');
    document.getElementById('emailModal').classList.remove('open');
  }

  function clearCheckoutFieldErrors(){
    ['checkoutLastName','checkoutFirstName','checkoutPhone','checkoutAddress','checkoutEmail'].forEach(function(id){
      var el=document.getElementById(id);
      if(el) el.classList.remove('email-input--invalid');
    });
  }

  function validateCheckoutFields(lastName, firstName, phone, address, email){
    var nameRe=/^[\p{L}\s'\-.]{2,80}$/u;
    if(!lastName||!firstName||!phone||!address||!email){
      return{ok:false,msg:'Veuillez remplir tous les champs.',field:null};
    }
    if(!nameRe.test(lastName)){
      return{ok:false,msg:'Nom : 2 à 80 caractères (lettres, espaces, tiret, apostrophe uniquement).',field:'checkoutLastName'};
    }
    if(!nameRe.test(firstName)){
      return{ok:false,msg:'Prénom : 2 à 80 caractères (lettres, espaces, tiret, apostrophe uniquement).',field:'checkoutFirstName'};
    }
    var phoneDigits=phone.replace(/\D/g,'');
    if(phoneDigits.length>=14&&phoneDigits.startsWith('00216')){
      phoneDigits=phoneDigits.slice(5);
    }else if(phoneDigits.length>=11&&phoneDigits.startsWith('216')){
      phoneDigits=phoneDigits.slice(3);
    }
    if(phoneDigits.length!==8){
      return{ok:false,msg:'Téléphone : exactement 8 chiffres pour le numéro national (ex. 12 345 678 ou +216 12 345 678).',field:'checkoutPhone'};
    }
    if(address.length<5||address.length>500){
      return{ok:false,msg:'Adresse : entre 5 et 500 caractères.',field:'checkoutAddress'};
    }
    var emailRe=/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/i;
    if(!emailRe.test(email)){
      return{ok:false,msg:'Adresse e-mail invalide (ex. prenom@gmail.com).',field:'checkoutEmail'};
    }
    return{ok:true};
  }

  async function submitCheckoutEmail(){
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

    var check=validateCheckoutFields(lastName,firstName,phone,address,email);
    if(!check.ok){
      errorBox.textContent=check.msg;
      errorBox.style.display='block';
      if(check.field){
        var bad=document.getElementById(check.field);
        if(bad) bad.classList.add('email-input--invalid');
      }else{
        ['checkoutLastName','checkoutFirstName','checkoutPhone','checkoutAddress','checkoutEmail'].forEach(function(id){
          var el=document.getElementById(id);
          if(el&&!el.value.trim()) el.classList.add('email-input--invalid');
        });
      }
      return;
    }

    try{
      const res = await fetch("{{ route('checkout.email') }}", {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}',
          'Accept': 'application/json'
        },
        body: JSON.stringify({
          last_name: lastName,
          first_name: firstName,
          phone: phone,
          address: address,
          email: email,
          cart: cart
        })
      });

      const data = await res.json();

      if(!res.ok){
        if(data.errors){
          const firstField = Object.keys(data.errors)[0];
          errorBox.textContent = (data.errors[firstField] && data.errors[firstField][0])
            ? data.errors[firstField][0]
            : (data.message || 'Erreur lors de l’envoi de l’email.');
        }else{
          errorBox.textContent = data.message || 'Erreur lors de l’envoi de l’email.';
        }
        errorBox.style.display = 'block';
        return;
      }

      successBox.textContent = '';
      successBox.style.display = 'block';
      var okP = document.createElement('p');
      okP.className = 'email-success__text';
      okP.innerHTML =
        '<span class="email-success__title">Merci pour votre commande.</span>' +
        'Votre demande a bien été enregistrée. Un <strong>e-mail de validation</strong> vient de vous être envoyé à l’adresse indiquée. Ouvrez ce message et utilisez le lien ou le bouton qu’il contient pour confirmer votre adresse e-mail et finaliser votre commande.' +
        '<span class="email-success__hint">Le lien est valable 30 minutes. Si vous ne voyez pas notre message, vérifiez aussi votre dossier <strong>courrier indésirable</strong> (spam).</span>';
      successBox.appendChild(okP);

    }catch(e){
      errorBox.textContent = 'Erreur réseau. Réessayez.';
      errorBox.style.display = 'block';
    }
  }

  function openProductQr(productId, productName){
    const modal = document.getElementById('productQrModal');
    const img = document.getElementById('productQrImage');
    const title = document.getElementById('productQrTitle');

    img.src = `{{ url('/produit') }}/${productId}/qr`;
    title.textContent = `QR Code — ${productName}`;
    modal.style.display = 'block';
  }

  function closeProductQr(){
    const modal = document.getElementById('productQrModal');
    const img = document.getElementById('productQrImage');
    modal.style.display = 'none';
    img.src = '';
  }

  function renderCart(){
    const count = cart.reduce((s,i)=>s+i.qty,0);
    document.getElementById('cartCount').textContent = count;

    const total = cart.reduce((s,i)=>s+(i.price*i.qty),0);
    document.getElementById('cartTotal').textContent = formatDT(total);

    const box = document.getElementById('cartItems');
    if(cart.length === 0){
      box.innerHTML = '<div style="color:#6b7280;padding:18px;">Votre panier est vide.</div>';
      return;
    }

    box.innerHTML = cart.map(i => `
      <div class="item">
        <div class="thumb"><img src="${i.image}" alt=""></div>

        <div style="flex:1;min-width:0">
          <div class="it-title">${i.name}</div>
          <div class="it-price">${formatDT(i.price)} × ${i.qty}</div>

          <div class="qty">
            <button class="qbtn" type="button" onclick="qty(${i.id},-1)">−</button>
            <strong>${i.qty}</strong>
            <button class="qbtn" type="button" onclick="qty(${i.id},1)">+</button>
            <button class="rbtn" type="button" onclick="removeItem(${i.id})" title="Supprimer">🗑️</button>
          </div>
        </div>
      </div>
    `).join('');
  }

  renderCart();
</script>

<x-chatbot-widget />

</body>
</html>