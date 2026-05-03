@extends('layouts.app')

@section('content')
<style>
  .sv-container{max-width:1100px;margin:0 auto;padding:24px}
  .sv-title{font-size:26px;font-weight:900;margin:6px 0 10px}
  .sv-sub{color:#6b7280;margin-bottom:18px;line-height:1.5}
  .sv-grid{display:grid;grid-template-columns:1fr 1fr;gap:18px}
  @media(max-width:980px){.sv-grid{grid-template-columns:1fr}}
  .sv-card{background:#fff;border:1px solid #e5e7eb;border-radius:18px;box-shadow:0 10px 28px rgba(0,0,0,.06);overflow:hidden}
  .sv-card-h{padding:14px 16px;border-bottom:1px solid #f1f5f9;font-weight:900}
  .sv-card-b{padding:16px}
  .sv-img{width:100%;max-height:460px;object-fit:contain;border-radius:16px;border:1px solid #eef2f7;background:#fff}
  .sv-actions{display:flex;gap:10px;flex-wrap:wrap;margin-top:18px}
  .sv-btn{display:inline-flex;align-items:center;justify-content:center;gap:10px;border:none;border-radius:14px;padding:12px 16px;font-weight:800;cursor:pointer;text-decoration:none}
  .sv-btn-primary{background:#111827;color:#fff}
  .sv-btn-ghost{background:#fff;border:1px solid #e5e7eb;color:#111827}
  .sv-pill{display:inline-flex;align-items:center;gap:8px;font-size:12px;padding:6px 10px;border-radius:999px;background:#f1f5f9;color:#111827;font-weight:800}
</style>

@php
  // Produit: on préfère le cutout si disponible
  $productImgPath = $product->cutout_image ?: $product->image;
  $productImgUrl  = asset('storage/' . $productImgPath);

  // Statut: si on a une image finale Gemini, on l'affiche, sinon on affiche l'input salon
  $hasResult = !empty($resultImageUrl);
@endphp

<div class="sv-container">
  <div class="sv-pill">
    {{ $hasResult ? '✅ Visualisation IA générée' : '⏳ En attente de visualisation IA' }}
  </div>

  <div class="sv-title">
    {{ $hasResult ? 'Résultat IA (Salon + Canapé)' : 'Résultat (Aperçu actuel)' }}
  </div>

  <div class="sv-sub">
    @if($hasResult)
      Voici l’image finale générée : le canapé est intégré dans la photo du salon.
    @else
      Pour l’instant, on affiche la photo du salon (input) + le produit sélectionné.
      Après l’intégration Gemini, l’image finale apparaîtra ici.
    @endif
  </div>

  <div class="sv-grid">
    <div class="sv-card">
      <div class="sv-card-h">
        {{ $hasResult ? 'Image finale (résultat)' : 'Photo du salon (input)' }}
      </div>
      <div class="sv-card-b">
        @if($hasResult)
          <img class="sv-img" src="{{ $resultImageUrl }}" alt="Résultat IA">
        @else
          <img class="sv-img" src="{{ $roomImageUrl ?? '' }}" alt="Salon">
        @endif
      </div>
    </div>

    <div class="sv-card">
      <div class="sv-card-h">Produit sélectionné</div>
      <div class="sv-card-b">
        <img class="sv-img" src="{{ $productImgUrl }}" alt="{{ $product->name }}">
        <div style="margin-top:12px;font-weight:900">{{ $product->name }}</div>
        <div style="margin-top:6px;color:#6b7280">
          {{ number_format($product->price, 2, ',', ' ') }} DT
        </div>
      </div>
    </div>
  </div>

  <div class="sv-actions">
    <a href="{{ route('visualiser.form', $product->id) }}" class="sv-btn sv-btn-primary">🔁 Nouvelle photo</a>
    <a href="{{ route('produit.show', $product->id) }}" class="sv-btn sv-btn-ghost">⬅ Retour produit</a>
  </div>
</div>
@endsection
