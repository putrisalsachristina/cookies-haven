<?php

namespace App\Http\Controllers;

use App\Models\Product;

class HomeController extends Controller
{
    public function index() {
        $products = Product::where('is_best_seller', 1)->latest()->take(5)->get();
        return view('home', compact('products'));
    }
}
