<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Mail\CheckoutMagicLinkMail;
use App\Mail\OrderConfirmationMail;
use App\Models\Order;
use App\Models\Product;

class CheckoutController extends Controller
{
    /**
     * Lien absolu de validation e-mail (checkout).
     * - APP_PUBLIC_URL : base forcée (ex. prod ou IP LAN pour ouvrir le mail depuis un téléphone).
     * - Sinon : url() utilise APP_URL (.env). En local, mettez APP_URL sur une adresse que le
     *   navigateur peut joindre depuis l’appareil où vous ouvrez Gmail (ex. http://127.0.0.1/smart-visual/public).
     *   Évite les liens 192.168… dans le mail si ce PC n’est pas joignable (timeout).
     */
    private function checkoutMagicLinkUrl(string $plainToken): string
    {
        $relativePath = route('checkout.confirm', ['token' => $plainToken], false);
        $publicBaseUrl = trim((string) config('app.public_url', ''));

        if ($publicBaseUrl !== '') {
            return rtrim($publicBaseUrl, '/') . $relativePath;
        }

        return url($relativePath);
    }

    private function mailAuthErrorMessage(string $rawMessage): string
    {
        $raw = strtolower($rawMessage);

        // Gmail auth failures usually contain 535/5.7.8 or "BadCredentials"
        if (
            str_contains($raw, '535-5.7.8')
            || str_contains($raw, '5.7.8')
            || str_contains($raw, 'badcredentials')
            || str_contains($raw, 'username and password not accepted')
        ) {
            return "Echec d'authentification Gmail SMTP. Utilise un mot de passe d'application (App Password) dans le fichier `.env` (MAIL_PASSWORD).";
        }

        return "Erreur lors de l'envoi de l'email. Vérifie la config SMTP dans `.env` (MAIL_HOST/MAIL_PORT/MAIL_USERNAME/MAIL_PASSWORD).";
    }

    public function sendMagicLink(Request $request)
    {
        $data = $request->validate([
            'last_name' => ['required', 'string', 'max:100'],
            'first_name' => ['required', 'string', 'max:100'],
            'phone' => [
                'required',
                'string',
                'max:24',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $digits = preg_replace('/\D/', '', (string) $value);
                    if (str_starts_with($digits, '00216') && strlen($digits) >= 14) {
                        $digits = substr($digits, 5);
                    } elseif (str_starts_with($digits, '216') && strlen($digits) >= 11) {
                        $digits = substr($digits, 3);
                    }
                    if (strlen($digits) !== 8) {
                        $fail('Le téléphone doit comporter exactement 8 chiffres (numéro national, ex. 12 345 678 ou +216 12 345 678).');
                    }
                },
            ],
            'address' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'cart' => ['required', 'array', 'min:1'],
        ]);

        // Fail fast with a clean message if SMTP is not configured
        $mailPassword = (string) env('MAIL_PASSWORD', '');
        if (trim($mailPassword) === '') {
            return response()->json([
                'ok' => false,
                'message' => "MAIL_PASSWORD est vide dans `.env`. Pour Gmail, utilise un mot de passe d'application (App Password).",
            ], 500);
        }

        $cartItems = $data['cart'];
        $total = collect($cartItems)->sum(function ($row) {
            return (float)($row['price'] ?? 0) * (int)($row['qty'] ?? 1);
        });

        $order = Order::create([
            'order_number' => 'CMD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
            'status' => 'pending_email_validation',
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'phone' => $data['phone'],
            'address' => $data['address'],
            'email' => $data['email'],
            'email_verification_token' => hash('sha256', $plainToken = Str::random(64)),
            'email_verification_expires_at' => now()->addMinutes(30),
            'items' => $cartItems,
            'total' => $total,
            'placed_at' => now(),
        ]);

        // stocker email temporairement
        $request->session()->put('checkout_email', $data['email']);
        $request->session()->put('cart', $cartItems);
        $request->session()->put('checkout_customer', [
            'last_name' => $data['last_name'],
            'first_name' => $data['first_name'],
            'phone' => $data['phone'],
            'address' => $data['address'],
        ]);

