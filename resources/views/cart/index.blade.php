@extends('shop.layout', ['title' => 'Panier'])

@section('content')
<style>
  .cart-wrap{max-width:980px;margin:0 auto;padding:22px 16px}
  .cart-title{margin:0 0 14px;font-weight:950;font-size:26px}
  .cart-card{background:#fff;border:1px solid #e5e7eb;border-radius:16px;padding:14px}
  .cart-row{display:flex;gap:12px;align-items:center;padding:12px 0;border-bottom:1px solid #f1f5f9}
  .cart-img{width:76px;height:56px;object-fit:contain;background:#f8fafc;border:1px solid #eef2f7;border-radius:14px;padding:8px}
  .cart-name{font-weight:900;line-height:1.2}
  .cart-muted{color:#6b7280;font-size:13px;margin-top:4px}
  .cart-price{font-weight:950;min-width:110px;text-align:right}
  .cart-total{display:flex;justify-content:space-between;align-items:center;margin-top:12px}
  .cart-total strong{font-weight:950}
  .cart-total .amount{font-weight:950;font-size:18px}
  .cart-actions{display:flex;gap:10px;flex-wrap:wrap;margin-top:14px}

  .alert{border-radius:12px;padding:10px 12px;margin-bottom:12px;border:1px solid transparent;font-weight:700}
  .alert-danger{background:#fef2f2;border-color:#fecaca;color:#991b1b}
  .alert-success{background:#ecfdf5;border-color:#a7f3d0;color:#065f46}

  .trash-btn{
    border:1px solid #e5e7eb;
    background:#fff;
    border-radius:12px;
    width:42px;height:42px;
    display:inline-flex;align-items:center;justify-content:center;
    cursor:pointer;
    transition:.15s;
  }
  .trash-btn:hover{background:#f3f4f6}
  .trash-btn:active{transform:scale(.98)}
</style>

<div class="cart-wrap">
  <h2 class="cart-title">Votre panier</h2>

  @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
  @endif

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  @if(empty($cart))
    <div class="cart-card">Panier vide.</div>
  @else
    <div class="cart-card">
      @foreach($cart as $key => $item)
        @php
          $id  = $item['id'] ?? $key;
          $qty = (int)($item['qty'] ?? 1);
          $price = (float)($item['price'] ?? 0);
          $lineTotal = $price * $qty;
          $img = !empty($item['image'])
            ? asset('storage/'.$item['image'])
            : 'https://via.placeholder.com/160x120?text=Produit';
        @endphp

        <div class="cart-row">
          <img
            src="{{ $img }}"
            class="cart-img"
            alt="{{ $item['name'] ?? 'Produit' }}"
            onerror="this.src='https://via.placeholder.com/160x120?text=Produit'"
          >

          <div style="flex:1;min-width:0">
            <div class="cart-name">{{ $item['name'] ?? 'Produit' }}</div>
            <div class="cart-muted">Qté: {{ $qty }}</div>
          </div>

          {{-- ✅ Corbeille (SUPPRIMER) --}}
          <form method="POST" action="{{ route('cart.remove', $id) }}" style="margin:0">
            @csrf
            <button type="submit" class="trash-btn" title="Supprimer">
              🗑️
            </button>
          </form>

          <div class="cart-price">
            {{ number_format($lineTotal, 2, ',', ' ') }} DT
          </div>
        </div>
      @endforeach

      <div class="cart-total">
        <strong>Total</strong>
        <div class="amount">{{ number_format($total, 2, ',', ' ') }} DT</div>
      </div>

      <div class="cart-actions">
        <a href="{{ route('shop.home') }}" class="btn">Continuer vos achats</a>
        <a href="{{ route('checkout.index') }}" class="btn btn-primary">Commander</a>
      </div>
    </div>
  @endif
</div>
@endsection