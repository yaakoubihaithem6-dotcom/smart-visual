<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Confirmation de commande</title>
</head>
<body style="font-family:Arial;background:#f6f7fb;padding:40px">
<div style="max-width:600px;margin:auto;background:white;padding:30px;border-radius:12px">
    <h2>Commande passée avec succès</h2>

    <p>Bonjour,</p>

    <p>Nous avons bien enregistré votre commande.</p>

    @php
        $c = $customer ?? [];
        $fullName = trim(($c['first_name'] ?? '') . ' ' . ($c['last_name'] ?? ''));
        $phone = $c['phone'] ?? null;
        $address = $c['address'] ?? null;
    @endphp

    @if($fullName || $phone || $address)
        <div style="margin:14px 0 6px;font-weight:900;">Informations client</div>
        <div style="color:#374151;line-height:1.6">
            @if($fullName)<div><b>Nom</b> : {{ $fullName }}</div>@endif
            @if($phone)<div><b>Téléphone</b> : {{ $phone }}</div>@endif
            @if($address)<div><b>Adresse</b> : {{ $address }}</div>@endif
        </div>
        <div style="height:1px;background:#f1f5f9;margin:14px 0"></div>
    @endif

    <p>Voici le récapitulatif :</p>

    <div style="margin-top:16px;">
        @foreach($cartItems as $item)
            @php
                $name = $item['name'] ?? 'Produit';
                $qty = (int)($item['qty'] ?? 1);
                $price = (float)($item['price'] ?? 0);
                $lineTotal = $price * $qty;
            @endphp
            <div style="display:flex;justify-content:space-between;margin:6px 0;color:#374151;">
                <div>{{ $name }} × {{ $qty }}</div>
                <div style="font-weight:900">{{ number_format($lineTotal, 2, ',', ' ') }} DT</div>
            </div>
        @endforeach
    </div>

    <div style="height:1px;background:#f1f5f9;margin:14px 0"></div>

    <div style="display:flex;justify-content:space-between;align-items:center;">
        <div style="font-weight:900;">Total</div>
        <div style="font-weight:950;font-size:18px;">
            {{ number_format($total, 2, ',', ' ') }} DT
        </div>
    </div>

    <p style="margin-top:18px;font-size:13px;color:#666">
        Merci pour votre commande.
    </p>
</div>
</body>
</html>

