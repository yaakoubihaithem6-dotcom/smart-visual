<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::query()
            ->withCount('products')
            ->orderBy('name')
            ->get();

        $latestProducts = Product::query()
            ->with('category')
            ->latest()
            ->take(8)
            ->get();

        return view('home', compact('categories', 'latestProducts'));
    }
}
