<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChatbotController extends Controller
{
    public function reply(Request $request): JsonResponse
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:500'],
        ]);

        $message = trim($data['message']);
        $normalized = mb_strtolower($message);

        if ($this->containsBadWords($normalized)) {
            return response()->json([
                'ok' => true,
                'blocked' => true,
                'reply' => "Je veux garder un espace respectueux pour tous. Peux-tu reformuler ta demande, s'il te plait ?",
            ]);
        }

        if ($this->containsAny($normalized, ['visualisation', 'visualisation ia', 'ia', 'essayer', 'try on', 'essayage'])) {
            return response()->json([
                'ok' => true,
                'reply' => "Pour utiliser la visualisation IA: 1) ouvre un produit, 2) clique sur 'Visualiser', 3) upload ta photo, 4) lance le rendu. Tu obtiens un apercu realiste du produit.",
            ]);
        }

        if ($this->containsAny($normalized, ['ajouter', 'panier', 'add to cart', 'commander'])) {
            return response()->json([
                'ok' => true,
                'reply' => "Pour ajouter au panier: ouvre la fiche produit, choisis la quantite, puis clique sur 'Ajouter au panier'. Ensuite va dans 'Panier' pour valider ta commande.",
            ]);
        }

        if ($this->containsAny($normalized, ['prix', 'detail', 'details', 'produit', 'catalogue'])) {
            $topProducts = Product::query()
                ->latest()
                ->take(3)
                ->get(['id', 'name', 'price']);

            if ($topProducts->isEmpty()) {
                return response()->json([
                    'ok' => true,
                    'reply' => "Tu peux consulter les fiches produits depuis la page d'accueil. Chaque fiche affiche le prix, les details et l'option visualisation IA.",
                ]);
            }

            $list = $topProducts
                ->map(fn (Product $product) => "- {$product->name}: " . number_format((float) $product->price, 2, ',', ' ') . " DT")
                ->implode("\n");

            return response()->json([
                'ok' => true,
                'reply' => "Voici quelques produits recents:\n{$list}\n\nPour plus de details, ouvre la fiche produit depuis le catalogue.",
            ]);
        }

        if ($this->containsAny($normalized, ['support', 'contact', 'aide', 'telephone', 'email'])) {
            return response()->json([
                'ok' => true,
                'reply' => "Support Smart Visual:\n- Email: support@smartvisual.tn\n- Telephone: +216 00 000 000\nTu peux aussi nous laisser ton besoin et on te guide etape par etape.",
            ]);
        }

        if ($this->containsAny($normalized, ['bonjour', 'salut', 'hello'])) {
            return response()->json([
                'ok' => true,
                'reply' => "Bonjour, je suis l'assistant Smart Visual. Je peux t'aider pour le catalogue, la visualisation IA, le panier et le support.",
            ]);
        }

        return response()->json([
            'ok' => true,
            'reply' => "Je peux t'aider sur: visualisation IA, consultation des produits, ajout au panier, prix/details et support. Utilise aussi les actions rapides sous la zone de chat.",
        ]);
    }

    private function containsAny(string $text, array $keywords): bool
    {
        foreach ($keywords as $keyword) {
            if (str_contains($text, $keyword)) {
                return true;
            }
        }

        return false;
    }

    private function containsBadWords(string $text): bool
    {
        $badWords = [
            'fuck',
            'shit',
            'bitch',
            'pute',
            'merde',
            'con',
            'salope',
            'fdp',
        ];

        return $this->containsAny($text, $badWords);
    }
}

