<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Email Validation</title>
</head>

<body style="font-family:Arial;background:#f6f7fb;padding:40px">

<div style="max-width:600px;margin:auto;background:white;padding:30px;border-radius:12px">

<h2>Validation de votre email</h2>

<p>Bonjour,</p>

@if(!empty($orderNumber))
<p><strong>Commande :</strong> {{ $orderNumber }}</p>
@endif

<p>Veuillez cliquer sur le bouton ci-dessous pour continuer votre commande :</p>

<a href="{{ $url }}" style="background:#0a1628;color:white;padding:12px 20px;border-radius:8px;text-decoration:none">
Valider mon email
</a>

<p style="margin-top:20px;font-size:13px;color:#666">
Ce lien expire dans 30 minutes. Si vous n'avez pas demandé cet email, ignorez-le.
</p>

<p style="margin-top:16px;font-size:12px;color:#94a3b8;word-break:break-all">
Si le bouton ne s’ouvre pas, copiez-collez cette adresse dans le navigateur :<br>
{{ $url }}
</p>

</div>

</body>
</html>