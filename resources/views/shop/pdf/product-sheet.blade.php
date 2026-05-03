<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Fiche produit</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #0f172a;
            font-size: 13px;
            margin: 0;
            background: #f2f4f7;
        }
        .page {
            background: #f3f4f6;
            padding-bottom: 26px;
        }
        .header {
            background: #031633;
            color: #ffffff;
            padding: 26px 34px 24px;
        }
        .brand {
            font-size: 22px;
            font-weight: 700;
            margin: 0;
        }
        .brand .gold {
            color: #e8b95a;
        }
        .subtitle {
            margin-top: 8px;
            color: #cbd5e1;
            font-size: 13px;
        }
        .meta {
            margin-top: 8px;
            text-align: right;
            color: #cbd5e1;
            line-height: 1.7;
        }
        .container {
            padding: 24px 34px 0;
        }
        .badge {
            display: inline-block;
            border: 1px solid #f4c98a;
            color: #b45309;
            border-radius: 999px;
            padding: 6px 12px;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 10px;
        }
        .title {
            font-size: 46px;
            font-weight: 700;
            margin: 0 0 16px;
            line-height: 1.2;
        }
        .top-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 14px;
        }
        .photo-box {
            width: 235px;
            background: #ffffff;
            border: 1px solid #d6dbe4;
            border-radius: 14px;
            padding: 10px;
            text-align: center;
            vertical-align: top;
        }
        .photo-box img {
            width: 210px;
            height: 210px;
            object-fit: contain;
        }
        .price-box {
            background: #031633;
            color: #ffffff;
            border-radius: 14px;
            padding: 26px 22px;
            text-align: center;
            vertical-align: top;
        }
        .price-label {
            color: #b4c1d4;
            font-size: 16px;
            margin-bottom: 12px;
        }
        .price-value {
            color: #e8b95a;
            font-size: 52px;
            font-weight: 700;
            line-height: 1;
            margin-bottom: 12px;
        }
        .price-foot {
            color: #cbd5e1;
            font-size: 14px;
        }
        .section {
            margin-top: 12px;
            background: #f8fafc;
            border: 1px solid #d6dbe4;
            border-radius: 14px;
            padding: 16px 18px;
        }
        .section-title {
            color: #64748b;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin: 0 0 10px;
            border-bottom: 1px solid #d6dbe4;
            padding-bottom: 8px;
        }
        .desc {
            color: #334155;
            line-height: 1.7;
            font-size: 14px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
            font-size: 13px;
        }
        .table th, .table td {
            border: 1px solid #d6dbe4;
            padding: 8px 10px;
            text-align: left;
            vertical-align: top;
        }
        .table th {
            background: #eef2f7;
            color: #475569;
            width: 42%;
            font-weight: 700;
        }
        .footer {
            margin-top: 18px;
            border-top: 1px solid #d6dbe4;
            padding-top: 14px;
            color: #94a3b8;
            font-size: 12px;
        }
        .footer-link {
            color: #c9993a;
            margin-top: 4px;
        }
    </style>
</head>
<body>
    @php
        $category = $product->category->name ?? 'Produit';
        $chars = $product->characteristics ?? [];
        if (is_string($chars)) {
            $decoded = json_decode($chars, true);
            $chars = json_last_error() === JSON_ERROR_NONE ? $decoded : [];
        }
        if (!is_array($chars)) {
            $chars = [];
        }

        $imagePath = null;
        if (!empty($product->image) && !str_starts_with($product->image, 'http')) {
            $imagePath = public_path('storage/' . ltrim($product->image, '/'));
        }
    @endphp

    <div class="page">
        <div class="header">
            <div style="float:left;">
                <div class="brand">Smart <span class="gold">Visual</span></div>
                <div class="subtitle">Fiche produit officielle</div>
            </div>
            <div class="meta">
                Genere le {{ now()->format('d/m/Y \a H:i') }}<br>
                Reference : #{{ str_pad((string) $product->id, 5, '0', STR_PAD_LEFT) }}
            </div>
            <div style="clear:both;"></div>
        </div>

        <div class="container">
            <span class="badge">{{ strtoupper($category) }}</span>
            <h1 class="title">{{ $product->name }}</h1>

            <table class="top-table">
                <tr>
                    <td class="photo-box">
            @if($imagePath && file_exists($imagePath))
                <img src="{{ $imagePath }}" alt="{{ $product->name }}">
            @else
                <div style="width:210px;height:210px;line-height:210px;color:#94a3b8;">Image indisponible</div>
            @endif
                    </td>
                    <td style="width:20px;"></td>
                    <td class="price-box">
                        <div class="price-label">Prix de vente</div>
                        <div class="price-value">{{ number_format((float) $product->price, 2, ',', ' ') }} DT</div>
                        <div class="price-foot">Toutes taxes comprises</div>
                    </td>
                </tr>
            </table>

            <div class="section">
                <div class="section-title">Description</div>
                <div class="desc">{{ $product->description ?? 'Aucune description disponible.' }}</div>
            </div>

            <div class="section">
                <div class="section-title">Caracteristiques techniques</div>
                @if(count($chars))
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Caracteristique</th>
                                <th>Valeur</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($chars as $key => $value)
                                <tr>
                                    <th>{{ str_replace('_', ' ', (string) $key) }}</th>
                                    <td>{{ is_array($value) ? implode(', ', $value) : (string) $value }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="desc">Aucune caracteristique disponible.</div>
                @endif
            </div>

            <div class="section">
                <div class="section-title">Visualisation IA disponible</div>
                <div class="desc">
                    Ce produit est compatible avec notre outil de visualisation IA.
                    Rendez-vous sur Smart Visual pour voir ce produit directement dans votre espace.
                </div>
            </div>

            <div class="footer">
                &copy; {{ date('Y') }} Smart Visual - Tous droits reserves
                <div class="footer-link">smart-visual.tn</div>
            </div>
        </div>
    </div>
</body>
</html>