        $validationUrl = $this->checkoutMagicLinkUrl($plainToken);

        try {
            Mail::to($data['email'])->send(new CheckoutMagicLinkMail($validationUrl, $order->order_number));
        } catch (\Throwable $e) {
            $order->update(['status' => 'email_failed']);

            Log::error('Checkout email sending failed', [
                'to' => $data['email'],
                'order_number' => $order->order_number,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'ok' => false,
                'message' => $this->mailAuthErrorMessage($e->getMessage()),
            ], 500);
        }

        return response()->json([
            'ok' => true,
            'message' => 'Commande en attente de validation email. Vérifiez votre boîte mail.',
            'order_number' => $order->order_number,
            'validation_url' => $validationUrl,
        ]);
    }

    public function confirmEmail(Request $request, string $token)
    {
        $hashed = hash('sha256', $token);

        /** @var Order|null $order */
        $order = Order::query()
            ->where('email_verification_token', $hashed)
            ->first();

        if (!$order) {
            return redirect()
                ->route('checkout.index')
                ->with('error', 'Lien de validation invalide.');
        }

        if ($order->email_verified_at) {
            return redirect()
                ->route('checkout.index')
                ->with('success', 'E-mail déjà validé. Votre commande est confirmée.');
        }

        if (!$order->email_verification_expires_at || now()->greaterThan($order->email_verification_expires_at)) {
            $order->update(['status' => 'email_validation_expired']);

            return redirect()
                ->route('checkout.index')
                ->with('error', 'Ce lien de validation a expire. Recommencez la commande.');
        }

        $customer = [
            'last_name' => $order->last_name,
            'first_name' => $order->first_name,
            'phone' => $order->phone,
            'address' => $order->address,
        ];

        DB::transaction(function () use ($order, $request, $customer): void {
            $order->update([
                'status' => 'confirmed',
                'email_verified_at' => now(),
                'email_verification_token' => null,
                'email_verification_expires_at' => null,
            ]);

            $request->session()->put('checkout_email', $order->email);
            $request->session()->put('cart', $order->items ?? []);
            $request->session()->put('checkout_customer', $customer);
        });

        // Ne pas bloquer la page checkout si l’e-mail de récap échoue (SMTP, timeout…).
        try {
            Mail::to($order->email)->send(new OrderConfirmationMail($order->items ?? [], (float) $order->total, $customer));
        } catch (\Throwable $e) {
            Log::warning('Order confirmation email failed after email validation', [
                'order_number' => $order->order_number,
                'to' => $order->email,
                'error' => $e->getMessage(),
            ]);
        }

        return redirect()
            ->route('checkout.index')
            ->with('success', 'E-mail validé. Votre commande est confirmée.');
    }

    public function index(Request $request)
    {
        $cart = $request->session()->get('cart', []);
        $cart = $this->withCartLineImages(is_array($cart) ? $cart : []);
        $email = $request->session()->get('checkout_email');
        $customer = $request->session()->get('checkout_customer');

        return view('checkout.index', [
            'email' => $email,
            'cart' => $cart,
            'customer' => is_array($customer) ? $customer : [],
        ]);
    }

    /**
     * @param  array<int, array<string, mixed>>  $cart
     * @return array<int, array<string, mixed>>
     */
    private function withCartLineImages(array $cart): array
    {
        $ids = collect($cart)->pluck('id')->map(fn ($v) => (int) $v)->filter()->unique()->values();
        if ($ids->isEmpty()) {
            return $cart;
        }

        $products = Product::query()->whereIn('id', $ids)->get()->keyBy('id');

        return collect($cart)->map(function (array $row) use ($products) {
            $img = isset($row['image']) ? trim((string) $row['image']) : '';
            if ($img !== '') {
                return $row;
            }
            $id = (int) ($row['id'] ?? 0);
            $product = $products->get($id);
            if ($product instanceof Product) {
                $url = $product->resolveDisplayImageUrl();
                if ($url) {
                    $row['image'] = $url;
                }
            }

            return $row;
        })->all();
    }
}