@extends('layouts.app')

@section('content')
<style>
  .sv-wrap{max-width:1240px;margin:0 auto;padding:22px 18px}
  .sv-badge{display:inline-flex;align-items:center;gap:8px;font-size:12px;padding:6px 10px;border-radius:999px;background:#f1f5f9;color:#111827;font-weight:900}
  .sv-title{font-size:30px;font-weight:950;margin:10px 0 6px;line-height:1.15}
  .sv-sub{color:#6b7280;max-width:900px;line-height:1.65;margin-bottom:16px}

  .sv-grid{display:grid;grid-template-columns: 380px 1fr 1fr;gap:22px;align-items:start}
  @media(max-width:1100px){.sv-grid{grid-template-columns:1fr}}

  .sv-card,.sv-panel{background:#fff;border:1px solid #e5e7eb;border-radius:18px;box-shadow:0 10px 26px rgba(0,0,0,.06);overflow:hidden}
  .sv-h,.sv-ph{padding:14px 16px;border-bottom:1px solid #f1f5f9;font-weight:950}
  .sv-b,.sv-pb{padding:16px}

  .sv-product{display:flex;gap:12px;align-items:flex-start}
  .sv-product img{width:120px;height:90px;object-fit:contain;background:#f8fafc;border-radius:14px;border:1px solid #eef2f7;padding:8px}
  .sv-muted{color:#6b7280;font-size:13px}
  .sv-price{font-weight:950;font-size:18px;margin-top:6px}
  .sv-cat{margin-top:6px}

  .sv-btn{display:inline-flex;align-items:center;justify-content:center;gap:10px;border:none;border-radius:14px;padding:12px 14px;font-weight:900;cursor:pointer;text-decoration:none}
  .sv-btn-primary{background:#111827;color:#fff}
  .sv-btn-primary:disabled{opacity:.65;cursor:not-allowed}
  .sv-btn-ghost{background:#fff;border:1px solid #e5e7eb;color:#111827}

  .sv-drop{border:2px dashed #d1d5db;border-radius:16px;background:#f9fafb;padding:16px;text-align:center;transition:.15s;position:relative}
  .sv-drop.drag{border-color:#111827;background:#f3f4f6}

  .sv-error{margin-top:10px;background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:10px 12px;border-radius:14px;font-weight:900;font-size:13px;white-space:pre-wrap}
  .sv-note{margin-top:10px;padding:10px 12px;border-radius:14px;border:1px solid #fde68a;background:#fffbeb;color:#92400e;font-weight:900;font-size:13px}

  .sv-ph{display:flex;align-items:center;justify-content:space-between;gap:10px}
  .sv-status{display:inline-flex;align-items:center;gap:8px;font-size:12px;font-weight:950;padding:6px 10px;border-radius:999px;background:#f1f5f9;white-space:nowrap}
  .sv-status.ok{background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0}
  .sv-status.wait{background:#eff6ff;color:#1d4ed8;border:1px solid #bfdbfe}
  .sv-status.warn{background:#fffbeb;color:#92400e;border:1px solid #fde68a}

  .sv-imgbox{border:1px solid #eef2f7;background:#fff;border-radius:16px;overflow:hidden}
  .sv-img{width:100%;height:460px;object-fit:contain;display:block;background:#fff}
  @media(max-width:1100px){.sv-img{height:360px}}

  .sv-actions{display:flex;gap:10px;flex-wrap:wrap;margin-top:14px}
  .sv-divider{height:1px;background:#f1f5f9;margin:14px 0}
</style>

@php
  $productImgPath = $product->cutout_image ?: $product->image;
  $productImgUrl  = $productImgPath ? asset('storage/' . $productImgPath) : 'https://via.placeholder.com/300x200?text=Image+Produit';
@endphp

<div class="sv-wrap">
  <div class="sv-badge">🎁 Démo PFE — Visualisation IA</div>
  <div class="sv-title">Visualiser : {{ $product->name }}</div>
  <div class="sv-sub">
    Choisis une photo de ton espace. Tu verras <b>Avant</b> immédiatement,
    puis <b>Après</b> (Gemini أو fallback من قاعدة البيانات) في نفس الصفحة.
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
            <div class="sv-muted sv-cat">Catégorie : <strong>{{ $product->category->name ?? '—' }}</strong></div>
            <div class="sv-price">{{ number_format($product->price, 2, ',', ' ') }} <span class="sv-muted">DT</span></div>
          </div>
        </div>

        <div class="sv-divider"></div>

        <form id="vizForm" enctype="multipart/form-data">
          <input type="hidden" id="product_id" value="{{ $product->id }}">

          <div class="sv-drop" id="dropZone">
            <div style="font-size:34px;line-height:1">📷</div>
            <div style="font-weight:950;margin-top:10px">Glisse ta photo ici</div>
            <div class="sv-muted" style="margin-top:6px">ou clique pour choisir un fichier (JPG/PNG/WebP — max 5MB)</div>

            <input type="file" id="room_image" accept="image/*" required
                   style="opacity:0;position:absolute;inset:0;cursor:pointer">
          </div>

          <div class="sv-muted" style="margin-top:10px">
            ✅ نصيحة: خذ الصورة كاملة وخلي الأرضية باينة (perspective أحسن).
          </div>

          <div id="errBox" class="sv-error" style="display:none;"></div>
          <div id="infoBox" class="sv-note" style="display:none;"></div>

          <div class="sv-actions">
            <button class="sv-btn sv-btn-primary" id="generateBtn" type="submit">⚡ Générer</button>
            <button class="sv-btn sv-btn-ghost" id="clearBtn" type="button">🧹 Effacer</button>
            <a class="sv-btn sv-btn-ghost" href="{{ route('shop.product', $product->id) }}">⬅ Retour produit</a>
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
          <div id="avantEmpty" class="sv-muted" style="padding:18px">
            Choisis une photo du salon pour voir l’aperçu ici.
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
          <div id="apresEmpty" class="sv-muted" style="padding:18px">
            Clique sur “Générer” pour afficher le résultat ici.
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

  function setStatus(el, type, text){
    el.classList.remove('ok','wait','warn');
    el.classList.add(type);
    el.textContent = text;
  }

  function showError(msg){ errBox.style.display='block'; errBox.textContent=msg; }
  function clearError(){ errBox.style.display='none'; errBox.textContent=''; }

  function showInfo(msg){ infoBox.style.display='block'; infoBox.textContent=msg; }
  function clearInfo(){ infoBox.style.display='none'; infoBox.textContent=''; }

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

  ['dragenter','dragover'].forEach(evt=>{
    dropZone.addEventListener(evt,(e)=>{ e.preventDefault(); e.stopPropagation(); dropZone.classList.add('drag'); });
  });
  ['dragleave','drop'].forEach(evt=>{
    dropZone.addEventListener(evt,(e)=>{ e.preventDefault(); e.stopPropagation(); dropZone.classList.remove('drag'); });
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

    avantImg.src=''; avantImg.style.display='none';
    avantEmpty.style.display='block';
    setStatus(avantStatus,'wait','⏳ En attente');

    apresImg.src=''; apresImg.style.display='none';
    apresEmpty.style.display='block';
    setStatus(apresStatus,'wait','⏳ Après génération');

    afterActions.style.display='none';
    openResultBtn.href='#';
  });

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    clearError(); clearInfo();

    const file = input.files && input.files[0];
    if(!file){ showError("Veuillez choisir une image."); return; }

    generateBtn.disabled = true;
    generateBtn.textContent = "⏳ Génération...";
    setStatus(apresStatus,'wait','⏳ Traitement...');
    apresImg.style.display='none';
    apresEmpty.style.display='block';
    afterActions.style.display='none';

    const fd = new FormData();
    fd.append('product_id', productId.value);
    fd.append('room_image', file);

    try{
      const res = await fetch('/api/visualizations', {
        method:'POST',
        body:fd,
        headers:{ 'X-Requested-With':'XMLHttpRequest' }
      });

      const data = await res.json();

      if(!res.ok){
        showError(data?.message ? (data.message + (data.error ? (" — " + data.error) : "")) : JSON.stringify(data,null,2));
        setStatus(apresStatus,'warn','⚠️ Erreur');
        return;
      }

      const outputUrl = data.output_image_url;
      if(outputUrl){
        apresImg.src = outputUrl;
        apresImg.style.display='block';
        apresEmpty.style.display='none';
        setStatus(apresStatus,'ok','✅ Prêt');
        afterActions.style.display='flex';
        openResultBtn.href = outputUrl;
      }else{
        setStatus(apresStatus,'warn','⚠️ Pas de résultat');
        showError("Aucune URL de résultat retournée par l’API.");
      }

      if(data.provider === 'mock_fallback'){
        showInfo("⚠️ Gemini indisponible — fallback affiché (image depuis la base).");
      }else if(data.provider === 'gemini'){
        showInfo("✅ Résultat généré par Gemini.");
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