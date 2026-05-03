@extends('shop.layout', [
    'title' => 'Visualiser - ' . $product->name,
    'hidePromoBar' => true,
    'hideHeaderSearch' => true,
])

@section('content')
<style>
  :root{
    --sv-navy:#0a1628;
    --sv-navy2:#112240;
    --sv-gold:#c59434;
    --sv-muted:#6b7280;
  }
  .sv-wrap{
    max-width:1280px;margin:0 auto;padding:28px 18px 40px;
    background:linear-gradient(180deg, transparent 0%, rgba(10,22,40,.02) 100%);
  }
  .sv-breadcrumb{
    display:inline-flex;align-items:center;gap:8px;flex-wrap:wrap;
    color:var(--sv-muted);font-size:13px;font-weight:600;margin-bottom:16px;
    padding:8px 14px;background:#fff;border-radius:999px;
    border:1px solid rgba(10,22,40,.08);box-shadow:0 2px 12px rgba(10,22,40,.04);
  }
  .sv-breadcrumb a{color:var(--sv-navy);text-decoration:none}
  .sv-breadcrumb a:hover{text-decoration:underline;color:var(--sv-gold)}

  .sv-head{display:flex;align-items:flex-start;justify-content:space-between;gap:18px;flex-wrap:wrap;margin:6px 0 26px}
  .sv-title{
    font-size:clamp(1.35rem, 2.5vw, 1.85rem);font-weight:950;margin:0;line-height:1.2;
    color:var(--sv-navy);letter-spacing:-.02em;
  }
  .sv-sub{color:var(--sv-muted);max-width:720px;line-height:1.65;margin-top:10px;font-size:15px}

  .sv-grid{
    display:grid;
    grid-template-columns: 400px 1fr 1fr;
    gap:24px;
    align-items:start;
  }
  @media(max-width:1100px){
    .sv-grid{grid-template-columns:1fr}
  }

  .sv-card,.sv-panel{
    background:linear-gradient(180deg,#fff 0%,#fafbfc 100%);
    border:1px solid rgba(10,22,40,.08);
    border-radius:22px;
    box-shadow:0 10px 40px rgba(10,22,40,.08), 0 2px 8px rgba(10,22,40,.04);
    overflow:hidden;
  }
  .sv-h,.sv-ph{
    padding:16px 18px;
    border-bottom:1px solid rgba(10,22,40,.06);
    font-weight:950;
    font-size:14px;
    color:var(--sv-navy);
    background:linear-gradient(90deg, rgba(197,148,52,.08) 0%, transparent 100%);
    border-left:4px solid var(--sv-gold);
  }
  .sv-b,.sv-pb{padding:18px}

  .sv-product{display:flex;gap:14px;align-items:flex-start}
  .sv-product img{
    width:128px;height:96px;object-fit:contain;
    background:linear-gradient(145deg,#f8fafc,#fff);
    border-radius:16px;border:1px solid rgba(10,22,40,.08);padding:10px;
    box-shadow:inset 0 1px 0 rgba(255,255,255,.9);
  }
  .sv-muted{color:var(--sv-muted);font-size:13px}
  .sv-price{font-weight:950;font-size:20px;margin-top:8px;color:var(--sv-navy)}
  .sv-cat{margin-top:8px}

  .sv-btn{
    display:inline-flex;align-items:center;justify-content:center;gap:10px;
    border:none;border-radius:999px;padding:13px 20px;font-weight:900;font-size:14px;cursor:pointer;
    text-decoration:none;transition:transform .15s, box-shadow .15s, filter .15s;
  }
  .sv-btn-primary{
    background:linear-gradient(165deg,var(--sv-navy) 0%,var(--sv-navy2) 100%);
    color:#fff;
    box-shadow:0 6px 20px rgba(10,22,40,.25);
  }
  .sv-btn-primary:hover{filter:brightness(1.06);transform:translateY(-1px)}
  .sv-btn-primary:disabled{opacity:.65;cursor:not-allowed;transform:none}
  .sv-btn-ghost{
    background:#fff;border:1px solid rgba(10,22,40,.12);color:var(--sv-navy);
    box-shadow:0 2px 10px rgba(10,22,40,.05);
  }
  .sv-btn-ghost:hover{border-color:rgba(197,148,52,.45);transform:translateY(-1px)}

  .sv-drop{
    border:2px dashed rgba(10,22,40,.15);border-radius:20px;
    background:linear-gradient(180deg,#f9fafb,#f3f4f6);
    padding:28px 18px;text-align:center;transition:.2s;position:relative;
  }
  .sv-drop.drag{
    border-color:var(--sv-gold);
    background:linear-gradient(180deg,#fffbeb,#fff);
    box-shadow:0 0 0 4px rgba(197,148,52,.12);
  }
  .sv-error{
    margin-top:12px;background:#fef2f2;border:1px solid #fecaca;color:#991b1b;
    padding:12px 14px;border-radius:16px;font-weight:800;font-size:13px;
    white-space:pre-wrap;
  }
  .sv-note{
    margin-top:12px;padding:12px 14px;border-radius:16px;
    border:1px solid #fde68a;background:#fffbeb;color:#92400e;
    font-weight:800;font-size:13px;
  }

  .sv-ph{
    display:flex;align-items:center;justify-content:space-between;
    gap:10px;
  }
  .sv-status{
    display:inline-flex;align-items:center;gap:8px;
    font-size:12px;font-weight:950;padding:7px 12px;border-radius:999px;
    background:#f1f5f9;white-space:nowrap;
  }
  .sv-status.ok{background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0}
  .sv-status.wait{background:#eff6ff;color:#1d4ed8;border:1px solid #bfdbfe}
  .sv-status.warn{background:#fffbeb;color:#92400e;border:1px solid #fde68a}

  .sv-imgbox{
    border:1px solid rgba(10,22,40,.08);
    background:linear-gradient(145deg,#fff,#f8fafc);
    border-radius:18px;overflow:hidden;
    min-height:280px;
  }
  .sv-img{
    width:100%;
    height:460px;
    object-fit:contain;
    display:block;
    background:#fff;
  }
  .sv-empty{
    min-height:320px;display:flex;align-items:center;justify-content:center;
    text-align:center;padding:24px;color:var(--sv-muted);
    font-weight:600;font-size:14px;line-height:1.5;max-width:280px;margin:0 auto;
  }
  @media(max-width:1100px){
    .sv-img{height:360px}
    .sv-empty{min-height:240px}
  }

  .sv-actions{display:flex;gap:12px;flex-wrap:wrap;margin-top:16px}
  .sv-divider{height:1px;background:linear-gradient(90deg,transparent,rgba(10,22,40,.08),transparent);margin:18px 0}
</style>

@php
  $productImgPath = $product->cutout_image ?: $product->image;
  $productImgUrl  = $productImgPath ? asset('storage/' . $productImgPath) : 'https://via.placeholder.com/300x200?text=Image+Produit';
@endphp

<div class="sv-wrap">
  <div class="sv-breadcrumb">
    <a href="{{ route('shop.home') }}">Accueil</a>
    → <a href="{{ route('shop.product', $product->id) }}">Produit</a>
    → Visualiser (IA)
  </div>

  <div class="sv-head">
    <div>
      <h2 class="sv-title">Visualiser : {{ $product->name }}</h2>
      <div class="sv-sub">
        Choisis une photo de ton espace (salon). Tu verras <b>Avant</b> immédiatement,
        puis <b>Après</b> (Gemini ou image DB fallback) dans la même page.
      </div>
    </div>

    <a class="sv-btn sv-btn-ghost" href="{{ route('shop.product', $product->id) }}">⬅ Retour produit</a>
  </div>

  <div class="sv-grid">

    {{-- COL 1 : Produit & Upload --}}
    <div class="sv-card">
      <div class="sv-h">Produit & Upload</div>
      <div class="sv-b">

        <div class="sv-product">
          <img src="{{ $productImgUrl }}" alt="{{ $product->name }}"
               onerror="this.src='https://via.placeholder.com/300x200?text=Image+Produit'">
          <div style="flex:1">
            <div style="font-weight:950;line-height:1.25">{{ $product->name }}</div>
            <div class="sv-muted sv-cat">
              Catégorie : <strong>{{ $product->category->name ?? '—' }}</strong>
            </div>
            <div class="sv-price">
              {{ number_format($product->price, 2, ',', ' ') }} <span class="sv-muted">DT</span>
            </div>
          </div>
        </div>

        <div class="sv-divider"></div>

        <form id="vizForm" enctype="multipart/form-data">
          <input type="hidden" id="product_id" value="{{ $product->id }}">

          <div class="sv-drop" id="dropZone">
            <div style="font-size:34px;line-height:1">📷</div>
            <div style="font-weight:950;margin-top:10px">Glisse ta photo ici</div>
            <div class="sv-muted" style="margin-top:6px">
              ou clique pour choisir un fichier (JPG/PNG/WebP — max 5MB)
            </div>

            <input type="file" id="room_image" accept="image/*" required
                   style="opacity:0;position:absolute;inset:0;cursor:pointer">
          </div>

          <div class="sv-muted" style="margin-top:10px">
            ✅ Astuce : prends la pièce entière et laisse le sol visible (meilleure perspective).
          </div>

          <div id="errBox" class="sv-error" style="display:none;"></div>
          <div id="infoBox" class="sv-note" style="display:none;"></div>

          <div class="sv-actions">
            <button class="sv-btn sv-btn-primary" id="generateBtn" type="submit">⚡ Générer</button>
            <button class="sv-btn sv-btn-ghost" id="clearBtn" type="button">🧹 Effacer</button>
          </div>
        </form>

      </div>
    </div>

    {{-- COL 2 : Avant --}}
    <div class="sv-panel">
      <div class="sv-ph">
        <span>Avant (photo client)</span>
        <span class="sv-status wait" id="avantStatus">⏳ En attente</span>
      </div>
      <div class="sv-pb">
        <div class="sv-imgbox">
          <img id="avantImg" class="sv-img" src="" alt="Avant" style="display:none">
          <div id="avantEmpty" class="sv-empty">
            Choisis une photo de ton espace pour voir l’aperçu ici.
          </div>
        </div>
      </div>
    </div>

    {{-- COL 3 : Après --}}
    <div class="sv-panel">
      <div class="sv-ph">
        <span>Après (résultat)</span>
        <span class="sv-status wait" id="apresStatus">⏳ Après génération</span>
      </div>
      <div class="sv-pb">
        <div class="sv-imgbox">
          <img id="apresImg" class="sv-img" src="" alt="Après" style="display:none">
          <div id="apresEmpty" class="sv-empty">
            Clique sur « Générer » pour afficher le résultat ici.
          </div>
        </div>

        <div class="sv-actions" id="afterActions" style="display:none;margin-top:12px">
          <a class="sv-btn sv-btn-ghost" href="#" target="_blank" id="openResultBtn">🔍 Ouvrir</a>
        </div>
      </div>
    </div>

  </div>
</div>

<script>
(function(){
  const form = document.getElementById('vizForm');
  const productId = document.getElementById('product_id');
  const input = document.getElementById('room_image');
  const dropZone = document.getElementById('dropZone');

  const generateBtn = document.getElementById('generateBtn');
  const clearBtn = document.getElementById('clearBtn');

  const errBox = document.getElementById('errBox');
  const infoBox = document.getElementById('infoBox');

  const avantImg = document.getElementById('avantImg');
  const avantEmpty = document.getElementById('avantEmpty');
  const avantStatus = document.getElementById('avantStatus');

  const apresImg = document.getElementById('apresImg');
  const apresEmpty = document.getElementById('apresEmpty');
  const apresStatus = document.getElementById('apresStatus');

  const afterActions = document.getElementById('afterActions');
  const openResultBtn = document.getElementById('openResultBtn');
  const apiEndpoint = "{{ request()->getSchemeAndHttpHost() . request()->getBaseUrl() }}/api/visualizations";

  function setStatus(el, type, text){
    el.classList.remove('ok','wait','warn');
    el.classList.add(type);
    el.textContent = text;
  }

  function showError(msg){
    errBox.style.display = 'block';
    errBox.textContent = msg;
  }
  function clearError(){
    errBox.style.display = 'none';
    errBox.textContent = '';
  }

  function showInfo(msg){
    infoBox.style.display = 'block';
    infoBox.textContent = msg;
  }
  function clearInfo(){
    infoBox.style.display = 'none';
    infoBox.textContent = '';
  }

  function setAvantPreview(file){
    const url = URL.createObjectURL(file);
    avantImg.src = url;
    avantImg.style.display = 'block';
    avantEmpty.style.display = 'none';
    setStatus(avantStatus, 'ok', '✅ Chargée');
  }

  input.addEventListener('change', () => {
    clearError(); clearInfo();
    const file = input.files && input.files[0];
    if(file) setAvantPreview(file);
  });

  // Drag & drop
  ['dragenter','dragover'].forEach(evt=>{
    dropZone.addEventListener(evt,(e)=>{
      e.preventDefault(); e.stopPropagation();
      dropZone.classList.add('drag');
    });
  });
  ['dragleave','drop'].forEach(evt=>{
    dropZone.addEventListener(evt,(e)=>{
      e.preventDefault(); e.stopPropagation();
      dropZone.classList.remove('drag');
    });
  });
  dropZone.addEventListener('drop',(e)=>{
    const file = e.dataTransfer.files && e.dataTransfer.files[0];
    if(!file) return;
    input.files = e.dataTransfer.files;
    setAvantPreview(file);
  });

  clearBtn.addEventListener('click', () => {
    clearError(); clearInfo();
    input.value = '';

    avantImg.src = ''; avantImg.style.display = 'none';
    avantEmpty.style.display = 'block';
    setStatus(avantStatus,'wait','⏳ En attente');

    apresImg.src = ''; apresImg.style.display = 'none';
    apresEmpty.style.display = 'block';
    setStatus(apresStatus,'wait','⏳ Après génération');

    afterActions.style.display = 'none';
    openResultBtn.href = '#';
  });

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    clearError(); clearInfo();

    const file = input.files && input.files[0];
    if(!file){
      showError("Veuillez choisir une image.");
      return;
    }

    // UI loading
    generateBtn.disabled = true;
    generateBtn.textContent = "⏳ Génération...";
    setStatus(apresStatus,'wait','⏳ Traitement...');
    apresImg.style.display = 'none';
    apresEmpty.style.display = 'block';
    afterActions.style.display = 'none';

    const fd = new FormData();
    fd.append('product_id', productId.value);
    fd.append('room_image', file);

    try{
      const res = await fetch(apiEndpoint, {
        method: 'POST',
        body: fd,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      });

      const raw = await res.text();
      let data = {};
      try {
        data = raw ? JSON.parse(raw) : {};
      } catch (parseErr) {
        const serverSnippet = (raw || '').slice(0, 400);
        showError("Réponse serveur non-JSON.\nVérifie l'URL API et les logs Laravel.\n\nExtrait:\n" + serverSnippet);
        setStatus(apresStatus,'warn','⚠️ Réponse invalide');
        return;
      }

      if(!res.ok){
        showError(data?.message ? (data.message + (data.error ? (" — " + data.error) : "")) : JSON.stringify(data, null, 2));
        setStatus(apresStatus,'warn','⚠️ Erreur');
        return;
      }

      const outputUrl = data.output_image_url;
      if(outputUrl){
        apresImg.src = outputUrl;
        apresImg.style.display = 'block';
        apresEmpty.style.display = 'none';
        if(data.status === 'failed'){
          setStatus(apresStatus,'warn','⚠️ Fallback affiché');
        }else{
          setStatus(apresStatus,'ok','✅ Résultat IA réel');
        }
        afterActions.style.display = 'flex';
        openResultBtn.href = outputUrl;
      }else{
        setStatus(apresStatus,'warn','⚠️ Pas de résultat');
        showError("Aucune URL de résultat retournée par l’API.");
      }

      if(data.status === 'failed'){
        const err = (data.gemini_error || data.warning || "").trim();
        const info = err
          ? "⚠️ Aperçu local affiché (l’IA n’a pas généré l’image).\n" + err
          : "⚠️ " + (data.message || "Aperçu local affiché (Gemini indisponible).");
        showInfo(info);
      }else if(data.provider === 'gemini'){
        showInfo("✅ Résultat IA réel");
      }

    }catch(err){
      showError("Erreur réseau: " + err.message);
      setStatus(apresStatus,'warn','⚠️ Erreur');
    }finally{
      generateBtn.disabled = false;
      generateBtn.textContent = "⚡ Générer";
    }
  });

})();
</script>
@endsection