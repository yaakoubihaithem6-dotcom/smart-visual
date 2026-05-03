<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = $request->session()->get('cart', []);
        $total = collect($cart)->sum(fn($row) => $row['price'] * $row['qty']);

        return view('cart.index', [
            'cart' => $cart,
            'total' => $total,
        ]);
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'qty'        => ['nullable', 'integer', 'min:1', 'max:20'],
        ]);

        $qty = $data['qty'] ?? 1;

        $product = Product::findOrFail($data['product_id']);

        $cart = $request->session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['qty'] += $qty;
        } else {
            $cart[$product->id] = [
                'id'    => $product->id,
                'name'  => $product->name,
                'price' => (float) $product->price,
                'image' => $product->image,
                'qty'   => $qty,
            ];
        }

        $request->session()->put('cart', $cart);

        $count = collect($cart)->sum('qty');
        $total = collect($cart)->sum(fn($row) => $row['price'] * $row['qty']);

        // ✅ réponse JSON pour ton drawer (pro)
        return response()->json([
            'ok' => true,
            'cart' => [
                'count' => $count,
                'total' => $total,
                'items' => array_values($cart),
            ],
        ]);
    }
   public function remove($id)
{
    $cart = session()->get('cart', []);

    // الحالة 1: panier متخزّن key = id
    if (isset($cart[$id])) {
        unset($cart[$id]);
        session()->put('cart', $cart);
        return back();
    }

    // الحالة 2: panier متخزّن array وفيه item['id']
    foreach ($cart as $k => $item) {
        if (($item['id'] ?? null) == $id) {
            unset($cart[$k]);
            session()->put('cart', $cart);
            return back();
        }
    }

    return back();
}
}