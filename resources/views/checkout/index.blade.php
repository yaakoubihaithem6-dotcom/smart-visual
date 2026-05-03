@extends('shop.layout', [
    'title' => 'Commander',
    'hidePromoBar' => true,
    'hideHeaderSearch' => true,
    'bodyClass' => 'page-checkout',
])

@section('content')
<style>
  body.page-checkout{
    background:
      radial-gradient(ellipse 100% 480px at 50% -8%, rgba(19,42,69,.07) 0%, transparent 55%),
      linear-gradient(180deg, #eef2f6 0%, #f4f6f9 45%, #f8fafc 100%);
    background-attachment: fixed;
  }
  body.page-checkout .header{
    background: rgba(255,255,255,.94);
    backdrop-filter: blur(12px);
    border-bottom: 1px solid rgba(15,23,42,.07);
    box-shadow: 0 1px 0 rgba(255,255,255,.8);
  }
  body.page-checkout .footer{opacity:.88;font-size:12px}

  .checkout-shell{
    max-width:1040px;
    margin:0 auto;
    padding:8px 4px 40px;
  }
  .checkout-eyebrow{
    font-size:11px;
    font-weight:800;
    letter-spacing:.14em;
    text-transform:uppercase;
    color:#64748b;
    margin:0 0 8px;
  }
  .checkout-title{
    margin:0 0 10px;
    font-size:clamp(26px, 4vw, 34px);
    font-weight:900;
    letter-spacing:-.03em;
    color:#0f172a;
    line-height:1.15;
  }
  .checkout-sub{
    margin:0 0 22px;
    max-width:52ch;
    color:#64748b;
    font-size:15px;
    line-height:1.55;
    font-weight:500;
  }
  .checkout-grid{
    display:grid;
    grid-template-columns:1.15fr .85fr;
    gap:20px;
    align-items:start;
  }
  .checkout-card{
    background:#fff;
    border:1px solid rgba(15,23,42,.08);
    border-radius:20px;
    padding:22px 22px 24px;
    box-shadow:
      0 1px 0 rgba(255,255,255,.9) inset,
      0 18px 40px rgba(15,23,42,.06);
  }
  .checkout-card h3{
    margin:0 0 4px;
    font-size:17px;
    font-weight:900;
    color:#0f172a;
    letter-spacing:-.02em;
  }
  .checkout-card__meta{
    margin:0 0 18px;
    font-size:13px;
    color:#94a3b8;
    font-weight:600;
  }
  .row{display:grid;grid-template-columns:1fr 1fr;gap:14px}
  .field{display:flex;flex-direction:column;gap:7px;margin-bottom:14px}
  .field label{
    font-size:11px;
    font-weight:800;
    color:#475569;
    text-transform:uppercase;
    letter-spacing:.06em;
  }
  .field input{
    border:1px solid #e2e8f0;
    border-radius:14px;
    padding:12px 14px;
    outline:none;
    font-size:14px;
    color:#0f172a;
    background:#fafbfc;
    transition:border-color .18s ease, box-shadow .18s ease, background .18s ease;
  }
  .field input:hover{border-color:#cbd5e1;background:#fff}
  .field input:focus{
    border-color:#132a45;
    background:#fff;
    box-shadow:0 0 0 3px rgba(19,42,69,.09);
  }
  .alert{
    border-radius:16px;
    padding:16px 18px;
    margin:0 0 20px;
    font-size:14px;
    line-height:1.55;
    font-weight:600;
    border:1px solid transparent;
  }
  .alert-success{
    color:#0f5132;
    background:linear-gradient(135deg,#ecfdf5 0%,#d1fae5 100%);
    border-color:rgba(16,185,129,.35);
    box-shadow:0 8px 24px rgba(5,150,105,.1);
  }
  .alert-success strong{display:block;margin-bottom:6px;font-weight:800;color:#047857;font-size:15px}
  .alert-error{
    color:#7f1d1d;
    background:linear-gradient(135deg,#fff7f7 0%,#fef2f2 100%);
    border-color:rgba(248,113,113,.35);
    box-shadow:0 6px 20px rgba(127,29,29,.06);
  }
  .muted{color:#64748b;font-size:13px}
  .line{height:1px;background:linear-gradient(90deg,transparent,#e2e8f0,transparent);margin:18px 0 16px}
  .summary-list{display:flex;flex-direction:column;gap:20px}
  /* Une ligne = visuel type fiche produit : grande image centrée, titre dessous */
  .summary-row{
    display:flex;
    flex-direction:column;
    align-items:stretch;
    padding:0;
    overflow:hidden;
    background:#fff;
    border:1px solid #e8ecf1;
    border-radius:20px;
    box-shadow:0 8px 28px rgba(15,23,42,.07);
    transition:border-color .2s ease, box-shadow .2s ease;
  }
  .summary-row:hover{
    border-color:#d1d9e6;
    box-shadow:0 12px 36px rgba(15,23,42,.1);
  }
  .summary-row__media{
    margin:0;
    padding:20px 20px 8px;
    background:linear-gradient(180deg,#fafbfc 0%,#fff 55%);
    border-bottom:1px solid #f1f5f9;
    display:flex;
    align-items:center;
    justify-content:center;
    min-height:200px;
    max-height:min(52vh, 340px);
  }
  .summary-row__media img{
    display:block;
    max-width:100%;
    width:auto;
    height:auto;
    max-height:min(48vh, 300px);
    object-fit:contain;
    object-position:center;
    border-radius:14px;
  }
  .summary-row__title{
    margin:0;
    padding:18px 20px 6px;
    font-size:clamp(15px, 2.4vw, 18px);
    font-weight:800;
    line-height:1.35;
    letter-spacing:-.02em;
    color:#0f172a;
    text-align:center;
  }
  .summary-row__footer{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    padding:0 20px 18px;
    margin-top:4px;
  }
  .summary-row__qty{
    font-size:13px;
    font-weight:700;
    color:#64748b;
    letter-spacing:.02em;
  }
  .summary-row__price{
    font-weight:950;
    font-size:17px;
    color:#0f172a;
    white-space:nowrap;
  }
  .total{
    display:flex;
    justify-content:space-between;
    align-items:center;
    font-size:18px;
    font-weight:950;
    margin-top:14px;
    padding-top:14px;
    border-top:2px solid #0f172a;
    color:#0f172a;
  }
  .ghost{
    width:100%;
    margin-top:18px;
    border:1px solid rgba(15,23,42,.1);
    background:linear-gradient(180deg,#fff 0%,#f8fafc 100%);
    color:#0f172a;
    border-radius:14px;
    padding:14px 18px;
    font-weight:800;
    font-size:14px;
    cursor:pointer;
    letter-spacing:.01em;
    box-shadow:0 2px 8px rgba(15,23,42,.04);
    transition:background .15s ease, border-color .15s ease, transform .12s ease, box-shadow .15s ease;
  }
  .ghost:hover{
    background:#fff;
    border-color:#132a45;
    box-shadow:0 4px 16px rgba(19,42,69,.1);
  }
  .ghost:active{transform:translateY(1px)}
  @media (max-width:900px){
    .checkout-grid{grid-template-columns:1fr}
    .row{grid-template-columns:1fr}
  }
</style>

<div class="checkout-shell">
  <p class="checkout-eyebrow">Finalisation</p>
  <h1 class="checkout-title">Commande</h1>
  <p class="checkout-sub">
    Vérifiez vos informations de livraison et le récapitulatif de votre commande. Les champs ci-dessous reprennent les données transmises lors de votre achat.
  </p>

  @if(session('success'))
    <div class="alert alert-success">
      <strong>Confirmation</strong>
      {{ session('success') }}
    </div>
  @endif
  @if(session('error'))
    <div class="alert alert-error">{{ session('error') }}</div>
  @endif

  <div class="checkout-grid">
    <section class="checkout-card">
      <h3>Coordonnées</h3>
      <p class="checkout-card__meta">Lecture seule côté serveur — conservées pour votre dossier commande.</p>

      <div class="row">
        <div class="field">
          <label for="firstName">Prénom</label>
          <input id="firstName" type="text" value="{{ $customer['first_name'] ?? '' }}" placeholder="Prénom" readonly>
        </div>
        <div class="field">
          <label for="lastName">Nom</label>
          <input id="lastName" type="text" value="{{ $customer['last_name'] ?? '' }}" placeholder="Nom" readonly>
        </div>
      </div>

      <div class="row">
        <div class="field">
          <label for="phone">Téléphone</label>
          <input id="phone" type="text" value="{{ $customer['phone'] ?? '' }}" placeholder="Téléphone" readonly>
        </div>
        <div class="field">
          <label for="email">E-mail</label>
          <input id="email" type="email" value="{{ $email ?? '' }}" placeholder="email@exemple.com" readonly>
        </div>
      </div>

      <div class="field" style="margin-bottom:0">
        <label for="address">Adresse de livraison</label>
        <input id="address" type="text" value="{{ $customer['address'] ?? '' }}" placeholder="Adresse complète" readonly>
      </div>
    </section>

    <aside class="checkout-card checkout-card--summary">
      <h3>Récapitulatif</h3>
      <p class="checkout-card__meta">Aperçu des articles — montants en dinars tunisiens (DT).</p>
      <div id="summaryList" class="summary-list">
        @forelse($cart as $item)
          @php
            $thumbSrc = trim((string) ($item['image'] ?? ''));
            if ($thumbSrc === '') {
                $thumbSrc = 'https://placehold.co/720x420/f1f5f9/94a3b8?text=Smart+Visual';
            }
            $lineName = $item['name'] ?? 'Produit';
            $lineQty = (int) ($item['qty'] ?? 1);
            $lineTotal = number_format(((float) ($item['price'] ?? 0)) * $lineQty, 2, ',', ' ');
          @endphp
          <article class="summary-row">
            <div class="summary-row__media">
              <img src="{{ $thumbSrc }}" alt="{{ $lineName }}" loading="lazy" decoding="async">
            </div>
            <h4 class="summary-row__title">{{ $lineName }}</h4>
            <div class="summary-row__footer">
              <span class="summary-row__qty">Quantité × {{ $lineQty }}</span>
              <span class="summary-row__price">{{ $lineTotal }} DT</span>
            </div>
          </article>
        @empty
          <div id="emptySummary" class="muted">Panier en cours de chargement…</div>
        @endforelse
      </div>

      <div class="line"></div>

      <div class="total">
        <span>Total TTC</span>
        <span id="summaryTotal">
          {{ number_format(collect($cart)->sum(fn($i) => ((float)($i['price'] ?? 0))*((int)($i['qty'] ?? 1))), 2, ',', ' ') }} DT
        </span>
      </div>

      <button type="button" class="ghost" onclick="window.location.href='{{ route('shop.home') }}'">
        Retour à la boutique
      </button>
    </aside>
  </div>
</div>

<script>
  const CART_KEY = 'sv_cart_v1';
  const PROFILE_KEY = 'sv_checkout_profile_v1';

  function formatDT(value){
    return Number(value || 0).toFixed(2).replace('.', ',') + ' DT';
  }

  function escapeAttr(value){
    return String(value ?? '')
      .replace(/&/g, '&amp;')
      .replace(/"/g, '&quot;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;');
  }

  function readLocalCart(){
    try{
      const parsed = JSON.parse(localStorage.getItem(CART_KEY) || '[]');
      return Array.isArray(parsed) ? parsed : [];
    }catch(e){
      return [];
    }
  }

  function renderSummaryFromCart(cart){
    const list = document.getElementById('summaryList');
    const totalEl = document.getElementById('summaryTotal');
    if(!list || !totalEl) return;

    if(!Array.isArray(cart) || cart.length === 0){
      list.innerHTML = '<div class="muted">Votre panier est vide. Ajoutez des produits depuis le catalogue.</div>';
      totalEl.textContent = formatDT(0);
      return;
    }

    const placeholderThumb = 'https://placehold.co/720x420/f1f5f9/94a3b8?text=Smart+Visual';
    list.innerHTML = cart.map((item) => {
      const qty = Number(item.qty || 1);
      const price = Number(item.price || 0);
      const nm = String(item.name || 'Produit').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
      const rawThumb = String(item.image || '').trim();
      const thumb = rawThumb !== '' ? rawThumb : placeholderThumb;
      return `
        <article class="summary-row">
          <div class="summary-row__media">
            <img src="${escapeAttr(thumb)}" alt="${nm}" loading="lazy" decoding="async">
          </div>
          <h4 class="summary-row__title">${nm}</h4>
          <div class="summary-row__footer">
            <span class="summary-row__qty">Quantité × ${qty}</span>
            <span class="summary-row__price">${formatDT(price * qty)}</span>
          </div>
        </article>
      `;
    }).join('');

    const total = cart.reduce((sum, item) => sum + (Number(item.price || 0) * Number(item.qty || 1)), 0);
    totalEl.textContent = formatDT(total);
  }

  function hydrateProfileFromLocal(){
    try{
      const profile = JSON.parse(localStorage.getItem(PROFILE_KEY) || '{}');
      if(!profile || typeof profile !== 'object') return;
      const fn = document.getElementById('firstName');
      const ln = document.getElementById('lastName');
      const ph = document.getElementById('phone');
      const ad = document.getElementById('address');
      const em = document.getElementById('email');
      if(fn && !fn.value && profile.first_name) fn.value = profile.first_name;
      if(ln && !ln.value && profile.last_name) ln.value = profile.last_name;
      if(ph && !ph.value && profile.phone) ph.value = profile.phone;
      if(ad && !ad.value && profile.address) ad.value = profile.address;
      if(em && !em.value && profile.email) em.value = profile.email;
    }catch(e){}
  }

  document.addEventListener('DOMContentLoaded', function(){
    hydrateProfileFromLocal();
    const hasServerRows = {{ count($cart ?? []) > 0 ? 'true' : 'false' }};
    if(!hasServerRows){
      renderSummaryFromCart(readLocalCart());
    }
  });
</script>
@endsection
